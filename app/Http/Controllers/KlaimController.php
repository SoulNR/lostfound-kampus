<?php

namespace App\Http\Controllers;

use App\Models\BarangTemuan;
use App\Models\Klaim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class KlaimController extends Controller
{
    /** Tampilkan Form Ajukan Klaim (/barang/{id}/klaim). */
    public function create(int $id): View|RedirectResponse
    {
        $barang = BarangTemuan::with('kategori')
            ->where('status', 'Tersedia')
            ->findOrFail($id);

        if ($barang->id_pelapor === Auth::id()) {
            return redirect()->route('barang.show', $barang->id)
                ->with('error', 'Anda tidak dapat mengklaim barang yang Anda laporkan sendiri.');
        }

        return view('klaim.create', compact('barang'));
    }

    /** Proses pengajuan klaim kepemilikan oleh mahasiswa pencari. */
    public function store(Request $request, int $id): RedirectResponse
    {
        // Cek awal: barang harus masih 'Tersedia' (404 jika tidak)
        BarangTemuan::where('status', 'Tersedia')->findOrFail($id);

        $validated = $request->validate([
            'bukti_kepemilikan' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'deskripsi_klaim'   => ['required', 'string', 'min:10'],
            'kontak_aktif'      => ['required', 'string', 'max:20'],
            'pernyataan'        => ['accepted'],
        ]);

        // Simpan bukti ke disk privat (storage/app/private/bukti_klaim) agar tidak terbuka publik
        $buktiPath = $request->file('bukti_kepemilikan')->store('bukti_klaim', 'local');

        try {
            DB::transaction(function () use ($id, $validated, $buktiPath) {
                // Kunci baris barang agar dua klaim bersamaan tidak lolos keduanya
                $barang = BarangTemuan::where('status', 'Tersedia')
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($barang->id_pelapor === Auth::id()) {
                    abort(403, 'Anda tidak dapat mengklaim barang yang Anda laporkan sendiri.');
                }

                Klaim::ajukanKlaim([
                    'id_barang'         => $barang->id,
                    'id_pengklaim'      => Auth::id(),
                    'bukti_kepemilikan' => $buktiPath,
                    'deskripsi_klaim'   => $validated['deskripsi_klaim'],
                    'kontak_klaim'      => $validated['kontak_aktif'],
                ]);

                // State Diagram L05: barang -> 'Diklaim'
                $barang->updateStatus('Diklaim');
            });
        } catch (Throwable $e) {
            // Transaksi gagal: hapus file bukti agar tidak jadi file yatim
            Storage::disk('local')->delete($buktiPath);
            throw $e;
        }

        return redirect()
            ->route('riwayat.index')
            ->with('success', 'Klaim kepemilikan berhasil dikirim dan berstatus Menunggu verifikasi admin.');
    }

    /** Unduh/tampilkan bukti kepemilikan secara privat (hanya pengklaim atau admin). */
    public function showBukti(int $id)
    {
        $klaim = Klaim::findOrFail($id);

        if (!Auth::user()->isAdmin() && $klaim->id_pengklaim !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses bukti kepemilikan ini.');
        }

        if (!Storage::disk('local')->exists($klaim->bukti_kepemilikan)) {
            abort(404, 'Berkas bukti kepemilikan tidak ditemukan.');
        }

        return response()->file(Storage::disk('local')->path($klaim->bukti_kepemilikan));
    }
}
