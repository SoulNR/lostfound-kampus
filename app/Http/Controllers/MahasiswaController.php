<?php

namespace App\Http\Controllers;

use App\Models\BarangTemuan;
use App\Models\Kategori;
use App\Models\Klaim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function dashboard(): View
    {
        $userId = Auth::id();
        $totalLaporanSaya = BarangTemuan::where('id_pelapor', $userId)->count();
        $totalKlaimSaya = Klaim::where('id_pengklaim', $userId)->count();
        $totalBarangTersedia = BarangTemuan::where('status', 'Tersedia')->count();

        $barangTerbaru = BarangTemuan::with('kategori')
            ->where('status', 'Tersedia')
            ->latest('waktu_temuan')
            ->take(6)
            ->get();

        return view('mahasiswa.dashboard', compact(
            'totalLaporanSaya',
            'totalKlaimSaya',
            'totalBarangTersedia',
            'barangTerbaru'
        ));
    }

    public function cariBarang(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori_id');

        $query = BarangTemuan::with(['kategori', 'pelapor'])
            ->where('status', 'Tersedia');

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_barang', 'like', "%{$keyword}%")
                  ->orWhere('deskripsi', 'like', "%{$keyword}%")
                  ->orWhere('lokasi_temuan', 'like', "%{$keyword}%");
            });
        }

        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        $barangList = $query->latest('waktu_temuan')->paginate(9)->withQueryString();
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('mahasiswa.cari', compact('barangList', 'kategoriList', 'keyword', 'kategoriId'));
    }

    public function showBarang(int $id): View
    {
        $barang = BarangTemuan::with(['kategori', 'pelapor'])->findOrFail($id);

        return view('mahasiswa.detail', compact('barang'));
    }

    public function riwayat(): View
    {
        $userId = Auth::id();

        $laporanSaya = BarangTemuan::with('kategori')
            ->where('id_pelapor', $userId)
            ->latest()
            ->get();

        $klaimSaya = Klaim::with(['barangTemuan.kategori', 'serahTerima'])
            ->where('id_pengklaim', $userId)
            ->latest('tanggal_klaim')
            ->get();

        return view('mahasiswa.riwayat', compact('laporanSaya', 'klaimSaya'));
    }

    public function editProfil(): View
    {
        $user = Auth::user();
        return view('mahasiswa.profil', compact('user'));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $update = [
            'nama' => $data['nama'],
            'no_hp' => $data['no_hp'],
        ];

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $update['foto_profil'] = $request->file('foto_profil')->store('profil', 'public');
        }

        if (!empty($data['password'])) {
            $update['password'] = Hash::make($data['password']);
        }

        $user->update($update);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
