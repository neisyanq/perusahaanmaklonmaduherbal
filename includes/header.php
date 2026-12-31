<?php
declare(strict_types=1);
/** @var array $site */
/** @var array $partnership_links */
$partnership_links = $partnership_links ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($site['company_name']) ?> — <?= e($site['tagline']) ?></title>
    <meta name="description" content="Jasa maklon madu hutan, madu budidaya, madu klanceng, dan madu herbal terstandar BPOM RI, Halal MUI, NKV, dan HACCP. MOQ rendah mulai 100 pcs dengan pendampingan legalitas lengkap.">

    <!-- Corporate Editorial Typography: Cormorant Garamond + Plus Jakarta Sans + IBM Plex Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=IBM+Plex+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Subtle Viewport Reading Progress Hairline -->
    <div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>

    <!-- Main Sticky Corporate Header -->
    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a href="#beranda" class="brand-lockup" aria-label="<?= e($site['company_name']) ?> Beranda">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 36 36" fill="none">
                        <polygon points="18,2 32,10 32,26 18,34 4,26 4,10" stroke="currentColor" stroke-width="1.5" fill="#F6F4EF"/>
                        <polygon points="18,7 27.5,12.5 27.5,23.5 18,29 8.5,23.5 8.5,12.5" stroke="#A67226" stroke-width="1.1"/>
                        <path d="M18 11.5C15.5 14.3 14.8 17.8 18 23C21.2 17.8 20.5 14.3 18 11.5Z" fill="currentColor"/>
                    </svg>
                </span>
                <span class="brand-text">
                    <span class="brand-name">CV. RIZKI BAROKAH</span>
                    <span class="brand-sub">CORPORATE MAKLON HERBAL</span>
                </span>
            </a>

            <nav class="main-nav" aria-label="Navigasi Utama">
                <ul class="nav-list">
                    <li><a href="#beranda" class="nav-link is-active">Beranda</a></li>
                    <li class="nav-item-dropdown" id="partnershipDropdown">
                        <button
                            type="button"
                            class="nav-link nav-dropdown-trigger"
                            id="partnershipTrigger"
                            aria-expanded="false"
                            aria-haspopup="true"
                            aria-controls="partnershipMegaMenu"
                        >
                            <span>Partnership</span>
                            <i class="bi bi-chevron-down nav-caret" aria-hidden="true"></i>
                        </button>
                    </li>
                    <li><a href="#profil" class="nav-link">Profil</a></li>
                    <li><a href="#katalog" class="nav-link">Katalog</a></li>
                    <li><a href="#video-maklon" class="nav-link">Video</a></li>
                    <li><a href="#alur-maklon" class="nav-link">Alur Maklon</a></li>
                    <li><a href="#distribusi" class="nav-link">Distribusi</a></li>
                    <li><a href="#publikasi" class="nav-link">Publikasi</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <a href="#konsultasi" class="btn btn-primary btn-sm">Konsultasi Maklon</a>
                <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka Menu Navigasi" aria-expanded="false" aria-controls="mobileDrawer">
                    <?= svg_icon('menu', 'icon-md') ?>
                </button>
            </div>
        </div>

        <!-- Corporate Partnership Mega-Menu Panel -->
        <div class="mega-menu" id="partnershipMegaMenu" role="region" aria-label="Program Partnership CV. Rizki Barokah" aria-hidden="true">
            <div class="container">
                <div class="mega-menu-head">
                    <span class="eyebrow">PROGRAM KEMITRAAN &amp; JARINGAN USAHA</span>
                    <span class="mega-menu-hint">Pilih lini kerja sama untuk menuju laman informasi lengkap</span>
                </div>
                <div class="partnership-cards-grid">
                    <?php foreach ($partnership_links as $pItem):
                        $href = trim((string)($pItem['url'] ?? '#'));
                        if ($href === '') {
                            $href = '#';
                        }
                        $isExternal = $href !== '#' && !empty($pItem['new_tab']);
                    ?>
                        <a
                            href="<?= e($href) ?>"
                            class="partnership-card"
                            <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                        >
                            <div class="partnership-card-top">
                                <span class="partnership-card-icon" aria-hidden="true">
                                    <i class="bi <?= e($pItem['icon'] ?? 'bi-briefcase') ?>"></i>
                                </span>
                                <i class="bi bi-arrow-up-right partnership-card-arrow" aria-hidden="true"></i>
                            </div>
                            <h3 class="partnership-card-title"><?= e($pItem['title']) ?></h3>
                            <p class="partnership-card-desc"><?= e($pItem['desc']) ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
        <div class="mobile-drawer-backdrop" data-close-drawer></div>
        <div class="mobile-drawer-panel" role="dialog" aria-label="Menu Navigasi">
            <div class="mobile-drawer-head">
                <span class="brand-name">CV. RIZKI BAROKAH</span>
                <button type="button" class="icon-btn" data-close-drawer aria-label="Tutup Menu">
                    <?= svg_icon('x', 'icon-md') ?>
                </button>
            </div>
            <ul class="mobile-nav-list">
                <li><a href="#beranda" data-close-drawer>Beranda</a></li>
                <li class="mobile-accordion" id="mobilePartnershipAcc">
                    <button type="button" class="mobile-accordion-trigger" id="mobilePartnershipBtn" aria-expanded="false" aria-controls="mobilePartnershipPanel">
                        <span>Partnership</span>
                        <i class="bi bi-chevron-down mobile-acc-caret" aria-hidden="true"></i>
                    </button>
                    <div class="mobile-accordion-panel" id="mobilePartnershipPanel">
                        <div class="mobile-partnership-list">
                            <?php foreach ($partnership_links as $pItem):
                                $href = trim((string)($pItem['url'] ?? '#'));
                                if ($href === '') {
                                    $href = '#';
                                }
                                $isExternal = $href !== '#' && !empty($pItem['new_tab']);
                            ?>
                                <a
                                    href="<?= e($href) ?>"
                                    class="mobile-partnership-item"
                                    data-close-drawer
                                    <?= $isExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                                >
                                    <span class="mobile-p-head">
                                        <strong><i class="bi <?= e($pItem['icon'] ?? 'bi-briefcase') ?>" aria-hidden="true"></i> <?= e($pItem['title']) ?></strong>
                                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </span>
                                    <span class="mobile-p-desc"><?= e($pItem['desc']) ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </li>
                <li><a href="#profil" data-close-drawer>Profil &amp; Keunggulan</a></li>
                <li><a href="#katalog" data-close-drawer>Katalog Produk</a></li>
                <li><a href="#video-maklon" data-close-drawer>Video Maklon</a></li>
                <li><a href="#alur-maklon" data-close-drawer>Alur Maklon</a></li>
                <li><a href="#distribusi" data-close-drawer>Jangkauan Distribusi</a></li>
                <li><a href="#publikasi" data-close-drawer>Publikasi Industri</a></li>
            </ul>
            <div class="mobile-drawer-foot">
                <a href="#konsultasi" class="btn btn-primary btn-block" data-close-drawer>Jadwalkan Konsultasi B2B</a>
                <p class="mobile-hours"><?= e($site['hours']) ?></p>
            </div>
        </div>
    </div>
