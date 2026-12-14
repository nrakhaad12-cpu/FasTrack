<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | FasTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #12345a;
        }

        .navbar-brand {
            color: white;
            font-size: 23px;
            font-weight: bold;
        }

        .dashboard-container {
            margin-top: 35px;
            margin-bottom: 50px;
        }

        .welcome-card {
            background: linear-gradient(120deg, #12345a, #2471a3);
            color: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
            height: 100%;
            border-left: 5px solid #2471a3;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            margin-top: 10px;
        }

        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .footer {
            text-align: center;
            color: #777;
            padding: 20px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            FasTrack
        </a>

        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-white">Administrator</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light btn-sm" type="submit">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container dashboard-container">

    <div class="welcome-card">
        <h2 class="fw-bold">Dashboard Administrator</h2>

        <p class="mb-0">
            Selamat datang di FasTrack — Sistem Informasi
            Pendataan Sarana dan Prasarana.
        </p>
    </div>

    <h4 class="fw-bold mb-3">Ringkasan Data Sarana</h4>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="stat-card">
                <div class="text-muted">Total Sarana</div>
                <div class="stat-number text-primary">
                    {{ $totalSarana }}
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card" style="border-left-color: #198754;">
                <div class="text-muted">Kondisi Baik</div>
                <div class="stat-number text-success">
                    {{ $saranaBaik }}
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card" style="border-left-color: #ffc107;">
                <div class="text-muted">Rusak Ringan</div>
                <div class="stat-number text-warning">
                    {{ $saranaRusakRingan }}
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card" style="border-left-color: #dc3545;">
                <div class="text-muted">Rusak Berat</div>
                <div class="stat-number text-danger">
                    {{ $saranaRusakBerat }}
                </div>
            </div>
        </div>

    </div>

    <div class="menu-card">
        <h4 class="fw-bold mb-2">Menu Pengelolaan</h4>

        <p class="text-muted">
            Pilih menu berikut untuk mengelola sistem.
        </p>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('sarana.index') }}"
               class="btn btn-primary">
                Kelola Data Sarana
            </a>

            <a href="{{ route('sarana.laporan.pdf') }}"
               class="btn btn-danger"
               target="_blank">
                Cetak Laporan PDF
            </a>

            <a href="{{ route('public.sarana') }}"
               class="btn btn-outline-secondary"
               target="_blank">
                Lihat Halaman Publik
            </a>

        </div>
    </div>

</div>

<footer class="footer">
    &copy; {{ date('Y') }} FasTrack — Universitas Pamulang
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

