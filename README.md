# Fresh Consultant — Custom WordPress Theme

Custom WordPress classic theme yang dikembangkan untuk studi kasus **Fresh Consultant (PT Fresh Galang Mandiri)** — mencakup katalog program pelatihan, halaman detail kurikulum & jadwal, serta form pendaftaran bertahap (multi-step).

Theme ini dibangun **self-contained** tanpa ketergantungan plugin berbayar (seperti ACF Pro atau page builder) serta dilengkapi **auto-seeder** agar konten demo langsung tersedia saat theme diaktifkan.

---

## Fitur Utama

1. **Katalog Program Pelatihan (`front-page.php` / `archive-pelatihan.php`)**
   - Navbar transparan di atas Hero (berubah solid saat di-scroll) lengkap dengan dropdown `Pelatihan`, modal pencarian cepat, dan mobile drawer responsif.
   - Pencarian kata kunci + 5 filter (`Kategori`, `Metode`, `Sertifikasi`, `Lokasi`, `Urutkan`).
   - Dua grid 3 kolom terpisah (**Sertifikasi** & **Non Sertifikasi**) dengan **AJAX filtering & dual pagination independen** (`paged_sert` dan `paged_non`).
2. **Halaman Detail Pelatihan (`single-pelatihan.php`)**
   - Header split (judul program, badge sertifikat, CTA menuju pendaftaran multi-step dengan *auto-prefill*, dan thumbnail).
   - Info bar (Tanggal, Metode, Lokasi) + sticky anchor tabs dengan *scroll-spy* (`Overview`, `Kurikulum`, `Persyaratan`, `Fasilitas`, `Training Method`, `Jadwal`).
   - Accordion *Modul yang Dipelajari* (`Kelompok Dasar`, `Kelompok Inti`, `Kelompok Penunjang`), daftar persyaratan, fasilitas, metode training, tabel jadwal, serta 3 kartu pelatihan terkait.
   - Sticky sidebar *Quick Registration Form* dengan validasi real-time, AJAX submit (`wp_nonce` + sanitasi), dan toast notification.
3. **Halaman Pendaftaran Multi-Step (`page-pendaftaran.php`)**
   - Split card dengan panel informasi dark navy di kiri dan form 3 langkah di kanan (*progress bar* dinamis `Langkah 1 dari 3`).
   - Mendukung *auto-prefill* `Judul Pelatihan` dari query parameter (`?pelatihan_id=...`) saat pengguna datang dari halaman detail.
   - Validasi real-time per langkah, ringkasan konfirmasi di Langkah 3, serta penyimpanan ke CPT privat `pendaftaran` di WP Admin.
4. **Custom Post Types, Taxonomies & Auto-Seeder**
   - CPT `pelatihan` + 4 taxonomy (`kategori_pelatihan`, `metode_pelatihan`, `jenis_sertifikasi`, `lokasi_pelatihan`) + Native Meta Box untuk kurikulum, persyaratan, fasilitas, metode, dan jadwal.
   - CPT privat `pendaftaran` untuk menampung *leads* pendaftaran beserta kolom status tindak lanjut di WP Admin.
   - Auto-seeder idempotent (`inc/seeder.php`) yang otomatis mengisi 30 program pelatihan (15 Sertifikasi & 15 Non Sertifikasi) dan membuat halaman `/pendaftaran/`, `/artikel/`, serta `/aktivitas/` saat aktivasi theme.

---

## Cara Instalasi

1. **Prasyarat**
   - WordPress 6.4+ (diuji pada WordPress 7.1.5)
   - PHP 8.1+ (diuji pada PHP 8.4.16 / XAMPP)
   - MySQL / MariaDB aktif
2. **Pasang Theme**
   - Clone repository ini ke dalam direktori theme WordPress Anda:
     ```bash
     cd wp-content/themes
     git clone https://github.com/farma98/fresh-consultant-theme-awm.git fresh-consultant-awm
     ```
3. **Aktifkan Theme**
   - Buka **WP Admin → Appearance → Themes**, lalu klik **Activate** pada **Fresh Consultant**.
   - Saat diaktifkan, auto-seeder otomatis membuat taxonomy terms, 30 data program pelatihan, serta halaman `Pendaftaran Pelatihan` (`/pendaftaran/`), `Artikel & Wawasan K3` (`/artikel/`), dan `Aktivitas & Layanan Pelatihan` (`/aktivitas/`) sekaligus melakukan flush rewrite rules.
4. **Pengaturan Permalink (Disarankan)**
   - Buka **WP Admin → Settings → Permalinks** dan pilih **Post name** (`/%postname%/`), lalu klik **Save Changes** agar URL `/pelatihan/...` dan `/pendaftaran/` berjalan optimal.

---

## Struktur Direktori Theme

```text
fresh-consultant-awm/
├── assets/
│   ├── css/main.css              # Design tokens, layout 3 halaman, animasi & responsivitas
│   ├── images/                   # Aset ilustrasi SVG lokal (hero, kartu, panel pendaftaran)
│   └── js/main.js                # Navbar scroll, drawer, AJAX katalog, validasi & multi-step
├── inc/
│   ├── ajax-handlers.php         # Endpoint AJAX filter/pagination & submit pendaftaran
│   ├── cpt-pelatihan.php         # Registrasi CPT pelatihan & 4 taxonomy
│   ├── cpt-pendaftaran.php       # Registrasi CPT privat pendaftaran & kolom admin
│   ├── enqueue.php               # Enqueue CSS/JS, Google Fonts & wp_localize_script
│   ├── meta-pelatihan.php        # Native meta box detail & kurikulum pelatihan
│   ├── seeder.php                # Auto-seeder idempotent 30 program & halaman bawaan
│   ├── setup.php                 # Theme supports, image sizes, menu & body classes
│   └── template-helpers.php      # Helper logo SVG & URL routing
├── template-parts/
│   ├── card-pelatihan.php        # Komponen kartu program pelatihan
│   └── catalog-view.php          # Template bersama katalog (front-page, archive, taxonomy, search)
├── 404.php
├── archive-pelatihan.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page-pendaftaran.php
├── page.php
├── README.md
├── screenshot.png                # Thumbnail preview theme di WP Appearance → Themes
├── search.php
├── single-pelatihan.php
├── style.css
└── taxonomy.php
```

---

## Transparansi Penggunaan AI vs Perbaikan & Penyesuaian Mandiri

Sesuai ketentuan tes, berikut rincian bagian yang dibantu AI serta bagian yang dikurasi, diperbaiki, dan diverifikasi sendiri:

### Bagian yang Dibantu AI
- Penyusunan *boilerplate* registrasi Custom Post Types (`pelatihan`, `pendaftaran`), Taxonomies, Native Meta Boxes, serta kerangka template WordPress (`header.php`, `footer.php`, `front-page.php`, `single-pelatihan.php`, `page-pendaftaran.php`).
- Generasi *draft* awal 30 data demo program pelatihan K3 & HSE beserta aset ilustrasi SVG lokal.
- Penulisan *scaffolding* CSS layout responsif dan skrip JavaScript untuk modal, accordion, serta transisi UI.

### Bagian yang Diperbaiki, Disesuaikan & Diverifikasi Mandiri
- **Konsistensi Desain & Perbaikan Typo Mockup:**
  - Memperbaiki duplikasi label *"Kelompok Dasar"* pada mockup Design 1.2 menjadi hierarki yang benar: **Kelompok Dasar**, **Kelompok Inti**, dan **Kelompok Penunjang**.
  - Memperbaiki typo teks pada mockup Design 1.3 (*"Lengkapi date secara bertahap"* → *"Lengkapi data secara bertahap"*, placeholder *"nama peruhaaan"* → *"nama perusahaan"*).
- **Perilaku Query & Dual Pagination Katalog:**
  - Memisahkan parameter pagination (`paged_sert` dan `paged_non`) serta request AJAX per section agar perpindahan halaman di grid **Sertifikasi** tidak mereset atau menggeser grid **Non Sertifikasi**, dan memastikan state URL tetap sinkron dengan `URLSearchParams`.
- **Arsitektur Template & Keamanan:**
  - Menambahkan `taxonomy.php` secara eksplisit agar arsip custom taxonomy WordPress tidak jatuh ke `index.php`, serta memusatkan endpoint `fc_ajax_submit_pendaftaran` untuk Quick Form dan Multi-Step Form dengan validasi `wp_nonce`, sanitasi input, dan validasi dual sisi (client-side real-time + server-side).
- **Kelengkapan Navigasi, Halaman Standar & Preview Theme:**
  - Menambahkan target anchor navbar & footer (`#tentang-kami`, `#fc-kontak`) lengkap dengan `scroll-margin-top`, auto-seed halaman `/artikel/` dan `/aktivitas/` berbasis `page.php` agar seluruh menu navbar memiliki tujuan yang relevan, serta membuat `screenshot.png` (1200×900 px) untuk thumbnail preview di **Appearance → Themes**.
- **Pemeriksaan Kode & Uji Aktivasi:**
  - Melakukan pemeriksaan sintaks PHP (`php -l`) pada seluruh 22 berkas PHP tema serta uji aktivasi, filter AJAX, form pendaftaran, dan responsivitas pada WordPress lokal.
