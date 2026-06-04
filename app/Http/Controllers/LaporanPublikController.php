<?php

namespace App\Http\Controllers;

use App\Models\JalurRawan;
use Illuminate\Http\Request;

class LaporanPublikController extends Controller
{
    public function create()
    {
        // Menampilkan halaman form peta untuk masyarakat
        return view('lapor.create');
    }

    public function store(Request $request)
    {
        // Validasi data yang dikirim masyarakat
        $request->validate([
            'nama_jalan' => 'required|string|max:255',
            'tingkat_kerawanan' => 'required|in:Tinggi,Sedang,Rendah',
            'geojson' => 'required',
        ]);

        // Simpan ke database dengan status otomatis 'pending'
        JalurRawan::create([
            'nama_jalan' => $request->nama_jalan,
            'tingkat_kerawanan' => $request->tingkat_kerawanan,
            'keterangan' => $request->keterangan,
            'geojson' => $request->geojson,
            'status' => 'pending', 
        ]);

        // Kembalikan ke halaman utama dengan pesan sukses
        return redirect('/')->with('success', 'Terima kasih! Laporan jalur rawan berhasil dikirim dan sedang menunggu tinjauan Admin.');
    }
}