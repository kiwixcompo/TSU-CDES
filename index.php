<?php
require_once __DIR__ . '/includes/bootstrap.php';

$basePrefix = '';
$activePage = 'home';
$content = load_site_content();
$pageTitle = 'CDES | Taraba State University';
$pageDesc = 'Directorate of Career Development and Employability Services, Taraba State University, Jalingo';

$staffList = $content['staff'] ?? [];
$vc = [
    'id' => 'vc',
    'name' => 'Prof. Sunday Paul Bako',
    'title' => 'Vice-Chancellor',
    'image' => $content['vcImage'] ?? '',
];
$director = [
    'id' => 'dir',
    'name' => 'Prof. Naomi Nuhu Adamu',
    'title' => 'Director',
    'image' => $content['directorImage'] ?? '',
];

foreach ($staffList as $member) {
    $t = (string)($member['title'] ?? '');
    if (stripos($t, 'Vice-Chancellor') !== false) {
        $vc = $member;
    } elseif (stripos($t, 'Director') !== false && stripos($t, 'Deputy') === false) {
        $director = $member;
    }
}

$otherStaff = array_values(array_filter($staffList, function ($s) use ($vc, $director) {
    return ($s['id'] ?? '') !== ($vc['id'] ?? '') && ($s['id'] ?? '') !== ($director['id'] ?? '');
}));

$events = $content['events'] ?? [];
usort($events, function ($a, $b) {
    return strtotime($b['date'] ?? '1970-01-01') <=> strtotime($a['date'] ?? '1970-01-01');
});
$previewEvents = array_slice($events, 0, 3);

$bannerSrc = resolve_media_url($content['bannerImage'] ?? '', $basePrefix);
$directorSrc = resolve_media_url($director['image'] ?: ($content['directorImage'] ?? ''), $basePrefix);
$vcSrc = resolve_media_url($vc['image'] ?: ($content['vcImage'] ?? ''), $basePrefix);

include __DIR__ . '/includes/head.php';
?>
<body class="antialiased bg-gray-50 text-gray-900">
  <?php include __DIR__ . '/includes/navbar.php'; ?>

  <!-- Hero Section -->
  <section id="home" class="relative min-h-[640px] lg:min-h-[720px] flex items-center justify-center overflow-hidden bg-tsu-navy pt-20 pb-24">
    <?php if ($bannerSrc !== ''): ?>
      <img
        src="<?= h($bannerSrc) ?>"
        alt="Taraba State University Campus"
        class="absolute inset-0 w-full h-full object-cover"
        referrerpolicy="no-referrer"
      />
    <?php endif; ?>
    <div class="absolute inset-0 bg-slate-950/60"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/40 to-blue-950/65"></div>

    <div class="relative z-10 container mx-auto px-4 md:px-6 max-w-6xl text-center">
      <div class="inline-flex items-center gap-2 py-1.5 px-4 rounded-full bg-white/10 text-blue-100 text-xs md:text-sm font-semibold tracking-wider uppercase mb-6 border border-white/20 backdrop-blur-md">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        Taraba State University, Jalingo
      </div>

      <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6 tracking-tight drop-shadow-lg">
        Directorate of Career Development &amp; Employability Services
      </h1>

      <p class="text-lg md:text-xl text-blue-100/95 max-w-3xl mx-auto font-medium leading-relaxed mb-10">
        Empowering students and graduates with real-world skills, industry linkages, and AI-guided career pathways.
      </p>

      <div class="flex flex-wrap items-center justify-center gap-4">
        <button
          type="button"
          data-open-career-modal
          class="px-7 py-4 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm md:text-base shadow-xl shadow-blue-950/40 transition-all hover:-translate-y-0.5 flex items-center gap-2.5 cursor-pointer"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.3-4.3"></path>
          </svg>
          <span>Explore Careers by Course (Free AI)</span>
        </button>

        <a
          href="events/"
          class="px-7 py-4 rounded-2xl bg-white/15 hover:bg-white/25 text-white font-bold text-sm md:text-base border border-white/25 backdrop-blur-md transition-all hover:-translate-y-0.5"
        >
          View Upcoming Events
        </a>
      </div>

      <!-- Quick Stats Bar -->
      <div class="mt-14 grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto">
        <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 text-left">
          <p class="text-2xl font-extrabold text-white"><?= count(get_tsu_courses()) ?>+</p>
          <p class="text-xs text-blue-100/80 font-medium mt-0.5">TSU Courses Mapped</p>
        </div>
        <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 text-left">
          <p class="text-2xl font-extrabold text-emerald-300">Free AI</p>
          <p class="text-xs text-blue-100/80 font-medium mt-0.5">Live Job &amp; Salary Finder</p>
        </div>
        <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 text-left">
          <p class="text-2xl font-extrabold text-white"><?= count($content['services'] ?? []) ?></p>
          <p class="text-xs text-blue-100/80 font-medium mt-0.5">Core Career Services</p>
        </div>
        <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 text-left">
          <p class="text-2xl font-extrabold text-white"><?= count($events) ?></p>
          <p class="text-xs text-blue-100/80 font-medium mt-0.5">Workshops &amp; Career Fairs</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Welcome / Mission & Vision + Director Spotlight -->
  <section class="py-20 md:py-24 bg-white relative -mt-10 rounded-t-[2.5rem] md:rounded-t-[3rem] shadow-sm z-20">
    <div class="container mx-auto px-6 max-w-7xl">
      <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-center">
        <div class="lg:col-span-7 space-y-8 reveal">
          <div>
            <span class="text-xs font-extrabold text-blue-600 uppercase tracking-widest">Welcome to CDES</span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight mt-2">
              Shaping the Future of Taraba State University Graduates
            </h2>
          </div>

          <div class="grid sm:grid-cols-2 lg:grid-cols-1 gap-5">
            <div class="p-6 md:p-7 bg-gradient-to-br from-blue-50 to-indigo-50/40 rounded-2xl border border-blue-100">
              <h3 class="font-bold text-blue-950 text-lg mb-2 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center flex-shrink-0">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                </span>
                Our Mission
              </h3>
              <p class="text-gray-700 leading-relaxed"><?= h($content['mission']) ?></p>
            </div>

            <div class="p-6 md:p-7 bg-gradient-to-br from-emerald-50 to-teal-50/40 rounded-2xl border border-emerald-100">
              <h3 class="font-bold text-emerald-950 text-lg mb-2 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center flex-shrink-0">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/></svg>
                </span>
                Our Vision
              </h3>
              <p class="text-gray-700 leading-relaxed"><?= h($content['vision']) ?></p>
            </div>
          </div>
        </div>

        <div class="lg:col-span-5 reveal">
          <div class="relative max-w-md mx-auto">
            <div class="aspect-[4/5] relative rounded-3xl overflow-hidden shadow-2xl bg-gray-200 ring-1 ring-gray-900/5">
              <?php if ($directorSrc !== ''): ?>
                <img
                  src="<?= h($directorSrc) ?>"
                  alt="<?= h($director['name']) ?>"
                  class="w-full h-full object-cover"
                  referrerpolicy="no-referrer"
                />
              <?php endif; ?>
              <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/20 to-transparent"></div>
              <div class="absolute bottom-0 left-0 right-0 p-7 text-white">
                <span class="inline-block px-3 py-1 rounded-full bg-blue-600/80 backdrop-blur-sm text-[11px] font-bold uppercase tracking-wider mb-2">
                  Director, CDES
                </span>
                <p class="text-2xl md:text-3xl font-extrabold"><?= h($director['name']) ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- About / Services Offered -->
  <section id="about" class="py-20 md:py-24 bg-gray-50">
    <div class="container mx-auto px-6 max-w-7xl">
      <div class="text-center max-w-3xl mx-auto mb-14 reveal">
        <span class="text-xs font-extrabold text-blue-600 uppercase tracking-widest">What We Do</span>
        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2">Services Offered</h2>
        <p class="mt-3 text-lg text-gray-600">Comprehensive support to guide students and alumni from campus to meaningful employment.</p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
        <?php foreach (($content['services'] ?? []) as $index => $service): ?>
          <div class="reveal bg-white p-7 rounded-2xl shadow-sm border border-gray-100 hover:shadow-lg hover:border-blue-100 transition-all group">
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-5 group-hover:bg-blue-600 group-hover:text-white transition-colors">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path d="m9 18 6-6-6-6"/>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2.5"><?= h((string)$service) ?></h3>
            <p class="text-gray-600 text-sm leading-relaxed">
              Professional guidance, mentorship, and practical resources tailored to boost your employability in this area.
            </p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Featured Events Strip -->
  <?php if (!empty($previewEvents)): ?>
  <section class="py-20 bg-white border-y border-gray-100">
    <div class="container mx-auto px-6 max-w-7xl">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12 reveal">
        <div>
          <span class="text-xs font-extrabold text-emerald-600 uppercase tracking-widest">Campus Calendar</span>
          <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2">Latest Events &amp; Workshops</h2>
        </div>
        <a href="events/" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 font-bold text-sm">
          <span>View All Events</span>
          <span>→</span>
        </a>
      </div>

      <div class="grid md:grid-cols-3 gap-6">
        <?php foreach ($previewEvents as $ev): ?>
          <?php
            $evTime = strtotime($ev['date'] ?? '');
            $isPastEv = $evTime !== false && $evTime < strtotime('today');
            $evImg = resolve_media_url($ev['image'] ?? '', $basePrefix);
          ?>
          <div class="reveal bg-gray-50 rounded-2xl border border-gray-100 overflow-hidden flex flex-col hover:shadow-md transition-shadow">
            <?php if ($evImg !== ''): ?>
              <div class="h-44 overflow-hidden bg-gray-200">
                <img src="<?= h($evImg) ?>" alt="<?= h($ev['title']) ?>" class="w-full h-full object-cover" />
              </div>
            <?php endif; ?>
            <div class="p-6 flex-1 flex flex-col">
              <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-xs font-bold px-2.5 py-1 rounded-full <?= $isPastEv ? 'bg-gray-200 text-gray-600' : 'bg-blue-100 text-blue-800' ?>">
                  <?= $evTime ? date('M d, Y', $evTime) : h($ev['date']) ?>
                </span>
                <?php if ($isPastEv): ?>
                  <span class="text-[11px] font-bold uppercase text-gray-400">Concluded</span>
                <?php else: ?>
                  <span class="text-[11px] font-bold uppercase text-emerald-600">Upcoming</span>
                <?php endif; ?>
              </div>
              <h3 class="text-lg font-bold text-gray-900 mb-2"><?= h($ev['title']) ?></h3>
              <p class="text-sm text-gray-600 leading-relaxed flex-1"><?= h($ev['description']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Staff Directory & Organogram -->
  <section id="staff" class="py-20 md:py-24 bg-white">
    <div class="container mx-auto px-6 max-w-7xl">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-xs font-extrabold text-blue-600 uppercase tracking-widest">Our Team</span>
        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-2">Leadership &amp; Staff Directory</h2>
      </div>

      <!-- Vice-Chancellor Spotlight -->
      <div class="flex justify-center mb-16 reveal">
        <div class="bg-gradient-to-br from-slate-50 to-blue-50/40 rounded-[2rem] p-8 md:p-10 flex flex-col md:flex-row items-center gap-8 md:gap-10 max-w-4xl w-full shadow-sm border border-gray-200/70">
          <div class="relative w-44 h-44 md:w-56 md:h-56 rounded-full overflow-hidden border-8 border-white shadow-xl flex-shrink-0 bg-gray-200">
            <?php if ($vcSrc !== ''): ?>
              <img src="<?= h($vcSrc) ?>" alt="<?= h($vc['name']) ?>" class="w-full h-full object-cover" referrerpolicy="no-referrer" />
            <?php endif; ?>
          </div>
          <div class="text-center md:text-left space-y-3">
            <span class="inline-block py-1 px-3 rounded-full bg-blue-100 text-blue-900 text-xs font-bold uppercase tracking-wider">
              University Leadership
            </span>
            <h3 class="text-2xl md:text-4xl font-extrabold text-gray-900"><?= h($vc['name']) ?></h3>
            <p class="text-lg md:text-xl text-blue-600 font-semibold"><?= h($vc['title']) ?></p>
            <p class="text-gray-600 leading-relaxed max-w-lg text-sm md:text-base">
              Providing visionary leadership and unwavering support for career development and graduate employability at Taraba State University.
            </p>
          </div>
        </div>
      </div>

      <!-- Staff Grid -->
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-20">
        <?php foreach ($otherStaff as $staff): ?>
          <?php $sImg = resolve_media_url($staff['image'] ?? '', $basePrefix); ?>
          <div class="reveal group">
            <div class="relative aspect-square rounded-3xl overflow-hidden mb-4 bg-gray-100 border border-gray-100 shadow-sm">
              <?php if ($sImg !== ''): ?>
                <img
                  src="<?= h($sImg) ?>"
                  alt="<?= h($staff['name']) ?>"
                  class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                  referrerpolicy="no-referrer"
                />
              <?php endif; ?>
            </div>
            <h4 class="text-lg font-bold text-gray-900"><?= h($staff['name']) ?></h4>
            <p class="text-blue-600 font-medium text-sm"><?= h($staff['title']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Directorate Organogram -->
      <div class="max-w-7xl mx-auto bg-gray-50 rounded-3xl p-6 md:p-10 border border-gray-200/70 overflow-x-auto reveal">
        <h3 class="text-2xl font-extrabold text-center mb-10 text-gray-900">Directorate Organogram</h3>

        <div class="min-w-[880px] flex flex-col items-center">
          <div class="bg-blue-950 text-white py-3 px-8 rounded-xl font-bold shadow-md text-center text-sm tracking-wide">
            VICE CHANCELLOR
          </div>
          <div class="w-0.5 h-7 bg-blue-300"></div>

          <div class="bg-blue-700 text-white py-3 px-8 rounded-xl font-bold shadow-md text-center text-sm tracking-wide">
            DIRECTOR
          </div>
          <div class="w-0.5 h-7 bg-blue-300"></div>

          <div class="w-full relative">
            <div class="absolute top-0 left-[16.66%] right-[16.66%] h-0.5 bg-blue-300"></div>

            <div class="flex justify-between pt-7 relative">
              <!-- Left Branch -->
              <div class="flex flex-col items-center w-1/3 relative px-2">
                <div class="absolute top-[-1.75rem] left-1/2 w-0.5 h-7 bg-blue-300 -translate-x-1/2"></div>
                <div class="bg-blue-600 text-white py-3 px-4 rounded-xl font-bold shadow-md text-center text-xs w-full h-16 flex items-center justify-center">
                  DEPUTY DIRECTOR<br/>ADMINISTRATION
                </div>
                <div class="w-0.5 h-7 bg-blue-300"></div>

                <div class="w-full relative">
                  <div class="absolute top-0 left-[10%] right-[10%] h-0.5 bg-blue-300"></div>
                  <div class="flex justify-between pt-7 relative gap-1.5">
                    <div class="flex flex-col items-center flex-1 relative">
                      <div class="absolute top-[-1.75rem] left-1/2 w-0.5 h-7 bg-blue-300 -translate-x-1/2"></div>
                      <div class="bg-white border border-blue-200 text-blue-950 py-2 px-1 rounded-lg font-bold shadow-sm text-center text-[10px] w-full h-16 flex items-center justify-center leading-tight">
                        EMPLOYABILITY<br/>SKILLS<br/>COORDINATOR
                      </div>
                      <div class="w-0.5 h-5 bg-blue-300"></div>
                      <div class="bg-gray-100 border border-gray-300 text-gray-700 py-2 px-1 rounded-lg font-medium text-center text-[10px] w-full h-12 flex items-center justify-center leading-tight">
                        INTERNSHIP<br/>COORDINATOR
                      </div>
                    </div>

                    <div class="flex flex-col items-center flex-1 relative">
                      <div class="absolute top-[-1.75rem] left-1/2 w-0.5 h-7 bg-blue-300 -translate-x-1/2"></div>
                      <div class="bg-white border border-blue-200 text-blue-950 py-2 px-1 rounded-lg font-bold shadow-sm text-center text-[10px] w-full h-16 flex items-center justify-center leading-tight">
                        INDUSTRY LIAISON/<br/>LINKAGES<br/>COORDINATOR
                      </div>
                      <div class="w-0.5 h-5 bg-blue-300"></div>
                      <div class="bg-gray-100 border border-gray-300 text-gray-700 py-2 px-1 rounded-lg font-medium text-center text-[10px] w-full h-12 flex items-center justify-center leading-tight">
                        MARKETING &amp;<br/>COMMUNICATION<br/>COORDINATOR
                      </div>
                    </div>

                    <div class="flex flex-col items-center flex-1 relative">
                      <div class="absolute top-[-1.75rem] left-1/2 w-0.5 h-7 bg-blue-300 -translate-x-1/2"></div>
                      <div class="bg-white border border-blue-200 text-blue-950 py-2 px-1 rounded-lg font-bold shadow-sm text-center text-[10px] w-full h-16 flex items-center justify-center leading-tight">
                        ALUMNI<br/>RELATIONS<br/>COORDINATOR
                      </div>
                    </div>

                    <div class="flex flex-col items-center flex-1 relative">
                      <div class="absolute top-[-1.75rem] left-1/2 w-0.5 h-7 bg-blue-300 -translate-x-1/2"></div>
                      <div class="bg-white border border-blue-200 text-blue-950 py-2 px-1 rounded-lg font-bold shadow-sm text-center text-[10px] w-full h-16 flex items-center justify-center leading-tight">
                        TECHNOLOGY<br/>RESOURCES<br/>SPECIALIST
                      </div>
                    </div>

                    <div class="flex flex-col items-center flex-1 relative">
                      <div class="absolute top-[-1.75rem] left-1/2 w-0.5 h-7 bg-blue-300 -translate-x-1/2"></div>
                      <div class="bg-white border border-blue-200 text-blue-950 py-2 px-1 rounded-lg font-bold shadow-sm text-center text-[10px] w-full h-16 flex items-center justify-center leading-tight">
                        ADMINISTRATIVE<br/>ASSISTANT
                      </div>
                      <div class="w-0.5 h-5 bg-blue-300"></div>
                      <div class="bg-gray-100 border border-gray-300 text-gray-700 py-2 px-1 rounded-lg font-medium text-center text-[10px] w-full h-12 flex items-center justify-center leading-tight">
                        CLEANERS
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Middle Branch -->
              <div class="flex flex-col items-center w-1/3 relative px-2">
                <div class="absolute top-[-1.75rem] left-1/2 w-0.5 h-7 bg-blue-300 -translate-x-1/2"></div>
                <div class="bg-blue-500 text-white py-3 px-4 rounded-xl font-bold shadow-md text-center text-xs w-3/4 h-16 flex items-center justify-center">
                  FACILITATORS/<br/>TRAINERS
                </div>
              </div>

              <!-- Right Branch -->
              <div class="flex flex-col items-center w-1/3 relative px-2">
                <div class="absolute top-[-1.75rem] left-1/2 w-0.5 h-7 bg-blue-300 -translate-x-1/2"></div>
                <div class="bg-blue-600 text-white py-3 px-4 rounded-xl font-bold shadow-md text-center text-xs w-3/4 h-16 flex items-center justify-center">
                  DEPUTY DIRECTOR<br/>CAREER SERVICES
                </div>
                <div class="w-0.5 h-7 bg-blue-300"></div>
                <div class="bg-white border border-blue-200 text-blue-950 py-3 px-4 rounded-xl font-bold shadow-sm text-center text-xs w-3/4 h-16 flex items-center justify-center">
                  CAREER COUNSELLORS
                </div>
              </div>
            </div>
          </div>

          <div class="w-full max-w-4xl mt-10 flex flex-col items-center">
            <div class="w-0.5 h-10 border-l-2 border-dashed border-blue-400"></div>
            <div class="bg-emerald-600 text-white py-3.5 px-14 rounded-2xl font-extrabold shadow-lg text-center text-xl tracking-widest uppercase">
              STUDENTS
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="py-20 md:py-24 bg-tsu-navy text-white">
    <div class="container mx-auto px-6 max-w-7xl">
      <div class="grid lg:grid-cols-2 gap-14 items-start">
        <div class="reveal">
          <span class="text-xs font-extrabold text-blue-300 uppercase tracking-widest">Get in Touch</span>
          <h2 class="text-3xl md:text-4xl font-extrabold mt-2 mb-6">Contact Us</h2>
          <p class="text-blue-100/90 text-lg mb-10 max-w-md leading-relaxed">
            Have questions about career counseling, internships, or employer partnerships? Reach out to our team.
          </p>

          <div class="space-y-6">
            <div class="flex items-start gap-4">
              <div class="w-11 h-11 bg-blue-800/70 border border-blue-700/50 rounded-xl flex items-center justify-center flex-shrink-0 text-blue-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
              </div>
              <div>
                <h3 class="font-bold text-base">Email</h3>
                <p class="text-blue-200 text-sm mt-0.5"><?= h($content['contactEmail']) ?></p>
              </div>
            </div>

            <div class="flex items-start gap-4">
              <div class="w-11 h-11 bg-blue-800/70 border border-blue-700/50 rounded-xl flex items-center justify-center flex-shrink-0 text-blue-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              </div>
              <div>
                <h3 class="font-bold text-base">Phone</h3>
                <p class="text-blue-200 text-sm mt-0.5"><?= h($content['contactPhone']) ?></p>
              </div>
            </div>

            <div class="flex items-start gap-4">
              <div class="w-11 h-11 bg-blue-800/70 border border-blue-700/50 rounded-xl flex items-center justify-center flex-shrink-0 text-blue-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
              </div>
              <div>
                <h3 class="font-bold text-base">Location</h3>
                <p class="text-blue-200 text-sm mt-0.5"><?= h($content['contactAddress']) ?></p>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-3xl p-8 md:p-10 shadow-2xl text-gray-900 reveal">
          <h3 class="text-2xl font-extrabold mb-6">Send a Message</h3>
          <form id="contact-form" class="space-y-5">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name</label>
              <input type="text" name="name" required placeholder="John Doe" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white transition-all" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
              <input type="email" name="email" required placeholder="john@example.com" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white transition-all" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1.5">Message</label>
              <textarea name="message" rows="4" required placeholder="How can we help you?" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none bg-gray-50 focus:bg-white resize-none transition-all"></textarea>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition-colors shadow-md cursor-pointer">
              Send Message
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-slate-950 text-gray-400 py-10 border-t border-slate-900">
    <div class="container mx-auto px-6 max-w-7xl flex flex-col md:flex-row justify-between items-center gap-6">
      <div class="text-center md:text-left">
        <p class="text-white font-bold text-lg">CDES Taraba State University</p>
        <p class="text-sm mt-1">&copy; <?= date('Y') ?> Directorate of Career Development &amp; Employability Services. All rights reserved.</p>
      </div>
      <div class="flex items-center gap-6 text-sm">
        <a href="events/" class="hover:text-white transition-colors">Events</a>
        <a href="admin/" class="hover:text-white transition-colors font-medium text-blue-400">Admin Login</a>
      </div>
    </div>
  </footer>

  <?php include __DIR__ . '/includes/search-modal.php'; ?>

  <script>
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
      contactForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const fd = new FormData(contactForm);
        const name = encodeURIComponent(fd.get('name') || '');
        const email = encodeURIComponent(fd.get('email') || '');
        const msg = encodeURIComponent(fd.get('message') || '');
        const to = <?= json_encode($content['contactEmail'] ?? 'cdes@tsuniversity.edu.ng') ?>;
        window.location.href = `mailto:${to}?subject=Contact%20from%20${name}&body=${msg}%0A%0AFrom:%20${name}%20(${email})`;
      });
    }
  </script>
</body>
</html>
