<?php
require_once __DIR__ . '/db.php';

$id = strtoupper(trim($_GET['id'] ?? ''));
$stmt = $pdo->prepare("SELECT * FROM tags WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kabar Barang Ditemukan — TitipKabar</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 36 36'%3E%3Crect x='2' y='2' width='32' height='32' rx='8' fill='%233B82F6' stroke='%230F172A' stroke-width='2.5'/%3E%3Cpath d='M11 12C11 10.8954 11.8954 10 13 10H23C24.1046 10 25 10.8954 25 12V19C25 20.1046 24.1046 21 23 21H16L11 25V12Z' fill='white'/%3E%3Ccircle cx='15' cy='15.5' r='1.5' fill='%230F172A'/%3E%3Ccircle cx='18' cy='15.5' r='1.5' fill='%230F172A'/%3E%3Ccircle cx='21' cy='15.5' r='1.5' fill='%230F172A'/%3E%3C/svg%3E">
    <style>
        :root {
            --bg: #DCFCE7;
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
        .alert-hilang {
            background: #FEE2E2;
            border: var(--border);
            color: #991B1B;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
            box-shadow: 3px 3px 0px #991B1B;
        }
        .item-pill {
            display: inline-block;
            background: #FEF08A;
            border: 2px solid var(--dark);
            padding: 4px 12px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 14px;
        }
        .quote {
            background: #F8FAFC;
            border: 2px solid var(--dark);
            border-left: 6px solid #3B82F6;
            border-radius: 10px;
            padding: 12px;
            margin: 16px 0;
            font-size: 14px;
            line-height: 1.5;
        }
        label { font-size: 13px; font-weight: 800; display: block; margin-top: 12px; text-transform: uppercase; }
        input, textarea {
            width: 100%; margin-top: 6px; padding: 12px;
            border: var(--border); border-radius: 10px; font-size: 14px; background: #F8FAFC;
        }
        input:focus, textarea:focus { outline: none; background: white; box-shadow: 3px 3px 0px #22C55E; }
        button {
            width: 100%; margin-top: 18px; padding: 14px;
            background: #22C55E; color: var(--dark); font-size: 15px; font-weight: 800;
            border: var(--border); border-radius: 12px; box-shadow: 4px 4px 0px var(--dark); cursor: pointer;
        }
        button:active { transform: translate(3px, 3px); box-shadow: 1px 1px 0px var(--dark); }
        .success-box {
            display: none; background: #BBF7D0; border: var(--border); border-radius: 12px;
            padding: 18px; text-align: center; font-weight: 800; font-size: 14px; box-shadow: 4px 4px 0px var(--dark);
        }
    </style>
</head>
<body>
    <div class="card">
        <?php if (!$item): ?>
            <h2 style="margin-top:0;">❌ QR Tidak Dikenali</h2>
            <p style="font-size:14px;">Kode barang ini gak terdaftar di sistem TitipKabar.</p>
        <?php else: ?>
            <?php if ($item['status'] === 'HILANG'): ?>
                <div class="alert-hilang">
                    <strong>🚨 STATUS: BARANG HILANG!</strong><br>
                    Pemiliknya lagi nyariin barang ini banget. Tolong bantu kabari lewat form di bawah ya!
                </div>
            <?php endif; ?>

            <h2 style="margin:0 0 8px 0;">🙌 Nemu Barang Ini?</h2>
            <div><span class="item-pill">📦 <?= htmlspecialchars($item['barang']) ?> (<?= htmlspecialchars($id) ?>)</span></div>

            <div class="quote">
                <strong style="font-size:12px; text-transform:uppercase; color:#3B82F6;">Pesan dari Pemilik:</strong><br>
                <?= nl2br(htmlspecialchars($item['pesan_pemilik'])) ?>
            </div>

            <form id="formLapor">
                <input type="text" name="website_url" style="display:none !important;" tabindex="-1" autocomplete="off">
                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                <label>Posisi Barang Sekarang / Titip Di Mana?</label>
                <input type="text" name="lokasi" placeholder="Misal: Dititip di Pos Satpam Depan / Meja Piket" required>
                
                <label>Kontak Kamu (WA / IG / Kelas)</label>
                <input type="text" name="kontak" placeholder="Biar pemiliknya bisa ngehubungin balik" required>
                
                <label>Catatan Tambahan (Opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Info tambahan kalau ada..."></textarea>
                
                <button type="submit">🚀 Kirim Kabar ke Pemilik</button>
            </form>

            <div id="sukses" class="success-box">
                🎉 Makasih banyak orang baik!<br>
                <span style="font-weight:500; font-size:13px;">Kabar dari kamu udah masuk ke dashboard pemilik barang.</span>
            </div>
        <?php endif; ?>
    </div>

    <script>
        const form = document.getElementById('formLapor');
        if (form) {
            form.onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData(form);
                fd.append('action', 'lapor');
                const res = await fetch('api.php', { method: 'POST', body: fd });
                const json = await res.json();
                if (json.status === 'ok') {
                    form.style.display = 'none';
                    document.getElementById('sukses').style.display = 'block';
                } else {
                    alert(json.msg);
                }
            };
        }
    </script>
</body>
</html>