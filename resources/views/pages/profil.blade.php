@extends('layout.app')

@section('title', 'Profil - BUMDES Kabupaten Minahasa')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-b from-blue-50 to-white py-16 px-6 border-b border-gray-200">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Profil BUMDES Kabupaten Minahasa</h1>
        <p class="text-lg text-gray-600">Informasi lengkap tentang sejarah, visi, misi, dan organisasi BUMDES</p>
    </div>
</section>

<!-- Content -->
<section class="py-16 px-6">
    <div class="max-w-6xl mx-auto">
        <!-- Vision & Mission -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
            <div class="bg-blue-50 border-l-4 border-blue-600 p-8 rounded">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Visi</h2>
                <p class="text-gray-700 leading-relaxed">{{ $visiMisi['visi'] }}</p>
            </div>
            <div class="bg-gray-50 border-l-4 border-gray-600 p-8 rounded">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Misi</h2>
                <ul class="space-y-3">
                    @foreach($visiMisi['misi'] as $item)
                    <li class="flex items-start">
                        <span class="text-blue-600 font-bold mr-3">•</span>
                        <span class="text-gray-700">{{ $item }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- History Section -->
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Sejarah BUMDES Kabupaten Minahasa</h2>
        <div class="space-y-4 mb-16">
            @foreach($sejarah as $tahap)
            <div class="flex gap-6">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center h-12 w-12 rounded-full bg-blue-600 text-white font-bold">{{ $tahap['tahun'] }}</div>
                </div>
                <div class="pt-1">
                    <p class="text-gray-700">{{ $tahap['deskripsi'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Legal & General Info -->
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Informasi Umum</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-16">
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-bold text-gray-900 mb-3">📋 Dasar Hukum</h3>
                <p class="text-gray-600">Perda Kabupaten Minahasa No. 4 Tahun 2011 mengatur pembentukan dan pengelolaan BUMDES sesuai dengan UU Desa 2014.</p>
            </div>
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-bold text-gray-900 mb-3">🎯 Tujuan</h3>
                <p class="text-gray-600">Memanfaatkan potensi desa untuk usaha lokal, meningkatkan perekonomian pedesaan, dan mendukung pendapatan asli desa (PADesa).</p>
            </div>
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-bold text-gray-900 mb-3">💼 Kegiatan</h3>
                <p class="text-gray-600">BUMDES menjalankan berbagai usaha seperti simpan-pinjam, pengelolaan aset desa, pengolahan hasil pertanian, dan pariwisata.</p>
            </div>
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <h3 class="text-lg font-bold text-gray-900 mb-3">📈 Dampak Ekonomi</h3>
                <p class="text-gray-600">Pengelolaan BUMDES menunjukkan pengaruh positif terhadap pembangunan ekonomi desa dan peningkatan kesejahteraan masyarakat.</p>
            </div>
        </div>

        <!-- Challenges -->
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Tantangan dan Peluang</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
            <div class="bg-red-50 border-l-4 border-red-600 p-8 rounded">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Tantangan</h3>
                <ul class="space-y-2">
                    <li class="flex items-start">
                        <span class="text-red-600 font-bold mr-3">✗</span>
                        <span class="text-gray-700">Keterbatasan sarana dan prasarana</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-red-600 font-bold mr-3">✗</span>
                        <span class="text-gray-700">Keterbatasan sumber daya manusia terampil</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-red-600 font-bold mr-3">✗</span>
                        <span class="text-gray-700">Model pendanaan yang terbatas</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-red-600 font-bold mr-3">✗</span>
                        <span class="text-gray-700">Akses pasar yang masih terbatas</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-red-600 font-bold mr-3">✗</span>
                        <span class="text-gray-700">Penguatan tata kelola kelembagaan</span>
                    </li>
                </ul>
            </div>
            <div class="bg-green-50 border-l-4 border-green-600 p-8 rounded">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Peluang</h3>
                <ul class="space-y-2">
                    <li class="flex items-start">
                        <span class="text-green-600 font-bold mr-3">✓</span>
                        <span class="text-gray-700">Dukungan pemerintah pusat dan daerah</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-green-600 font-bold mr-3">✓</span>
                        <span class="text-gray-700">Perkembangan teknologi digital dan e-commerce</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-green-600 font-bold mr-3">✓</span>
                        <span class="text-gray-700">Peningkatan kesadaran masyarakat tentang BUMDES</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-green-600 font-bold mr-3">✓</span>
                        <span class="text-gray-700">Kolaborasi dengan sektor swasta dan BUMN</span>
                    </li>
                    <li class="flex items-start">
                        <span class="text-green-600 font-bold mr-3">✓</span>
                        <span class="text-gray-700">Akses pasar global melalui platform digital</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Organization Structure -->
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Struktur Organisasi</h2>
        <div class="mb-8">
            <p class="text-gray-700 mb-8">Setiap BUMDES memiliki struktur organisasi yang terdiri dari:</p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                    <h4 class="font-bold text-gray-900 mb-2">Rapat Anggota</h4>
                    <p class="text-sm text-gray-600">Pengambil keputusan tertinggi</p>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                    <h4 class="font-bold text-gray-900 mb-2">Pengurus</h4>
                    <p class="text-sm text-gray-600">Pengelola operasional BUMDES</p>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                    <h4 class="font-bold text-gray-900 mb-2">Pengawas</h4>
                    <p class="text-sm text-gray-600">Pengawas kinerja dan keuangan</p>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                    <h4 class="font-bold text-gray-900 mb-2">Unit Usaha</h4>
                    <p class="text-sm text-gray-600">Divisi usaha spesifik</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection