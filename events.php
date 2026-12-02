<?php
require_once __DIR__ . '/includes/bootstrap.php';

$basePrefix = $basePrefix ?? '';
$activePage = 'events';
$content = load_site_content();
$pageTitle = 'Events | CDES Taraba State University';
$pageDesc = 'Workshops, seminars, and career fairs organized by CDES Taraba State University.';

$events = $content['events'] ?? [];
usort($events, function ($a, $b) {
    return strtotime($b['date'] ?? '1970-01-01') <=> strtotime($a['date'] ?? '1970-01-01');
});

include __DIR__ . '/includes/head.php';
?>
<body id="top" class="antialiased bg-gray-50 text-gray-900 min-h-screen flex flex-col">
  <?php include __DIR__ . '/includes/navbar.php'; ?>

  <main class="flex-1 pt-28 pb-20">
    <div class="container mx-auto px-4 md:px-6 max-w-5xl">
      <div class="text-center mb-12">
        <span class="text-xs font-extrabold text-blue-600 uppercase tracking-widest">CDES Calendar</span>
        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 mt-2 mb-4 tracking-tight">Upcoming &amp; Past Events</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          Stay updated with workshops, seminars, and career fairs designed to accelerate your employability.
        </p>

        <!-- Filter Buttons -->
        <div class="mt-8 inline-flex bg-white p-1.5 rounded-2xl border border-gray-200 shadow-sm gap-1">
          <button type="button" data-filter="all" class="ev-filter-btn px-4 py-2 rounded-xl text-sm font-semibold bg-blue-600 text-white transition-colors">All Events</button>
          <button type="button" data-filter="upcoming" class="ev-filter-btn px-4 py-2 rounded-xl text-sm font-semibold text-gray-600 hover:text-gray-900 transition-colors">Upcoming</button>
          <button type="button" data-filter="concluded" class="ev-filter-btn px-4 py-2 rounded-xl text-sm font-semibold text-gray-600 hover:text-gray-900 transition-colors">Concluded</button>
        </div>
      </div>

      <div id="events-grid" class="grid gap-7">
        <?php if (empty($events)): ?>
          <div class="text-center py-20 bg-white rounded-3xl shadow-sm border border-gray-100">
            <h3 class="text-2xl font-bold text-gray-900 mb-2">No Events Found</h3>
            <p class="text-gray-500">Check back later for upcoming events.</p>
          </div>
        <?php else: ?>
          <?php foreach ($events as $event): ?>
            <?php
              $ts = strtotime($event['date'] ?? '');
              $isConcluded = $ts !== false && $ts < strtotime('today');
              $evImg = resolve_media_url($event['image'] ?? '', $basePrefix);
              $statusKey = $isConcluded ? 'concluded' : 'upcoming';
            ?>
            <article
              data-status="<?= $statusKey ?>"
              class="event-card bg-white rounded-3xl p-6 md:p-8 shadow-sm border transition-all <?= $isConcluded ? 'border-gray-200 opacity-85' : 'border-blue-100 hover:shadow-md hover:border-blue-200' ?>"
            >
              <div class="flex flex-col md:flex-row gap-6 md:gap-8 items-start">
                <!-- Date Block -->
                <div class="flex-shrink-0 w-24 h-24 rounded-2xl flex flex-col items-center justify-center text-center shadow-inner <?= $isConcluded ? 'bg-gray-100 text-gray-500' : 'bg-blue-50 text-blue-700' ?>">
                  <span class="text-xs font-bold uppercase tracking-wider"><?= $ts ? date('M', $ts) : 'TBA' ?></span>
                  <span class="text-3xl font-black leading-none my-1"><?= $ts ? date('d', $ts) : '--' ?></span>
                  <span class="text-xs font-semibold"><?= $ts ? date('Y', $ts) : '' ?></span>
                </div>

                <!-- Event Body -->
                <div class="flex-1 w-full">
                  <div class="flex flex-wrap items-center gap-3 mb-2">
                    <h2 class="text-2xl font-bold <?= $isConcluded ? 'text-gray-700' : 'text-gray-900' ?>">
                      <?= h($event['title']) ?>
                    </h2>
                    <?php if ($isConcluded): ?>
                      <span class="px-3 py-0.5 bg-gray-100 text-gray-600 text-xs font-bold uppercase tracking-wider rounded-full border border-gray-200">
                        Concluded
                      </span>
                    <?php else: ?>
                      <span class="px-3 py-0.5 bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wider rounded-full border border-emerald-200">
                        Upcoming
                      </span>
                    <?php endif; ?>
                  </div>

                  <p class="text-base md:text-lg leading-relaxed mb-5 <?= $isConcluded ? 'text-gray-500' : 'text-gray-600' ?>">
                    <?= h($event['description']) ?>
                  </p>

                  <?php if ($evImg !== ''): ?>
                    <div class="relative w-full h-52 md:h-72 rounded-2xl overflow-hidden mb-5 bg-gray-100">
                      <img src="<?= h($evImg) ?>" alt="<?= h($event['title']) ?>" class="w-full h-full object-cover" referrerpolicy="no-referrer" />
                    </div>
                  <?php endif; ?>

                  <div class="flex flex-wrap gap-5 text-sm font-medium">
                    <div class="flex items-center gap-2 <?= $isConcluded ? 'text-gray-400' : 'text-blue-600' ?>">
                      <span>🕒</span>
                      <span>9:00 AM - 4:00 PM</span>
                    </div>
                    <div class="flex items-center gap-2 <?= $isConcluded ? 'text-gray-400' : 'text-emerald-600' ?>">
                      <span>📍</span>
                      <span>TSU Main Campus, Jalingo</span>
                    </div>
                  </div>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <footer class="bg-slate-950 text-gray-400 py-8 border-t border-slate-900 text-sm">
    <div class="container mx-auto px-6 max-w-7xl flex flex-col sm:flex-row justify-between items-center gap-4">
      <p>&copy; <?= date('Y') ?> CDES Taraba State University</p>
      <div class="flex gap-5">
        <a href="<?= h($basePrefix) ?>./" class="hover:text-white transition-colors">Home</a>
        <a href="<?= h($basePrefix) ?>admin/" class="hover:text-white transition-colors text-blue-400">Admin Login</a>
      </div>
    </div>
  </footer>

  <?php include __DIR__ . '/includes/search-modal.php'; ?>

  <script>
    document.querySelectorAll('.ev-filter-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.getAttribute('data-filter');
        document.querySelectorAll('.ev-filter-btn').forEach((b) => {
          b.classList.remove('bg-blue-600', 'text-white');
          b.classList.add('text-gray-600');
        });
        btn.classList.add('bg-blue-600', 'text-white');
        btn.classList.remove('text-gray-600');

        document.querySelectorAll('.event-card').forEach((card) => {
          const status = card.getAttribute('data-status');
          if (filter === 'all' || status === filter) {
            card.classList.remove('hidden');
          } else {
            card.classList.add('hidden');
          }
        });
      });
    });
  </script>
</body>
</html>
