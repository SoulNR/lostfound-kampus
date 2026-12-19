<?php

namespace App\Http\Controllers;

use App\Models\BarangTemuan;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BarangTemuanController extends Controller
{
    /** Tampilkan Form Lapor Barang Ditemukan (/lapor-barang). */
    public function create(): View
    {
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('barang.lapor', compact('kategoriList'));
    }

    /** Proses penyimpanan laporan barang temuan dari mahasiswa penemu. */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_barang'   => ['required', 'string', 'max:100'],
            'kategori_id'   => ['required', 'exists:kategori,id'],
            'deskripsi'     => ['required', 'string'],
            'lokasi_temuan' => ['required', 'string', 'max:150'],
            'waktu_temuan'  => ['required', 'date'],
            'foto'          => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Simpan foto ke storage/app/public/barang (Deployment Diagram L07)
        $fotoPath = $request->file('foto')->store('barang', 'public');

        BarangTemuan::lapor([
            'id_pelapor'    => Auth::id(),
            'kategori_id'   => $validated['kategori_id'],
            'nama_barang'   => $validated['nama_barang'],
            'deskripsi'     => $validated['deskripsi'],
            'lokasi_temuan' => $validated['lokasi_temuan'],
            'waktu_temuan'  => $validated['waktu_temuan'],
            'foto'          => $fotoPath,
        ]);

        return redirect()
            ->route('riwayat.index')
            ->with('success', 'Laporan penemuan barang berhasil disimpan dan menunggu verifikasi admin.');
    }
}
