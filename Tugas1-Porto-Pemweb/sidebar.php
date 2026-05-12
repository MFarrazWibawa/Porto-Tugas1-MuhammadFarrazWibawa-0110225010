<?php $currentPage = basename($_SERVER['PHP_SELF'], '.php'); ?>
<!-- SIDEBAR: Bootstrap List Group (3 grid) -->
<div class="col-md-3 mb-4">
    <div class="card border-0 sidebar-sticky" style="border-radius:var(--radius-lg) !important;">
        <!-- Profile Header -->
        <div class="text-center py-4 px-3" style="background:linear-gradient(135deg,var(--dark),var(--dark-soft));border-radius:var(--radius-lg) var(--radius-lg) 0 0;">
            <div class="position-relative d-inline-block mb-3">
                <img src="https://ui-avatars.com/api/?name=Muhammad+Farraz+Wibawa&background=6c63ff&color=fff&size=90&bold=true&rounded=true"
                     style="width:76px;height:76px;border-radius:50%;border:3px solid rgba(108,99,255,.6);box-shadow:0 4px 20px rgba(108,99,255,.4);" alt="Profile">
                <span class="position-absolute bottom-0 end-0 badge rounded-circle p-1"
                      style="background:var(--success);width:18px;height:18px;border:2px solid var(--dark);"></span>
            </div>
            <h6 class="mb-0 fw-bold text-white">Muhammad Farraz Wibawa</h6>
            <small style="color:rgba(196,189,255,.8);font-size:.8rem;">Full Stack Developer</small>
            <div class="d-flex justify-content-center gap-2 mt-3">
                <a href="#" class="btn btn-sm" style="background:rgba(108,99,255,.3);color:#c4bdff;border-radius:8px;padding:4px 10px;font-size:.75rem;border:1px solid rgba(108,99,255,.3);">
                    <i class="bi bi-github"></i>
                </a>
                <a href="#" class="btn btn-sm" style="background:rgba(108,99,255,.3);color:#c4bdff;border-radius:8px;padding:4px 10px;font-size:.75rem;border:1px solid rgba(108,99,255,.3);">
                    <i class="bi bi-linkedin"></i>
                </a>
                <a href="#" class="btn btn-sm" style="background:rgba(108,99,255,.3);color:#c4bdff;border-radius:8px;padding:4px 10px;font-size:.75rem;border:1px solid rgba(108,99,255,.3);">
                    <i class="bi bi-instagram"></i>
                </a>
            </div>
        </div>

        <!-- Navigation -->
        <div class="card-body p-0">
            <div class="list-group list-group-flush" style="border-radius:0 !important;">
                <a href="index.php" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 px-4 <?= $currentPage==='index'?'active':'' ?>">
                    <i class="bi bi-house-fill" style="font-size:1rem;<?= $currentPage==='index'?'':'color:var(--primary);' ?>"></i>
                    <span>Home</span>
                    <?php if($currentPage==='index'): ?>
                    <i class="bi bi-chevron-right ms-auto" style="font-size:.75rem;opacity:.6;"></i>
                    <?php endif; ?>
                </a>
                <a href="about.php" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 px-4 <?= $currentPage==='about'?'active':'' ?>">
                    <i class="bi bi-person-fill" style="font-size:1rem;<?= $currentPage==='about'?'':'color:var(--secondary);' ?>"></i>
                    <span>About Me</span>
                    <?php if($currentPage==='about'): ?>
                    <i class="bi bi-chevron-right ms-auto" style="font-size:.75rem;opacity:.6;"></i>
                    <?php endif; ?>
                </a>
                <a href="contact.php" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 px-4 <?= $currentPage==='contact'?'active':'' ?>">
                    <i class="bi bi-envelope-fill" style="font-size:1rem;<?= $currentPage==='contact'?'':'color:var(--accent);' ?>"></i>
                    <span>Contact Me</span>
                    <?php if($currentPage==='contact'): ?>
                    <i class="bi bi-chevron-right ms-auto" style="font-size:.75rem;opacity:.6;"></i>
                    <?php endif; ?>
                </a>

                <!-- My Studies divider -->
                <div class="px-4 py-2" style="background:var(--light-bg);">
                    <small style="color:var(--text-muted);font-size:.7rem;text-transform:uppercase;letter-spacing:1.2px;font-weight:700;">
                        <i class="bi bi-mortarboard-fill me-1" style="color:var(--primary);"></i>My Studies
                    </small>
                </div>
                <a href="level.php" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 px-4 ps-5 <?= $currentPage==='level'?'active':'' ?>">
                    <i class="bi bi-layers-fill" style="font-size:.95rem;<?= $currentPage==='level'?'':'color:var(--primary);' ?>"></i>
                    <span>Level</span>
                </a>
                <a href="studies.php" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 px-4 ps-5 <?= $currentPage==='studies'?'active':'' ?>" style="border-radius:0 0 0 0 !important;">
                    <i class="bi bi-journal-bookmark-fill" style="font-size:.95rem;<?= $currentPage==='studies'?'':'color:var(--primary);' ?>"></i>
                    <span>Studies</span>
                </a>
            </div>
        </div>

        <!-- Quick Info -->
        <div class="card-footer py-3 px-4" style="background:var(--light-bg);border-radius:0 0 var(--radius-lg) var(--radius-lg) !important;">
            <div class="d-flex flex-column gap-2">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:8px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-geo-alt-fill" style="color:var(--primary);font-size:.8rem;"></i>
                    </div>
                    <small class="text-muted">Depok, Jawa Barat</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:8px;background:#ffe9f0;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-envelope-fill" style="color:var(--secondary);font-size:.8rem;"></i>
                    </div>
                    <small class="text-muted">m.farraz.wibawa@gmail.com</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:8px;background:#e6faff;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-briefcase-fill" style="color:var(--accent);font-size:.8rem;"></i>
                    </div>
                    <small class="text-success fw-semibold">Open to Work</small>
                </div>
            </div>
        </div>
    </div>
</div>
