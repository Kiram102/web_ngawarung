<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Pelanggan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 20px;
        }

        .header {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #10b981;
        }

        h3 {
            font-size: 22px;
            font-weight: bold;
            color: #1f2937;
            margin: 0 0 5px 0;
        }

        .subtitle {
            font-size: 11px;
            color: #6b7280;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #d1d5db;
        }

        thead tr {
            background-color: #10b981;
        }

        thead th {
            padding: 12px 10px;
            text-align: left;
            font-weight: bold;
            color: #ffffff;
            font-size: 10px;
            text-transform: uppercase;
            border: 1px solid #059669;
        }

        tbody tr:nth-child(even) {
            background-color: #d1fae5;
        }

        tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }

        tbody td {
            padding: 10px;
            color: #374151;
            border: 1px solid #e5e7eb;
        }

        tbody td:first-child {
            text-align: center;
            font-weight: bold;
            color: #6b7280;
        }

        .badge {
            padding: 5px 10px;
            font-weight: bold;
            border-radius: 3px;
            color: white;
            font-size: 9px;
            display: inline-block;
        }

        .badge-green {
            background-color: #10b981;
        }

        .badge-red {
            background-color: #ef4444;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: #9ca3af;
        }

        .empty-state {
            padding: 30px 10px;
            background-color: #f9fafb;
        }

        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 9px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h3>Data Pelanggan</h3>
        <div class="subtitle">Laporan Daftar Pelanggan - {{ date('d F Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 40px; text-align: center;">#</th>
                <th style="width: 25%;">Nama</th>
                <th style="width: 20%;">Telepon</th>
                <th style="width: 30%;">Alamat</th>
                <th style="width: 25%;">Total Hutang</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pelanggan as $data)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td><strong>{{ $data->nama }}</strong></td>
                    <td>{{ $data->telepon }}</td>
                    <td>{{ $data->alamat }}</td>
                    <td>
                        @if ($data->total_hutang == 0)
                            <span class="badge badge-green">Tidak Ada Hutang</span>
                        @else
                            <span class="badge badge-red">
                                Rp {{ number_format($data->total_hutang, 0, ',', '.') }}
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center empty-state">
                        <span class="text-muted">Tidak Ada Data Pelanggan</span>
                    </td>
                </tr>
            @endforelse
        </tbody>
        </table>

    <div class="footer">
        Dicetak pada {{ date('d F Y H:i:s') }}
    </div>
</body>

</html>
