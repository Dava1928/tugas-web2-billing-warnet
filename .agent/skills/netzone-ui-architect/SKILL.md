---
name: netzone-ui-architect
description: Arsitektur UI/UX berstandar portofolio profesional ("NETZONE OS — Obsidian Telemetry & Cyber-Tactical Arena") untuk proyek Laravel 12 NETZONE BILLING. Gunakan skill ini setiap kali membuat, merombak, atau mengaudit file Blade, CSS (public/css/netzone-theme.css), dan Vanilla JavaScript (public/js/*.js).
---

# NETZONE OS — Portfolio-Grade UI/UX Architecture Skill

Skill ini mengunci standar rekayasa antarmuka, sistem desain terpusat, dan keamanan integrasi kode untuk proyek **NETZONE BILLING** (Laravel 12, MySQL, Bootstrap 5.3.3, Vanilla JavaScript). Seluruh perubahan visual harus memiliki kualitas *esports telemetry hardware* berpresisi tinggi, ergonomis, dan bebas dari *spaghetti code*.

---

## 1. Aturan Arsitektur Mutlak (Non-Negotiable Invariants)

1. **Kunci Skema Database (7 Tabel):** Dilarang mengubah struktur, relasi, maupun nama kolom pada 7 tabel terkunci (`users`, `pc_categories`, `computers`, `billing_packages`, `fnb_items`, `billing_sessions`, `session_fnb_orders`) serta logika transaksi di Controller.
2. **Zero Inline CSS:** Dilarang keras menulis atribut `style="..."` atau tag `<style>...</style>` di dalam file `.blade.php` mana pun. Seluruh aturan tampilan, ukuran kolom, gradien, dan animasi wajib ditulis di **`public/css/netzone-theme.css`**.
3. **100% Decoupled Vanilla JavaScript:**
   - Dilarang menulis *inline event handler* (`onclick="..."`, `onchange="..."`, `onsubmit="..."`) di HTML/Blade.
   - Ikat seluruh logika DOM dan *event listener* di `public/js/*.js` **HANYA** pada atribut `id` atau `data-*`. Jangan pernah mengikat logika JavaScript ke nama *class* visual CSS.
4. **Pertahankan Kontrak Atribut JS Eksisting:** Saat merombak markup HTML di Blade, wajib mempertahankan seluruh atribut `id` dan `data-*` yang sudah dipakai oleh skrip aktif:
   - `public/js/netzone-ui.js`: `#nzSidebar`, `#shell-live-clock`, `#nz-toast-stack`, `[data-action="toggle-sidebar"]`, `[data-nav-tooltip]`, `[data-auto-dismiss]`, `[data-dismiss-toast]`.
   - `public/js/billing-index.js`: `#billing-monitor`, `#live-server-clock`, `#startSessionModal`, `#startSessionForm`, `#billing-packages-data`, `[data-live-session]`, `[data-start-time]`, `[data-billing-type]`, `[data-hourly-rate]`, `[data-duration-minutes]`, `[data-package-price]`, `[data-fnb-total]`, `[data-live-timer]`, `[data-live-pc-cost]`, `[data-live-total]`, `[data-action="open-start-modal"]`, `[data-customer-type-toggle]`, `[data-billing-type-toggle]`.
   - `public/js/billing-detail.js`: `#session-detail-monitor`, `#detail-live-timer`, `#detail-elapsed-minutes`, `#detail-pc-cost`, `#detail-fnb-cost`, `#detail-grand-total`, `#fnb-order-container`, `#fnbItemSelect`, `#fnbQuantityInput`, `#fnbPreviewSubtotal`, `#fnbStockHint`, `[data-confirm-message]`.
   - `public/js/print-helper.js`: `[data-action="print-page"]`.
5. **Bootstrap 5.3.3 Dark Native & Print Safe:** Pertahankan atribut `data-bs-theme="dark"` pada `<html>`, gunakan komponen interaktif standar Bootstrap 5.3.3 (Modal, Offcanvas, Dropdown, Collapse), dan pastikan setiap halaman yang dapat dicetak (`billing/receipt.blade.php`, `reports/financial.blade.php`) tetap mematuhi blok `@media print` serta menyembunyikan kontrol navigasi dengan `.d-print-none`.

---

## 2. Referensi Token Sistem Desain (`public/css/netzone-theme.css`)

Gunakan variabel CSS dan komponen arsitektural berikut secara konsisten di seluruh halaman agar identitas visual tetap menyatu:

### A. Hierarki Permukaan (4-Tier Elevation)
- `--nz-bg-void: #050810` — Kanvas terdalam bertekstur *tactical dot-matrix*.
- `--nz-bg-obsidian: #0a0f1d` — Latar belakang utama aplikasi & sidebar.
- `--nz-surface-card: #0f1629` — Permukaan kartu konten utama.
- `--nz-surface-elevated: #16203a` — Permukaan input, dropdown, dan *hover state*.
- `--nz-surface-glass: rgba(10, 15, 29, 0.84)` — Panel kaca transparan (`backdrop-filter: blur(16px)`).

### B. Garis Tepi & Palet Semantik
- Garis & Cahaya: `--nz-border`, `--nz-border-strong`, `--nz-border-cyan`, `--nz-specular-top`.
- Warna Status:
  - `--nz-cyan: #00f0ff` (Telemetri aktif, sesi berjalan, role Operator)
  - `--nz-violet: #8b5cf6` (Kategori VIP 240Hz, eksklusivitas Member)
  - `--nz-emerald: #10b981` (PC tersedia, transaksi lunas, koneksi online)
  - `--nz-amber: #f59e0b` (Maintenance, peringatan waktu hampir habis, pesanan pending)
  - `--nz-crimson: #ef4444` (Role Admin, waktu paket habis, aksi destruktif)

### C. Tipografi & Alignment Data
- **Heading & Brand:** `'Space Grotesk', sans-serif`
- **Body, Form & Tabel:** `'Plus Jakarta Sans', sans-serif`
- **Angka Telemetri & Keuangan:** `'JetBrains Mono', monospace` dengan `font-variant-numeric: tabular-nums` wajib diterapkan pada jam, *live timer*, nomor PC, kode invoice, durasi, dan nominal Rupiah agar angka tidak bergetar saat berubah.

### D. Pustaka Komponen Siap Pakai
- `.nz-card` — Kartu standar dengan border `1px`, pantulan specular atas, dan transisi elevasi halus.
- `.nz-hud-pit` — Kotak display cekung bergaya konsol perangkat keras untuk timer dan argometer biaya.
- `.nz-led-dot` (`.is-emerald`, `.is-cyan`, `.is-amber`, `.is-crimson`) — Indikator LED status berdenyut.
- `.nz-progress-track` & `.nz-progress-fill` (`.is-warning`, `.is-critical`) — Bar progres durasi paket dan kapasitas stok.
- `.nz-hazard-surface` — Pola garis diagonal taktis untuk unit PC dalam status maintenance.
- `.nz-badge-vip` — Lencana gradien violet-indigo untuk unit VIP dan status member.
- `.nz-btn-cyber` — Tombol aksi utama dengan aksen cyber-cyan dan umpan balik taktil.
- `.nz-col-no`, `.nz-col-status`, `.nz-col-actions`, `.nz-col-specs`, `.nz-col-price` — Kelas lebar kolom tabel terstandar.

---

## 3. Standar Kualitas Pengalaman Pengguna (UX Craftsmanship)

Setiap perombakan halaman wajib memperhatikan detail rekayasa UX berikut:
- **Ergonomi Operator Kasir:** Minimalkan jumlah klik dan *scroll* untuk aksi berulang (mulai sesi, tambah F&B, *checkout*), serta sediakan filter/pencarian instan sisi klien berbasis atribut `data-*` tanpa memuat ulang halaman.
- **Kejelasan Hierarki Visual:** Pisahkan informasi primer (nomor PC, status, sisa waktu, total tagihan) dari metadata sekunder (spesifikasi hardware, timestamp) melalui kontras ukuran, bobot font, dan spasi yang proporsional.
- **Empty State & Feedback:** Selalu sediakan tampilan *empty state* yang informatif saat data kosong, validasi visual yang jelas pada form, dan konfirmasi aman sebelum aksi penghapusan atau *checkout*.
- **Responsivitas Lintas Layar:** Pastikan seluruh grid kartu, *drawer*, dan tabel tetap nyaman diakses baik pada layar desktop lebar maupun layar tablet/mobile tanpa *horizontal overflow* yang merusak tata letak.

---

## 4. Alur Kerja Wajib Sebelum Menyelesaikan Tugas (Mandatory Workflow)

1. **Inspeksi Konteks Terlebih Dahulu:** Sebelum menulis atau mengubah kode, baca file Blade, Controller, `public/css/netzone-theme.css`, dan `public/js/*.js` yang terkait dengan halaman target agar tidak ada variabel Blade, *route*, atau atribut `data-*` yang terlewat.
2. **Implementasi Modular:**
   - Tambahkan aturan CSS baru secara terstruktur di bagian yang sesuai dalam `public/css/netzone-theme.css` (jangan membuat file CSS terpisah kecuali diminta).
   - Pisahkan logika JavaScript interaktif baru ke file modular di `public/js/` dan muat melalui `@push('scripts')`.
3. **Audit Mandiri & Kompilasi (Self-Verification):**
   - Pastikan jumlah kemunculan `style="` dan `<style` pada seluruh file Blade yang diubah adalah **0**.
   - Jalankan `php artisan view:cache` melalui terminal untuk memverifikasi bahwa seluruh template Blade terkompilasi bersih tanpa galat sintaks.
