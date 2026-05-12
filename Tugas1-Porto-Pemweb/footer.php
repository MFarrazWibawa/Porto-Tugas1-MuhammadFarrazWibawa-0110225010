<!-- FOOTER: Bootstrap Alerts (12 grid) -->
<footer class="mt-5" style="background:linear-gradient(135deg,var(--dark),var(--dark-soft));">
    <div class="container py-5">
        <div class="row g-4 align-items-start">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-hexagon-fill" style="color:var(--primary);font-size:1.4rem;"></i>
                    <span style="font-weight:800;font-size:1.2rem;background:linear-gradient(135deg,#fff,#c4bdff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">MyPortfolio</span>
                </div>
                <p class="text-white-50 small mb-3">Personal homepage yang mencerminkan perjalanan, passion, dan koneksi profesional saya.</p>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-sm" style="background:rgba(108,99,255,.2);color:#c4bdff;border:1px solid rgba(108,99,255,.3);border-radius:10px;width:36px;height:36px;padding:0;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-github"></i>
                    </a>
                    <a href="#" class="btn btn-sm" style="background:rgba(108,99,255,.2);color:#c4bdff;border:1px solid rgba(108,99,255,.3);border-radius:10px;width:36px;height:36px;padding:0;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="#" class="btn btn-sm" style="background:rgba(108,99,255,.2);color:#c4bdff;border:1px solid rgba(108,99,255,.3);border-radius:10px;width:36px;height:36px;padding:0;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" class="btn btn-sm" style="background:rgba(108,99,255,.2);color:#c4bdff;border:1px solid rgba(108,99,255,.3);border-radius:10px;width:36px;height:36px;padding:0;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <!-- Bootstrap Alert in Footer -->
                <div class="alert alert-dismissible fade show mb-0 py-3 px-4" role="alert"
                     style="background:rgba(108,99,255,.15);border:1px solid rgba(108,99,255,.3) !important;border-radius:var(--radius-md) !important;color:#c4bdff;">
                    <div class="d-flex align-items-center gap-2 justify-content-center">
                        <span style="font-size:1.4rem;">🚀</span>
                        <div class="text-start">
                            <strong class="d-block" style="color:#fff;font-size:.9rem;">Open to Work!</strong>
                            <small>Hubungi saya untuk kolaborasi menarik</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter:invert(.7);"></button>
                </div>
            </div>
            <div class="col-md-4">
                <h6 class="text-white fw-bold mb-3">Quick Links</h6>
                <div class="d-flex flex-column gap-2">
                    <a href="index.php" class="text-white-50 text-decoration-none small d-flex align-items-center gap-2" style="transition:color .15s;">
                        <i class="bi bi-chevron-right" style="color:var(--primary);font-size:.75rem;"></i>Home
                    </a>
                    <a href="about.php" class="text-white-50 text-decoration-none small d-flex align-items-center gap-2">
                        <i class="bi bi-chevron-right" style="color:var(--primary);font-size:.75rem;"></i>About Me
                    </a>
                    <a href="contact.php" class="text-white-50 text-decoration-none small d-flex align-items-center gap-2">
                        <i class="bi bi-chevron-right" style="color:var(--primary);font-size:.75rem;"></i>Contact Me
                    </a>
                    <a href="studies.php" class="text-white-50 text-decoration-none small d-flex align-items-center gap-2">
                        <i class="bi bi-chevron-right" style="color:var(--primary);font-size:.75rem;"></i>My Studies
                    </a>
                </div>
            </div>
        </div>
        <hr style="border-color:rgba(108,99,255,.2);margin-top:2rem;">
        <p class="text-center text-white-50 mb-0 small">
            &copy; <?= date('Y') ?> Muhammad Farraz Wibawa &bull; Dibuat dengan <i class="bi bi-heart-fill" style="color:var(--secondary);"></i> menggunakan Bootstrap &amp; Bootswatch
        </p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
