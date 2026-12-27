<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use Illuminate\Http\Request;

class CatatanController extends Controller
{
    public function index()
    {
        // Versi SQL: SELECT * FROM catatans ORDER BY created_at DESC
        $catatans = Catatan::latest()->get();
        return view('catatan', ['catatans' => $catatans]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
        ]);

        // Versi SQL: INSERT INTO catatans (judul, isi, ...) VALUES (?, ?, ...)
        Catatan::create($data);

        return redirect('/catatan');
    }

    public function edit(Catatan $catatan)
    {
        // Versi SQL: SELECT * FROM catatans WHERE id = ? LIMIT 1
        return view('catatan-edit', ['catatan' => $catatan]);
    }

    public function update(Request $request, Catatan $catatan)
    {
        $data = $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
        ]);

        // Versi SQL: UPDATE catatans SET judul = ?, isi = ?, updated_at = ? WHERE id = ?
        $catatan->update($data);

        return redirect('/catatan');
    }

    public function destroy(Catatan $catatan)
    {
        // Versi SQL: DELETE FROM catatans WHERE id = ?
        $catatan->delete();

        return redirect('/catatan');
    }
}