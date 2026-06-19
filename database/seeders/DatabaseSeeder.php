<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin user ──────────────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@mbk-ventura.com'],
            [
                'name'     => 'Admin MBK',
                'email'    => 'admin@mbk-ventura.com',
                'password' => Hash::make('admin123'),
            ]
        );

        // ── Profil Perusahaan ────────────────────────────────────────────
        $profiles = [
            ['section' => 'Tentang Kami',  'title' => 'Tentang MBK Ventura', 'order' => 1,
             'content' => 'PT Mitra Bisnis Keluarga Ventura (MBK) adalah lembaga keuangan mikro yang diawasi oleh Otoritas Jasa Keuangan (OJK). Dengan menggunakan metodologi Grameen Bank, MBK memberikan modal kerja kepada perempuan berpenghasilan rendah untuk meningkatkan taraf hidup mereka.'],
            ['section' => 'Visi & Misi',   'title' => 'Visi MBK Ventura',    'order' => 2,
             'content' => 'Menjadi lembaga keuangan mikro terkemuka di Indonesia yang berkontribusi nyata dalam pemberdayaan perempuan dan pengentasan kemiskinan.'],
            ['section' => 'Visi & Misi',   'title' => 'Misi MBK Ventura',    'order' => 3,
             'content' => "1. Menyediakan modal kerja tanpa agunan kepada perempuan dari keluarga berpenghasilan rendah.\n2. Meningkatkan akses layanan keuangan formal (financial inclusion).\n3. Memberdayakan perempuan agar mandiri secara ekonomi."],
            ['section' => 'Sejarah',        'title' => 'Sejarah Singkat',     'order' => 4,
             'content' => 'MBK mulai beroperasi pada tahun 2003 dan kini telah melayani lebih dari 1,5 juta perempuan berpenghasilan rendah melalui lebih dari 700 cabang di Pulau Jawa dan Sumatera.'],
        ];

        foreach ($profiles as $p) {
            CompanyProfile::create($p);
        }

        // ── Produk / Layanan ─────────────────────────────────────────────
        $products = [
            ['name' => 'Modal Kerja Dasar', 'category' => 'Pembiayaan', 'plafon' => 'Rp 1 Juta – Rp 15 Juta',
             'jangka_waktu' => '12 – 18 Bulan', 'is_active' => true,
             'description' => 'Produk pembiayaan utama MBK berupa modal kerja tanpa agunan. Rata-rata pembiayaan sebesar Rp 4,2 juta dengan bagi hasil 20%. Ditujukan bagi perempuan berpenghasilan rendah yang ingin mengembangkan usaha.'],
            ['name' => 'Pembiayaan Top-Up', 'category' => 'Pembiayaan', 'plafon' => 'Menyesuaikan',
             'jangka_waktu' => 'Musiman', 'is_active' => true,
             'description' => 'Pembiayaan tambahan bersifat musiman untuk memenuhi kebutuhan modal pada periode tertentu, seperti Lebaran, musim panen, dan momen bisnis lainnya.'],
            ['name' => 'Pinjaman Darurat',  'category' => 'Pembiayaan', 'plafon' => 'Rp 500 Ribu – Rp 2 Juta',
             'jangka_waktu' => '3 – 12 Bulan', 'is_active' => true,
             'description' => 'Pembiayaan cepat untuk kebutuhan mendesak nasabah aktif MBK. Proses pencairan cepat dengan persyaratan yang mudah.'],
            ['name' => 'Perbaikan Tempat Usaha', 'category' => 'Pembiayaan', 'plafon' => 'Menyesuaikan',
             'jangka_waktu' => 'Menyesuaikan', 'is_active' => true,
             'description' => 'Pembiayaan tanpa agunan untuk renovasi tempat usaha nasabah, guna meningkatkan lingkungan kerja, kesehatan, dan produktivitas.'],
        ];

        foreach ($products as $p) {
            Product::create(array_merge($p, ['slug' => Str::slug($p['name'])]));
        }

        // ── Artikel ──────────────────────────────────────────────────────
        $articles = [
            ['title' => 'MBK Ventura Perluas Jangkauan ke Sumatera',
             'category' => 'Perusahaan', 'is_published' => true,
             'excerpt' => 'PT Mitra Bisnis Keluarga Ventura membuka cabang baru di Sumatera untuk melayani lebih banyak perempuan berpenghasilan rendah.',
             'content' => '<p>PT Mitra Bisnis Keluarga Ventura (MBK) terus memperluas jangkauan layanannya ke wilayah Sumatera. Langkah ini merupakan bagian dari strategi perusahaan untuk meningkatkan inklusi keuangan di Indonesia.</p><p>Dengan dibukanya cabang-cabang baru di Lampung dan Palembang, MBK kini dapat melayani lebih banyak perempuan yang membutuhkan akses modal kerja tanpa agunan.</p>',
             'published_at' => '2024-03-15'],
            ['title' => 'Program Pemberdayaan Perempuan MBK Raih Penghargaan',
             'category' => 'Penghargaan', 'is_published' => true,
             'excerpt' => 'Program pemberdayaan ekonomi perempuan MBK Ventura berhasil mendapatkan pengakuan dari OJK atas kontribusinya dalam inklusi keuangan.',
             'content' => '<p>Program pemberdayaan perempuan yang dijalankan MBK Ventura mendapat pengakuan dari Otoritas Jasa Keuangan (OJK). Penghargaan ini diberikan atas kontribusi MBK dalam meningkatkan inklusi keuangan di Indonesia.</p><p>Sejak berdiri tahun 2003, MBK telah melayani lebih dari 1,5 juta nasabah perempuan di seluruh Indonesia.</p>',
             'published_at' => '2024-02-10'],
            ['title' => 'Tips Mengelola Modal Usaha bagi Ibu Rumah Tangga',
             'category' => 'Tips & Edukasi', 'is_published' => true,
             'excerpt' => 'Lima tips praktis mengelola modal usaha agar usaha kecil rumahan semakin berkembang dan menguntungkan.',
             'content' => '<p>Bagi para ibu rumah tangga yang menjalankan usaha kecil, pengelolaan modal yang baik adalah kunci sukses. Berikut beberapa tips yang bisa diterapkan:</p><ol><li>Pisahkan keuangan pribadi dan usaha.</li><li>Catat setiap pemasukan dan pengeluaran.</li><li>Reinvestasikan sebagian keuntungan.</li><li>Manfaatkan pembiayaan produktif dari lembaga terpercaya.</li><li>Ikut komunitas usaha untuk berbagi pengalaman.</li></ol>',
             'published_at' => '2024-01-20'],
        ];

        $userId = User::where('email', 'admin@mbk-ventura.com')->value('id');
        foreach ($articles as $a) {
            Article::create(array_merge($a, [
                'user_id' => $userId,
                'slug'    => Str::slug($a['title']),
            ]));
        }

        // ── Galeri ───────────────────────────────────────────────────────
        $galleries = [
            ['title' => 'Kantor Pusat MBK Ventura',   'category' => 'Kantor'],
            ['title' => 'Kegiatan Lapangan Tim MBK',  'category' => 'Kegiatan'],
            ['title' => 'Rapat Kelompok Nasabah',     'category' => 'Kegiatan'],
            ['title' => 'Penyerahan Modal Nasabah',   'category' => 'Kegiatan'],
            ['title' => 'Pelatihan Wirausaha',         'category' => 'Edukasi'],
            ['title' => 'HUT MBK Ventura',             'category' => 'Event'],
        ];

        foreach ($galleries as $g) {
            Gallery::create(array_merge($g, ['image' => 'placeholder.jpg']));
        }
    }
}
