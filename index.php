<?php
declare(strict_types=1);

require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/data/content.php';

$csrfToken = get_csrf_token();

require __DIR__ . '/includes/header.php';
?>

<main>
    <section class="hero-section" id="beranda">
        <div class="container hero-grid">
            <div class="hero-content reveal">

                <h1 class="hero-title">
                    Wujudkan Merek Madu &amp; Herbal Anda dengan <em>Standar Industri.</em>
                </h1>

                <p class="hero-lead">
                    <strong>CV. Rizki Barokah</strong> adalah perusahaan jasa maklon madu dan herbal tersertifikasi <strong>BPOM, Halal, NKV, dan HACCP</strong> — didukung tim ahli desain produk, R&amp;D, dan apoteker berkompeten dengan <strong>MOQ rendah minimal 100 botol</strong> serta <strong>BONUS Marketing Kit</strong>.
                </p>

                <div class="hero-actions">
                    <a href="#konsultasi" class="btn btn-primary">
                        Jadwalkan Konsultasi B2B <?= svg_icon('arrow-right', 'icon-sm') ?>
                    </a>
                    <a href="#katalog" class="btn btn-outline">
                        Lihat Katalog Produk
                    </a>
                </div>

                <div class="hero-metrics" aria-label="Ringkasan Kapabilitas Perusahaan">
                    <div class="metric-item">
                        <span class="metric-num"><span data-counter="100">100</span><small>botol</small></span>
                        <span class="metric-label">MOQ Awal Terjangkau</span>
                    </div>
                    <div class="metric-item">
                        <span class="metric-num"><span data-counter="4">4</span><small>standar</small></span>
                        <span class="metric-label">BPOM · Halal · NKV · HACCP</span>
                    </div>
                    <div class="metric-item">
                        <span class="metric-num"><span data-counter="34">34</span><small>+ prov</small></span>
                        <span class="metric-label">Distribusi Mitra Nasional</span>
                    </div>
                </div>
            </div>

            <div class="hero-visual reveal reveal-delay-1">
                <div class="editorial-frame">
                    <div class="editorial-frame-offset" aria-hidden="true"></div>
                    <figure class="editorial-photo-wrap">
                        <img
                            src="<?= e(find_asset_image('hero-produksi', 'https://images.pexels.com/photos/5247968/pexels-photo-5247968.jpeg?auto=compress&cs=tinysrgb&w=1400')) ?>"
                            onerror="this.onerror=null;this.src='<?= e(find_asset_image('produksi', 'assets/img/produksi.png')) ?>';"
                            alt="Proses produksi dan panen madu murni berkualitas tinggi CV. Rizki Barokah"
                            class="editorial-photo"
                        >
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         SECTION 2: REGULATORY CERTIFICATION BAR (BPOM, HALAL, NKV, HACCP)
         ================================================================= -->
    <section class="cert-strip" aria-label="Sertifikasi dan Standar Regulasi">
        <div class="container">
            <div class="cert-strip-head">
                <span class="eyebrow">PERUSAHAAN BERPENGALAMAN &amp; TERSERTIFIKASI</span>
                <span class="cert-strip-sub">Seluruh bahan baku, produksi, dan pengemasan mematuhi standar resmi nasional</span>
            </div>
            <div class="cert-grid">
                <?php foreach ($certifications as $idx => $cert): ?>
                    <div class="cert-card reveal" style="--delay: <?= $idx * 70 ?>ms">
                        <div class="cert-logo-row">
                            <div class="cert-logo-circle">
                                <img src="<?= e($cert['badge']) ?>" alt="Logo Sertifikasi <?= e($cert['code']) ?>" loading="lazy">
                            </div>
                            <span class="cert-index">0<?= $idx + 1 ?></span>
                        </div>
                        <span class="cert-code"><?= e($cert['code']) ?></span>
                        <h3 class="cert-label"><?= e($cert['label']) ?></h3>
                        <p class="cert-desc"><?= e($cert['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =================================================================
         SECTION 2B: MENGAPA MEMILIH BISNIS MAKLON MADU & HERBAL (BOOTSTRAP ICONS)
         ================================================================= -->
    <section class="section opportunity-section" id="peluang-bisnis">
        <div class="container">
            <div class="section-header-row reveal">
                <div class="section-header-left">
                    <span class="eyebrow">PELUANG BISNIS HERBAL SEPANJANG MASA</span>
                    <h2 class="section-title">
                        Mengapa Harus Memilih Bisnis <em>Maklon Madu &amp; Herbal?</em>
                    </h2>
                </div>
                <p class="section-header-note">
                    Empat alasan utama mengapa kategori madu dan herbal menjadi peluang usaha kesehatan yang terus bertumbuh dari waktu ke waktu.
                </p>
            </div>

            <div class="opportunity-grid">
                <?php foreach ($business_opportunities as $oIdx => $opp): ?>
                    <article class="opportunity-card reveal" style="--delay: <?= $oIdx * 75 ?>ms">
                        <div class="opportunity-icon-circle" aria-hidden="true">
                            <i class="bi <?= e($opp['bi']) ?>"></i>
                        </div>
                        <h3 class="opportunity-title"><?= e($opp['title']) ?></h3>
                        <p class="opportunity-text"><?= e($opp['text']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =================================================================
         SECTION 3: PROFIL PERUSAHAAN, PELUANG PASAR & KEUNGGULAN (TABBED)
         ================================================================= -->
    <section class="section section-alabaster" id="profil">
        <div class="container">
            <div class="split-editorial">
                <!-- Left Column: Architectural Facility Visual + Quick Facts -->
                <div class="split-media reveal">
                    <div class="facility-frame facility-slider" id="facilitySlider" aria-roledescription="carousel" aria-label="Galeri Fasilitas Produksi CV. Rizki Barokah">
                        <div class="slider-viewport">
                            <div class="slider-track" id="facilitySliderTrack">
                                <?php foreach ($facility_slides as $fsIdx => $slide): ?>
                                    <figure
                                        class="slider-slide<?= $fsIdx === 0 ? ' is-active' : '' ?>"
                                        data-slide-tag="<?= e($slide['tag']) ?>"
                                        data-slide-title="<?= e($slide['title']) ?>"
                                        data-slide-caption="<?= e($slide['caption']) ?>"
                                    >
                                        <img src="<?= e($slide['image']) ?>" alt="<?= e($slide['title']) ?>" class="facility-photo">
                                    </figure>
                                <?php endforeach; ?>
                            </div>

                            <span class="slider-counter" id="facilitySliderCounter">01 / 0<?= count($facility_slides) ?></span>

                            <button type="button" class="slider-btn slider-btn-prev" id="facilityPrevBtn" aria-label="Gambar produksi sebelumnya">
                                <?= svg_icon('chevron-left', 'icon-sm') ?>
                            </button>
                            <button type="button" class="slider-btn slider-btn-next" id="facilityNextBtn" aria-label="Gambar produksi berikutnya">
                                <?= svg_icon('chevron-right', 'icon-sm') ?>
                            </button>
                        </div>

                        <div class="facility-caption">
                            <div class="slider-caption-top">
                                <span class="mono-meta" id="facilitySlideTag"><?= e($facility_slides[0]['tag']) ?></span>
                                <div class="slider-dots" role="tablist" aria-label="Pilih slide fasilitas produksi">
                                    <?php foreach ($facility_slides as $fsIdx => $slide): ?>
                                        <button
                                            type="button"
                                            class="slider-dot<?= $fsIdx === 0 ? ' is-active' : '' ?>"
                                            data-slide-to="<?= $fsIdx ?>"
                                            aria-label="Lihat foto <?= $fsIdx + 1 ?>: <?= e($slide['title']) ?>"
                                            aria-selected="<?= $fsIdx === 0 ? 'true' : 'false' ?>"
                                        ></button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <h3 class="slider-caption-title" id="facilitySlideTitle"><?= e($facility_slides[0]['title']) ?></h3>
                            <p id="facilitySlideCaption"><?= e($facility_slides[0]['caption']) ?></p>
                        </div>
                    </div>

                    <div class="manifesto-box">
                        <span class="eyebrow">PRINSIP KEMITRAAN</span>
                        <blockquote>
                            “Tak perlu membangun pabrik sendiri. Kami mengelola proses manufaktur dan legalitasnya, Anda berfokus membangun ekuitas merek.”
                        </blockquote>
                    </div>
                </div>

                <!-- Right Column: Corporate Editorial Tabs -->
                <div class="split-content reveal reveal-delay-1">
                    <span class="eyebrow">PROFIL &amp; KAPABILITAS PERUSAHAAN</span>
                    <h2 class="section-title">
                        Wujudkan Brand Anda dengan Perusahaan <em>Berpengalaman &amp; Tersertifikasi.</em>
                    </h2>

                    <div class="editorial-tabs" role="tablist" aria-label="Informasi Perusahaan">
                        <?php $isFirst = true; foreach ($profile_tabs as $tabKey => $tabData): ?>
                            <button
                                type="button"
                                class="editorial-tab<?= $isFirst ? ' is-active' : '' ?>"
                                role="tab"
                                id="tab-btn-<?= e($tabKey) ?>"
                                aria-selected="<?= $isFirst ? 'true' : 'false' ?>"
                                aria-controls="tab-panel-<?= e($tabKey) ?>"
                                data-tab-target="<?= e($tabKey) ?>"
                            >
                                <?= e($tabData['tab_label']) ?>
                            </button>
                        <?php $isFirst = false; endforeach; ?>
                        <span class="tab-ink-bar" aria-hidden="true"></span>
                    </div>

                    <div class="tab-panels">
                        <?php $isFirst = true; foreach ($profile_tabs as $tabKey => $tabData): ?>
                            <div
                                class="tab-panel<?= $isFirst ? ' is-active' : '' ?>"
                                role="tabpanel"
                                id="tab-panel-<?= e($tabKey) ?>"
                                aria-labelledby="tab-btn-<?= e($tabKey) ?>"
                                <?= $isFirst ? '' : 'hidden' ?>
                            >
                                <p class="editorial-prose"><?= e($tabData['lead']) ?></p>
                                <p class="editorial-prose editorial-prose-muted"><?= e($tabData['secondary']) ?></p>

                                <div class="feature-mini-grid">
                                    <?php foreach ($tabData['points'] as $pt): ?>
                                        <div class="feature-mini-card">
                                            <span class="feature-mini-icon" aria-hidden="true"><i class="bi <?= e($pt['bi']) ?>"></i></span>
                                            <div>
                                                <h3 class="feature-mini-title"><?= e($pt['title']) ?></h3>
                                                <p class="feature-mini-text"><?= e($pt['text']) ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php $isFirst = false; endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         SECTION 4: KATALOG PRODUK UNGGULAN (FILTERABLE + SPEC MODAL)
         ================================================================= -->
    <section class="section" id="katalog">
        <div class="container">
            <div class="section-header-row reveal">
                <div class="section-header-left">
                    <span class="eyebrow">PORTOFOLIO FORMULASI PRODUK</span>
                    <h2 class="section-title">
                        Berbagai Lini Unggulan yang Siap <em>Diproduksi</em> untuk Merek Anda.
                    </h2>
                </div>
                <p class="section-header-note">
                    Pilih kategori di bawah ini untuk meninjau pilihan varian, batas MOQ, dan spesifikasi kemasan, lalu klik kartu produk untuk detail teknis serta permintaan sampel R&amp;D.
                </p>
            </div>

            <!-- Interactive Category Filter Bar -->
            <div class="catalog-filter-bar reveal" role="group" aria-label="Filter Kategori Produk">
                <?php $fIdx = 0; foreach ($catalog_categories as $catSlug => $catName): ?>
                    <button
                        type="button"
                        class="filter-btn<?= $fIdx === 0 ? ' is-active' : '' ?>"
                        data-filter="<?= e($catSlug) ?>"
                    >
                        <?= e($catName) ?>
                    </button>
                <?php $fIdx++; endforeach; ?>
                <span class="catalog-count" id="catalogCount"><?= count($catalog_products) ?> Lini Produk</span>
            </div>

            <!-- Product Cards Grid -->
            <div class="catalog-grid" id="catalogGrid">
                <?php foreach ($catalog_products as $pIdx => $prod): ?>
                    <article
                        class="product-card reveal"
                        data-category="<?= e($prod['category']) ?>"
                        data-product='<?= e(json_encode($prod, JSON_UNESCAPED_UNICODE)) ?>'
                        style="--delay: <?= ($pIdx % 4) * 60 ?>ms"
                    >
                        <div class="product-media<?= empty($prod['image']) ? ' product-media-placeholder' : '' ?>">
                            <?php if (!empty($prod['image'])): ?>
                                <img src="<?= e($prod['image']) ?>" alt="<?= e($prod['title']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="media-placeholder-inner" aria-hidden="true">
                                    <span class="placeholder-icon-wrap">
                                        <?= svg_icon('image', 'placeholder-icon') ?>
                                    </span>
                                    <span class="placeholder-label">Area Foto Produk</span>
                                    <span class="placeholder-sub"><?= e($prod['category_label']) ?></span>
                                </div>
                            <?php endif; ?>
                            <span class="product-sku"><?= e($prod['code']) ?></span>
                            <span class="product-moq-tag"><?= e($prod['moq']) ?></span>
                        </div>
                        <div class="product-body">
                            <span class="product-cat"><?= e($prod['category_label']) ?></span>
                            <h3 class="product-title"><?= e($prod['title']) ?></h3>
                            <p class="product-subtitle"><?= e($prod['subtitle']) ?></p>

                            <ul class="product-variants">
                                <?php foreach (array_slice($prod['variants'], 0, 3) as $v): ?>
                                    <li><?= svg_icon('check', 'icon-xs') ?> <span><?= e($v) ?></span></li>
                                <?php endforeach; ?>
                                <?php if (count($prod['variants']) > 3): ?>
                                    <li class="variant-more">+ <?= count($prod['variants']) - 3 ?> varian lainnya</li>
                                <?php endif; ?>
                            </ul>

                            <div class="product-footer">
                                <button type="button" class="text-action-btn js-open-product">
                                    Spesifikasi &amp; Sampel <?= svg_icon('arrow-up-right', 'icon-xs') ?>
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <!-- =================================================================
         SECTION 4B: VIDEO MAKLON (video1.mp4, video2.mp4, video3.mp4)
         ================================================================= -->
    <section class="section section-alabaster video-section" id="video-maklon">
        <div class="container">
            <div class="section-header-row reveal">
                <div class="section-header-left">
                    <span class="eyebrow">DOKUMENTASI NYATA MANUFAKTUR</span>
                    <h2 class="section-title">
                        Video <em>Maklon</em> &amp; Aktivitas Produksi Kami.
                    </h2>
                </div>
                <p class="section-header-note">
                    Saksikan langsung proses produksi, pengemasan, dan kesiapan fasilitas maklon madu serta herbal CV. Rizki Barokah sebelum memulai kemitraan merek Anda.
                </p>
            </div>

            <div class="video-grid">
                <?php foreach ($maklon_videos as $vIdx => $vid): ?>
                    <article class="video-card reveal" style="--delay: <?= $vIdx * 80 ?>ms">
                        <div class="video-frame">
                            <span class="video-badge"><?= e($vid['num']) ?> · <?= e($vid['tag']) ?></span>
                            <video
                                class="maklon-video"
                                controls
                                playsinline
                                preload="metadata"
                                poster="<?= e($vid['poster']) ?>"
                            >
                                <source src="<?= e($vid['src']) ?>" type="video/mp4">
                                Browser Anda tidak mendukung pemutar video HTML5.
                            </video>
                        </div>
                        <div class="video-card-body">
                            <h3 class="video-card-title"><?= e($vid['title']) ?></h3>
                            <p class="video-card-caption"><?= e($vid['caption']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- =================================================================
         SECTION 5: ALUR KERJA MAKLON (INTERACTIVE STEPPER) & ESTIMATOR MOQ
         ================================================================= -->
    <section class="section section-dark-forest" id="alur-maklon">
        <div class="container">
            <div class="section-header-row reveal">
                <div class="section-header-left">
                    <span class="eyebrow eyebrow-amber">METODOLOGI KERJA TERSTRUKTUR</span>
                    <h2 class="section-title text-light">
                        Lima Tahap Sistematis dari Konsep hingga <em>Siap Edar.</em>
                    </h2>
                </div>
                <p class="section-header-note text-light-muted">
                    Setiap tahapan dilengkapi dokumentasi dan estimasi durasi kerja agar jadwal peluncuran merek Anda berjalan terukur.
                </p>
            </div>

            <!-- Interactive Horizontal Process Stepper -->
            <div class="stepper-shell reveal" id="processStepper">
                <div class="stepper-nav" role="tablist" aria-label="Tahapan Alur Maklon">
                    <?php foreach ($maklon_steps as $sIdx => $step): ?>
                        <button
                            type="button"
                            class="step-trigger<?= $sIdx === 0 ? ' is-active' : '' ?>"
                            role="tab"
                            aria-selected="<?= $sIdx === 0 ? 'true' : 'false' ?>"
                            data-step-index="<?= $sIdx ?>"
                        >
                            <span class="step-num"><?= e($step['num']) ?></span>
                            <span class="step-short-title"><?= e($step['title']) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="stepper-stage">
                    <?php foreach ($maklon_steps as $sIdx => $step): ?>
                        <div class="step-detail<?= $sIdx === 0 ? ' is-active' : '' ?>" data-step-panel="<?= $sIdx ?>" <?= $sIdx === 0 ? '' : 'hidden' ?>>
                            <div class="step-detail-main">
                                <span class="mono-meta text-amber">TAHAP <?= e($step['num']) ?> / 05 · ESTIMASI <?= e($step['duration']) ?></span>
                                <h3 class="step-detail-title"><?= e($step['title']) ?></h3>
                                <p class="step-detail-desc"><?= e($step['summary']) ?></p>
                            </div>
                            <div class="step-detail-box">
                                <span class="spec-label-light">OUTPUT / KELUARAN TAHAP</span>
                                <p><?= e($step['deliverable']) ?></p>
                                <div class="step-controls">
                                    <button type="button" class="step-nav-btn" data-step-dir="prev" aria-label="Tahap sebelumnya">← Sebelumnya</button>
                                    <button type="button" class="step-nav-btn" data-step-dir="next" aria-label="Tahap berikutnya">Tahap Berikutnya →</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         SECTION 6: JANGKAUAN DISTRIBUSI NASIONAL (INTERACTIVE MAP) & EKSPEDISI
         ================================================================= -->
    <section class="section" id="distribusi">
        <div class="container">
            <div class="section-header-row reveal">
                <div class="section-header-left">
                    <span class="eyebrow">JARINGAN KLIEN &amp; LOGISTIK</span>
                    <h2 class="section-title">
                        Klien Tersebar di Seluruh Indonesia dengan <em>Ekspedisi Teruji.</em>
                    </h2>
                </div>
                <p class="section-header-note">
                    Jangkauan distribusi produk maklon kami melayani ratusan merek mitra di berbagai provinsi Indonesia bersama armada kargo terpercaya.
                </p>
            </div>

            <div class="map-full-showcase reveal">
                <figure class="map-full-frame">
                    <img src="<?= e(find_asset_image('lokasi', 'assets/img/lokasi.png')) ?>" alt="Peta Jangkauan Distribusi Nasional CV. Rizki Barokah" class="map-full-photo" loading="lazy">
                </figure>
            </div>

            <!-- Logistics Partners Strip -->
            <div class="logistics-block reveal">
                <div class="logistics-head">
                    <span class="eyebrow">MITRA EKSPEDISI HANDAL</span>
                    <p>Pengiriman produk partai kecil hingga skala kontainer tanpa kendala</p>
                </div>
                <div class="logistics-grid">
                    <?php foreach ($logistics_partners as $lp): ?>
                        <article class="logistics-card">
                            <div class="logistics-logo-box">
                                <img src="<?= e($lp['img']) ?>" alt="Logo <?= e($lp['name']) ?>" loading="lazy">
                            </div>
                            <div class="logistics-card-body">
                                <div class="logistics-card-head">
                                    <strong><?= e($lp['name']) ?></strong>
                                    <span class="logistics-tag"><?= e($lp['tag']) ?></span>
                                </div>
                                <p><?= e($lp['note']) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         SECTION 7: PUBLIKASI & WAWASAN INDUSTRI + FAQ RINGKAS
         ================================================================= -->
    <section class="section section-alabaster" id="publikasi">
        <div class="container">
            <div class="section-header-row reveal">
                <div class="section-header-left">
                    <span class="eyebrow">PUBLIKASI &amp; EDUKASI BISNIS</span>
                    <h2 class="section-title">
                        Wawasan Regulasi &amp; Strategi <em>Membangun Merek</em> Herbal.
                    </h2>
                </div>
                <p class="section-header-note">
                    Referensi ringkas bagi calon pemilik merek mengenai standar mutu, pengemasan, dan strategi penetrasi pasar madu herbal.
                </p>
            </div>

            <div class="articles-grid">
                <?php foreach ($articles as $aIdx => $art): ?>
                    <article class="article-card reveal" style="--delay: <?= $aIdx * 70 ?>ms" data-article='<?= e(json_encode($art, JSON_UNESCAPED_UNICODE)) ?>'>
                        <div class="article-card-meta">
                            <span class="article-cat"><?= e($art['category']) ?></span>
                            <span class="mono-meta"><?= e($art['read']) ?></span>
                        </div>
                        <h3 class="article-title"><?= e($art['title']) ?></h3>
                        <p class="article-excerpt"><?= e($art['excerpt']) ?></p>
                        <div class="article-card-foot">
                            <span class="article-date"><?= e($art['date']) ?></span>
                            <button type="button" class="text-action-btn js-open-article">
                                Baca Selengkapnya <?= svg_icon('arrow-right', 'icon-xs') ?>
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Corporate FAQ Accordion -->
            <div class="faq-block reveal">
                <div class="faq-intro">
                    <span class="eyebrow">PERTANYAAN YANG SERING DIAJUKAN</span>
                    <h3 class="faq-heading">Hal Teknis Seputar Kerja Sama Maklon</h3>
                    <p>Masih memiliki pertanyaan khusus mengenai formulasi, izin edar, atau perhitungan HPP? Hubungi tim kami langsung pada formulir di bawah.</p>
                </div>
                <div class="faq-list">
                    <?php foreach ($faqs as $fIdx => $faq): ?>
                        <div class="faq-item<?= $fIdx === 0 ? ' is-open' : '' ?>">
                            <button type="button" class="faq-trigger" aria-expanded="<?= $fIdx === 0 ? 'true' : 'false' ?>">
                                <span><?= e($faq['q']) ?></span>
                                <?= svg_icon('chevron-down', 'icon-sm faq-chevron') ?>
                            </button>
                            <div class="faq-answer">
                                <p><?= e($faq['a']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         SECTION 8: FORMULIR KONSULTASI B2B (PHP AJAX + VALIDATION)
         ================================================================= -->
    <section class="section" id="konsultasi">
        <div class="container">
            <div class="consultation-shell reveal">
                <div class="consultation-media-col">
                    <span class="eyebrow">MEJA KEMITRAAN B2B</span>
                    <h2 class="section-title">
                        Mulai Diskusi Produk &amp; Permintaan <em>Sampel R&amp;D.</em>
                    </h2>
                    <p class="editorial-prose">
                        Sampaikan rencana produk, estimasi kuantitas awal, serta kebutuhan legalitas merek Anda. Konsultan kami akan menyiapkan rincian spesifikasi dan jadwal sampel secara transparan.
                    </p>

                    <figure class="consultation-photo-wrap">
                        <img src="<?= e(find_asset_image('gambar perusahaan', 'assets/img/gambar%20perusahaan.png')) ?>" alt="Profil dan Fasilitas Perusahaan CV. Rizki Barokah" loading="lazy">
                    </figure>

                    <div class="direct-contact-strip">
                        <div>
                            <span class="spec-label">Layanan Konsultasi</span>
                            <strong>Gratis Diskusi Konsep &amp; HPP</strong>
                        </div>
                        <div>
                            <span class="spec-label">Jam Operasional</span>
                            <strong><?= e($site['hours']) ?></strong>
                        </div>
                    </div>
                </div>

                <div class="consultation-form-col">
                    <form id="consultationForm" class="corporate-form" action="api/konsultasi.php" method="post" autocomplete="off" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                        <div class="form-row-2">
                            <div class="form-field">
                                <label for="fNama">Nama Lengkap <span class="req">*</span></label>
                                <input type="text" id="fNama" name="nama" value="" placeholder="Masukkan nama lengkap Anda" autocomplete="off" required>
                                <span class="field-error" data-error-for="nama"></span>
                            </div>

                            <div class="form-field">
                                <label for="fEmail">Alamat Email</label>
                                <input type="email" id="fEmail" name="email" value="" placeholder="Masukkan alamat email Anda" autocomplete="off">
                                <span class="field-error" data-error-for="email"></span>
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-field">
                                <label for="fPerusahaan">Nama Merek / Perusahaan</label>
                                <input type="text" id="fPerusahaan" name="perusahaan" value="" placeholder="Masukkan nama merek atau perusahaan" autocomplete="off">
                            </div>

                            <div class="form-field">
                                <label for="fWhatsapp">Nomor WhatsApp Aktif <span class="req">*</span></label>
                                <input type="tel" id="fWhatsapp" name="whatsapp" value="" placeholder="Masukkan nomor WhatsApp aktif" autocomplete="off" required>
                                <span class="field-error" data-error-for="whatsapp"></span>
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-field">
                                <label for="fKategori">Kategori Produk Diminati <span class="req">*</span></label>
                                <select id="fKategori" name="kategori" class="is-placeholder" required>
                                    <option value="" selected>Pilih kategori produk...</option>
                                    <option value="Madu Hutan Murni">Madu Hutan Murni Nusantara</option>
                                    <option value="Madu Budidaya Pilihan">Madu Budidaya (Randu / Multiflora / Kelengkeng)</option>
                                    <option value="Madu Klanceng & Propolis">Madu Klanceng &amp; Propolis</option>
                                    <option value="Madu + Ekstrak Herbal Fungsional">Madu + Herbal (Lambung, Anak, Diet, Stamina, dll.)</option>
                                    <option value="Formulasi Custom / Beberapa SKU">Formulasi Khusus / Lebih dari Satu SKU</option>
                                </select>
                                <span class="field-error" data-error-for="kategori"></span>
                            </div>

                            <div class="form-field">
                                <label for="fEstimasi">Target Kuantitas Awal (MOQ)</label>
                                <select id="fEstimasi" name="estimasi_moq" class="is-placeholder">
                                    <option value="" selected>Pilih target kuantitas awal...</option>
                                    <option value="100 – 300 Pcs (Uji Pasar)">100 – 300 Pcs (Validasi Pasar / Starter)</option>
                                    <option value="500 – 1.000 Pcs (Skala Pertumbuhan)">500 – 1.000 Pcs (Skala Pertumbuhan)</option>
                                    <option value="1.000 – 3.000 Pcs (Distribusi Regional)">1.000 – 3.000 Pcs (Distribusi Regional)</option>
                                    <option value="> 3.000 Pcs (Skala Nasional)">&gt; 3.000 Pcs (Skala Nasional / Korporasi)</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-field">
                            <label for="fCatatan">Detail Konsep Formula, Kemasan &amp; Kebutuhan Legalitas</label>
                            <textarea id="fCatatan" name="catatan" rows="4" placeholder="Masukkan detail konsep formula, jenis kemasan, atau kebutuhan legalitas Anda..."></textarea>
                        </div>

                        <div class="form-feedback" id="formFeedback" role="status" aria-live="polite" hidden></div>

                        <div class="form-submit-row">
                            <button type="submit" class="btn btn-primary btn-block" id="submitBtn">
                                <span class="btn-label">Kirim Permintaan Konsultasi</span>
                                <?= svg_icon('arrow-right', 'icon-sm') ?>
                            </button>
                            <p class="form-privacy-note">
                                Data permintaan Anda dicatat secara rahasia pada sistem internal CV. Rizki Barokah dan hanya digunakan untuk tindak lanjut kemitraan.
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
