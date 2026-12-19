<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Serah Terima #{{ $serah->id }}</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
        }
    </style>
</head>
<body class="bg-light py-4">
<div class="container">
    <div class="text-end mb-3 no-print">
        <button onclick="window.print()" class="btn btn-success btn-sm">Cetak / Simpan PDF</button>
    </div>

    <div class="card p-5">
        <div class="d-flex align-items-center gap-3 pb-3 mb-4" style="border-bottom: 2px solid #18181b;">
            <img src="{{ asset('icons/icon-192.png') }}" alt="Logo Lost & Found" class="rounded-3" style="width:52px;height:52px;object-fit:cover;">
            <div class="flex-grow-1">
                <div class="fw-bold">LOST &amp; FOUND KAMPUS &mdash; BERITA ACARA SERAH TERIMA</div>
                <div class="small text-muted">Kampus B, Jl. Raya Tengah No.80, Gedong, Pasar Rebo, Jakarta Timur</div>
            </div>
        </div>

        <p>Pada hari ini, tanggal <strong>{{ $serah->tanggal_serah->format('d F Y, H:i') }} WIB</strong>, telah dilaksanakan serah terima barang temuan dengan rincian sebagai berikut:</p>

        <table class="table table-bordered my-3">
            <tr><th style="width:220px;">Nama Barang</th><td>{{ $serah->klaim->barangTemuan->nama_barang }}</td></tr>
            <tr><th>Kategori</th><td>{{ $serah->klaim->barangTemuan->kategori->nama_kategori }}</td></tr>
            <tr><th>Lokasi Penemuan</th><td>{{ $serah->klaim->barangTemuan->lokasi_temuan }}</td></tr>
            <tr><th>Nama Pemilik (Pengklaim)</th><td>{{ $serah->klaim->pengklaim->nama }} (NPM: {{ $serah->klaim->pengklaim->npm_nip }})</td></tr>
            <tr><th>Kontak Pengklaim</th><td>{{ $serah->klaim->kontak_klaim }}</td></tr>
            <tr><th>Petugas Verifikator</th><td>{{ $serah->petugas->nama }} (NIP: {{ $serah->petugas->npm_nip }})</td></tr>
            <tr><th>Catatan Serah Terima</th><td>{{ $serah->catatan ?? '-' }}</td></tr>
        </table>

        <p>Dengan ditandatanganinya berita acara ini, barang tersebut telah resmi diserahkan kepada pemilik yang sah dan status barang dinyatakan <strong>Selesai</strong>.</p>

        <div class="row mt-5 pt-4 text-center">
            <div class="col-6">
                <p class="mb-5">Penerima / Pemilik Barang,</p>
                <p class="fw-bold mb-0">({{ $serah->klaim->pengklaim->nama }})</p>
            </div>
            <div class="col-6">
                <p class="mb-5">Petugas / Admin Kampus,</p>
                <p class="fw-bold mb-0">({{ $serah->petugas->nama }})</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
