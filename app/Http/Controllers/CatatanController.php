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

    public function destroy(Catatan $catatan)
    {
        // Versi SQL: DELETE FROM catatans WHERE id = ?
        $catatan->delete();

    return redirect('/catatan');
    }
}