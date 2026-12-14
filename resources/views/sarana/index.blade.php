
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sarana | FasTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #12345a;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
            font-size: 22px;
        }

        .main-container {
            margin-top: 35px;
            margin-bottom: 50px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        .table th {
            background-color: #12345a;
            color: white;
            text-align: center;
            vertical-align: middle;
        }

        .table td {
            vertical-align: middle;
        }

        .foto-sarana {
            width: 75px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
        }

        .footer {
            text-align: center;
            color: #777;
            padding: 20px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                FasTrack
            </a>

            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="text-white">
                    Administrator
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- KONTEN -->
    <div class="container main-container">

        <div class="content-card">

            <!-- JUDUL DAN TOMBOL -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h3 class="fw-bold mb-1">
                        Data Sarana dan Prasarana
                    </h3>

                    <p class="text-muted mb-0">
                        Kelola data sarana dan prasarana melalui FasTrack.
                    </p>
                </div>

                <div class="d-flex gap-2 flex-wrap">

                    <a href="{{ route('sarana.laporan.pdf') }}"
                       class="btn btn-danger"
                       target="_blank">
                        Cetak Laporan PDF
                    </a>

                    <a href="{{ route('sarana.create') }}"
                       class="btn btn-primary">
                        + Tambah Sarana
                    </a>

                </div>
            </div>

            <!-- PESAN SUKSES -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            @endif

            <!-- PESAN ERROR -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- TABEL DATA -->
            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="12%">Gambar</th>
                            <th>Nama Sarana</th>
                            <th>Jenis</th>
                            <th>Kondisi</th>
                            <th>Lokasi</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($saranas as $index => $sarana)

                            <tr>
                                <td class="text-center">
                                    {{ $index + 1 }}
                                </td>

                                <td class="text-center">

                                    @if ($sarana->gambar)
                                        <img
                                            src="{{ asset('storage/' . $sarana->gambar) }}"
                                            alt="Gambar {{ $sarana->nama_sarana }}"
                                            class="foto-sarana">
                                    @else
                                        <span class="text-muted">
                                            Tidak ada gambar
                                        </span>
                                    @endif

                                </td>

                                <td>
                                    {{ $sarana->nama_sarana }}
                                </td>

                                <td>
                                    {{ $sarana->jenis }}
                                </td>

                                <td class="text-center">

                                    @if ($sarana->kondisi == 'Baik')
                                        <span class="badge bg-success">
                                            Baik
                                        </span>

                                    @elseif ($sarana->kondisi == 'Rusak Ringan')
                                        <span class="badge bg-warning text-dark">
                                            Rusak Ringan
                                        </span>

                                    @else
                                        <span class="badge bg-danger">
                                            Rusak Berat
                                        </span>
                                    @endif

                                </td>

                                <td>
                                    {{ $sarana->lokasi }}
                                </td>

                                <td class="text-center">

                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('sarana.edit', $sarana->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('sarana.destroy', $sarana->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <p class="text-muted mb-0">
                                        Belum ada data sarana dan prasarana.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3 text-muted">
                Total data sarana:
                <strong>{{ $saranas->count() }}</strong>
            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <p class="mb-0">
            &copy; {{ date('Y') }} FasTrack —
            Sistem Informasi Pendataan Sarana dan Prasarana.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
