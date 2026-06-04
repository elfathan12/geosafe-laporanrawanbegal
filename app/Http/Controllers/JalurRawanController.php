<?php

namespace App\Http\Controllers;

use App\Models\JalurRawan;
use Illuminate\Http\Request;

class JalurRawanController extends Controller
{
    // 1. Menampilkan tabel daftar jalur rawan
    public function index()
    {
        $jalur = JalurRawan::latest()->get(); 
        return view('admin.jalur.index', compact('jalur'));
    }

    // 2. Menampilkan halaman form tambah jalur & peta Leaflet Draw
    public function create()
    {
        return view('admin.jalur.create');
    }

    // 3. Menyimpan data garis dari peta ke database PostgreSQL
    public function store(Request $request)
    {
        $request->validate([
            'nama_jalan' => 'required',
            'tingkat_kerawanan' => 'required',
            'geojson' => 'required'
        ]);

        JalurRawan::create($request->all());

        return redirect()->route('jalur.index')->with('success', 'Jalur rawan berhasil ditambahkan!');
    }

    // 4. Menampilkan halaman form edit & peta (MEMUNCULKAN DATA LAMA)
    public function edit($id)
    {
        $jalur = JalurRawan::findOrFail($id);
        return view('admin.jalur.edit', compact('jalur'));
    }

    // 5. Menyimpan perubahan data ke database
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jalan' => 'required',
            'tingkat_kerawanan' => 'required',
            'geojson' => 'required'
        ]);

        $jalur = JalurRawan::findOrFail($id);
        $jalur->update($request->all());

        return redirect()->route('jalur.index')->with('success', 'Data jalur berhasil diperbarui!');
    }

    // 6. Menghapus data jalur
    public function destroy($id)
    {
        $jalur = JalurRawan::findOrFail($id);
        $jalur->delete();

        return redirect()->route('jalur.index')->with('success', 'Data jalur berhasil dihapus!');
    }
}