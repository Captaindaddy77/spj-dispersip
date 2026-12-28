@extends('layouts.app')

@section('title', 'Edit Pengajuan SPJ - ' . $spj->nomor_spj)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <!-- Header -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Pengajuan SPJ</h4>
                <p class="text-muted small mb-0">Hanya pengajuan dengan status <strong>DRAFT</strong> atau <strong>REVISI VERIFIKATOR</strong> yang dapat diedit.</p>
            </div>
            <a href="{{ route('bidang.spj.show', $spj->id) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                @if ($spj->sisa_waktu_hapus)
                    <div class="alert alert-{{ $spj->sisa_waktu_hapus['badge'] }} d-flex align-items-center gap-2 py-2 px-3 mb-4 rounded-3 small">
                        <i class="bi {{ $spj->sisa_waktu_hapus['icon'] }} fs-5"></i>
                        <div>
                            <strong>Peringatan Retensi Draft:</strong> 
                            <span class="countdown-timer" data-expire="{{ $spj->sisa_waktu_hapus['expire_timestamp'] }}" data-prefix="Hapus draft dlm">
                                <span class="countdown-text fw-bold">{{ $spj->sisa_waktu_hapus['label'] }}</span>
                            </span> 
                            (Batas sistem: <strong>{{ $spj->sisa_waktu_hapus['expire_at']->translatedFormat('l, d F Y H:i') }} WITA</strong>).
                        </div>
                    </div>
                @endif

                <form action="{{ route('bidang.spj.update', $spj->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <!-- Nomor SPJ (Terkunci / Auto Generated) -->
                        <div class="col-12 col-md-6">
                            <label for="nomor_spj" class="form-label fw-semibold small text-secondary">
                                Nomor SPJ <span class="badge bg-secondary-subtle text-secondary ms-1">Terkunci</span>
                            </label>
                            <input type="text" 
                                   class="form-control bg-light fw-bold text-dark" 
                                   id="nomor_spj" 
                                   value="{{ $spj->nomor_spj }}" 
                                   readonly>
                            <div class="form-text small text-muted">
                                Nomor SPJ dibuat secara otomatis dan tidak dapat diubah.
                            </div>
                        </div>

                        <!-- Tanggal Pengajuan -->
                        <div class="col-12 col-md-6">
                            <label for="tanggal_pengajuan" class="form-label fw-semibold small text-secondary">
                                Tanggal Pengajuan <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   class="form-control @error('tanggal_pengajuan') is-invalid @enderror" 
                                   id="tanggal_pengajuan" 
                                   name="tanggal_pengajuan" 
                                   value="{{ old('tanggal_pengajuan', $spj->tanggal_pengajuan ? $spj->tanggal_pengajuan->format('Y-m-d') : '') }}" 
                                   required>
                            @error('tanggal_pengajuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Sub Kegiatan (Dropdown) -->
                        <div class="col-12 col-md-6">
                            <label for="sub_kegiatan" class="form-label fw-semibold small text-secondary">
                                Sub Kegiatan <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('sub_kegiatan') is-invalid @enderror" 
                                    id="sub_kegiatan" 
                                    name="sub_kegiatan" 
                                    required>
                                <option value="" disabled>-- Pilih Sub Kegiatan --</option>
                                @php
                                    $currentSub = old('sub_kegiatan', $spj->sub_kegiatan);
                                    $options = \App\Models\PengajuanSpj::SUB_KEGIATAN_OPTIONS;
                                    if ($currentSub && !in_array($currentSub, $options)) {
                                        array_unshift($options, $currentSub);
                                    }
                                @endphp
                                @foreach($options as $option)
                                    <option value="{{ $option }}" {{ $currentSub === $option ? 'selected' : '' }}>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                            @error('sub_kegiatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Jumlah Uang (Numeric) -->
                        <div class="col-12 col-md-6">
                            <label for="jumlah_uang" class="form-label fw-semibold small text-secondary">
                                Jumlah Uang (Rupiah) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted">Rp</span>
                                <input type="text" 
                                       class="form-control @error('jumlah_uang') is-invalid @enderror" 
                                       id="jumlah_uang" 
                                       name="jumlah_uang" 
                                       value="{{ old('jumlah_uang', number_format($spj->jumlah_uang, 0, ',', '.')) }}" 
                                       placeholder="1.500.000" 
                                       required>
                                @error('jumlah_uang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Uraian -->
                        <div class="col-12">
                            <label for="uraian" class="form-label fw-semibold small text-secondary">
                                Uraian Kegiatan / Pembayaran <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('uraian') is-invalid @enderror" 
                                      id="uraian" 
                                      name="uraian" 
                                      rows="4" 
                                      required>{{ old('uraian', $spj->uraian) }}</textarea>
                            @error('uraian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Bukti Pembayaran -->
                        <div class="col-12">
                            <label for="bukti_pembayaran" class="form-label fw-semibold small text-secondary">
                                Bukti Pembayaran (Ganti File Jika Diperlukan)
                            </label>
                            <div class="p-3 border rounded-3 bg-light">
                                @if ($spj->bukti_pembayaran && \Illuminate\Support\Facades\Storage::disk('public')->exists($spj->bukti_pembayaran))
                                    @php
                                        $isPdf = \Illuminate\Support\Str::endsWith(strtolower($spj->bukti_pembayaran), '.pdf');
                                    @endphp
                                    <div class="d-flex align-items-center gap-3 mb-3 p-2 bg-white rounded border">
                                        @if($isPdf)
                                            <div class="bg-danger text-white rounded d-flex align-items-center justify-content-center" style="height: 60px; width: 60px;">
                                                <i class="bi bi-file-earmark-pdf fs-2"></i>
                                            </div>
                                        @else
                                            <img src="{{ asset('storage/' . $spj->bukti_pembayaran) }}" alt="Bukti Saat Ini" class="img-thumbnail" style="height: 60px; width: 60px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <div class="fw-bold small text-dark">File Bukti Tersimpan: {{ basename($spj->bukti_pembayaran) }}</div>
                                            <small class="text-muted">Pilih file baru di bawah jika ingin menggantinya (file lama otomatis terhapus dengan aman).</small>
                                        </div>
                                    </div>
                                @endif

                                <input type="file" 
                                       class="form-control @error('bukti_pembayaran') is-invalid @enderror" 
                                       id="bukti_pembayaran" 
                                       name="bukti_pembayaran" 
                                       accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                       onchange="handleFileSelect(this)">
                                <div class="d-flex align-items-center justify-content-between mt-2 text-muted small">
                                    <span><i class="bi bi-file-earmark-arrow-up me-1"></i> Format: <strong>JPG, JPEG, PNG, PDF</strong></span>
                                    <span class="badge bg-secondary text-white"><i class="bi bi-shield-check me-1"></i> Maksimal 2 MB</span>
                                </div>
                                @error('bukti_pembayaran')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                <div id="previewContainer" class="mt-3 d-none">
                                    <div class="small fw-semibold text-secondary mb-1">Pratinjau File Gambar Baru:</div>
                                    <img id="imagePreview" src="#" alt="Pratinjau Bukti Baru" class="img-thumbnail rounded-3" style="max-height: 180px;">
                                </div>

                                <div id="pdfNoticeContainer" class="mt-3 d-none">
                                    <div class="alert alert-info py-2 px-3 mb-0 d-inline-flex align-items-center gap-2 small">
                                        <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>
                                        <div>
                                            Dokumen PDF baru terpilih: <strong id="pdfFileName"></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Actions -->
                    <div class="d-flex align-items-center justify-content-end gap-2">
                        <a href="{{ route('bidang.spj.show', $spj->id) }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-warning px-4 fw-semibold shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function handleFileSelect(input) {
        const previewContainer = document.getElementById('previewContainer');
        const imagePreview = document.getElementById('imagePreview');
        const pdfNoticeContainer = document.getElementById('pdfNoticeContainer');
        const pdfFileName = document.getElementById('pdfFileName');

        previewContainer.classList.add('d-none');
        pdfNoticeContainer.classList.add('d-none');

        if (input.files && input.files[0]) {
            const file = input.files[0];
            if (file.size > 2097152) {
                alert('Peringatan: Ukuran bukti pembayaran maksimal 2 MB. File Anda: ' + (file.size / 1024 / 1024).toFixed(2) + ' MB.');
            }

            if (file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf')) {
                pdfFileName.textContent = file.name;
                pdfNoticeContainer.classList.remove('d-none');
            } else if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    previewContainer.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const inputUang = document.getElementById('jumlah_uang');
        if (inputUang) {
            inputUang.addEventListener('keyup', function(e) {
                let val = this.value.replace(/[^0-9]/g, '');
                if (val) {
                    this.value = parseInt(val, 10).toLocaleString('id-ID').replace(/,/g, '.');
                } else {
                    this.value = '';
                }
            });
        }

        // Countdown & Auto-Redirect saat waktu draft habis
        const countdownElements = document.querySelectorAll('.countdown-timer');
        if (countdownElements.length > 0) {
            let hasRedirected = false;

            function updateCountdowns() {
                const now = Math.floor(Date.now() / 1000);

                countdownElements.forEach(el => {
                    const expire = parseInt(el.getAttribute('data-expire'), 10);
                    const prefix = el.getAttribute('data-prefix') || 'Hapus draft dlm';
                    const textEl = el.querySelector('.countdown-text');
                    const diff = expire - now;

                    if (diff <= 0) {
                        if (textEl) textEl.textContent = 'Kedaluwarsa (akan segera dihapus)';
                        
                        // Otomatis arahkan kembali ke daftar pengajuan bidang
                        if (!hasRedirected) {
                            hasRedirected = true;
                            setTimeout(function () {
                                window.location.href = "{{ route('bidang.spj.index') }}";
                            }, 1200);
                        }
                    } else {
                        const days = Math.floor(diff / 86400);
                        const hours = Math.floor((diff % 86400) / 3600);
                        const minutes = Math.floor((diff % 3600) / 60);
                        const seconds = diff % 60;

                        let formatted = '';
                        if (days > 0) {
                            formatted = `${days}h ${hours}j ${minutes}m`;
                        } else if (hours > 0) {
                            formatted = `${hours}j ${minutes}m ${seconds < 10 ? '0' : ''}${seconds}d`;
                        } else {
                            formatted = `${minutes}m ${seconds < 10 ? '0' : ''}${seconds}d`;
                        }

                        if (textEl) textEl.textContent = `${prefix} ${formatted}`;
                    }
                });
            }

            updateCountdowns();
            setInterval(updateCountdowns, 1000);
        }
    });
</script>
@endpush
@endsection
