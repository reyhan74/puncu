# Portal Kecamatan Puncu

Portal informasi dan administrasi **Kecamatan Puncu, Kabupaten Kediri, Jawa Timur**. Aplikasi ini menyajikan profil wilayah, potensi wisata Jalur Laharpang, kopi lokal, UMKM, berita, galeri, serta dilengkapi panel admin CMS untuk mengelola seluruh konten.

- **Demo / Produksi:** <https://puncu.rhn.web.id>
- **Repository:** <https://github.com/reyhan74/puncu>

---

## Fitur

### Halaman Publik

- **Beranda** — hero, statistik wilayah, potensi unggulan, berita terbaru, galeri.
- **Profil** — sejarah, batas wilayah, perangkat desa, lembaga kemasyarakatan.
- **Wisata** — informasi Jalur Laharpang, titik pos (POS), checklist pendakian, fasilitas.
- **Kopi** — profil kopi lokal dan varian kopi.
- **UMKM** — direktori usaha mikro, kecil, dan menengah.
- **Berita** — daftar berita per kategori, pencarian, halaman detail artikel.
- **Kontak** — alamat, peta, WhatsApp, dan formulir kontak yang masuk ke panel admin.
- **Galeri** — dokumentasi kegiatan dan potensi wilayah (bagian di beranda).
- Desain responsif (mobile-first) dengan Bootstrap 5 dan dukungan SEO dasar.

### Panel Admin (`/admin`)

- Autentikasi admin berbasis session.
- Dashboard ringkasan statistik konten dan pesan.
- CRUD generik untuk 11 resource:

| Resource | Fungsi |
|---|---|
| Berita | Artikel, status terbit/draf, kategori, gambar |
| Kategori Berita | Pengelompokan berita dan warna label |
| Galeri | Foto kegiatan dengan judul, kategori, urutan |
| Perangkat Desa | Struktur dan tugas perangkat |
| Lembaga | Lembaga kemasyarakatan |
| Titik Wisata / POS | Titik jalur pendakian dan informasi pos |
| Checklist | Perlengkapan pendakian |
| Kopi | Varian dan deskripsi kopi lokal |
| UMKM | Data usaha warga |
| Fasilitas | Fasilitas umum dan wisata |
| FAQ | Pertanyaan yang sering diajukan |

- **Pengaturan Situs** — nama, tagline, deskripsi, kontak, alamat, statistik wilayah, sejarah, batas wilayah, peta, dan lainnya.
- **Pesan Kontak** — baca, tandai, dan hapus pesan dari formulir publik.
- **Akun** — ubah nama, email, dan password admin.
- Upload gambar divalidasi MIME dan ukuran (JPG/JPEG/PNG/WEBP, maksimal 4 MB).

---

## Teknologi

- **Framework:** CodeIgniter 4.7.7 (PHP)
- **Database:** MySQL / MariaDB
- **Frontend:** CI4 Views, Bootstrap 5.3 (CDN), Bootstrap Icons, Google Fonts, JavaScript vanilla
- **Tanpa build step Node.js** — aset CSS/JS berada langsung di `public/assets/`
- **Arsitektur CRUD generik** melalui `App\Libraries\AdminResources` dan `App\Controllers\Admin\Crud`

---

## Persyaratan

- PHP **8.2+** (disarankan 8.3 atau 8.5; produksi diuji di PHP 8.5)
- Ekstensi PHP: `intl`, `mbstring`, `mysqli`, `json`, `curl`, `fileinfo`, `openssl`
- `putenv()` **tidak** boleh dinonaktifkan di `disable_functions` (dibutuhkan CI4 untuk membaca `.env`)
- MySQL 5.7+ / MariaDB 10.4+ (diuji di MariaDB 10.11)
- Composer 2.x
- Web server Nginx/Apache dengan document root diarahkan ke folder `public/`

---

## Instalasi Lokal

```bash
git clone https://github.com/reyhan74/puncu.git
cd puncu

composer install
cp env .env
```

Sunting `.env` minimal seperti berikut:

```dotenv
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'
app.forceGlobalSecureRequests = false
app.appTimezone = 'Asia/Jakarta'

database.default.hostname = 127.0.0.1
database.default.database = portal_puncu
database.default.username = puncu_user
database.default.password = password_database_anda
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306

# Dipakai saat seeder membuat admin pertama
admin.email = admin@puncu.local
admin.password = GantiDenganPasswordKuat
```

Buat database, lalu jalankan migrasi dan seeder:

```bash
php spark migrate --all
php spark db:seed InitialSeeder
```

Beri izin tulis (Linux/macOS) jika diperlukan:

```bash
chmod -R 775 writable public/uploads
```

Jalankan server pengembangan:

```bash
php spark serve --port 8080
```

Buka <http://localhost:8080> dan panel admin di <http://localhost:8080/admin/login>.

> **Penting:** `.env` tidak ikut ke repository. Jangan pernah meng-commit kredensial database atau password admin.

---

## Akun Admin Awal

Admin pertama dibuat oleh `InitialSeeder` berdasarkan nilai `admin.email` dan `admin.password` di `.env`. Jika tidak diisi, fallback seeder adalah:

- Email: `admin@puncu.local`
- Password: `PuncuAdmin#2026`

Segera ganti password melalui menu **Admin → Akun** setelah login pertama.

---

## Route Penting

| URL | Keterangan |
|---|---|
| `/` | Beranda |
| `/profil`, `/wisata`, `/kopi`, `/umkm` | Halaman profil dan potensi |
| `/berita`, `/berita/{slug}` | Daftar dan detail berita |
| `/kontak` | Halaman & formulir kontak |
| `/admin/login` | Login admin |
| `/admin` | Dashboard admin |
| `/admin/{resource}` | CRUD: `posts`, `categories`, `gallery`, `perangkat`, `lembaga`, `wisata_pos`, `checklist`, `kopi`, `umkm`, `fasilitas`, `faq` |
| `/admin/pengaturan` | Pengaturan situs |
| `/admin/pesan` | Pesan kontak |
| `/admin/akun` | Pengaturan akun admin |

---

## Struktur Folder Penting

```text
app/
├── Config/               Konfigurasi CI4 (App, Routes, Database, dll.)
├── Controllers/
│   ├── Home.php          Beranda, profil, wisata, kopi, umkm
│   ├── Berita.php        Daftar & detail berita
│   ├── Kontak.php        Formulir kontak
│   └── Admin/            Auth, Dashboard, Crud, Settings, Messages, Account
├── Database/
│   ├── Migrations/       Skema database
│   └── Seeds/            InitialSeeder (settings, admin, konten awal)
├── Helpers/portal_helper.php  setting(), portal_media(), tanggal_id(), dll.
├── Libraries/AdminResources.php  Definisi field & validasi CRUD admin
├── Models/               14 model CI4
└── Views/
    ├── pages/            Halaman publik (home, profil, wisata, kopi, umkm, berita, kontak)
    └── admin/            Layout dan view panel admin
public/
├── index.php             Front controller
├── assets/               CSS, JS, gambar statis
└── uploads/              Media hasil upload admin (git-ignored)
writable/                 Cache, log, session (git-ignored)
```

---

## Deployment di aaPanel / Nginx

1. Clone repository ke direktori situs, misalnya `/www/wwwroot/puncu.rhn.web.id`.
2. Jalankan `composer install --no-dev --optimize-autoloader`.
3. Arahkan **document root** situs ke folder `public/`.
4. Gunakan PHP 8.3+ dengan ekstensi `intl`, `mbstring`, `mysqli`, `fileinfo`, `curl`, dan pastikan `putenv` tidak dinonaktifkan.
5. Tambahkan rewrite CI4 di Nginx:

   ```nginx
   location / {
       try_files $uri $uri/ /index.php?$query_string;
   }
   ```

6. Buat `.env` produksi:

   ```dotenv
   CI_ENVIRONMENT = production
   app.baseURL = 'https://domain-anda/'
   app.forceGlobalSecureRequests = false
   app.appTimezone = 'Asia/Jakarta'
   ```

   Ikuti konfigurasi database dan admin seperti pada bagian instalasi.

7. Beri permission yang benar:

   ```bash
   chown -R www:www /www/wwwroot/puncu.rhn.web.id
   chmod -R 775 writable public/uploads
   ```

8. Jalankan migrasi & seeder:

   ```bash
   php spark migrate --all
   php spark db:seed InitialSeeder
   ```

9. Pastikan file sensitif seperti `.env` diblokir web server (document root di `public/` sudah mencegah akses langsung ke root proyek).

### Backup

Data utama tersimpan di database MySQL/MariaDB dan folder `public/uploads/`. Backup keduanya secara berkala.

---

## Lisensi

Proyek ini menggunakan lisensi MIT. Lihat file [LICENSE](LICENSE) untuk detail.
