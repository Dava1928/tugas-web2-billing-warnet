# NETZONE BILLING — Arena Telemetry & Internet Cafe Management System

**Projek Akhir Pemrograman Web 2 — S1 Teknik Informatika, Universitas Pamulang**

> [!NOTE]
> ## 🧠 Arsitektur Pengembang & Transparansi Asisten AI
> Seluruh konsep sistem, analisis kebutuhan operasional warnet, perancangan alur bisnis, desain skema basis data, serta visi antarmuka pada proyek **NETZONE BILLING** merupakan hasil pemikiran dan rancangan penuh dari pengembang utama. Dalam proses pengerjaannya, perangkat Kecerdasan Buatan (**GitHub Copilot di VS Code**, **Antigravity**, dan **Google Gemini**) dimanfaatkan secara terukur sebagai **asisten teknis** untuk mempercepat penulisan sintaks, *debugging*, dan penyusunan dokumentasi.
>
> Berikut adalah pembagian peran secara rinci antara keputusan arsitektural pengembang dan bantuan masing-masing asisten AI:
>
> | Aspek Pengembangan | Keputusan & Rancangan Pengembang (*Lead Architect*) | Bantuan Perangkat AI sebagai *Assistant* |
> | :--- | :--- | :--- |
> | **Konsep & Logika Bisnis** | Merumuskan masalah utama operasional warnet, menetapkan aturan diferensiasi tarif (*Reguler* vs *Member*), skema *Open Billing* vs *Paket*, serta integrasi tagihan kantin F&B ke sesi aktif. | **Google Gemini:** Menjadi rekan diskusi (*sparring partner*) untuk memvalidasi *edge cases* perhitungan durasi dan skenario transaksi. |
> | **Perancangan Basis Data** | Menentukan struktur 7 tabel relasional (`billing_warnet`), kardinalitas antar-entitas, serta aturan *constraint* data. | **Google Gemini & Antigravity:** Membantu penulisan sintaks *migration* Laravel dan penyusunan *idempotent seeder* agar data demo konsisten saat diuji. |
> | **Pengembangan *Backend*** | Merancang arsitektur MVC, pembagian *middleware* 3 *role* (`Admin`, `Operator`, `Member`), serta alur *controller* dari login hingga *checkout*. | **GitHub Copilot (VS Code) & Antigravity:** Membantu *inline autocomplete* kode PHP/Laravel, serta referensi implementasi transaksi atomik (`DB::transaction` & `lockForUpdate`) untuk mencegah selisih stok F&B. |
> | **Desain Antarmuka (*UI/UX*)** | Menentukan konsep visual *Arena Telemetry* (tema gelap untuk kenyamanan layar kasir), tata letak *Floor Map*, dan struktur informasi pada struk maupun laporan. | **GitHub Copilot (VS Code) & Antigravity:** Mempercepat penulisan kelas utilitas **Bootstrap 5.3.3**, aturan `@media print` agar hemat tinta saat dicetak, serta skrip *Vanilla JS* untuk pembaruan argometer *real-time*. |
> | **Pengujian & Dokumentasi** | Melakukan seluruh uji coba skenario transaksi secara lokal, memastikan keamanan repositori GitHub, dan menyusun alur demonstrasi aplikasi. | **Antigravity & Google Gemini:** Membantu analisis pesan galat (*debugging*), pembersihan file pengembangan, serta perapian struktur dokumen `README.md` dan laporan akhir. |
>
> **Pernyataan Kepemilikan & Penguasaan Kode:**  
> Setiap baris kode dan struktur basis data dalam repositori ini berada di bawah kendali penuh pengembang. Seluruh saran teknis dari **GitHub Copilot**, **Antigravity**, maupun **Google Gemini** telah dikurasi, disesuaikan dengan arsitektur aplikasi, diuji secara menyeluruh, dan dikuasai sepenuhnya oleh pengembang untuk dipertanggungjawabkan dalam sesi demonstrasi proyek.

---

[![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap 5.3.3](https://img.shields.io/badge/Bootstrap-5.3.3-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![Vanilla JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?logo=javascript&logoColor=111111)](https://developer.mozilla.org/docs/Web/JavaScript)

## 1. Nama Aplikasi

**NETZONE BILLING — Arena Telemetry & Internet Cafe Management System**

Projek Akhir Pemrograman Web 2 — S1 Teknik Informatika, Universitas Pamulang.

## 2. Deskripsi Aplikasi & Fitur per Role

NETZONE BILLING menyelesaikan masalah operasional warnet yang biasanya tersebar antara pencatatan unit, penghitungan durasi dan tarif secara manual, transaksi kantin, serta rekap pendapatan. Aplikasi berbasis Laravel 12 ini menggabungkan seluruh alur tersebut dalam satu sistem kasir dan telemetri yang responsif.

Fitur inti mencakup **Arena Floor Map** untuk status unit PC, argometer billing real-time, diferensiasi tarif Member dan Non-Member, pengelolaan stok F&B secara atomik, struk dual-mode yang aman dicetak, serta laporan pendapatan dan audit transaksi.

### Arsitektur dan keunggulan teknis

- **NETZONE OS (Obsidian Telemetry):** sistem desain bertema arena esports dengan hierarki permukaan, indikator status, dan tampilan data yang mudah dipindai operator.
- **Zero Inline CSS:** presentasi terpusat di `public/css/netzone-theme.css`; Blade tidak memuat atribut `style` atau tag `<style>`.
- **100% Decoupled Vanilla JS:** interaksi sisi klien dipisahkan ke berkas JavaScript dan ditautkan melalui `id` serta atribut `data-*`.
- **Transaksi atomik:** mulai sesi, checkout, dan perubahan stok F&B menggunakan transaksi database serta `lockForUpdate()` untuk menjaga konsistensi saat ada permintaan bersamaan.
- **Tarif Member konsisten:** Open Billing memakai tarif member kategori; harga paket Member dihitung proporsional dari rasio tarif per jam dan disimpan pada sesi. Tarif kategori tidak dapat diubah saat masih ada sesi aktif.
- **Argometer real-time:** timer sesi dan estimasi biaya diperbarui di browser tanpa memuat ulang halaman.
- **Dual-Mode Print-Safe Esports Receipt:** struk bergaya kartu esports/nota termal dengan kontrol cetak yang disembunyikan saat dicetak atau disimpan sebagai PDF.
- **Kontrol akses berbasis peran:** akses aplikasi dibedakan untuk Admin, Operator, dan Member.

### Matriks fitur per Role

| Peran | Fitur utama |
| --- | --- |
| **Admin** | Mengelola kategori PC, unit komputer, paket billing, menu dan stok F&B, akun operator serta member; memantau billing dan membuka laporan finansial. |
| **Operator Kasir** | Memantau peta unit arena, memulai sesi untuk tamu atau member dengan mode open/package, menambahkan dan mengelola pesanan F&B, melakukan checkout, serta mencetak struk. |
| **Member — Gamer Arena Lobby** | Mengakses dashboard member, melihat riwayat sesi pribadi, dan membuka struk transaksi yang tersedia. Member juga dapat membuat akun melalui halaman registrasi. |

### Skema database

Aplikasi menggunakan tujuh tabel domain utama berikut. Seluruh foreign key dan nama tabel mengikuti skema proyek.

| Tabel | Fungsi dan relasi |
| --- | --- |
| `users` | Identitas akun dengan peran `admin`, `operator`, atau `member`; dipakai sebagai operator sesi dan dapat menjadi member yang ditautkan ke billing. |
| `pc_categories` | Kategori unit serta tarif per jam reguler dan member; menjadi induk bagi `computers` dan `billing_packages`. |
| `computers` | Data unit PC, spesifikasi, kategori, dan status operasional (`available`, `in_use`, `maintenance`). |
| `billing_packages` | Paket durasi dan harga untuk suatu kategori PC; dapat diaktifkan atau dinonaktifkan. |
| `fnb_items` | Katalog makanan, minuman, dan snack beserta harga dan stok. |
| `billing_sessions` | Invoice dan transaksi sesi; menghubungkan unit PC, operator (`user_id`), member opsional, serta paket opsional, dengan rincian waktu, biaya, status sesi, dan pembayaran. |
| `session_fnb_orders` | Baris pesanan F&B yang terhubung ke `billing_sessions` dan `fnb_items`; menyimpan kuantitas, harga saat pemesanan, subtotal, dan status pengantaran. |

## 3. Langkah Instalasi Lokal

### Prasyarat

- PHP 8.2 atau lebih baru dengan ekstensi Laravel yang diperlukan.
- Composer.
- MySQL 8.0 atau lebih baru.
- Node.js dan npm untuk proses build frontend.

### Langkah instalasi

1. Clone repositori dan masuk ke direktori proyek:

   ```bash
   git clone https://github.com/Dava1928/tugas-web2-billing-warnet.git
   cd tugas-web2-billing-warnet
   ```

2. Pasang dependensi PHP dan salin konfigurasi contoh:

   ```bash
   composer install
   cp .env.example .env
   ```

   PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

3. Buat database MySQL bernama `billing_warnet`, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` dengan konfigurasi lokal. Nilai contoh host dan port adalah `127.0.0.1` dan `3306`.

   ```sql
   CREATE DATABASE billing_warnet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. Buat application key, lalu jalankan migrasi dan seeder:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```

5. Pasang dan build dependensi frontend:

   ```bash
   npm install
   npm run build
   ```

6. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Buka alamat yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`.

### 4. Tabel Akun Login Contoh

Seeder membuat akun demo berikut dengan kata sandi yang sama. Kredensial ini hanya untuk lingkungan lokal/demo; ganti atau hapus sebelum aplikasi dipublikasikan.

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Admin | `admin@warnet.test` | `password` |
| Operator Kasir | `operator@warnet.test` | `password` |
| Member | `member@warnet.test` | `password` |

## Galeri UI

Tempatkan tangkapan layar aplikasi di `docs/screenshots/`, lalu ganti placeholder nama berkas berikut dengan gambar hasil capture:

| Tampilan | Placeholder |
| --- | --- |
| Dashboard NETZONE OS | `docs/screenshots/dashboard-netzone-os.png` |
| Peta unit dan modal Mulai Sesi | `docs/screenshots/arena-billing.png` |
| Detail sesi dan pengelolaan F&B | `docs/screenshots/session-fnb.png` |
| Struk esports siap cetak | `docs/screenshots/print-safe-receipt.png` |
