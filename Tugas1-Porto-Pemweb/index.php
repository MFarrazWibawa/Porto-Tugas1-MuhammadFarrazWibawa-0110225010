<?php
$pageTitle = "Home";
require_once 'config.php';
?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<!-- Main Content Area -->
<div class="container mt-4">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <!-- MAIN: 9 grid -->
        <div class="col-md-9">
            <!-- Page Title -->
            <div class="d-flex align-items-center mb-4 pb-2" style="border-bottom: 2px solid var(--border);">
                <i class="bi bi-house-fill me-2" style="color: var(--primary); font-size: 1.5rem;"></i>
                <h2 class="mb-0" style="color: var(--dark); font-family: 'Playfair Display', serif;">Beranda</h2>
            </div>

            <!-- Profile Card Horizontal (Bootstrap Card) -->
            <div class="card border-0 shadow-sm mb-4 overflow-hidden" style="border-left: 5px solid var(--primary) !important;">
                <div class="row g-0">
                    <div class="col-md-4" style="background: linear-gradient(135deg, var(--dark), #2d2d4e);">
                        <div class="d-flex flex-column align-items-center justify-content-center h-100 p-4">
                            <img src="https://ui-avatars.com/api/?name=Muhammad+Farraz+Wibawa&background=6c63ff&color=fff&size=90&bold=true&rounded=true" 
                                 class="rounded-circle border border-4 mb-3"
                                 style="width: 140px; height: 140px; object-fit: cover; border-color: var(--primary) !important;"
                                 alt="Profile Photo">
                            <h5 class="text-white mb-1" style="font-family: 'Playfair Display', serif;">Farraz</h5>
                            <span class="badge" style="background-color: var(--primary); color: var(--dark);">Full Stack Developer</span>
                            <div class="d-flex gap-2 mt-3">
                                <a href="#" class="btn btn-sm btn-outline-light px-2 py-1"><i class="bi bi-github"></i></a>
                                <a href="#" class="btn btn-sm btn-outline-light px-2 py-1"><i class="bi bi-linkedin"></i></a>
                                <a href="#" class="btn btn-sm btn-outline-light px-2 py-1"><i class="bi bi-twitter-x"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card-body p-4">
                            <h3 style="font-family: 'Playfair Display', serif; color: var(--dark);">Halo, Saya Muhammad Farraz Wibawa! 👋</h3>
                            <p class="text-muted mb-3">
                                Seorang <strong>Full Stack Developer</strong> yang passionate dalam membangun aplikasi web yang elegan, 
                                fungsional, dan berdampak. Dengan pengalaman lebih dari 3 tahun di industri teknologi, 
                                saya selalu berusaha menciptakan solusi inovatif untuk setiap tantangan.
                            </p>
                            <hr style="border-color: rgba(200,169,110,0.4);">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-geo-alt-fill" style="color: var(--primary);"></i>
                                        <div>
                                            <small class="text-muted d-block">Lokasi</small>
                                            <span class="fw-semibold small">Depok, Jawa Barat</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-briefcase-fill" style="color: var(--primary);"></i>
                                        <div>
                                            <small class="text-muted d-block">Status</small>
                                            <span class="fw-semibold small text-success">Open to Work</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-calendar-check-fill" style="color: var(--primary);"></i>
                                        <div>
                                            <small class="text-muted d-block">Pengalaman</small>
                                            <span class="fw-semibold small">3+ Tahun</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-mortarboard-fill" style="color: var(--primary);"></i>
                                        <div>
                                            <small class="text-muted d-block">Pendidikan</small>
                                            <span class="fw-semibold small">S1 Informatika</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="about.php" class="btn btn-sm me-2" style="background-color: var(--dark); color: var(--primary); border: 1px solid var(--primary);">
                                    <i class="bi bi-person me-1"></i>Tentang Saya
                                </a>
                                <a href="contact.php" class="btn btn-sm" style="background-color: var(--primary); color: var(--dark); font-weight: 600;">
                                    <i class="bi bi-envelope me-1"></i>Hubungi Saya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Skills Section -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 style="font-family:'Playfair Display',serif; color:var(--dark); border-left:4px solid var(--primary); padding-left:12px;">
                        Keahlian Teknis
                    </h5>
                </div>
                <?php
                $skills = [
                    ['PHP', 75, 'bi-filetype-php'],
                    ['JavaScript', 75, 'bi-filetype-js'],
                    ['Bootstrap', 75, 'bi-bootstrap-fill'],
                    ['MySQL', 70, 'bi-database-fill'],
                    ['HTML/CSS', 85, 'bi-filetype-html'],
                    ['Laravel', 30, 'bi-gear-fill'],
                ];
                foreach ($skills as $skill): ?>
                <div class="col-md-4 col-6">
                    <div class="card border-0 bg-white shadow-sm p-3 h-100">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi <?= $skill[2] ?>" style="color: var(--primary); font-size:1.3rem;"></i>
                            <span class="fw-semibold small"><?= $skill[0] ?></span>
                            <span class="ms-auto small text-muted"><?= $skill[1] ?>%</span>
                        </div>
                        <div class="progress" style="height: 6px; background: var(--border);">
                            <div class="progress-bar" style="width: <?= $skill[1] ?>%; background-color: var(--primary);"></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
