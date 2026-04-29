<?php

namespace App\Http\Controllers;

use App\Models\Alat; 
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamController extends Controller
{
    /**
     * Menampilkan Halaman Dashboard Peminjam (Katalog Alat)
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        // Eager Loading 'kategori' agar foto dan nama kategori muncul lancar
        $alats = Alat::with('kategori') 
            ->when($search, function ($query, $search) {
                return $query->where('nama_alat', 'like', "%{$search}%");
            })
            ->get();

        // Mengambil riwayat singkat untuk dashboard jika diperlukan
        $riwayats = Peminjaman::with('alat')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('dashboard', compact('alats', 'riwayats'));
    }

    /**
     * Menampilkan Halaman Riwayat Lengkap
     */
    public function riwayat()
    {
        // Pastikan memanggil relasi alat.kategori agar foto muncul di tabel riwayat
        $riwayats = Peminjaman::with(['alat.kategori'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('riwayat', compact('riwayats'));
    }

    /**
     * Memproses Pengajuan Peminjaman
     */
    public function store(Request $req)
    {
        // 1. Validasi input
        $req->validate([
            'alat_id' => 'required|exists:alats,id',
            'jumlah' => 'required|numeric|min:1',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ], [
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam minimal hari ini.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
        ]);

        $alat = Alat::findOrFail($req->alat_id);

        // 2. Cek ketersediaan stok
        if ($req->jumlah > $alat->stok) {
            return back()->with('error', 'Maaf, stok ' . $alat->nama_alat . ' tidak mencukupi!');
        }

        // 3. Simpan data peminjaman
        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $req->alat_id,
            'jumlah' => $req->jumlah,
            'tanggal_pinjam' => $req->tanggal_pinjam,
            'tanggal_kembali' => $req->tanggal_kembali,
            'status' => 'menunggu' // Status default
        ]);

        // 4. Kurangi stok alat
        $alat->decrement('stok', $req->jumlah);

        return back()->with('success', 'Peminjaman ' . $alat->nama_alat . ' berhasil diajukan!');
    }
}