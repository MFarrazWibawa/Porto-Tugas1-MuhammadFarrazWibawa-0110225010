<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!-- MENU: Bootstrap Navbar (12 grid) -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-main sticky-top">
    <div class="container">
        <a class="navbar-brand navbar-brand-custom" href="index.php">
            <i class="bi bi-hexagon-fill me-2" style="color:var(--primary);-webkit-text-fill-color:var(--primary);"></i>MyPortfolio
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                style="background:rgba(108,99,255,.25);border-radius:10px;padding:6px 10px;">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage==='index'?'active':'' ?>" href="index.php">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage==='about'?'active':'' ?>" href="about.php">
                        <i class="bi bi-person me-1"></i>About Me
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage==='contact'?'active':'' ?>" href="contact.php">
                        <i class="bi bi-envelope me-1"></i>Contact Me
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= in_array($currentPage,['level','studies'])?'active':'' ?>"
                       href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-mortarboard me-1"></i>My Studies
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li><a class="dropdown-item" href="level.php"><i class="bi bi-layers me-2" style="color:var(--accent);"></i>Level</a></li>
                        <li><a class="dropdown-item" href="studies.php"><i class="bi bi-journal-bookmark me-2" style="color:var(--accent);"></i>Studies</a></li>
                    </ul>
                </li>

                <?php if (isset($_SESSION['user_id'])): ?>
                <li class="nav-item dropdown ms-1">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['username']) ?>&background=6c63ff&color=fff&size=32&bold=true&rounded=true"
                             style="width:30px;height:30px;border-radius:50%;border:2px solid rgba(108,99,255,.5);" alt="">
                        <span style="font-weight:600;"><?= htmlspecialchars($_SESSION['username']) ?></span>
                        <span class="badge rounded-pill" style="background:rgba(108,99,255,.35);font-size:.7rem;"><?= htmlspecialchars($_SESSION['role']) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                        <li><h6 class="dropdown-header" style="color:var(--text-muted);">Akun Saya</h6></li>
                        <li><hr class="dropdown-divider" style="border-color:rgba(255,255,255,.1);"></li>
                        <li>
                            <a class="dropdown-item" href="logout.php" style="color:#ff6b9d;">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item ms-2">
                    <a href="login.php"
                       class="btn btn-sm px-4 py-2 <?= $currentPage==='login'?'active':'' ?>"
                       style="background:linear-gradient(135deg,var(--primary),#7c73ff);color:#fff;border:none;border-radius:50px;font-weight:600;box-shadow:0 4px 15px rgba(108,99,255,.4);">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
