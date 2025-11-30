@extends('layout.app')

@section('title', 'Kontak - BUMDES Kabupaten Minahasa')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-b from-blue-50 to-white py-16 px-6 border-b border-gray-200">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Hubungi Kami</h1>
        <p class="text-lg text-gray-600">Kirimkan pertanyaan atau masukan Anda kepada BUMDES Kabupaten Minahasa</p>
    </div>
</section>

<!-- Contact Content -->
<section class="py-16 px-6">
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
            <!-- Contact Form -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Formulir Kontak</h2>
                
                @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <ul class="space-y-1">
                        @foreach($errors->all() as $error)
                        <li class="text-red-700">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 text-green-700">
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('kontak.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-900 mb-2">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap Anda" value="{{ old('nama') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent">
                        @error('nama') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-900 mb-2">Email</label>
                        <input type="email" id="email" name="email" required placeholder="Masukkan email Anda" value="{{ old('email') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent">
                        @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="subjek" class="block text-sm font-medium text-gray-900 mb-2">Subjek</label>
                        <input type="text" id="subjek" name="subjek" required placeholder="Masukkan subjek pesan" value="{{ old('subjek') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent">
                        @error('subjek') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="pesan" class="block text-sm font-medium text-gray-900 mb-2">Pesan</label>
                        <textarea id="pesan" name="pesan" rows="5" required placeholder="Masukkan pesan Anda di sini..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent">{{ old('pesan') }}</textarea>
                        @error('pesan') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition">Kirim Pesan</button>
                </form>
            </div>

            <!-- Contact Information -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Informasi Kontak</h2>

                <div class="space-y-6">
                    <div class="border-l-4 border-blue-600 pl-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">📍 Alamat</h3>
                        <p class="text-gray-600">Kabupaten Minahasa<br>Sulawesi Utara, Indonesia</p>
                    </div>

                    <div class="border-l-4 border-blue-600 pl-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">📞 Telepon</h3>
                        <p class="text-gray-600 mb-1">0852-4037-5259</p>
                        <p class="text-sm text-gray-500">Tersedia setiap hari kerja<br>Pukul 09:00 - 17:00 WITA</p>
                    </div>

                    <div class="border-l-4 border-blue-600 pl-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">📧 Email</h3>
                        <p class="text-gray-600 mb-1">info@bumdesminahasa.go.id</p>
                        <p class="text-sm text-gray-500">Respon dalam 24 jam kerja</p>
                    </div>

                    <div class="border-l-4 border-blue-600 pl-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">🕐 Jam Operasional</h3>
                        <p class="text-gray-600 text-sm">Senin - Jumat: 09:00 - 17:00 WITA<br>
                           Istirahat: 12:00 - 13:00 WITA<br>
                           Sabtu & Minggu: Tutup</p>
                    </div>

                    <div class="border-l-4 border-blue-600 pl-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">🌐 Ikuti Kami</h3>
                        <div class="flex gap-2">
                            <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition">Facebook</a>
                            <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition">Instagram</a>
                            <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition">Twitter</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Pertanyaan yang Sering Diajukan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-16">
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h4 class="font-bold text-gray-900 mb-3">Bagaimana cara menjadi anggota BUMDES?</h4>
                <p class="text-gray-600 text-sm">Anda dapat menjadi anggota BUMDES dengan mendaftar ke kantor BUMDES terdekat dengan membawa identitas diri dan memenuhi persyaratan yang berlaku.</p>
            </div>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h4 class="font-bold text-gray-900 mb-3">Berapa suku bunga layanan simpan pinjam?</h4>
                <p class="text-gray-600 text-sm">Suku bunga simpan pinjam BUMDES sangat kompetitif, berkisar antara 1-2% per bulan, lebih rendah dari layanan keuangan lainnya.</p>
            </div>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h4 class="font-bold text-gray-900 mb-3">Bagaimana cara membeli produk BUMDES?</h4>
                <p class="text-gray-600 text-sm">Anda dapat membeli produk BUMDES melalui BUMDES Mart terdekat atau dengan menghubungi kantor BUMDES untuk pemesanan dalam jumlah besar.</p>
            </div>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h4 class="font-bold text-gray-900 mb-3">Apakah ada jaminan kualitas produk?</h4>
                <p class="text-gray-600 text-sm">Ya, semua produk BUMDES telah melalui kontrol kualitas yang ketat dan memenuhi standar yang telah ditetapkan.</p>
            </div>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h4 class="font-bold text-gray-900 mb-3">Bagaimana transparansi keuangan BUMDES?</h4>
                <p class="text-gray-600 text-sm">Laporan keuangan BUMDES transparan dan dapat diakses oleh semua anggota serta masyarakat umum dengan koordinasi ke kantor BUMDES.</p>
            </div>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h4 class="font-bold text-gray-900 mb-3">Apakah ada program kemitraan untuk bisnis?</h4>
                <p class="text-gray-600 text-sm">Ya, BUMDES membuka peluang kemitraan strategis dengan BUMN dan sektor swasta. Hubungi kami untuk diskusi lebih lanjut.</p>
            </div>
        </div>

        <!-- Additional Support -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-8 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Butuh Bantuan Lebih Lanjut?</h2>
            <p class="text-gray-600 mb-6">Tim kami siap membantu Anda dengan berbagai pertanyaan dan kebutuhan terkait BUMDES Kabupaten Minahasa. Jangan ragu untuk menghubungi kami melalui salah satu saluran komunikasi yang tersedia.</p>
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="mailto:info@bumdesminahasa.go.id" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded transition">Kirim Email</a>
                <a href="tel:0852-4037-5259" class="border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-bold py-3 px-8 rounded transition">Hubungi Telepon</a>
            </div>
        </div>
    </div>
</section>
@endsection

