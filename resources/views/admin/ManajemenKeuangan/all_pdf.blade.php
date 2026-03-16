<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Keuangan</title>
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

        .text-right {
            text-align: right;
        }

        .summary-box {
            margin-top: 20px;
            padding: 12px;
            background-color: #f0fdf4;
            border: 1px solid #10b981;
            border-radius: 4px;
        }

        .summary-box table {
            border: none;
        }

        .summary-box td {
            border: none;
            padding: 4px 8px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="header">
        <h3>Data Keuangan</h3>
        <div class="subtitle">Laporan Manajemen Keuangan - {{ date('d F Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px; text-align: center;">#</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 18%;">Type</th>
                <th style="width: 22%;">Nominal</th>
                <th style="width: 35%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalMasuk = 0;
                $totalKeluar = 0;
            @endphp
            @forelse ($manajemen as $data)
                @php
                    if ($data->type == 'masuk') {
                        $totalMasuk += $data->uang;
                    } else {
                        $totalKeluar += $data->uang;
                    }
                @endphp
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $data->tanggal->format('d/m/Y') }}</td>
                    <td>
                        @if ($data->type == 'masuk')
                            <span class="badge badge-green">Uang Masuk</span>
                        @else
                            <span class="badge badge-red">Uang Keluar</span>
                        @endif
                    </td>
                    <td class="text-right"><strong>Rp {{ number_format($data->uang, 0, ',', '.') }}</strong></td>
                    <td>{{ Str::limit($data->keterangan, 45) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center empty-state">
                        <span class="text-muted">Tidak Ada Data Keuangan</span>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($manajemen->count() > 0)
    <div class="summary-box">
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%; color: #10b981;">Total Uang Masuk:</td>
                <td style="width: 50%; text-align: right; color: #10b981;">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="width: 50%; color: #ef4444;">Total Uang Keluar:</td>
                <td style="width: 50%; text-align: right; color: #ef4444;">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="width: 50%; color: #1f2937; font-size: 11px; border-top: 2px solid #10b981; padding-top: 8px;">Saldo:</td>
                <td style="width: 50%; text-align: right; color: #1f2937; font-size: 11px; border-top: 2px solid #10b981; padding-top: 8px;">Rp {{ number_format($totalMasuk - $totalKeluar, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>
    @endif

    <div class="footer">
        Dicetak pada {{ date('d F Y H:i:s') }}
    </div>
</body>

</html>
