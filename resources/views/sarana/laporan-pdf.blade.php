<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Sarana FasTrack</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #222;
        }

        h2, p {
            text-align: center;
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #dbeafe;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
        }
    </style>
</head>

<body>

    <h2>FASTRACK</h2>
    <h2>LAPORAN DATA SARANA DAN PRASARANA</h2>
    <p>Sistem Informasi Pendataan Sarana dan Prasarana</p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">ID Sarana</th>
                <th>Nama Sarana</th>
                <th>Jenis</th>
                <th>Kondisi</th>
                <th>Lokasi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($saranas as $index => $sarana)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td class="center">{{ $sarana->id }}</td>
                    <td>{{ $sarana->nama_sarana }}</td>
                    <td>{{ $sarana->jenis }}</td>
                    <td>{{ $sarana->kondisi }}</td>
                    <td>{{ $sarana->lokasi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum ada data sarana.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Tanggal cetak: {{ date('d-m-Y') }}</p>
    </div>

</body>
</html>

