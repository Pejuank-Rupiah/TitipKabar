<?php
// Loader .env ringan (tanpa library eksternal)
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) continue;
        [$key, $val] = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($val, " \t\n\r\0\x0B\"'");
    }
}

$host    = $_ENV['DB_HOST'] ?? '127.0.0.1';
$db      = $_ENV['DB_NAME'] ?? 'titipkabar';
$user    = $_ENV['DB_USER'] ?? 'titipkabar';
$pass    = $_ENV['DB_PASS'] ?? '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    error_log("DB Connection Error: " . $e->getMessage());
    http_response_code(500);
    
    if (basename($_SERVER['SCRIPT_NAME']) === 'api.php') {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'msg' => 'Terjadi gangguan koneksi server.']);
    } else {
        echo "Terjadi gangguan koneksi database. Silakan coba beberapa saat lagi.";
    }
    exit;
}