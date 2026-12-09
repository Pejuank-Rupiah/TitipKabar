<?php
// security.php — Rate Limiter & Anti-Spam ringan berbasis file JSON

function getClientIp(): string {
    // Mendukung Cloudflare Tunnel (CF-Connecting-IP) maupun akses langsung
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        return $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Cek apakah IP sudah melewati batas percobaan.
 * @return int Sisa detik tunggu (0 jika aman / tidak diblokir)
 */
function cekRateLimit(string $key, int $maxAttempts, int $windowSeconds): int {
    $dir = __DIR__ . '/.ratelimit';
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }

    $file = $dir . '/' . hash('sha256', $key) . '.json';
    $now = time();
    $attempts = [];

    if (file_exists($file)) {
        $data = json_decode(file_get_contents($file), true);
        if (is_array($data)) {
            // Simpan hanya percobaan yang masih dalam rentang waktu blokir
            $attempts = array_values(array_filter($data, fn($ts) => ($now - $ts) < $windowSeconds));
        }
    }

    if (count($attempts) >= $maxAttempts) {
        $oldest = min($attempts);
        return max(1, $windowSeconds - ($now - $oldest));
    }

    return 0;
}

/**
 * Catat percobaan gagal / pengiriman baru
 */
function catatPercobaan(string $key, int $windowSeconds): void {
    $dir = __DIR__ . '/.ratelimit';
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }

    $file = $dir . '/' . hash('sha256', $key) . '.json';
    $now = time();
    $attempts = [];

    if (file_exists($file)) {
        $data = json_decode(file_get_contents($file), true);
        if (is_array($data)) {
            $attempts = array_values(array_filter($data, fn($ts) => ($now - $ts) < $windowSeconds));
        }
    }

    $attempts[] = $now;
    file_put_contents($file, json_encode($attempts), LOCK_EX);
}

/**
 * Reset hitungan jika PIN berhasil diverifikasi
 */
function resetPercobaan(string $key): void {
    $file = __DIR__ . '/.ratelimit/' . hash('sha256', $key) . '.json';
    if (file_exists($file)) {
        unlink($file);
    }
}