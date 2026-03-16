<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.clientKey') }}"></script>
    <title>{{ $title ?? 'Ngawarung' }}</title>

<style>
    @keyframes slideInOut {
        0% {
            transform: translateX(-100%);
            opacity: 0;
        }
        10% {
            transform: translateX(0);
            opacity: 1;
        }
        90% {
            transform: translateX(0);
            opacity: 1;
        }
        100% {
            transform: translateX(-100%);
            opacity: 0;
        }
    }

    .animate-slide-in-out {
        animation: slideInOut 4s ease-in-out forwards;
    }
</style>
</head>
<body class="h-full overflow-hidden">
    {{ $slot }}
     <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
</body>


</html>
