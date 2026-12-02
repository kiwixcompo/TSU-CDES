/**
 * TSU CDES - Navbar Scroll, Reveal Animations & Free Keyless AI Career Finder
 */
(function () {
  const basePrefix = window.TSU_CDES_BASE || '';
  const apiUrl = basePrefix + 'api.php';
  const courses = Array.isArray(window.TSU_CDES_COURSES) ? window.TSU_CDES_COURSES : [];

  // 1. Navbar scroll state & Mobile Drawer
  const navbar = document.getElementById('site-navbar');
  const brandTitle = document.getElementById('nav-brand-title');
  const brandSub = document.getElementById('nav-brand-sub');
  const navLinks = document.querySelectorAll('.nav-link');
  const navCta = document.querySelector('.nav-cta');
  const mobileSearch = document.querySelector('.nav-mobile-search');
  const mobileToggle = document.getElementById('mobile-menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  const iconOpen = document.getElementById('mobile-icon-open');
  const iconClose = document.getElementById('mobile-icon-close');

  function updateNavOnScroll() {
    if (!navbar) return;
    const scrolled = window.scrollY > 24;
    if (scrolled) {
      navbar.classList.remove('glass-nav-top', 'text-white', 'py-3.5');
      navbar.classList.add('glass-nav-scrolled', 'text-gray-900', 'py-2.5');
      if (brandTitle) { brandTitle.classList.remove('text-white'); brandTitle.classList.add('text-blue-950'); }
      if (brandSub) { brandSub.classList.remove('text-blue-200'); brandSub.classList.add('text-gray-500'); }
      navLinks.forEach((el) => { el.classList.remove('text-gray-100'); el.classList.add('text-gray-700'); });
      if (navCta) {
        navCta.classList.remove('bg-white/15', 'text-white', 'border-white/20', 'hover:bg-white/25');
        navCta.classList.add('bg-blue-600', 'text-white', 'border-blue-600', 'hover:bg-blue-700');
      }
      if (mobileSearch) {
        mobileSearch.classList.remove('bg-white/15', 'text-white');
        mobileSearch.classList.add('bg-blue-50', 'text-blue-700');
      }
      if (mobileToggle) {
        mobileToggle.classList.remove('text-white');
        mobileToggle.classList.add('text-gray-900');
      }
    } else {
      navbar.classList.add('glass-nav-top', 'text-white', 'py-3.5');
      navbar.classList.remove('glass-nav-scrolled', 'text-gray-900', 'py-2.5');
      if (brandTitle) { brandTitle.classList.add('text-white'); brandTitle.classList.remove('text-blue-950'); }
      if (brandSub) { brandSub.classList.add('text-blue-200'); brandSub.classList.remove('text-gray-500'); }
      navLinks.forEach((el) => { el.classList.add('text-gray-100'); el.classList.remove('text-gray-700'); });
      if (navCta) {
        navCta.classList.add('bg-white/15', 'text-white', 'border-white/20', 'hover:bg-white/25');
        navCta.classList.remove('bg-blue-600', 'text-white', 'border-blue-600', 'hover:bg-blue-700');
      }
      if (mobileSearch) {
        mobileSearch.classList.add('bg-white/15', 'text-white');
        mobileSearch.classList.remove('bg-blue-50', 'text-blue-700');
      }
      if (mobileToggle) {
        mobileToggle.classList.add('text-white');
        mobileToggle.classList.remove('text-gray-900');
      }
    }
  }

  window.addEventListener('scroll', updateNavOnScroll, { passive: true });
  updateNavOnScroll();

  if (mobileToggle && mobileMenu) {
    mobileToggle.addEventListener('click', () => {
      const hidden = mobileMenu.classList.toggle('hidden');
      if (iconOpen) iconOpen.classList.toggle('hidden', !hidden);
      if (iconClose) iconClose.classList.toggle('hidden', hidden);
    });
    document.querySelectorAll('.mobile-nav-link').forEach((link) => {
      link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
        if (iconOpen) iconOpen.classList.remove('hidden');
        if (iconClose) iconClose.classList.add('hidden');
      });
    });
  }

  // 2. Scroll Reveal Animations
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length > 0) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08 }
    );
    revealEls.forEach((el) => io.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-visible'));
  }

  // 3. Free Keyless AI Career Finder Modal
  const modal = document.getElementById('career-modal');
  const searchInput = document.getElementById('career-search-input');
  const closeBtn = document.getElementById('career-modal-close');
  const suggestionsWrap = document.getElementById('career-suggestions-wrap');
  const suggestionsLabel = document.getElementById('career-suggestions-label');
  const suggestionsList = document.getElementById('career-suggestions-list');
  const customTrigger = document.getElementById('career-custom-trigger');
  const loadingWrap = document.getElementById('career-loading');
  const loadingSub = document.getElementById('career-loading-sub');
  const resultsWrap = document.getElementById('career-results-wrap');
  const selectedCourseEl = document.getElementById('career-selected-course');
  const sourceBadgeEl = document.getElementById('career-source-badge');
  const govListEl = document.getElementById('career-gov-list');
  const skilledListEl = document.getElementById('career-skilled-list');
  const refreshBtn = document.getElementById('career-refresh-ai');
  const backBtn = document.getElementById('career-back-btn');

  let currentCourse = '';

  function openModal() {
    if (!modal) return;
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    if (mobileMenu) mobileMenu.classList.add('hidden');
    showSuggestions();
    setTimeout(() => searchInput && searchInput.focus(), 60);
  }

  function closeModal() {
    if (!modal) return;
    modal.classList.add('hidden');
    document.body.style.overflow = '';
    if (searchInput) searchInput.value = '';
    currentCourse = '';
  }

  document.querySelectorAll('[data-open-career-modal]').forEach((btn) => {
    btn.addEventListener('click', openModal);
  });
  if (closeBtn) closeBtn.addEventListener('click', closeModal);
  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
      closeModal();
    }
  });

  function showSuggestions() {
    if (!suggestionsWrap || !resultsWrap || !loadingWrap) return;
    suggestionsWrap.classList.remove('hidden');
    resultsWrap.classList.add('hidden');
    loadingWrap.classList.add('hidden');
    renderCourseSuggestions(searchInput ? searchInput.value : '');
  }

  function renderCourseSuggestions(rawQuery) {
    if (!suggestionsList) return;
    const q = (rawQuery || '').trim();
    const qLower = q.toLowerCase();

    const matched = q.length > 0
      ? courses.filter((c) => c.toLowerCase().includes(qLower)).slice(0, 12)
      : [
          'B. Sc. Computer Science',
          'BNSc Nursing',
          'LLB Law',
          'B. Sc. Accounting',
          'B. Eng (Hons) Civil Engineering',
          'B. Agric - Agric Economics',
          'B. Sc. Mass Communication',
          'B. Sc. Microbiology',
        ].filter((c) => courses.includes(c));

    if (suggestionsLabel) {
      suggestionsLabel.textContent = q.length > 0
        ? `Matching Courses (${matched.length})`
        : 'Popular TSU Courses (Select or Type Above)';
    }

    suggestionsList.innerHTML = '';
    matched.forEach((course) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'w-full text-left px-3.5 py-2.5 bg-gray-50 hover:bg-blue-50 border border-gray-100 hover:border-blue-200 rounded-xl transition-all text-gray-800 text-sm font-medium flex items-center gap-2.5';
      btn.innerHTML = `
        <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center flex-shrink-0 text-xs font-bold">TSU</span>
        <span class="truncate">${escapeHtml(course)}</span>
      `;
      btn.addEventListener('click', () => selectCourse(course, false));
      suggestionsList.appendChild(btn);
    });

    if (customTrigger) {
      if (q.length > 2 && !matched.some((c) => c.toLowerCase() === qLower)) {
        customTrigger.classList.remove('hidden');
        customTrigger.innerHTML = '';
        const customBtn = document.createElement('button');
        customBtn.type = 'button';
        customBtn.className = 'w-full text-left px-4 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold flex items-center justify-between transition-colors';
        customBtn.innerHTML = `<span>Search AI career paths for "${escapeHtml(q)}"</span><span>→</span>`;
        customBtn.addEventListener('click', () => selectCourse(q, false));
        customTrigger.appendChild(customBtn);
      } else {
        customTrigger.classList.add('hidden');
      }
    }
  }

  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      showSuggestions();
    });
    searchInput.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' && searchInput.value.trim().length > 1) {
        e.preventDefault();
        const q = searchInput.value.trim();
        const exact = courses.find((c) => c.toLowerCase() === q.toLowerCase());
        selectCourse(exact || q, false);
      }
    });
  }

  if (backBtn) {
    backBtn.addEventListener('click', () => {
      if (searchInput) searchInput.value = '';
      showSuggestions();
      setTimeout(() => searchInput && searchInput.focus(), 50);
    });
  }

  if (refreshBtn) {
    refreshBtn.addEventListener('click', () => {
      if (currentCourse) selectCourse(currentCourse, true);
    });
  }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str || '';
    return div.innerHTML;
  }

  function extractJsonArray(rawText) {
    if (!rawText || typeof rawText !== 'string') return null;
    const cleaned = rawText.replace(/```json\s*/gi, '').replace(/```\s*/g, '').trim();
    const match = cleaned.match(/\[[\s\S]*\]/);
    if (!match) return null;
    try {
      const parsed = JSON.parse(match[0]);
      if (Array.isArray(parsed) && parsed.length >= 2) {
        return parsed.map((item) => ({
          title: String(item.title || 'Graduate Specialist'),
          type: String(item.type || '').toLowerCase().includes('gov') ? 'Government' : 'Self-Employed/Skilled',
          salaryRange: String(item.salaryRange || item.salary || '₦120,000 - ₦300,000'),
          description: String(item.description || ''),
        }));
      }
    } catch (_) {}
    return null;
  }

  // Dynamically load Puter.js WITHOUT crossorigin attribute (avoids CORS block)
  function ensurePuterLoaded() {
    return new Promise((resolve) => {
      if (window.puter && window.puter.ai) {
        resolve(true);
        return;
      }
      const existing = document.querySelector('script[src*="js.puter.com"]');
      if (existing) {
        setTimeout(() => resolve(!!(window.puter && window.puter.ai)), 1500);
        return;
      }
      const s = document.createElement('script');
      s.src = 'https://js.puter.com/v2/';
      s.async = true;
      s.onload = () => setTimeout(() => resolve(!!(window.puter && window.puter.ai)), 400);
      s.onerror = () => resolve(false);
      document.head.appendChild(s);
    });
  }

  async function queryPollinationsFreeLLM(prompt) {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), 14000);
    try {
      const res = await fetch('https://text.pollinations.ai/', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        signal: controller.signal,
        body: JSON.stringify({
          model: 'openai',
          jsonMode: true,
          messages: [
            { role: 'system', content: 'You are a Nigerian university career counselor. Reply ONLY with a valid JSON array.' },
            { role: 'user', content: prompt }
          ]
        }),
      });
      if (!res.ok) return null;
      const text = await res.text();
      return extractJsonArray(text);
    } catch (_) {
      return null;
    } finally {
      clearTimeout(timer);
    }
  }

  async function queryPuterFreeLLM(prompt) {
    const ok = await ensurePuterLoaded();
    if (!ok || !window.puter || !window.puter.ai) return null;
    try {
      const timeoutPromise = new Promise((resolve) => setTimeout(() => resolve(null), 9000));
      const chatPromise = window.puter.ai.chat(prompt).then((resp) => {
        const text = typeof resp === 'string' ? resp : (resp?.message?.content || resp?.text || '');
        return extractJsonArray(text);
      });
      return await Promise.race([chatPromise, timeoutPromise]);
    } catch (_) {
      return null;
    }
  }

  // Comprehensive TSU / Nigerian discipline-specific fallback dataset
  function buildLocalNigerianCareerMatch(course) {
    const c = course.toLowerCase();

    if (/computer|software|data science|information and communication|ict/.test(c)) {
      return [
        { title: 'Systems & Software Analyst (NITDA / Federal Civil Service)', type: 'Government', salaryRange: '₦160,000 - ₦320,000', description: 'Maintains e-governance portals, university networks, and digital infrastructure for Nigerian MDAs.' },
        { title: 'Cybersecurity / ICT Officer (CBN, NCC or State ICT Agency)', type: 'Government', salaryRange: '₦220,000 - ₦480,000', description: 'Protects public financial systems, telecommunications compliance, and state digital records.' },
        { title: 'University Technologist / Lecturer II (Public Universities & Polytechnics)', type: 'Government', salaryRange: '₦180,000 - ₦340,000', description: 'Teaches programming, database systems, and supervises undergraduate computing laboratories.' },
        { title: 'Full-Stack Web & Mobile App Developer (Freelance / Agency)', type: 'Self-Employed/Skilled', salaryRange: '₦250,000 - ₦900,000+', description: 'Builds custom business portals, fintech integrations, and mobile apps for Nigerian and remote global clients.' },
        { title: 'Data Analyst & Business Intelligence Consultant', type: 'Self-Employed/Skilled', salaryRange: '₦200,000 - ₦650,000', description: 'Designs dashboards, predictive models, and automated reporting for SMEs, NGOs, and fintechs.' },
        { title: 'UI/UX & SaaS Product Founder / Tech Trainer', type: 'Self-Employed/Skilled', salaryRange: '₦180,000 - ₦600,000', description: 'Runs digital skills bootcamps, IT consulting, and subscription software products.' },
      ];
    }

    if (/nursing|bnsc|medical lab|bmls|public health|environmental health/.test(c)) {
      return [
        { title: 'Clinical / Public Health Officer (Federal Medical Centre & State Hospitals)', type: 'Government', salaryRange: '₦180,000 - ₦380,000', description: 'Provides patient care, diagnostics, or community disease surveillance under Nigerian health ministries.' },
        { title: 'Disease Surveillance / Primary Health Coordinator (NPHCDA / NCDC)', type: 'Government', salaryRange: '₦200,000 - ₦420,000', description: 'Coordinates immunization campaigns, sanitation audits, and epidemiological response across LGAs.' },
        { title: 'Health Inspector / Regulatory Officer (NAFDAC / NESREA)', type: 'Government', salaryRange: '₦190,000 - ₦400,000', description: 'Conducts laboratory quality checks, food/drug safety inspections, and environmental health enforcement.' },
        { title: 'Private Diagnostic Lab / Wellness Clinic Proprietor', type: 'Self-Employed/Skilled', salaryRange: '₦250,000 - ₦850,000', description: 'Operates licensed medical laboratory testing, home nursing care, or maternal wellness services.' },
        { title: 'NGO Public Health & Community Outreach Consultant', type: 'Self-Employed/Skilled', salaryRange: '₦220,000 - ₦600,000', description: 'Consults on WASH, nutrition, and maternal health projects with UNICEF, WHO partners, and local NGOs.' },
        { title: 'Occupational Health & Safety (HSE) Specialist', type: 'Self-Employed/Skilled', salaryRange: '₦180,000 - ₦500,000', description: 'Trains corporate teams and manages workplace health compliance for construction and industrial firms.' },
      ];
    }

    if (/eng|engineering/.test(c)) {
      return [
        { title: 'Pupil / Project Engineer (Federal & State Ministry of Works / Power)', type: 'Government', salaryRange: '₦160,000 - ₦340,000', description: 'Supervises public road, electrification, water, and rural infrastructure projects across Taraba and Nigeria.' },
        { title: 'Technical / Maintenance Engineer (FERMA, Rural Electrification Agency, River Basins)', type: 'Government', salaryRange: '₦190,000 - ₦420,000', description: 'Manages grid rehabilitation, agricultural mechanization, or mineral processing oversight.' },
        { title: 'Standards & Safety Engineer (SON / COREN / NUPRC)', type: 'Government', salaryRange: '₦220,000 - ₦480,000', description: 'Inspects engineering materials, equipment safety standards, and industrial compliance.' },
        { title: 'Solar & Renewable Energy Systems Contractor', type: 'Self-Employed/Skilled', salaryRange: '₦250,000 - ₦800,000', description: 'Designs and installs commercial solar inverters, bore-hole systems, and mini-grids for homes and farms.' },
        { title: 'CAD Design, Structural & Site Supervision Consultant', type: 'Self-Employed/Skilled', salaryRange: '₦220,000 - ₦700,000', description: 'Prepares AutoCAD/SolidWorks drawings, bills of engineering measurement, and private building supervision.' },
        { title: 'Fabrication, Auto-Diagnostics & Equipment Maintenance Workshop', type: 'Self-Employed/Skilled', salaryRange: '₦180,000 - ₦550,000', description: 'Runs specialized machinery repair, agro-processing fabrication, or electrical contracting services.' },
      ];
    }

    if (/agric|forest|home economics|soil/.test(c)) {
      return [
        { title: 'Agricultural Extension / Research Officer (ADP / Federal Ministry of Agriculture)', type: 'Government', salaryRange: '₦130,000 - ₦260,000', description: 'Trains farmers on improved seedlings, pest management, and modern soil conservation in Taraba State.' },
        { title: 'Produce Inspector / Quarantine & Forestry Officer (NAQS / State Forestry)', type: 'Government', salaryRange: '₦140,000 - ₦280,000', description: 'Inspects agricultural exports, livestock health, and forest reserve conservation.' },
        { title: 'Agribusiness Credit & Rural Development Officer (Bank of Agriculture / NIRSAL)', type: 'Government', salaryRange: '₦170,000 - ₦350,000', description: 'Evaluates smallholder farm loans, cooperative support schemes, and value-chain financing.' },
        { title: 'Commercial Crop, Poultry & Livestock Agribusiness Owner', type: 'Self-Employed/Skilled', salaryRange: '₦200,000 - ₦750,000+', description: 'Operates mechanized rice/maize/soybean farming, poultry, fishery, or greenhouse vegetable production.' },
        { title: 'Agro-Input Dealer & Food Processing Entrepreneur', type: 'Self-Employed/Skilled', salaryRange: '₦180,000 - ₦600,000', description: 'Supplies certified seeds/fertilizers or processes cassava, grains, honey, and packaged foods.' },
        { title: 'Farm Management & Agric Value-Chain Consultant', type: 'Self-Employed/Skilled', salaryRange: '₦150,000 - ₦450,000', description: 'Provides soil testing, irrigation setup, and feasibility plans for agricultural investors.' },
      ];
    }

    if (/llb|law/.test(c)) {
      return [
        { title: 'State Counsel / Legal Officer (Ministry of Justice & Judiciary)', type: 'Government', salaryRange: '₦180,000 - ₦380,000', description: 'Represents the state in litigation, drafts public contracts, and prosecutes civil/criminal cases.' },
        { title: 'Legal & Compliance Officer (EFCC, ICPC, Police Legal Unit, Regulatory Agencies)', type: 'Government', salaryRange: '₦220,000 - ₦480,000', description: 'Handles statutory investigations, regulatory compliance, and administrative legal advisory.' },
        { title: 'Magistrate / Legislative Legal Drafter (National & State Assemblies)', type: 'Government', salaryRange: '₦240,000 - ₦500,000', description: 'Presides over lower courts or drafts bills, bylaws, and policy instruments.' },
        { title: 'Private Legal Practitioner / Law Firm Partner', type: 'Self-Employed/Skilled', salaryRange: '₦200,000 - ₦1,000,000+', description: 'Provides litigation, corporate CAC registration, real estate conveyancing, and notary services.' },
        { title: 'Corporate & Startup Legal / IP Consultant', type: 'Self-Employed/Skilled', salaryRange: '₦250,000 - ₦750,000', description: 'Advises businesses on contracts, fintech compliance, trademarks, and dispute mediation.' },
        { title: 'Alternative Dispute Resolution (ADR) & Arbitration Practitioner', type: 'Self-Employed/Skilled', salaryRange: '₦180,000 - ₦550,000', description: 'Facilitates commercial, family, and land dispute settlements outside courtrooms.' },
      ];
    }

    if (/accounting|business|public administration|tourism|economics/.test(c)) {
      return [
        { title: 'Accountant / Auditor (Office of the Accountant-General & FIRS)', type: 'Government', salaryRange: '₦160,000 - ₦360,000', description: 'Manages public sector budgeting, treasury accounts, revenue assessment, and statutory audits.' },
        { title: 'Administrative / Planning Officer (Federal & State Civil Service)', type: 'Government', salaryRange: '₦140,000 - ₦300,000', description: 'Coordinates HR operations, procurement compliance, and policy implementation in MDAs.' },
        { title: 'Banking Supervision / Development Finance Officer (CBN / BOI)', type: 'Government', salaryRange: '₦220,000 - ₦500,000', description: 'Evaluates MSME funding programs, financial compliance, and regional economic statistics.' },
        { title: 'Tax, Bookkeeping & CAC Business Advisory Consultant', type: 'Self-Employed/Skilled', salaryRange: '₦180,000 - ₦650,000', description: 'Handles FIRS tax filings, QuickBooks/Sage bookkeeping, and financial audits for Nigerian SMEs.' },
        { title: 'E-Commerce, Hospitality & Logistics Business Founder', type: 'Self-Employed/Skilled', salaryRange: '₦150,000 - ₦600,000', description: 'Runs retail distribution, travel/event management, or digital commerce ventures.' },
        { title: 'Business Plan, Grant & Procurement Consultant', type: 'Self-Employed/Skilled', salaryRange: '₦160,000 - ₦500,000', description: 'Prepares bankable business plans, NGO grant proposals, and corporate tender documentation.' },
      ];
    }

    if (/\(ed\)|education|library|guidance/.test(c)) {
      return [
        { title: 'Education Officer / Secondary School Teacher (TESCOM / SUBEB / Unity Schools)', type: 'Government', salaryRange: '₦110,000 - ₦240,000', description: 'Teaches subject curricula, mentors students, and coordinates examination readiness across public schools.' },
        { title: 'Guidance Counsellor / Educational Planner (Ministry of Education / NYSC)', type: 'Government', salaryRange: '₦130,000 - ₦260,000', description: 'Provides student career counseling, curriculum inspection, and educational quality assurance.' },
        { title: 'Academic Librarian / Registry Officer (Universities & Polytechnics)', type: 'Government', salaryRange: '₦140,000 - ₦290,000', description: 'Manages digital archives, institutional repositories, and academic administrative records.' },
        { title: 'Private School / Tutorial & Exam Prep Centre Founder', type: 'Self-Employed/Skilled', salaryRange: '₦180,000 - ₦650,000', description: 'Operates WAEC/JAMB coaching centers, early-childhood academies, or weekend STEM clubs.' },
        { title: 'EdTech Content Creator & Online Course Instructor', type: 'Self-Employed/Skilled', salaryRange: '₦150,000 - ₦480,000', description: 'Creates digital lesson notes, instructional videos, and CBT practice platforms for Nigerian students.' },
        { title: 'Educational Consultancy & Study-Abroad Advisor', type: 'Self-Employed/Skilled', salaryRange: '₦140,000 - ₦450,000', description: 'Guides admissions, scholarship applications, and school accreditation setups.' },
      ];
    }

    if (/biochemistry|biotechnology|botany|microbiology|zoology|chemistry|physics|mathematics|statistics/.test(c)) {
      return [
        { title: 'Scientific / Laboratory Officer (NAFDAC, SON, NIMR, Research Institutes)', type: 'Government', salaryRange: '₦160,000 - ₦360,000', description: 'Conducts chemical, microbiological, or statistical quality testing for Nigerian regulatory agencies.' },
        { title: 'Meteorological / Water Quality & Environmental Analyst (NiMet / Ministry of Environment)', type: 'Government', salaryRange: '₦150,000 - ₦320,000', description: 'Monitors water safety, climate data, and industrial environmental compliance.' },
        { title: 'Statistician / Data Officer (NBS / NPC / Public Universities)', type: 'Government', salaryRange: '₦160,000 - ₦340,000', description: 'Collects, models, and publishes demographic, agricultural, and economic survey data.' },
        { title: 'Quality Control & Cosmetic / Food Production Entrepreneur', type: 'Self-Employed/Skilled', salaryRange: '₦180,000 - ₦650,000', description: 'Produces NAFDAC-compliant packaged water, soaps, agro-chemicals, or organic skincare products.' },
        { title: 'Statistical Analysis & Research Data Consultant', type: 'Self-Employed/Skilled', salaryRange: '₦160,000 - ₦500,000', description: 'Performs SPSS, R, and Python data analysis for NGOs, researchers, and market surveys.' },
        { title: 'Private Laboratory & Industrial Testing Services', type: 'Self-Employed/Skilled', salaryRange: '₦200,000 - ₦600,000', description: 'Offers soil, borehole water, and raw material laboratory testing for local manufacturers.' },
      ];
    }

    // Arts, Languages, Mass Comm, Social Sciences (Political Science, Sociology, Peace & Conflict, Geography, History, English, etc.)
    return [
      { title: 'Information / Public Affairs Officer (Federal & State Ministries, FRCN, NTA)', type: 'Government', salaryRange: '₦130,000 - ₦280,000', description: 'Manages public communications, policy briefings, community outreach, and media relations.' },
      { title: 'Administrative / Foreign Service & Conflict Resolution Officer (MDAs, IPCR, INEC)', type: 'Government', salaryRange: '₦150,000 - ₦330,000', description: 'Coordinates civic programs, community peacebuilding, electoral logistics, and public administration.' },
      { title: 'Research & Policy Analyst (Legislative Assemblies & Government Think Tanks)', type: 'Government', salaryRange: '₦160,000 - ₦350,000', description: 'Prepares socio-economic briefs, heritage documentation, and regional development reports.' },
      { title: 'Digital Media, Content Strategy & PR Agency Founder', type: 'Self-Employed/Skilled', salaryRange: '₦180,000 - ₦600,000', description: 'Provides social media management, copywriting, video production, and brand PR for businesses.' },
      { title: 'NGO Project Coordinator & Monitoring/Evaluation (M&E) Consultant', type: 'Self-Employed/Skilled', salaryRange: '₦200,000 - ₦580,000', description: 'Designs, implements, and evaluates humanitarian, governance, and community empowerment grants.' },
      { title: 'Translation, Editing, Publishing & Training Consultant', type: 'Self-Employed/Skilled', salaryRange: '₦140,000 - ₦420,000', description: 'Offers multilingual translation, academic editing, corporate communication, and soft-skills coaching.' },
    ];
  }

  function renderResults(course, jobs, sourceLabel) {
    if (!loadingWrap || !suggestionsWrap || !resultsWrap || !govListEl || !skilledListEl) return;
    loadingWrap.classList.add('hidden');
    suggestionsWrap.classList.add('hidden');
    resultsWrap.classList.remove('hidden');

    if (selectedCourseEl) selectedCourseEl.textContent = course;
    if (sourceBadgeEl) sourceBadgeEl.textContent = sourceLabel;

    const govJobs = jobs.filter((j) => j.type === 'Government');
    const skilledJobs = jobs.filter((j) => j.type !== 'Government');

    const renderCard = (job, accent) => `
      <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 hover:border-${accent}-200 transition-colors">
        <div class="flex items-start justify-between gap-2">
          <h5 class="font-bold text-gray-900 text-sm md:text-base">${escapeHtml(job.title)}</h5>
        </div>
        <p class="inline-block mt-1.5 mb-2 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">${escapeHtml(job.salaryRange)} / month</p>
        <p class="text-sm text-gray-600 leading-relaxed">${escapeHtml(job.description)}</p>
      </div>
    `;

    govListEl.innerHTML = govJobs.length
      ? govJobs.map((j) => renderCard(j, 'blue')).join('')
      : '<p class="text-sm text-gray-500">No government roles listed.</p>';

    skilledListEl.innerHTML = skilledJobs.length
      ? skilledJobs.map((j) => renderCard(j, 'amber')).join('')
      : '<p class="text-sm text-gray-500">No skilled roles listed.</p>';
  }

  async function selectCourse(course, forceRefresh) {
    currentCourse = course;
    if (searchInput) searchInput.value = course;
    if (suggestionsWrap) suggestionsWrap.classList.add('hidden');
    if (resultsWrap) resultsWrap.classList.add('hidden');
    if (loadingWrap) loadingWrap.classList.remove('hidden');

    // 1. Check synced server cache first unless forcing fresh AI refresh
    if (!forceRefresh) {
      if (loadingSub) loadingSub.textContent = 'Checking synced course-career database...';
      try {
        const res = await fetch(`${apiUrl}?action=get_course_jobs&course=${encodeURIComponent(course)}`, { cache: 'no-store' });
        if (res.ok) {
          const data = await res.json();
          if (data?.ok && data?.found && Array.isArray(data?.entry?.jobs) && data.entry.jobs.length > 0) {
            renderResults(course, data.entry.jobs, '✓ Synced AI Match');
            return;
          }
        }
      } catch (_) {}
    }

    const prompt = `Given the university course '${course}' at Taraba State University Nigeria, provide a list of exactly 3 realistic government/public-sector jobs and exactly 3 skilled/self-employed jobs for a graduate in Nigeria. Use accurate job titles, practical descriptions, and realistic monthly salary ranges in Nigerian Naira (₦). Return ONLY a valid JSON array of 6 objects with keys: "title", "type" (must be "Government" or "Self-Employed/Skilled"), "salaryRange", and "description". No markdown or backticks.`;

    // 2. Try Free Keyless Browser LLM (Pollinations)
    if (loadingSub) loadingSub.textContent = 'Querying Free AI for Nigerian career & salary insights...';
    let jobs = await queryPollinationsFreeLLM(prompt);
    let sourceLabel = '✓ Free AI Generated & Synced';
    let provider = 'pollinations';

    // 3. Secondary Free Keyless Browser LLM (Puter without CORS error)
    if (!jobs) {
      if (loadingSub) loadingSub.textContent = 'Switching to backup Free AI provider...';
      jobs = await queryPuterFreeLLM(prompt);
      provider = 'puter';
    }

    // 4. Intelligent Nigerian/TSU Course Fallback
    if (!jobs) {
      jobs = buildLocalNigerianCareerMatch(course);
      sourceLabel = '✓ TSU Career Match (Synced)';
      provider = 'tsu-curated';
    }

    // 5. Sync searched course + jobs to server JSON so future searches are instant
    try {
      await fetch(`${apiUrl}?action=save_course_jobs`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ course, jobs, provider }),
      });
    } catch (_) {}

    renderResults(course, jobs, sourceLabel);
  }
})();
