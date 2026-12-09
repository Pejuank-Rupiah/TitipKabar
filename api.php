<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';

$action = $_POST['action'] ?? '';
$ip = getClientIp();

// 1. Buat QR Tag Baru (Maksimal 10 tag per jam per IP)
if ($action === 'buat') {
    $sisaTunggu = cekRateLimit("buat_{$ip}", 10, 3600);
    if ($sisaTunggu > 0) {
        echo json_encode(['status' => 'error', 'msg' => 'Terlalu banyak membuat tag. Coba lagi nanti.']);
        exit;
    }

    $barang = trim($_POST['barang'] ?? '');
    $pesanPemilik = trim($_POST['pesan_pemilik'] ?? '');
    $pin = trim($_POST['pin'] ?? '');

    if ($barang === '' || strlen($pin) < 4) {
        echo json_encode(['status' => 'error', 'msg' => 'Nama barang & PIN (min 4 angka) wajib diisi!']);
        exit;
    }

    if ($pesanPemilik === '') {
        $pesanPemilik = 'Halo! Jika menemukan barang ini, kabari saya lewat form di bawah ya.';
    }

    do {
        $id = strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $cek = $pdo->prepare("SELECT COUNT(*) FROM tags WHERE id = ?");
        $cek->execute([$id]);
    } while ($cek->fetchColumn() > 0);

    $stmt = $pdo->prepare("INSERT INTO tags (id, barang, pesan_pemilik, pin_hash) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id, $barang, $pesanPemilik, password_hash($pin, PASSWORD_DEFAULT)]);
    catatPercobaan("buat_{$ip}", 3600);

    echo json_encode(['status' => 'ok', 'id' => $id]);
    exit;
}

// 2. Penemu Mengirim Laporan (Anti-Spam: Honeypot + Maks 3 laporan / 10 menit)
if ($action === 'lapor') {
    // Jebakan Honeypot: jika field tersembunyi 'website_url' terisi, berarti bot
    if (!empty($_POST['website_url'])) {
        echo json_encode(['status' => 'ok']); // Pura-pura sukses biar bot berhenti
        exit;
    }

    $id = strtoupper(trim($_POST['id'] ?? ''));
    $rateKey = "lapor_{$ip}_{$id}";
    $sisaTunggu = cekRateLimit($rateKey, 3, 600);
    if ($sisaTunggu > 0) {
        $menit = ceil($sisaTunggu / 60);
        echo json_encode(['status' => 'error', 'msg' => "Kamu sudah mengirim beberapa laporan. Tunggu {$menit} menit lagi ya."]);
        exit;
    }

    $lokasi = trim($_POST['lokasi'] ?? '');
    $kontak = trim($_POST['kontak'] ?? '');
    $catatan = trim($_POST['catatan'] ?? '');

    if ($id === '' || $lokasi === '' || $kontak === '') {
        echo json_encode(['status' => 'error', 'msg' => 'Lokasi penemuan & kontak penemu wajib diisi!']);
        exit;
    }

    $cek = $pdo->prepare("SELECT id FROM tags WHERE id = ?");
    $cek->execute([$id]);
    if (!$cek->fetch()) {
        echo json_encode(['status' => 'error', 'msg' => 'Kode barang tidak valid!']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO laporan (tag_id, lokasi, kontak, catatan) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id, $lokasi, $kontak, $catatan]);
    catatPercobaan($rateKey, 600);

    echo json_encode(['status' => 'ok']);
    exit;
}

// 3. Pemilik Update Status & Pesan (Anti Brute-Force PIN: Maks 5x salah / 15 menit)
if ($action === 'update_tag') {
    $id = strtoupper(trim($_POST['id'] ?? ''));
    $pin = trim($_POST['pin'] ?? '');
    $rateKey = "pin_{$ip}_{$id}";

    $sisaTunggu = cekRateLimit($rateKey, 5, 900);
    if ($sisaTunggu > 0) {
        $menit = ceil($sisaTunggu / 60);
        echo json_encode(['status' => 'error', 'msg' => "Terlalu banyak percobaan PIN salah. Terkunci selama {$menit} menit."]);
        exit;
    }

    $status = ($_POST['status'] ?? 'AMAN') === 'HILANG' ? 'HILANG' : 'AMAN';
    $pesanPemilik = trim($_POST['pesan_pemilik'] ?? '');

    $stmt = $pdo->prepare("SELECT pin_hash FROM tags WHERE id = ?");
    $stmt->execute([$id]);
    $tag = $stmt->fetch();

    if (!$tag || !password_verify($pin, $tag['pin_hash'])) {
        catatPercobaan($rateKey, 900);
        echo json_encode(['status' => 'error', 'msg' => 'PIN salah!']);
        exit;
    }

    resetPercobaan($rateKey);
    $upd = $pdo->prepare("UPDATE tags SET status = ?, pesan_pemilik = ? WHERE id = ?");
    $upd->execute([$status, $pesanPemilik, $id]);

    echo json_encode(['status' => 'ok']);
    exit;
}

echo json_encode(['status' => 'error', 'msg' => 'Aksi tidak valid']);