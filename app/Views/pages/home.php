<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<!-- ==================== BIODATA SECTION ==================== -->
<section id="biodata">
    <div class="card shadow-sm border-0 p-4 p-md-5">
        <div class="row g-4 align-items-center">
            <!-- Photo Column -->
            <div class="col-md-4 text-center">
                <div class="profile-photo-wrapper">
                    <img src="<?= base_url('assets/img/' . ($biodata['foto_profil'] ?? 'default.jpg')) ?>" 
                         class="img-fluid rounded-circle profile-photo" 
                         alt="Foto Profil">
                </div>
            </div>
            
            <!-- Info Column -->
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-2 animate-text">
                    <?= esc($biodata['nama_lengkap'] ?? 'Nama Anda') ?>
                </h1>
                <p class="lead text-muted mb-3">
                    <i class="bi bi-mortarboard-fill me-2"></i>Informatics Engineering | Mahasiswa
                </p>
                <p class="mb-4" style="line-height: 1.8;">
                    <?= esc($biodata['ringkasan_profesional'] ?? 'Deskripsi diri.') ?>
                </p>
                
                <!-- Social Links -->
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="mailto:<?= esc($biodata['email'] ?? '') ?>" class="btn btn-outline-primary btn-modern">
                        <i class="bi bi-envelope-fill me-2"></i>Email
                    </a>
                    <a href="<?= esc($biodata['linkedin_url'] ?? '#') ?>" target="_blank" class="btn btn-outline-primary btn-modern">
                        <i class="bi bi-linkedin me-2"></i>LinkedIn
                    </a>
                    <a href="<?= esc($biodata['website_url'] ?? '#') ?>" target="_blank" class="btn btn-outline-primary btn-modern">
                        <i class="bi bi-github me-2"></i>GitHub
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== PENDIDIKAN SECTION ==================== -->
<section id="pendidikan" class="mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4 p-md-5">
            <div class="section-title mb-4">
                <h2 class="h3 fw-bold d-flex align-items-center">
                    <span class="icon-wrapper me-3">
                        <i class="bi bi-mortarboard-fill"></i>
                    </span>
                    Riwayat Pendidikan
                </h2>
            </div>
            
            <?php if (!empty($pendidikan)) : ?>
                <?php foreach ($pendidikan as $index => $p) : ?>
                    <div class="education-item <?= $index !== array_key_last($pendidikan) ? 'mb-4 pb-4 border-bottom' : '' ?>">
                        <div class="d-flex align-items-start">
                            <div class="me-3">
                                <div class="education-icon">
                                    <i class="bi bi-book-fill"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-2"><?= esc($p['nama_institusi']) ?></h5>
                                <p class="text-primary mb-1">
                                    <i class="bi bi-award-fill me-2"></i>
                                    <?= esc($p['jenjang']) ?> - <?= esc($p['jurusan']) ?>
                                </p>
                                <small class="text-muted">
                                    <i class="bi bi-calendar-event me-2"></i>
                                    <?= esc($p['tahun_mulai']) ?> - <?= esc($p['tahun_selesai'] ?? 'Sekarang') ?>
                                </small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted opacity-25"></i>
                    <p class="text-muted mt-3">Data pendidikan belum ada.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ==================== PENGALAMAN SECTION ==================== -->
<section id="pengalaman" class="mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4 p-md-5">
            <div class="section-title mb-4">
                <h2 class="h3 fw-bold d-flex align-items-center">
                    <span class="icon-wrapper me-3">
                        <i class="bi bi-briefcase-fill"></i>
                    </span>
                    Pengalaman Kerja
                </h2>
            </div>
            
            <?php if (!empty($pengalaman)) : ?>
                <?php foreach ($pengalaman as $peng) : ?>
                    <div class="timeline-item mb-4">
                        <h5 class="fw-bold mb-2"><?= esc($peng['posisi']) ?></h5>
                        <p class="text-primary mb-2">
                            <i class="bi bi-building me-2"></i>
                            <?= esc($peng['nama_perusahaan']) ?>
                        </p>
                        <small class="text-muted d-block mb-3">
                            <i class="bi bi-calendar-range me-2"></i>
                            <?= date('M Y', strtotime($peng['tanggal_mulai'])) ?> - 
                            <?= $peng['tanggal_selesai'] ? date('M Y', strtotime($peng['tanggal_selesai'])) : 'Sekarang' ?>
                        </small>
                        <p class="description-text"><?= esc($peng['deskripsi_pekerjaan']) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted opacity-25"></i>
                    <p class="text-muted mt-3">Data pengalaman belum ada.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ==================== KEAHLIAN SECTION ==================== -->
<section id="keahlian" class="mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4 p-md-5">
            <div class="section-title mb-4">
                <h2 class="h3 fw-bold d-flex align-items-center">
                    <span class="icon-wrapper me-3">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </span>
                    Keahlian & Kompetensi
                </h2>
            </div>
            
            <?php if (!empty($skill)) : ?>
                <div class="row g-4">
                    <?php foreach ($skill as $s) : ?>
                        <div class="col-md-6">
                            <div class="skill-item">
                                <div class="d-flex justify-content-between mb-2">
                                    <label class="form-label fw-semibold mb-0">
                                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                        <?= esc($s['nama_keahlian']) ?>
                                    </label>
                                    <span class="badge bg-primary"><?= esc($s['level_persentase']) ?>%</span>
                                </div>
                                <div class="progress skill-progress" 
                                     role="progressbar" 
                                     aria-valuenow="<?= esc($s['level_persentase']) ?>" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    <div class="progress-bar" 
                                         style="width: <?= esc($s['level_persentase']) ?>%"
                                         data-progress="<?= esc($s['level_persentase']) ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted opacity-25"></i>
                    <p class="text-muted mt-3">Data keahlian belum ada.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ==================== PORTOFOLIO SECTION ==================== -->
<section id="portofolio" class="mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4 p-md-5">
            <div class="section-title mb-4">
                <h2 class="h3 fw-bold d-flex align-items-center">
                    <span class="icon-wrapper me-3">
                        <i class="bi bi-journal-album"></i>
                    </span>
                    Portofolio Proyek
                </h2>
            </div>
            
            <?php if (!empty($portofolio)) : ?>
                <div class="row g-4">
                    <?php foreach ($portofolio as $porto) : ?>
                        <div class="col-md-6">
                            <a href="<?= esc($porto['url_proyek']) ?>" 
                               target="_blank" 
                               class="portfolio-card text-decoration-none">
                                <div class="portfolio-card-inner p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div class="portfolio-icon">
                                            <i class="bi bi-folder-fill"></i>
                                        </div>
                                        <div class="external-link-icon">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </div>
                                    </div>
                                    <h5 class="fw-bold mb-2"><?= esc($porto['nama_proyek']) ?></h5>
                                    <p class="text-muted small mb-0"><?= esc($porto['deskripsi']) ?></p>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted opacity-25"></i>
                    <p class="text-muted mt-3">Data portofolio belum ada.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
    /* ==================== PROFILE PHOTO ==================== */
    .profile-photo-wrapper {
        position: relative;
        display: inline-block;
        animation: fadeInScale 0.8s ease-out;
    }
    
    .profile-photo {
        width: 220px !important;
        height: 220px !important;
        object-fit: cover;
        border: 5px solid #00c6ff;
        box-shadow: 0 0 30px rgba(0, 198, 255, 0.4);
        transition: all 0.4s ease;
    }
    
    .profile-photo:hover {
        transform: scale(1.05);
        box-shadow: 0 0 40px rgba(0, 198, 255, 0.6);
    }
    
    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.8);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    /* ==================== SECTION TITLES ==================== */
    .section-title h2 {
        position: relative;
        padding-bottom: 1rem;
    }
    
    .section-title h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, #00c6ff, #0072ff);
        border-radius: 2px;
    }
    
    .icon-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, rgba(0, 198, 255, 0.2), rgba(0, 114, 255, 0.2));
        border-radius: 12px;
        color: #00c6ff;
        font-size: 1.3rem;
    }
    
    /* ==================== BUTTONS ==================== */
    .btn-modern {
        border-radius: 10px;
        padding: 0.6rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .btn-modern::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(0, 198, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.5s, height 0.5s;
    }
    
    .btn-modern:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .btn-modern i {
        transition: transform 0.3s ease;
    }
    
    .btn-modern:hover i {
        transform: scale(1.2);
    }
    
    /* ==================== EDUCATION ITEMS ==================== */
    .education-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, rgba(0, 198, 255, 0.2), rgba(0, 114, 255, 0.2));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00c6ff;
        font-size: 1.5rem;
    }
    
    .education-item {
        transition: all 0.3s ease;
    }
    
    .education-item:hover {
        transform: translateX(10px);
    }
    
    /* ==================== SKILL PROGRESS ==================== */
    .skill-item {
        padding: 1.2rem;
        background: rgba(0, 198, 255, 0.05);
        border-radius: 12px;
        border: 1px solid rgba(0, 198, 255, 0.1);
        transition: all 0.3s ease;
    }
    
    .skill-item:hover {
        background: rgba(0, 198, 255, 0.1);
        border-color: rgba(0, 198, 255, 0.3);
        transform: translateY(-3px);
    }
    
    .skill-progress {
        height: 12px;
        background: rgba(15, 20, 40, 0.5);
        border-radius: 10px;
        overflow: hidden;
    }
    
    .skill-progress .progress-bar {
        background: linear-gradient(90deg, #00c6ff, #0072ff);
        border-radius: 10px;
        position: relative;
        overflow: hidden;
    }
    
    .skill-progress .progress-bar::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        animation: shimmer 2s infinite;
    }
    
    @keyframes shimmer {
        to {
            left: 100%;
        }
    }
    
    /* ==================== PORTFOLIO CARDS ==================== */
    .portfolio-card {
        display: block;
        height: 100%;
        color: inherit;
    }
    
    .portfolio-card-inner {
        height: 100%;
        background: rgba(0, 198, 255, 0.05);
        border: 1px solid rgba(0, 198, 255, 0.2);
        border-radius: 15px;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }
    
    .portfolio-card-inner::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(0, 198, 255, 0.1) 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.5s ease;
    }
    
    .portfolio-card:hover .portfolio-card-inner::before {
        opacity: 1;
    }
    
    .portfolio-card:hover .portfolio-card-inner {
        transform: translateY(-10px);
        border-color: rgba(0, 198, 255, 0.5);
        box-shadow: 0 15px 40px rgba(0, 198, 255, 0.3);
    }
    
    .portfolio-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, rgba(0, 198, 255, 0.2), rgba(0, 114, 255, 0.2));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #00c6ff;
        font-size: 1.5rem;
        transition: transform 0.3s ease;
    }
    
    .portfolio-card:hover .portfolio-icon {
        transform: scale(1.1) rotate(5deg);
    }
    
    .external-link-icon {
        color: #00c6ff;
        font-size: 1.2rem;
        transition: transform 0.3s ease;
    }
    
    .portfolio-card:hover .external-link-icon {
        transform: translate(5px, -5px);
    }
    
    /* ==================== DESCRIPTION TEXT ==================== */
    .description-text {
        line-height: 1.8;
        color: rgba(255, 255, 255, 0.8);
    }
    
    [data-bs-theme="light"] .description-text {
        color: rgba(0, 0, 0, 0.7);
    }
    
    /* ==================== ANIMATIONS ==================== */
    .animate-text {
        animation: slideInLeft 0.6s ease-out;
    }
    
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>

<?= $this->endSection() ?>