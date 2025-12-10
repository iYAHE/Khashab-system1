<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Khashab ERP') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Dosis:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .logo-fixed {
            width: 600px !important;
            height: auto !important;
            max-width: unset !important;
        }
    </style>
</head>

<body class="min-h-screen w-full bg-[#fef7e9] relative">

    <!-- GRID LAYOUT: LEFT HALF + RIGHT FLOATING CARD -->
    <div class="grid grid-cols-1 lg:grid-cols-2 h-screen">

        <!-- LEFT CARD (FULL HEIGHT, ONLY LEFT HALF) -->
        <div class="bg-[#fef7e9] flex items-center justify-center relative z-10">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Khashab Logo"
                class="logo-fixed block">
        </div>

        <!-- EMPTY RIGHT HALF (so layout is preserved) -->
        <div></div>
    </div>

    <!-- FLOATING RIGHT CARD -->
    <div class="absolute right-6 top-1/2 -translate-y-1/2
            w-full lg:w-[50%] h-[97vh]
            bg-[#553527] rounded-[50px] shadow-2xl p-10 z-20
            flex items-center justify-center">

        <!-- INNER FORM BOX -->
        <div class="w-full max-w-lg bg-[#fef7e9] backdrop-blur-sm
                p-8 rounded-3xl border border-white/20">

            <form method="POST" action="{{ route('login') }}" class="text-white">
                @csrf

                <h2 class="text-3xl text-[#553527] font-bold mb-8 text-center">Login</h2>

                <!-- EMAIL -->
                <div class="mb-6">
                    <label class="block mb-2 text-[#553527] text-sm font-medium">Email</label>
                    <input type="email" name="email"
                        class="w-full px-4 py-3 rounded-xl bg-white text-black
                              focus:outline-none focus:ring-2 focus:ring-[#d9c7a1]"
                        required>
                </div>

                <!-- PASSWORD -->
                <div class="mb-6">
                    <label class="block mb-2 text-[#553527] text-sm font-medium">Password</label>
                    <input type="password" name="password"
                        class="w-full px-4 py-3 rounded-xl bg-white text-black
                              focus:outline-none focus:ring-2 focus:ring-[#d9c7a1]"
                        required>
                </div>

                <!-- REMEMBER -->
                <div class="flex items-center mb-6">
                    <input type="checkbox" name="remember"
                        class="h-4 w-4 rounded border-gray-300 bg-white text-[#553527]">
                    <label class="ml-2 text-[#553527] text-sm">Remember me</label>
                </div>

                <!-- SUBMIT -->
                <button type="submit"
                    class="w-full py-3 bg-[#553527] text-[white] font-semibold rounded-xl hover:bg-[#c1b18e] transition">
                    Login
                </button>
            </form>

        </div>
    </div>



</body>









</html>