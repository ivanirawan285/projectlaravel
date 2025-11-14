@extends('layouts.app')

@section('title', 'Testimoni Pelanggan | Ivan Eco Briquette')

@section('content')
    <section id="testimonials" class="py-20 bg-white text-center px-6 min-h-screen">
        <h3 class="text-4xl font-bold text-green-700 mb-10" data-aos="fade-up">Apa Kata Pelanggan Kami</h3>
        <p class="text-lg text-gray-600 mb-12" data-aos="fade-up" data-aos-delay="100">Kepuasan Anda adalah prioritas kami. Simak ulasan jujur dari mitra dan pelanggan setia kami.</p>
        <div class="grid md:grid-cols-3 gap-8 container mx-auto">
            <div class="bg-gray-50 rounded-xl shadow p-8" data-aos="fade-up" data-aos-delay="100">
                <p class="text-xl text-gray-600 italic mb-4">"Kualitas briketnya luar biasa, panas stabil dan tahan lama. Sangat membantu bisnis kuliner saya!"</p>
                <h4 class="font-semibold text-xl text-green-700">– Budi Santoso</h4>
                <p class="text-md text-gray-500">Pemilik Warung Sate Makmur</p>
            </div>
            <div class="bg-gray-50 rounded-xl shadow p-8" data-aos="fade-up" data-aos-delay="200">
                <p class="text-xl text-gray-600 italic mb-4">"Kami beralih ke briket Ivan Eco Briquette karena lebih ramah lingkungan dan efisien biaya."</p>
                <h4 class="font-semibold text-xl text-green-700">– Siti Rahmawati</h4>
                <p class="text-md text-gray-500">Manajer Produksi, GreenCafé</p>
            </div>
            <div class="bg-gray-50 rounded-xl shadow p-8" data-aos="fade-up" data-aos-delay="300">
                <p class="text-xl text-gray-600 italic mb-4">"Pelayanannya cepat, harga bersaing, dan hasil pembakaran sangat bagus untuk industri kami."</p>
                <h4 class="font-semibold text-xl text-green-700">– Andi Pratama</h4>
                <p class="text-md text-gray-500">PT Energi Hijau Nusantara</p>
            </div>
        </div>
        <div class="mt-12" data-aos="fade-up">
            <a href="{{ route('kontak') }}" class="bg-green-700 text-white px-6 py-3 rounded-full font-semibold hover:bg-green-800 transition">Berikan Testimoni Anda</a>
        </div>
    </section>
@endsection