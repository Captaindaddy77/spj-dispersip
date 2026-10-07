@php
    $color = 'secondary';
    if ($status === \App\Models\PengajuanSpj::STATUS_DRAFT) {
        $color = 'secondary';
    } elseif ($status === \App\Models\PengajuanSpj::STATUS_DIKIRIM_KE_VERIFIKATOR || $status === \App\Models\PengajuanSpj::STATUS_DIKIRIM_KE_BENDAHARA) {
        $color = 'primary';
    } elseif ($status === \App\Models\PengajuanSpj::STATUS_REVISI_VERIFIKATOR || $status === \App\Models\PengajuanSpj::STATUS_REVISI_BENDAHARA) {
        $color = 'warning'; // Bootstrap warning is typically orange/yellow. We use warning with text-dark or text-white depending on theme, or we can use a custom class.
    } elseif ($status === \App\Models\PengajuanSpj::STATUS_SELESAI) {
        $color = 'success';
    }
@endphp
<span class="badge bg-{{ $color }} {{ $color === 'warning' ? 'text-dark' : '' }} fw-semibold shadow-sm">{{ str_replace('_', ' ', $status) }}</span>
