/**
 * TSU CDES - Admin Dashboard & Client-Side WebP Compression Uploader
 */
(function () {
  const basePrefix = window.TSU_CDES_BASE || '';
  const apiUrl = basePrefix + 'api.php';

  function showToast(message, type = 'success') {
    const container = document.getElementById('admin-toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    const bg = type === 'error' ? 'bg-red-600 border-red-500' : 'bg-emerald-600 border-emerald-500';
    toast.className = `pointer-events-auto toast-enter ${bg} text-white px-4 py-3.5 rounded-2xl shadow-xl border flex items-center gap-3`;
    toast.innerHTML = `
      <span class="font-bold text-base">${type === 'error' ? '⚠' : '✓'}</span>
      <span class="text-sm font-semibold flex-1">${escapeHtml(message)}</span>
      <button type="button" class="text-white/80 hover:text-white text-sm font-bold px-1">✕</button>
    `;
    toast.querySelector('button').addEventListener('click', () => toast.remove());
    container.appendChild(toast);

    setTimeout(() => {
      if (toast.parentNode) toast.remove();
    }, 4500);
  }

  function escapeHtml(str) {
    const d = document.createElement('div');
    d.textContent = str || '';
    return d.innerHTML;
  }

  function formatBytes(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
  }

  async function convertImageToCompressedWebP(file, maxDimension, targetMaxBytes) {
    const objectUrl = URL.createObjectURL(file);
    try {
      const img = await new Promise((resolve, reject) => {
        const el = new Image();
        el.onload = () => resolve(el);
        el.onerror = () => reject(new Error('Could not read image file.'));
        el.src = objectUrl;
      });

      let width = img.naturalWidth || img.width;
      let height = img.naturalHeight || img.height;
      if (!width || !height) throw new Error('Invalid image dimensions.');

      if (width > maxDimension || height > maxDimension) {
        const ratio = Math.min(maxDimension / width, maxDimension / height);
        width = Math.max(1, Math.round(width * ratio));
        height = Math.max(1, Math.round(height * ratio));
      }

      const canvas = document.createElement('canvas');
      canvas.width = width;
      canvas.height = height;
      const ctx = canvas.getContext('2d');
      ctx.drawImage(img, 0, 0, width, height);

      const qualities = [0.82, 0.72, 0.6, 0.48, 0.36];
      let blob = null;
      for (const q of qualities) {
        blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/webp', q));
        if (blob && blob.size <= targetMaxBytes) break;
      }

      if (!blob) throw new Error('WebP conversion failed.');
      return blob;
    } finally {
      URL.revokeObjectURL(objectUrl);
    }
  }

  // Login Form
  const loginForm = document.getElementById('admin-login-form');
  if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const errBox = document.getElementById('login-error');
      const fd = new FormData(loginForm);
      const res = await fetch(`${apiUrl}?action=login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          username: fd.get('username'),
          password: fd.get('password'),
        }),
      });
      const data = await res.json();
      if (data.ok) {
        window.location.reload();
      } else if (errBox) {
        errBox.textContent = data.error || 'Login failed';
        errBox.classList.remove('hidden');
      }
    });
    return;
  }

  // Logout
  const logoutBtn = document.getElementById('admin-logout-btn');
  if (logoutBtn) {
    logoutBtn.addEventListener('click', async () => {
      await fetch(`${apiUrl}?action=logout`, { method: 'POST' });
      window.location.reload();
    });
  }

  // Tabs
  const tabBtns = document.querySelectorAll('.admin-tab-btn');
  const tabPanels = document.querySelectorAll('.admin-tab-panel');
  tabBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.getAttribute('data-tab');
      tabBtns.forEach((b) => {
        b.classList.remove('bg-blue-700', 'text-white');
        b.classList.add('text-blue-200', 'hover:bg-white/10');
      });
      btn.classList.add('bg-blue-700', 'text-white');
      btn.classList.remove('text-blue-200', 'hover:bg-white/10');

      tabPanels.forEach((panel) => {
        panel.classList.toggle('hidden', panel.id !== `tab-${target}`);
      });
    });
  });

  // Image Uploaders (WebP Compression + Server Upload + Immediate Save + Toast)
  document.querySelectorAll('.image-uploader-widget').forEach((widget) => {
    const field = widget.getAttribute('data-field');
    const label = widget.getAttribute('data-label') || 'Image';
    const maxDim = parseInt(widget.getAttribute('data-maxdim') || '1400', 10);

    const hiddenInput = widget.querySelector('.uploader-value-input');
    const fileInput = widget.querySelector('.uploader-file-input');
    const dropzone = widget.querySelector('.upload-dropzone');
    const statusText = widget.querySelector('.upload-status-text');
    const inlineBadge = widget.querySelector('.upload-inline-badge');
    const urlInput = widget.querySelector('.uploader-url-input');
    const previewWrap = widget.querySelector('.uploader-preview');
    const previewImg = widget.querySelector('.uploader-preview-img');
    const previewTitle = widget.querySelector('.uploader-preview-title');
    const previewPath = widget.querySelector('.uploader-preview-path');

    const modeUploadBtn = widget.querySelector('.mode-upload');
    const modeLinkBtn = widget.querySelector('.mode-link');
    const uploadPane = widget.querySelector('.upload-pane');
    const linkPane = widget.querySelector('.link-pane');

    modeUploadBtn.addEventListener('click', () => {
      uploadPane.classList.remove('hidden');
      linkPane.classList.add('hidden');
      modeUploadBtn.classList.add('bg-white', 'shadow-sm', 'text-blue-600');
      modeLinkBtn.classList.remove('bg-white', 'shadow-sm', 'text-blue-600');
    });

    modeLinkBtn.addEventListener('click', () => {
      linkPane.classList.remove('hidden');
      uploadPane.classList.add('hidden');
      modeLinkBtn.classList.add('bg-white', 'shadow-sm', 'text-blue-600');
      modeUploadBtn.classList.remove('bg-white', 'shadow-sm', 'text-blue-600');
    });

    dropzone.addEventListener('click', () => fileInput.click());

    urlInput.addEventListener('input', () => {
      const val = urlInput.value.trim();
      hiddenInput.value = val;
      if (val) {
        previewImg.src = val;
        previewPath.textContent = val;
        previewTitle.textContent = '✓ Image URL set';
        previewWrap.classList.remove('hidden');
      }
    });

    fileInput.addEventListener('change', async () => {
      const file = fileInput.files && fileInput.files[0];
      if (!file) return;

      if (!file.type.startsWith('image/')) {
        showToast('Please select a valid image file.', 'error');
        return;
      }

      const originalSize = file.size;
      statusText.textContent = 'Converting to WebP & compressing...';
      dropzone.classList.add('opacity-70', 'pointer-events-none');

      try {
        const webpBlob = await convertImageToCompressedWebP(file, maxDim, 180 * 1024);
        const fd = new FormData();
        fd.append('field', field);
        fd.append('image', webpBlob, `${field}.webp`);

        statusText.textContent = 'Uploading compressed WebP to server...';
        const res = await fetch(`${apiUrl}?action=upload_image`, {
          method: 'POST',
          body: fd,
        });
        const data = await res.json();
        if (!data.ok) throw new Error(data.error || 'Upload failed');

        const resolvedSrc = basePrefix + data.url;
        hiddenInput.value = data.url;
        urlInput.value = data.url;

        previewImg.src = resolvedSrc + '?t=' + Date.now();
        previewPath.textContent = data.url;
        previewTitle.textContent = '✓ Saved as compressed WebP on server';
        previewWrap.classList.remove('hidden');

        const savedPct = originalSize > 0
          ? Math.max(0, Math.round((1 - data.size_bytes / originalSize) * 100))
          : 0;
        const stats = `${formatBytes(originalSize)} → ${formatBytes(data.size_bytes)} WebP${savedPct ? ` (-${savedPct}%)` : ''}`;

        inlineBadge.textContent = `✓ Successfully uploaded & compressed (${stats})`;
        inlineBadge.classList.remove('hidden');
        showToast(`${label} uploaded & saved (${stats})`);

        // If Logo uploaded, immediately update favicon & sidebar logo
        if (field === 'logoImage') {
          document.querySelectorAll('link[rel*="icon"]').forEach((link) => {
            link.href = resolvedSrc;
          });
          const sidebarLogo = document.getElementById('admin-sidebar-logo');
          if (sidebarLogo) sidebarLogo.src = resolvedSrc;
        }
      } catch (err) {
        showToast(err.message || 'Image upload failed', 'error');
      } finally {
        statusText.textContent = 'Click to upload image (Auto-converted to compressed WebP)';
        dropzone.classList.remove('opacity-70', 'pointer-events-none');
        fileInput.value = '';
      }
    });
  });

  // Save General Content
  const generalForm = document.getElementById('general-content-form');
  if (generalForm) {
    generalForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(generalForm);
      const services = String(fd.get('servicesText') || '')
        .split(/\r?\n/)
        .map((s) => s.trim())
        .filter(Boolean);

      const payload = {
        mission: fd.get('mission'),
        vision: fd.get('vision'),
        contactEmail: fd.get('contactEmail'),
        contactPhone: fd.get('contactPhone'),
        contactAddress: fd.get('contactAddress'),
        services,
        logoImage: fd.get('logoImage'),
        bannerImage: fd.get('bannerImage'),
        vcImage: fd.get('vcImage'),
        directorImage: fd.get('directorImage'),
      };

      const res = await fetch(`${apiUrl}?action=save_content`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ content: payload }),
      });
      const data = await res.json();
      if (data.ok) {
        showToast('All content & branding changes saved!');
      } else {
        showToast(data.error || 'Failed to save changes', 'error');
      }
    });
  }

  // Add Staff
  const addStaffForm = document.getElementById('add-staff-form');
  if (addStaffForm) {
    addStaffForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(addStaffForm);
      const res = await fetch(`${apiUrl}?action=add_staff`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: fd.get('name'),
          title: fd.get('title'),
          image: fd.get('staffImage'),
        }),
      });
      const data = await res.json();
      if (data.ok) {
        showToast('Staff member added! Reloading...');
        setTimeout(() => window.location.reload(), 800);
      } else {
        showToast(data.error || 'Please upload or link a staff image', 'error');
      }
    });
  }

  document.querySelectorAll('[data-delete-staff]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const id = btn.getAttribute('data-delete-staff');
      const res = await fetch(`${apiUrl}?action=delete_staff`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id }),
      });
      const data = await res.json();
      if (data.ok) {
        btn.closest('tr').remove();
        showToast('Staff member removed');
      }
    });
  });

  // Add Event
  const addEventForm = document.getElementById('add-event-form');
  if (addEventForm) {
    addEventForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(addEventForm);
      const res = await fetch(`${apiUrl}?action=add_event`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          title: fd.get('title'),
          date: fd.get('date'),
          description: fd.get('description'),
          image: fd.get('eventImage') || '',
        }),
      });
      const data = await res.json();
      if (data.ok) {
        showToast('Event added! Reloading...');
        setTimeout(() => window.location.reload(), 800);
      } else {
        showToast(data.error || 'Failed to add event', 'error');
      }
    });
  }

  document.querySelectorAll('[data-delete-event]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const id = btn.getAttribute('data-delete-event');
      const res = await fetch(`${apiUrl}?action=delete_event`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id }),
      });
      const data = await res.json();
      if (data.ok) {
        btn.closest('.rounded-2xl').remove();
        showToast('Event deleted');
      }
    });
  });

  // Clear AI course cache
  const clearAllCoursesBtn = document.getElementById('clear-all-courses-btn');
  if (clearAllCoursesBtn) {
    clearAllCoursesBtn.addEventListener('click', async () => {
      const res = await fetch(`${apiUrl}?action=clear_course_jobs`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({}),
      });
      const data = await res.json();
      if (data.ok) {
        showToast('Cleared all cached course-career entries');
        setTimeout(() => window.location.reload(), 700);
      }
    });
  }

  document.querySelectorAll('[data-clear-course]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const course = btn.getAttribute('data-clear-course');
      const res = await fetch(`${apiUrl}?action=clear_course_jobs`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ course }),
      });
      const data = await res.json();
      if (data.ok) {
        btn.closest('.rounded-2xl').remove();
        showToast(`Cleared cache for ${course}`);
      }
    });
  });

  // Change Password
  const passForm = document.getElementById('change-password-form');
  if (passForm) {
    passForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(passForm);
      const res = await fetch(`${apiUrl}?action=change_password`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ password: fd.get('password') }),
      });
      const data = await res.json();
      if (data.ok) {
        showToast('Admin password updated successfully!');
        passForm.reset();
      } else {
        showToast(data.error || 'Failed to update password', 'error');
      }
    });
  }
})();
