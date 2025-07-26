<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pelaporan</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 20px;
        }

        body {
            font-family: sans-serif;
            font-size: 10px;
            margin: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .header h2 {
            margin: 0;
        }

        .header .tanggal {
            font-size: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        table,
        th,
        td {
            border: 1px solid black;
            padding: 4px;
        }

        th {
            background-color: #f0f0f0;
        }

        th,
        td {
            font-size: 9px;
            vertical-align: top;
            word-break: break-word;
        }

        /* Atur lebar kolom seperti format karyawan */
        th:nth-child(1),
        td:nth-child(1) {
            width: 2.5%;
            text-align: center;
        }

        th:nth-child(2),
        td:nth-child(2) {
            width: 8%;
        }

        th:nth-child(3),
        td:nth-child(3) {
            width: 10%;
        }

        th:nth-child(4),
        td:nth-child(4) {
            width: 12%;
        }

        th:nth-child(5),
        td:nth-child(5) {
            width: 10%;
        }

        th:nth-child(6),
        td:nth-child(6) {
            width: 30%;
        }

        th:nth-child(7),
        td:nth-child(7) {
            width: 10%;
        }

        th:nth-child(8),
        td:nth-child(8) {
            width: 17.5%;
            text-align: center;
        }

        td img {
            width: 60px;
            height: auto;
            display: block;
            margin: 0 auto;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Laporan Data Pelaporan</h2>
        <div class="tanggal">
            Dicetak: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>No. Laporan</th>
                <th>Nama</th>
                <th>Under</th>
                <th>Deskripsi</th>
                <th>Jenis</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pengaduan as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data->tgl_pengaduan }}</td>
                    <td>{{ $data->no_pengaduan }}</td>
                    <td>{{ $data->karyawan->nama ?? '-' }}</td>
                    <td>{{ $data->karyawan->kantor->nama ?? '-' }}</td>
                    <td>{{ $data->deskripsi ?? '-' }}</td>
                    <td>{{ $data->jenis_pengaduan->nama ?? '-' }}</td>
                    <td>
                        @php
                            $foto = $data->relasifoto->first();
                        @endphp
                        @if ($foto && $foto->base64)
                            <img src="{{ $foto->base64 }}" alt="Foto">
                        @else
                            Tidak ada foto
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
