@extends('layout.app')

@section('title', 'Beranda - BUMDES Kabupaten Minahasa')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-b from-blue-50 to-white py-20 px-6">
    <div class="max-w-6xl mx-auto text-center">
        <h1 class="text-5xl font-bold text-gray-900 mb-4">Selamat Datang di BUMDES Kabupaten Minahasa</h1>
        <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">Badan Usaha Milik Desa yang unggul dan mandiri untuk pertumbuhan ekonomi lokal</p>
        <div class="flex gap-4 justify-center flex-wrap">
            <a href="{{ route('profil') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded transition">Pelajari Selengkapnya</a>
            <a href="{{ route('kontak') }}" class="border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-bold py-3 px-8 rounded transition">Hubungi Kami</a>
        </div>
    </div>
</section>

<!-- About BUMDES Section -->
<section class="py-16 px-6">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl font-bold text-gray-900 mb-4 text-center">Tentang BUMDES</h2>
        <p class="text-lg text-gray-600 text-center max-w-3xl mx-auto mb-12">Website Profil BUMDES Kabupaten Minahasa dirancang untuk menyediakan informasi lengkap mengenai Badan Usaha Milik Desa (BUMDES) yang ada di Kabupaten Minahasa.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <div class="text-4xl mb-4">📋</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Profil Lengkap</h3>
                <p class="text-gray-600">Informasi menyeluruh tentang sejarah, visi, misi, dan struktur organisasi BUMDES Minahasa.</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <div class="text-4xl mb-4">🛍️</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Layanan Terpadu</h3>
                <p class="text-gray-600">Berbagai layanan ekonomi dan sosial untuk mendukung pembangunan berkelanjutan desa.</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <div class="text-4xl mb-4">🏭</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Produk Unggulan</h3>
                <p class="text-gray-600">Produk-produk lokal berkualitas dari hasil usaha BUMDES di seluruh Kabupaten Minahasa.</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <div class="text-4xl mb-4">💼</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Kemitraan</h3>
                <p class="text-gray-600">Kolaborasi dengan pemerintah, BUMN, dan organisasi lainnya untuk kesuksesan bersama.</p>
            </div>
        </div>
    </div>
</section>

<!-- Key Numbers Section -->
<section class="bg-gray-50 py-16 px-6">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl font-bold text-gray-900 mb-12 text-center">Pencapaian BUMDES Minahasa</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg p-8 text-center border border-gray-200">
                <h3 class="text-4xl font-bold text-blue-600 mb-2">120+</h3>
                <p class="text-gray-600 font-medium">Unit BUMDES Aktif</p>
            </div>
            <div class="bg-white rounded-lg p-8 text-center border border-gray-200">
                <h3 class="text-4xl font-bold text-blue-600 mb-2">Rp 200 Miliar</h3>
                <p class="text-gray-600 font-medium">Total Aset BUMDES</p>
            </div>
            <div class="bg-white rounded-lg p-8 text-center border border-gray-200">
                <h3 class="text-4xl font-bold text-blue-600 mb-2">Ribuan</h3>
                <p class="text-gray-600 font-medium">Lapangan Kerja Tercipta</p>
            </div>
            <div class="bg-white rounded-lg p-8 text-center border border-gray-200">
                <h3 class="text-4xl font-bold text-blue-600 mb-2">15-20%</h3>
                <p class="text-gray-600 font-medium">Peningkatan PADes</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview -->
<section class="py-16 px-6">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl font-bold text-gray-900 mb-12 text-center">Jenis Layanan Kami</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                <div class="text-4xl mb-3">💰</div>
                <h4 class="font-bold text-gray-900 mb-2">Keuangan Desa</h4>
                <p class="text-gray-600 text-sm">Simpan pinjam dengan bunga ringan</p>
            </div>
            <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                <div class="text-4xl mb-3">🏗️</div>
                <h4 class="font-bold text-gray-900 mb-2">Persewaan</h4>
                <p class="text-gray-600 text-sm">Alat dan sarana untuk masyarakat</p>
            </div>
            <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                <div class="text-4xl mb-3">🛍️</div>
                <h4 class="font-bold text-gray-900 mb-2">Perdagangan</h4>
                <p class="text-gray-600 text-sm">BUMDES Mart untuk produk lokal</p>
            </div>
            <div class="bg-blue-50 rounded-lg p-6 border border-blue-200">
                <div class="text-4xl mb-3">👥</div>
                <h4 class="font-bold text-gray-900 mb-2">Pemberdayaan</h4>
                <p class="text-gray-600 text-sm">Pelatihan keterampilan masyarakat</p>
            </div>
        </div>
        <div class="text-center">
            <a href="{{ route('layanan') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded transition">Lihat Semua Layanan</a>
        </div>
    </div>
</section>

<!-- Products Preview -->
<section class="bg-gray-50 py-16 px-6">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-4xl font-bold text-gray-900 mb-12 text-center">Produk Unggulan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg p-6 text-center border border-gray-200 hover:shadow-lg transition">
                <div class="text-4xl mb-3">🐷</div>
                <h4 class="font-bold text-gray-900 mb-2">Ternak Babi</h4>
                <p class="text-gray-600 text-sm">Rp 55.000 - 65.000/kg</p>
            </div>
            <div class="bg-white rounded-lg p-6 text-center border border-gray-200 hover:shadow-lg transition">
                <div class="text-4xl mb-3">☕</div>
                <h4 class="font-bold text-gray-900 mb-2">Kopi Minahasa</h4>
                <p class="text-gray-600 text-sm">Premium Quality</p>
            </div>
            <div class="bg-white rounded-lg p-6 text-center border border-gray-200 hover:shadow-lg transition">
                <div class="text-4xl mb-3">🌿</div>
                <h4 class="font-bold text-gray-900 mb-2">Cengkeh</h4>
                <p class="text-gray-600 text-sm">Komoditas Unggulan</p>
            </div>
            <div class="bg-white rounded-lg p-6 text-center border border-gray-200 hover:shadow-lg transition">
                <div class="text-4xl mb-3">🧺</div>
                <h4 class="font-bold text-gray-900 mb-2">Kerajinan Tangan</h4>
                <p class="text-gray-600 text-sm">Rp 18.000 - 40.000</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-blue-600 text-white py-16 px-6">
    <div class="max-w-6xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-4">Ingin Mengetahui Lebih Lanjut?</h2>
        <p class="text-xl mb-8 opacity-90">Hubungi kami untuk informasi lengkap tentang BUMDES Kabupaten Minahasa atau untuk kerjasama.</p>
        <a href="{{ route('kontak') }}" class="bg-white text-blue-600 hover:bg-gray-100 font-bold py-3 px-10 rounded transition text-lg">Hubungi Kami Sekarang</a>
    </div>
</section>
@endsection
