# CV. Rizki Barokah — Corporate Landing Page (PHP, CSS, JS, IMG)

Website company profile & landing page maklon madu dan herbal untuk **CV. Rizki Barokah** (`perusahaanmaklonherbal.com`) dengan pendekatan desain korporat editorial formal.

## Struktur Folder

```
cv-rizki-barokah/
├── index.php                     # Halaman utama landing page (PHP + HTML5 semantik)
├── config/
│   └── site.php                  # Pengaturan profil perusahaan, nomor WhatsApp, helper SVG & CSRF
├── data/
│   └── content.php               # Data dinamis katalog produk, sertifikasi, alur, peta & artikel
├── includes/
│   ├── header.php                # Utility bar regulasi, sticky navbar & mobile drawer
│   └── footer.php                # Footer korporat, modal detail produk & modal baca artikel
├── api/
│   └── konsultasi.php            # Endpoint PHP penerima formulir konsultasi B2B (JSON + validasi CSRF)
├── storage/
│   ├── inquiries.json            # Penyimpanan otomatis data permintaan konsultasi masuk
│   └── .htaccess                 # Proteksi agar file JSON tidak dapat diakses langsung via browser
└── assets/
    ├── css/style.css             # Sistem desain UI/UX korporat & animasi transisi responsif
    ├── js/main.js                # Tab profil, filter katalog, stepper 5 tahap, simulator MOQ, peta interaktif, FAQ, modal & AJAX
    └── img/                      # Logo SVG, lencana sertifikasi, ekspedisi, dan aset gambar produk/fasilitas
```

## Cara Menjalankan di Komputer Lokal (Laragon / XAMPP)

1. Ekstrak folder `cv-rizki-barokah` ke direktori server PHP lokal Anda:
   - **Laragon:** `C:\laragon\www\cv-rizki-barokah` (atau `D:\laragon\www\cv-rizki-barokah`)
   - **XAMPP:** `C:\xampp\htdocs\cv-rizki-barokah`
2. Jalankan Apache pada Laragon/XAMPP.
3. Buka di browser: `http://localhost/cv-rizki-barokah/` (atau `http://cv-rizki-barokah.test/` di Laragon).

## Mengganti Foto Editorial (Opsional)

Di folder `assets/img/` sudah tersedia visual bawaan agar website langsung tampil rapi. Untuk menggantinya dengan 5 foto editorial yang telah disiapkan (atau foto asli pabrik/produk perusahaan), cukup simpan foto dengan nama file yang sama ke dalam `assets/img/`:

- `hero-lab.jpg` — Foto formulator / laboratorium R&D pada Hero
- `facility-production.jpg` — Foto fasilitas produksi higienis pada bagian Profil
- `produk-madu-murni.jpg` — Foto katalog Madu Hutan (bisa juga disalin untuk `produk-madu-budidaya.jpg` & `produk-madu-klanceng.jpg`)
- `produk-madu-herbal.jpg` — Foto katalog Madu + Herbal
- `konsultasi-b2b.jpg` — Foto sesi konsultasi B2B pada bagian Formulir

## Mengubah Nomor WhatsApp & Kontak

Edit file `config/site.php` pada bagian `$site['whatsapp_num']`, `$site['phone_display']`, `$site['email']`, dan `$site['address']`.

## Pembaruan Versi 2 (v2)

- Top utility bar di bagian paling atas halaman sudah dihapus (`includes/header.php`).
- Bagian Peta Distribusi (`#distribusi`) kini menampilkan gambar `assets/img/lokasi.png` secara penuh (*full-bleed*) dengan tombol pilihan wilayah interaktif di bawahnya.
- Gambar pada bagian Konsultasi B2B (`#konsultasi`) kini memanggil `assets/img/gambar perusahaan.png`.
- Kontras warna seluruh font (teks utama, label kecil, tab, placeholder form, dan teks pada latar gelap/footer) diperkuat agar jelas dan nyaman terbaca.
- **Catatan Penting:** File `lokasi.png` dan `gambar perusahaan.png` tidak disertakan ulang di dalam ZIP agar saat Anda mengekstrak ke folder proyek lokal, file asli milik Anda di `assets/img/` tetap aman dan tidak tertimpa.

## Pembaruan Versi 3 (v3)

- **Mitra Ekspedisi Berlogo Asli:** Kartu ekspedisi kini menampilkan logo gambar secara jelas untuk **TAM Cargo**, **LSJ Express**, **313 Express**, dan **Sentral Cargo** yang otomatis mendeteksi file `Tam Cargo`, `LSJ Express`, `313 Express`, dan `Sentral Cargo` (baik `.png`, `.jpg`, `.jpeg`, maupun `.webp`) di folder `assets/img/`.
- **Katalog Produk dengan Ikon Placeholder:** Seluruh kartu katalog produk (dan modal detail produk) sementara menggunakan bingkai ikon gambar yang bersih sehingga siap Anda ganti sendiri dengan foto produk asli kapan saja melalui `data/content.php` pada kolom `'image'`.
- **Slider Foto Fasilitas Produksi (`#profil`):** Bagian gambar fasilitas produksi kini menjadi slider interaktif (panah kiri/kanan, indikator slide, swipe mobile, dan auto-slide dengan jeda saat kursor di atasnya) yang memanggil `produksi`, `produksi2`, dan `produksi3` dari folder `assets/img/`.
- **Aman Saat Ekstrak:** File gambar milik Anda (`lokasi`, `gambar perusahaan`, `Tam Cargo`, `LSJ Express`, `313 Express`, `Sentral Cargo`, `produksi`, `produksi2`, `produksi3`) tidak disertakan ulang di dalam ZIP agar tidak menimpa file asli yang sudah Anda taruh di `assets/img/`.

## Pembaruan Versi 4 (v4)

- **Peta Distribusi Full-Width:** Bagian `#distribusi` kini menampilkan gambar `lokasi.png` secara penuh (*full-width*) tanpa panel keterangan wilayah di samping maupun tombol wilayah di bawahnya, langsung diikuti kartu logo Mitra Ekspedisi.
- **Bagian Simulasi Rencana Dihapus:** Blok kalkulator simulasi MOQ (`#estimator`) serta seluruh tautannya di navbar, hero, dan footer telah dibersihkan agar alur halaman lebih fokus dan ringkas.
- **Formulir Konsultasi Kosong dengan Placeholder Transparan:** Seluruh kolom formulir (Nama Lengkap, Alamat Email, Nama Merek/Perusahaan, Nomor WhatsApp Aktif, Kategori Produk, Target Kuantitas Awal, dan Detail Konsep) dimulai dalam kondisi benar-benar kosong dengan teks petunjuk (*placeholder*) transparan lembut yang langsung hilang saat mengetik. Backend `api/konsultasi.php` turut mendukung kolom Email.
- **Optimasi Responsive Laptop & Handphone:** Penataan ulang breakpoint untuk layar laptop (1025px–1220px), tablet (≤1024px), dan handphone (≤680px & ≤375px), termasuk filter katalog *swipeable*, grid logo ekspedisi 2×2 rapi di HP, ukuran font input 16px agar tidak auto-zoom di HP, dan `scroll-margin-top` agar judul section tidak tertutup header saat diklik.
- **Aset Lengkap Siap Pakai:** Seluruh file gambar asli Anda (`lokasi.png`, `gambar perusahaan.png`, `produksi.png`, `produksi2.png`, `produksi3.png`, `Tam Cargo.png`, `LSJ Express.png`, `313 Express.png`, `Sentral Cargo.png`) sudah termasuk lengkap di dalam paket ZIP ini.

## Pembaruan Versi 5 (v5)

- **Logo Sertifikasi Berbentuk Bulat:** Bagian Sertifikasi menampilkan 4 logo resmi Anda (`bpom.png`, `halal.png`, `nkv.png`, `haccp.png`) dalam bingkai bundar rapi (`border-radius: 50%`) sehingga latar belakang bawaan menyatu dengan rapi.
- **4 Ikon Bulat Bootstrap Icons (`#peluang-bisnis`):** Menambahkan bagian *Mengapa Harus Memilih Bisnis Maklon Madu & Herbal?* menggunakan **Bootstrap Icons** (`bi-graph-up-arrow`, `bi-people-fill`, `bi-piggy-bank-fill`, `bi-heart-pulse-fill`) untuk *Permintaan Produk Tinggi*, *Luasnya Potensi Pasar*, *Biaya Investasi Rendah*, dan *Tren Gaya Hidup Sehat*.
- **Penyesuaian Teks Resmi CV. Rizki Barokah:** Seluruh konten profil, keunggulan (MOQ rendah minimal 100 botol, pengemasan berstandar HACCP, BONUS Marketing Kit, proses produksi cepat, diskon menarik), serta 4 pilar layanan (MOQ Rendah & Harga Kompetitif, Bahan Baku Berkualitas Tinggi, Gratis Konsultasi & Sampel Produk, Fasilitas Lengkap termasuk desain label, foto, dan video produk) telah disesuaikan dengan materi resmi perusahaan.
- **Bagian Alur Maklon Lebih Terang & Tajam (`#alur-maklon`):** Latar belakang diubah menjadi hijau korporat yang lebih cerah (`#245746` → `#2F6E59`) dengan font putih murni dan aksen emas cerah (`#FFE19C`) yang tajam dan mudah dibaca.

## Pembaruan Versi 6 (v6)

- **Ikon Biaya Investasi Rendah Lebih Sopan & Profesional:** Mengganti ikon celengan babi (`bi-piggy-bank-fill`) menjadi ikon tumpukan uang/modal (`bi-cash-stack`) dari Bootstrap Icons.
- **Section Video Maklon (`#video-maklon`):** Menambahkan galeri 3 kolom video vertikal (9:16) yang memanggil `assets/img/video1.mp4`, `assets/img/video2.mp4`, dan `assets/img/video3.mp4` dengan pemutar HTML5 responsif dan fitur otomatis menjeda video lain saat satu video diputar.
- **Foto Asli Produksi Madu pada Hero (`#beranda`):** Mengganti ilustrasi sebelumnya dengan foto asli produksi/panen madu murni beresolusi tinggi (sumber Pexels) dengan *fallback* otomatis ke `assets/img/produksi.png` saat offline, serta mendukung penggantian lokal cukup dengan menaruh file `hero-produksi.jpg`/`.png` di `assets/img/`.
- **Catatan Video:** File `video1.mp4`, `video2.mp4`, dan `video3.mp4` sengaja tidak disertakan ulang di dalam ZIP agar file video asli Anda di `D:\laragon\www\cv-rizki-barokah\assets\img\` tetap aman dan tidak tertimpa saat mengekstrak.

## Pembaruan Versi 7 (v7)

- **Menu Header Partnership (Mega-Menu 4 Kartu & Mobile Accordion):** Menambahkan item **Partnership ▾** di header (sebelah Beranda) yang membuka dropdown 4 kartu horizontal saat diarahkan kursor atau diklik:
  1. **Maklon Herbal**
  2. **Maklon Madu**
  3. **Curah**
  4. **Reseller**
- **Mudah Ganti Link Tujuan:** Seluruh tautan untuk keempat kartu Partnership dipusatkan dalam array `$partnership_links` di file `config/site.php`. Cukup ganti `'url' => '#'` dengan URL website tujuan Anda, maka menu desktop maupun mobile otomatis terhubung.
- **Perubahan Anda Terjaga:** Edit terbaru pada `index.php` (penghapusan kotak melayang Hero) serta seluruh foto/logo PNG Anda tetap dipertahankan. File `video1.mp4`, `video2.mp4`, dan `video3.mp4` tidak disertakan ulang di dalam ZIP agar ukuran file tetap ringan (~2 MB) dan tidak menimpa video asli di folder lokal Anda.
