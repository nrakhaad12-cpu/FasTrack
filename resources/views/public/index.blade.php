
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FasTrack | Data Sarana dan Prasarana</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables Bootstrap 5 -->
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .navbar {
            background: #12345a;
        }

        .navbar-brand {
            color: white !important;
            font-size: 24px;
            font-weight: bold;
        }

        .hero {
            background: linear-gradient(120deg, #12345a, #2471a3);
            color: white;
            padding: 55px 20px;
            text-align: center;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
            margin-top: 30px;
            margin-bottom: 45px;
        }

        /* Header tabel */
        #tabelSarana thead {
            display: table-header-group !important;
        }

        #tabelSarana thead th {
            background-color: #12345a !important;
            color: #ffffff !important;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
            padding: 14px 10px;
            border: 1px solid #dee2e6;
        }

        #tabelSarana tbody td {
            color: #333333;
            vertical-align: middle;
            padding: 12px 10px;
        }

        #tabelSarana {
            width: 100% !important;
        }

        .foto-sarana {
            width: 75px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        footer {
            background: #12345a;
            color: white;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('public.sarana') }}">
            FasTrack
        </a>

        <div class="ms-auto">
            <a href="{{ route('login') }}" class="btn btn-outline-light">
                Login Admin
            </a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <h1 class="fw-bold">FasTrack</h1>

        <h4>Sistem Informasi Pendataan Sarana dan Prasarana</h4>

        <p class="mt-3 mb-0">
            Informasi data sarana dan prasarana secara terstruktur dan transparan.
        </p>
    </div>
</section>

<!-- KONTEN -->
<div class="container">
    <div class="content-card">

        <h3 class="fw-bold mb-2">Data Sarana dan Prasarana</h3>

        <p class="text-muted mb-4">
            Berikut merupakan daftar sarana dan prasarana yang tersedia.
        </p>

        <div class="table-responsive">
            <table id="tabelSarana"
                   class="table table-bordered table-hover table-striped w-100">

                <!-- JUDUL KOLOM -->
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Sarana</th>
                        <th>Gambar</th>
                        <th>Nama Sarana</th>
                        <th>Jenis</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>

                <!-- ISI DATA -->
                <tbody>
                    @forelse ($saranas as $index => $sarana)
                        <tr>
                            <!-- Nomor -->
                            <td class="text-center">
                                {{ $index + 1 }}
                            </td>

                            <!-- ID Sarana -->
                            <td class="text-center fw-bold">
                                {{ $sarana->id }}
                            </td>

                            <!-- Gambar -->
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

                            <!-- Nama Sarana -->
                            <td>
                                {{ $sarana->nama_sarana }}
                            </td>

                            <!-- Jenis -->
                            <td>
                                {{ $sarana->jenis }}
                            </td>

                            <!-- Kondisi -->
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

                            <!-- Lokasi -->
                            <td>
                                {{ $sarana->lokasi }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data sarana dan prasarana.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

<!-- FOOTER -->
<footer>
    &copy; {{ date('Y') }} FasTrack — Universitas Pamulang
</footer>

<!-- JAVASCRIPT -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {

        $('#tabelSarana').DataTable({
            pageLength: 10,
            ordering: true,
            autoWidth: false,
            scrollX: true,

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
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            },

            columnDefs: [
                {
                    targets: [0, 1, 2, 5],
                    className: 'text-center'
                }
            ]
        });

    });
</script>

</body>
</html>


