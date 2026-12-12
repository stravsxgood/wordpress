# Fresh Consultant — Tema WordPress Pelatihan K3

Tema WordPress klasik (tanpa page builder) untuk situs pelatihan K3 **FRESH Consultant (PT Fresh Galang Mandiri)**, dibuat dari desain 3 halaman: Program Pelatihan, Detail Pelatihan, dan Pendaftaran Pelatihan.

## Fitur

- **Halaman Program Pelatihan** — hero slideshow otomatis tiap 5 detik (crossfade + indikator yang bisa diklik), filter (Kategori, Metode, Sertifikasi, Lokasi, Urutkan) yang langsung berlaku begitu pilihan diganti tanpa perlu klik tombol, section Sertifikasi & Non Sertifikasi dengan grid kartu yang masuk beranimasi bergelombang dan pagination yang benar-benar berfungsi.
- **Command palette (Ctrl+K)** — pencarian cepat ala aplikasi modern menggantikan search bar: tekan Ctrl+K atau ikon kaca pembesar di navbar, ketik untuk menyaring semua pelatihan dan navigasi halaman, navigasi dengan tombol panah + Enter, tutup dengan Esc.
- **Navbar floating pill** — navbar melayang berbentuk pill berbahan kaca blur (glassmorphism) yang mengecil halus saat halaman di-scroll; di mobile navigasi pindah ke **bottom tab bar berikon** (Beranda, Pelatihan, Cari, Daftar, Kontak) agar mudah dijangkau ibu jari.
- **Halaman Detail Pelatihan** — tombol kembali ke Program Pelatihan, judul + badge sertifikat, strip info tanggal/metode/kota, tab navigasi dengan scrollspy (Overview, Kurikulum, Persyaratan, Fasilitas, Training Method, Jadwal), accordion modul, tabel jadwal, form pendaftaran sticky, dan rekomendasi pelatihan lain.
- **Halaman Pendaftaran multi-step** — tombol kembali ke Beranda, 3 langkah (Informasi Pelatihan → Data Penanggung Jawab → Konfirmasi) dengan progress bar, validasi per langkah, dan ringkasan sebelum kirim.
- **Form berfungsi penuh** — validasi JavaScript + validasi ulang di server, field yang salah bergetar dengan pesan error yang meluncur muncul, notifikasi toast sukses/gagal, honeypot anti-spam, dan setiap pendaftaran yang masuk tersimpan di **WP Admin → Pendaftaran**.
- **Konten dinamis** — data pelatihan dikelola lewat Custom Post Type `pelatihan` + taksonomi filter + meta box detail (modul, persyaratan, fasilitas, metode, jadwal), bukan hardcode di template.
- **Responsif & animasi** — layout menyesuaikan tablet/HP (bottom tab bar, grid 1 kolom), animasi kartu masuk bergelombang saat scroll/reload, transisi hover kartu/tombol, accordion halus.
- **Konten demo otomatis** — saat tema pertama diaktifkan, contoh data pelatihan, halaman statis, dan menu langsung dibuat agar situs langsung tampil seperti desain.

## Teknologi

- WordPress 6.0+ (classic theme, PHP 7.4+)
- HTML5, CSS3 (custom properties, grid, flexbox — tanpa framework CSS)
- Vanilla JavaScript (tanpa jQuery)
- Font Poppins (Google Fonts)

## Cara Install

### Opsi A — Upload ZIP (paling cepat)

1. Zip folder tema ini sehingga strukturnya `fresh-consultant/style.css`, `fresh-consultant/functions.php`, dst.
2. Di WP Admin buka **Appearance → Themes → Add New → Upload Theme**, pilih file zip, lalu **Install Now**.
3. Klik **Activate**. Konten demo (pelatihan, halaman, menu) dibuat otomatis.

### Opsi B — Manual / Laragon (lokal)

1. Clone repo ini ke folder tema WordPress lokal:
   `git clone https://github.com/stravsxgood/wordpress.git fresh-consultant`
   lalu letakkan folder `fresh-consultant` di `wp-content/themes/`.
2. Buka WP Admin → **Appearance → Themes**, aktifkan **Fresh Consultant**.
3. Disarankan: **Settings → Permalinks** pilih **Post name** agar URL pelatihan rapi (`/pelatihan/nama-pelatihan/`).

Setelah aktivasi, halaman depan langsung menampilkan Program Pelatihan. Jika menu belum muncul, atur di **Appearance → Menus** (lokasi "Menu Utama" dan "Menu Footer").

## Cara Mengelola Konten

- **Tambah pelatihan:** WP Admin → **Pelatihan → Add New**. Isi judul, deskripsi (editor), featured image, lalu pilih Jenis (Sertifikasi/Non Sertifikasi), Kategori, Metode, dan Lokasi di panel kanan. Detail seperti tanggal, modul, persyaratan, fasilitas, training method, dan jadwal diisi di meta box **Detail Pelatihan** di bawah editor (formatnya dijelaskan di masing-masing field).
- **Lihat pendaftaran masuk:** WP Admin → **Pendaftaran**. Klik salah satu untuk melihat detail lengkap pengirim.
- **Logo:** ganti lewat **Appearance → Customize → Site Identity**. Jika kosong, tema memakai logo bawaan di `assets/img/logo.png`.

## Struktur Folder

```
fresh-consultant/
├── style.css                  # header tema
├── functions.php              # setup, enqueue, CPT & taksonomi
├── header.php / footer.php
├── front-page.php             # halaman Program Pelatihan (filter + daftar pelatihan)
├── single-pelatihan.php       # halaman detail pelatihan
├── page-pendaftaran.php       # template form pendaftaran multi-step
├── page.php / index.php / 404.php
├── template-parts/
│   └── card-pelatihan.php     # kartu pelatihan
├── inc/
│   ├── meta-box.php           # field detail pelatihan di editor
│   ├── form-handler.php       # proses submit form -> WP Admin
│   └── seed.php               # konten demo saat aktivasi pertama
└── assets/
    ├── css/main.css
    ├── js/main.js
    └── img/                   # logo & foto dari file desain
```

## Penggunaan AI

Sesuai ketentuan tes, berikut penjelasan transparan penggunaan AI dalam pengerjaan tema ini.

**Bagian yang dibantu AI (Silva/Claude):**

- Membedah 3 file desain (struktur section, warna, tipografi) dan menyusun rencana arsitektur tema.
- Menulis draf awal kode: template PHP (`front-page.php`, `single-pelatihan.php`, `page-pendaftaran.php`), `functions.php`, meta box, form handler, seeder konten demo, CSS responsif, dan JavaScript (accordion, scrollspy, validasi form, multi-step, toast).
- Memotong aset gambar (logo dan foto) dari file desain yang diberikan.
- Menyusun draf README ini.
- Membantu memperbaiki bug yang saya temukan saat tes lokal (logo tidak tampil karena latarnya tidak transparan, layout form pendaftaran rusak, opsi "Sertifikasi" dobel di dropdown) dan mengimplementasikan pengembangan UX yang saya minta (slideshow hero, tombol kembali, filter otomatis, navbar floating pill kaca yang mengecil saat scroll, command palette Ctrl+K, bottom tab bar mobile, animasi masuk kartu, dan animasi error form).

**Bagian yang saya kerjakan/perbaiki sendiri:**

- Menyiapkan WordPress lokal dari nol di Laragon (Quick app → WordPress), menginstal dan mengaktifkan tema, serta mengatur permalink ke Post name. Dari sini saya belajar bahwa konten demo baru dibuat saat tema benar-benar diaktifkan, bukan saat Live Preview.
- Menguji ketiga halaman secara manual dan menemukan masalahnya sendiri: logo tidak muncul di header/footer, layout form pendaftaran rusak (field terdorong dan tombol langkah lain ikut tampil), dan opsi "Sertifikasi" tampil dobel di dropdown filter. Perbaikan kodenya saya minta dibantu AI, lalu saya pasang dan verifikasi ulang hasilnya di lokal.
- Mengusulkan dan memutuskan pengembangan UX di luar desain awal: slideshow gambar hero otomatis (saya pilih interval 5 detik karena 10 detik terasa terlalu lama), tombol kembali di halaman detail dan pendaftaran, filter dropdown yang langsung berlaku saat diganti, dropdown Sertifikasi yang bersih berisi Semua / Sertifikasi / Non Sertifikasi, navbar floating pill berbahan kaca blur yang mengecil saat halaman di-scroll, command palette pencarian cepat (Ctrl+K) menggantikan search bar di navbar dan halaman program pelatihan, bottom tab bar berikon khusus mobile, dan menghapus search bar tambahan di bawah hero agar pintu pencarian tidak dobel dan membingungkan user.
- Menguji submit form pendaftaran sampai datanya masuk ke WP Admin → Pendaftaran dan notifikasi suksesnya muncul. Awalnya saya kira form-nya rusak karena tidak ada notifikasi dan data tidak masuk, ternyata penyebabnya saya mengetes dari dalam Customizer; setelah dicoba langsung lewat URL /pendaftaran/, data masuk dan notifikasi tampil.

**Keputusan yang saya ambil dari desain:**

- Di desain, dua kelompok modul sama-sama tertulis "Kelompok Dasar". Kelompok kedua saya beri nama "Kelompok Inti" karena isinya materi inti teori & praktik.
- Desain form pendaftaran hanya menampilkan Langkah 1. Langkah 2 (Data Penanggung Jawab) dan Langkah 3 (Konfirmasi + ringkasan) saya kembangkan mengikuti pola desain yang sama.
- Foto dan logo dipotong dari file desain agar tampilan sedekat mungkin dengan rancangan; untuk produksi sebaiknya diganti file aset asli beresolusi penuh.

## Lisensi

GNU General Public License v2 or later.
