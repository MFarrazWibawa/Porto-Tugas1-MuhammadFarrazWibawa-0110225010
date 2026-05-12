<?php
$pageTitle = "About Me";
require_once 'config.php';
?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="container mt-4">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <div class="col-md-9">
            <div class="d-flex align-items-center mb-4 pb-2" style="border-bottom: 2px solid var(--border);">
                <i class="bi bi-person-fill me-2" style="color: var(--primary); font-size: 1.5rem;"></i>
                <h2 class="mb-0" style="color: var(--dark); font-family: 'Playfair Display', serif;">Tentang Saya</h2>
            </div>

            <!-- Bootstrap Accordion -->
            <div class="accordion" id="aboutAccordion">

                <!-- Hobby -->
                <div class="accordion-item border-0 mb-2 shadow-sm rounded overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-semibold" type="button" 
                                data-bs-toggle="collapse" data-bs-target="#collapseHobby"
                                style="background-color: var(--dark); color: var(--primary);">
                            <i class="bi bi-controller me-2"></i>Hobi & Minat
                        </button>
                    </h2>
                    <div id="collapseHobby" class="accordion-collapse collapse show" data-bs-parent="#aboutAccordion">
                        <div class="accordion-body bg-white">
                            <div class="row g-3">
                                <?php
                                $hobbies = [
                                    ['bi-code-slash', 'Coding', 'Membangun proyek open source dan eksplorasi teknologi baru'],
                                    ['bi-controller', 'Gaming', 'Strategy games dan RPG untuk refreshing pikiran'],
                                    ['bi-bicycle', 'Bersepeda', 'Olahraga pagi untuk menjaga kebugaran tubuh dan mental'],
                                    ['bi-music-note-beamed', 'Musik', 'Mendengarkan jazz, lo-fi'],
                                ];
                                foreach ($hobbies as $h): ?>
                                <div class="col-md-4 col-6">
                                    <div class="d-flex align-items-start gap-3 p-3 rounded" 
                                         style="background: var(--light-bg); border-left: 3px solid var(--primary);">
                                        <i class="bi <?= $h[0] ?> fs-4" style="color: var(--primary);"></i>
                                        <div>
                                            <h6 class="mb-1"><?= $h[1] ?></h6>
                                            <small class="text-muted"><?= $h[2] ?></small>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Favorite Menu (Food) -->
                <div class="accordion-item border-0 mb-2 shadow-sm rounded overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" 
                                data-bs-toggle="collapse" data-bs-target="#collapseFood"
                                style="background-color: var(--dark); color: var(--primary);">
                            <i class="bi bi-cup-hot-fill me-2"></i>Menu Favorit
                        </button>
                    </h2>
                    <div id="collapseFood" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                        <div class="accordion-body bg-white">
                            <div class="row g-3">
                                <?php
                                $foods = [
                                    ['🍜', 'Mie Ayam', 'Jakarta Style', 'Favorit sejak kecil, topping bakso double!'],
                                    ['🍛', 'Nasi Padang', 'Minangkabau', 'Rendang dan gulai kambing juaranya'],
                                    ['☕', 'Kopi Susu', 'Indonesian', 'Kopi lokal dengan susu condensed manis'],
                                    ['🥗', 'Gado-gado', 'Betawi', 'Sayur segar dengan bumbu kacang spesial'],
                                    ['🍦', 'Es Krim', 'Dessert', 'Matcha dan salted caramel forever!'],
                                ];
                                foreach ($foods as $f): ?>
                                <div class="col-md-4 col-6">
                                    <div class="card border-0 text-center p-3" style="background: var(--light-bg);">
                                        <div class="display-6 mb-2"><?= $f[0] ?></div>
                                        <h6 class="mb-0 fw-bold"><?= $f[1] ?></h6>
                                        <small class="badge mb-1" style="background-color: rgba(200,169,110,0.2); color: var(--primary);"><?= $f[2] ?></small>
                                        <small class="text-muted"><?= $f[3] ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Organisasi -->
                <div class="accordion-item border-0 mb-2 shadow-sm rounded overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" 
                                data-bs-toggle="collapse" data-bs-target="#collapseOrg"
                                style="background-color: var(--dark); color: var(--primary);">
                            <i class="bi bi-people-fill me-2"></i>Pengalaman Organisasi
                        </button>
                    </h2>
                    <div id="collapseOrg" class="accordion-collapse collapse" data-bs-parent="#aboutAccordion">
                        <div class="accordion-body bg-white">
                            <div class="timeline">
                                <?php
                                $orgs = [
                                   
                                ];
                                foreach ($orgs as $i => $org): ?>
                                <div class="d-flex gap-3 mb-3 p-3 rounded" style="background: var(--light-bg); border-left: 4px solid <?= $org[4] ?>;">
                                    <div class="text-center" style="min-width: 90px;">
                                        <small class="fw-bold d-block" style="color: <?= $org[4] ?>; font-size: 0.75rem;"><?= $org[0] ?></small>
                                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mt-1"
                                             style="width:36px;height:36px;background:<?= $org[4] ?>;">
                                            <i class="bi bi-building text-white" style="font-size:0.9rem;"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?= $org[1] ?></h6>
                                        <span class="badge mb-1" style="background-color: <?= $org[4] ?>; color: <?= $org[4] === 'var(--primary)' ? 'var(--dark)' : 'white' ?>;"><?= $org[2] ?></span>
                                        <p class="text-muted small mb-0"><?= $org[3] ?></p>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- end accordion -->
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
