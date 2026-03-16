<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>All Barcodes</title>
    <style>
        @page {
            margin: 10mm;
            size: landscape;
        }

        * {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
        }

        table {
            border-collapse: collapse;
        }

        td {
            padding: 5mm;
            text-align: center;
            border: 1px solid #ddd;
            vertical-align: top;
        }



        td img {
            display: block;
            margin: 0 auto 2mm auto;

        }

        .barcode{
            padding-top: 10%;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            @foreach ($produk as $item)
                <td>
                    <img src="data:image/png;base64,{{ base64_encode($barcodes[$item->id]) }}" alt="Barcode">
                    <p class="barcode">{{ $item->barcode }}</p>
                    <p>{{$item->nama_produk}}</p>
                </td>
            @endforeach
        </tr>
    </table>
</body>

</html>
