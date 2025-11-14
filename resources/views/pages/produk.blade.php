@extends('layouts.app')

@section('title', 'Produk Kami | Ivan Eco Briquette')

@section('content')
    <section id="products" class="py-20 bg-white px-6 min-h-screen">
        <h3 class="text-4xl font-bold text-center mb-10 text-green-700" data-aos="fade-up">Produk Kami</h3>
        <p class="text-center text-lg text-gray-600 mb-12" data-aos="fade-up" data-aos-delay="100">Pilihan briket energi bersih untuk kebutuhan rumah tangga hingga industri.</p>
        
        <div class="grid md:grid-cols-3 gap-8 container mx-auto">

            <div class="bg-gray-50 rounded-xl shadow hover:shadow-xl transition overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="w-full h-64 overflow-hidden">
                    <img src="2.jpeg" alt="Briket Tempurung Kelapa" class="w-full h-full object-cover object-center hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <h4 class="text-2xl font-semibold mb-2 text-green-700">Briket Tempurung Kelapa</h4>
                    <p class="text-gray-600 mb-3">Briket premium dari tempurung kelapa dengan panas tinggi dan abu rendah, cocok untuk rumah tangga & industri kuliner.</p>
                    <a href="{{ route('kontak') }}" class="text-sm font-semibold text-green-600 hover:text-green-800">Pesan Sekarang &rarr;</a>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl shadow hover:shadow-xl transition overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                <div class="w-full h-64 overflow-hidden">
                    <img src="1.jpeg" alt="Briket Serbuk Kayu" class="w-full h-full object-cover object-center hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <h4 class="text-2xl font-semibold mb-2 text-green-700">Briket Serbuk Kayu</h4>
                    <p class="text-gray-600 mb-3">Briket hemat energi dari serbuk kayu kering, ideal untuk pemanas ruangan dan industri kecil.</p>
                    <a href="{{ route('kontak') }}" class="text-sm font-semibold text-green-600 hover:text-green-800">Pesan Sekarang &rarr;</a>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl shadow hover:shadow-xl transition overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                <div class="w-full h-64 overflow-hidden">
                    <img src="3.jpeg" alt="Briket Campuran Biomassa" class="w-full h-full object-cover object-center hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <h4 class="text-2xl font-semibold mb-2 text-green-700">Briket Campuran Biomassa</h4>
                    <p class="text-gray-600 mb-3">Briket multifungsi dengan durasi pembakaran panjang dan emisi karbon rendah.</p>
                    <a href="{{ route('kontak') }}" class="text-sm font-semibold text-green-600 hover:text-green-800">Pesan Sekarang &rarr;</a>
                </div>
            </div>

        </div>
    </section>
@endsection