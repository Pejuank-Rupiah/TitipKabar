<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TitipKabar — Anti Drama Barang Hilang</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 36 36'%3E%3Crect x='2' y='2' width='32' height='32' rx='8' fill='%233B82F6' stroke='%230F172A' stroke-width='2.5'/%3E%3Cpath d='M11 12C11 10.8954 11.8954 10 13 10H23C24.1046 10 25 10.8954 25 12V19C25 20.1046 24.1046 21 23 21H16L11 25V12Z' fill='white'/%3E%3Ccircle cx='15' cy='15.5' r='1.5' fill='%230F172A'/%3E%3Ccircle cx='18' cy='15.5' r='1.5' fill='%230F172A'/%3E%3Ccircle cx='21' cy='15.5' r='1.5' fill='%230F172A'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #FEF9C3;
            --card: #FFFFFF;
            --primary: #3B82F6;
            --accent: #FACC15;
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
        .card {
            background: var(--card);
            border: var(--border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: var(--shadow);
        }
        .header-brand { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .pill-tag {
            background: var(--accent);
            border: 2px solid var(--dark);
            font-size: 11px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 99px;
            text-transform: uppercase;
        }
        p.sub { font-size: 14px; color: #334155; margin-top: 0; line-height: 1.5; }
        label { font-size: 13px; font-weight: 800; display: block; margin-top: 14px; text-transform: uppercase; letter-spacing: 0.3px; }
        .hint { font-size: 11px; color: #64748B; font-weight: 500; text-transform: none; }
        input, textarea {
            width: 100%;
            margin-top: 6px;
            padding: 12px;
            border: var(--border);
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            background: #F8FAFC;
            transition: 0.15s;
        }
        input:focus, textarea:focus {
            outline: none;
            background: #FFFFFF;
            box-shadow: 3px 3px 0px var(--primary);
        }
        button.btn-main {
            width: 100%;
            margin-top: 20px;
            padding: 14px;
            background: var(--primary);
            color: white;
            font-size: 15px;
            font-weight: 800;
            border: var(--border);
            border-radius: 12px;
            box-shadow: 4px 4px 0px var(--dark);
            cursor: pointer;
            transition: transform 0.1s, box-shadow 0.1s;
        }
        button.btn-main:active {
            transform: translate(3px, 3px);
            box-shadow: 1px 1px 0px var(--dark);
        }
        .qr-box {
            display: none;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 2.5px dashed var(--dark);
            text-align: center;
        }
        .code-badge {
            background: var(--accent);
            border: 2px solid var(--dark);
            padding: 4px 12px;
            border-radius: 8px;
            font-weight: 800;
            font-family: monospace;
            font-size: 16px;
        }
        .qr-frame {
            display: inline-block;
            background: white;
            border: var(--border);
            border-radius: 14px;
            padding: 10px;
            box-shadow: 4px 4px 0px var(--dark);
            margin: 12px 0;
        }
        .btn-action {
            display: block;
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: var(--border);
            border-radius: 10px;
            font-weight: 800;
            font-size: 14px;
            text-decoration: none;
            box-shadow: 3px 3px 0px var(--dark);
        }
        .btn-print { background: var(--dark); color: white; }
        .btn-pantau { background: #E0F2FE; color: var(--dark); }
        .footer-link { text-align: center; margin-top: 20px; font-size: 13px; font-weight: 700; }
        .footer-link a { color: var(--primary); text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header-brand">
            <svg width="165" height="36" viewBox="0 0 180 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="2" y="4" width="32" height="32" rx="8" fill="#3B82F6" stroke="#0F172A" stroke-width="2.5"/>
                <path d="M11 14C11 12.8954 11.8954 12 13 12H23C24.1046 12 25 12.8954 25 14V21C25 22.1046 24.1046 23 23 23H16L11 27V14Z" fill="white"/>
                <circle cx="15" cy="17.5" r="1.5" fill="#0F172A"/>
                <circle cx="18" cy="17.5" r="1.5" fill="#0F172A"/>
                <circle cx="21" cy="17.5" r="1.5" fill="#0F172A"/>
                <text x="42" y="26" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="20" fill="#0F172A">Titip<tspan fill="#3B82F6">Kabar</tspan></text>
            </svg>
            <span class="pill-tag">Privasi Aman</span>
        </div>
        <p class="sub">Bikin stiker QR buat barang kesayanganmu. Kalau ketinggalan, penemu tinggal scan tanpa perlu tau nomor WA pribadimu.</p>
        
        <form id="formBuat">
            <label>Nama Barang</label>
            <input type="text" name="barang" placeholder="Misal: Tumbler Corkcicle / Helm Bogo" required>
            
            <label>Pesan Buat Penemu <span class="hint">(Opsional)</span></label>
            <textarea name="pesan_pemilik" rows="2" placeholder="Misal: Tolong titip ke pos satpam atau kabari lewat form ini ya, makasih banyak! 🙏"></textarea>
            
            <label>PIN Rahasia <span class="hint">(Min. 4 digit)</span></label>
            <input type="password" name="pin" placeholder="Buat buka laporan & edit status" required>
            
            <button type="submit" class="btn-main">✨ Generate QR Tag Sekarang</button>
        </form>

        <div class="qr-box" id="hasilQR">
            <p style="margin:0; font-weight:700; font-size:14px;">Kode Tag: <span class="code-badge" id="kodeText"></span></p>
            <div class="qr-frame">
                <img id="imgQR" src="" alt="QR Code" style="width:170px; height:170px; display:block;">
            </div>
            <a id="linkPrint" href="#" target="_blank" class="btn-action btn-print">🖨️ Cetak Stiker Siap Potong</a>
            <a id="linkPantau" href="#" class="btn-action btn-pantau">📬 Buka Dashboard Pantau</a>
        </div>
        
        <div class="footer-link">
            Udah punya stiker QR? <a href="pantau.php">Cek Laporan Masuk &rarr;</a>
        </div>
    </div>

    <script>
        document.getElementById('formBuat').onsubmit = async (e) => {
            e.preventDefault();
            const fd = new FormData(e.target);
            fd.append('action', 'buat');
            
            const res = await fetch('api.php', { method: 'POST', body: fd });
            const json = await res.json();
            
            if (json.status === 'ok') {
                const baseUrl = window.location.href.substring(0, window.location.href.lastIndexOf('/'));
                const targetUrl = `${baseUrl}/lapor.php?id=${json.id}`;
                
                document.getElementById('kodeText').innerText = json.id;
                document.getElementById('imgQR').src = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(targetUrl)}`;
                document.getElementById('linkPrint').href = `stiker.php?id=${json.id}`;
                document.getElementById('linkPantau').href = `pantau.php?id=${json.id}`;
                document.getElementById('hasilQR').style.display = 'block';
            } else {
                alert(json.msg);
            }
        };
    </script>
</body>
</html>