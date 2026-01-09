<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | PSB SMK JAYA BELA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palette Warna Ungu Modern */
            --primary-purple: #7c3aed;
            --soft-purple: #f5f3ff;
            --accent-purple: #c4b5fd;
            --dark-purple: #4c1d95;
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--soft-purple);
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);
            padding: 14px 0;
            box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25);
            border-bottom: 3px solid var(--accent-purple);
        }

        .app-title {
            font-weight: 700;
            font-size: 20px;
            color: #ffffff;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .app-title span {
            color: #e9d5ff;
        }

        .content-wrapper {
            flex: 1;
        }

        /* Tombol Logout */
        .btn-logout {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.4);
            font-size: 13px;
            padding: 6px 16px;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background-color: #ffffff;
            border-color: #ffffff;
            color: var(--primary-purple);
        }

        /* Footer */
        footer {
            background: #ffffff;
            border-top: 1px solid #ddd6fe;
            color: var(--dark-purple);
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="app-title">
            PSB <span>SMK</span> JAYA BELA
        </div>

        <form action="/logout" method="POST" class="m-0">
            @csrf
            <button class="btn btn-logout fw-semibold">
                Logout
            </button>
        </form>
    </div>
</div>

<div class="content-wrapper">
    <div class="container my-4">
        @yield('content')
    </div>
</div>

<footer class="text-center py-3">
    © 2026 PSB SMK JAYA BELA
</footer>

</body>
</html>
