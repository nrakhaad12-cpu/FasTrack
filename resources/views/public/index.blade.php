
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FasTrack | Informasi Sarana Prasarana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">FasTrack</a>
        <div class="ms-auto">
            <a href="{{ route('login') }}" class="btn btn-light btn-sm">Login Admin</a>
        </div>
    </div>
</nav>

<header class="bg-primary text-white py-5">
    <div class="container">
        <h1 class="fw-bold">Informasi Sarana dan Prasarana</h1>
        <p class="mb-0">Temukan informasi fasilitas dan inventaris yang tersedia.</p>
    </div>
</header>

<main class="container py-5">
    <div class="mb-4">
        <h3 class="fw-bold">Daftar Sarana</h3>
        <p class="text-muted">Data fasilitas yang tercatat dalam sistem FasTrack.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table id="tabelSarana" class="table table-striped table-hover align-middle w-100">
                    <thead class="table-primary">
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Nama Sarana</th>
                            <th>Jenis</th>
                            <th>Kondisi</th>
                            <th>Lokasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($saranas as $sarana)
                            <tr>
                                <td></td>
                                <td>
                                    @if($sarana->gambar)
                                        <img src="{{ asset('storage/'.$sarana->gambar) }}"
                                             width="75" height="55"
                                             class="rounded"
                                             style="object-fit:cover">
                                    @else
                                        <span class="text-muted">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td>{{ $sarana->nama_sarana }}</td>
                                <td>{{ $sarana->jenis }}</td>
                                <td>
                                    @if($sarana->kondisi == 'Baik')
                                        <span class="badge bg-success">Baik</span>
                                    @elseif($sarana->kondisi == 'Rusak Ringan')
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
    </div>
</main>

<footer class="text-center text-muted py-4">
    <small>&copy; {{ date('Y') }} FasTrack — Sistem Informasi Sarana dan Prasarana</small>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        const tabel = $('#tabelSarana').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Belum ada data",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data sarana",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            },
            columnDefs: [
                {
                    targets: 0,
                    searchable: false,
                    orderable: false
                }
            ],
            order: []
        });

        tabel.on('order.dt search.dt draw.dt', function () {
            let nomor = 1;
            tabel.cells(null, 0, { search: 'applied', order: 'applied' })
                .every(function () {
                    this.data(nomor++);
                });
        }).draw();
    });
</script>

</body>
</html>
