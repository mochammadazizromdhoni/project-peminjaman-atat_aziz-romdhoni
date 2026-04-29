<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        // 1. Total Alat
        $totalAlat = Alat::count();

        // 2. Menunggu Persetujuan (Status Menunggu / Verifikasi)
        $menungguPersetujuan = Peminjaman::whereIn('status', ['menunggu', 'Verifikasi'])->count();

        // 3. Sedang Dipinjam (Hanya yang sudah disetujui tapi belum kembali)
        $sedangDipinjam = Peminjaman::whereIn('status', ['disetujui', 'Dipinjam'])->count();

        // 4. Selesai Kembali
        $selesaiKembali = Peminjaman::whereIn('status', ['kembali', 'Selesai'])->count();

        return view('admin.dashboard', compact(
            'totalAlat', 
            'menungguPersetujuan', 
            'sedangDipinjam', 
            'selesaiKembali'
        ));
    }
    //KELOLA KATEGORI

    // Menampilkan halaman daftar kategori 
    public function kategori()
    {
        $kategoris = Kategori::all(); // Mengambil data dari tabel kategori 
        return view('admin.kategori', compact('kategoris')); // Membuka file kategori.blade.php 
    }

    // Menyimpan data kategori baru 
    public function storeKategori(Request $req)
    {
        Kategori::create($req->all()); // Simpan ke database 
        return back()->with('success', 'Kategori Ditambah'); // Kembali ke halaman tadi 
    }

    // Menampilkan halaman form edit 
    public function editKategori($id)
    {
        $kategori = Kategori::findOrFail($id); // Cari data yang mau diedit 
        return view('admin.edit_kategori', compact('kategori')); // Buka file edit_kategori.blade.php 
    }

    // Memproses update data kategori 
    public function updateKategori(Request $req, $id)
    {
        $k = Kategori::findOrFail($id); 
        $k->update($req->all()); // Update data di database 
        return redirect()->route('admin.kategori')->with('success', 'Kategori Diupdate'); 
    }

    // Menghapus data kategori 
    public function destroyKategori($id)
    {
        Kategori::destroy($id); // Hapus data dari database 
        return back()->with('success', 'Kategori Dihapus'); // Kembali dengan pesan sukses 
    }

    //KELOLA ALAT

        // Menampilkan halaman daftar alat
    public function alat()
    {
        $alats = Alat::with('kategori')->get();
        $kategoris = Kategori::all();
        return view('admin.alat', compact('alats', 'kategoris'));
    }

    public function storeAlat(Request $req)
    {
        $data = $req->all();

        // Cek jika ada upload foto
        if ($req->hasFile('foto')) {
            $data['foto'] = $req->file('foto')->store('alat', 'public');
        }

        Alat::create($data);
        return back()->with('success', 'Alat Berhasil Ditambah dengan Foto');
    }

    public function editAlat($id)
    {
       $alat = Alat::findOrFail($id); 
       $kategoris = Kategori::all();
       return view('admin.edit_alat', compact('alat', 'kategoris')); 
    }

    public function updateAlat(Request $req, $id)
    {
        $a = Alat::findOrFail($id); 
        $data = $req->all();

        // Logika Update Foto
        if ($req->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($a->foto) {
                Storage::disk('public')->delete($a->foto);
            }
            // Simpan foto baru
            $data['foto'] = $req->file('foto')->store('alat', 'public');
        }

        $a->update($data); 
        return redirect()->route('admin.alat')->with('success', 'Alat Berhasil Diupdate'); 
    }

    public function destroyAlat($id)
    {
        $a = Alat::findOrFail($id);
        // Hapus file foto dari folder storage sebelum hapus data
        if ($a->foto) {
            Storage::disk('public')->delete($a->foto);
        }
        $a->delete();
        return back()->with('success', 'Alat Dihapus'); 
    }

// KELOLA USER

    // Menampilkan halaman daftar user 
    public function user()
    {
        $users = User::all(); // Mengambil semua data user 
        return view('admin.user', compact('users')); 
    }

    // Menyimpan data user baru 
    public function storeUser(Request $req)
    {
        // Password wajib di-bcrypt sesuai panduan 
        User::create([
            'name' => $req->name,
            'email' => $req->email,
            'password' => bcrypt($req->password),
            'role' => $req->role
        ]); 

        return back()->with('success', 'User Ditambah'); 
    }

    // Menampilkan halaman form edit user
    public function editUser($id)
    {
        $user = User::findOrFail($id); // Gunakan $user (tunggal) agar sinkron dengan compact 
        return view('admin.edit_user', compact('user')); 
    }

    // Memproses update data user
    public function updateUser(Request $req, $id)
    {
        $u = User::findOrFail($id); 
        
        $data = [
            'name' => $req->name,
            'email' => $req->email,
            'role' => $req->role
        ]; 

        // Jika password diisi, maka enkripsi dan masukkan ke data update 
        if ($req->password) {
            $data['password'] = bcrypt($req->password); 
        }

        $u->update($data); 
        return redirect()->route('admin.user')->with('success', 'User Diupdate'); // [cite: 115]
    }

    // Menghapus data user
    public function destroyUser($id)
    {
        User::destroy($id); 
        return back()->with('success', 'User Dihapus'); 
    }

    //KELOLA PEMINJAMAN 
        // Menampilkan halaman daftar peminjaman
    public function peminjaman()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->latest()->get();
        return view('admin.peminjaman', compact('peminjamans'));
    }

    // Menghapus data peminjaman
    public function destroyPeminjaman($id)
    {
        Peminjaman::destroy($id);
        return back()->with('success', 'Peminjaman Dihapus');
    }

    // Versi 1: Cetak Satu Data (Invoice)
    public function cetakSatu($id)
    {
        $peminjaman = Peminjaman::with(['user', 'alat'])->findOrFail($id);
        return view('admin.cetak_satu', compact('peminjaman'));
    }

    // Versi 2: Cetak Semua Data (Laporan Rekap)
    public function cetakSemua()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->latest()->get();
        return view('admin.cetak_semua', compact('peminjamans'));
    }
}