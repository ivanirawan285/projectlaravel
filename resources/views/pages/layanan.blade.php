@extends('layouts.app')

@section('title', 'Layanan Kami | Ivan Eco Briquette')

@section('content')
    <section id="services" class="py-20 bg-gray-50 text-center px-6 min-h-screen">
        <h3 class="text-4xl font-bold text-green-700 mb-12" data-aos="fade-up">Layanan Kami</h3>
        <p class="text-lg text-gray-600 mb-12" data-aos="fade-up" data-aos-delay="100">Kami tidak hanya menjual produk, tetapi juga menawarkan solusi dan kemitraan.</p>
        <div class="grid md:grid-cols-3 gap-10 container mx-auto">
            <div class="p-8 bg-white rounded-xl shadow hover:shadow-lg transition" data-aos="zoom-in" data-aos-delay="100">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135706.png" alt="Icon Distribusi" class="w-16 mx-auto mb-4">
                <h4 class="text-xl font-semibold mb-3 text-green-700">Distribusi Briket</h4>
                <p class="text-gray-600">Pengiriman cepat dan aman ke seluruh Indonesia dengan kualitas terjamin untuk skala kecil maupun besar.</p>
            </div>
            <div class="p-8 bg-white rounded-xl shadow hover:shadow-lg transition" data-aos="zoom-in" data-aos-delay="200">
                <img src="https://cdn-icons-png.flaticon.com/512/2910/2910768.png" alt="Icon Kerjasama" class="w-16 mx-auto mb-4">
                <h4 class="text-xl font-semibold mb-3 text-green-700">Kerjasama Industri</h4>
                <p class="text-gray-600">Kami membuka peluang kerja sama suplai jangka panjang dengan pabrik, restoran, dan UMKM di berbagai sektor.</p>
            </div>
            <div class="p-8 bg-white rounded-xl shadow hover:shadow-lg transition" data-aos="zoom-in" data-aos-delay="300">
                <img src="https://cdn-icons-png.flaticon.com/512/3039/3039436.png" alt="Icon Pelatihan" class="w-16 mx-auto mb-4">
                <h4 class="text-xl font-semibold mb-3 text-green-700">Pelatihan Produksi</h4>
                <p class="text-gray-600">Pelatihan komprehensif pembuatan briket bagi masyarakat yang ingin berwirausaha di bidang energi biomassa.</p>
            </div>
        </div>
    </section>
@endsection