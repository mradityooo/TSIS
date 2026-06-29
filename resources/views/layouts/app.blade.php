<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Monitoring System') }}</title>

    <link rel="icon" type="image/png" href="{{ asset('TU_R.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/heroicons@2.0.18/dist/heroicons.min.js"></script>

    <!-- GLOBAL STYLE -->
    <style>

        
        body {
            background-color: #F1F3F5;
        }

        .input {
            width: 100%;
            border: 1px solid #d1d5db;
            padding: 8px;
            font-size: 12px;
        }

        .input:focus {
            outline: none;
            border-color: #facc15;
        }

        .btn-primary {
            background: #facc15;
            color: black;
            padding: 8px 14px;
            font-size: 12px;
            font-weight: bold;
        }

        .btn-secondary {
            background: #e5e7eb;
            padding: 8px 14px;
            font-size: 12px;
        }

        .input {
    width: 100%;
    border: 1px solid #d1d5db;
    padding: 10px;
    font-size: 12px;
    margin-bottom: 4px;
}

        .card {
            background: white;
            border: 1px solid #d1d5db;
        }
    </style>
</head>

<body class="font-sans">

    <!-- TOPBAR (TRAKINDO STYLE) -->
    <div class="h-14 w-full px-6 bg-[#1B1B1D] text-white flex items-center justify-between">

        <div class="flex items-center gap-3">
            <img src="{{ asset('logo_trakindo.png') }}" class="h-6">
            <span class="font-bold text-sm tracking-wide">
                CHAMPION SQUAD PRIME PRODUCT SUMATERA AREA
            </span>
        </div>

        <div class="flex items-center gap-4 text-xs">

    <span class="text-gray-400">
        {{ Auth::user()->name ?? 'User' }}
    </span>

    <!-- LOGOUT -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
            class="bg-yellow-400 hover:bg-yellow-500 text-black px-3 py-1 font-semibold">
            Logout
        </button>
    </form>

</div>

    </div>

    <!-- CONTENT -->
    <main class="w-full px-8 py-6">
        @yield('content')
    </main>

</body>
</html>