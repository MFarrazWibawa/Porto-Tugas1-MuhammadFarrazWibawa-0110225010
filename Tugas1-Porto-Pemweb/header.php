<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>My Personal Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/flatly/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:       #6c63ff;
            --primary-light: #ebe9ff;
            --secondary:     #f72585;
            --accent:        #4cc9f0;
            --dark:          #1e1b4b;
            --dark-soft:     #2d2a5e;
            --light-bg:      #f6f7fb;
            --card-bg:       #ffffff;
            --text-muted:    #8b8fa8;
            --border:        #e8eaf0;
            --success:       #06d6a0;
            --radius-sm:     10px;
            --radius-md:     16px;
            --radius-lg:     24px;
            --shadow-sm:     0 2px 12px rgba(108,99,255,.08);
            --shadow-md:     0 8px 30px rgba(108,99,255,.13);
            --shadow-lg:     0 16px 48px rgba(108,99,255,.18);
        }
        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--light-bg); color: #2d2a5e; }
        h1,h2,h3,h4,h5,h6 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 3px; }

        /* CAROUSEL */
        .carousel-item { height: 420px; }
        .carousel-item img { object-fit: cover; height: 100%; width: 100%; filter: brightness(0.55); }
        .carousel-item::after { content:''; position:absolute; inset:0; background:linear-gradient(to top, rgba(30,27,75,.75) 0%, transparent 65%); }
        .carousel-caption { z-index:2; bottom:70px; }
        .carousel-caption h2 { font-size:2.8rem; font-weight:800; text-shadow:0 2px 20px rgba(0,0,0,.4); letter-spacing:-0.5px; }
        .carousel-caption p { font-size:1.05rem; opacity:.9; }
        .btn-hero { background:var(--primary); color:#fff; border:none; border-radius:50px; padding:10px 28px; font-weight:600; font-size:.95rem; box-shadow:0 4px 20px rgba(108,99,255,.5); transition:transform .2s, box-shadow .2s; display:inline-block; text-decoration:none; }
        .btn-hero:hover { transform:translateY(-2px); box-shadow:0 8px 28px rgba(108,99,255,.6); color:#fff; }

        /* NAVBAR */
        .navbar-main { background:rgba(30,27,75,.97) !important; backdrop-filter:blur(12px); padding:12px 0; }
        .navbar-main .nav-link { color:rgba(255,255,255,.8) !important; font-weight:500; font-size:.9rem; padding:8px 14px !important; border-radius:var(--radius-sm); transition:all .18s; }
        .navbar-main .nav-link:hover, .navbar-main .nav-link.active { color:#fff !important; background:rgba(108,99,255,.3); }
        .navbar-brand-custom { font-weight:800; font-size:1.3rem; background:linear-gradient(135deg,#fff,#c4bdff); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }

        /* CARDS */
        .card { border-radius:var(--radius-md) !important; border:1px solid var(--border) !important; box-shadow:var(--shadow-sm); transition:box-shadow .25s, transform .25s; }
        .card:hover { box-shadow:var(--shadow-md); }

        /* FORM */
        .form-control, .form-select { border-radius:var(--radius-sm) !important; border:1.5px solid var(--border) !important; font-size:.9rem; transition:border-color .2s, box-shadow .2s; }
        .form-control:focus, .form-select:focus { border-color:var(--primary) !important; box-shadow:0 0 0 3px rgba(108,99,255,.12) !important; }
        .input-group-text { border-radius:var(--radius-sm) 0 0 var(--radius-sm) !important; border:1.5px solid var(--border) !important; }

        /* BUTTONS */
        .btn { border-radius:50px !important; font-weight:600; letter-spacing:.2px; transition:all .2s; }
        .btn:hover { transform:translateY(-1px); }
        .btn-main { background:linear-gradient(135deg,var(--primary),#7c73ff); color:#fff; border:none; box-shadow:0 4px 15px rgba(108,99,255,.35); }
        .btn-main:hover { box-shadow:0 6px 20px rgba(108,99,255,.5); color:#fff; }

        /* TABLE */
        .table thead th { background:var(--light-bg); font-size:.78rem; text-transform:uppercase; letter-spacing:.6px; color:var(--text-muted); font-weight:600; border-bottom:2px solid var(--border); }
        .table-hover tbody tr:hover { background:var(--primary-light); }

        /* PROGRESS */
        .progress { border-radius:50px; background:var(--border); }
        .progress-bar { border-radius:50px; }

        /* SIDEBAR LIST */
        .list-group-item { border-radius:0 !important; border-left:none !important; border-right:none !important; font-size:.9rem; transition:all .18s; }
        .list-group-item.active { background:linear-gradient(135deg,var(--primary),#7c73ff) !important; border-color:transparent !important; color:#fff !important; }
        .list-group-item:hover:not(.active) { background:var(--primary-light) !important; color:var(--primary) !important; padding-left:1.5rem !important; }

        /* ACCORDION */
        .accordion-button { background:linear-gradient(135deg,var(--dark),var(--dark-soft)) !important; color:#fff !important; font-weight:600; }
        .accordion-button:not(.collapsed) { background:linear-gradient(135deg,var(--primary),#7c73ff) !important; color:#fff !important; box-shadow:0 4px 15px rgba(108,99,255,.3) !important; }
        .accordion-button::after { filter:brightness(10); }
        .accordion-item { border-radius:var(--radius-md) !important; overflow:hidden; border:1px solid var(--border) !important; }

        /* ALERTS */
        .alert { border-radius:var(--radius-md) !important; border:none !important; font-size:.9rem; }
        .alert-success { background:rgba(6,214,160,.12); color:#059669; }
        .alert-danger  { background:rgba(247,37,133,.1);  color:#c0195f; }
        .alert-warning { background:rgba(255,209,102,.18); color:#b07800; }

        /* SECTION TITLE */
        .section-title { position:relative; padding-left:16px; color:var(--dark); }
        .section-title::before { content:''; position:absolute; left:0; top:0; bottom:0; width:4px; background:linear-gradient(to bottom,var(--primary),var(--secondary)); border-radius:4px; }

        /* PAGE HEADER */
        .page-header { display:flex; align-items:center; gap:12px; margin-bottom:1.5rem; padding-bottom:1rem; border-bottom:2px solid var(--border); }
        .page-header .icon-wrap { width:44px; height:44px; border-radius:12px; background:var(--primary-light); display:flex; align-items:center; justify-content:center; }
        .page-header .icon-wrap i { color:var(--primary); font-size:1.3rem; }

        /* CARD HEADERS */
        .card-header-dark { background:linear-gradient(135deg,var(--dark),var(--dark-soft)); border-radius:var(--radius-md) var(--radius-md) 0 0 !important; padding:14px 20px; }
        .card-header-dark h6 { color:#fff; margin:0; font-weight:700; }
        .card-header-primary { background:linear-gradient(135deg,var(--primary),#7c73ff); border-radius:var(--radius-md) var(--radius-md) 0 0 !important; padding:14px 20px; }
        .card-header-primary h6 { color:#fff; margin:0; font-weight:700; }

        /* SOCIAL CARDS */
        .social-card { border-radius:var(--radius-lg) !important; border:none !important; overflow:hidden; transition:transform .25s, box-shadow .25s; }
        .social-card:hover { transform:translateY(-6px); box-shadow:var(--shadow-lg) !important; }

        /* DROPDOWN */
        .dropdown-menu { border-radius:var(--radius-md) !important; border:1px solid var(--border) !important; box-shadow:var(--shadow-md) !important; padding:8px; }
        .dropdown-item { border-radius:var(--radius-sm) !important; font-size:.9rem; padding:8px 14px; transition:background .15s; }
        .dropdown-item:hover { background:var(--primary-light); color:var(--primary); }
        .dropdown-menu-dark .dropdown-item:hover { background:rgba(108,99,255,.25); color:#c4bdff; }

        /* ANIMATIONS */
        @keyframes fadeInUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
        .fade-in-up { animation:fadeInUp .45s ease both; }
        .delay-1 { animation-delay:.1s; } .delay-2 { animation-delay:.2s; } .delay-3 { animation-delay:.3s; }
    </style>
</head>
<body>

<!-- HEADER: Bootstrap Carousel (12 grid) -->
<div class="container-fluid px-0">
    <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active" style="width:28px;height:4px;border-radius:2px;opacity:1;"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1" style="width:28px;height:4px;border-radius:2px;"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="2" style="width:28px;height:4px;border-radius:2px;"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?w=1400&q=80" alt="Slide 1">
                <div class="carousel-caption d-none d-md-block text-start" style="left:8%;right:auto;bottom:90px;">
                    <span class="badge rounded-pill mb-3 px-3 py-2" style="background:rgba(108,99,255,.85);font-size:.82rem;letter-spacing:.3px;">👋 Selamat Datang</span>
                    <h2 class="mb-2">Kreasi, Inspirasi<br>& Inovasi</h2>
                    <p class="mb-4">Personal Page yang mencerminkan perjalanan saya</p>
                    <a href="about.php" class="btn-hero">Kenali Saya &rarr;</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=1400&q=80" alt="Slide 2">
                <div class="carousel-caption d-none d-md-block text-start" style="left:8%;right:auto;bottom:90px;">
                    <span class="badge rounded-pill mb-3 px-3 py-2" style="background:rgba(247,37,133,.85);font-size:.82rem;">💻 Passionate Coder</span>
                    <h2 class="mb-2">Membangun Solusi<br>Digital Terbaik</h2>
                    <p class="mb-4">Elegan, fungsional, dan berdampak nyata</p>
                    <a href="index.php" class="btn-hero">Lihat Karya &rarr;</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=1400&q=80" alt="Slide 3">
                <div class="carousel-caption d-none d-md-block text-start" style="left:8%;right:auto;bottom:90px;">
                    <span class="badge rounded-pill mb-3 px-3 py-2" style="background:rgba(76,201,240,.85);font-size:.82rem;">🤝 Let's Connect</span>
                    <h2 class="mb-2">Terbuka untuk<br>Kolaborasi Baru</h2>
                    <p class="mb-4">Mari wujudkan ide-ide besar bersama!</p>
                    <a href="contact.php" class="btn-hero">Hubungi Saya &rarr;</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev border-0 bg-transparent" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
            <div style="width:44px;height:44px;background:rgba(255,255,255,.15);border-radius:50%;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(6px);border:1px solid rgba(255,255,255,.25);">
                <span class="carousel-control-prev-icon" style="width:16px;height:16px;"></span>
            </div>
        </button>
        <button class="carousel-control-next border-0 bg-transparent" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
            <div style="width:44px;height:44px;background:rgba(255,255,255,.15);border-radius:50%;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(6px);border:1px solid rgba(255,255,255,.25);">
                <span class="carousel-control-next-icon" style="width:16px;height:16px;"></span>
            </div>
        </button>
    </div>
</div>
