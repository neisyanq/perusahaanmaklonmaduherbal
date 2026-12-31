<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$site = [
    'company_name'   => 'CV. Rizki Barokah',
    'brand_short'    => 'Rizki Barokah',
    'division'       => 'Maklon Madu & Herbal',
    'tagline'        => 'Mitra Manufaktur Maklon Madu & Herbal Terstandar Nasional',
    'domain'         => 'perusahaanmaklonherbal.com',
    'email'          => 'kemitraan@perusahaanmaklonherbal.com',
    'phone_display'  => '+62 812-3456-7890',
    'whatsapp_num'   => '6281234567890', // Ganti dengan nomor WhatsApp resmi perusahaan
    'address'        => 'Kawasan Industri & Manufaktur Herbal, Jawa Timur, Indonesia',
    'hours'          => 'Senin – Sabtu, 08.00 – 17.00 WIB',
    'established'    => 'Terdaftar & Tersertifikasi Resmi',
];


/**
 * Daftar Menu Dropdown Partnership di Header.
 * Ubah bagian 'url' dengan link website tujuan masing-masing (misal: 'https://domain-tujuan.com').
 * Set 'new_tab' => true jika ingin terbuka di tab baru, atau false untuk tab yang sama.
 */
$partnership_links = [
    [
        'title'   => 'Maklon Herbal',
        'desc'    => 'Telah dipercaya oleh berbagai brand lokal maupun nasional untuk produksi madu herbal berkualitas.',
        'icon'    => 'bi-flower1',
        'url'     => '#', // <-- Ganti dengan link website Maklon Herbal Anda
        'new_tab' => true,
    ],
    [
        'title'   => 'Maklon Madu',
        'desc'    => 'Bergabunglah dengan puluhan brand lain yang telah sukses bersama kami. Hubungi kami sekarang dan wujudkan produk impian Anda!',
        'icon'    => 'bi-droplet-half',
        'url'     => '#', // <-- Ganti dengan link website Maklon Madu Anda
        'new_tab' => true,
    ],
    [
        'title'   => 'Curah',
        'desc'    => 'Langsung dari petani dan pengepul terpercaya, madu kami terjamin keaslian, kemurnian, dan kualitasnya.',
        'icon'    => 'bi-box-seam',
        'url'     => '#', // <-- Ganti dengan link website Madu Curah Anda
        'new_tab' => true,
    ],
    [
        'title'   => 'Reseller',
        'desc'    => 'Dengan menjadi reseller, Anda bisa menjual produk berkualitas dengan margin yang menarik dan dukungan penuh dari tim kami.',
        'icon'    => 'bi-shop',
        'url'     => '#', // <-- Ganti dengan link website Reseller Anda
        'new_tab' => true,
    ],
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function get_csrf_token(): string
{
    if (empty($_SESSION['rb_csrf_token'])) {
        $_SESSION['rb_csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['rb_csrf_token'];
}

function svg_icon(string $name, string $class = 'icon'): string
{
    $icons = [
        'arrow-right' => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7"/><path d="M8 7h9v9"/>',
        'check' => '<path d="M5 12.5 9.5 17 19 7.5"/>',
        'check-square' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="m8 12.5 2.8 2.8L16.5 9"/>',
        'shield' => '<path d="M12 3 5 6v6c0 4.5 3 7.8 7 9 4-1.2 7-4.5 7-9V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
        'flask' => '<path d="M9 3h6"/><path d="M10 3v5.5L5.2 17a2 2 0 0 0 1.7 3h10.2a2 2 0 0 0 1.7-3L14 8.5V3"/><path d="M8 14h8"/>',
        'layers' => '<path d="m12 3 9 4.5-9 4.5-9-4.5L12 3Z"/><path d="m3 12 9 4.5 9-4.5"/><path d="m3 16.5 9 4.5 9-4.5"/>',
        'trending' => '<path d="M3 17 9 11l4 4 8-8"/><path d="M15 7h6v6"/>',
        'repeat' => '<path d="m17 2 4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><path d="m7 22-4-4 4-4"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/>',
        'factory' => '<path d="M3 21V9l6 4V9l6 4V5h6v16H3Z"/><path d="M7 17h2"/><path d="M13 17h2"/>',
        'package' => '<path d="m12 2 8.5 4.8v10.4L12 22l-8.5-4.8V6.8L12 2Z"/><path d="M12 22V11.8"/><path d="m20.5 6.8-8.5 5-8.5-5"/>',
        'file-check' => '<path d="M14 2H7a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7l-5-5Z"/><path d="M14 2v5h5"/><path d="m9 15 2 2 4-4"/>',
        'truck' => '<path d="M3 6h11v10H3V6Z"/><path d="M14 9h4l3 3v4h-7V9Z"/><circle cx="7.5" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
        'map-pin' => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
        'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
        'sliders' => '<path d="M4 7h16"/><path d="M4 17h16"/><circle cx="9" cy="7" r="2.5" fill="#fff"/><circle cx="15" cy="17" r="2.5" fill="#fff"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'menu' => '<path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/>',
        'x' => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        'award' => '<circle cx="12" cy="9" r="5.5"/><path d="M8.5 14 7 21l5-2.5L17 21l-1.5-7"/>',
        'arrow-up' => '<path d="M12 19V5"/><path d="m6 11 6-6 6 6"/>',
        'book' => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v18H6.5A2.5 2.5 0 0 1 4 18.5v-13Z"/><path d="M8 7h8"/><path d="M8 11h8"/>',
        'image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.6"/><path d="m21 15-4.5-4.5L7 20"/>',
        'chevron-left' => '<path d="m15 18-6-6 6-6"/>',
        'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
    ];

    $path = $icons[$name] ?? $icons['check'];
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" stroke-linejoin="miter" aria-hidden="true">' . $path . '</svg>';
}


/**
 * Mencari file gambar di folder assets/img secara otomatis (mendukung .png, .jpg, .jpeg, .webp, .svg)
 * dan mengembalikan path yang aman untuk URL (termasuk nama file berspasi).
 */
function find_asset_image(string $baseName, string $fallback = ''): string
{
    $dir = __DIR__ . '/../assets/img';
    $exts = ['png', 'jpg', 'jpeg', 'webp', 'PNG', 'JPG', 'JPEG', 'WEBP', 'svg'];

    foreach ($exts as $ext) {
        $candidate = $dir . '/' . $baseName . '.' . $ext;
        if (is_file($candidate)) {
            return 'assets/img/' . rawurlencode($baseName . '.' . $ext);
        }
    }

    if (is_dir($dir)) {
        $targetLower = strtolower($baseName);
        foreach (scandir($dir) ?: [] as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            $info = pathinfo($file);
            if (isset($info['filename']) && strtolower($info['filename']) === $targetLower) {
                return 'assets/img/' . rawurlencode($file);
            }
        }
    }

    return $fallback;
}
