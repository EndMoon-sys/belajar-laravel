<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catatan Belajar</title>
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
            margin-bottom: 20px;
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
        button, .btn-edit {
            display: inline-block;
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary { background: #1d4ed8; color: #ffffff; }
        .btn-edit { background: #f59e0b; color: #111827; }
        .btn-danger { background: #dc2626; color: #ffffff; }
        .note-item {
            border-top: 1px solid #e5e7eb;
            padding-top: 16px;
            margin-top: 16px;
        }
        .note-item h3 { margin: 0 0 6px; }
        .note-item p { margin: 0 0 8px; white-space: pre-wrap; }
        .note-meta { color: #6b7280; font-size: 0.85rem; }
        .note-actions {
            margin-top: 10px;
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .note-actions form { margin: 0; }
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
            <h1>Catatan Belajar</h1>

            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/catatan" method="POST">
                @csrf
                <label for="judul">Judul</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required>

                <label for="isi">Isi Catatan</label>
                <textarea id="isi" name="isi" rows="4" required>{{ old('isi') }}</textarea>

                <button type="submit" class="btn-primary">Simpan Catatan</button>
            </form>
        </div>

        <div class="card">
            <h2>Daftar Catatan Tersimpan</h2>

            @forelse ($catatans as $catatan)
                <div class="note-item">
                    <h3>{{ $catatan->judul }}</h3>
                    <p>{{ $catatan->isi }}</p>
                    <div class="note-meta">Dibuat: {{ $catatan->created_at }}</div>
                    <div class="note-actions">
                        <a href="/catatan/{{ $catatan->id }}/edit" class="btn-edit">Edit</a>
                        <form action="/catatan/{{ $catatan->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p>Belum ada catatan tersimpan.</p>
            @endforelse
        </div>
    </div>
</body>
</html>