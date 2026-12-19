@php
    $dotColor = match($status) {
        'Tersedia', 'Disetujui', 'Selesai' => '#10b981',
        'Menunggu Verifikasi Laporan', 'Menunggu' => '#f59e0b',
        'Diklaim' => '#3b82f6',
        'Laporan Ditolak', 'Ditolak' => '#ef4444',
        default => '#71717a',
    };
@endphp
<span class="badge d-inline-flex align-items-center gap-1 fw-medium px-2 py-1"
      style="background-color:transparent;color:var(--lf-text);border:1px solid var(--lf-border);border-radius:999px;font-size:0.72rem;">
    <span class="rounded-circle d-inline-block" style="width:6px;height:6px;background-color:{{ $dotColor }};"></span>
    {{ $status }}
</span>
