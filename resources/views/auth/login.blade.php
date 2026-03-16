<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ngawarung - Sign in</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-gray-50">
    <div class="flex min-h-screen">

        <div class="hidden lg:flex lg:w-1/2 relative">

            <img src="{{ asset('images/shop.jpg') }}" alt="Background" class="absolute inset-0 w-full h-full object-cover">


        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
            <div class="w-full max-w-md">

                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">Ngawarung</h1>
                    <h2 class="text-3xl font-bold text-gray-900">Sign in</h2>
                </div>


                <form class="space-y-6" action="{{ route('login.pos') }}" method="POST">
                    @csrf

                    <div>
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-900">
                            Email address<span class="text-red-500">*</span>
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            placeholder="name@gmail.com"
                            class="w-full px-4 py-3 border-2 border-emerald-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                            value="{{ old('email') }}"

                        >
                        @error('email')
                            <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
                        @enderror
                    </div>


                    <div>
                        <label for="password" class="block mb-2 text-sm font-medium text-gray-900">
                            Password<span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="••••••••"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition pr-12"
                        
                            >
                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.28 7.36 4.5 12 4.5c4.638 0 8.573 2.78 9.963 7.178.07.207.07.431 0 .639C20.577 16.72 16.64 19.5 12 19.5c-4.638 0-8.573-2.78-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-emerald-500 text-white py-3 rounded-lg font-medium hover:bg-emerald-600 transition duration-200 shadow-sm"
                    >
                        Sign in
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        }
    </script>
</body>

</html>
