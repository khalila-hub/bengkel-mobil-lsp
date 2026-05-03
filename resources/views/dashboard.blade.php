<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuxDrive Auto Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --navy: #0f172a;
            --navy2: #1e293b;
            --gold: #f59e0b;
            --gold-dark: #d97706;
            --blue: #2563eb;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fff;
            color: #0f172a;
            overflow-x: hidden;
        }

        /* ── NAVBAR ── */
        .navbar-custom {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 999;
            padding: 16px 0;
            transition: all 0.4s ease;
        }
        .navbar-custom.scrolled {
            background: rgba(15, 23, 42, 0.97);
            backdrop-filter: blur(12px);
            padding: 10px 0;
            box-shadow: 0 4px 30px rgba(0,0,0,0.4);
        }
        .navbar-custom .brand {
            font-size: 20px;
            font-weight: 800;
            color: #fff;
            letter-spacing: 0.5px;
        }
        .navbar-custom .brand span { color: var(--gold); }
        .nav-links a {
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-left: 28px;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: #fff; }
        .btn-nav-login {
            background: transparent;
            border: 1.5px solid rgba(255,255,255,0.35);
            color: #fff;
            border-radius: 8px;
            padding: 7px 20px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-nav-login:hover { border-color: #fff; color: #fff; background: rgba(255,255,255,0.08); }
        .btn-nav-register {
            background: var(--gold);
            color: #0f172a;
            border-radius: 8px;
            padding: 7px 20px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-nav-register:hover { background: var(--gold-dark); color: #0f172a; }

        /* ── HERO ── */
        .hero {
            height: 100vh;
            position: relative;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 60%, #0f172a 100%);
            display: flex;
            align-items: center;
            overflow: hidden;
        }
        .hero-bg {
            position: absolute;
            inset: 0;
            background-image: url("{{ asset('images/bengkel.jpg') }}");
            background-size: cover;
            background-position: center;
            opacity: 0.18;
        }
        .hero-badge {
            display: inline-block;
            background: rgba(245,158,11,0.15);
            border: 1px solid rgba(245,158,11,0.4);
            color: var(--gold);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 50px;
            margin-bottom: 24px;
        }
        .hero h1 {
            font-size: clamp(36px, 5vw, 62px);
            font-weight: 900;
            color: #fff;
            line-height: 1.1;
            margin-bottom: 20px;
        }
        .hero h1 span { color: var(--gold); }
        .hero p {
            font-size: 17px;
            color: #94a3b8;
            max-width: 520px;
            line-height: 1.7;
            margin-bottom: 36px;
        }
        .btn-hero-primary {
            background: var(--gold);
            color: #0f172a;
            border: none;
            border-radius: 10px;
            padding: 14px 30px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-block;
        }
        .btn-hero-primary:hover { background: var(--gold-dark); color: #0f172a; transform: translateY(-2px); }
        .btn-hero-secondary {
            background: transparent;
            color: #fff;
            border: 1.5px solid rgba(255,255,255,0.3);
            border-radius: 10px;
            padding: 14px 30px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-block;
            margin-left: 12px;
        }
        .btn-hero-secondary:hover { border-color: #fff; color: #fff; }
        .hero-stats {
            display: flex;
            gap: 40px;
            margin-top: 56px;
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .hero-stat-num { font-size: 28px; font-weight: 800; color: #fff; }
        .hero-stat-label { font-size: 12px; color: #64748b; margin-top: 2px; }
        .hero-right {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 48%;
            height: 100%;
            overflow: hidden;
        }
        .hero-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.35;
            filter: grayscale(30%);
        }
        .hero-right::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, #0f172a 0%, transparent 60%);
            z-index: 1;
        }

        /* ── MARQUEE ── */
        .marquee-bar {
            background: var(--gold);
            padding: 14px 0;
            overflow: hidden;
            white-space: nowrap;
        }
        .marquee-track {
            display: inline-flex;
            animation: marquee 20s linear infinite;
            gap: 60px;
        }
        .marquee-item {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* ── SECTIONS ── */
        section { padding: 90px 0; }

        .section-tag {
            display: inline-block;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 12px;
        }
        .section-title {
            font-size: clamp(26px, 3.5vw, 38px);
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }
        .section-title.light { color: #fff; }
        .section-sub {
            font-size: 16px;
            color: #64748b;
            margin-top: 12px;
            max-width: 520px;
        }
        .section-sub.light { color: #94a3b8; }

        /* ── ABOUT ── */
        .about-section { background: #f8faff; }
        .about-img-wrap {
            position: relative;
        }
        .about-img-wrap img {
            width: 100%;
            height: 460px;
            object-fit: cover;
            border-radius: 20px;
        }
        .about-badge {
            position: absolute;
            bottom: 30px;
            right: -20px;
            background: var(--gold);
            border-radius: 16px;
            padding: 20px 24px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .about-badge .num { font-size: 36px; font-weight: 900; color: #0f172a; }
        .about-badge .lbl { font-size: 12px; font-weight: 700; color: #0f172a; }
        .about-feature {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 24px;
        }
        .about-feature-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue);
            font-size: 20px;
            flex-shrink: 0;
        }
        .about-feature-title { font-weight: 700; font-size: 15px; margin-bottom: 4px; }
        .about-feature-desc { font-size: 13px; color: #64748b; line-height: 1.5; }

        /* ── SERVICES ── */
        .services-section { background: #0f172a; }
        .service-card-new {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 32px 28px;
            transition: all 0.3s;
            height: 100%;
        }
        .service-card-new:hover {
            background: rgba(255,255,255,0.08);
            border-color: rgba(245,158,11,0.4);
            transform: translateY(-6px);
        }
        .service-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(245,158,11,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--gold);
            margin-bottom: 20px;
        }
        .service-card-new h5 { font-size: 17px; font-weight: 700; color: #fff; margin-bottom: 10px; }
        .service-card-new p { font-size: 14px; color: #94a3b8; line-height: 1.6; margin: 0; }
        .service-price {
            display: inline-block;
            margin-top: 16px;
            font-size: 13px;
            font-weight: 700;
            color: var(--gold);
        }

        /* ── TEAM ── */
        .team-section { background: #f8faff; }
        .team-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            transition: all 0.3s;
        }
        .team-card:hover { transform: translateY(-8px); box-shadow: 0 12px 40px rgba(0,0,0,0.12); }
        .team-card-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            object-position: top;
        }
        .team-card-body { padding: 22px; }
        .team-card-name { font-size: 17px; font-weight: 800; color: #0f172a; }
        .team-card-role {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            background: #eff6ff;
            color: var(--blue);
            border-radius: 6px;
            padding: 3px 10px;
            margin: 6px 0 10px;
        }
        .team-card-desc { font-size: 13px; color: #64748b; line-height: 1.6; }

        /* ── STATS ── */
        .stats-section {
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            padding: 70px 0;
        }
        .stat-item { text-align: center; }
        .stat-item .num { font-size: 48px; font-weight: 900; color: #fff; line-height: 1; }
        .stat-item .plus { color: var(--gold); }
        .stat-item .lbl { font-size: 14px; color: rgba(255,255,255,0.7); margin-top: 8px; }

        /* ── GALLERY ── */
        .gallery-section { background: #fff; }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }
        .gallery-item {
            border-radius: 14px;
            overflow: hidden;
            position: relative;
        }
        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.4s;
        }
        .gallery-item:hover img { transform: scale(1.05); }
        .gallery-item.tall img { height: 416px; }

        /* ── TESTIMONIAL ── */
        .testi-section { background: #0f172a; }
        .testi-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 30px;
            height: 100%;
        }
        .testi-stars { color: var(--gold); font-size: 14px; margin-bottom: 14px; }
        .testi-text { font-size: 15px; color: #cbd5e1; line-height: 1.7; font-style: italic; }
        .testi-author { display: flex; align-items: center; gap: 12px; margin-top: 20px; }
        .testi-avatar {
            width: 44px; height: 44px; border-radius: 50%;
            background: var(--blue);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 16px;
        }
        .testi-name { font-weight: 700; color: #fff; font-size: 14px; }
        .testi-sub { font-size: 12px; color: #64748b; }

        /* ── CTA ── */
        .cta-section {
            background: linear-gradient(135deg, #0f172a, #1e3a5f);
            text-align: center;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(245,158,11,0.08) 0%, transparent 70%);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
        }
        .cta-section h2 { font-size: 42px; font-weight: 900; color: #fff; margin-bottom: 16px; }
        .cta-section p { font-size: 17px; color: #94a3b8; margin-bottom: 36px; }
        .cta-info { display: flex; justify-content: center; gap: 48px; margin-top: 56px; padding-top: 40px; border-top: 1px solid rgba(255,255,255,0.1); }
        .cta-info-item { text-align: center; }
        .cta-info-icon { font-size: 22px; color: var(--gold); margin-bottom: 8px; }
        .cta-info-label { font-size: 13px; color: #94a3b8; }
        .cta-info-val { font-size: 15px; font-weight: 700; color: #fff; margin-top: 2px; }

        /* ── FOOTER ── */
        footer {
            background: #020617;
            color: #475569;
            padding: 30px 0;
            text-align: center;
            font-size: 13px;
        }
        footer span { color: var(--gold); }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar-custom" id="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="brand">LuxDrive <span>Auto Care</span></div>
        <div class="nav-links d-none d-md-flex align-items-center">
            <a href="#about">Tentang</a>
            <a href="#services">Layanan</a>
            <a href="#team">Tim</a>
            <a href="#gallery">Gallery</a>
        </div>
        <div class="d-flex gap-2">
            <a href="/login" class="btn-nav-login">Login</a>
            <a href="/register" class="btn-nav-register">Daftar</a>
        </div>
    </div>
</nav>

{{-- HERO --}}
<div class="hero">
    <div class="hero-bg"></div>
    <!-- <div class="hero-right">
        <img src="{{ asset('images/bengkel1.jpg') }}" alt="">
    </div> -->
    <div class="container position-relative" style="z-index:2;">
        <div style="max-width:580px;">
            <div class="hero-badge" data-aos="fade-down">⭐ Bengkel Bintang 5 Terpercaya</div>
            <h1 data-aos="fade-right" data-aos-delay="100">
                Servis Mobil<br>
                <span>Profesional &</span><br>
                Terpercaya
            </h1>
            <p data-aos="fade-right" data-aos-delay="200">
                Kami hadir untuk memastikan kendaraan Anda selalu dalam kondisi prima dengan layanan bengkel modern, transparan, dan bergaransi.
            </p>
            <div data-aos="fade-up" data-aos-delay="300">
                <a href="/register" class="btn-hero-primary">Booking Sekarang</a>
                <a href="#about" class="btn-hero-secondary">Pelajari Lebih →</a>
            </div>
            <div class="hero-stats" data-aos="fade-up" data-aos-delay="400">
                <div>
                    <div class="hero-stat-num">500+</div>
                    <div class="hero-stat-label">Pelanggan Puas</div>
                </div>
                <div>
                    <div class="hero-stat-num">8+</div>
                    <div class="hero-stat-label">Tahun Pengalaman</div>
                </div>
                <div>
                    <div class="hero-stat-num">3</div>
                    <div class="hero-stat-label">Mekanik Expert</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MARQUEE --}}
<div class="marquee-bar">
    <div class="marquee-track">
        <span class="marquee-item"><i class="bi bi-tools me-2"></i>Service Mesin</span>
        <span class="marquee-item"><i class="bi bi-droplet-fill me-2"></i>Ganti Oli</span>
        <span class="marquee-item"><i class="bi bi-car-front-fill me-2"></i>Body Repair</span>
        <span class="marquee-item"><i class="bi bi-snow2 me-2"></i>Servis AC</span>
        <span class="marquee-item"><i class="bi bi-gear-wide-connected me-2"></i>Sparepart Original</span>
        <span class="marquee-item"><i class="bi bi-calendar2-check me-2"></i>Booking Online</span>
        <span class="marquee-item"><i class="bi bi-lightning-charge-fill me-2"></i>Aki & Kelistrikan</span>
        <span class="marquee-item"><i class="bi bi-circle-fill me-2"></i>Ganti Ban</span>
        <span class="marquee-item"><i class="bi bi-tools me-2"></i>Service Mesin</span>
        <span class="marquee-item"><i class="bi bi-droplet-fill me-2"></i>Ganti Oli</span>
        <span class="marquee-item"><i class="bi bi-car-front-fill me-2"></i>Body Repair</span>
        <span class="marquee-item"><i class="bi bi-snow2 me-2"></i>Servis AC</span>
        <span class="marquee-item"><i class="bi bi-gear-wide-connected me-2"></i>Sparepart Original</span>
        <span class="marquee-item"><i class="bi bi-calendar2-check me-2"></i>Booking Online</span>
        <span class="marquee-item"><i class="bi bi-lightning-charge-fill me-2"></i>Aki & Kelistrikan</span>
        <span class="marquee-item"><i class="bi bi-circle-fill me-2"></i>Ganti Ban</span>
    </div>
</div>

{{-- ABOUT --}}
<section class="about-section" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="about-img-wrap">
                    <img src="{{ asset('images/bangchan.jpg') }}" alt="About">
                    <div class="about-badge">
                        <div class="num">8+</div>
                        <div class="lbl">Tahun<br>Pengalaman</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="section-tag">Tentang Kami</div>
                <h2 class="section-title">Bengkel Modern dengan<br>Standar Kualitas Tinggi</h2>
                <p class="section-sub">Kami berkomitmen memberikan layanan terbaik, cepat, dan terpercaya untuk setiap pelanggan dengan teknologi terkini.</p>
                <div style="margin-top: 36px;">
                    <div class="about-feature">
                        <div class="about-feature-icon"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <div class="about-feature-title">Bergaransi & Terpercaya</div>
                            <div class="about-feature-desc">Setiap pekerjaan kami bergaransi dan menggunakan sparepart original berkualitas tinggi.</div>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon"><i class="bi bi-clock-history"></i></div>
                        <div>
                            <div class="about-feature-title">Cepat & Tepat Waktu</div>
                            <div class="about-feature-desc">Estimasi waktu yang akurat, kendaraan selesai sesuai janji tanpa keterlambatan.</div>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature-icon"><i class="bi bi-person-check"></i></div>
                        <div>
                            <div class="about-feature-title">Mekanik Bersertifikat</div>
                            <div class="about-feature-desc">Tim mekanik profesional berpengalaman lebih dari 5 tahun di bidang otomotif.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SERVICES --}}
<section class="services-section" id="services">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-tag">Apa yang Kami Tawarkan</div>
            <h2 class="section-title light">Layanan Unggulan Kami</h2>
            <p class="section-sub light mx-auto">Dari service ringan hingga perbaikan kompleks, semua kami tangani dengan standar tertinggi.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="service-card-new">
                    <div class="service-icon"><i class="bi bi-tools"></i></div>
                    <h5>Service Mesin</h5>
                    <p>Tune-up, overhaul, dan perawatan mesin komprehensif oleh mekanik berpengalaman.</p>
                    <div class="service-price">Mulai Rp 150.000</div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card-new">
                    <div class="service-icon"><i class="bi bi-snow2"></i></div>
                    <h5>Servis AC</h5>
                    <p>Pembersihan, pengisian freon, dan perbaikan sistem pendingin kendaraan Anda.</p>
                    <div class="service-price">Mulai Rp 200.000</div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card-new">
                    <div class="service-icon"><i class="bi bi-lightning-charge"></i></div>
                    <h5>Sistem Kelistrikan</h5>
                    <p>Diagnosa dan perbaikan masalah kelistrikan dengan alat modern dan akurat.</p>
                    <div class="service-price">Mulai Rp 100.000</div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="service-card-new">
                    <div class="service-icon"><i class="bi bi-gear-wide-connected"></i></div>
                    <h5>Sparepart Original</h5>
                    <p>Penggantian sparepart dengan produk original dan berkualitas tinggi bergaransi.</p>
                    <div class="service-price">Harga Kompetitif</div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card-new">
                    <div class="service-icon"><i class="bi bi-car-front"></i></div>
                    <h5>Body Repair</h5>
                    <p>Perbaikan bodi, cat ulang, dan poles eksterior untuk tampilan kendaraan baru.</p>
                    <div class="service-price">Mulai Rp 300.000</div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card-new">
                    <div class="service-icon"><i class="bi bi-calendar2-check"></i></div>
                    <h5>Booking Online</h5>
                    <p>Jadwalkan servis kapan saja dan dari mana saja, tanpa perlu antri di bengkel.</p>
                    <div class="service-price">Gratis & Mudah</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<div class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3" data-aos="zoom-in">
                <div class="stat-item">
                    <div class="num">500<span class="plus">+</span></div>
                    <div class="lbl">Pelanggan Puas</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="100">
                <div class="stat-item">
                    <div class="num">8<span class="plus">+</span></div>
                    <div class="lbl">Tahun Berpengalaman</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="200">
                <div class="stat-item">
                    <div class="num">1000<span class="plus">+</span></div>
                    <div class="lbl">Kendaraan Selesai</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="300">
                <div class="stat-item">
                    <div class="num">3</div>
                    <div class="lbl">Mekanik Expert</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TEAM --}}
<section class="team-section" id="team">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-tag">Tim Kami</div>
            <h2 class="section-title">Mekanik Profesional</h2>
            <p class="section-sub mx-auto">Didukung tim berpengalaman yang siap menangani setiap masalah kendaraan Anda.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="team-card">
                    <img src="{{ asset('images/mingyu1.jpg') }}" class="team-card-img" alt="Mingyu">
                    <div class="team-card-body">
                        <div class="team-card-name">Mingyu</div>
                        <div class="team-card-role">Spesialis Mesin</div>
                        <div class="team-card-desc">Berpengalaman 8 tahun. Teliti dan profesional dalam menangani kerusakan mesin berbagai jenis kendaraan.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="team-card">
                    <img src="{{ asset('images/choisan.jpg') }}" class="team-card-img" alt="Choi San">
                    <div class="team-card-body">
                        <div class="team-card-name">Choi San</div>
                        <div class="team-card-role">Ahli Kelistrikan</div>
                        <div class="team-card-desc">Ahli sistem kelistrikan mobil modern dengan diagnosa presisi menggunakan peralatan canggih.</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="team-card">
                    <img src="{{ asset('images/mingi.jpg') }}" class="team-card-img" alt="Mingi">
                    <div class="team-card-body">
                        <div class="team-card-name">Mingi</div>
                        <div class="team-card-role">Body Repair</div>
                        <div class="team-card-desc">Spesialis body repair dengan sentuhan detail, menghadirkan kembali tampilan kendaraan seperti baru.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- GALLERY --}}
<section class="gallery-section" id="gallery">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-tag">Galeri</div>
            <h2 class="section-title">Bengkel Kami</h2>
        </div>
        <div class="gallery-grid" data-aos="fade-up">
            <div class="gallery-item tall">
                <img src="{{ asset('images/bengkel1.jpg') }}" alt="">
            </div>
            <div style="display:flex; flex-direction:column; gap:16px;">
                <div class="gallery-item">
                    <img src="{{ asset('images/bengkel2.jpg') }}" alt="">
                </div>
                <div class="gallery-item">
                    <img src="{{ asset('images/bengkel3.jpg') }}" alt="">
                </div>
            </div>
            <div style="display:flex; flex-direction:column; gap:16px;">
                <div class="gallery-item">
                    <img src="{{ asset('images/bengkel4.jpg') }}" alt="">
                </div>
                <div class="gallery-item">
                    <img src="{{ asset('images/bengkel5.jpg') }}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIAL --}}
<section class="testi-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-tag">Testimoni</div>
            <h2 class="section-title light">Kata Pelanggan Kami</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="testi-card">
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-text">"Servis cepat dan hasilnya memuaskan! Mekaniknya ramah dan transparan soal biaya. Sudah 3x ke sini dan tidak pernah kecewa."</p>
                    <div class="testi-author">
                        <div class="testi-avatar">A</div>
                        <div>
                            <div class="testi-name">Andi Pratama</div>
                            <div class="testi-sub">Pelanggan Tetap</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="testi-card">
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-text">"Booking online-nya praktis banget. Datang langsung dilayani tanpa antri lama. Sparepart original semua, harga juga masuk akal."</p>
                    <div class="testi-author">
                        <div class="testi-avatar" style="background:#059669;">S</div>
                        <div>
                            <div class="testi-name">Sari Dewi</div>
                            <div class="testi-sub">Member sejak 2023</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="testi-card">
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-text">"AC mobil saya yang sudah lama tidak dingin akhirnya beres dalam sehari. Mekaniknya profesional dan hasil kerjanya bersih."</p>
                    <div class="testi-author">
                        <div class="testi-avatar" style="background:#7c3aed;">B</div>
                        <div>
                            <div class="testi-name">Budi Santoso</div>
                            <div class="testi-sub">Pelanggan Baru</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta-section">
    <div class="container position-relative" style="z-index:1;">
        <div data-aos="fade-up">
            <h2>Siap Servis Kendaraan Anda?</h2>
            <p>Booking sekarang dan rasakan perbedaan layanan profesional kami</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="/register" class="btn-hero-primary">Daftar & Booking Sekarang</a>
                <a href="/login" class="btn-hero-secondary">Sudah punya akun? Login</a>
            </div>
        </div>
        <div class="cta-info" data-aos="fade-up" data-aos-delay="100">
            <div class="cta-info-item">
                <div class="cta-info-icon"><i class="bi bi-geo-alt-fill"></i></div>
                <div class="cta-info-label">Lokasi</div>
                <div class="cta-info-val">Jakarta Selatan</div>
            </div>
            <div class="cta-info-item">
                <div class="cta-info-icon"><i class="bi bi-telephone-fill"></i></div>
                <div class="cta-info-label">Telepon</div>
                <div class="cta-info-val">0812-3456-7890</div>
            </div>
            <div class="cta-info-item">
                <div class="cta-info-icon"><i class="bi bi-clock-fill"></i></div>
                <div class="cta-info-label">Jam Buka</div>
                <div class="cta-info-val">08.00 – 17.00 WIB</div>
            </div>
            <div class="cta-info-item">
                <div class="cta-info-icon"><i class="bi bi-whatsapp"></i></div>
                <div class="cta-info-label">WhatsApp</div>
                <div class="cta-info-val">Chat Sekarang</div>
            </div>
        </div>
    </div>
</section>

<footer>
    <p>© 2026 <span>LuxDrive Auto Care</span> — All rights reserved. Dibuat dengan ❤️ untuk pelanggan setia kami.</p>
</footer>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ duration: 700, once: true, offset: 60 });

const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
});
</script>
</body>
</html>