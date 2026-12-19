<?php

namespace App\Http\Controllers;

use App\Models\BarangTemuan;
use App\Models\Kategori;
use App\Models\Klaim;
use App\Models\SerahTerima;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $laporanMenunggu = BarangTemuan::where('status', 'Menunggu Verifikasi Laporan')->count();
        $klaimMenunggu = Klaim::where('status_klaim', 'Menunggu')->count();
        $barangTersedia = BarangTemuan::where('status', 'Tersedia')->count();
        $barangSelesai = BarangTemuan::where('status', 'Selesai')->count();

        $laporanTerbaru = BarangTemuan::with(['kategori', 'pelapor'])
            ->where('status', 'Menunggu Verifikasi Laporan')
            ->latest()
            ->take(5)
            ->get();

        $klaimTerbaru = Klaim::with(['barangTemuan', 'pengklaim'])
            ->where('status_klaim', 'Menunggu')
            ->latest('tanggal_klaim')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'laporanMenunggu',
            'klaimMenunggu',
            'barangTersedia',
            'barangSelesai',
            'laporanTerbaru',
            'klaimTerbaru'
        ));
    }

    public function laporanIndex(): View
    {
        $laporanList = BarangTemuan::with(['kategori', 'pelapor'])
            ->orderByRaw("FIELD(status, 'Menunggu Verifikasi Laporan', 'Tersedia', 'Diklaim', 'Selesai', 'Laporan Ditolak')")
            ->latest()
            ->paginate(10);

        return view('admin.laporan', compact('laporanList'));
    }

    public function laporanShow(int $id): View
    {
        $barang = BarangTemuan::with(['kategori', 'pelapor', 'klaim.pengklaim'])->findOrFail($id);

        return view('admin.laporan-detail', compact('barang'));
    }

    public function verifikasiLaporan(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'keputusan' => ['required', 'in:Tersedia,Laporan Ditolak'],
        ]);

        $barang = BarangTemuan::where('status', 'Menunggu Verifikasi Laporan')->findOrFail($id);
        $barang->updateStatus($data['keputusan']);

        $msg = $data['keputusan'] === 'Tersedia'
            ? "Laporan '{$barang->nama_barang}' disetujui dan berstatus Tersedia."
            : "Laporan '{$barang->nama_barang}' ditolak.";

        return back()->with('success', $msg);
    }

    public function klaimIndex(): View
    {
        $klaimList = Klaim::with(['barangTemuan.kategori', 'pengklaim', 'serahTerima'])
            ->orderByRaw("FIELD(status_klaim, 'Menunggu', 'Disetujui', 'Ditolak')")
            ->latest('tanggal_klaim')
            ->paginate(10);

        return view('admin.klaim', compact('klaimList'));
    }

    public function verifikasiKlaim(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'keputusan' => ['required', 'in:Disetujui,Ditolak'],
        ]);

        $klaim = Klaim::with('barangTemuan')->where('status_klaim', 'Menunggu')->findOrFail($id);

        DB::transaction(function () use ($klaim, $data) {
            $klaim->verifikasiKlaim($data['keputusan']);
        });

        $msg = $data['keputusan'] === 'Disetujui'
            ? 'Klaim disetujui. Silakan lanjutkan ke proses Serah Terima Barang.'
            : 'Klaim ditolak. Status barang dikembalikan menjadi Tersedia.';

        return back()->with('success', $msg);
    }

    public function serahTerimaIndex(): View
    {
        $siapSerah = Klaim::with(['barangTemuan.kategori', 'pengklaim'])
            ->where('status_klaim', 'Disetujui')
            ->whereDoesntHave('serahTerima')
            ->latest('tanggal_klaim')
            ->get();

        $riwayatSerah = SerahTerima::with(['klaim.barangTemuan', 'klaim.pengklaim', 'petugas'])
            ->latest('tanggal_serah')
            ->paginate(10);

        return view('admin.serah-terima', compact('siapSerah', 'riwayatSerah'));
    }

    public function storeSerahTerima(Request $request, int $klaimId): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_serah' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $klaim = Klaim::with('barangTemuan')
            ->where('status_klaim', 'Disetujui')
            ->whereDoesntHave('serahTerima')
            ->findOrFail($klaimId);

        DB::transaction(function () use ($klaim, $data) {
            SerahTerima::create([
                'id_klaim' => $klaim->id,
                'id_petugas' => Auth::id(),
                'tanggal_serah' => $data['tanggal_serah'],
                'catatan' => $data['catatan'] ?? null,
            ]);

            $klaim->barangTemuan->updateStatus('Selesai');
        });

        return back()->with('success', 'Serah terima barang berhasil dicatat dan status barang menjadi Selesai.');
    }

    public function beritaAcara(int $id): View
    {
        $serah = SerahTerima::with(['klaim.barangTemuan.kategori', 'klaim.pengklaim', 'petugas'])->findOrFail($id);

        return view('admin.berita-acara', compact('serah'));
    }

    public function masterIndex(): View
    {
        $kategoriList = Kategori::withCount('barangTemuan')->orderBy('nama_kategori')->get();
        $userList = User::orderBy('role')->orderBy('nama')->get();

        return view('admin.master', compact('kategoriList', 'userList'));
    }

    public function storeKategori(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50', 'unique:kategori,nama_kategori'],
        ]);

        Kategori::create($data);

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function updateKategori(Request $request, int $id): RedirectResponse
    {
        $kategori = Kategori::findOrFail($id);

        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50', 'unique:kategori,nama_kategori,' . $kategori->id],
        ]);

        $kategori->update($data);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyKategori(int $id): RedirectResponse
    {
        $kategori = Kategori::withCount('barangTemuan')->findOrFail($id);

        if ($kategori->barang_temuan_count > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data barang temuan.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function rekapIndex(Request $request): View
    {
        $status = $request->query('status');
        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        $query = BarangTemuan::with(['kategori', 'pelapor']);

        if ($status) {
            $query->where('status', $status);
        }
        if ($dari) {
            $query->whereDate('waktu_temuan', '>=', $dari);
        }
        if ($sampai) {
            $query->whereDate('waktu_temuan', '<=', $sampai);
        }

        $rekapList = $query->latest('waktu_temuan')->get();

        return view('admin.rekap', compact('rekapList', 'status', 'dari', 'sampai'));
    }
}
