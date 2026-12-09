<?php
require_once __DIR__ . '/db.php';

$id = strtoupper(trim($_GET['id'] ?? ''));
$stmt = $pdo->prepare("SELECT id, barang FROM tags WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$targetUrl = "{$scheme}://{$host}{$dir}/lapor.php?id={$id}";
$qrApiUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($targetUrl);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Stiker QR — <?= htmlspecialchars($id) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 36 36'%3E%3Crect x='2' y='2' width='32' height='32' rx='8' fill='%233B82F6' stroke='%230F172A' stroke-width='2.5'/%3E%3Cpath d='M11 12C11 10.8954 11.8954 10 13 10H23C24.1046 10 25 10.8954 25 12V19C25 20.1046 24.1046 21 23 21H16L11 25V12Z' fill='white'/%3E%3Ccircle cx='15' cy='15.5' r='1.5' fill='%230F172A'/%3E%3Ccircle cx='18' cy='15.5' r='1.5' fill='%230F172A'/%3E%3Ccircle cx='21' cy='15.5' r='1.5' fill='%230F172A'/%3E%3C/svg%3E">
    <style>
        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #FEF9C3; display: flex; flex-direction: column; align-items: center; padding: 40px 16px; color: #0F172A; }
        .controls { margin-bottom: 28px; text-align: center; max-width: 360px; }
        .btn {
            background: #3B82F6; color: white; border: 2.5px solid #0F172A;
            padding: 12px 22px; border-radius: 12px; font-weight: 800; cursor: pointer;
            font-size: 14px; box-shadow: 4px 4px 0px #0F172A;
        }
        .cut-guide {
            border: 2px dashed #64748B;
            padding: 8px;
            border-radius: 16px;
            background: white;
        }
        .sticker {
            width: 320px;
            background: #FFFFFF;
            border: 2.5px solid #0F172A;
            border-radius: 12px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 4px 4px 0px #0F172A;
        }
        .sticker img { width: 108px; height: 108px; flex-shrink: 0; border: 2px solid #0F172A; border-radius: 8px; padding: 4px; }
        .sticker-info h3 { margin: 0 0 4px 0; font-size: 15px; font-weight: 800; }
        .sticker-info p { margin: 0 0 8px 0; font-size: 11.5px; color: #334155; line-height: 1.35; font-weight: 600; }
        .code-pill {
            display: inline-block; background: #FACC15; color: #0F172A;
            border: 1.5px solid #0F172A; font-family: monospace; font-size: 11px;
            padding: 2px 8px; border-radius: 6px; font-weight: 800;
        }

        @media print {
            body { background: white; padding: 0; }
            .controls { display: none; }
            .sticker { box-shadow: none; }
        }
    </style>
</head>
<body>
    <?php if (!$item): ?>
        <p>Kode barang tidak ditemukan.</p>
    <?php else: ?>
        <div class="controls">
            <button class="btn" onclick="window.print()">🖨️ Print Stiker / Save PDF</button>
            <p style="font-size:12px; color:#334155; margin-top:12px; line-height:1.4;">
                <strong>Tips Anti Air:</strong> Gunting ikutin garis putus-putus, tempel di barang, lalu lapisi permukaan atasnya pakai <strong>lakban bening lebar</strong> biar tahan air & gak luntur!
            </p>
        </div>

        <div class="cut-guide">
            <div class="sticker">
                <img src="<?= htmlspecialchars($qrApiUrl) ?>" alt="QR Code">
                <div class="sticker-info">
                    <h3>⚠️ Nemu Barang Ini?</h3>
                    <p>Scan QR ini buat kabari pemiliknya secara aman tanpa bocor kontak.</p>
                    <span class="code-pill">ID: <?= htmlspecialchars($item['id']) ?></span>
                    <div style="font-size:10px; font-weight:800; color:#3B82F6; margin-top:5px;">TitipKabar • <?= htmlspecialchars($item['barang']) ?></div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>