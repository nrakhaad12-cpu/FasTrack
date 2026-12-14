
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Sarana | FasTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('sarana.index') }}">FasTrack</a>
        <span class="text-white">Sistem Informasi Sarana Prasarana</span>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-2">Tambah Data Sarana</h3>
                    <p class="text-muted mb-4">Masukkan informasi fasilitas baru.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('sarana.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Sarana</label>
                            <input type="text" name="nama_sarana"
                                class="form-control" value="{{ old('nama_sarana') }}"
                                placeholder="Contoh: Komputer" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gambar Sarana</label>
                            <input type="file" name="gambar"
                                class="form-control" accept="image/*">
                            <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Sarana</label>
                            <select name="jenis" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="Elektronik">Elektronik</option>
                                <option value="Furniture">Furniture</option>
                                <option value="Kendaraan">Kendaraan</option>
                                <option value="Peralatan">Peralatan</option>
                                <option value="Infrastruktur">Infrastruktur</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kondisi</label>
                            <select name="kondisi" class="form-select" required>
                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi"
                                class="form-control" value="{{ old('lokasi') }}"
                                placeholder="Contoh: Ruang Lab Komputer" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Simpan Data
                            </button>
                            <a href="{{ route('sarana.index') }}" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
