# Dokumen Kerja Pengembangan Website Informasi STIEM Bongaya

**Versi:** 1.0\
**Tanggal:** 11 Desember 2026\
**Status:** Dokumen acuan awal pengembangan\
**Nama proyek:** `website-stiem-bongaya`

------------------------------------------------------------------------

## 1. Ringkasan Proyek

Membangun ulang atau mengembangkan portal informasi resmi STIEM Bongaya
sebagai website institusi perguruan tinggi yang modern, profesional,
responsif, mudah dikelola, dan berorientasi pada kebutuhan Humas,
publikasi, akademik, serta masyarakat.

Website ini berfungsi sebagai **portal informasi dan publikasi kampus**.
Sistem PMB kampus sudah memiliki website tersendiri sehingga **PMB tidak
dibangun ulang** dalam proyek ini. Website informasi hanya menyediakan
tautan atau tombol menuju website PMB yang sudah ada.

### Tujuan utama

1.  Memperkuat citra dan identitas digital STIEM Bongaya.
2.  Memudahkan Humas mengelola berita, pengumuman, agenda, dan
    publikasi.
3.  Menyediakan informasi profil, akademik, program studi, dosen,
    fasilitas, dan layanan kampus.
4.  Menyediakan CMS dengan pembagian hak akses yang jelas.
5.  Menghasilkan website yang cepat, aman, SEO-friendly, dan nyaman
    diakses melalui desktop maupun perangkat mobile.

## 2. Keputusan Desain dan Teknologi

  -----------------------------------------------------------------------
  Aspek                               Keputusan
  ----------------------------------- -----------------------------------
  Konsep desain                       Modern Academic Institutional
                                      Website

  Referensi UX                        Mengambil inspirasi dari struktur
                                      informasi dan pengalaman pengguna
                                      website UGM, BINUS, dan UI

  Identitas visual                    Mengikuti warna dan identitas logo
                                      resmi STIEM Bongaya

  Homepage                            Menggunakan hero image slider

  CMS                                 WordPress

  Editor halaman                      Gutenberg / Block Editor

  Frontend                            Custom WordPress Theme

  CSS framework                       Bootstrap 5.3

  JavaScript                          Vanilla JavaScript; hindari
                                      dependensi yang tidak diperlukan

  Database                            MySQL

  Fitur khusus                        Custom plugin bernama `stiem-core`

  SEO                                 Rank Math atau solusi SEO setara

  PMB                                 Website terpisah, dihubungkan
                                      melalui tautan

  Development editor/agent            OpenCode

  IDE/editor alternatif               Tidak menjadikan VS Code sebagai
                                      ketergantungan

  Lingkungan lokal                    Direkomendasikan XAMPP karena sudah
                                      familiar; pilihan final lingkungan
                                      lokal perlu dikonfirmasi

  Deployment                          Local → Staging → Production
  -----------------------------------------------------------------------

**Catatan desain:** jangan menyalin tampilan, kode, aset, teks, atau
identitas visual website universitas referensi. Gunakan hanya prinsip UX
yang baik. Hasil akhir harus memiliki layout, komposisi, warna,
tipografi, ikon, dan karakter visual STIEM Bongaya sendiri.

**Catatan warna:** jangan menebak kode HEX warna logo. Tunggu file logo
resmi, lalu ekstrak warna utama, sekunder, dan aksen dari aset tersebut.

## 3. Prinsip Pengembangan

1.  Utamakan WordPress native API dan praktik pengembangan WordPress
    yang direkomendasikan.
2.  Pisahkan tanggung jawab theme dan plugin:
    -   Theme mengatur presentasi, layout, template, styling, dan aset
        frontend.
    -   Plugin `stiem-core` mengatur Custom Post Types, taxonomy,
        role/capability khusus, metadata, pengaturan konten, dan fitur
        institusi.
3.  Jangan menanam data penting atau jenis konten institusi hanya di
    dalam theme.
4.  Gunakan Gutenberg sebagai editor utama. Jangan menjadikan Elementor
    sebagai ketergantungan.
5.  Buat custom Gutenberg blocks hanya untuk komponen yang benar-benar
    dibutuhkan.
6.  Jangan membuat tabel database khusus jika WordPress posts, postmeta,
    taxonomy, options, dan usermeta sudah memadai.
7.  Jangan memasang plugin berlebihan atau membuat fitur yang
    menduplikasi fitur WordPress.
8.  Semua halaman wajib responsif dan aksesibel.
9.  Jangan mengubah website produksi secara langsung selama
    pengembangan.
10. Gunakan Git untuk version control dan dokumentasikan keputusan
    teknis.

## 4. Sitemap

### 4.1 Beranda

-   Homepage
-   Pencarian website

### 4.2 Profil

-   Sejarah
-   Visi dan Misi
-   Sambutan Pimpinan
-   Struktur Organisasi
-   Identitas Kampus

### 4.3 Akademik

-   Informasi Akademik
-   Program Studi
-   Detail Program Studi
-   Kurikulum
-   Dosen
-   Detail Profil Dosen
-   Kalender Akademik
-   Layanan Akademik

### 4.4 Berita dan Informasi

-   Berita Kampus
-   Detail Berita
-   Kegiatan
-   Prestasi
-   Pengumuman
-   Detail Pengumuman
-   Agenda
-   Arsip kategori dan tag

### 4.5 Publikasi

-   Jurnal
-   Penelitian
-   Pengabdian kepada Masyarakat
-   Karya Ilmiah / Repository (tautan ke sistem terkait jika sudah
    tersedia)

### 4.6 Kemahasiswaan

-   Organisasi Kemahasiswaan
-   Beasiswa
-   Prestasi Mahasiswa
-   Alumni

### 4.7 Layanan

-   Perpustakaan
-   E-Learning
-   Sistem Informasi Kampus
-   Layanan Akademik
-   Tautan layanan eksternal

### 4.8 Informasi umum

-   Fasilitas
-   Galeri
-   Kerja Sama
-   FAQ
-   Kontak
-   Kebijakan Privasi
-   Sitemap HTML
-   Halaman 404

### 4.9 PMB

-   Tombol "Informasi PMB" dan "Daftar Sekarang"
-   Mengarah ke URL website PMB resmi yang akan diberikan pengelola
-   Jangan membuat form pendaftaran atau database PMB baru di portal
    informasi

Nama program studi, dosen, pimpinan, akreditasi, statistik, alamat, dan
informasi institusi harus diisi berdasarkan data resmi. Jangan membuat
data institusi fiktif.

## 5. Rancangan UI/UX

### 5.1 Header dan navigasi

-   Logo resmi STIEM Bongaya.
-   Navigasi utama dengan dropdown.
-   Tombol pencarian.
-   Tombol/CTA PMB.
-   Header responsif.
-   Mobile menggunakan menu drawer atau navigasi yang nyaman disentuh.
-   Navigasi keyboard dan indikator fokus harus tersedia.

### 5.2 Homepage

Urutan section yang direncanakan:

1.  Header dan navigasi.
2.  Hero image slider.
3.  Quick access / tautan layanan.
4.  Sambutan pimpinan atau pengantar institusi.
5.  Berita dan informasi terbaru.
6.  Program studi.
7.  Kehidupan kampus / fasilitas.
8.  Publikasi dan penelitian.
9.  Agenda kampus.
10. Mitra dan kerja sama (jika data tersedia).
11. CTA menuju PMB.
12. Footer.

Section dapat disesuaikan setelah audit konten dan validasi kebutuhan
institusi.

### 5.3 Hero slider

-   Maksimal 4 slide aktif sebagai batas awal.
-   Gambar desktop dan mobile dapat dikelola terpisah.
-   Judul, deskripsi, teks tombol, URL tombol, urutan, dan status aktif
    dikelola melalui CMS.
-   Kontrol manual dan indikator slide.
-   Auto-slide 5--7 detik jika diaktifkan.
-   Hormati preferensi `prefers-reduced-motion`.
-   Sediakan pause/control yang mudah digunakan; jangan mengandalkan
    auto-slide saja.
-   Gambar dioptimasi dan memiliki alt text.
-   Gunakan overlay yang menjaga kontras teks.
-   Tombol dapat mengarah ke halaman internal atau tautan eksternal yang
    telah diverifikasi.

### 5.4 Berita

-   Satu berita unggulan dan beberapa berita pendamping.
-   Kartu berita dengan thumbnail, kategori, tanggal, judul, dan
    ringkasan.
-   Halaman arsip dengan pagination dan filter kategori.
-   Halaman detail dengan breadcrumb, metadata, gambar utama, isi,
    tombol berbagi, dan berita terkait.
-   Gambar berita menggunakan rasio konsisten, misalnya 16:9.

### 5.5 Program studi

Setiap halaman program studi dapat memuat: - Nama dan jenjang. -
Deskripsi. - Visi dan misi. - Tujuan pendidikan. - Kurikulum. - Profil
lulusan. - Dosen terkait. - Akreditasi (berdasarkan data resmi). -
Prospek karier. - Kontak atau tautan terkait.

### 5.6 Design system

-   Warna utama, sekunder, dan aksen diambil dari logo resmi.
-   Gunakan CSS variables/design tokens.
-   Rekomendasi font: Plus Jakarta Sans untuk heading dan Inter untuk
    body, setelah lisensi dan ketersediaan diperiksa.
-   Container desktop maksimal sekitar 1320px.
-   Radius komponen sekitar 8--14px.
-   Gunakan jarak dan ukuran tipografi yang konsisten.
-   Ikon dapat menggunakan Lucide atau set ikon konsisten lainnya.
-   Hindari animasi dekoratif berlebihan.
-   Foto utama sebaiknya menggunakan dokumentasi asli kampus.

### 5.7 Responsive

Rancangan breakpoint awal: - Mobile: 320--575px - Tablet: 576--991px -
Laptop: 992--1199px - Desktop: 1200--1399px - Large desktop: 1400px ke
atas

Breakpoint dapat disesuaikan dengan Bootstrap 5.3 dan hasil pengujian
perangkat.

## 6. CMS WordPress

### 6.1 Role dan kewenangan

Rancangan role:

  -----------------------------------------------------------------------
  Role                                Kewenangan
  ----------------------------------- -----------------------------------
  Super Admin                         Seluruh konfigurasi dan pengelolaan
                                      website

  Admin PUSTIK                        Pengaturan teknis, pengguna,
                                      keamanan, backup, dan pemeliharaan

  Admin Humas                         Pengelolaan konten dan publikasi

  Editor                              Review, edit, dan publikasi konten

  Author                              Membuat dan mengedit artikel
                                      sendiri

  Contributor                         Membuat draft untuk ditinjau

  Academic Editor                     Mengelola konten akademik sesuai
                                      capability yang diberikan
  -----------------------------------------------------------------------

Gunakan WordPress roles/capabilities. Jangan hanya menyembunyikan menu;
validasi capability pada setiap operasi. Evaluasi apakah role khusus
perlu dibuat atau role bawaan cukup.

### 6.2 Custom Post Types (CPT)

Rancangan CPT awal: - `berita` - `pengumuman` - `agenda` -
`program_studi` - `dosen` - `pimpinan` - `publikasi` - `fasilitas` -
`kerja_sama` - `slider`

Evaluasi apakah beberapa jenis konten lebih tepat menggunakan post type
bawaan `post` dan kategori, agar tidak membuat struktur terlalu rumit.
CPT harus memiliki label admin yang jelas, dukungan editor, thumbnail,
excerpt, revisions jika sesuai, REST API jika diperlukan, dan rewrite
slug yang terencana.

### 6.3 Taxonomy

Rancangan taxonomy: - `kategori_berita` - `kategori_publikasi` -
`kategori_agenda`

Gunakan kategori/tag bawaan jika sudah mencukupi. Hindari taxonomy yang
berlebihan.

### 6.4 Metadata

Contoh metadata program studi: - `jenjang` - `kode_program` -
`deskripsi` - `visi` - `misi` - `akreditasi` - `kurikulum_url` -
`profil_lulusan` - `prospek_karier` - `gambar_unggulan` - `kontak`

Contoh metadata slider: - `judul` - `deskripsi` - `gambar_desktop` -
`gambar_mobile` - `teks_tombol` - `url_tombol` - `urutan` -
`status_aktif` - `alt_text`

Metadata harus didaftarkan dan divalidasi menggunakan API WordPress yang
sesuai. Sanitasi saat menyimpan dan escaping saat menampilkan.

### 6.5 Gutenberg blocks

Custom blocks yang dapat dikembangkan sesuai kebutuhan: - Hero Slider -
Featured News - News Grid - Program Study Cards - Leadership Profile -
Campus Statistics - Agenda List - Publication Grid - CTA Banner -
Partner Logos

Jangan langsung membuat semua block sebelum kebutuhan dan desain
tervalidasi. Gunakan block patterns atau core blocks jika cukup.

### 6.6 Pengaturan homepage

Admin perlu dapat: - Memilih berita unggulan. - Mengatur slide aktif dan
urutannya. - Mengubah CTA. - Memilih program studi yang ditampilkan. -
Mengatur jumlah berita dan agenda. - Mengatur tautan layanan. -
Mengelola informasi footer.

Gunakan pengaturan yang terstruktur dan capability yang sesuai.

### 6.7 Workflow editorial

Alur: 1. Author/Humas membuat draft. 2. Editor meninjau isi, ejaan,
foto, kategori, dan SEO. 3. Editor menerbitkan atau menjadwalkan. 4.
Konten tampil di website.

Manfaatkan status bawaan WordPress: Draft, Pending Review, Scheduled,
Published. Jangan membangun workflow approval custom kecuali ada
kebutuhan persetujuan formal tambahan.

## 7. Arsitektur Teknis

### 7.1 Komponen

-   WordPress Core: CMS, user, media, editor, API.
-   Custom Theme `stiem-bongaya`: template dan presentasi frontend.
-   Custom Plugin `stiem-core`: CPT, taxonomy, capabilities, metadata,
    settings, dan fitur institusi.
-   Gutenberg: editor konten dan halaman.
-   MySQL: penyimpanan data.
-   Bootstrap 5.3: grid dan komponen responsif.
-   Vanilla JavaScript: interaksi seperlunya.

### 7.2 Pemisahan tanggung jawab

**Theme** - Header/footer. - Template homepage. - Template single dan
archive. - Template program studi dan dosen. - Styling dan aset
frontend. - `theme.json` dan dukungan editor. - Registrasi/enqueue aset
theme.

**Plugin `stiem-core`** - CPT dan taxonomy. - Custom capabilities/roles
jika dibutuhkan. - Metadata dan validasi. - Pengaturan slider. -
Pengaturan homepage yang terkait data. - Custom blocks atau registrasi
block yang terkait fitur institusi. - Integrasi fungsional yang harus
tetap ada saat theme diganti.

### 7.3 Struktur direktori usulan

``` text
website-stiem-bongaya/
├── wp-content/
│   ├── themes/
│   │   └── stiem-bongaya/
│   │       ├── assets/
│   │       │   ├── css/
│   │       │   ├── js/
│   │       │   ├── images/
│   │       │   └── fonts/
│   │       ├── inc/
│   │       │   ├── setup.php
│   │       │   ├── enqueue.php
│   │       │   ├── menus.php
│   │       │   └── editor.php
│   │       ├── template-parts/
│   │       │   ├── header/
│   │       │   ├── footer/
│   │       │   ├── homepage/
│   │       │   └── components/
│   │       ├── templates/
│   │       ├── functions.php
│   │       ├── style.css
│   │       ├── theme.json
│   │       ├── header.php
│   │       ├── footer.php
│   │       ├── front-page.php
│   │       ├── single.php
│   │       ├── archive.php
│   │       └── index.php
│   └── plugins/
│       └── stiem-core/
│           ├── includes/
│           │   ├── post-types/
│           │   ├── taxonomies/
│           │   ├── roles/
│           │   ├── fields/
│           │   └── settings/
│           ├── blocks/
│           └── stiem-core.php
├── docs/
├── README.md
└── .gitignore
```

Struktur dapat disesuaikan dengan pilihan implementasi block theme atau
classic/hybrid theme. Jangan mencampur pola template yang tidak
konsisten. Tetapkan satu pendekatan theme sebelum implementasi.

## 8. Database

Gunakan struktur database bawaan WordPress selama masih sesuai.

Tabel inti: - `wp_users`: akun pengguna. - `wp_usermeta`: metadata
pengguna dan role. - `wp_posts`: post, page, dan custom post type. -
`wp_postmeta`: metadata konten. - `wp_terms`: term kategori/tag. -
`wp_term_taxonomy`: definisi taxonomy. - `wp_term_relationships`: relasi
konten dan taxonomy. - `wp_options`: konfigurasi website.

Catatan: - Prefix `wp_` hanya contoh; prefix produksi sebaiknya tidak
diasumsikan. - Jangan mengakses database dengan query mentah jika
WordPress API sudah mencukupi. - Gunakan `$wpdb` dengan prepared
statements untuk query khusus yang memang diperlukan. - Tabel custom
hanya dibuat jika ada kebutuhan relasional/transaksional yang nyata. -
Jangan membuat ulang tabel users, posts, kategori, atau media.

## 9. Lingkungan Pengembangan

### 9.1 Local development

Rekomendasi awal: XAMPP karena sudah familiar digunakan untuk PHP dan
MySQL. Pilihan final perlu disesuaikan dengan versi PHP yang didukung
WordPress, theme, dan plugin.

Kebutuhan: - Web server lokal (Apache pada XAMPP). - PHP yang
kompatibel. - MySQL/MariaDB yang kompatibel. - phpMyAdmin. - OpenCode
sebagai coding agent/editor kerja. - Git untuk version control. -
Browser untuk pengujian.

URL lokal contoh: - `http://localhost/stiem-bongaya/` -
`http://localhost/stiem-bongaya/wp-admin/`

Jangan mengasumsikan OpenCode menggantikan runtime PHP/MySQL. OpenCode
digunakan untuk membantu membaca, membuat, dan mengubah source code;
WordPress tetap dijalankan oleh web server lokal.

### 9.2 Staging

Buat subdomain staging terpisah setelah tersedia hosting, misalnya
`staging.example.ac.id` (alamat final menunggu konfirmasi pengelola
domain).

Staging digunakan untuk: - Review Humas dan PUSTIK. - Uji role dan
workflow. - Uji responsive. - Uji plugin dan theme. - Uji performa. -
Uji migrasi.

Lindungi staging dengan autentikasi dan/atau pembatasan akses, serta
nonaktifkan indexing mesin pencari.

### 9.3 Production

-   Gunakan domain resmi kampus.
-   HTTPS wajib.
-   Backup database dan file.
-   Monitoring uptime dan error.
-   Update terjadwal.
-   Jangan melakukan eksperimen langsung di production.
-   Rencanakan rollback sebelum deployment.

### 9.4 Version control

Gunakan Git untuk theme, plugin, dokumentasi, dan konfigurasi
non-rahasia.

Jangan commit: - `wp-config.php` berisi kredensial. - Password/API
key. - Backup database produksi. - File cache. - File log. - File upload
yang tidak diperlukan dalam source repository.

Sediakan `.env.example` atau dokumentasi konfigurasi tanpa nilai rahasia
jika memang diperlukan.

## 10. Keamanan, Aksesibilitas, SEO, dan Performa

### Keamanan

-   HTTPS.
-   Password kuat dan akun individual.
-   2FA untuk administrator jika memungkinkan.
-   Capability check untuk setiap tindakan.
-   Nonce untuk form/action admin.
-   Sanitasi input dan escaping output.
-   Validasi jenis dan ukuran file upload.
-   Pembatasan percobaan login.
-   Backup berkala dan uji restore.
-   Update WordPress, PHP, theme, dan plugin.
-   Audit aktivitas administrator bila dibutuhkan.

### Aksesibilitas

-   Kontras teks yang memadai.
-   Alt text untuk gambar informatif.
-   Label yang jelas untuk form.
-   Navigasi keyboard.
-   Focus state terlihat.
-   Struktur heading berurutan.
-   Slider dapat dikontrol dan menghormati reduced motion.
-   Jangan menyampaikan informasi hanya melalui warna.

### SEO

-   Permalink yang bersih.
-   Title dan meta description.
-   XML sitemap.
-   Canonical URL.
-   Open Graph/social sharing.
-   Breadcrumb.
-   Schema yang relevan.
-   Redirect 301 jika URL lama berubah.
-   Search Console setelah domain siap.
-   Hindari halaman duplikat dan konten placeholder.

### Performa

-   Optimasi gambar ke WebP/AVIF jika didukung.
-   Responsive images.
-   Lazy loading untuk gambar non-kritis.
-   Jangan lazy-load gambar hero utama secara membabi buta.
-   Caching sesuai dukungan server.
-   Minifikasi dan pengelolaan aset.
-   Batasi plugin dan script eksternal.
-   Uji Core Web Vitals.

Target awal pengujian: - Lighthouse Performance ≥ 85. - Accessibility ≥
90. - SEO ≥ 90. - LCP ≤ 2,5 detik. - CLS ≤ 0,1.

Angka tersebut adalah target pengujian, bukan jaminan hasil.

## 11. Rekomendasi Plugin

Pilih plugin setelah mengecek kebutuhan dan kompatibilitas: - Rank Math:
SEO. - Fluent Forms: formulir kontak jika dibutuhkan. - Wordfence:
keamanan, jika sesuai konfigurasi server. - UpdraftPlus: backup, jika
strategi backup hosting belum mencukupi. - LiteSpeed Cache: hanya jika
server menggunakan LiteSpeed. - WP Mail SMTP: pengiriman email melalui
SMTP. - Image optimization plugin: pilih satu solusi saja.

Fitur inti kampus seperti CPT, slider, dan custom capabilities
ditempatkan dalam `stiem-core`, bukan tersebar di banyak plugin.

## 12. Tahapan Pengerjaan

### Fase 1 --- Discovery dan audit

-   Pastikan status website lama.
-   Kumpulkan logo resmi dan brand assets.
-   Kumpulkan URL PMB.
-   Audit konten dan URL lama.
-   Kumpulkan daftar program studi, dosen, pimpinan, fasilitas, dan
    layanan resmi.
-   Tentukan domain dan hosting.
-   Tentukan kebutuhan tiap unit.

### Fase 2 --- UI/UX

-   Wireframe homepage desktop dan mobile.
-   Desain header dan navigasi.
-   Desain halaman berita.
-   Desain halaman detail berita.
-   Desain halaman program studi.
-   Desain halaman profil.
-   Desain footer.
-   Tetapkan design tokens berdasarkan logo.

### Fase 3 --- Fondasi WordPress

-   Siapkan local development.
-   Instal WordPress.
-   Inisialisasi Git.
-   Buat custom theme.
-   Buat plugin `stiem-core`.
-   Konfigurasi Gutenberg dan editor styles.
-   Buat template dasar.

### Fase 4 --- CMS dan fitur

-   CPT dan taxonomy.
-   Role/capabilities.
-   Metadata.
-   Pengelolaan slider.
-   Custom blocks yang diperlukan.
-   Workflow editorial.
-   Pengaturan homepage.

### Fase 5 --- Konten dan pengujian

-   Masukkan konten resmi.
-   Uji seluruh role.
-   Uji form dan tautan.
-   Uji responsive.
-   Uji aksesibilitas.
-   Uji SEO.
-   Uji keamanan.
-   Uji performa.
-   Uji backup dan restore.

### Fase 6 --- Staging dan deployment

-   Deploy ke staging.
-   Review pemangku kepentingan.
-   Perbaiki temuan.
-   Siapkan backup website lama.
-   Migrasi konten dan database dengan search-replace URL yang aman.
-   Deploy ke production.
-   Verifikasi HTTPS, redirect, sitemap, analytics, dan Search Console.
-   Monitoring pascapeluncuran.

Estimasi kasar awal: 6--10 minggu, tergantung kesiapan konten, jumlah
template, kebutuhan custom blocks, dan proses persetujuan.

## 13. Informasi yang Masih Harus Dikonfirmasi

Jangan mengarang atau mengasumsikan hal-hal berikut: 1. URL domain
website resmi saat ini. 2. Apakah website lama akan diganti, diperbarui,
atau dijalankan paralel. 3. File logo resmi beresolusi baik dan panduan
identitas visual. 4. Kode warna resmi logo. 5. URL website PMB. 6.
Hosting, versi PHP, database, web server, dan akses staging. 7. Daftar
program studi dan data akademik yang valid. 8. Nama pimpinan, dosen,
struktur organisasi, alamat, dan kontak resmi. 9. Konten berita, foto
kampus, dan dokumentasi yang boleh dipublikasikan. 10. Siapa pemilik
persetujuan akhir publikasi.

------------------------------------------------------------------------

# 14. Instruksi Kerja untuk OpenCode

Gunakan bagian ini sebagai instruksi proyek saat bekerja dengan
OpenCode.

## Peran

Bertindak sebagai senior WordPress developer, UI/UX implementer, dan
software architect untuk proyek website informasi resmi STIEM Bongaya.

## Konteks

Ikuti seluruh keputusan dan spesifikasi dalam dokumen ini. Website
adalah portal informasi kampus. Sistem PMB sudah terpisah dan hanya
perlu ditautkan.

## Aturan kerja

1.  Baca dokumen ini sebelum mengubah source code.
2.  Periksa struktur proyek yang sudah ada sebelum membuat atau
    menghapus file.
3.  Jangan menghapus atau menimpa file tanpa memeriksa isinya dan
    menjelaskan alasannya.
4.  Jangan membuat data institusi fiktif.
5.  Jangan menebak warna logo atau alamat website PMB.
6.  Gunakan WordPress coding standards dan WordPress APIs.
7.  Pisahkan theme dan plugin sesuai tanggung jawab.
8.  Gunakan escaping, sanitasi, nonce, dan capability checks.
9.  Jangan menambahkan plugin atau dependency tanpa alasan yang jelas.
10. Jangan menggunakan Elementor sebagai fondasi.
11. Jangan mengubah production.
12. Buat perubahan kecil, terukur, dan dapat diuji.
13. Setelah setiap tahap, jelaskan file yang dibuat/diubah, cara
    menguji, dan hasil yang diharapkan.
14. Jika ada informasi yang belum tersedia, gunakan placeholder yang
    jelas dan minta konfirmasi; jangan mengarang.
15. Jangan melanjutkan ke fase berikutnya jika fondasi fase sebelumnya
    belum diuji.

## Cara memulai

Mulai dari **Fase 1: pemeriksaan lingkungan dan discovery**, bukan
langsung membuat seluruh website.

Langkah pertama: 1. Periksa apakah WordPress sudah terpasang di folder
proyek. 2. Periksa versi PHP dan database lokal. 3. Periksa struktur
direktori dan Git. 4. Identifikasi apakah proyek baru atau website lama.
5. Buat laporan kondisi awal. 6. Usulkan langkah berikutnya tanpa
menghapus atau mengubah file yang sudah ada.

## Format laporan setiap tahap

-   Tujuan tahap.
-   Temuan awal.
-   File yang dibuat.
-   File yang diubah.
-   Keputusan teknis.
-   Cara menjalankan/menguji.
-   Hasil pengujian.
-   Risiko atau pekerjaan yang belum selesai.
-   Rekomendasi tahap berikutnya.

------------------------------------------------------------------------

## 15. Kriteria Penerimaan (Definition of Done)

Website belum dianggap siap diluncurkan sampai: - Seluruh halaman utama
tersedia dan responsif. - Logo dan warna sesuai identitas resmi. -
Navigasi dan pencarian berfungsi. - Hero slider dapat dikelola melalui
CMS. - Berita, pengumuman, agenda, dan publikasi dapat dikelola. -
Halaman program studi menggunakan data resmi. - Role dan workflow telah
diuji. - Tautan PMB mengarah ke website PMB resmi. - Tidak ada tautan
rusak atau konten placeholder yang tertinggal. - SEO dasar dan sitemap
berfungsi. - Backup dan restore telah diuji. - HTTPS aktif. - Tidak ada
error kritis pada pengujian. - Pengelola Humas dan PUSTIK telah mendapat
panduan penggunaan CMS.

**Dokumen ini menjadi acuan kerja proyek. Perubahan ruang lingkup atau
keputusan teknis harus dicatat agar implementasi tetap konsisten.**
