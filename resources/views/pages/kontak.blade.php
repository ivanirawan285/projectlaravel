@extends('layouts.app')

@section('title', 'Hubungi Kami | Ivan Eco Briquette')

@section('content')
    <section id="contact" class="py-20 bg-green-700 text-white text-center px-6 min-h-screen flex items-center justify-center" data-aos="fade-up">
        <div class="w-full">
            <h3 class="text-4xl font-bold mb-6">Hubungi Kami</h3>
            <p class="mb-8 max-w-lg mx-auto text-gray-100 text-lg">
                Tertarik dengan produk kami atau ingin menjadi mitra bisnis?
                Silakan hubungi kami melalui formulir di bawah ini atau kontak langsung.
            </p>
            
            <div class="max-w-2xl mx-auto grid md:grid-cols-2 gap-8 text-left">
                
                {{-- Contact Info --}}
                <div class="bg-green-800 p-6 rounded-lg shadow-xl" data-aos="fade-right" data-aos-delay="100">
                    <h4 class="text-2xl font-semibold mb-4 border-b border-green-600 pb-2">Informasi Kontak</h4>
                    <p class="mb-3"><span class="font-bold">Email:</span> info@ivaneocbriquette.com</p>
                    <p class="mb-3"><span class="font-bold">Telepon:</span> +62 812-3456-7890</p>
                    <p class="mb-3"><span class="font-bold">Alamat:</span> Jl. Energi Terbarukan No. 10, Kota Hijau</p>
                </div>
                
                {{-- Contact Form --}}
                <form class="space-y-4 bg-white p-6 rounded-lg shadow-xl text-gray-800" data-aos="fade-left" data-aos-delay="200">
                    <h4 class="text-2xl font-semibold mb-4 text-green-700">Kirim Pesan</h4>
                    <input type="text" placeholder="Nama" class="w-full p-3 rounded border border-gray-300 focus:ring-green-500 focus:border-green-500" required>
                    <input type="email" placeholder="Email" class="w-full p-3 rounded border border-gray-300 focus:ring-green-500 focus:border-green-500" required>
                    <textarea placeholder="Pesan Anda..." class="w-full p-3 rounded border border-gray-300 focus:ring-green-500 focus:border-green-500" rows="4" required></textarea>
                    <button type="submit" class="bg-green-700 text-white px-6 py-2 rounded font-semibold hover:bg-green-800 transition w-full">Kirim Pesan</button>
                </form>
            </div>
            
        </div>
    </section>
@endsection