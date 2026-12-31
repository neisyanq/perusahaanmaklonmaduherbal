<?php
declare(strict_types=1);

$certifications = [
    [
        'code'  => 'BPOM RI',
        'label' => 'Tersertifikasi Badan POM',
        'badge' => find_asset_image('bpom', 'assets/img/bpom.png'),
        'desc'  => 'Bahan baku madu & herbal terpilih tersertifikasi Badan POM disertai pendampingan pengurusan izin edar resmi atas nama merek Anda.',
    ],
    [
        'code'  => 'HALAL INDONESIA',
        'label' => 'Sertifikasi Halal Resmi',
        'badge' => find_asset_image('halal', 'assets/img/halal.png'),
        'desc'  => 'Seluruh proses produksi, bahan baku, dan rantai pasok telah tersertifikasi Halal resmi untuk menjamin keamanan konsumsi.',
    ],
    [
        'code'  => 'NKV',
        'label' => 'Nomor Kontrol Veteriner',
        'badge' => find_asset_image('nkv', 'assets/img/nkv.png'),
        'desc'  => 'Bukti tertulis pemenuhan standar higiene dan sanitasi unit usaha pengolahan produk pangan asal hewan/lebah.',
    ],
    [
        'code'  => 'HACCP',
        'label' => 'Standar Keamanan Pangan',
        'badge' => find_asset_image('haccp', 'assets/img/haccp.png'),
        'desc'  => 'Pembuatan dan pengemasan produk secara higienis dengan metode berstandar HACCP (Hazard Analysis and Critical Control Points).',
    ],
];

$business_opportunities = [
    [
        'bi'    => 'bi-graph-up-arrow',
        'title' => 'Permintaan Produk Tinggi',
        'text'  => 'Produk madu dan herbal menjadi kebutuhan konsumsi harian lintas usia dengan permintaan pasar yang tinggi dan stabil.',
    ],
    [
        'bi'    => 'bi-people-fill',
        'title' => 'Luasnya Potensi Pasar',
        'text'  => 'Menjangkau segmen keluarga, anak-anak, dewasa, hingga formulasi khusus di seluruh wilayah Indonesia.',
    ],
    [
        'bi'    => 'bi-cash-stack',
        'title' => 'Biaya Investasi Rendah',
        'text'  => 'Cukup mulai dari MOQ rendah minimal 100 pcs/botol tanpa perlu membangun pabrik maupun membeli mesin produksi sendiri.',
    ],
    [
        'bi'    => 'bi-heart-pulse-fill',
        'title' => 'Tren Gaya Hidup Sehat',
        'text'  => 'Kesadaran masyarakat akan kesehatan alami dan produk herbal legal berstandar terus meningkat sepanjang masa.',
    ],
];


$facility_slides = [
    [
        'image'   => find_asset_image('produksi', 'assets/img/produksi.jpg'),
        'tag'     => 'FASILITAS PRODUKSI · 01 / 03',
        'title'   => 'Lini Pengisian Otomatis & Higienis',
        'caption' => 'Proses pengisian botol dan pencampuran batch dilakukan secara presisi di ruang produksi higienis terstandar.',
    ],
    [
        'image'   => find_asset_image('produksi2', 'assets/img/produksi2.jpg'),
        'tag'     => 'KURASI BAHAN BAKU · 02 / 03',
        'title'   => 'Seleksi Bahan Baku Madu Murni',
        'caption' => 'Pengawasan langsung dari sumber panen lebah terpercaya untuk menjaga keaslian enzim dan mutu nutrisi alami.',
    ],
    [
        'image'   => find_asset_image('produksi3', 'assets/img/produksi3.jpg'),
        'tag'     => 'QUALITY CONTROL · 03 / 03',
        'title'   => 'Inspeksi Batch & Pengemasan CPOTB / HACCP',
        'caption' => 'Setiap botol melalui pemeriksaan mutu visual, sanitasi segel, dan kontrol kelayakan sebelum pengiriman nasional.',
    ],
];

$profile_tabs = [
    'keunggulan' => [
        'tab_label' => 'Profil & Keunggulan Utama',
        'lead'      => 'CV. Rizki Barokah merupakan perusahaan yang bergerak di bidang jasa maklon madu dan herbal yang telah tersertifikasi oleh BPOM, Halal, dan NKV serta didukung dengan SDM yang profesional dan terampil.',
        'secondary' => 'Kami membuat produk secara higienis dengan metode berstandar HACCP (Hazard Analysis and Critical Control Point). Kami juga memiliki tim ahli di bidang desain produk, riset dan pengembangan produk, serta apoteker berkompeten yang dapat menyesuaikan dan memberi inovasi produk sesuai keinginan konsumen.',
        'points'    => [
            [
                'bi'    => 'bi-box-seam-fill',
                'title' => 'MOQ Rendah Minimal 100 Botol',
                'text'  => 'Mulai bangun merek madu dan herbal sendiri secara ringan tanpa beban stok berlebih.',
            ],
            [
                'bi'    => 'bi-shield-fill-check',
                'title' => 'Pengemasan Berstandar HACCP',
                'text'  => 'Proses pengolahan dan pengemasan higienis demi menjaga mutu serta keamanan pangan.',
            ],
            [
                'bi'    => 'bi-camera-reels-fill',
                'title' => 'BONUS Marketing Kit',
                'text'  => 'Dukungan desain label, foto produk, dan video produk siap pakai sebagai bahan pemasaran.',
            ],
            [
                'bi'    => 'bi-lightning-charge-fill',
                'title' => 'Proses Produksi Cepat',
                'text'  => 'Didukung SDM terampil dan lini produksi terjadwal agar produk Anda segera siap edar.',
            ],
            [
                'bi'    => 'bi-tags-fill',
                'title' => 'Dapatkan Diskon Menarik',
                'text'  => 'Penawaran harga maklon kompetitif serta promo menarik untuk mendukung margin bisnis Anda.',
            ],
        ],
    ],
    'layanan' => [
        'tab_label' => '4 Pilar Layanan Maklon',
        'lead'      => 'Setiap kemitraan maklon di CV. Rizki Barokah dirancang agar pemula maupun pemilik merek berpengalaman dapat meluncurkan produk berkualitas tinggi dengan alur yang mudah, cepat, dan terarah.',
        'secondary' => 'Berikut empat keunggulan layanan utama yang Anda peroleh saat bermitra bersama tim kami:',
        'points'    => [
            [
                'bi'    => 'bi-cash-coin',
                'title' => 'MOQ Rendah & Harga Kompetitif',
                'text'  => 'Hanya dengan minimal 100 pcs saja, Anda sudah bisa memiliki produk dengan brand sendiri. Sangat cocok untuk pemula yang ingin punya produk sendiri.',
            ],
            [
                'bi'    => 'bi-flower1',
                'title' => 'Bahan Baku Berkualitas Tinggi',
                'text'  => 'Kami hanya menggunakan bahan baku dengan kualitas terbaik di kelasnya, madu dan herbal terpilih yang telah tersertifikasi Badan POM, serta diproses higienis berstandar HACCP.',
            ],
            [
                'bi'    => 'bi-chat-dots-fill',
                'title' => 'Gratis Konsultasi & Sampel Produk',
                'text'  => 'Konsultasikan kebutuhan produk Anda dengan tim customer service kami untuk menciptakan produk sesuai keinginan dan dapatkan free sample produk sesuai hasil konsultasi.',
            ],
            [
                'bi'    => 'bi-building-check',
                'title' => 'Fasilitas Lengkap',
                'text'  => 'Kami membantu pembuatan perizinan dengan syarat mudah dan cepat, membantu menentukan produk yang tepat, hingga desain label, foto produk, dan video produk sebagai bahan marketing.',
            ],
        ],
    ],
    'tim_ahli' => [
        'tab_label' => 'Tim Ahli, R&D & Legalitas',
        'lead'      => 'Kualitas dan daya saing produk kesehatan Anda ditopang oleh kolaborasi lintas keahlian — mulai dari apoteker berkompeten, peneliti formulasi (R&D), hingga tim kreatif desain produk.',
        'secondary' => 'Seluruh dokumen regulasi dan hak merek klien dikelola secara transparan agar produk Anda siap masuk pasar ritel, apotek, maupun marketplace nasional.',
        'points'    => [
            [
                'bi'    => 'bi-capsule-pill',
                'title' => 'Apoteker & Tim R&D Berkompeten',
                'text'  => 'Meracik formulasi madu dan herbal inovatif sesuai khasiat, rasa, serta profil konsumen target Anda.',
            ],
            [
                'bi'    => 'bi-file-earmark-check-fill',
                'title' => 'Perizinan Mudah & Cepat',
                'text'  => 'Pendampingan pengurusan izin edar BPOM RI, Sertifikasi Halal, NKV, dan kesiapan standar HACCP.',
            ],
            [
                'bi'    => 'bi-palette-fill',
                'title' => 'Tim Desain Produk & Konten',
                'text'  => 'Penyusunan desain label patuh regulasi disertai foto dan video produk sebagai aset promosi brand.',
            ],
            [
                'bi'    => 'bi-lock-fill',
                'title' => 'Kerahasiaan Formula & Merek',
                'text'  => 'Hak merek sepenuhnya milik Anda dengan jaminan kerahasiaan formula eksklusif di setiap batch produksi.',
            ],
        ],
    ],
];

$catalog_categories = [
    'all'           => 'Semua Kategori',
    'madu-hutan'    => 'Madu Hutan',
    'madu-budidaya' => 'Madu Budidaya',
    'madu-klanceng' => 'Madu Klanceng',
    'madu-herbal'   => 'Madu + Herbal',
];

$catalog_products = [
    [
        'id'              => 'madu-hutan-nusantara',
        'code'            => 'SKU-01',
        'category'        => 'madu-hutan',
        'category_label'  => 'Madu Hutan',
        'title'           => 'Madu Hutan Murni Nusantara',
        'subtitle'        => 'Panen lestari lebah liar Apis dorsata dari ekosistem hutan Indonesia.',
        'image'           => '',
        'moq'             => 'MOQ 100 Pcs',
        'lead_time'       => '14 – 21 Hari Kerja',
        'legal_status'    => 'Siap BPOM RI, Halal MUI & NKV',
        'packaging'       => 'Botol Kaca / PET Food-Grade 250g, 350g, 500g, 1kg',
        'variants'        => ['Madu Hutan Sumatera', 'Madu Hutan Kalimantan', 'Madu Hutan Sumbawa', 'Madu Hutan Riau'],
        'description'     => 'Madu hutan alami dengan profil enzim aktif dan karakter aroma flora hutan yang kuat. Diproses secara higienis melalui penyaringan bertingkat tanpa mengurangi kandungan nutrisi alaminya.',
        'highlights'      => ['Pengujian kadar air & kemurnian per batch', 'Tersedia opsi raw honey maupun filtrasi halus', 'Cocok untuk segmen premium & kesehatan keluarga'],
    ],
    [
        'id'              => 'madu-hutan-pahit',
        'code'            => 'SKU-02',
        'category'        => 'madu-hutan',
        'category_label'  => 'Madu Hutan',
        'title'           => 'Madu Hutan Pahit Alami',
        'subtitle'        => 'Madu berwarna gelap kaya alkaloid alami dari nektar mahoni & pelawan.',
        'image'           => '',
        'moq'             => 'MOQ 100 Pcs',
        'lead_time'       => '14 – 21 Hari Kerja',
        'legal_status'    => 'Siap BPOM RI & Halal MUI',
        'packaging'       => 'Botol Kaca Amber / PET 280g, 350g, 470g',
        'variants'        => ['Madu Pahit Pelawan', 'Madu Pahit Mahoni', 'Madu Hitam Pahit Plus Propolis'],
        'description'     => 'Varian dengan peminat khusus di segmen dewasa dan pemeliharaan stamina harian. Karakter rasa pahit alami yang seimbang serta stabilitas warna yang konsisten untuk produksi skala merek.',
        'highlights'      => ['Segmen pasar loyal dengan repeat order tinggi', 'Dapat dikombinasikan dengan ekstrak sambiloto atau brotowali', 'Kemasan kedap udara menjaga stabilitas viskositas'],
    ],
    [
        'id'              => 'madu-budidaya-monoflora',
        'code'            => 'SKU-03',
        'category'        => 'madu-budidaya',
        'category_label'  => 'Madu Budidaya',
        'title'           => 'Madu Budidaya Monoflora',
        'subtitle'        => 'Nektar tunggal terseleksi dengan profil rasa lembut dan konsisten.',
        'image'           => '',
        'moq'             => 'MOQ 100 Pcs',
        'lead_time'       => '10 – 14 Hari Kerja',
        'legal_status'    => 'Siap BPOM RI, Halal MUI & NKV',
        'packaging'       => 'Botol Kaca Jar, Botol Flip-Top, Squeeze Bottle, Sachet',
        'variants'        => ['Madu Randu', 'Madu Kelengkeng', 'Madu Kaliandra', 'Madu Karet'],
        'description'     => 'Dihasilkan dari peternakan lebah binaan dengan kontrol musim bunga yang terjaga. Warna keemasan jernih dan rasa yang ramah di lidah menjadikannya produk unggulan untuk pasar ritel maupun keluarga.',
        'highlights'      => ['Ketersediaan pasokan stabil sepanjang tahun', 'Aroma floral lembut cocok untuk konsumsi harian & anak', 'Mendukung format kemasan praktis sachet hingga jar'],
    ],
    [
        'id'              => 'madu-budidaya-multiflora',
        'code'            => 'SKU-04',
        'category'        => 'madu-budidaya',
        'category_label'  => 'Madu Budidaya',
        'title'           => 'Madu Budidaya Multiflora',
        'subtitle'        => 'Perpaduan beragam nektar bunga alami dengan keseimbangan nutrisi harian.',
        'image'           => '',
        'moq'             => 'MOQ 100 Pcs',
        'lead_time'       => '10 – 14 Hari Kerja',
        'legal_status'    => 'Siap BPOM RI, Halal MUI & NKV',
        'packaging'       => 'Botol 250g, 500g, 1kg, Jerigen Curah B2B',
        'variants'        => ['Madu Multiflora Harian', 'Madu Multiflora Royal Jelly', 'Madu Multiflora Bee Pollen'],
        'description'     => 'Solusi produk inti (hero SKU) yang paling cepat diterima pasar massal. Struktur harga bahan baku yang efisien memberi ruang margin optimal bagi brand owner maupun distributor.',
        'highlights'      => ['Ideal sebagai produk pembuka lini merek baru', 'Konsistensi warna dan kemanisan terkontrol', 'Tersedia opsi formulasi tambahan bee pollen'],
    ],
    [
        'id'              => 'madu-klanceng-trigona',
        'code'            => 'SKU-05',
        'category'        => 'madu-klanceng',
        'category_label'  => 'Madu Klanceng',
        'title'           => 'Madu Klanceng (Trigona) & Propolis',
        'subtitle'        => 'Madu lebah tanpa sengat bercita rasa asam-manis segar kaya antioksidan.',
        'image'           => '',
        'moq'             => 'MOQ 100 Pcs',
        'lead_time'       => '14 – 21 Hari Kerja',
        'legal_status'    => 'Siap BPOM RI, Halal MUI & NKV',
        'packaging'       => 'Botol Kaca Apothecary 150ml, 250ml, 330ml',
        'variants'        => ['Madu Klanceng Murni (Itama / Biroi)', 'Madu Klanceng Plus Propolis', 'Madu Klanceng Herbal Imunitas'],
        'description'     => 'Memiliki nilai jual premium berkat kandungan polifenol, propolis alami, dan karakter rasa unik. Penanganan suhu ruang terkendali memastikan gas alami madu klanceng tetap aman selama distribusi.',
        'highlights'      => ['Positioning kelas atas dengan nilai tambah tinggi', 'Teknik pengemasan khusus mencegah tekanan berlebih', 'Pilihan kemasan kaca elegan untuk segmen wellness'],
    ],
    [
        'id'              => 'madu-herbal-lambung',
        'code'            => 'SKU-06',
        'category'        => 'madu-herbal',
        'category_label'  => 'Madu + Herbal',
        'title'           => 'Madu Herbal Pencernaan & Lambung',
        'subtitle'        => 'Sinergi madu murni dengan ekstrak rimpang kunyit, temulawak, dan jahe.',
        'image'           => '',
        'moq'             => 'MOQ 100 Pcs',
        'lead_time'       => '14 – 28 Hari Kerja',
        'legal_status'    => 'Siap Registrasi BPOM TR & Halal MUI',
        'packaging'       => 'Botol 280g / 350g + Dus Kemasan Eksklusif',
        'variants'        => ['Madu Asam Lambung & Maag', 'Madu Kunyit Temulawak', 'Madu Jahe Merah & Kayu Manis'],
        'description'     => 'Salah satu kategori maklon dengan permintaan tertinggi di kanal marketplace dan apotek. Diformulasikan untuk kenyamanan rasa tanpa meninggalkan endapan kasar atau aroma langu berlebih.',
        'highlights'      => ['Tekstur homogen dengan ekstraksi herbal terstandar', 'Rasa tetap nyaman dikonsumsi rutin', 'Didukung panduan klaim kemasan sesuai kaidah BPOM'],
    ],
    [
        'id'              => 'madu-herbal-keluarga',
        'code'            => 'SKU-07',
        'category'        => 'madu-herbal',
        'category_label'  => 'Madu + Herbal',
        'title'           => 'Madu Herbal Anak, Imunitas & Gurah',
        'subtitle'        => 'Formulasi fungsional untuk daya tahan tubuh, tumbuh kembang, dan pernapasan.',
        'image'           => '',
        'moq'             => 'MOQ 100 Pcs',
        'lead_time'       => '14 – 28 Hari Kerja',
        'legal_status'    => 'Siap Registrasi BPOM TR/MD & Halal MUI',
        'packaging'       => 'Botol 130ml, 175ml, 280g + Sendok Takar Opsional',
        'variants'        => ['Madu Anak & Kecerdasan (Pegagan/Albumin)', 'Madu Gurah & Pernapasan (Mint/Senggugu)', 'Madu Habbatussauda & Sari Kurma'],
        'description'     => 'Dirancang khusus mengikuti preferensi konsumen keluarga Indonesia. Tim R&D kami menyeimbangkan manfaat ekstrak herbal pilihan dengan cita rasa lembut agar disukai anak-anak hingga orang dewasa.',
        'highlights'      => ['Komposisi fleksibel mengikuti konsep brand Anda', 'Tersedia varian rasa buah alami untuk lini anak', 'Uji stabilitas warna dan kekentalan sebelum produksi massal'],
    ],
    [
        'id'              => 'madu-herbal-spesifik',
        'code'            => 'SKU-08',
        'category'        => 'madu-herbal',
        'category_label'  => 'Madu + Herbal',
        'title'           => 'Madu Herbal Kebugaran & Formula Khusus',
        'subtitle'        => 'Lini khusus program berat badan, kesuburan, hingga vitalitas dewasa.',
        'image'           => '',
        'moq'             => 'MOQ 100 Pcs',
        'lead_time'       => '14 – 28 Hari Kerja',
        'legal_status'    => 'Siap Registrasi BPOM TR & Halal MUI',
        'packaging'       => 'Botol 250g, 350g, Sachet Box Eksklusif',
        'variants'        => ['Madu Gemuk Badan (Temulawak & Royal Jelly)', 'Madu Diet & Pelangsing (Jati Belanda/Teh Hijau)', 'Madu Subur Kandungan / Promil', 'Madu Stamina Pria (Pasak Bumi & Purwoceng)'],
        'description'     => 'Membuka peluang penetrasi di ceruk pasar (niche market) dengan daya beli tinggi. Setiap formula dikembangkan menggunakan bahan herbal legal bebas BKO (Bahan Kimia Obat) untuk keberlanjutan bisnis jangka panjang.',
        'highlights'      => ['100% bebas Bahan Kimia Obat (BKO)', 'Diferensiasi formula khusus untuk brand eksklusif', 'Dukungan penuh mock-up kemasan primer & sekunder'],
    ],
];


$maklon_videos = [
    [
        'num'     => '01',
        'tag'     => 'PROSES PRODUKSI',
        'title'   => 'Tanpa Ribet Produksi Sendiri',
        'caption' => 'Gambaran kesiapan fasilitas botol, lini produksi higienis, dan kepatuhan standar BPOM, Halal, NKV & HACCP.',
        'src'     => 'assets/img/video1.mp4',
        'poster'  => find_asset_image('produksi', 'assets/img/produksi.png'),
    ],
    [
        'num'     => '02',
        'tag'     => 'BANGUN MEREK ANDA',
        'title'   => 'Mulai Brand Madu & Herbal Sekarang',
        'caption' => 'Bangun merek kesehatan sendiri mulai MOQ rendah 100 botol dengan pendampingan tim R&D dan apoteker ahli.',
        'src'     => 'assets/img/video2.mp4',
        'poster'  => find_asset_image('produksi2', 'assets/img/produksi2.png'),
    ],
    [
        'num'     => '03',
        'tag'     => 'PENGEMASAN & KIRIM',
        'title'   => 'Kemasan Rapi Siap Distribusi Nasional',
        'caption' => 'Standar pengemasan karton master aman untuk pengiriman ke gudang mitra di seluruh wilayah Indonesia.',
        'src'     => 'assets/img/video3.mp4',
        'poster'  => find_asset_image('produksi3', 'assets/img/produksi3.png'),
    ],
];

$maklon_steps = [
    [
        'num'         => '01',
        'title'       => 'Konsultasi Konsep & Segmen',
        'duration'    => '1 – 2 Hari',
        'summary'     => 'Diskusi mendalam mengenai target pasar, konsep produk, kisaran HPP, serta proyeksi volume awal (mulai MOQ 100 pcs).',
        'deliverable' => 'Ringkasan spesifikasi produk & estimasi penawaran awal.',
    ],
    [
        'num'         => '02',
        'title'       => 'Formulasi & Pembuatan Sampel R&D',
        'duration'    => '5 – 7 Hari',
        'summary'     => 'Tim R&D meracik sampel sesuai karakter rasa, warna, viskositas, dan komposisi herbal yang diinginkan hingga disetujui klien.',
        'deliverable' => 'Sampel fisik produk untuk evaluasi organoleptik & persetujuan formula.',
    ],
    [
        'num'         => '03',
        'title'       => 'Desain Kemasan & Legalitas Resmi',
        'duration'    => 'Paralel / Sesuai Regulasi',
        'summary'     => 'Penyiapan desain label patuh regulasi serta pengurusan perizinan BPOM RI, Halal MUI/BPJPH, dan pendampingan HKI merek.',
        'deliverable' => 'Final artwork kemasan siap cetak & dokumen registrasi izin edar.',
    ],
    [
        'num'         => '04',
        'title'       => 'Produksi Massal & Quality Control',
        'duration'    => '10 – 14 Hari',
        'summary'     => 'Proses pencampuran, pengisian higienis, penyegelan induksi, dan pelabelan di bawah pengawasan mutu standar HACCP & NKV.',
        'deliverable' => 'Batch produk jadi lulus inspeksi mutu internal.',
    ],
    [
        'num'         => '05',
        'title'       => 'Pengemasan & Pengiriman Nasional',
        'duration'    => '2 – 6 Hari',
        'summary'     => 'Pengepakan karton master berstandar ekspedisi kargo dan pengiriman aman ke gudang klien di seluruh wilayah Indonesia.',
        'deliverable' => 'Nomor resi kargo resmi & dokumentasi serah terima pengiriman.',
    ],
];


$logistics_partners = [
    [
        'name' => 'TAM Cargo',
        'img'  => find_asset_image('Tam Cargo', 'assets/img/Tam%20Cargo.png'),
        'tag'  => 'DARAT & UDARA',
        'note' => 'Pengiriman kargo terjadwal dengan jangkauan luas untuk distribusi partai kecil hingga besar.',
    ],
    [
        'name' => 'LSJ Express',
        'img'  => find_asset_image('LSJ Express', 'assets/img/LSJ%20Express.png'),
        'tag'  => 'ANTARPULAU',
        'note' => 'Spesialis pengiriman kargo darat dan laut menuju Sumatera, Kalimantan, hingga Sulawesi.',
    ],
    [
        'name' => '313 Express',
        'img'  => find_asset_image('313 Express', 'assets/img/313%20Express.png'),
        'tag'  => 'KARGO KARTON',
        'note' => 'Solusi ekspedisi ekonomis dan tepat waktu untuk kebutuhan restock rutin mitra merek.',
    ],
    [
        'name' => 'Sentral Cargo',
        'img'  => find_asset_image('Sentral Cargo', 'assets/img/Sentral%20Cargo.png'),
        'tag'  => 'PROTEKSI KACA',
        'note' => 'Penanganan khusus produk kemasan kaca, botol cairan pangan, dan karton master nasional.',
    ],
];

$articles = [
    [
        'id'       => 'panduan-memulai-brand-madu-moq-100',
        'category' => 'STRATEGI BISNIS',
        'date'     => 'Desember 2026',
        'read'     => '4 Menit Baca',
        'title'    => 'Strategi Memulai Merek Madu Herbal Sendiri dengan MOQ Terukur',
        'excerpt'  => 'Bagaimana pelaku usaha menguji validasi pasar menggunakan produksi awal 100 pcs sebelum meningkatkan skala distribusi nasional.',
        'body'     => [
            'Membangun merek produk kesehatan tidak lagi menuntut investasi miliaran rupiah untuk mendirikan fasilitas pabrik sendiri. Dengan model maklon (contract manufacturing), pemilik merek dapat memusatkan sumber daya pada riset audiens, identitas visual, dan kanal penjualan.',
            'Langkah paling bijak bagi merek rintisan adalah memilih satu hingga dua varian utama dengan permintaan pasar yang jelas — misalnya Madu Herbal Lambung atau Madu Hutan Murni — lalu memanfaatkan batas MOQ 100 pcs untuk melakukan uji respons konsumen secara langsung.',
            'Setelah mendapatkan umpan balik pasar mengenai kemasan, ukuran bersih, dan harga jual ideal, kapasitas produksi dapat segera ditingkatkan bersama tim manufaktur tanpa perlu mengubah standar kualitas formula yang telah disepakati.',
        ],
    ],
    [
        'id'       => 'pentingnya-bpom-halal-nkv-haccp',
        'category' => 'REGULASI & MUTU',
        'date'     => 'November 2026',
        'read'     => '5 Menit Baca',
        'title'    => 'Memahami Peran BPOM RI, Halal MUI, NKV, dan HACCP pada Produk Madu',
        'excerpt'  => 'Empat pilar sertifikasi yang membedakan produk madu kemasan standar industri dengan produk curah tanpa jaminan mutu.',
        'body'     => [
            'Konsumen Indonesia kini semakin selektif sebelum membeli produk konsumsi rutin seperti madu dan herbal. Nomor izin edar BPOM RI dan sertifikasi Halal BPJPH/MUI bukan sekadar formalitas administratif, melainkan prasyarat mutlak untuk menembus marketplace resmi, apotek, dan ritel modern.',
            'Di sisi hulu manufaktur, kepemilikan Nomor Kontrol Veteriner (NKV) memastikan fasilitas pengolahan madu memenuhi kaidah higiene sanitasi produk asal hewan. Sementara penerapan prinsip HACCP (Hazard Analysis and Critical Control Points) menjamin setiap titik rawan kontaminasi telah teridentifikasi dan dikendalikan.',
            'Memilih mitra maklon yang telah memiliki kesiapan sistem mutu tersebut akan mempercepat proses registrasi merek Anda sekaligus melindungi reputasi bisnis dalam jangka panjang.',
        ],
    ],
    [
        'id'       => 'memilih-kemasan-madu-herbal-profesional',
        'category' => 'PENGEMBANGAN PRODUK',
        'date'     => 'Oktober 2026',
        'read'     => '4 Menit Baca',
        'title'    => 'Panduan Pemilihan Kemasan Kaca vs PET Food-Grade untuk Pengiriman Kargo',
        'excerpt'  => 'Pertimbangan teknis mengenai viskositas madu, proteksi cahaya pada ekstrak herbal, dan efisiensi ongkos kirim antarpulau.',
        'body'     => [
            'Pemilihan material kemasan sangat memengaruhi persepsi kelas merek sekaligus efisiensi logistik. Botol kaca bening atau amber menghadirkan kesan apothecary yang premium serta kedap oksigen, sangat sesuai untuk Madu Klanceng dan Madu Hutan kelas atas.',
            'Sebaliknya, botol PET food-grade berketebalan tinggi unggul dari sisi bobot ringan dan ketahanan benturan selama distribusi kargo antarpulau — menjadikannya pilihan populer untuk brand dengan volume pengiriman marketplace harian yang tinggi.',
            'Apapun pilihan botolnya, pastikan penggunaan segel induksi (induction seal) dan shrink wrap pada tutup agar produk terlindungi dari kebocoran serta menjaga kepercayaan pembeli saat paket dibuka.',
        ],
    ],
];

$faqs = [
    [
        'q' => 'Berapa jumlah minimum pemesanan (MOQ) maklon di CV. Rizki Barokah?',
        'a' => 'Hanya dengan minimal 100 botol/pcs saja, Anda sudah bisa memiliki produk madu atau herbal dengan merek sendiri. Skema ini sangat cocok untuk pemula maupun pemilik brand yang ingin menambah varian baru.',
    ],
    [
        'q' => 'Apakah saya harus sudah memiliki izin BPOM dan merek sendiri sebelum memulai?',
        'a' => 'Tidak wajib di awal. Tim regulasi kami siap mendampingi mulai dari pengecekan nama merek (HKI), penyusunan berkas izin edar BPOM RI, hingga sertifikasi Halal MUI/BPJPH atas nama merek Anda.',
    ],
    [
        'q' => 'Apakah saya bisa meminta formula khusus (custom) dan sampel terlebih dahulu?',
        'a' => 'Ya. Anda dapat menyampaikan konsep khasiat, karakter rasa, maupun acuan produk yang diinginkan. Tim R&D kami menyediakan konsultasi gratis dan pembuatan sampel produk untuk Anda evaluasi sebelum masuk tahap produksi massal.',
    ],
    [
        'q' => 'Siapa yang memegang hak atas merek dan kerahasiaan formula produk?',
        'a' => 'Hak merek sepenuhnya dimiliki oleh klien. Formula khusus yang disepakati bersama juga dilindungi kerahasiaannya sebagai komitmen etika kemitraan B2B CV. Rizki Barokah.',
    ],
    [
        'q' => 'Bagaimana jaminan keamanan pengiriman produk ke luar Pulau Jawa?',
        'a' => 'Setiap pengiriman dikemas menggunakan karton master berlapis dengan penyekat botol dan bekerja sama dengan mitra kargo teruji (TAM Cargo, LSJ Express, 313 Express, dan Sentral Cargo) menuju seluruh provinsi di Indonesia.',
    ],
];
