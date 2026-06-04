<?php

namespace App\Http\Controllers;

use App\Models\JalurRawan;
use Illuminate\Http\Request;

class AdminPersetujuanController extends Controller
{
    public function index()
    {
        // Ambil semua data yang statusnya masih 'pending'
        $laporans = JalurRawan::where('status', 'pending')->latest()->get();
        return view('admin.persetujuan', compact('laporans'));
    }

    public function approve($id)
    {
        // Ubah status jadi 'approved' agar tampil di peta publik
        $laporan = JalurRawan::findOrFail($id);
        $laporan->update(['status' => 'approved']);
        
        return back()->with('success', 'Laporan masyarakat berhasil disetujui dan kini tampil di peta publik.');
    }

    public function reject($id)
    {
        // Hapus data jika laporan dianggap tidak valid/spam
        $laporan = JalurRawan::findOrFail($id);
        $laporan->delete();
        
        return back()->with('success', 'Laporan masyarakat ditolak dan dihapus.');
    }
}