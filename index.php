<?php
declare(strict_types=1);

/**
 * Er. Satish Yadav — Principal Portfolio Entry Point
 * Engineered for PHP 8+ on MilesWeb Shared Hosting (cPanel)
 */

$isHttps = (
    (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
    || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Strict');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);

    session_start();
}

if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8');
$currentYear = (int) date('Y');

$schemaData = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'         => 'Person',
            '@id'           => 'https://www.satishyadav.in/#person',
            'name'          => 'Er. Satish Yadav',
            'alternateName' => ['Satish Yadav', 'Er Satish Yadav'],
            'url'           => 'https://www.satishyadav.in/',
            'image'         => [
                '@type' => 'ImageObject',
                'url'   => 'https://www.satishyadav.in/assets/img/satish-yadav.jpg',
            ],
            'jobTitle'      => 'Senior Software Development Engineer, Cloud & AI/ML Architect',
            'description'   => 'Senior Software Development Engineer (M.Tech CSE Gold Medalist, B.Tech IT) with 14+ years of global experience across Taboola (APAC, EMEA, LATAM), Full-Stack Web Development, Cloud/DevOps, AI/ML & Agentic AI, and Enterprise Networking.',
            'worksFor'      => [
                '@type' => 'Organization',
                'name'  => 'Taboola',
            ],
            'alumniOf'      => [
                [
                    '@type' => 'CollegeOrUniversity',
                    'name'  => 'Maharishi Markandeshwar (Deemed to be University), Mullana, Ambala',
                    'sameAs' => 'https://www.mmumullana.org/',
                ],
                [
                    '@type' => 'CollegeOrUniversity',
                    'name'  => 'Rajasthan Technical University (RTU), Kota',
                    'sameAs' => 'https://www.rtu.ac.in/',
                ],
            ],
            'hasCredential' => [
                [
                    '@type'              => 'EducationalOccupationalCredential',
                    'name'               => 'M.Tech in Computer Science & Engineering (Gold Medalist)',
                    'credentialCategory' => 'degree',
                ],
                [
                    '@type'              => 'EducationalOccupationalCredential',
                    'name'               => 'B.Tech in Information Technology',
                    'credentialCategory' => 'degree',
                ],
                [
                    '@type'              => 'EducationalOccupationalCredential',
                    'name'               => 'Cisco Certified Network Associate (CCNA)',
                    'credentialCategory' => 'certification',
                ],
                [
                    '@type'              => 'EducationalOccupationalCredential',
                    'name'               => 'Cisco Certified Network Professional (CCNP)',
                    'credentialCategory' => 'certification',
                ],
            ],
            'knowsAbout'    => [
                'Software Development Engineering',
                'Full-Stack Web Development',
                'Cloud Architecture & DevOps',
                'AWS, Google Cloud Platform (GCP), Microsoft Azure',
                'AI/ML & Agentic AI',
                'PHP 8+',
                'Python (Django, Flask, NumPy, Pandas)',
                'JavaScript, React, Next.js, Node.js, Angular, Bootstrap 5',
                'MySQL, PostgreSQL, MongoDB',
                'Enterprise Networking (CCNA, CCNP)',
                'IoT & Wireless Sensor Networks (WSN)',
                'Technical SEO & Digital Infrastructure',
            ],
            'homeLocation'  => [
                '@type' => 'Place',
                'name'  => 'Rewari, Haryana, India',
            ],
            'areaServed'    => ['APAC', 'EMEA', 'LATAM', 'ANZ', 'North America', 'Middle East', 'India'],
            'sameAs'        => [
                'https://www.satishyadav.in/',
                'https://www.linkedin.com/in/satish-yadav-69133317a/',
                'https://github.com/satishaiservices',
            ],
        ],
        [
            '@type'       => 'WebSite',
            '@id'         => 'https://www.satishyadav.in/#website',
            'url'         => 'https://www.satishyadav.in/',
            'name'        => 'Er. Satish Yadav | Sr. Software Development Engineer, Cloud & AI/ML Architect',
            'description' => 'Official portfolio of Er. Satish Yadav — M.Tech CSE Gold Medalist, Senior Software Development Engineer, Cloud & AI/ML Architect.',
            'publisher'   => ['@id' => 'https://www.satishyadav.in/#person'],
            'inLanguage'  => 'en',
        ],
    ],
];
$schemaJson = json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Er. Satish Yadav | Sr. Software Development Engineer, Cloud &amp; AI/ML Architect</title>
    <meta name="description" content="Portfolio of Er. Satish Yadav (M.Tech CSE Gold Medalist, B.Tech IT) — Senior Software Development Engineer with 14+ years of global experience across Taboola (APAC, EMEA, LATAM), Full-Stack Web Development, Cloud/DevOps, AI/ML &amp; Agentic AI, and Enterprise Networking.">
    <meta name="keywords" content="Satish Yadav, Satish, Yadav, Er, Engineer, Computer, Science, Engineering, Information, Technology, Tech, Engg, B.Tech, M.Tech, Bachelor, Master, Bachelor’s of, Master’s of, IT, CSE, Gold, Medal, Gold Medalist, Rewari, Haryana, Kota, Rajasthan, Jaipur, Bangalore, Chandigarh, Mohali, Punjab, New Zealand, Australia, Japan, Germany, India, Rajasthan Technical University, RTU, MMU, Mullana, Ambala, Maharishi Markandeshwar Deemed to be University, Bundi, AI, ML, AI/ML, Agentic AI, AI Agent, DevOps, cloud, infrastructure, migration, wordpress, HTML, CSS, JavaScript, Bootstrap, PHP, Python, C, C++, LinkedIn, Indeed, seek, Software, Web, development, website, SDE, Developer, Freelancer, Hardware, Networking, Network, Admin, Administrator, Administration, Support, Professional, Service, Taboola, MSN, Microsoft, Google, Startup, Civil, Electronics, IOT, WSN, Antigravity, Gemini, Whisk, Whisper, flow, Stitch, SMM, SEO, Digital, Marketing, Online, Store, Ecomm, Ecommerce, Sr, Senior, Lead, Leader, Instructor, training, Junior, Project, Management, Manager, Product, solution, Architect, Zoom, google meet, slack, Host, hosting, domain, Hyderabad, USA, America, Canada, Mexico, Malaysia, Indonesia, Thailand, Singapore, cambodia, laos, philippines, china, russia, europe, austria, switzerland, france, sweden, UK, italy, spain, EU, Malta, Dubai, Middle east, oman, saudi arabia, Asia, Sri Lanka, Nepal, bhutan, Ireland, Finland, Holland, EMEA, LATAM, MEA, Mobile Application, App, API, Azure, GCP, AWS, amazon, platform, MS, Tools, Services, CCNA, CCNP, Cisco, certified, certifications, Professional, Associate, Freecodecamp, be10x, outskill, scaler, CodingNinja, code, coding, Christchurch, Wellington, Auckland, Hamilton, Rolleston, Ashburton, West Coast, South Island, North Island, Sydney, Melbourne, Africa, Nigeria, Costa Rica, custom, React, Node, JS, Next, MERN, MySQL, SQL, postgre, NoSQL, Mongo DB, DB, IBM, MEAN, Angular, Django, flask, pycharm, Numpy, pandas, Excel, Service Now, backup">
    <meta name="author" content="Er. Satish Yadav">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="theme-color" content="#FAF6F1" id="metaThemeColor">

    <link rel="canonical" href="https://www.satishyadav.in/">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Er. Satish Yadav">
    <meta property="og:locale" content="en_US">
    <meta property="og:url" content="https://www.satishyadav.in/">
    <meta property="og:title" content="Er. Satish Yadav | Sr. Software Development Engineer, Cloud &amp; AI/ML Architect">
    <meta property="og:description" content="M.Tech CSE Gold Medalist &amp; Senior SDE with 14+ years across Taboola (APAC, EMEA, LATAM), Full-Stack Engineering, Cloud/DevOps, Agentic AI, and Enterprise Networking.">
    <meta property="og:image" content="https://www.satishyadav.in/assets/img/satish-yadav.jpg">
    <meta property="og:image:alt" content="Portrait of Er. Satish Yadav — Senior Software Development Engineer, Cloud &amp; AI/ML Architect">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://www.satishyadav.in/">
    <meta name="twitter:title" content="Er. Satish Yadav | Sr. Software Development Engineer, Cloud &amp; AI/ML Architect">
    <meta name="twitter:description" content="14+ years of global engineering leadership across Taboola (APAC, EMEA, LATAM), Full-Stack Web Architecture, Cloud/DevOps, AI/ML &amp; Agentic AI, and Cisco Networking.">
    <meta name="twitter:image" content="https://www.satishyadav.in/assets/img/satish-yadav.jpg">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json"><?= "\n" . $schemaJson . "\n" ?></script>

    <!-- Local Stylesheets (Zero CDN Dependencies) -->
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Google Tag Manager & GA4 -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-KH5DXM7P"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-TQDZNPPR7F');
    </script>

    <!-- Google reCAPTCHA v3 -->
    <script src="https://www.google.com/recaptcha/api.js?render=6LdSRz4uAAAAAEyP-f1qE5ohCmXxPO5zZHAewBb5" async defer></script>
</head>
<body id="top" data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="90" tabindex="0" class="theme-day">
    <script>
      (function () {
        var h = new Date().getHours();
        var isDay = h >= 6 && h < 18;
        document.body.className = isDay ? 'theme-day' : 'theme-night';
        document.documentElement.setAttribute('data-bs-theme', isDay ? 'light' : 'dark');
        var m = document.getElementById('metaThemeColor');
        if (m) { m.setAttribute('content', isDay ? '#FAF6F1' : '#140E0B'); }
      })();
    </script>

    <a class="skip-link" href="#main-content">Skip to main content</a>

    <!-- Navigation -->
    <header class="site-header sticky-top" id="siteHeader">
        <nav class="navbar navbar-expand-lg" id="mainNav" aria-label="Primary Navigation">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="#top">
                    <span class="brand-monogram" aria-hidden="true">SY</span>
                    <span class="brand-text">
                        <span class="d-block fw-bold lh-1 brand-dual">
                            <span class="brand-first">Satish</span> <span class="brand-last">Yadav</span>
                        </span>
                        <small class="brand-subtext">Er. Satish Yadav &bull; Sr. SDE &amp; Cloud/AI Architect</small>
                    </span>
                </a>

                <div class="d-flex align-items-center gap-2 order-lg-3">
                    <button
                        type="button"
                        class="btn btn-theme-toggle"
                        id="themeToggle"
                        aria-label="Toggle day and night theme"
                        aria-pressed="false"
                        title="Switch Day / Night Theme"
                    >
                        <svg class="icon-sun" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="4"></circle>
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                        </svg>
                        <svg class="icon-moon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        </svg>
                        <span class="d-none d-sm-inline ms-1 theme-label">Day</span>
                    </button>

                    <a href="#contact" class="btn btn-primary btn-sm px-3 py-2 d-none d-sm-inline-flex align-items-center">
                        Contact
                    </a>

                    <button
                        class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarContent"
                        aria-controls="navbarContent"
                        aria-expanded="false"
                        aria-label="Toggle navigation menu"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>

                <div class="collapse navbar-collapse order-lg-2" id="navbarContent">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                        <li class="nav-item"><a class="nav-link" id="navEducationLink" href="#about" data-bs-tab-target="#education-tab">Education</a></li>
                        <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
                        <li class="nav-item dropdown" id="downloadDropdownItem">
                            <a class="nav-link dropdown-toggle" href="#download" id="downloadDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Download
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="downloadDropdown">
                                <li>
                                    <a class="dropdown-item" href="assets/docs/Satish_Yadav_Resume.pdf" download>
                                        Resume
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="assets/docs/Satish_Yadav_VCard.pdf" download>
                                        VisitingCard
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="https://blogs.satishyadav.in" target="_blank" rel="noopener noreferrer">Blogs</a></li>
                        <li class="nav-item d-sm-none mt-2"><a class="btn btn-primary w-100" href="#contact">Contact</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main id="main-content">
        <!-- Hero Section (Strict 1280x720 / 16:9 Responsive Video Container) -->
        <section id="hero" class="hero-section position-relative overflow-hidden">
            <div class="hero-video-stage mx-auto position-relative">
                <div class="hero-media-layer" aria-hidden="true">
                    <video id="heroVideo" class="hero-video" width="1280" height="720" autoplay muted loop playsinline preload="metadata"></video>
                    <div class="hero-scrim"></div>
                    <div class="hero-grid-pattern"></div>
                </div>

                <div class="container position-relative z-2 hero-container h-100 d-flex align-items-center">
                    <div class="row align-items-center g-4 w-100">
                        <div class="col-lg-8">
                            <div class="hero-badge d-inline-flex align-items-center gap-2 mb-3">
                                <span class="pulse-dot" aria-hidden="true"></span>
                                <span>14+ Years Global Engineering &bull; M.Tech CSE Gold Medalist</span>
                            </div>

                            <h1 class="hero-title mb-3">
                                Er. Satish Yadav
                            </h1>

                            <p class="hero-subtitle mb-3">
                                Senior Software Development Engineer, Cloud &amp; AI/ML Architect
                            </p>

                            <p class="hero-lead mb-4">
                                Designing resilient full-stack platforms, zero-downtime cloud migrations, and agentic AI workflows across global markets. Proven cross-regional delivery at <strong>Taboola (APAC, EMEA &amp; LATAM)</strong> alongside enterprise systems, Cisco-certified networking, and high-scale web architecture.
                            </p>

                            <div class="d-flex flex-wrap gap-3 mb-4">
                                <a href="#contact" class="btn btn-primary btn-lg px-4 d-inline-flex align-items-center gap-2">
                                    <span>Initiate Consultation</span>
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                                <a href="assets/docs/Satish_Yadav_Resume.pdf" class="btn btn-outline-hero btn-lg px-4 d-inline-flex align-items-center gap-2" download>
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="12" y1="18" x2="12" y2="12"></line>
                                        <polyline points="9 15 12 18 15 15"></polyline>
                                    </svg>
                                    <span>Resume</span>
                                </a>
                                <a href="assets/docs/Satish_Yadav_VCard.pdf" class="btn btn-outline-hero btn-lg px-4 d-inline-flex align-items-center gap-2" download>
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                        <circle cx="9" cy="10" r="2"></circle>
                                        <path d="M15 8h2M15 12h2M7 16h10"></path>
                                    </svg>
                                    <span>VCard</span>
                                </a>
                            </div>

                            <div class="hero-regions d-flex flex-wrap align-items-center gap-2">
                                <span class="region-label">Global Delivery Footprint:</span>
                                <span class="region-pill">India</span>
                                <span class="region-pill">APAC</span>
                                <span class="region-pill">ANZ (NZ &amp; AU)</span>
                                <span class="region-pill">EMEA</span>
                                <span class="region-pill">Middle East</span>
                                <span class="region-pill">Americas &amp; LATAM</span>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="glass-surface p-3 p-sm-4">
                                <h2 class="h6 text-uppercase tracking-wide mb-3">Executive Snapshot</h2>
                                <div class="row g-2 text-center metrics-grid">
                                    <div class="col-6">
                                        <div class="metric-tile">
                                            <span class="metric-value">14+ Yrs</span>
                                            <span class="metric-label">Global Experience</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="metric-tile">
                                            <span class="metric-value">Gold Medal</span>
                                            <span class="metric-label">M.Tech CSE (MMU)</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="metric-tile">
                                            <span class="metric-value">3 Regions</span>
                                            <span class="metric-label">APAC &bull; EMEA &bull; LATAM</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="metric-tile">
                                            <span class="metric-value">CCNA &bull; CCNP</span>
                                            <span class="metric-label">Cisco Certified</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section (Left Photo + Right Humanized Bio + Large Tabs: Education & Certifications) -->
        <section id="about" class="section-padding">
            <div class="container">
                <div class="row align-items-start g-5">
                    <div class="col-lg-5">
                        <div class="profile-card glass-surface p-3 p-sm-4">
                            <div class="profile-photo-frame mb-3">
                                <img
                                    src="assets/img/satish-yadav.jpg"
                                    alt="Er. Satish Yadav — Senior Software Development Engineer, Cloud &amp; AI/ML Architect"
                                    class="profile-photo img-fluid"
                                    width="640"
                                    height="640"
                                    loading="eager"
                                >
                                <div class="profile-status-chip">
                                    <span class="status-indicator" aria-hidden="true"></span>
                                    <span>Available for Global Architecture &amp; Advisory</span>
                                </div>
                            </div>

                            <div class="about-highlights p-2">
                                <h3 class="h6 text-uppercase tracking-wide mb-2">Core Engineering Ethos</h3>
                                <ul class="list-unstyled mb-0 d-grid gap-2 small">
                                    <li class="d-flex align-items-start gap-2">
                                        <span class="check-badge" aria-hidden="true">&#10003;</span>
                                        <span><strong>Security-First Architecture:</strong> Hardened sessions, CSRF/XSS defenses, and zero-trust validation.</span>
                                    </li>
                                    <li class="d-flex align-items-start gap-2">
                                        <span class="check-badge" aria-hidden="true">&#10003;</span>
                                        <span><strong>Zero-Bloat Performance:</strong> Sub-second web rendering and deterministic cloud deployments.</span>
                                    </li>
                                    <li class="d-flex align-items-start gap-2">
                                        <span class="check-badge" aria-hidden="true">&#10003;</span>
                                        <span><strong>Global Delivery:</strong> India, New Zealand, Australia, Japan, Europe, Middle East &amp; Americas.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <span class="section-eyebrow">About Er. Satish Yadav</span>
                        <h2 class="section-title mb-3">Engineering Reliability From Bare-Metal Networks to Agentic AI</h2>
                        <p class="section-muted mb-3">
                            I am a Senior Software Development Engineer, Cloud &amp; DevOps Architect, and AI/ML specialist with more than 14 years of hands-on global engineering delivery. Raised in Rewari, Haryana, I earned my <strong>B.Tech in Information Technology</strong> from <strong>Rajasthan Technical University (RTU), Kota</strong> and graduated as the <strong>University Gold Medalist in M.Tech Computer Science &amp; Engineering</strong> from <strong>Maharishi Markandeshwar (Deemed to be University), Mullana, Ambala</strong>.
                        </p>
                        <p class="section-muted mb-4">
                            Across APAC, EMEA, and LATAM markets, I bridge enterprise networking fundamentals (Cisco CCNA &amp; CCNP) with modern full-stack web platforms (PHP 8+, Python, React, Next.js, Node.js, Bootstrap 5), resilient cloud migrations (AWS, GCP, Azure), and autonomous Agentic AI pipelines—delivering systems that remain fast, maintainable, and secure under real-world traffic.
                        </p>

                        <ul class="nav nav-pills nav-pills-lg mb-4 gap-3 about-tabs" id="aboutTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="education-tab" data-bs-toggle="tab" data-bs-target="#education-pane" type="button" role="tab" aria-controls="education-pane" aria-selected="true">
                                    Education
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="certifications-tab" data-bs-toggle="tab" data-bs-target="#certifications-pane" type="button" role="tab" aria-controls="certifications-pane" aria-selected="false">
                                    Certifications
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="aboutTabsContent">
                            <div class="tab-pane fade show active" id="education-pane" role="tabpanel" aria-labelledby="education-tab" tabindex="0">
                                <div class="d-grid gap-3">
                                    <article class="pillar-card glass-surface p-4">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                            <span class="badge badge-gold">University Gold Medalist</span>
                                            <span class="credential-code">M.Tech CSE</span>
                                        </div>
                                        <h3 class="h5 mb-1">Master of Technology in Computer Science &amp; Engineering</h3>
                                        <p class="fw-semibold mb-2 text-accent-emphasis">Maharishi Markandeshwar (Deemed to be University) — MMU, Mullana, Ambala</p>
                                        <p class="mb-0 section-muted">
                                            Awarded the Gold Medal for top academic rank. Specialized in distributed systems, advanced algorithms, Wireless Sensor Networks (WSN), and high-reliability software architecture.
                                        </p>
                                    </article>

                                    <article class="pillar-card glass-surface p-4">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                            <span class="badge badge-accent">Engineering Foundation</span>
                                            <span class="credential-code">B.Tech IT</span>
                                        </div>
                                        <h3 class="h5 mb-1">Bachelor of Technology in Information Technology</h3>
                                        <p class="fw-semibold mb-2 text-accent-emphasis">Rajasthan Technical University (RTU) — Kota / Bundi, Rajasthan</p>
                                        <p class="mb-0 section-muted">
                                            Built strong systems and software foundations across data structures, database management, computer networks, C/C++, and full-stack web engineering.
                                        </p>
                                    </article>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="certifications-pane" role="tabpanel" aria-labelledby="certifications-tab" tabindex="0">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <article class="pillar-card glass-surface h-100 p-4">
                                            <span class="badge badge-gold mb-2">Enterprise Networking</span>
                                            <h3 class="h5 mb-1">Cisco CCNP &amp; CCNA</h3>
                                            <p class="mb-0 section-muted">Certified Network Professional &amp; Associate covering enterprise routing, switching, security, and resilient WAN topologies.</p>
                                        </article>
                                    </div>
                                    <div class="col-sm-6">
                                        <article class="pillar-card glass-surface h-100 p-4">
                                            <span class="badge badge-accent mb-2">AI/ML &amp; Agentic AI</span>
                                            <h3 class="h5 mb-1">Outskill &amp; Be10x</h3>
                                            <p class="mb-0 section-muted">Applied Generative AI, Agentic AI workflows, Gemini automation, and enterprise productivity engineering.</p>
                                        </article>
                                    </div>
                                    <div class="col-sm-6">
                                        <article class="pillar-card glass-surface h-100 p-4">
                                            <span class="badge badge-accent mb-2">System Design</span>
                                            <h3 class="h5 mb-1">Scaler &amp; Coding Ninjas</h3>
                                            <p class="mb-0 section-muted">Scalable distributed systems, data structures, algorithms, and high-throughput backend design.</p>
                                        </article>
                                    </div>
                                    <div class="col-sm-6">
                                        <article class="pillar-card glass-surface h-100 p-4">
                                            <span class="badge badge-accent mb-2">Full-Stack Mastery</span>
                                            <h3 class="h5 mb-1">freeCodeCamp</h3>
                                            <p class="mb-0 section-muted">Responsive web design, JavaScript algorithms, APIs, and modern full-stack software development.</p>
                                        </article>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Experience Section (Strict: Large Job & Freelancing Tabs, Zero Dates/Years, Only Taboola Company Name) -->
        <section id="experience" class="section-padding section-alt">
            <div class="container">
                <div class="section-header text-center mx-auto mb-4">
                    <span class="section-eyebrow">Career Trajectory</span>
                    <h2 class="section-title">Global Engineering &amp; Architecture Experience</h2>
                    <p class="section-muted">
                        Delivering production-grade web architecture, digital publisher ecosystems, cloud migrations, and resilient IT infrastructure across international markets.
                    </p>
                </div>

                <ul class="nav nav-pills nav-pills-lg justify-content-center mb-5 gap-3 experience-tabs" id="experienceTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="job-tab" data-bs-toggle="tab" data-bs-target="#job-pane" type="button" role="tab" aria-controls="job-pane" aria-selected="true">
                            Job
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="freelancing-tab" data-bs-toggle="tab" data-bs-target="#freelancing-pane" type="button" role="tab" aria-controls="freelancing-pane" aria-selected="false">
                            Freelancing
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="experienceTabsContent">
                    <div class="tab-pane fade show active" id="job-pane" role="tabpanel" aria-labelledby="job-tab" tabindex="0">
                        <div class="timeline">
                            <article class="timeline-item">
                                <div class="timeline-marker" aria-hidden="true"></div>
                                <div class="timeline-card glass-surface p-4 p-md-5">
                                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                        <div>
                                            <span class="badge badge-accent mb-2">Global Ad-Tech &amp; Publisher Ecosystems</span>
                                            <h3 class="h4 mb-1">Senior Software Development &amp; Solutions Engineering</h3>
                                            <p class="fw-semibold mb-0 text-accent-emphasis">Taboola &bull; APAC, EMEA &amp; LATAM Regions</p>
                                        </div>
                                        <span class="timeline-meta">Global Multi-Region Delivery</span>
                                    </div>
                                    <p class="section-muted mb-3">
                                        Spearheaded high-scale web integrations, publisher performance engineering, and cross-platform solution architecture across Asia-Pacific, Europe, Middle East, Africa, and Latin America—ensuring strict compatibility with major global publisher and search ecosystems.
                                    </p>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <ul class="experience-list mb-0">
                                                <li>Engineered resilient front-end and back-end integration patterns optimizing rendering speed, script isolation, and Core Web Vitals for high-traffic digital publishers.</li>
                                                <li>Guided enterprise accounts across Singapore, Japan, Australia, New Zealand, Europe, Dubai, and LATAM through complex technical onboardings.</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="experience-list mb-0">
                                                <li>Resolved mission-critical production escalations using structured root-cause diagnostics, API telemetry, and cross-timezone incident leadership.</li>
                                                <li>Mentored junior engineers and partner technical teams on JavaScript integration hygiene, SEO preservation, and scalable architecture best practices.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </article>

                            <article class="timeline-item">
                                <div class="timeline-marker" aria-hidden="true"></div>
                                <div class="timeline-card glass-surface p-4 p-md-5">
                                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                        <div>
                                            <span class="badge badge-accent mb-2">Infrastructure, Networking &amp; Mentorship</span>
                                            <h3 class="h4 mb-1">Network Administrator, Systems Engineer &amp; Technical Instructor</h3>
                                            <p class="fw-semibold mb-0 text-accent-emphasis">Enterprise IT, Hardware, IoT/WSN &amp; Engineering Training</p>
                                        </div>
                                        <span class="timeline-meta">Foundational Infrastructure</span>
                                    </div>
                                    <p class="section-muted mb-3">
                                        Built deep operational mastery in enterprise networking, hardware administration, electronics and IoT systems, and technical instruction—grounding software architecture decisions in real-world network topology and hardware constraints.
                                    </p>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <ul class="experience-list mb-0">
                                                <li>Administered CCNA and CCNP enterprise routing and switching topologies, VLAN segmentation, firewall hardening, and redundant backup architectures.</li>
                                                <li>Researched and engineered Wireless Sensor Networks (WSN) and IoT prototypes bridging embedded electronics with reliable software telemetry.</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="experience-list mb-0">
                                                <li>Delivered hands-on technical instruction and project management guidance across C, C++, Python, Web Development, and Networking fundamentals.</li>
                                                <li>Managed end-to-end IT support lifecycles, enterprise ticketing workflows, domain and hosting administration, and disaster recovery drills.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="freelancing-pane" role="tabpanel" aria-labelledby="freelancing-tab" tabindex="0">
                        <div class="timeline">
                            <article class="timeline-item">
                                <div class="timeline-marker" aria-hidden="true"></div>
                                <div class="timeline-card glass-surface p-4 p-md-5">
                                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                                        <div>
                                            <span class="badge badge-accent mb-2">Architecture, Cloud &amp; AI Advisory</span>
                                            <h3 class="h4 mb-1">Principal Full-Stack, Cloud &amp; Agentic AI Architect</h3>
                                            <p class="fw-semibold mb-0 text-accent-emphasis">Independent Consulting &amp; Global Freelance Delivery</p>
                                        </div>
                                        <span class="timeline-meta">End-to-End Product Delivery</span>
                                    </div>
                                    <p class="section-muted mb-3">
                                        Partnering with startups, digital agencies, and international clients across India, New Zealand, Australia, Europe, North America, and the Middle East to design custom software platforms, online stores, cloud infrastructure migrations, and AI-enabled automation systems.
                                    </p>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <ul class="experience-list mb-0">
                                                <li>Architected full-stack web and mobile-ready API backends using PHP 8+, Python, Django, Flask, MERN/MEAN, Next.js, WordPress, MySQL, PostgreSQL, and MongoDB.</li>
                                                <li>Executed seamless cloud and shared-to-dedicated hosting migrations with DNS/SSL cutovers, security hardening, and automated backup policies.</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <ul class="experience-list mb-0">
                                                <li>Designed Agentic AI pipelines combining modern LLM reasoning, speech-to-text, and Python data workflows to automate research, support, and operations.</li>
                                                <li>Implemented technical SEO, JSON-LD schema markup, analytics instrumentation, social media growth, and digital commerce infrastructure for online stores.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Skills & Expertise Section -->
        <section id="skills" class="section-padding">
            <div class="container">
                <div class="section-header text-center mx-auto mb-5">
                    <span class="section-eyebrow">Technical Matrix</span>
                    <h2 class="section-title">Full-Spectrum Engineering &amp; Architecture Stack</h2>
                    <p class="section-muted">
                        Polyglot engineering fluency spanning low-level languages, enterprise web frameworks, cloud infrastructure, databases, Cisco networking, and Agentic AI.
                    </p>
                </div>

                <div class="row g-4">
                    <div class="col-md-6 col-xl-4">
                        <div class="skill-card glass-surface h-100 p-4">
                            <h3 class="h5 mb-3 d-flex align-items-center gap-2">
                                <span class="skill-dot"></span>
                                <span>Full-Stack &amp; Core Languages</span>
                            </h3>
                            <div class="skill-tags">
                                <span class="skill-tag">PHP 8+</span>
                                <span class="skill-tag">Python</span>
                                <span class="skill-tag">JavaScript (ES6+)</span>
                                <span class="skill-tag">HTML5 &amp; CSS3</span>
                                <span class="skill-tag">Bootstrap 5</span>
                                <span class="skill-tag">C / C++</span>
                                <span class="skill-tag">React &amp; Next.js</span>
                                <span class="skill-tag">Node.js</span>
                                <span class="skill-tag">Angular</span>
                                <span class="skill-tag">MERN / MEAN</span>
                                <span class="skill-tag">Django &amp; Flask</span>
                                <span class="skill-tag">WordPress &amp; E-Commerce</span>
                                <span class="skill-tag">REST APIs &amp; Mobile Apps</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <div class="skill-card glass-surface h-100 p-4">
                            <h3 class="h5 mb-3 d-flex align-items-center gap-2">
                                <span class="skill-dot"></span>
                                <span>AI/ML &amp; Agentic AI</span>
                            </h3>
                            <div class="skill-tags">
                                <span class="skill-tag">Agentic AI</span>
                                <span class="skill-tag">Autonomous AI Agents</span>
                                <span class="skill-tag">Google Gemini</span>
                                <span class="skill-tag">Antigravity</span>
                                <span class="skill-tag">Whisper</span>
                                <span class="skill-tag">Whisk</span>
                                <span class="skill-tag">Flow</span>
                                <span class="skill-tag">Stitch</span>
                                <span class="skill-tag">NumPy</span>
                                <span class="skill-tag">Pandas</span>
                                <span class="skill-tag">PyCharm</span>
                                <span class="skill-tag">Prompt &amp; Workflow Engineering</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <div class="skill-card glass-surface h-100 p-4">
                            <h3 class="h5 mb-3 d-flex align-items-center gap-2">
                                <span class="skill-dot"></span>
                                <span>Cloud, DevOps &amp; Hosting</span>
                            </h3>
                            <div class="skill-tags">
                                <span class="skill-tag">AWS</span>
                                <span class="skill-tag">Google Cloud (GCP)</span>
                                <span class="skill-tag">Microsoft Azure</span>
                                <span class="skill-tag">Cloud Migrations</span>
                                <span class="skill-tag">DevOps Automation</span>
                                <span class="skill-tag">cPanel &amp; Shared Hosting</span>
                                <span class="skill-tag">Domain &amp; DNS Security</span>
                                <span class="skill-tag">Backup &amp; Disaster Recovery</span>
                                <span class="skill-tag">ServiceNow</span>
                                <span class="skill-tag">IBM &amp; Enterprise Platforms</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <div class="skill-card glass-surface h-100 p-4">
                            <h3 class="h5 mb-3 d-flex align-items-center gap-2">
                                <span class="skill-dot"></span>
                                <span>Databases &amp; Data Systems</span>
                            </h3>
                            <div class="skill-tags">
                                <span class="skill-tag">MySQL</span>
                                <span class="skill-tag">PostgreSQL</span>
                                <span class="skill-tag">MongoDB (NoSQL)</span>
                                <span class="skill-tag">Relational Schema Design</span>
                                <span class="skill-tag">SQL Optimization</span>
                                <span class="skill-tag">Database Migration</span>
                                <span class="skill-tag">Excel Analytics</span>
                                <span class="skill-tag">Automated Data Pipelines</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <div class="skill-card glass-surface h-100 p-4">
                            <h3 class="h5 mb-3 d-flex align-items-center gap-2">
                                <span class="skill-dot"></span>
                                <span>Networking, Hardware &amp; IoT</span>
                            </h3>
                            <div class="skill-tags">
                                <span class="skill-tag">Cisco CCNA</span>
                                <span class="skill-tag">Cisco CCNP</span>
                                <span class="skill-tag">Network Administration</span>
                                <span class="skill-tag">Hardware Engineering</span>
                                <span class="skill-tag">Electronics</span>
                                <span class="skill-tag">Internet of Things (IoT)</span>
                                <span class="skill-tag">Wireless Sensor Networks (WSN)</span>
                                <span class="skill-tag">Enterprise IT Support</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <div class="skill-card glass-surface h-100 p-4">
                            <h3 class="h5 mb-3 d-flex align-items-center gap-2">
                                <span class="skill-dot"></span>
                                <span>Leadership, SEO &amp; Operations</span>
                            </h3>
                            <div class="skill-tags">
                                <span class="skill-tag">Solution Architecture</span>
                                <span class="skill-tag">Project &amp; Product Management</span>
                                <span class="skill-tag">Technical Instruction</span>
                                <span class="skill-tag">Technical SEO</span>
                                <span class="skill-tag">SMM &amp; Digital Marketing</span>
                                <span class="skill-tag">GTM &amp; GA4 Telemetry</span>
                                <span class="skill-tag">Zoom / Google Meet / Slack</span>
                                <span class="skill-tag">Global Client Advisory</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Architecture & Featured Work Section -->
        <section id="architecture" class="section-padding section-alt">
            <div class="container">
                <div class="section-header text-center mx-auto mb-5">
                    <span class="section-eyebrow">Selected Blueprints</span>
                    <h2 class="section-title">Architectural Case Studies &amp; Engineering Delivery</h2>
                    <p class="section-muted">
                        Representative production architectures combining security engineering, global scale, and pragmatic maintainability.
                    </p>
                </div>

                <div class="row g-4">
                    <div class="col-lg-6">
                        <article class="case-card glass-surface h-100 p-4 p-md-5 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="case-tag">Global Ad-Tech &amp; Web Performance</span>
                                <span class="case-number">01</span>
                            </div>
                            <h3 class="h4 mb-3">Multi-Region Publisher Integration &amp; Telemetry Architecture</h3>
                            <p class="section-muted mb-4">
                                Engineered resilient integration blueprints across APAC, EMEA, and LATAM publisher networks, ensuring non-blocking script execution, layout stability (CLS), and seamless compatibility across MSN/Microsoft and Google web ecosystems.
                            </p>
                            <ul class="case-outcomes list-unstyled mt-auto mb-0 d-grid gap-2">
                                <li><strong>Focus:</strong> Script isolation, latency diagnostics, and high-availability APIs</li>
                                <li><strong>Stack:</strong> JavaScript, HTML5/CSS3, REST APIs, CDN &amp; Edge Caching</li>
                            </ul>
                        </article>
                    </div>

                    <div class="col-lg-6">
                        <article class="case-card glass-surface h-100 p-4 p-md-5 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="case-tag">Cloud &amp; Hosting Resilience</span>
                                <span class="case-number">02</span>
                            </div>
                            <h3 class="h4 mb-3">Zero-Downtime Cloud &amp; cPanel Infrastructure Migration</h3>
                            <p class="section-muted mb-4">
                                Designed repeatable migration playbooks transitioning legacy monolithic sites and e-commerce stores across AWS, GCP, Azure, and hardened Linux/cPanel environments with DNS TTL orchestration and automated backup verification.
                            </p>
                            <ul class="case-outcomes list-unstyled mt-auto mb-0 d-grid gap-2">
                                <li><strong>Focus:</strong> Zero data loss cutovers, SSL/TLS enforcement, and uptime SLAs</li>
                                <li><strong>Stack:</strong> AWS, GCP, Azure, cPanel, MySQL/PostgreSQL, Apache/Nginx</li>
                            </ul>
                        </article>
                    </div>

                    <div class="col-lg-6">
                        <article class="case-card glass-surface h-100 p-4 p-md-5 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="case-tag">AI/ML &amp; Agentic Workflows</span>
                                <span class="case-number">03</span>
                            </div>
                            <h3 class="h4 mb-3">Agentic AI Automation &amp; Multi-Modal Processing Pipeline</h3>
                            <p class="section-muted mb-4">
                                Architected modular AI agent workflows uniting Gemini reasoning, Whisper speech-to-text, and Python/Flask microservices to automate enterprise triage, document summarization, and technical SEO intelligence.
                            </p>
                            <ul class="case-outcomes list-unstyled mt-auto mb-0 d-grid gap-2">
                                <li><strong>Focus:</strong> Deterministic tool orchestration, guardrails, and human-in-the-loop review</li>
                                <li><strong>Stack:</strong> Python, Flask/Django, NumPy, Pandas, Gemini, Whisper, Antigravity</li>
                            </ul>
                        </article>
                    </div>

                    <div class="col-lg-6">
                        <article class="case-card glass-surface h-100 p-4 p-md-5 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="case-tag">Web Security Engineering</span>
                                <span class="case-number">04</span>
                            </div>
                            <h3 class="h4 mb-3">Hardened Zero-CDN PHP 8+ Enterprise Web Architecture</h3>
                            <p class="section-muted mb-4">
                                Built self-contained web platforms eliminating external asset supply-chain risks by bundling local Bootstrap 5 and PHPMailer libraries behind strict CSRF session tokens, honeypot validation, and Apache security headers.
                            </p>
                            <ul class="case-outcomes list-unstyled mt-auto mb-0 d-grid gap-2">
                                <li><strong>Focus:</strong> Strict SameSite cookies, CSP/HSTS readiness, and SMTP relay security</li>
                                <li><strong>Stack:</strong> PHP 8+, PHPMailer, Bootstrap 5, Vanilla JS, .htaccess Hardening</li>
                            </ul>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- Education & Certifications Section -->
        <section id="credentials" class="section-padding">
            <div class="container">
                <div class="section-header text-center mx-auto mb-5">
                    <span class="section-eyebrow">Academic &amp; Industry Credentials</span>
                    <h2 class="section-title">Degrees, Distinctions &amp; Professional Certifications</h2>
                    <p class="section-muted">
                        Combining university-level computer science distinction with globally recognized networking and modern software certifications.
                    </p>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-lg-6">
                        <div class="credential-card glass-surface h-100 p-4 p-md-5">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge badge-gold">University Gold Medalist</span>
                                <span class="credential-code">M.Tech CSE</span>
                            </div>
                            <h3 class="h4 mb-2">Master of Technology in Computer Science &amp; Engineering</h3>
                            <p class="fw-semibold mb-2 text-accent-emphasis">Maharishi Markandeshwar (Deemed to be University) — MMU, Mullana, Ambala</p>
                            <p class="section-muted mb-0">
                                Graduated at the top of the cohort with the <strong>Gold Medal</strong>, specializing in advanced algorithms, distributed systems, Wireless Sensor Networks (WSN), and enterprise software engineering.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="credential-card glass-surface h-100 p-4 p-md-5">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge badge-accent">Engineering Foundation</span>
                                <span class="credential-code">B.Tech IT</span>
                            </div>
                            <h3 class="h4 mb-2">Bachelor of Technology in Information Technology</h3>
                            <p class="fw-semibold mb-2 text-accent-emphasis">Rajasthan Technical University (RTU) — Kota / Bundi, Rajasthan</p>
                            <p class="section-muted mb-0">
                                Built core engineering competence in data structures, operating systems, computer networks, database management systems, C/C++, and full-stack web technologies.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="cert-strip glass-surface p-4 p-md-5">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-4">
                            <h3 class="h5 mb-2">Verified Industry Certifications &amp; Upskilling</h3>
                            <p class="section-muted mb-0">
                                Continuous mastery across Cisco enterprise networking, modern software engineering, and AI productivity ecosystems.
                            </p>
                        </div>
                        <div class="col-lg-8">
                            <div class="row g-3">
                                <div class="col-sm-6 col-md-4">
                                    <div class="cert-badge-box">
                                        <span class="cert-title">Cisco CCNP</span>
                                        <span class="cert-sub">Certified Network Professional</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="cert-badge-box">
                                        <span class="cert-title">Cisco CCNA</span>
                                        <span class="cert-sub">Certified Network Associate</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="cert-badge-box">
                                        <span class="cert-title">freeCodeCamp</span>
                                        <span class="cert-sub">Full-Stack &amp; Algorithms</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="cert-badge-box">
                                        <span class="cert-title">Scaler</span>
                                        <span class="cert-sub">System Design &amp; Engineering</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="cert-badge-box">
                                        <span class="cert-title">Coding Ninjas</span>
                                        <span class="cert-sub">DSA &amp; Software Engineering</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="cert-badge-box">
                                        <span class="cert-title">Outskill &amp; Be10x</span>
                                        <span class="cert-sub">AI/ML &amp; Agentic Workflows</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Download Section (3 Buttons: Resume, VCard, LinkedIn with 2-3 line descriptions) -->
        <section id="download" class="section-padding section-alt">
            <div class="container">
                <div class="section-header text-center mx-auto mb-5">
                    <span class="section-eyebrow">Official Documents &amp; Network</span>
                    <h2 class="section-title">Download Credentials &amp; Connect</h2>
                    <p class="section-muted">
                        Access verified career documentation, save instant contact credentials, or connect directly on LinkedIn for senior engineering roles and global consulting.
                    </p>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                        <article class="glass-surface h-100 p-4 d-flex flex-column">
                            <h3 class="h5 mb-2">Resume (PDF)</h3>
                            <p class="section-muted mb-4">
                                Complete curriculum vitae detailing 14+ years of global engineering delivery, Taboola APAC/EMEA/LATAM leadership, M.Tech CSE Gold Medal distinction, and full-stack, cloud, AI/ML, and Cisco capabilities.
                            </p>
                            <a href="assets/docs/Satish_Yadav_Resume.pdf" class="btn btn-primary mt-auto d-inline-flex align-items-center justify-content-center gap-2" download>
                                <span>Resume</span>
                            </a>
                        </article>
                    </div>

                    <div class="col-md-4">
                        <article class="glass-surface h-100 p-4 d-flex flex-column">
                            <h3 class="h5 mb-2">Digital VCard (PDF)</h3>
                            <p class="section-muted mb-4">
                                Portable executive contact card containing direct phone, WhatsApp, email, portal URL, and advisory availability for instant offline reference across hiring panels and global partner teams.
                            </p>
                            <a href="assets/docs/Satish_Yadav_VCard.pdf" class="btn btn-outline-hero mt-auto d-inline-flex align-items-center justify-content-center gap-2" download>
                                <span>VCard</span>
                            </a>
                        </article>
                    </div>

                    <div class="col-md-4">
                        <article class="glass-surface h-100 p-4 d-flex flex-column">
                            <h3 class="h5 mb-2">LinkedIn Profile</h3>
                            <p class="section-muted mb-4">
                                Explore verified career endorsements, cross-regional recommendations, and ongoing insights on software architecture, cloud infrastructure migrations, and Agentic AI engineering.
                            </p>
                            <a href="https://www.linkedin.com/in/satish-yadav-69133317a/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-hero mt-auto d-inline-flex align-items-center justify-content-center gap-2">
                                <span>LinkedIn</span>
                            </a>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section (All 5 Coordinates + 5-Field Hardened Form) -->
        <section id="contact" class="section-padding">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-5">
                        <span class="section-eyebrow">Direct Engagement</span>
                        <h2 class="section-title mb-3">Let’s Architect Your Next High-Impact System</h2>
                        <p class="section-muted mb-4">
                            Available for Senior SDE leadership, cloud &amp; hosting migrations, custom full-stack engineering, AI/ML &amp; Agentic AI implementations, and enterprise network advisory worldwide.
                        </p>

                        <div class="d-grid gap-3 mb-4">
                            <div class="contact-info-tile glass-surface p-3 d-flex align-items-center gap-3">
                                <div class="contact-icon-wrap" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="small section-muted">Phone</div>
                                    <a href="tel:+917988416910" class="fw-semibold text-decoration-none">+91-798-841-6910</a>
                                </div>
                            </div>

                            <div class="contact-info-tile glass-surface p-3 d-flex align-items-center gap-3">
                                <div class="contact-icon-wrap" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="small section-muted">WhatsApp</div>
                                    <a href="https://wa.me/917988416910" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none">+91-798-841-6910</a>
                                </div>
                            </div>

                            <div class="contact-info-tile glass-surface p-3 d-flex align-items-center gap-3">
                                <div class="contact-icon-wrap" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                        <polyline points="22,6 12,13 2,6"></polyline>
                                    </svg>
                                </div>
                                <div>
                                    <div class="small section-muted">Email</div>
                                    <a href="mailto:hello@satishyadav.in" class="fw-semibold text-decoration-none">hello@satishyadav.in</a>
                                </div>
                            </div>

                            <div class="contact-info-tile glass-surface p-3 d-flex align-items-center gap-3">
                                <div class="contact-icon-wrap" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="2" y1="12" x2="22" y2="12"></line>
                                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="small section-muted">Website</div>
                                    <a href="https://www.satishyadav.in/" class="fw-semibold text-decoration-none">www.satishyadav.in</a>
                                </div>
                            </div>

                            <div class="contact-info-tile glass-surface p-3 d-flex align-items-center gap-3">
                                <div class="contact-icon-wrap" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                                        <rect x="2" y="9" width="4" height="12"></rect>
                                        <circle cx="4" cy="4" r="2"></circle>
                                    </svg>
                                </div>
                                <div>
                                    <div class="small section-muted">LinkedIn</div>
                                    <a href="https://www.linkedin.com/in/satish-yadav-69133317a/" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none">linkedin.com/in/satish-yadav-69133317a</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="contact-form-card glass-surface p-4 p-md-5">
                            <h3 class="h4 mb-2">Send a Secure Message</h3>
                            <p class="section-muted small mb-4">
                                Protected with strict session-bound CSRF validation, reCAPTCHA v3, and encrypted SMTP delivery.
                            </p>

                            <div id="formAlert" class="alert d-none" role="alert" aria-live="polite"></div>

                            <form id="contactForm" action="send-mail.php" method="POST" novalidate>
                                <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

                                <!-- Anti-spam honeypot field -->
                                <div class="hp-field" aria-hidden="true">
                                    <label for="company_fax">Company Fax</label>
                                    <input type="text" id="company_fax" name="company_fax" tabindex="-1" autocomplete="off">
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="contactName" class="form-label">Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="contactName" name="name" placeholder="e.g., Alex Morgan" required minlength="2" maxlength="100" autocomplete="name">
                                        <div class="invalid-feedback">Please enter your name (at least 2 characters).</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="contactEmail" class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="contactEmail" name="email" placeholder="name@company.com" required maxlength="150" autocomplete="email">
                                        <div class="invalid-feedback">Please provide a valid email address.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="contactPhone" class="form-label">Contact <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="contactPhone" name="contact" placeholder="+91-798-841-6910" required minlength="7" maxlength="30" autocomplete="tel">
                                        <div class="invalid-feedback">Please provide a valid contact number (at least 7 characters).</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="contactSubject" class="form-label">Subject <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="contactSubject" name="subject" placeholder="Consultation, role, or architecture" required minlength="4" maxlength="160">
                                        <div class="invalid-feedback">Please enter a subject (at least 4 characters).</div>
                                    </div>

                                    <div class="col-12">
                                        <label for="contactMessage" class="form-label">Message <span class="section-muted small">(Optional)</span></label>
                                        <textarea class="form-control" id="contactMessage" name="message" rows="5" placeholder="Share your timeline, technical stack, regional time zone, or goals..." maxlength="3000"></textarea>
                                        <div class="invalid-feedback">Message must not exceed 3000 characters or contain disallowed scripts.</div>
                                    </div>

                                    <div class="col-12 pt-2">
                                        <button type="submit" id="contactSubmitBtn" class="btn btn-primary btn-lg w-100 d-inline-flex align-items-center justify-content-center gap-2">
                                            <span class="btn-text">Send Encrypted Inquiry</span>
                                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- 3-Column Footer -->
    <footer class="site-footer py-5">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-5">
                    <h2 class="h5 fw-bold mb-2">Er. Satish Yadav</h2>
                    <p class="small section-muted mb-2">
                        M.Tech CSE Gold Medalist (MMU Mullana) &amp; B.Tech IT (RTU Kota) — Senior Software Development Engineer, Cloud &amp; AI/ML Architect with 14+ years of global delivery across Taboola (APAC, EMEA, LATAM), full-stack systems, and Cisco-certified networking.
                    </p>
                    <p class="small section-muted mb-0">
                        &copy; <?= $currentYear ?> Er. Satish Yadav. All rights reserved.
                    </p>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <h2 class="h6 text-uppercase tracking-wide mb-3">Quick Menu</h2>
                    <ul class="list-unstyled d-grid gap-2 mb-0 small">
                        <li><a href="#about" class="footer-link">About</a></li>
                        <li><a href="#experience" class="footer-link">Experience</a></li>
                        <li><a href="#download" class="footer-link">Download</a></li>
                        <li><a href="https://blogs.satishyadav.in" target="_blank" rel="noopener noreferrer" class="footer-link">Blogs</a></li>
                    </ul>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <h2 class="h6 text-uppercase tracking-wide mb-3">Contact</h2>
                    <ul class="list-unstyled d-grid gap-2 mb-0 small">
                        <li><span class="section-muted">Phone:</span> <a href="tel:+917988416910" class="footer-link">+91-798-841-6910</a></li>
                        <li><span class="section-muted">WhatsApp:</span> <a href="https://wa.me/917988416910" target="_blank" rel="noopener noreferrer" class="footer-link">+91-798-841-6910</a></li>
                        <li><span class="section-muted">Email:</span> <a href="mailto:hello@satishyadav.in" class="footer-link">hello@satishyadav.in</a></li>
                        <li><span class="section-muted">Portal:</span> <a href="https://www.satishyadav.in/" class="footer-link">www.satishyadav.in</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Go-To-Top Button -->
    <button type="button" id="goToTopBtn" class="btn btn-primary go-to-top-btn" aria-label="Scroll back to top" title="Go to top">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="18 15 12 9 6 15"></polyline>
        </svg>
    </button>

    <!-- Local Scripts (Zero CDN Dependencies) -->
    <script src="assets/bootstrap/js/bootstrap.bundle.min.js" defer></script>
    <script src="assets/js/main.js" defer></script>
</body>
</html>
