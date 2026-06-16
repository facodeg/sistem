@php
    $map = [
        'Diajukan' => 'bg-label-secondary',
        'Disurvey' => 'bg-label-info',
        'SKRD_Terbit' => 'bg-label-primary',
        'Diverifikasi' => 'bg-label-primary',
        'Disetujui_PA' => 'bg-label-warning',
        'Dibayar' => 'bg-label-success',
        'Pengujian' => 'bg-label-info',
        'Selesai' => 'bg-label-success',
        'Ditolak' => 'bg-label-danger',
        'Dibatalkan' => 'bg-label-dark',
    ];
    $cls = $map[$status] ?? 'bg-label-secondary';
@endphp
<span class="badge {{ $cls }}">{{ str_replace('_', ' ', $status) }}</span>
