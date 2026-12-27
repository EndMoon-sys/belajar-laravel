<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catatan Belajar</title>
</head>
<body>
    <h1>Catatan Belajar</h1>

    <form action="/catatan" method="POST">
        @csrf
        <div>
            <label for="judul">Judul:</label><br>
            <input type="text" id="judul" name="judul" required>
        </div>
        <br>
        <div>
            <label for="isi">Isi Catatan:</label><br>
            <textarea id="isi" name="isi" rows="4" cols="40" required></textarea>
        </div>
        <br>
        <button type="submit">Simpan Catatan</button>
    </form>

    <hr>

    <h2>Daftar Catatan Tersimpan</h2>
    @forelse ($catatans as $catatan)
        <div>
            <h3>{{ $catatan->judul }}</h3>
            <p>{{ $catatan->isi }}</p>
            <small>Dibuat: {{ $catatan->created_at }}</small>
            <form action="/catatan/{{ $catatan->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
            <hr>
        </div>
    @empty
        <p>Belum ada catatan tersimpan.</p>
    @endforelse

    <br>
    <a href="/profile">Kembali ke Profil</a>
</body>
</html>