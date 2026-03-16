<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Stok Keluar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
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
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            color: #ffffff;
            font-size: 9px;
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
            padding: 8px;
            color: #374151;
            border: 1px solid #e5e7eb;
            font-size: 9px;
        }

        tbody td:first-child {
            text-align: center;
            font-weight: bold;
            color: #6b7280;
        }

        .badge {
            padding: 4px 8px;
            font-weight: bold;
            border-radius: 3px;
            color: white;
            font-size: 8px;
            display: inline-block;
        }

        .badge-red {
            background-color: #ef4444;
        }

        .badge-yellow {
            background-color: #f59e0b;
        }

        .badge-green {
            background-color: #10b981;
        }

        .badge-lime {
            background-color: #65a30d;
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
        <h3>Data Stok Keluar</h3>
        <div class="subtitle">Laporan Stok Keluar - {{ date('d F Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px; text-align: center;">#</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 28%;">Nama Produk</th>
                <th style="width: 10%; text-align: center;">Qty</th>
                <th style="width: 17%;">Jenis Keluar</th>
                <th style="width: 30%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($stokKeluar as $data)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $data->tanggal_keluar->format('d/m/Y') }}</td>
                    <td><strong>{{ $data->produk->nama_produk }}</strong></td>
                    <td style="text-align: center;"><strong>{{ $data->quantity }}</strong></td>
                    <td>
                        @if ($data->jenis_keluar == 'rusak')
                            <span class="badge badge-red">Barang Rusak</span>
                        @elseif ($data->jenis_keluar == 'hilang')
                            <span class="badge badge-yellow">Barang Hilang</span>
                        @elseif ($data->jenis_keluar == 'terjual')
                            <span class="badge badge-green">Barang Terjual</span>
                        @else
                            <span class="badge badge-lime">Lainnya</span>
                        @endif
                    </td>
                    <td>
                        @if ($data->keterangan == null)
                            <span class="badge badge-yellow">Tidak Ada Keterangan</span>
                        @else
                            {{ Str::limit($data->keterangan, 35) }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center empty-state">
                        <span class="text-muted">Tidak Ada Data Stok Keluar</span>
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
