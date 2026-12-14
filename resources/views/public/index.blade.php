<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FasTrack - Sistem Informasi Sarana dan Prasarana</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
            color: #263445;
        }

        .navbar {
            background: #123b68;
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: .5px;
        }

        .hero {
            background: linear-gradient(120deg, #123b68, #2476b9);
            color: white;
            padding: 65px 20px;
            border-radius: 0 0 25px 25px;
        }

        .hero h1 {
            font-weight: 700;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,.06);
        }

        #tabelSarana thead {
            display: table-header-group !important;
        }

        #tabelSarana thead th {
            background: #123b68 !important;
            color: white !important;
            white-space: nowrap;
        }

        .sarana-image {
            width: 85px;
            height: 65px;
            object-fit: cover;
            border-radius: 8px;
        }

        .no-image {
            width: 85px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e9eef5;
            color: #718096;
            border-radius: 8px;
            font-size: 11px;
        }

        footer {
            background: #123b68;
            color: white;
            margin-top: 60px;
            padding: 20px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="/">
            FasTrack
        </a>

        <a href="/login" class="btn btn-outline-light btn-sm">
            Login Administrator
        </a>
    </div>
</nav>

<section class="hero text-center">
    <div class="container">
        <h1>FasTrack</h1>
        <h4 class="mt-3">Sistem Informasi Pendataan Sarana dan Prasarana</h4>
        <p class="mt-3 mb-0">
            Informasi data sarana dan prasarana secara mudah,
            terstruktur, dan transparan.
        </p>
    </div>
</section>

<main class="container my-5">
    <div class="content-card">

        <div class="mb-4">
            <h3 class="fw-bold">Data Sarana dan Prasarana</h3>
            <p class="text-muted mb-0">
                Daftar informasi sarana dan prasarana yang telah terdaftar.
            </p>
        </div>

        <div class="table-responsive">
            <table id="tabelSarana"
                class="table table-bordered table-striped table-hover align-middle w-100">

                <thead>
                    <tr>
                        <th>ID Sarana</th>
                        <th>Gambar</th>
                        <th>Nama Sarana</th>
                        <th>Jenis</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($saranas as $sarana)
                        <tr>
                            <td>{{ $sarana->id }}</td>
                            <td>
                                @if ($sarana->gambar)
                                    <img
                                        src="{{ route('sarana.image', ['path' => $sarana->gambar]) }}"
                                        alt="{{ $sarana->nama_sarana }}"
                                        class="sarana-image"
                                        loading="lazy"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >
                                    <div class="no-image" style="display:none;">
                                        Gambar tidak tersedia
                                    </div>
                                @else
                                    <div class="no-image">
                                        Tidak ada gambar
                                    </div>
                                @endif
                            </td>

                            <td>{{ $sarana->nama_sarana }}</td>
                            <td>{{ $sarana->jenis }}</td>
                            <td>
                                @if ($sarana->kondisi == 'Baik')
                                    <span class="badge bg-success">Baik</span>
                                @elseif ($sarana->kondisi == 'Rusak Ringan')
                                    <span class="badge bg-warning text-dark">Rusak Ringan</span>
                                @else
                                    <span class="badge bg-danger">Rusak Berat</span>
                                @endif
                            </td>
                            <td>{{ $sarana->lokasi }}</td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</main>

<footer class="text-center">
    <div class="container">
        <p class="mb-1 fw-bold">FasTrack</p>
        <small>
            Sistem Informasi Pendataan Sarana dan Prasarana
            &copy; {{ date('Y') }}
        </small>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#tabelSarana').DataTable({
            pageLength: 10,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data tersedia",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data sarana",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>

</body>
</html>





