<?php
declare(strict_types=1);
/** @var array $site */
?>
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand-col">
                    <a href="#beranda" class="brand-lockup brand-lockup-light">
                        <span class="brand-mark brand-mark-light" aria-hidden="true">
                            <svg viewBox="0 0 36 36" fill="none">
                                <polygon points="18,2 32,10 32,26 18,34 4,26 4,10" stroke="#DFD6C7" stroke-width="1.5"/>
                                <polygon points="18,7 27.5,12.5 27.5,23.5 18,29 8.5,23.5 8.5,12.5" stroke="#C99242" stroke-width="1.1"/>
                                <path d="M18 11.5C15.5 14.3 14.8 17.8 18 23C21.2 17.8 20.5 14.3 18 11.5Z" fill="#C99242"/>
                            </svg>
                        </span>
                        <span class="brand-text">
                            <span class="brand-name">CV. RIZKI BAROKAH</span>
                            <span class="brand-sub">MANUFAKTUR MAKLON HERBAL</span>
                        </span>
                    </a>
                    <p class="footer-desc">
                        Perusahaan jasa maklon madu murni dan formulasi herbal berstandar industri. Kami mengelola riset formulasi, legalitas resmi, dan produksi higienis agar Anda dapat berfokus membangun kekuatan merek.
                    </p>
                    <div class="footer-cert-tags">
                        <span>BPOM RI</span>
                        <span>HALAL MUI</span>
                        <span>NKV</span>
                        <span>HACCP</span>
                    </div>
                </div>

                <div class="footer-col">
                    <h4 class="footer-heading">Perusahaan</h4>
                    <ul class="footer-links">
                        <li><a href="#profil">Ikhtisar &amp; Potensi Pasar</a></li>
                        <li><a href="#profil">Keunggulan Manufaktur</a></li>
                        <li><a href="#video-maklon">Video Proses Maklon</a></li>
                        <li><a href="#alur-maklon">Tahapan Kerja Maklon</a></li>
                        <li><a href="#distribusi">Jangkauan Distribusi</a></li>
                        <li><a href="#publikasi">Publikasi &amp; Wawasan</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4 class="footer-heading">Lini Produk</h4>
                    <ul class="footer-links">
                        <li><a href="#katalog" data-jump-category="madu-hutan">Madu Hutan Nusantara</a></li>
                        <li><a href="#katalog" data-jump-category="madu-budidaya">Madu Budidaya Pilihan</a></li>
                        <li><a href="#katalog" data-jump-category="madu-klanceng">Madu Klanceng &amp; Propolis</a></li>
                        <li><a href="#katalog" data-jump-category="madu-herbal">Madu Ekstrak Herbal</a></li>
                        <li><a href="#konsultasi">Permintaan Sampel R&amp;D</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4 class="footer-heading">Meja Kemitraan B2B</h4>
                    <ul class="footer-contact-list">
                        <li><?= svg_icon('map-pin', 'icon-sm') ?> <span><?= e($site['address']) ?></span></li>
                        <li><?= svg_icon('phone', 'icon-sm') ?> <span><?= e($site['phone_display']) ?></span></li>
                        <li><?= svg_icon('mail', 'icon-sm') ?> <span><?= e($site['email']) ?></span></li>
                        <li><?= svg_icon('clock', 'icon-sm') ?> <span><?= e($site['hours']) ?></span></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= e($site['company_name']) ?> (<?= e($site['domain']) ?>). Seluruh hak cipta dilindungi.</p>
                <p class="footer-note">Layanan Maklon Madu &amp; Herbal Terintegrasi Indonesia</p>
            </div>
        </div>
    </footer>

    <!-- Product Specification & Sample Request Modal -->
    <div class="modal" id="productModal" role="dialog" aria-modal="true" aria-labelledby="productModalTitle" aria-hidden="true">
        <div class="modal-backdrop" data-close-modal></div>
        <div class="modal-dialog">
            <button type="button" class="modal-close" data-close-modal aria-label="Tutup Jendela">
                <?= svg_icon('x', 'icon-md') ?>
            </button>
            <div class="modal-body-grid">
                <div class="modal-media" id="modalProductMedia">
                    <img src="" alt="" id="modalProductImg" hidden>
                    <div class="media-placeholder-inner modal-placeholder-inner" id="modalProductPlaceholder">
                        <span class="placeholder-icon-wrap">
                            <?= svg_icon('image', 'placeholder-icon') ?>
                        </span>
                        <span class="placeholder-label">Foto Produk Asli</span>
                        <span class="placeholder-sub">Tersedia untuk kustomisasi merek Anda</span>
                    </div>
                    <span class="modal-sku-tag" id="modalProductSku"></span>
                </div>
                <div class="modal-info">
                    <span class="eyebrow" id="modalProductCat"></span>
                    <h3 class="modal-title" id="productModalTitle"></h3>
                    <p class="modal-desc" id="modalProductDesc"></p>

                    <div class="spec-grid">
                        <div class="spec-box">
                            <span class="spec-label">Minimum Order</span>
                            <strong id="modalProductMoq"></strong>
                        </div>
                        <div class="spec-box">
                            <span class="spec-label">Estimasi Produksi</span>
                            <strong id="modalProductLead"></strong>
                        </div>
                        <div class="spec-box spec-box-full">
                            <span class="spec-label">Opsi Kemasan</span>
                            <strong id="modalProductPack"></strong>
                        </div>
                        <div class="spec-box spec-box-full">
                            <span class="spec-label">Kesiapan Legalitas</span>
                            <strong id="modalProductLegal"></strong>
                        </div>
                    </div>

                    <div class="modal-list-block">
                        <span class="spec-label">Varian Populer</span>
                        <div class="variant-pills" id="modalProductVariants"></div>
                    </div>

                    <div class="modal-list-block">
                        <span class="spec-label">Keunggulan Teknis</span>
                        <ul class="check-list compact" id="modalProductHighlights"></ul>
                    </div>

                    <div class="modal-actions">
                        <button type="button" class="btn btn-primary" id="modalRequestBtn">
                            Minta Sampel &amp; Penawaran <?= svg_icon('arrow-right', 'icon-sm') ?>
                        </button>
                        <button type="button" class="btn btn-outline" data-close-modal>Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Editorial Article Reader Modal -->
    <div class="modal" id="articleModal" role="dialog" aria-modal="true" aria-labelledby="articleModalTitle" aria-hidden="true">
        <div class="modal-backdrop" data-close-modal></div>
        <div class="modal-dialog modal-dialog-narrow">
            <button type="button" class="modal-close" data-close-modal aria-label="Tutup Artikel">
                <?= svg_icon('x', 'icon-md') ?>
            </button>
            <article class="article-reader">
                <div class="article-meta-bar">
                    <span class="eyebrow" id="modalArticleCat"></span>
                    <span class="mono-meta" id="modalArticleDate"></span>
                </div>
                <h3 class="modal-title" id="articleModalTitle"></h3>
                <div class="article-reader-body" id="modalArticleBody"></div>
                <div class="article-reader-foot">
                    <p>Ingin mendiskusikan rencana produk madu &amp; herbal bersama tim konsultan kami?</p>
                    <a href="#konsultasi" class="btn btn-primary btn-sm" data-close-modal>Jadwalkan Konsultasi</a>
                </div>
            </article>
        </div>
    </div>

    <!-- Back to Top & Subtle Concierge Action -->
    <button type="button" class="back-to-top" id="backToTop" aria-label="Kembali ke atas">
        <?= svg_icon('arrow-up', 'icon-sm') ?>
    </button>

    <script>
        window.RB_CONFIG = {
            whatsappNumber: <?= json_encode($site['whatsapp_num']) ?>,
            companyName: <?= json_encode($site['company_name']) ?>
        };
    </script>
    <script src="assets/js/main.js"></script>
</body>
</html>
