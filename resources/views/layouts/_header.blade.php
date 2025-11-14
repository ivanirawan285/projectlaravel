<header class="fixed top-0 w-full bg-white shadow-md z-50">
    <nav class="container mx-auto flex justify-between items-center px-6 py-4">
        <h1 class="text-2xl font-bold text-green-700">Ivan Eco Briquette</h1>
        <ul class="hidden md:flex space-x-6 font-semibold">
            {{-- Menggunakan route() untuk navigasi antar halaman --}}
            <li><a href="{{ route('home') }}" class="hover:text-green-600">Home</a></li>
            <li><a href="{{ route('tentang') }}" class="hover:text-green-600">Tentang</a></li>
            <li><a href="{{ route('produk') }}" class="hover:text-green-600">Produk</a></li>
            <li><a href="{{ route('layanan') }}" class="hover:text-green-600">Layanan</a></li>
            <li><a href="{{ route('testimoni') }}" class="hover:text-green-600">Testimoni</a></li>
            <li><a href="{{ route('kontak') }}" class="hover:text-green-600">Kontak</a></li>
        </ul>
        <a href="{{ route('kontak') }}" class="hidden md:block bg-green-700 text-white px-5 py-2 rounded-lg hover:bg-green-800 transition">Hubungi Kami</a>
    </nav>
</header>