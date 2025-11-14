@extends('layouts.app')

@section('content')
    <section id="home" class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-r from-green-700 to-green-500 text-white text-center px-4">
        <h2 class="text-4xl md:text-5xl font-bold mb-4" data-aos="fade-up">Selamat Datang di <span class="text-yellow-300">Ivan Eco Briquette</span></h2>
        <p class="text-lg max-w-2xl mb-6" data-aos="fade-up" data-aos-delay="200">
            Kami memproduksi briket ramah lingkungan berbahan dasar limbah organik.
            Solusi energi bersih dan hemat untuk rumah tangga maupun industri.
        </p>
        <a href="{{ route('produk') }}" class="bg-white text-green-700 px-6 py-3 rounded-full font-semibold hover:bg-gray-200 transition" data-aos="zoom-in" data-aos-delay="400">
            Lihat Produk Kami
        </a>
    </section>

    {{-- Bagian Ringkasan Tambahan di Home --}}
    <section class="py-20 bg-gray-50 text-center px-6">
        <h3 class="text-3xl font-bold text-green-700 mb-6" data-aos="fade-up">Sekilas Produk Unggulan</h3>
        <p class="max-w-3xl mx-auto text-gray-600 leading-relaxed mb-8" data-aos="fade-up" data-aos-delay="100">
            Produk kami menawarkan efisiensi tinggi dan ramah lingkungan.
        </p>
        <a href="{{ route('produk') }}" class="bg-green-700 text-white px-6 py-3 rounded-full font-semibold hover:bg-green-800 transition" data-aos="zoom-in" data-aos-delay="200">
            Lihat Semua Produk
        </a>
    </section>

@endsection