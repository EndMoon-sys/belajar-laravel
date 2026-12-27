<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - {{ $nama }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            margin: 0;
            padding: 32px 16px;
        }
        .container {
            max-width: 720px;
            margin: 0 auto;
        }
        nav {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 12px;
            border-bottom: 1px solid #d1d5db;
        }
        nav a {
            text-decoration: none;
            color: #4b5563;
            font-weight: 500;
        }
        nav a:hover, nav a.active {
            color: #1d4ed8;
        }
        .card {
            background: #ffffff;
            border-radius: 10px;
            padding: 28px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        h1 { margin-top: 0; font-size: 1.75rem; }
        ol { padding-left: 20px; line-height: 1.8; }
        .actions { margin-top: 20px; display: flex; gap: 12px; }
        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            background: #1d4ed8;
            color: #ffffff;
        }
        .btn-secondary {
            background: #e5e7eb;
            color: #1f2937;
        }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="/profile" class="active">Profil</a>
            <a href="/kontak">Kontak</a>
            <a href="/catatan">Catatan Belajar</a>
        </nav>

        <div class="card">
            <h1>Halo, nama saya {{ $nama }}!</h1>
            <p>Saya adalah mahasiswa Informatika yang memiliki minat di <strong>AI/ML &amp; Cyber Security</strong>.</p>

            <h3>Target belajar saya:</h3>
            <ol>
                <li>Python</li>
                <li>Cyber Security</li>
                <li>SQL &amp; Git</li>
            </ol>

            <div class="actions">
                <a href="/catatan" class="btn">Buka Catatan Belajar</a>
                <a href="/kontak" class="btn btn-secondary">Hubungi Saya</a>
            </div>
        </div>
    </div>
</body>
</html>