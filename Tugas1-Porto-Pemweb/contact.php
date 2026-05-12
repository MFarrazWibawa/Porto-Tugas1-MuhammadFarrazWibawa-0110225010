<?php
$pageTitle = "Contact Me";
require_once 'config.php';
?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="container mt-4">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <div class="col-md-9">
            <div class="d-flex align-items-center mb-4 pb-2" style="border-bottom: 2px solid var(--border);">
                <i class="bi bi-envelope-fill me-2" style="color: var(--primary); font-size: 1.5rem;"></i>
                <h2 class="mb-0" style="color: var(--dark); font-family: 'Playfair Display', serif;">Hubungi Saya</h2>
            </div>

            <p class="text-muted mb-4">Terhubung dengan saya melalui berbagai platform sosial media berikut:</p>

            <!-- Bootstrap Card Groups for Social Media -->
            <div class="card-group mb-4">
                <!-- GitHub -->
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:70px;height:70px;background:var(--dark);">
                            <i class="bi bi-github text-white" style="font-size:2rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold">GitHub</h5>
                        <p class="card-text text-muted small">Lihat project dan kontribusi open source saya di GitHub.</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-4">
                        <a href="https://github.com/MFarrazWibawa" target="_blank" 
                           class="btn btn-sm btn-dark w-100">
                            <i class="bi bi-box-arrow-up-right me-1"></i>@MFarrazWibawa
                        </a>
                    </div>
                </div>

                <!-- LinkedIn -->
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:70px;height:70px;background:#0077b5;">
                            <i class="bi bi-linkedin text-white" style="font-size:2rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold">LinkedIn</h5>
                        <p class="card-text text-muted small">Jaringan profesional dan pengalaman kerja saya tersedia di sini.</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-4">
                        <a href="https://linkedin.com/in/Muhammad Farraz Wibawa" target="_blank" 
                           class="btn btn-sm w-100" style="background:#0077b5; color:white;">
                            <i class="bi bi-box-arrow-up-right me-1"></i>MuhammadFarrazWibawa
                        </a>
                    </div>
                </div>

                <!-- Instagram -->
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:70px;height:70px;background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);">
                            <i class="bi bi-instagram text-white" style="font-size:2rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold">Instagram</h5>
                        <p class="card-text text-muted small">Foto, kehidupan sehari-hari, dan momen menarik saya.</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-4">
                        <a href="https://instagram.com/_mhmdfarraz" target="_blank" 
                           class="btn btn-sm w-100 text-white"
                           style="background: linear-gradient(45deg,#f09433,#e6683c,#dc2743);">
                            <i class="bi bi-box-arrow-up-right me-1"></i>@_mhmdfarraz
                        </a>
                    </div>
                </div>
            </div>

            <!-- Second row of social cards -->
            <div class="card-group mb-4">
                <!-- Email -->
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:70px;height:70px;background:var(--primary);">
                            <i class="bi bi-envelope-fill text-white" style="font-size:2rem;"></i>
                        </div>
                        <h5 class="card-title fw-bold">Email</h5>
                        <p class="card-text text-muted small">Hubungi langsung untuk keperluan profesional atau kolaborasi.</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-4">
                        <a href="mailto:m.farraz.wibawa@gmail.com" 
                           class="btn btn-sm w-100" style="background:var(--primary); color:var(--dark); font-weight:600;">
                            <i class="bi bi-envelope me-1"></i>m.farraz.wibawa@gmail.com
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
