@extends('layouts.app')

@section('title', 'Tentang Kami | Ivan Eco Briquette')

@section('content')
    <section id="about" class="py-20 bg-gray-50 text-center px-6 min-h-screen" data-aos="fade-up">
        <h3 class="text-4xl font-bold text-green-700 mb-6">Tentang Kami</h3>
        <div class="max-w-4xl mx-auto">
            <p class="text-xl text-gray-700 mb-6">Inovasi Energi Bersih dari Limbah Organik</p>
            <p class="max-w-3xl mx-auto text-gray-600 leading-relaxed mb-8">
                <strong>Ivan Eco Briquette</strong> adalah bisnis yang berfokus pada produksi dan distribusi briket ramah lingkungan.
                Kami menggunakan bahan baku alami seperti serbuk kayu, tempurung kelapa, dan limbah biomassa untuk menciptakan sumber energi alternatif yang efisien dan berkelanjutan.
                Dengan visi untuk mengurangi ketergantungan terhadap bahan bakar fosil, kami menghadirkan produk yang ekonomis, bersih, dan aman bagi lingkungan.
            </p>
            <div class="grid md:grid-cols-3 gap-8 text-left mt-10">
                <div class="p-4 bg-white rounded-lg shadow-md" data-aos="zoom-in" data-aos-delay="100">
                    <h4 class="text-xl font-semibold text-green-600 mb-2">Visi</h4>
                    <p class="text-gray-600">Menjadi produsen briket biomassa terkemuka yang berkontribusi pada energi berkelanjutan di Indonesia.</p>
                </div>
                <div class="p-4 bg-white rounded-lg shadow-md" data-aos="zoom-in" data-aos-delay="200">
                    <h4 class="text-xl font-semibold text-green-600 mb-2">Misi</h4>
                    <p class="text-gray-600">Menyediakan produk briket berkualitas tinggi dengan harga terjangkau dan proses produksi ramah lingkungan.</p>
                </div>
                <div class="p-4 bg-white rounded-lg shadow-md" data-aos="zoom-in" data-aos-delay="300">
                    <h4 class="text-xl font-semibold text-green-600 mb-2">Filosofi</h4>
                    <p class="text-gray-600">Setiap limbah adalah potensi energi. Kami mengubah masalah lingkungan menjadi solusi ekonomi.</p>
                </div>
            </div>
        </div>
    </section>
@endsection