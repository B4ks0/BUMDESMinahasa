<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BUMDES Kabupaten Minahasa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @yield('extra-css')
</head>
<body class="bg-white text-gray-900 font-sans">
    <!-- Navigation -->
    <nav class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="navbar-brand">
                <h1 class="text-xl font-bold text-gray-900 tracking-tight">BUMDES Minahasa</h1>
                <p class="text-xs text-gray-500 uppercase tracking-widest mt-0.5">Badan Usaha Milik Desa</p>
            </div>
            <ul class="flex gap-8">
                <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600 font-medium text-sm transition {{ request()->routeIs('home') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}">Beranda</a></li>
                <li><a href="{{ route('profil') }}" class="text-gray-600 hover:text-blue-600 font-medium text-sm transition {{ request()->routeIs('profil') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}">Profil</a></li>
                <li><a href="{{ route('layanan') }}" class="text-gray-600 hover:text-blue-600 font-medium text-sm transition {{ request()->routeIs('layanan') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}">Layanan</a></li>
                <li><a href="{{ route('kontak') }}" class="text-gray-600 hover:text-blue-600 font-medium text-sm transition {{ request()->routeIs('kontak') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}">Kontak</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-16 border-t border-gray-800">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="font-bold text-lg mb-3">BUMDES Kabupaten Minahasa</h3>
                    <p class="text-gray-400 text-sm">Lembaga ekonomi desa yang unggul dan mandiri untuk pembangunan berkelanjutan.</p>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-3">Menu Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('profil') }}" class="text-gray-400 hover:text-white transition">Profil</a></li>
                        <li><a href="{{ route('layanan') }}" class="text-gray-400 hover:text-white transition">Layanan</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-3">Kontak</h3>
                    <p class="text-gray-400 text-sm mb-2">Email: info@bumdesminahasa.go.id</p>
                    <p class="text-gray-400 text-sm mb-2">Telepon: 0852-4037-5259</p>
                    <p class="text-gray-400 text-sm">Alamat: Kabupaten Minahasa, Sulawesi Utara</p>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-3">Ikuti Kami</h3>
                    <div class="flex gap-3">
                        <a href="#" class="bg-gray-800 hover:bg-blue-600 text-white px-3 py-2 rounded text-sm transition">Facebook</a>
                        <a href="#" class="bg-gray-800 hover:bg-blue-600 text-white px-3 py-2 rounded text-sm transition">Instagram</a>
                        <a href="#" class="bg-gray-800 hover:bg-blue-600 text-white px-3 py-2 rounded text-sm transition">Twitter</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; 2025 BUMDes Kabupaten Minahasa. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
    @yield('extra-js')
</body>
</html>
