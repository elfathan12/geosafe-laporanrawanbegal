<?php

namespace App\Http\Controllers;

use App\Models\JalurRawan;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function home()
    {
        // Hanya ambil yang approved
        $jalur_rawan = JalurRawan::where('status', 'approved')->get();
        $stats = [
            'total'  => JalurRawan::where('status', 'approved')->count(),
            'tinggi' => JalurRawan::where('status', 'approved')->where('tingkat_kerawanan', 'Tinggi')->count(),
            'sedang' => JalurRawan::where('status', 'approved')->where('tingkat_kerawanan', 'Sedang')->count(),
            'rendah' => JalurRawan::where('status', 'approved')->where('tingkat_kerawanan', 'Rendah')->count(),
        ];
        return view('welcome', compact('jalur_rawan', 'stats'));
    }

    public function index(Request $request)
    {
        $keyword = $request->input('cari');
        
        // Buat query dasar yang hanya mengambil data 'approved'
        $query = JalurRawan::where('status', 'approved');

        if ($keyword) {
            $query->where('nama_jalan', 'ilike', "%" . $keyword . "%");
        } 

        $jalur_rawan = $query->get();

        return view('map.index', compact('jalur_rawan'));
    }
}