<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/app.css')

    <!-- Select2 CSS harus di head -->
    <link rel="stylesheet" href="{{asset('css/select2.min.css')}}">

    <style>
        /* Container */
        .select2-container--default .select2-selection--single {
            background-color: rgb(249 250 251) !important;
            border: 1px solid rgb(209 213 219) !important;
            border-radius: 0.125rem !important; /* rounded-sm */
            height: 42px !important;
            padding: 0.625rem !important;
            font-size: 0.875rem !important;
            color: rgb(17 24 39) !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
            right: 8px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: rgb(17 24 39) !important;
            line-height: 20px !important;
            padding-left: 0 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: rgb(156 163 175) !important;
        }

        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: rgb(59 130 246) !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        }

        .select2-container--default .select2-results__option {
            padding: 0.625rem !important;
            font-size: 0.875rem !important;
            color: rgb(17 24 39) !important;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: rgb(16 185 129) !important;
            color: white !important;
        }

        .select2-container--default .select2-results__option[aria-selected="true"] {
            background-color: rgb(243 244 246) !important;
            color: rgb(17 24 39) !important;
        }

        .select2-container--default .select2-results__option--disabled {
            opacity: 0.5 !important;
            cursor: not-allowed !important;
        }

        .select2-search--dropdown .select2-search__field {
            border: 1px solid rgb(209 213 219) !important;
            border-radius: 0.125rem !important;
            padding: 0.5rem !important;
            font-size: 0.875rem !important;
        }

        .select2-search--dropdown .select2-search__field:focus {
            border-color: rgb(59 130 246) !important;
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        }

        .select2-dropdown {
            border: 1px solid rgb(209 213 219) !important;
            border-radius: 0.125rem !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
        }

        .dark .select2-container--default .select2-selection--single {
            background-color: rgb(55 65 81) !important;
            border-color: rgb(75 85 99) !important;
            color: white !important;
        }

        .dark .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: white !important;
        }

        .dark .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: rgb(156 163 175) !important;
        }

        .dark .select2-container--default.select2-container--focus .select2-selection--single,
        .dark .select2-container--default.select2-container--open .select2-selection--single {
            border-color: rgb(59 130 246) !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        }

        .dark .select2-dropdown {
            background-color: rgb(55 65 81) !important;
            border-color: rgb(75 85 99) !important;
        }

        .dark .select2-container--default .select2-results__option {
            color: white !important;
        }

        .dark .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: rgb(16 185 129) !important;
        }

        .dark .select2-search--dropdown .select2-search__field {
            background-color: rgb(55 65 81) !important;
            border-color: rgb(75 85 99) !important;
            color: white !important;
        }
    </style>

</head>

<body>
    <!-- jQuery HARUS PALING PERTAMA -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Select2 JS -->
    <script src="{{asset('js/select2.min.js')}}"></script>

    <!-- Flowbite -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            Swal.fire({
                title: "{{ session('success') }}",
                icon: "success",
                draggable: true
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            Swal.fire({
                title: "{{ session('error') }}",
                icon: "error",
                draggable: true
            });
        </script>
    @endif

    @include('layout.components.navbar')
    @include('layout.components.sidebar')

    <div class="p-4 sm:ml-64 mt-14">
        @yield('content')
    </div>

    @stack('scripts')
</body>

</html>
