<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';

$id = strtoupper(trim($_POST['id'] ?? $_GET['id'] ?? ''));
$pin = trim($_POST['pin'] ?? '');
$tagData = null;
$laporanList = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ip = getClientIp();
    $rateKey = "pin_{$ip}_{$id}";
    $sisaTunggu = cekRateLimit($rateKey, 5, 900);

    if ($sisaTunggu > 0) {
        $menit = ceil($sisaTunggu / 60);
        $error = "Terlalu banyak percobaan PIN salah. Coba lagi dalam {$menit} menit.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM tags WHERE id = ?");
        $stmt->execute([$id]);
        $tag = $stmt->fetch();
        
        if (!$tag || !password_verify($pin, $tag['pin_hash'])) {
            catatPercobaan($rateKey, 900);
            $error = 'Kode barang tidak ditemukan atau PIN salah!';
        } else {
            resetPercobaan($rateKey);
            $tagData = $tag;
            $stmtLaporan = $pdo->prepare("SELECT * FROM laporan WHERE tag_id = ? ORDER BY waktu DESC");
            $stmtLaporan->execute([$id]);
            $laporanList = $stmtLaporan->fetchAll();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pantau Barang — TitipKabar</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 36 36'%3E%3Crect x='2' y='2' width='32' height='32' rx='8' fill='%233B82F6' stroke='%230F172A' stroke-width='2.5'/%3E%3Cpath d='M11 12C11 10.8954 11.8954 10 13 10H23C24.1046 10 25 10.8954 25 12V19C25 20.1046 24.1046 21 23 21H16L11 25V12Z' fill='white'/%3E%3Ccircle cx='15' cy='15.5' r='1.5' fill='%230F172A'/%3E%3Ccircle cx='18' cy='15.5' r='1.5' fill='%230F172A'/%3E%3Ccircle cx='21' cy='15.5' r='1.5' fill='%230F172A'/%3E%3C/svg%3E">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #E0F2FE;
            --dark: #0F172A;
            --border: 2.5px solid #0F172A;
            --shadow: 5px 5px 0px #0F172A;
        }
        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body {
            background-color: var(--bg);
            background-image: radial-gradient(#0F172A 1px, transparent 1px);
            background-size: 20px 20px;
            color: var(--dark);
            max-width: 460px;
            margin: 32px auto;
            padding: 0 16px;
        }
        .card { background: white; border: var(--border); border-radius: 16px; padding: 24px; box-shadow: var(--shadow); }
        label { font-size: 12px; font-weight: 800; display: block; margin-top: 12px; text-transform: uppercase; }
        input, select, textarea {
            width: 100%; margin-top: 6px; padding: 11px;
            border: var(--border); border-radius: 10px; font-size: 14px; background: #F8FAFC;
        }
        button {
            width: 100%; margin-top: 16px; padding: 13px;
            background: var(--dark); color: white; font-size: 14px; font-weight: 800;
            border: var(--border); border-radius: 12px; box-shadow: 4px 4px 0px #3B82F6; cursor: pointer;
            transition: transform 0.1s, box-shadow 0.1s;
        }
        button:active { transform: translate(3px, 3px); box-shadow: 1px 1px 0px var(--dark); }
        .btn-save { background: #3B82F6; box-shadow: 4px 4px 0px var(--dark); }
        .manage-box {
            background: #FEF9C3; border: var(--border); border-radius: 12px;
            padding: 16px; margin-bottom: 20px; box-shadow: 3px 3px 0px var(--dark);
        }
        .item-lapor {
            background: #F1F5F9; border: 2px solid var(--dark); border-radius: 12px;
            padding: 14px; margin-bottom: 12px; font-size: 14px; line-height: 1.5;
        }
        .btn-stiker {
            background: #FACC15; color: var(--dark); border: 2px solid var(--dark);
            padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 800; text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="margin-top:0;">📬 Pantau & Atur Tag</h2>
        <form method="POST">
            <label>Kode Barang</label>
            <input type="text" name="id" value="<?= htmlspecialchars($id) ?>" placeholder="Contoh: A9F21C" required>
            
            <label>PIN Rahasia</label>
            <input type="password" name="pin" value="<?= htmlspecialchars($pin) ?>" placeholder="Masukkan PIN kamu" required>
            
            <button type="submit">🔓 Buka Dashboard</button>
        </form>

        <?php if ($error): ?>
            <p style="color:#DC2626; font-weight:700; font-size:13px; margin-top:12px;">⚠️ <?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($tagData !== null): ?>
            <hr style="border:0; border-top:2.5px dashed var(--dark); margin:24px 0;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <h3 style="margin:0; font-size:18px;">📦 <?= htmlspecialchars($tagData['barang']) ?></h3>
                <a href="stiker.php?id=<?= htmlspecialchars($tagData['id']) ?>" target="_blank" class="btn-stiker">🖨️ Stiker</a>
            </div>

            <div class="manage-box">
                <form id="formUpdate">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($tagData['id']) ?>">
                    <input type="hidden" name="pin" value="<?= htmlspecialchars($pin) ?>">
                    
                    <label style="margin-top:0;">Status Barang</label>
                    <select name="status">
                        <option value="AMAN" <?= $tagData['status'] === 'AMAN' ? 'selected' : '' ?>>🟢 AMAN (Mode Normal)</option>
                        <option value="HILANG" <?= $tagData['status'] === 'HILANG' ? 'selected' : '' ?>>🚨 HILANG (Munculin Alert Merah)</option>
                    </select>

                    <label>Pesan Buat Penemu</label>
                    <textarea name="pesan_pemilik" rows="3"><?= htmlspecialchars($tagData['pesan_pemilik']) ?></textarea>

                    <button type="submit" class="btn-save">💾 Simpan Perubahan</button>
                </form>
            </div>

            <h4 style="margin-bottom:12px;">📥 Laporan Masuk (<?= count($laporanList) ?>)</h4>
            <?php if (empty($laporanList)): ?>
                <p style="color:#64748B; font-size:13px;">Belum ada kabar masuk buat barang ini.</p>
            <?php else: ?>
                <?php foreach ($laporanList as $l): ?>
                    <div class="item-lapor">
                        <strong>📍 Lokasi:</strong> <?= htmlspecialchars($l['lokasi']) ?><br>
                        <strong>📞 Kontak:</strong> <?= htmlspecialchars($l['kontak']) ?><br>
                        <?php if ($l['catatan']): ?><strong>📝 Catatan:</strong> <?= nl2br(htmlspecialchars($l['catatan'])) ?><br><?php endif; ?>
                        <span style="display:inline-block; margin-top:6px; font-size:11px; font-weight:700; color:#475569;">🕒 <?= date('d M Y, H:i', strtotime($l['waktu'])) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
        
        <div style="text-align:center; margin-top:20px; font-size:13px; font-weight:700;">
            <a href="index.php" style="color:#3B82F6;">&larr; Bikin QR Tag Baru</a>
        </div>
    </div>

    <script>
        const formUpd = document.getElementById('formUpdate');
        if (formUpd) {
            formUpd.onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData(formUpd);
                fd.append('action', 'update_tag');
                const res = await fetch('api.php', { method: 'POST', body: fd });
                const json = await res.json();
                if (json.status === 'ok') {
                    alert('✅ Mantap! Status & pesan berhasil di-update.');
                } else {
                    alert(json.msg);
                }
            };
        }
    </script>
</body>
</html>