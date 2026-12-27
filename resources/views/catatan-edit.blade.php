<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Catatan</title>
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
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        h1 { margin-top: 0; font-size: 1.75rem; }
        label { font-weight: 600; display: block; margin-bottom: 6px; }
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: inherit;
            font-size: 0.95rem;
            margin-bottom: 14px;
        }
        .actions { display: flex; gap: 10px; align-items: center; }
        button, .btn-secondary {
            display: inline-block;
            padding: 9px 16px;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary { background: #1d4ed8; color: #ffffff; }
        .btn-secondary { background: #e5e7eb; color: #1f2937; }
        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="/profile">Profil</a>
            <a href="/kontak">Kontak</a>
            <a href="/catatan" class="active">Catatan Belajar</a>
        </nav>

        <div class="card">
            <h1>Edit Catatan</h1>

            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/catatan/{{ $catatan->id }}" method="POST">
                @csrf
                @method('PUT')

                <label for="judul">Judul</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $catatan->judul) }}" required>

                <label for="isi">Isi Catatan</label>
                <textarea id="isi" name="isi" rows="5" required>{{ old('isi', $catatan->isi) }}</textarea>

                <div class="actions">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    <a href="/catatan" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>