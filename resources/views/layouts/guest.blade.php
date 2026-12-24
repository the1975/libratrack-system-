<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') — LibraTrack</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unp.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F8FF] text-[#172554] flex flex-col justify-between antialiased">
    <main class="flex-1 flex items-center justify-center p-4 sm:p-6 lg:p-8">
        @yield('content')
    </main>
    <footer class="py-5 text-center text-xs text-[#64748B]">
        LibraTrack v1.0.0 &bull; Sistem Pencatatan Kunjungan Perpustakaan
    </footer>
</body>
</html>
