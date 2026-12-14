
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sarana | FasTrack</title>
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

                    <h3 class="fw-bold mb-2">Edit Data Sarana</h3>
                    <p class="text-muted mb-4">Perbarui informasi fasilitas.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('sarana.update', $sarana->id) }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Sarana</label>
                            <input type="text" name="nama_sarana"
                                class="form-control"
                                value="{{ old('nama_sarana', $sarana->nama_sarana) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gambar Saat Ini</label><br>
                            @if($sarana->gambar)
                                <img src="{{ asset('storage/'.$sarana->gambar) }}"
                                     width="150" class="rounded mb-2">
                            @else
                                <p class="text-muted">Belum ada gambar.</p>
                            @endif

                            <label class="form-label d-block">Ganti Gambar (Opsional)</label>
                            <input type="file" name="gambar"
                                class="form-control" accept="image/*">
                            <small class="text-muted">JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Sarana</label>
                            <select name="jenis" class="form-select" required>
                                @foreach(['Elektronik', 'Furniture', 'Kendaraan', 'Peralatan', 'Infrastruktur', 'Lainnya'] as $jenis)
                                    <option value="{{ $jenis }}"
                                        {{ old('jenis', $sarana->jenis) == $jenis ? 'selected' : '' }}>
                                        {{ $jenis }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kondisi</label>
                            <select name="kondisi" class="form-select" required>
                                @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $kondisi)
                                    <option value="{{ $kondisi }}"
                                        {{ old('kondisi', $sarana->kondisi) == $kondisi ? 'selected' : '' }}>
                                        {{ $kondisi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Lokasi</label>
                            <input type="text" name="lokasi"
                                class="form-control"
                                value="{{ old('lokasi', $sarana->lokasi) }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('sarana.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
