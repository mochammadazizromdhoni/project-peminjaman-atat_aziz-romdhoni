<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    /**
     * DASHBOARD: Hanya menampilkan yang butuh tindakan petugas.
     */
    public function index()
    {
        // Mengambil semua data dengan urutan custom
        $semua_data = Peminjaman::with(['user', 'alat'])
            ->orderByRaw("CASE 
                WHEN status = 'menunggu' THEN 1 
                WHEN status = 'disetujui' THEN 2 
                WHEN status = 'kembali' THEN 3 
                WHEN status = 'ditolak' THEN 4 
                ELSE 5 END")
            ->latest() // Tetap urutkan berdasarkan yang terbaru di dalam grup status yang sama
            ->get();

        return view('petugas.dashboard', compact('semua_data'));
    }

    public function approve($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $alat = Alat::findOrFail($pinjam->alat_id);

        if ($alat->stok > 0) {
            $pinjam->update(['status' => 'disetujui']);
            $alat->decrement('stok'); 
            return back()->with('success', 'Peminjaman telah disetujui.');
        }
        return back()->with('error', 'Stok alat sudah habis!');
    }

    public function reject($id)
    {
        Peminjaman::where('id', $id)->update(['status' => 'ditolak']);
        return back()->with('success', 'Permintaan peminjaman ditolak.');
    }

    public function return($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        
        $pinjam->update([
            'status' => 'kembali', 
            'tgl_dikembalikan' => now()
        ]);

        Alat::where('id', $pinjam->alat_id)->increment('stok');
        
        return back()->with('success', 'Barang telah diterima kembali oleh petugas.');
    }
}