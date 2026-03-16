<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Barcode</title>
    <style>
        @page {
            margin: 0;
        }
        * {
            margin: 0;
            padding: 0;
        }
        body {
            width: 100%;
            height: 100vh;
            position: relative;
        }
        .container {
            padding: 8%;
            text-align: center;
        }
        h4 {
            margin-top: 10px;
            font-size: 18px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="data:image/png;base64,{{base64_encode($barcode)}}" alt="Barcode">
        <h4>{{$barcode_p}}</h4>
        <p>{{$produk->nama_produk}}</p>
    </div>
</body>
</html>
