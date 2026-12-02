<?php
$basePrefix = $basePrefix ?? '';
$allCourses = get_tsu_courses();
?>
<div id="career-modal" class="hidden fixed inset-0 z-[120] bg-slate-950/70 backdrop-blur-sm flex items-start justify-center pt-12 md:pt-16 px-4 pb-10 overflow-y-auto">
  <div class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl overflow-hidden border border-gray-100 my-auto">
    <!-- Modal Header / Search Input -->
    <div class="p-4 md:p-5 border-b border-gray-100 bg-gradient-to-r from-slate-50 to-blue-50/40 flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center flex-shrink-0 shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8"></circle>
          <path d="m21 21-4.3-4.3"></path>
        </svg>
      </div>
      <div class="flex-1">
        <input
          id="career-search-input"
          type="text"
          autocomplete="off"
          placeholder="Search any TSU course (e.g., Computer Science, Nursing, Law, Agric)..."
          class="w-full text-base md:text-lg font-medium outline-none bg-transparent text-gray-900 placeholder-gray-400"
        />
        <p class="text-[11px] text-gray-500 mt-0.5">Free AI Career Explorer — finds Government &amp; Self-Employed opportunities with Nigerian Naira (₦) salary insights</p>
      </div>
      <button
        type="button"
        id="career-modal-close"
        aria-label="Close modal"
        class="p-2 hover:bg-gray-200/70 rounded-full transition-colors text-gray-500"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>

    <!-- Course Suggestions / Quick Picks -->
    <div id="career-suggestions-wrap" class="p-4 md:p-5">
      <div class="flex items-center justify-between mb-3">
        <span id="career-suggestions-label" class="text-xs font-bold uppercase tracking-wider text-gray-400">
          Popular TSU Courses (Select or Type Above)
        </span>
        <span class="text-xs text-blue-600 font-medium"><?= count($allCourses) ?> Programmes Indexed</span>
      </div>
      <div id="career-suggestions-list" class="max-h-80 overflow-y-auto grid sm:grid-cols-2 gap-2"></div>
      <div id="career-custom-trigger" class="hidden mt-3 pt-3 border-t border-gray-100"></div>
    </div>

    <!-- Loading Indicator -->
    <div id="career-loading" class="hidden p-12 flex flex-col items-center justify-center text-gray-600 space-y-4">
      <div class="w-11 h-11 border-4 border-blue-100 border-t-blue-600 rounded-full animate-spin"></div>
      <div class="text-center">
        <p class="text-lg font-bold text-gray-900">Analyzing Career Prospects...</p>
        <p id="career-loading-sub" class="text-sm text-gray-500 mt-1">Matching course skills with Nigerian job market via Free AI</p>
      </div>
    </div>

    <!-- Results Area -->
    <div id="career-results-wrap" class="hidden p-6 md:p-8 bg-gray-50 border-t border-gray-100">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
          <div class="flex items-center gap-2 flex-wrap">
            <h3 class="text-2xl font-extrabold text-gray-900">Career Prospects</h3>
            <span id="career-source-badge" class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800"></span>
          </div>
          <p class="text-gray-600 mt-1">Career pathways for <strong id="career-selected-course" class="text-blue-800"></strong></p>
        </div>
        <div class="flex items-center gap-2">
          <button
            type="button"
            id="career-refresh-ai"
            class="px-3.5 py-2 rounded-xl bg-white border border-gray-200 hover:border-blue-400 text-gray-700 hover:text-blue-700 text-xs font-semibold transition-colors shadow-sm"
          >
            ↻ Refresh with AI
          </button>
          <button
            type="button"
            id="career-back-btn"
            class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition-colors shadow-sm"
          >
            Search Another
          </button>
        </div>
      </div>

      <div class="grid md:grid-cols-2 gap-6">
        <!-- Government Jobs -->
        <div class="space-y-3.5">
          <div class="flex items-center gap-2 text-blue-900 font-bold border-b border-blue-200 pb-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M3 22h18M6 18v-7M10 18v-7M14 18v-7M18 18v-7M12 2 2 7h20z"></path>
            </svg>
            <h4>Government &amp; Public Sector Roles</h4>
          </div>
          <div id="career-gov-list" class="space-y-3"></div>
        </div>

        <!-- Skilled / Self-Employed Jobs -->
        <div class="space-y-3.5">
          <div class="flex items-center gap-2 text-amber-900 font-bold border-b border-amber-200 pb-2">
            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18ZM6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"></path>
            </svg>
            <h4>Skilled &amp; Self-Employed Opportunities</h4>
          </div>
          <div id="career-skilled-list" class="space-y-3"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  window.TSU_CDES_COURSES = <?= json_encode($allCourses, JSON_UNESCAPED_UNICODE) ?>;
  window.TSU_CDES_BASE = <?= json_encode($basePrefix) ?>;
</script>
<script src="<?= h($basePrefix) ?>assets/js/career-ai.js"></script>
