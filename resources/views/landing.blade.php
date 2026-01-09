<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSB SMK JAYA BELA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palette Warna Ungu */
            --primary-purple: #7c3aed;
            --accent-purple: #a78bfa;
            --soft-purple-bg: #f5f3ff;
            --dark-purple: #4c1d95;
        }

        body {
            background-color: #ffffff;
            font-family: 'Inter', sans-serif;
            color: #2e1065;
        }

        /* NAVBAR */
        .navbar {
            background-color: var(--primary-purple) !important;
            padding: 15px 0;
            border-bottom: 3px solid var(--accent-purple);
        }
        .navbar-brand {
            font-size: 1.5rem;
            letter-spacing: -0.5px;
            color: white !important;
        }
        .navbar-brand span {
            color: #e9d5ff;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: #ddd6fe;
            filter: blur(100px);
            opacity: 0.35;
        }

        .hero h1 {
            font-weight: 800;
            font-size: 3.5rem;
            margin-bottom: 1rem;
            letter-spacing: -1px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .hero h4 {
            color: #e9d5ff;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .hero p.lead {
            font-size: 1.2rem;
            color: #ede9fe;
            max-width: 700px;
            margin: 0 auto 2.5rem;
        }

        /* BUTTONS */
        .btn-light {
            background: #ffffff;
            border: none;
            color: var(--primary-purple);
            font-weight: 700;
            padding: 12px 30px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-light:hover {
            background: #ede9fe;
            color: var(--dark-purple);
            transform: translateY(-3px);
        }

        .btn-outline-light {
            border: 2px solid rgba(255,255,255,0.4);
            font-weight: 600;
            padding: 10px 30px;
            border-radius: 8px;
        }
        .btn-outline-light:hover {
            border-color: white;
            background: rgba(255,255,255,0.1);
            transform: translateY(-3px);
        }

        /* FITUR SECTION */
        .features-section {
            background-color: var(--soft-purple-bg);
            padding: 80px 0;
        }

        .section-title {
            font-weight: 800;
            font-size: 2.2rem;
            color: var(--dark-purple);
            margin-bottom: 10px;
        }

        .card-feature {
            border: none;
            border-radius: 20px;
            padding: 40px 30px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(76, 29, 149, 0.08);
            transition: all 0.4s ease;
            height: 100%;
        }

        .card-feature:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(76, 29, 149, 0.15);
            background: linear-gradient(to bottom, #ffffff, #f5f3ff);
        }

        .feature-icon {
            font-size: 50px;
            display: inline-block;
            margin-bottom: 20px;
            filter: drop-shadow(0 5px 10px rgba(76, 29, 149, 0.15));
        }

        .card-feature h5 {
            font-weight: 700;
            color: var(--primary-purple);
            margin-bottom: 15px;
        }

        /* FOOTER */
        footer {
            background-color: var(--dark-purple) !important;
            padding: 40px 0;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .footer-text {
            color: #e9d5ff;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">PSB <span>SMK</span> JAYA BELA</a>
        <div class="ms-auto">
            <a href="/login" class="btn btn-link text-white text-decoration-none fw-semibold me-3">Login</a>
            <a href="/register" class="btn btn-light btn-sm px-4 shadow-sm">Daftar</a>
        </div>
    </div>
</nav>

<section class="hero text-center">
    <div class="container">
        <h4>SMK JAYA BELA Tahun Ajaran 2026</h4>
        <h1>Penerimaan Siswa Baru</h1>
        <p class="lead">
            Daftar sekolah secara online dengan mudah, cepat, dan transparan melalui sistem terpadu kami.
        </p>

        <div class="d-flex justify-content-center gap-3">
            <a href="/register" class="btn btn-light btn-lg">
                Daftar Sekarang
            </a>
            <a href="/login" class="btn btn-outline-light btn-lg">
                Login Akun
            </a>
        </div>
    </div>
</section>

<section class="features-section">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h3 class="section-title">Fitur Sistem PSB</h3>
                <p class="text-muted fs-5">Seluruh rangkaian pendaftaran kini dalam genggaman Anda</p>
            </div>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="card card-feature">
                    <div class="feature-icon">📝</div>
                    <h5>Pendaftaran Online</h5>
                    <p class="text-muted">
                        Isi formulir pendaftaran secara mandiri kapan saja tanpa harus datang ke lokasi sekolah.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-feature">
                    <div class="feature-icon">📁</div>
                    <h5>Upload Berkas</h5>
                    <p class="text-muted">
                        Proses digitalisasi dokumen ijazah, rapor, dan syarat lainnya cukup melalui unggahan berkas.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-feature">
                    <div class="feature-icon">✅</div>
                    <h5>Pengumuman</h5>
                    <p class="text-muted">
                        Pantau status verifikasi dan hasil seleksi akhir secara realtime melalui dashboard pendaftar.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="text-white text-center">
    <div class="container">
        <p class="m-0 footer-text">
            © 2026 <strong>PSB SMK JAYA BELA</strong> | Sistem Penerimaan Siswa Baru Terpadu
        </p>
    </div>
</footer>

</body>
</html>
