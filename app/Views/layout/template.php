<!DOCTYPE html>
<html lang="id" data-bs-theme="light"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'My CV'; ?> | Adriana Syahban</title>
    
    <link rel="icon" href="<?= base_url('assets/img/adrian.ico') ?>" type="image/ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* ==================== BASE STYLES ==================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            padding-left: 0;
            background-image: url('https://images.unsplash.com/photo-1557683316-9b09f16d3a6c?q=80&w=2070&auto=format&fit=crop');
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
        }
        
        /* Custom cursor pakai CSS! */
        /* REMOVED - Tidak dipakai */
        
        section {
            scroll-margin-top: 2rem;
            padding-top: 2rem;
        }
        
        /* ==================== GRADIENT TEXT ==================== */
        .gradient-text {
            background: linear-gradient(45deg, #00c6ff, #0072ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: inline-block;
            font-weight: 700;
        }
        
        [data-bs-theme="dark"] .gradient-text {
            text-shadow: 0 0 12px rgba(0, 198, 255, 0.8);
        }
        
        [data-bs-theme="light"] .gradient-text {
            text-shadow: 0 0 7px rgba(0, 114, 255, 0.4);
        }
        
        /* ==================== SIDEBAR ==================== */
        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            transition: left 0.3s ease-in-out;
            z-index: 1000;
            
            background: rgba(30, 30, 30, 0.5) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.2) !important;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
        }
        
        #sidebar.collapsed {
            left: -280px;
        }
        
        /* ==================== NAVBAR BRAND ==================== */
        .profile-icon-wrapper {
            display: inline-block;
            transition: transform 0.3s ease;
        }
        
        .profile-icon-wrapper:hover {
            transform: scale(1.1) rotate(5deg);
        }
        
        .sidebar-profile-photo {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #00c6ff;
            box-shadow: 0 0 20px rgba(0, 198, 255, 0.5);
            transition: all 0.3s ease;
        }
        
        .sidebar-profile-photo:hover {
            transform: scale(1.08);
            box-shadow: 0 0 30px rgba(0, 198, 255, 0.8);
        }
        
        /* ==================== NAVIGATION ==================== */
        .nav-icon {
            width: 28px;
            display: inline-block;
            text-align: center;
        }
        
        .nav-link {
            padding: 0.75rem 1rem !important;
            border-radius: 10px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 198, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .nav-link:hover::before {
            left: 100%;
        }
        
        .nav-link:hover {
            transform: translateX(5px);
            background-color: rgba(0, 198, 255, 0.1);
        }
        
        .nav-link.active {
            background-color: rgba(0, 198, 255, 0.2);
            border-left: 3px solid #00c6ff;
            font-weight: 600;
        }
        
        .nav-pills .nav-item {
            transition: all 0.3s ease;
        }
        
        /* ==================== THEME SWITCHER BUTTON ==================== */
        button.nav-link {
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            display: block;
        }
        
        button.nav-link:hover {
            color: inherit;
            background-color: rgba(0, 198, 255, 0.1);
        }
        
        button.nav-link i {
            transition: transform 0.3s ease;
        }
        
        button.nav-link:hover i {
            transform: rotate(20deg) scale(1.1);
        }
        
        /* ==================== MAIN CONTENT ==================== */
        #main-content {
            padding-left: 280px;
            padding: 3rem;
            transition: padding-left 0.3s ease-in-out;
            min-height: 100vh;
        }
        
        #main-content.collapsed {
            padding-left: 0;
        }
        
        /* ==================== SIDEBAR TOGGLE BUTTON ==================== */
        #sidebar-toggle {
            position: fixed;
            top: 1.5rem;
            left: 295px;
            z-index: 1001;
            transition: left 0.3s ease-in-out;
            
            background: rgba(30, 30, 30, 0.5) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        #sidebar.collapsed + #main-content #sidebar-toggle {
            left: 1.5rem;
        }
        
        #sidebar-toggle:hover {
            color: white;
            background: rgba(0, 123, 255, 0.7) !important;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }
        
        /* ==================== CARDS ==================== */
        .card {
            background: rgba(30, 30, 30, 0.5) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            border-radius: 15px !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3) !important;
            transition: all 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 198, 255, 0.2) !important;
            border-color: rgba(0, 198, 255, 0.4) !important;
        }
        
        /* ==================== TIMELINE ==================== */
        .timeline-item {
            border-left: 3px solid var(--bs-primary);
            padding-left: 1.5rem;
            position: relative;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
        }
        
        .timeline-item::before {
            content: '';
            width: 15px;
            height: 15px;
            background: var(--bs-primary);
            border: 3px solid rgba(30, 30, 30, 0.8);
            border-radius: 50%;
            position: absolute;
            left: -9px;
            top: 5px;
            box-shadow: 0 0 0 4px rgba(0, 198, 255, 0.2);
            transition: all 0.3s ease;
        }
        
        .timeline-item:hover::before {
            transform: scale(1.3);
            box-shadow: 0 0 0 6px rgba(0, 198, 255, 0.3);
        }
        
        /* ==================== FOOTER ==================== */
        footer {
            border-top: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: #fff !important;
            background: rgba(15, 20, 30, 0.5);
            backdrop-filter: blur(10px);
            margin-top: 3rem;
        }
        
        footer .text-muted {
            color: #ddd !important;
        }
        
        /* ==================== DARK THEME ==================== */
        [data-bs-theme="dark"] .card,
        [data-bs-theme="dark"] #sidebar {
            background: rgba(30, 30, 30, 0.5) !important;
            color: #f8f9fa;
        }
        
        [data-bs-theme="dark"] .card .text-muted,
        [data-bs-theme="dark"] #sidebar .text-muted {
            color: #ced4da !important;
        }
        
        [data-bs-theme="dark"] .nav-link,
        [data-bs-theme="dark"] button.nav-link {
            color: #e9ecef;
        }
        
        [data-bs-theme="dark"] .nav-link:hover,
        [data-bs-theme="dark"] button.nav-link:hover {
            color: #00c6ff;
        }
        
        [data-bs-theme="dark"] .list-group-item {
            color: #e9ecef;
            background: transparent !important;
            border-color: rgba(255, 255, 255, 0.2) !important;
            transition: all 0.3s ease;
        }
        
        [data-bs-theme="dark"] .list-group-item:hover {
            background: rgba(0, 198, 255, 0.1) !important;
            border-color: rgba(0, 198, 255, 0.3) !important;
            transform: translateX(5px);
        }
        
        /* ==================== LIGHT THEME ==================== */
        [data-bs-theme="light"] .card,
        [data-bs-theme="light"] #sidebar {
            background: rgba(255, 255, 255, 0.3) !important;
            color: #212529;
        }
        
        [data-bs-theme="light"] .card .text-muted,
        [data-bs-theme="light"] #sidebar .text-muted {
            color: #495057 !important;
        }
        
        [data-bs-theme="light"] .nav-link,
        [data-bs-theme="light"] button.nav-link {
            color: #343a40;
        }
        
        [data-bs-theme="light"] .nav-link:hover,
        [data-bs-theme="light"] button.nav-link:hover {
            color: #0072ff;
        }
        
        [data-bs-theme="light"] .list-group-item {
            color: #343a40;
            background: transparent !important;
            border-color: rgba(0, 0, 0, 0.1) !important;
            transition: all 0.3s ease;
        }
        
        [data-bs-theme="light"] .list-group-item:hover {
            background: rgba(0, 198, 255, 0.1) !important;
            border-color: rgba(0, 198, 255, 0.3) !important;
            transform: translateX(5px);
        }
        
        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 768px) {
            #sidebar {
                width: 280px;
                left: -280px;
            }
            
            #sidebar.show {
                left: 0;
            }
            
            #main-content {
                padding-left: 0;
                padding: 1.5rem;
            }
            
            #sidebar-toggle {
                left: 1.5rem;
            }
        }
        
        /* ==================== SCROLL ANIMATIONS ==================== */
        section {
            animation: fadeInUp 0.6s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* ==================== CUSTOM SCROLLBAR ==================== */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(20, 20, 20, 0.5);
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #00c6ff, #0072ff);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #00d4ff, #0080ff);
        }
    </style>
</head>

<body>
    <!-- ==================== SIDEBAR ==================== -->
    <nav id="sidebar">
        <div class="text-center mb-4">
            <div class="profile-icon-wrapper mb-3">
                <!-- Foto profil dari database, fallback ke icon kalau gak ada -->
                <?php if (!empty($biodata['foto_profil']) && file_exists(FCPATH . 'assets/img/' . $biodata['foto_profil'])) : ?>
                    <img src="<?= base_url('assets/img/' . $biodata['foto_profil']) ?>" 
                         alt="Profile Photo" 
                         class="sidebar-profile-photo">
                <?php else : ?>
                    <i class="bi bi-person-circle" style="font-size: 4rem; color: #00c6ff;"></i>
                <?php endif; ?>
            </div>
            <span class="gradient-text d-block"><?= esc($biodata['nama_lengkap'] ?? 'Adriana Syahban\'s CV') ?></span>
        </div>
        
        <ul class="nav nav-pills flex-column gap-2">
            <li class="nav-item">
                <a class="nav-link active" href="#biodata">
                    <i class="bi bi-person-fill nav-icon me-2"></i> Beranda
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#pendidikan">
                    <i class="bi bi-mortarboard-fill nav-icon me-2"></i> Pendidikan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#pengalaman">
                    <i class="bi bi-briefcase-fill nav-icon me-2"></i> Pengalaman
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#keahlian">
                    <i class="bi bi-lightning-charge-fill nav-icon me-2"></i> Keahlian
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#portofolio">
                    <i class="bi bi-journal-album nav-icon me-2"></i> Portofolio
                </a>
            </li>
            
            <li class="nav-item mt-3">
                <hr class="mx-3 my-2"> 
                <button class="nav-link" id="theme-switcher" type="button">
                    <i class="bi bi-sun-fill nav-icon me-2" id="theme-icon-sun"></i>
                    <i class="bi bi-moon-fill nav-icon me-2 d-none" id="theme-icon-moon"></i>
                    Ganti Tema
                </button>
            </li>
        </ul>
        
        <div class="mt-auto"></div>
    </nav>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="container-fluid p-4 p-md-5" id="main-content">
        <!-- Toggle Button -->
        <button class="btn btn-outline-primary" id="sidebar-toggle" type="button">
            <i class="bi bi-list"></i>
        </button>
        
        <!-- Content Section -->
        <?= $this->renderSection('content') ?>

        <!-- Footer -->
        <footer class="text-center p-4 mt-5 border-top">
            <p class="mb-0 text-muted small">
                ✨ Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> CodeIgniter 4 & Bootstrap 5 ✨
            </p>
        </footer>
    </main>

    <!-- ==================== SCRIPTS ==================== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ========== THEME SWITCHER ==========
        (function() {
            const htmlElement = document.documentElement;
            const switcherButton = document.getElementById('theme-switcher');
            const iconSun = document.getElementById('theme-icon-sun');
            const iconMoon = document.getElementById('theme-icon-moon');
            
            function getPreferredTheme() {
                return localStorage.getItem('theme') || 'light';
            }
            
            function setTheme(theme) {
                htmlElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('theme', theme);
                
                if (theme === 'dark') {
                    iconSun.classList.add('d-none');
                    iconMoon.classList.remove('d-none');
                } else {
                    iconSun.classList.remove('d-none');
                    iconMoon.classList.add('d-none');
                }
            }
            
            const currentTheme = getPreferredTheme();
            setTheme(currentTheme);
            
            switcherButton.addEventListener('click', () => {
                const newTheme = htmlElement.getAttribute('data-bs-theme') === 'light' ? 'dark' : 'light';
                setTheme(newTheme);
            });
        })();

        // ========== SIDEBAR TOGGLE ==========
        (function() {
            const toggleButton = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');

            toggleButton.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('collapsed');
            });
        })();
        
        // ========== ACTIVE NAV ON SCROLL & CLICK ==========
        (function() {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link[href^="#"]:not(#theme-switcher)');
            let isScrolling = false;
            let scrollTimeout;
            
            function setActiveNav() {
                if (isScrolling) return; // Skip if user just clicked
                
                let currentSection = '';
                let fromTop = window.pageYOffset + 150;
                
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    
                    if (fromTop >= sectionTop && fromTop < sectionTop + sectionHeight) {
                        currentSection = section.getAttribute('id');
                    }
                });
                
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + currentSection) {
                        link.classList.add('active');
                    }
                });
            }
            
            // Click event with priority
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Set flag to prevent scroll event interference
                    isScrolling = true;
                    
                    // Immediately update active state
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Clear any existing timeout
                    clearTimeout(scrollTimeout);
                    
                    // Reset flag after scroll animation completes
                    scrollTimeout = setTimeout(() => {
                        isScrolling = false;
                    }, 1000);
                });
            });
            
            // Throttled scroll event
            let scrollTimer;
            window.addEventListener('scroll', function() {
                clearTimeout(scrollTimer);
                scrollTimer = setTimeout(setActiveNav, 100);
            });
            
            window.addEventListener('load', setActiveNav);
        })();
    </script>
</body>
</html>