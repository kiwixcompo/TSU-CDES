<?php
$activePage = $activePage ?? 'home';
$basePrefix = $basePrefix ?? '';
$logoSrc = resolve_media_url($content['logoImage'] ?? '', $basePrefix);
$isHome = ($activePage === 'home');

$navLinks = [
    ['name' => 'Home', 'href' => $isHome ? '#home' : $basePrefix . './'],
    ['name' => 'About', 'href' => $isHome ? '#about' : $basePrefix . './#about'],
    ['name' => 'Staff Directory', 'href' => $isHome ? '#staff' : $basePrefix . './#staff'],
    ['name' => 'Events', 'href' => $activePage === 'events' ? '#top' : $basePrefix . 'events/'],
    ['name' => 'Contact', 'href' => $isHome ? '#contact' : $basePrefix . './#contact'],
];
?>
<nav id="site-navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 glass-nav-top text-white py-3.5">
  <div class="container mx-auto px-4 md:px-6 max-w-7xl flex justify-between items-center gap-4">
    <a href="<?= h($isHome ? '#home' : $basePrefix . './') ?>" class="flex items-center gap-3 group">
      <?php if ($logoSrc !== ''): ?>
        <div class="relative w-10 h-10 md:w-11 md:h-11 rounded-full overflow-hidden bg-white shadow-sm flex-shrink-0 ring-2 ring-white/25">
          <img id="nav-logo-img" src="<?= h($logoSrc) ?>" alt="TSU CDES Logo" class="w-full h-full object-cover" referrerpolicy="no-referrer" />
        </div>
      <?php else: ?>
        <div class="w-10 h-10 md:w-11 md:h-11 rounded-full bg-white text-blue-900 flex items-center justify-center font-extrabold text-sm shadow-sm">
          CDES
        </div>
      <?php endif; ?>
      <div class="leading-tight">
        <span id="nav-brand-title" class="font-extrabold text-lg md:text-xl tracking-tight text-white transition-colors">CDES</span>
        <span id="nav-brand-sub" class="hidden sm:inline text-xs font-medium text-blue-200 ml-1.5 transition-colors">Taraba State University</span>
      </div>
    </a>

    <!-- Desktop Links -->
    <div class="hidden lg:flex items-center gap-7">
      <?php foreach ($navLinks as $link): ?>
        <a
          href="<?= h($link['href']) ?>"
          class="nav-link text-sm font-medium text-gray-100 hover:text-blue-400 transition-colors"
        >
          <?= h($link['name']) ?>
        </a>
      <?php endforeach; ?>

      <button
        type="button"
        data-open-career-modal
        class="nav-cta flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 text-white text-sm font-semibold transition-all border border-white/20 shadow-sm cursor-pointer"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8"></circle>
          <path d="m21 21-4.3-4.3"></path>
        </svg>
        <span>Explore Careers by Course</span>
      </button>
    </div>

    <!-- Mobile Controls -->
    <div class="lg:hidden flex items-center gap-2.5">
      <button
        type="button"
        data-open-career-modal
        aria-label="Explore Careers by Course"
        class="nav-mobile-search p-2 rounded-full bg-white/15 text-white hover:bg-white/25 transition-colors"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8"></circle>
          <path d="m21 21-4.3-4.3"></path>
        </svg>
      </button>
      <button
        type="button"
        id="mobile-menu-toggle"
        aria-label="Toggle Menu"
        class="p-2 rounded-lg text-white hover:bg-white/10 transition-colors"
      >
        <svg id="mobile-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
        <svg id="mobile-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>
  </div>

  <!-- Mobile Dropdown -->
  <div id="mobile-menu" class="hidden lg:hidden bg-white text-gray-800 shadow-xl border-t border-gray-100 mt-3 px-4 py-4 space-y-2">
    <?php foreach ($navLinks as $link): ?>
      <a
        href="<?= h($link['href']) ?>"
        class="mobile-nav-link block px-3 py-2.5 rounded-xl font-medium hover:bg-blue-50 hover:text-blue-700 transition-colors"
      >
        <?= h($link['name']) ?>
      </a>
    <?php endforeach; ?>
    <button
      type="button"
      data-open-career-modal
      class="w-full mt-2 flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-blue-600 text-white font-semibold text-sm hover:bg-blue-700 transition-colors"
    >
      Explore Careers by Course (Free AI)
    </button>
  </div>
</nav>
