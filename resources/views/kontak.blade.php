<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Saya</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
        }
        th { background: #f9fafb; }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #1d4ed8;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="/profile">Profil</a>
            <a href="/kontak" class="active">Kontak</a>
            <a href="/catatan">Catatan Belajar</a>
        </nav>

        <div class="card">
            <h1>Hubungi Saya</h1>
            <p>Berikut informasi kontak yang bisa dihubungi:</p>

            <table>
                <thead>
                    <tr>
                        <th>Platform</th>
                        <th>Alamat</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>GitHub</td>
                        <td><a href="https://github.com/EndMoon-sys" target="_blank" rel="noopener noreferrer">github.com/EndMoon-sys</a></td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td>henry@contoh.com</td>
                    </tr>
                </tbody>
            </table>

            <a href="/profile" class="back-link">&larr; Kembali ke Profil</a>
        </div>
    </div>
</body>
</html>