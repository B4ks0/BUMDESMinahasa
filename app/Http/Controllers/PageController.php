<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function profil()
    {
        $visiMisi = [
            'visi' => 'Menjadi lembaga ekonomi desa yang unggul dan mandiri, mampu mendorong pertumbuhan ekonomi lokal, meningkatkan kesejahteraan masyarakat, serta menjaga kelestarian lingkungan dan budaya Minahasa untuk generasi mendatang.',
            'misi' => [
                'Mengoptimalkan potensi sumber daya lokal dengan fokus pada pengembangan usaha pertanian, perikanan, pariwisata, dan energi terbarukan.',
                'Meningkatkan pendapatan dan kemandirian desa melalui diversifikasi usaha seperti simpan pinjam, pengolahan produk, dan e-commerce.',
                'Mendorong inovasi digital dan ramah lingkungan menggunakan teknologi untuk pemasaran produk dan memastikan usaha berkelanjutan.',
                'Memperkuat partisipasi dan pendidikan masyarakat melalui pelatihan kewirausahaan dan pemberdayaan perempuan.',
                'Berkolaborasi regional dan nasional dengan pemerintah dan BUMN untuk akses modal dan pasar.'
            ]
        ];

        $sejarah = [
            ['tahun' => 'Sebelum 2014', 'deskripsi' => 'Desa-desa mengelola usaha melalui koperasi tanpa regulasi khusus BUMDES.'],
            ['tahun' => '2014', 'deskripsi' => 'UU Desa 2014 mewajibkan setiap desa membentuk BUMDES sebagai badan hukum.'],
            ['tahun' => '2015', 'deskripsi' => 'BUMDES mulai dibentuk di desa percontohan. Sekitar 20 BUMDES telah terbentuk.'],
            ['tahun' => '2016', 'deskripsi' => 'Perkembangan pesat dengan dukungan Bank Indonesia. Jumlah BUMDES mencapai 50 unit.'],
            ['tahun' => '2017', 'deskripsi' => 'BUMDES berkontribusi pada peningkatan PADes sebesar 15-20%.'],
            ['tahun' => '2020', 'deskripsi' => 'Jumlah BUMDES meningkat menjadi 100 unit dengan fokus diversifikasi dan digital.'],
            ['tahun' => '2021', 'deskripsi' => 'BUMDES mendapat penghargaan nasional. Total aset mencapai Rp 50 miliar.'],
            ['tahun' => '2022-2024', 'deskripsi' => 'BUMDES terus berkembang dengan fokus keberlanjutan dan inovasi fintech.']
        ];

        return view('pages.profil', compact('visiMisi', 'sejarah'));
    }

    public function layanan()
    {
        $layananEkonomi = [
            [
                'nama' => 'Bangking (Layanan Keuangan Desa)',
                'deskripsi' => 'Menyediakan pinjaman modal usaha atau simpan pinjam dengan bunga ringan agar warga tidak bergantung pada rentenir.',
                'icon' => '💰'
            ],
            [
                'nama' => 'Renting (Persewaan)',
                'deskripsi' => 'Menyewakan traktor, pengilingan padi, gedung pertemuan, atau alat pesta untuk kebutuhan masyarakat.',
                'icon' => '🏗️'
            ],
            [
                'nama' => 'Trading (Perdagangan)',
                'deskripsi' => 'Membuka BUMDES Mart sebagai pusat penjualan produk UMKM lokal, kerajinan tangan, dan hasil pertanian.',
                'icon' => '🛍️'
            ],
            [
                'nama' => 'Produksi',
                'deskripsi' => 'Mengolah usaha berbasis potensi lokal seperti kerajinan bambu dan olahan kelapa.',
                'icon' => '🏭'
            ],
            [
                'nama' => 'Brokering (Perantara)',
                'deskripsi' => 'Bertindak sebagai penghubung antara produsen lokal dengan pasar yang lebih luas.',
                'icon' => '🤝'
            ]
        ];

        $layananSosial = [
            [
                'nama' => 'Serving (Bisnis Sosial)',
                'deskripsi' => 'Menyediakan air minum desa, listrik desa, atau lumbung pangan untuk ketahanan pangan masyarakat.',
                'icon' => '💧'
            ],
            [
                'nama' => 'Pemberdayaan Masyarakat',
                'deskripsi' => 'Pelatihan keterampilan seperti anyaman bambu dan pengelolaan hasil pertanian agar warga memiliki usaha sendiri.',
                'icon' => '👥'
            ],
            [
                'nama' => 'Penguatan Kelembagaan Desa',
                'deskripsi' => 'Membantu pengelolaan administrasi, transparansi keuangan, dan pelaporan usaha sesuai regulasi.',
                'icon' => '📋'
            ],
            [
                'nama' => 'Sarana Sosial',
                'deskripsi' => 'Menyediakan fasilitas desa seperti balai pertemuan dan dukungan kegiatan adat berbasis komunitas.',
                'icon' => '🏛️'
            ]
        ];

        return view('pages.layanan', compact('layananEkonomi', 'layananSosial'));
    }



    public function kontak()
    {
        return view('pages.kontak');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string|min:10'
        ]);

        // Simpan ke database atau kirim email
        // Untuk sekarang hanya menampilkan pesan sukses
        return back()->with('success', 'Pesan Anda telah diterima. Terima kasih telah menghubungi kami!');
    }
}
