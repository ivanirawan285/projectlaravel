<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ivan Eco Briquette | Energi Ramah Lingkungan')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- AOS (Animate On Scroll) --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/1040/1040230.png">
</head>

<body class="font-sans text-gray-800 pt-16">
    
    {{-- MEMANGGIL HEADER --}}
    @include('layouts._header')

    {{-- CONTENT SECTION --}}
    <main>
        @yield('content')
    </main>

    {{-- MEMANGGIL FOOTER --}}
    @include('layouts._footer')
    
    {{-- AOS Script Initialization --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            AOS.init({
                duration: 1000,
                once: true,
                offset: 120
            });
        });
    </script>
</body>
</html>