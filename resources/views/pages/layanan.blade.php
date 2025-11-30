@extends('layout.app')

@section('title', 'Layanan - BUMDES Kabupaten Minahasa')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-b from-blue-50 to-white py-16 px-6 border-b border-gray-200">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Layanan BUMDES</h1>
        <p class="text-lg text-gray-600">Berbagai layanan ekonomi dan sosial untuk pembangunan berkelanjutan desa</p>
    </div>
</section>

<!-- Services Content -->
<section class="py-16 px-6">
    <div class="max-w-6xl mx-auto">
        <!-- Economic Services -->
        <h2 class="text-3xl font-bold text-gray-900 mb-3">Layanan Ekonomi</h2>
        <p class="text-gray-600 mb-8">Layanan ekonomi yang dirancang untuk meningkatkan produktivitas dan kesejahteraan ekonomi masyarakat desa.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            @foreach($layananEkonomi as $layanan)
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <div class="text-4xl mb-3">{{ $layanan['icon'] }}</div>
                <h3 class="text-lg font-bold text-gray-900 mb-3">{{ $layanan['nama'] }}</h3>
                <p class="text-gray-600">{{ $layanan['deskripsi'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- Social Services -->
        <h2 class="text-3xl font-bold text-gray-900 mb-3">Layanan Sosial</h2>
        <p class="text-gray-600 mb-8">Layanan sosial yang fokus pada pemberdayaan masyarakat dan penyediaan kebutuhan dasar.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            @foreach($layananSosial as $layanan)
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                <div class="text-4xl mb-3">{{ $layanan['icon'] }}</div>
                <h3 class="text-lg font-bold text-gray-900 mb-3">{{ $layanan['nama'] }}</h3>
                <p class="text-gray-600">{{ $layanan['deskripsi'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- How to Access Services -->
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Cara Mengakses Layanan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
            <div class="text-center">
                <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 font-bold text-xl">1</div>
                <h4 class="font-bold text-gray-900 mb-2">Datang ke Kantor BUMDES</h4>
                <p class="text-gray-600 text-sm">Kunjungi kantor BUMDES terdekat di desa Anda dengan membawa persyaratan yang diperlukan.</p>
            </div>
            <div class="text-center">
                <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 font-bold text-xl">2</div>
                <h4 class="font-bold text-gray-900 mb-2">Konsultasi</h4>
                <p class="text-gray-600 text-sm">Konsultasikan kebutuhan Anda dengan staf BUMDES yang siap membantu.</p>
            </div>
            <div class="text-center">
                <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 font-bold text-xl">3</div>
                <h4 class="font-bold text-gray-900 mb-2">Proses Pendaftaran</h4>
                <p class="text-gray-600 text-sm">Isi formulir dan lengkapi dokumen yang diperlukan sesuai jenis layanan.</p>
            </div>
            <div class="text-center">
                <div class="bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center mx-auto mb-4 font-bold text-xl">4</div>
                <h4 class="font-bold text-gray-900 mb-2">Verifikasi dan Pencairan</h4>
                <p class="text-gray-600 text-sm">Menunggu verifikasi dari pengurus BUMDES untuk pencairan atau penyelesaian layanan.</p>
            </div>
        </div>

        <!-- Benefits -->
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Keuntungan Menggunakan Layanan BUMDES</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                <div class="text-2xl text-green-600 font-bold mb-2">✓</div>
                <h4 class="font-bold text-gray-900 mb-2">Bunga Rendah</h4>
                <p class="text-gray-600 text-sm">Suku bunga yang kompetitif untuk layanan keuangan desa.</p>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                <div class="text-2xl text-green-600 font-bold mb-2">✓</div>
                <h4 class="font-bold text-gray-900 mb-2">Proses Cepat</h4>
                <p class="text-gray-600 text-sm">Proses yang sederhana dan cepat tanpa birokrasi berbelit.</p>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                <div class="text-2xl text-green-600 font-bold mb-2">✓</div>
                <h4 class="font-bold text-gray-900 mb-2">Transparan</h4>
                <p class="text-gray-600 text-sm">Pengelolaan yang transparan dan dapat diakses oleh semua pihak.</p>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                <div class="text-2xl text-green-600 font-bold mb-2">✓</div>
                <h4 class="font-bold text-gray-900 mb-2">Lokal</h4>
                <p class="text-gray-600 text-sm">Layanan dari dan untuk masyarakat lokal yang saling mengenal.</p>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                <div class="text-2xl text-green-600 font-bold mb-2">✓</div>
                <h4 class="font-bold text-gray-900 mb-2">Berkelanjutan</h4>
                <p class="text-gray-600 text-sm">Hasil yang diharapkan adalah pembangunan desa yang berkelanjutan.</p>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                <div class="text-2xl text-green-600 font-bold mb-2">✓</div>
                <h4 class="font-bold text-gray-900 mb-2">Responsif</h4>
                <p class="text-gray-600 text-sm">Responsif terhadap kebutuhan dan dinamika masyarakat desa.</p>
            </div>
        </div>

        <!-- Requirements -->
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Persyaratan Umum</h2>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-8">
            <h4 class="font-bold text-lg text-gray-900 mb-4">Untuk Mengakses Layanan BUMDES, Anda Memerlukan:</h4>
            <ul class="space-y-2">
                <li class="flex items-start">
                    <span class="text-blue-600 font-bold mr-3">•</span>
                    <span class="text-gray-700">Fotokopi Kartu Tanda Penduduk (KTP)</span>
                </li>
                <li class="flex items-start">
                    <span class="text-blue-600 font-bold mr-3">•</span>
                    <span class="text-gray-700">Fotokopi Surat Nikah/Keluarga</span>
                </li>
                <li class="flex items-start">
                    <span class="text-blue-600 font-bold mr-3">•</span>
                    <span class="text-gray-700">Surat keterangan usaha dari desa (untuk layanan keuangan)</span>
                </li>
                <li class="flex items-start">
                    <span class="text-blue-600 font-bold mr-3">•</span>
                    <span class="text-gray-700">Riwayat usaha atau proposal usaha</span>
                </li>
                <li class="flex items-start">
                    <span class="text-blue-600 font-bold mr-3">•</span>
                    <span class="text-gray-700">Jaminan atau agunan (untuk layanan pinjaman)</span>
                </li>
                <li class="flex items-start">
                    <span class="text-blue-600 font-bold mr-3">•</span>
                    <span class="text-gray-700">Izin dari kepala keluarga/suami (untuk wanita yang menikah)</span>
                </li>
            </ul>
        </div>
    </div>
</section>
@endsection


