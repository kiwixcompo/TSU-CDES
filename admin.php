<?php
require_once __DIR__ . '/includes/bootstrap.php';

$basePrefix = $basePrefix ?? '';
$content = load_site_content();
$isAuth = is_admin_authenticated();
$syncedCourses = load_course_jobs();
$pageTitle = 'Admin | CDES Taraba State University';
$pageDesc = 'CDES Content Management System';

include __DIR__ . '/includes/head.php';

function render_image_uploader(string $field, string $label, string $value, string $basePrefix, int $maxDim = 1400): void {
    $previewUrl = resolve_media_url($value, $basePrefix);
    ?>
    <div class="image-uploader-widget bg-gray-50/70 border border-gray-200 rounded-2xl p-4 space-y-3" data-field="<?= h($field) ?>" data-label="<?= h($label) ?>" data-maxdim="<?= $maxDim ?>">
      <div class="flex items-center justify-between gap-2">
        <label class="block text-sm font-bold text-gray-800"><?= h($label) ?></label>
        <div class="flex bg-gray-200/70 rounded-lg p-0.5">
          <button type="button" class="mode-btn mode-upload px-3 py-1 text-xs font-semibold rounded-md bg-white shadow-sm text-blue-600">Upload</button>
          <button type="button" class="mode-btn mode-link px-3 py-1 text-xs font-semibold rounded-md text-gray-600 hover:text-gray-900">Link</button>
        </div>
      </div>

      <input type="hidden" class="uploader-value-input" name="<?= h($field) ?>" value="<?= h($value) ?>" />

      <div class="upload-pane">
        <input type="file" accept="image/*" class="uploader-file-input hidden" />
        <div class="upload-dropzone w-full px-4 py-5 rounded-xl border-2 border-dashed border-gray-300 hover:border-blue-500 hover:bg-blue-50/60 transition-all cursor-pointer flex flex-col items-center justify-center gap-1.5 text-center bg-white">
          <span class="upload-status-icon text-blue-600 font-bold text-lg">⬆</span>
          <span class="upload-status-text text-xs md:text-sm text-gray-600 font-medium">
            Click to upload image (Auto-converted to compressed WebP)
          </span>
        </div>
        <div class="upload-inline-badge hidden mt-2 bg-emerald-50 border border-emerald-200 text-emerald-700 px-3 py-2 rounded-lg text-xs font-semibold"></div>
      </div>

      <div class="link-pane hidden">
        <input type="url" class="uploader-url-input w-full px-3.5 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-white text-sm" placeholder="https://..." value="<?= h($value) ?>" />
      </div>

      <div class="uploader-preview flex items-center gap-3 p-2.5 bg-white border border-gray-200 rounded-xl <?= $previewUrl === '' ? 'hidden' : '' ?>">
        <img src="<?= h($previewUrl) ?>" alt="<?= h($label) ?>" class="uploader-preview-img w-12 h-12 rounded-lg object-cover border border-gray-200 flex-shrink-0 bg-gray-100" referrerpolicy="no-referrer" />
        <div class="min-w-0 flex-1">
          <p class="text-xs font-semibold text-gray-800 uploader-preview-title">
            <?= strpos($value, '.webp') !== false ? '✓ Saved as compressed WebP on server' : '✓ Active image' ?>
          </p>
          <p class="text-[11px] text-gray-400 truncate uploader-preview-path"><?= h($value) ?></p>
        </div>
      </div>
    </div>
    <?php
}
?>
<body class="antialiased bg-gray-50 text-gray-900 min-h-screen">

  <!-- Global Floating Toast Notification -->
  <div id="admin-toast-container" class="fixed top-5 right-5 z-[200] space-y-2 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

  <?php if (!$isAuth): ?>
    <div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-slate-100 to-blue-50">
      <div class="bg-white p-8 rounded-3xl shadow-xl max-w-md w-full border border-gray-100">
        <div class="flex justify-center mb-5">
          <?php $logoSrc = resolve_media_url($content['logoImage'] ?? '', $basePrefix); ?>
          <?php if ($logoSrc !== ''): ?>
            <img src="<?= h($logoSrc) ?>" alt="CDES Logo" class="w-16 h-16 rounded-full object-cover shadow-md border-2 border-blue-100" />
          <?php else: ?>
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-extrabold">CDES</div>
          <?php endif; ?>
        </div>
        <h1 class="text-2xl font-extrabold text-center text-gray-900">Admin Login</h1>
        <p class="text-center text-gray-500 text-sm mt-1 mb-7">CDES Taraba State University</p>

        <div id="login-error" class="hidden bg-red-50 text-red-600 p-3 rounded-xl mb-5 text-sm font-semibold text-center border border-red-100"></div>

        <form id="admin-login-form" class="space-y-4">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Username</label>
            <input type="text" name="username" required placeholder="Enter username" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white" />
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
            <input type="password" name="password" required placeholder="Enter password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white" />
          </div>
          <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-colors shadow-md cursor-pointer">
            Sign In
          </button>
        </form>
        <div class="mt-6 text-center">
          <a href="<?= h($basePrefix) ?>./" class="text-sm font-medium text-blue-600 hover:underline">← Return to Website</a>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="min-h-screen flex flex-col md:flex-row">
      <!-- Sidebar -->
      <aside class="w-full md:w-64 bg-tsu-navy text-white flex-shrink-0 shadow-xl flex flex-col justify-between md:min-h-screen">
        <div>
          <div class="p-6 border-b border-white/10 flex items-center gap-3">
            <?php $logoSrc = resolve_media_url($content['logoImage'] ?? '', $basePrefix); ?>
            <?php if ($logoSrc !== ''): ?>
              <img id="admin-sidebar-logo" src="<?= h($logoSrc) ?>" alt="Logo" class="w-10 h-10 rounded-full object-cover border border-white/20 bg-white" />
            <?php endif; ?>
            <div>
              <h2 class="text-lg font-extrabold tracking-tight">CDES Admin</h2>
              <p class="text-blue-200 text-xs">No-Node PHP CMS</p>
            </div>
          </div>

          <nav class="p-4 space-y-1.5">
            <button type="button" data-tab="content" class="admin-tab-btn w-full text-left px-4 py-3 rounded-xl font-semibold text-sm bg-blue-700 text-white transition-colors">General Content</button>
            <button type="button" data-tab="staff" class="admin-tab-btn w-full text-left px-4 py-3 rounded-xl font-semibold text-sm text-blue-200 hover:bg-white/10 transition-colors">Staff Directory</button>
            <button type="button" data-tab="events" class="admin-tab-btn w-full text-left px-4 py-3 rounded-xl font-semibold text-sm text-blue-200 hover:bg-white/10 transition-colors">Events Management</button>
            <button type="button" data-tab="courses" class="admin-tab-btn w-full text-left px-4 py-3 rounded-xl font-semibold text-sm text-blue-200 hover:bg-white/10 transition-colors">Synced AI Courses</button>
            <button type="button" data-tab="settings" class="admin-tab-btn w-full text-left px-4 py-3 rounded-xl font-semibold text-sm text-blue-200 hover:bg-white/10 transition-colors">Settings</button>
          </nav>
        </div>

        <div class="p-4 border-t border-white/10 space-y-2">
          <a href="<?= h($basePrefix) ?>./" class="block w-full text-center px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white rounded-xl text-sm font-semibold transition-colors">
            View Website
          </a>
          <button type="button" id="admin-logout-btn" class="w-full px-4 py-2.5 text-red-300 hover:bg-red-900/30 rounded-xl text-sm font-semibold transition-colors cursor-pointer">
            Logout
          </button>
        </div>
      </aside>

      <!-- Main Workspace -->
      <main class="flex-1 p-6 md:p-10 overflow-y-auto">
        <div class="max-w-5xl mx-auto">

          <!-- TAB: General Content -->
          <section id="tab-content" class="admin-tab-panel space-y-8">
            <div>
              <h1 class="text-3xl font-extrabold text-gray-900">General Content &amp; Media</h1>
              <p class="text-sm text-gray-500 mt-1">All uploaded images are automatically converted to compressed WebP and saved to the server.</p>
            </div>

            <form id="general-content-form" class="space-y-8">
              <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100 space-y-5">
                <h2 class="text-xl font-bold text-gray-900">Institutional Text &amp; Contact</h2>

                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Mission Statement</label>
                  <textarea name="mission" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white"><?= h($content['mission']) ?></textarea>
                </div>

                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Vision Statement</label>
                  <textarea name="vision" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white"><?= h($content['vision']) ?></textarea>
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                  <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Contact Email</label>
                    <input type="email" name="contactEmail" value="<?= h($content['contactEmail']) ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white" />
                  </div>
                  <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Contact Phone</label>
                    <input type="text" name="contactPhone" value="<?= h($content['contactPhone']) ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white" />
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Contact Address</label>
                  <input type="text" name="contactAddress" value="<?= h($content['contactAddress']) ?>" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white" />
                </div>

                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Services Offered (one per line)</label>
                  <textarea name="servicesText" rows="5" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white text-sm"><?= h(implode("\n", $content['services'] ?? [])) ?></textarea>
                </div>
              </div>

              <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100 space-y-5">
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Site Images &amp; Branding</h2>
                  <p class="text-xs text-gray-500 mt-1">Uploading the Logo Image also updates the website favicon across all pages.</p>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                  <?php
                    render_image_uploader('logoImage', 'Logo Image (Updates Favicon)', $content['logoImage'] ?? '', $basePrefix, 512);
                    render_image_uploader('bannerImage', 'Hero Banner Image', $content['bannerImage'] ?? '', $basePrefix, 1600);
                    render_image_uploader('vcImage', 'Vice-Chancellor Image', $content['vcImage'] ?? '', $basePrefix, 800);
                    render_image_uploader('directorImage', 'Director Image', $content['directorImage'] ?? '', $basePrefix, 800);
                  ?>
                </div>
              </div>

              <button type="submit" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md transition-colors cursor-pointer">
                Save All Changes
              </button>
            </form>
          </section>

          <!-- TAB: Staff Directory -->
          <section id="tab-staff" class="admin-tab-panel hidden space-y-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Staff Directory</h1>

            <form id="add-staff-form" class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100 space-y-6">
              <h2 class="text-xl font-bold text-gray-900">Add New Staff Member</h2>
              <div class="grid md:grid-cols-2 gap-5">
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name</label>
                  <input type="text" name="name" required placeholder="e.g. Dr. John Doe" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white" />
                </div>
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Title / Role</label>
                  <input type="text" name="title" required placeholder="e.g. Admin Officer" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white" />
                </div>
              </div>
              <?php render_image_uploader('staffImage', 'Staff Portrait Image', '', $basePrefix, 800); ?>
              <button type="submit" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition-colors shadow-sm cursor-pointer">
                + Add Staff Member
              </button>
            </form>

            <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100">
              <h2 class="text-xl font-bold text-gray-900 mb-5">Current Staff</h2>
              <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="border-b border-gray-200 text-gray-500 text-xs uppercase tracking-wider">
                      <th class="pb-3 font-semibold">Photo</th>
                      <th class="pb-3 font-semibold">Name</th>
                      <th class="pb-3 font-semibold">Title</th>
                      <th class="pb-3 font-semibold text-right">Action</th>
                    </tr>
                  </thead>
                  <tbody id="staff-table-body" class="divide-y divide-gray-100">
                    <?php foreach (($content['staff'] ?? []) as $member): ?>
                      <?php $mImg = resolve_media_url($member['image'] ?? '', $basePrefix); ?>
                      <tr class="hover:bg-gray-50">
                        <td class="py-3.5">
                          <img src="<?= h($mImg) ?>" alt="<?= h($member['name']) ?>" class="w-11 h-11 rounded-full object-cover border border-gray-200" />
                        </td>
                        <td class="py-3.5 font-semibold text-gray-900"><?= h($member['name']) ?></td>
                        <td class="py-3.5 text-sm text-gray-600"><?= h($member['title']) ?></td>
                        <td class="py-3.5 text-right">
                          <button type="button" data-delete-staff="<?= h($member['id']) ?>" class="px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 rounded-lg cursor-pointer">Delete</button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </section>

          <!-- TAB: Events Management -->
          <section id="tab-events" class="admin-tab-panel hidden space-y-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Events Management</h1>

            <form id="add-event-form" class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100 space-y-6">
              <h2 class="text-xl font-bold text-gray-900">Add New Event</h2>
              <div class="grid md:grid-cols-2 gap-5">
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Event Title</label>
                  <input type="text" name="title" required placeholder="e.g. Annual Career Fair" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white" />
                </div>
                <div>
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Date</label>
                  <input type="date" name="date" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white" />
                </div>
                <div class="md:col-span-2">
                  <label class="block text-sm font-semibold text-gray-700 mb-1.5">Description</label>
                  <textarea name="description" rows="3" required placeholder="Brief description..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white"></textarea>
                </div>
              </div>
              <?php render_image_uploader('eventImage', 'Event Banner Image (Optional)', '', $basePrefix, 1200); ?>
              <button type="submit" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition-colors shadow-sm cursor-pointer">
                + Add Event
              </button>
            </form>

            <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100">
              <h2 class="text-xl font-bold text-gray-900 mb-5">Manage Events</h2>
              <div id="events-list-admin" class="space-y-4">
                <?php foreach (($content['events'] ?? []) as $ev): ?>
                  <div class="flex justify-between items-start gap-4 p-4 border border-gray-100 rounded-2xl">
                    <div>
                      <h4 class="font-bold text-gray-900"><?= h($ev['title']) ?></h4>
                      <p class="text-xs text-blue-600 font-semibold mt-0.5 mb-1.5"><?= h($ev['date']) ?></p>
                      <p class="text-sm text-gray-600"><?= h($ev['description']) ?></p>
                    </div>
                    <button type="button" data-delete-event="<?= h($ev['id']) ?>" class="px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 rounded-lg flex-shrink-0 cursor-pointer">Delete</button>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </section>

          <!-- TAB: Synced AI Courses -->
          <section id="tab-courses" class="admin-tab-panel hidden space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
              <div>
                <h1 class="text-3xl font-extrabold text-gray-900">Synced AI Course-Career Cache</h1>
                <p class="text-sm text-gray-500 mt-1">Courses searched via the Free AI Explorer are synced here for fast future lookups.</p>
              </div>
              <button type="button" id="clear-all-courses-btn" class="px-4 py-2.5 bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-sm rounded-xl border border-red-200 cursor-pointer">
                Clear All Cached Courses
              </button>
            </div>

            <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100 space-y-4">
              <?php if (empty($syncedCourses)): ?>
                <p class="text-gray-500 text-sm text-center py-8">No courses have been searched and synced yet. Try searching a course on the main website!</p>
              <?php else: ?>
                <?php foreach ($syncedCourses as $courseName => $entry): ?>
                  <div class="p-4 border border-gray-100 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                      <h3 class="font-bold text-gray-900"><?= h($courseName) ?></h3>
                      <p class="text-xs text-gray-500 mt-0.5">
                        <?= count($entry['jobs'] ?? []) ?> synced career roles · Provider: <span class="font-semibold text-blue-600"><?= h($entry['provider'] ?? 'ai') ?></span>
                      </p>
                    </div>
                    <button type="button" data-clear-course="<?= h($courseName) ?>" class="px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 rounded-lg self-start sm:self-center cursor-pointer">
                      Remove Cache
                    </button>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </section>

          <!-- TAB: Settings -->
          <section id="tab-settings" class="admin-tab-panel hidden space-y-6">
            <h1 class="text-3xl font-extrabold text-gray-900">Security Settings</h1>
            <form id="change-password-form" class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-gray-100 max-w-lg space-y-5">
              <h2 class="text-xl font-bold text-gray-900">Change Admin Password</h2>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">New Password (min 8 characters)</label>
                <input type="password" name="password" minlength="8" required placeholder="Enter new password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white" />
              </div>
              <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-sm cursor-pointer">
                Update Password
              </button>
            </form>
          </section>

        </div>
      </main>
    </div>
  <?php endif; ?>

  <script>
    window.TSU_CDES_BASE = <?= json_encode($basePrefix) ?>;
  </script>
  <script src="<?= h($basePrefix) ?>assets/js/admin.js"></script>
</body>
</html>
