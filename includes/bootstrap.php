<?php
/**
 * TSU CDES - Core PHP Bootstrap & Data Helpers (Zero Node.js)
 */

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

define('ROOT_DIR', dirname(__DIR__));
define('DATA_DIR', ROOT_DIR . '/data');
define('UPLOADS_DIR', ROOT_DIR . '/uploads');
define('CONTENT_FILE', DATA_DIR . '/site-content.json');
define('ADMIN_FILE', DATA_DIR . '/admin.json');
define('COURSE_JOBS_FILE', DATA_DIR . '/course-jobs.json');

function ensure_storage_dirs(): void {
    if (!is_dir(DATA_DIR)) {
        @mkdir(DATA_DIR, 0755, true);
    }
    if (!is_dir(UPLOADS_DIR)) {
        @mkdir(UPLOADS_DIR, 0755, true);
    }
    $htaccess = DATA_DIR . '/.htaccess';
    if (!file_exists($htaccess)) {
        @file_put_contents($htaccess, "Require all denied\nDeny from all\n");
    }
}

function get_default_content(): array {
    return [
        'mission' => 'To empower students and graduates of Taraba State University with the skills, knowledge, and opportunities needed to build successful careers and contribute meaningfully to society.',
        'vision' => 'To be a leading center of excellence in career development, fostering a culture of employability, innovation, and lifelong learning among our students and alumni.',
        'services' => [
            'Career Counseling',
            'Resume & Cover Letter Review',
            'Interview Preparation',
            'Job Search Assistance',
            'Internship Placements',
            'Employer Networking Events',
            'Skills Development Workshops',
        ],
        'contactEmail' => 'cdes@tsuniversity.edu.ng',
        'contactPhone' => '+234 (0) 800 000 0000',
        'contactAddress' => 'Directorate of Career Development and Employability Services, Taraba State University, Jalingo',
        'bannerImage' => 'https://picsum.photos/seed/tsu-banner/1920/800',
        'vcImage' => 'https://picsum.photos/seed/vc-tsu/400/400',
        'directorImage' => 'https://picsum.photos/seed/director-tsu/400/400',
        'logoImage' => 'https://picsum.photos/seed/tsu-logo/120/120',
        'staff' => [
            ['id' => '1', 'name' => 'Dr. A. M. Bello', 'title' => 'Deputy Director Administration', 'image' => 'https://picsum.photos/seed/staff1/400/400'],
            ['id' => '2', 'name' => 'Dr. S. K. Ibrahim', 'title' => 'Deputy Director Career Services', 'image' => 'https://picsum.photos/seed/staff2/400/400'],
            ['id' => '3', 'name' => 'Mr. T. O. Johnson', 'title' => 'Industry/Linkages Liaison', 'image' => 'https://picsum.photos/seed/staff3/400/400'],
            ['id' => '4', 'name' => 'Mrs. F. A. Emmanuel', 'title' => 'Global Linkages', 'image' => 'https://picsum.photos/seed/staff4/400/400'],
            ['id' => '5', 'name' => 'Mr. E. D. Danjuma', 'title' => 'Internship', 'image' => 'https://picsum.photos/seed/staff5/400/400'],
            ['id' => '6', 'name' => 'Miss. G. C. Okoro', 'title' => 'Alumni Relations', 'image' => 'https://picsum.photos/seed/staff6/400/400'],
            ['id' => '7', 'name' => 'Mr. H. B. Musa', 'title' => 'Coordinator Tech', 'image' => 'https://picsum.photos/seed/staff7/400/400'],
            ['id' => '8', 'name' => 'Mrs. I. N. Yusuf', 'title' => 'Admin Officer', 'image' => 'https://picsum.photos/seed/staff8/400/400'],
        ],
        'events' => [
            ['id' => '1', 'title' => 'Annual Career Fair 2026', 'date' => '2026-05-15', 'description' => 'Connect with top employers across Nigeria. Bring your resume!', 'image' => ''],
            ['id' => '2', 'title' => 'Resume Writing Workshop', 'date' => '2026-04-10', 'description' => 'Learn how to craft a winning resume that stands out to recruiters.', 'image' => ''],
            ['id' => '3', 'title' => 'Tech Skills Bootcamp', 'date' => '2025-11-20', 'description' => 'Intensive training on modern web development and data science.', 'image' => ''],
        ],
    ];
}

function load_site_content(): array {
    $defaults = get_default_content();
    if (!file_exists(CONTENT_FILE)) {
        return $defaults;
    }
    $raw = @file_get_contents(CONTENT_FILE);
    $decoded = json_decode((string)$raw, true);
    if (!is_array($decoded)) {
        return $defaults;
    }
    return array_merge($defaults, $decoded);
}

function save_site_content(array $content): bool {
    ensure_storage_dirs();
    $json = json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }
    return @file_put_contents(CONTENT_FILE, $json, LOCK_EX) !== false;
}

function is_admin_authenticated(): bool {
    return !empty($_SESSION['cdes_admin_auth']) && $_SESSION['cdes_admin_auth'] === true;
}

function verify_admin_credentials(string $username, string $password): bool {
    if ($username !== 'cdes_admin') {
        return false;
    }
    if (file_exists(ADMIN_FILE)) {
        $admin = json_decode((string)@file_get_contents(ADMIN_FILE), true);
        if (!empty($admin['password_hash'])) {
            return password_verify($password, $admin['password_hash']);
        }
    }
    return $password === 'Password@123';
}

function save_admin_password(string $newPassword): bool {
    ensure_storage_dirs();
    $data = [
        'username' => 'cdes_admin',
        'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        'updated_at' => date('c'),
    ];
    return @file_put_contents(ADMIN_FILE, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX) !== false;
}

function load_course_jobs(): array {
    if (!file_exists(COURSE_JOBS_FILE)) {
        return [];
    }
    $decoded = json_decode((string)@file_get_contents(COURSE_JOBS_FILE), true);
    return is_array($decoded) ? $decoded : [];
}

function save_course_jobs(string $course, array $jobs, string $provider = 'ai'): bool {
    ensure_storage_dirs();
    $all = load_course_jobs();
    $all[$course] = [
        'course' => $course,
        'provider' => $provider,
        'updated_at' => date('c'),
        'jobs' => $jobs,
    ];
    $json = json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    return $json !== false && @file_put_contents(COURSE_JOBS_FILE, $json, LOCK_EX) !== false;
}

function h(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function resolve_media_url(?string $url, string $basePrefix = ''): string {
    $url = trim((string)$url);
    if ($url === '') {
        return '';
    }
    if (
        strpos($url, 'http://') === 0 ||
        strpos($url, 'https://') === 0 ||
        strpos($url, 'data:') === 0 ||
        strpos($url, '//') === 0
    ) {
        return $url;
    }
    return $basePrefix . ltrim($url, './');
}

function get_tsu_courses(): array {
    return [
        "B. Agric - Agric Economics", "B. Agric - Agric Extension", "B. Agric- Agronomy",
        "B. Agric- Animal Science", "B. Agric. Crop protection", "B. Forest Resource and Wild life Management",
        "B.Sc- Home Economics", "B. Agric- Soil Science & Land Resources Mgmt",
        "B. A. English", "B. A. Theatre & Film Studies", "B. A. French", "B. A. History",
        "B. A. Arabic", "B. A. Hausa", "B. A. Linguistic (English)", "B. A. Linguistic Mumuye",
        "B. A. Linguistic Hausa", "B. Sc. Mass Communication",
        "B. A. (Ed) English", "B. A. (Ed) CRS", "B. A. (Ed) Hausa", "B. A. (Ed) History",
        "B. A. (Ed) ISL", "B. Ed Education Admin & Planning", "B. Ed Guidance & Counselling",
        "B. Ed Primary Education", "B. Sc. (Ed) Biology", "B. Sc. (Ed) Chemistry",
        "B. Sc. (Ed) Integrated Science", "B. Sc. (Ed) Mathematics", "B. Sc. (Ed) Physics",
        "B. Sc. (Ed) Human Kinetics", "B. Sc. (Ed) Health Education", "B. Sc. (Ed) Economics",
        "B. Sc. (Ed) Geography", "B. Sc. (Ed) Political Science", "B. Sc. (Ed) Social Studies Education",
        "B. Agric (Ed) Agric Education", "B. Ed Bussiness Education", "B. Sc. (Ed) Computer Science",
        "B. Sc. (Ed) Industrial Technology Education", "B. Library & Info Science",
        "B. Eng (Hons) Agric & Bio-Resources Engineering", "B. Eng (Hons) Electrical/Electronics Engineering",
        "B. Eng (Hons) Civil Engineering", "B. Eng (Hons) Mechanical Engineering",
        "B. Eng (Hons) Mining and Mineral Processing Engineering",
        "B. Sc. Environmental Health", "B. Sc. Public Health", "BNSc Nursing", "BMLS Medical Lab Science",
        "LLB Law", "B. Sc. Accounting", "B. Sc. Business Administration", "B. Sc. Public Administration",
        "B. Sc. Tourism and Hospitality Management",
        "B. Sc. Biochemistry", "B. Sc. Biotechnology", "B. Sc. Botany", "B Sc. Microbiology",
        "B. Sc. Zoology", "B. Sc. Chemistry", "B. Sc. Industrial Chemistry",
        "B. Sc. Mathematics", "B. Sc. Statistics", "B. Sc. Physics",
        "B. Sc. Computer Science", "B. Sc. Data Science",
        "B. Sc. Information and Communication Technology", "B. Sc. Software Engineering",
        "B. Sc. Economics", "B. Sc. Geography", "B. Sc. Political & International Relations",
        "B. Sc. Peace & Conflict Studies", "B. Sc. Sociology", "B. A. ISL", "B. A. CRS"
    ];
}
