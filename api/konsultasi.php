<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../config/site.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Metode permintaan tidak diizinkan.',
    ]);
    exit;
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw ?: '', true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$csrf = (string)($payload['csrf_token'] ?? '');
if (empty($_SESSION['rb_csrf_token']) || !hash_equals($_SESSION['rb_csrf_token'], $csrf)) {
    http_response_code(403);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Sesi keamanan tidak valid. Silakan muat ulang halaman dan coba kembali.',
    ]);
    exit;
}

$nama       = trim((string)($payload['nama'] ?? ''));
$email      = trim((string)($payload['email'] ?? ''));
$perusahaan = trim((string)($payload['perusahaan'] ?? ''));
$whatsapp   = preg_replace('/[^0-9+\-\s]/', '', trim((string)($payload['whatsapp'] ?? '')));
$kategori   = trim((string)($payload['kategori'] ?? ''));
$estimasi   = trim((string)($payload['estimasi_moq'] ?? ''));
$catatan    = trim((string)($payload['catatan'] ?? ''));

$errors = [];
if (mb_strlen($nama) < 2) {
    $errors['nama'] = 'Mohon masukkan nama lengkap Anda.';
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format alamat email belum valid.';
}
if (mb_strlen(preg_replace('/\D/', '', $whatsapp)) < 9) {
    $errors['whatsapp'] = 'Mohon masukkan nomor WhatsApp aktif yang valid.';
}
if ($kategori === '') {
    $errors['kategori'] = 'Pilih kategori produk yang diminati.';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'status'  => 'validation_error',
        'message' => 'Beberapa kolom wajib belum lengkap atau belum valid.',
        'errors'  => $errors,
    ]);
    exit;
}

$record = [
    'id'           => 'RB-' . date('Ymd-His') . '-' . substr(bin2hex(random_bytes(3)), 0, 4),
    'submitted_at' => date('c'),
    'nama'         => $nama,
    'email'        => $email !== '' ? $email : '-',
    'perusahaan'   => $perusahaan !== '' ? $perusahaan : 'Calon Merek Baru',
    'whatsapp'     => $whatsapp,
    'kategori'     => $kategori,
    'estimasi_moq' => $estimasi !== '' ? $estimasi : 'Belum ditentukan',
    'catatan'      => $catatan,
];

$storageFile = __DIR__ . '/../storage/inquiries.json';
$existing = [];
if (is_file($storageFile)) {
    $decoded = json_decode((string)file_get_contents($storageFile), true);
    if (is_array($decoded)) {
        $existing = $decoded;
    }
}
$existing[] = $record;
@file_put_contents($storageFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

$waMessage = sprintf(
    "Halo Tim Kemitraan %s,\n\nSaya ingin berkonsultasi mengenai rencana maklon produk:\n- Nama: %s\n- Email: %s\n- Merek/Perusahaan: %s\n- Kategori Produk: %s\n- Target Kuantitas: %s\n- Catatan: %s\n- Kode Referensi: %s",
    $site['company_name'],
    $record['nama'],
    $record['email'],
    $record['perusahaan'],
    $record['kategori'],
    $record['estimasi_moq'],
    $record['catatan'] !== '' ? $record['catatan'] : '-',
    $record['id']
);

$waUrl = 'https://wa.me/' . $site['whatsapp_num'] . '?text=' . rawurlencode($waMessage);

echo json_encode([
    'status'       => 'success',
    'message'      => 'Permintaan konsultasi Anda telah tercatat dengan nomor referensi ' . $record['id'] . '. Tim konsultan B2B kami akan segera menghubungi Anda.',
    'reference_id' => $record['id'],
    'whatsapp_url' => $waUrl,
]);
