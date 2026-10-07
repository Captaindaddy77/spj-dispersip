<div class="card border-0 shadow-sm rounded-4 mt-4">
    <div class="card-header bg-white border-bottom pt-4 pb-3">
        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Pengajuan</h6>
    </div>
    <div class="card-body p-4">
        @if ($spj->riwayatPengajuan->count() > 0)
            <div class="timeline position-relative ps-3 border-start border-2 border-primary border-opacity-25">
                @foreach ($spj->riwayatPengajuan as $riwayat)
                    <div class="position-relative mb-4">
                        <div class="position-absolute bg-primary rounded-circle" style="width: 12px; height: 12px; left: -23px; top: 5px;"></div>
                        <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($riwayat->created_at)->translatedFormat('d F Y') }} <span class="text-muted fw-normal ms-1 small">{{ \Carbon\Carbon::parse($riwayat->created_at)->format('H:i') }}</span></div>
                        <div class="text-primary fw-semibold small">{{ $riwayat->user->name ?? 'Sistem' }} <span class="text-muted">({{ $riwayat->user->role ?? '-' }})</span></div>
                        <div class="text-dark">{{ $riwayat->aksi }}</div>
                        @if ($riwayat->catatan)
                            <div class="mt-2 p-2 bg-light border-start border-3 border-danger rounded small fst-italic">
                                "{{ $riwayat->catatan }}"
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-muted small text-center py-3">Belum ada riwayat pergerakan.</div>
        @endif
    </div>
</div>
