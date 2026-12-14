<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profil;
use App\Models\Ekstrakurikuler;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Ahmad Surya Pratama',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        Profil::create([
    'judul_visi' => 'Mencetak Generasi Unggul, Kreatif & Berdaya Saing',
    'visi'       => 'Menjadi pusat pengembangan potensi non-akademik mahasiswa yang berintegritas, inovatif, serta mampu mengharumkan nama institusi di kancah nasional maupun internasional.',
    'misi'       => "Menyediakan wadah pembinaan bakat olahraga, seni, riset teknologi, dan kewirausahaan.\nMendorong jiwa kepemimpinan, kerja sama tim, dan tanggung jawab organisasi.\nMemfasilitasi keikutsertaan mahasiswa dalam kompetisi dan festival tingkat regional hingga nasional.",
]);

        $kegiatanList = [
            [
                'gambar'        => 'images/ekskul/gambar1.jpg',
                'nama_kegiatan' => 'UKM Bulutangkis & Atletik',
                'hari'          => 'Sabtu',
                'waktu'         => '08:00 - 11:00 WIB',
                'pembina'       => 'Drs. Hendra Wijaya, M.Pd.',
                'deskripsi'     => 'Wadah pengembangan bakat mahasiswa di bidang olahraga bulutangkis, teknik smash, footwork, serta persiapan turnamen POMNAS antar perguruan tinggi.',
            ],
            [
                'gambar'        => 'images/ekskul/gambar2.jpg',
                'nama_kegiatan' => 'UKM Robotika & Internet of Things',
                'hari'          => 'Rabu',
                'waktu'         => '15:30 - 18:00 WIB',
                'pembina'       => 'Afif Efendi, S.Kom., M.Kom.',
                'deskripsi'     => 'Komunitas riset dan perakitan mikrokontroler, otomasi berbasis IoT, serta pengembangan robot line follower dan drone untuk kompetisi teknologi nasional.',
            ],
            [
                'gambar'        => 'images/ekskul/gambar3.jpg',
                'nama_kegiatan' => 'UKM Paduan Suara Mahasiswa (PSM)',
                'hari'          => 'Kamis',
                'waktu'         => '16:00 - 18:30 WIB',
                'pembina'       => 'Ratna Sari Dewi, S.Sn., M.Sn.',
                'deskripsi'     => 'Melatih teknik vokal, harmonisasi suara, dan penampilan paduan suara untuk acara resmi wisuda kampus maupun festival paduan suara tingkat nasional.',
            ],
            [
                'gambar'        => 'images/ekskul/gambar4.jpg',
                'nama_kegiatan' => 'Mahasiswa Pecinta Alam (MAPALA)',
                'hari'          => 'Minggu',
                'waktu'         => '07:00 - 14:00 WIB',
                'pembina'       => 'Budi Santoso, S.T., M.T.',
                'deskripsi'     => 'Kegiatan kepencintaalaman meliputi navigasi darat, mountaineering, panjat tebing, konservasi lingkungan, serta tanggap darurat bencana alam.',
            ],
            [
                'gambar'        => 'images/ekskul/gambar5.jpg',
                'nama_kegiatan' => 'UKM Fotografi & Sinematografi',
                'hari'          => 'Jumat',
                'waktu'         => '15:00 - 17:30 WIB',
                'pembina'       => 'Dimas Prakoso, S.Ds., M.Ds.',
                'deskripsi'     => 'Eksplorasi teknik pencahayaan kamera, street photography, produksi film pendek, serta liputan dokumentasi visual berbagai acara kemahasiswaan.',
            ],
            [
                'gambar'        => 'images/ekskul/gambar6.jpg',
                'nama_kegiatan' => 'UKM Futsal & Sepak Bola',
                'hari'          => 'Selasa',
                'waktu'         => '18:30 - 21:00 WIB',
                'pembina'       => 'Rizky Ramadhan, S.Or., M.Pd.',
                'deskripsi'     => 'Program latihan fisik, taktik permainan tim, dan sparing rutin guna membentuk skuad inti kampus dalam liga futsal mahasiswa.',
            ],
            [
                'gambar'        => 'images/ekskul/gambar7.jpg',
                'nama_kegiatan' => 'Student English Debate & Club',
                'hari'          => 'Senin',
                'waktu'         => '15:30 - 17:30 WIB',
                'pembina'       => 'Nadia Putri Utami, S.S., M.Hum.',
                'deskripsi'     => 'Ruang praktik public speaking, debat bahasa Inggris sistem parlemen Asia-Inggris, serta persiapan kompetisi debat ilmiah antar universitas.',
            ],
            [
                'gambar'        => 'images/ekskul/gambar8.jpg',
                'nama_kegiatan' => 'UKM Seni Tari Tradisional & Modern',
                'hari'          => 'Rabu',
                'waktu'         => '16:00 - 18:30 WIB',
                'pembina'       => 'Sri Wahyuni, S.Pd., M.Sn.',
                'deskripsi'     => 'Pelestarian tari tradisional Nusantara sekaligus koreografi tari kontemporer sebagai pengisi pertunjukan seni dan duta budaya kampus.',
            ],
            [
                'gambar'        => 'images/ekskul/gambar9.jpg',
                'nama_kegiatan' => 'UKM Kewirausahaan & Inkubator Bisnis',
                'hari'          => 'Kamis',
                'waktu'         => '15:30 - 17:30 WIB',
                'pembina'       => 'Dr. H. Ahmad Fauzi, S.E., M.M.',
                'deskripsi'     => 'Pendampingan penyusunan business plan, digital marketing, branding produk mahasiswa, serta persiapan pendanaan program wirausaha merdeka.',
            ],
            [
                'gambar'        => 'images/ekskul/gambar10.jpg',
                'nama_kegiatan' => 'UKM E-Sports & Game Development',
                'hari'          => 'Jumat',
                'waktu'         => '19:00 - 21:30 WIB',
                'pembina'       => 'Fajar Nugroho, S.Kom., M.TI.',
                'deskripsi'     => 'Pembinaan atlet e-sports kampus dengan manajemen strategi tim yang sehat, sekaligus workshop desain aset dan pemrograman gim.',
            ],
        ];

        foreach ($kegiatanList as $item) {
            Ekstrakurikuler::create($item);
        }
    }
}