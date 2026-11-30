# Panduan Arsitektur Proyek: NETZONE BILLING (Laravel 12)

Selalu patuhi seluruh aturan dan skema database di bawah ini setiap kali membuat atau memodifikasi file:

## 1. Skema Database Final (7 Tabel — Jangan Ubah Nama Tabel/Kolom)
- `users`: `id`, `name`, `email`, `phone`, `password`, `role` (`'admin'`, `'operator'`, `'member'`)
- `pc_categories`: `id`, `name`, `hourly_rate`, `member_hourly_rate`, `description`
- `computers`: `id`, `pc_category_id`, `pc_number`, `specs`, `status` (`'available'`, `'in_use'`, `'maintenance'`)
- `billing_packages`: `id`, `pc_category_id`, `name`, `duration_minutes`, `price`, `is_active`
- `fnb_items`: `id`, `name`, `category` (`'makanan'`, `'minuman'`, `'snack'`), `price`, `stock`
- `billing_sessions`: `id`, `invoice_code`, `computer_id`, `user_id`, `member_id`, `billing_package_id`, `customer_name`, `billing_type` (`'package'`, `'open'`), `start_time`, `end_time`, `duration_minutes`, `pc_total_cost`, `fnb_total_cost`, `grand_total`, `payment_status` (`'unpaid'`, `'paid'`), `session_status` (`'active'`, `'completed'`)
- `session_fnb_orders`: `id`, `billing_session_id`, `fnb_item_id`, `quantity`, `unit_price`, `subtotal`, `order_status` (`'pending'`, `'delivered'`)

## 2. Progres yang Sudah Selesai (Pertahankan)
- Tahap 0–4: Setup Laravel 12, custom `AuthController`, role middleware (`admin`, `operator`, `member`), serta CRUD Master Data (`PcCategory`, `Computer`, `BillingPackage`, `FnbItem`).
- Tahap 5: CRUD `OperatorController` (admin), `MemberController` (admin & operator), registrasi `/register`, sidebar dinamis, dan dashboard terpisah untuk `member` vs `admin`/`operator`.

## 3. Aturan Wajib Coding & UI-Ready (Tahap 6–8)
- Gunakan murni komponen standar **Bootstrap 5.3.3** (dilarang memakai template admin siap pakai).
- **ZERO INLINE CSS:** Jangan pernah menulis atribut `style="..."` pada elemen HTML/Blade mana pun agar aman saat perombakan CSS global di Tahap 9.
- **JAVASCRIPT DECOUPLED:** Ikat seluruh logika Vanilla JavaScript (live timer, argometer biaya, kalkulasi kasir) HANYA pada atribut `id` atau `data-*` (misal `data-start-time`, `data-billing-type`, `data-hourly-rate`), JANGAN ikat ke nama class CSS.
- Gunakan pesan validasi dan notifikasi flash berbahasa Indonesia, serta terapkan `DB::transaction()` + `lockForUpdate()` untuk operasi stok, status PC, dan transaksi billing.
- Jangan menimpa atau menghapus route maupun fitur Tahap 0–5 saat memperbarui file yang sudah ada.
