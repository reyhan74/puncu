<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // ------------------------------------------------------------------
        // Settings (key-value)
        // ------------------------------------------------------------------
        $settings = [
            'site_name'          => 'Kecamatan Puncu',
            'site_tagline'       => 'Portal Informasi Kecamatan Puncu',
            'site_description'   => 'Portal informasi resmi wilayah Kecamatan Puncu, Kabupaten Kediri: profil, potensi wisata Jalur Laharpang, kopi lokal, layanan UMKM, dan kabar terbaru.',
            'hero_badge'         => 'Kabupaten Kediri, Jawa Timur',
            'address'            => 'Kecamatan Puncu, Kabupaten Kediri, Jawa Timur',
            'phone'              => '(0354) 000-000',
            'whatsapp'           => '6281234567890',
            'email'              => 'info@puncu.local',
            'hours'              => 'Senin – Jumat, 08.00 – 15.00 WIB',
            'map_query'          => 'Puncu, Kediri, East Java, Indonesia',
            'stat_jarak_kelud'   => '7',
            'stat_rw'            => '13',
            'stat_rt'            => '43',
            'stat_mdpl'          => '1731',
            'profil_sejarah_1'   => 'Wilayah Puncu terletak di Kecamatan Puncu, Kabupaten Kediri, tepatnya di kawasan perbukitan dan lereng barat Gunung Kelud. Nama "Puncu" berkaitan erat dengan kondisi geografisnya yang sejuk dan asri.',
            'profil_sejarah_2'   => 'Suasana pedesaan terasa kental—udara sejuk di musim kemarau, dingin saat musim hujan, serta dikelilingi area persawahan dan perkebunan warga.',
            'batas_utara'        => 'Desa Asmorobangun',
            'batas_selatan'      => 'Desa Kampungbaru',
            'batas_timur'        => 'Kebonrejo',
            'batas_barat'        => 'Perkebunan Mangli',
        ];
        foreach ($settings as $key => $value) {
            $exists = $this->db->table('settings')->where('key', $key)->countAllResults();
            if (! $exists) {
                $this->db->table('settings')->insert([
                    'key'        => $key,
                    'value'      => $value,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // ------------------------------------------------------------------
        // Admin user
        // ------------------------------------------------------------------
        $adminEmail    = env('admin.email') ?: 'admin@puncu.local';
        $adminPassword = env('admin.password') ?: 'PuncuAdmin#2026';
        if (! $this->db->table('users')->where('email', $adminEmail)->countAllResults()) {
            $this->db->table('users')->insert([
                'name'          => 'Administrator',
                'email'         => $adminEmail,
                'password_hash' => password_hash($adminPassword, PASSWORD_DEFAULT),
                'role'          => 'admin',
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }

        // ------------------------------------------------------------------
        // Perangkat
        // ------------------------------------------------------------------
        if (! $this->db->table('perangkat')->countAllResults()) {
            $perangkat = [
                ['jabatan' => 'Kepala Desa', 'tugas' => 'Penyelenggara pemerintahan, pembangunan, dan pembinaan kemasyarakatan.'],
                ['jabatan' => 'Sekretaris Desa', 'tugas' => 'Pimpinan sekretariat dan koordinator pengelolaan keuangan.'],
                ['jabatan' => 'Kepala Dusun', 'tugas' => 'Unsur pelaksana kewilayahan di tingkat dusun.'],
                ['jabatan' => 'Kasi Pemerintahan', 'tugas' => 'Menangani urusan administrasi pemerintahan.'],
                ['jabatan' => 'Kaur Umum', 'tugas' => 'Menangani ketatausahaan dan fasilitas umum.'],
                ['jabatan' => 'Kaur Pembangunan', 'tugas' => 'Perencanaan dan pelaksanaan pembangunan.'],
                ['jabatan' => 'Kaur Keuangan', 'tugas' => 'Pengelolaan administrasi keuangan.'],
                ['jabatan' => 'Kasi Kesra', 'tugas' => 'Menangani bidang kesejahteraan rakyat dan sosial.'],
                ['jabatan' => 'Pembantu Umum', 'tugas' => 'Mendukung kelancaran operasional harian kantor.'],
            ];
            foreach ($perangkat as $i => $row) {
                $row['urutan']     = $i + 1;
                $row['aktif']      = 1;
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $this->db->table('perangkat')->insert($row);
            }
        }

        // ------------------------------------------------------------------
        // Lembaga
        // ------------------------------------------------------------------
        if (! $this->db->table('lembaga')->countAllResults()) {
            $lembaga = [
                ['nama' => 'LPMD', 'icon' => 'bi-people-fill', 'deskripsi' => 'Lembaga Pemberdayaan Masyarakat Desa untuk pembangunan partisipatif.'],
                ['nama' => 'TP PKK', 'icon' => 'bi-house-heart-fill', 'deskripsi' => 'Tim Penggerak Pemberdayaan dan Kesejahteraan Keluarga.'],
                ['nama' => 'Karang Taruna', 'icon' => 'bi-stars', 'deskripsi' => 'Organisasi kepemudaan dalam kegiatan sosial, olahraga, dan ekonomi kreatif.'],
                ['nama' => 'Tim Siaga Bencana', 'icon' => 'bi-shield-fill-exclamation', 'deskripsi' => 'Relawan kewaspadaan dan penanganan cepat kebencanaan di lereng Kelud.'],
            ];
            foreach ($lembaga as $i => $row) {
                $row['urutan']     = $i + 1;
                $row['aktif']      = 1;
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $this->db->table('lembaga')->insert($row);
            }
        }

        // ------------------------------------------------------------------
        // Categories
        // ------------------------------------------------------------------
        $categories = [
            ['nama' => 'Kegiatan', 'slug' => 'kegiatan', 'warna' => 'success'],
            ['nama' => 'Informasi', 'slug' => 'informasi', 'warna' => 'primary'],
            ['nama' => 'Inovasi', 'slug' => 'inovasi', 'warna' => 'warning'],
            ['nama' => 'Wisata', 'slug' => 'wisata', 'warna' => 'info'],
            ['nama' => 'UMKM', 'slug' => 'umkm', 'warna' => 'secondary'],
        ];
        $catIds = [];
        foreach ($categories as $cat) {
            $row = $this->db->table('categories')->where('slug', $cat['slug'])->get()->getRowArray();
            if (! $row) {
                $cat['created_at'] = $now;
                $cat['updated_at'] = $now;
                $this->db->table('categories')->insert($cat);
                $id = $this->db->insertID();
            } else {
                $id = $row['id'];
            }
            $catIds[$cat['slug']] = $id;
        }

        // ------------------------------------------------------------------
        // Posts
        // ------------------------------------------------------------------
        if (! $this->db->table('posts')->countAllResults()) {
            $posts = [
                [
                    'category_id'  => $catIds['kegiatan'],
                    'slug'         => 'sedekah-bumi-dan-pesta-durian-lestari',
                    'title'        => 'Sedekah Bumi dan Pesta Durian Lestari',
                    'excerpt'      => 'Tradisi tahunan warga sebagai wujud syukur atas hasil bumi dan potensi durian lokal.',
                    'content'      => '<p>Warga Kecamatan Puncu kembali menggelar tradisi <strong>Sedekah Bumi</strong> yang dirangkai dengan Pesta Durian Lestari. Kegiatan ini menjadi bentuk syukur atas melimpahnya hasil bumi, terutama durian yang menjadi salah satu komoditas unggulan di lereng Gunung Kelud.</p><p>Rangkaian acara meliputi kirab hasil bumi, doa bersama, pertunjukan kesenian tradisional, serta pasar rakyat yang menjual hasil panen dan olahan warga. Pesta durian menjadi daya tarik tersendiri bagi pengunjung dari dalam maupun luar daerah.</p><p>Pemerintah kecamatan berharap tradisi ini terus dijaga sebagai identitas budaya sekaligus momentum mengangkat ekonomi kreatif dan agrowisata lokal.</p>',
                    'image'        => 'assets/img/berita-sedekah.jpg',
                    'published_at' => date('Y-m-d H:i:s', strtotime('-4 days')),
                ],
                [
                    'category_id'  => $catIds['informasi'],
                    'slug'         => 'pemasangan-peta-daerah-rawan-longsor',
                    'title'        => 'Pemasangan Peta Daerah Rawan Longsor',
                    'excerpt'      => 'Upaya mitigasi bencana di wilayah lereng untuk meningkatkan kesiapsiagaan warga.',
                    'content'      => '<p>Dalam rangka meningkatkan kesiapsiagaan menghadapi musim hujan, peta daerah rawan longsor dipasang di sejumlah titik strategis wilayah Kecamatan Puncu. Peta ini memuat informasi zona rawan, jalur evakuasi, dan lokasi titik kumpul.</p><p>Selain pemasangan peta, warga mendapat sosialisasi terkait tanda-tanda awal pergerakan tanah dan langkah cepat yang perlu dilakukan saat terjadi bencana. Kolaborasi antara perangkat desa, relawan Tim Siaga Bencana, dan masyarakat menjadi kunci pengurangan risiko.</p><p>Warga diimbau untuk selalu memantau informasi cuaca dan melaporkan kondisi lereng yang mencurigakan kepada perangkat desa terdekat.</p>',
                    'image'        => 'assets/img/berita-longsor.jpg',
                    'published_at' => date('Y-m-d H:i:s', strtotime('-8 days')),
                ],
                [
                    'category_id'  => $catIds['inovasi'],
                    'slug'         => 'bio-pestisida-kulit-durian',
                    'title'        => 'Bio Pestisida Kulit Durian, Inovasi Warga Lereng Kelud',
                    'excerpt'      => 'Pemanfaatan limbah kulit durian lokal menjadi pestisida ramah lingkungan.',
                    'content'      => '<p>Kelompok tani di Kecamatan Puncu mengembangkan inovasi <strong>bio pestisida</strong> berbahan dasar kulit durian. Limbah kulit durian yang selama ini hanya dibuang kini diolah menjadi cairan pengusir hama yang ramah lingkungan.</p><p>Proses pembuatannya cukup sederhana: kulit durian difermentasi dengan bahan organik lain, kemudian disaring dan diencerkan sebelum disemprotkan ke tanaman. Hasil uji coba menunjukkan penurunan serangan hama pada tanaman sayur dan kopi.</p><p>Inovasi ini tidak hanya mengurangi ketergantungan pada pestisida kimia, tetapi juga meningkatkan nilai tambah dari komoditas durian yang melimpah di wilayah Puncu.</p>',
                    'image'        => 'assets/img/berita-biopestisida.jpg',
                    'published_at' => date('Y-m-d H:i:s', strtotime('-12 days')),
                ],
            ];
            foreach ($posts as $post) {
                $post['status']     = 'published';
                $post['created_at'] = $now;
                $post['updated_at'] = $now;
                $this->db->table('posts')->insert($post);
            }
        }

        // ------------------------------------------------------------------
        // Wisata POS
        // ------------------------------------------------------------------
        if (! $this->db->table('wisata_pos')->countAllResults()) {
            $pos = [
                ['nama' => 'Basecamp Laharpang', 'estimasi' => 'Start', 'tipe' => 'start', 'deskripsi' => 'Area registrasi, parkir kendaraan, pengecekan alat, dan warung warga.'],
                ['nama' => 'Pos 1 (Hutan & Kebun)', 'estimasi' => '± 45–60 mnt', 'tipe' => 'pos', 'deskripsi' => 'Jalur awal yang landai dan teduh dikelilingi vegetasi lereng Kelud.'],
                ['nama' => 'Pos 2 & Area Camp', 'estimasi' => '± 1,5–2 jam', 'tipe' => 'pos', 'deskripsi' => 'Tanjakan mulai terasa, udara makin sejuk, cocok untuk istirahat atau camp.'],
                ['nama' => 'Puncak Gunung Kelud', 'estimasi' => 'Finish', 'tipe' => 'finish', 'deskripsi' => 'Pemandangan terbuka lanskap kawah Kelud dan hamparan awan saat cerah.'],
            ];
            foreach ($pos as $i => $row) {
                $row['urutan']     = $i + 1;
                $row['aktif']      = 1;
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $this->db->table('wisata_pos')->insert($row);
            }
        }

        // ------------------------------------------------------------------
        // Checklist
        // ------------------------------------------------------------------
        if (! $this->db->table('checklist_items')->countAllResults()) {
            $items = ['Sepatu trekking / outdoor', 'Jaket tahan angin', 'Senter / headlamp', 'Jas hujan / ponco', 'Air minum & logistik', 'Kantong sampah pribadi'];
            foreach ($items as $i => $label) {
                $this->db->table('checklist_items')->insert([
                    'label'      => $label,
                    'urutan'     => $i + 1,
                    'aktif'      => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // ------------------------------------------------------------------
        // Kopi
        // ------------------------------------------------------------------
        if (! $this->db->table('kopi_variants')->countAllResults()) {
            $kopi = [
                ['nama' => 'Robusta Lereng Kelud', 'olahan' => 'Bubuk Halus / Kasar', 'image' => 'assets/img/kopi-robusta.jpg', 'deskripsi' => 'Karakter rasa mantap dengan aroma cokelat tipis, cocok buat ngopi pagi atau santai sore.'],
                ['nama' => 'Arabika Puncu', 'olahan' => 'Biji Sangrai / Bubuk', 'image' => 'assets/img/kopi-arabika.jpg', 'deskripsi' => 'Aroma harum dengan sentuhan keasaman ringan dan segar, pas dinikmati tanpa gula.'],
                ['nama' => 'Paket Oleh-Oleh Puncu', 'olahan' => 'Kemasan Pouch 200gr', 'image' => 'assets/img/kopi-oleh.jpg', 'deskripsi' => 'Pilihan praktis untuk dibawa pulang setelah mendaki Gunung Kelud via Laharpang.'],
            ];
            foreach ($kopi as $i => $row) {
                $row['urutan']     = $i + 1;
                $row['aktif']      = 1;
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $this->db->table('kopi_variants')->insert($row);
            }
        }

        // ------------------------------------------------------------------
        // UMKM
        // ------------------------------------------------------------------
        if (! $this->db->table('umkm')->countAllResults()) {
            $umkm = [
                ['nama' => 'UMKM Anggrek', 'kategori' => 'Tanaman Hias', 'image' => 'assets/img/umkm-anggrek.jpg', 'deskripsi' => 'Budidaya bibit dan tanaman hias anggrek lokal yang dikembangkan warga untuk pasar lokal maupun luar kota.'],
                ['nama' => 'UMKM Lanang Rajut', 'kategori' => 'Kerajinan', 'image' => 'assets/img/umkm-rajut.jpg', 'deskripsi' => 'Kerajinan tangan produk rajut kreatif karya warga setempat yang bernilai jual tinggi.'],
            ];
            foreach ($umkm as $i => $row) {
                $row['urutan']     = $i + 1;
                $row['aktif']      = 1;
                $row['kontak']     = '';
                $row['alamat']     = '';
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $this->db->table('umkm')->insert($row);
            }
        }

        // ------------------------------------------------------------------
        // Fasilitas
        // ------------------------------------------------------------------
        if (! $this->db->table('fasilitas')->countAllResults()) {
            $fasilitas = [
                ['nama' => 'Fasilitas Pendidikan', 'icon' => 'bi-mortarboard-fill', 'deskripsi' => 'Akses pendidikan dasar hingga menengah untuk mendukung generasi muda di Kecamatan Puncu.'],
                ['nama' => 'Fasilitas Kesehatan', 'icon' => 'bi-hospital-fill', 'deskripsi' => 'Pelayanan kesehatan masyarakat melalui puskesmas, pustu, posyandu, dan tenaga kesehatan.'],
                ['nama' => 'Fasilitas Ibadah', 'icon' => 'bi-moon-stars-fill', 'deskripsi' => 'Sarana ibadah yang nyaman dan terawat di berbagai desa dan dusun untuk warga maupun pendatang.'],
            ];
            foreach ($fasilitas as $i => $row) {
                $row['urutan']     = $i + 1;
                $row['aktif']      = 1;
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $this->db->table('fasilitas')->insert($row);
            }
        }

        // ------------------------------------------------------------------
        // FAQ
        // ------------------------------------------------------------------
        if (! $this->db->table('faqs')->countAllResults()) {
            $faqs = [
                ['pertanyaan' => 'Apakah jalur pendakian Laharpang cocok untuk pemula?', 'jawaban' => 'Bagian awal jalur cukup landai dan rindang, lalu mulai menanjak saat mendekati pos atas. Tetap siapkan fisik dan perlengkapan standar pendakian.'],
                ['pertanyaan' => 'Di mana bisa membeli kopi lokal Kecamatan Puncu?', 'jawaban' => 'Kopi olahan warga dapat ditemui di warung sekitar basecamp maupun pelaku UMKM lokal dalam bentuk bubuk atau biji sangrai.'],
                ['pertanyaan' => 'Apakah tersedia area parkir di sekitar basecamp?', 'jawaban' => 'Ya, tersedia area parkir kendaraan bagi pendaki maupun wisatawan di sekitar titik awal pendakian.'],
            ];
            foreach ($faqs as $i => $row) {
                $row['urutan']     = $i + 1;
                $row['aktif']      = 1;
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $this->db->table('faqs')->insert($row);
            }
        }

        // ------------------------------------------------------------------
        // Gallery
        // ------------------------------------------------------------------
        if (! $this->db->table('gallery_items')->countAllResults()) {
            $gallery = [
                ['judul' => 'Hijau Hutan Lereng Kelud', 'image' => 'assets/img/gallery-forest.jpg', 'caption' => 'Vegetasi hutan yang rindang di lereng Gunung Kelud.', 'kategori' => 'Pemandangan'],
                ['judul' => 'Kabut Pagi di Lereng', 'image' => 'assets/img/gallery-fog.jpg', 'caption' => 'Kabut tipis menyelimuti perbukitan saat pagi hari.', 'kategori' => 'Pemandangan'],
                ['judul' => 'Hamparan Perbukitan Puncu', 'image' => 'assets/img/gallery-scenic.jpg', 'caption' => 'Lanskap perbukitan hijau khas Kecamatan Puncu.', 'kategori' => 'Pemandangan'],
                ['judul' => 'Jalur Pendakian Laharpang', 'image' => 'assets/img/gallery-trail.jpg', 'caption' => 'Awal jalur pendakian yang teduh dan landai.', 'kategori' => 'Jalur'],
                ['judul' => 'Panorama Puncak Kelud', 'image' => 'assets/img/hero-kelud.jpg', 'caption' => 'Pemandangan terbuka dari ketinggian menuju puncak.', 'kategori' => 'Jalur'],
                ['judul' => 'Secangkir Kopi Lereng Kelud', 'image' => 'assets/img/gallery-coffee.jpg', 'caption' => 'Kopi lokal yang diseduh hangat menemani suasana sejuk.', 'kategori' => 'Kopi'],
                ['judul' => 'Biji Kopi Arabika', 'image' => 'assets/img/kopi-arabika.jpg', 'caption' => 'Biji kopi pilihan hasil panen petani lokal.', 'kategori' => 'Kopi'],
                ['judul' => 'Produk Kreatif Warga', 'image' => 'assets/img/gallery-market.jpg', 'caption' => 'Hasil karya UMKM warga Kecamatan Puncu.', 'kategori' => 'UMKM'],
                ['judul' => 'Anggrek Lokal', 'image' => 'assets/img/umkm-anggrek.jpg', 'caption' => 'Budidaya anggrek oleh UMKM warga.', 'kategori' => 'UMKM'],
                ['judul' => 'Kerajinan Rajut', 'image' => 'assets/img/umkm-rajut.jpg', 'caption' => 'Produk rajut kreatif karya warga setempat.', 'kategori' => 'UMKM'],
            ];
            foreach ($gallery as $i => $row) {
                $row['urutan']     = $i + 1;
                $row['aktif']      = 1;
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $this->db->table('gallery_items')->insert($row);
            }
        }
    }
}
