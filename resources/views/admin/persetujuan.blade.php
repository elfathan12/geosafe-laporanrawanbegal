@extends('layouts.admin') {{-- Sesuaikan dengan nama layout admin Anda, asumsikan dari kode sumber adalah struktur blade standar --}}

@section('title', 'Menunggu Persetujuan')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-lg font-bold text-gray-900">Daftar Laporan Masyarakat</h3>
        <p class="text-sm text-gray-500">Tinjau laporan jalur rawan baru sebelum ditampilkan ke peta publik.</p>
    </div>

    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-green-800 bg-green-50">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th class="px-6 py-3">Tanggal Lapor</th>
                    <th class="px-6 py-3">Nama Jalan</th>
                    <th class="px-6 py-3">Tingkat</th>
                    <th class="px-6 py-3">Keterangan</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporans as $laporan)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $laporan->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $laporan->nama_jalan }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                            {{ $laporan->tingkat_kerawanan == 'Tinggi' ? 'bg-red-100 text-red-700' : 
                               ($laporan->tingkat_kerawanan == 'Sedang' ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700') }}">
                            {{ $laporan->tingkat_kerawanan }}
                        </span>
                    </td>
                    <td class="px-6 py-4 max-w-xs truncate" title="{{ $laporan->keterangan }}">{{ $laporan->keterangan ?? '-' }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <form action="{{ route('admin.approve', $laporan->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">Setujui</button>
                            </form>
                            <form action="{{ route('admin.reject', $laporan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak dan menghapus laporan ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">Tolak</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada laporan masyarakat yang menunggu persetujuan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection