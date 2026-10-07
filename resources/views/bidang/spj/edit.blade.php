@extends('layouts.app')

@section('title', 'Edit Pengajuan SPJ - ' . $spj->nomor_spj)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <!-- Header -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Pengajuan SPJ</h4>
                <p class="text-muted small mb-0">Hanya pengajuan dengan status <strong>DRAFT</strong> yang dapat diedit.</p>
            </div>
            <a href="{{ route('bidang.spj.show', $spj->id) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('bidang.spj.update', $spj->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <!-- Nomor SPJ (Manual Input) -->
                        <div class="col-12 col-md-6">
                            <label for="nomor_spj" class="form-label fw-semibold small text-secondary">
                                Nomor SPJ Resmi <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nomor_spj') is-invalid @enderror" 
                                   id="nomor_spj" 
                                   name="nomor_spj" 
                                   value="{{ old('nomor_spj', $spj->nomor_spj) }}" 
                                   required>
                            <div class="form-text small text-muted">
                                Nomor SPJ diinput manual sesuai berkas resmi dinas.
                            </div>
                            @error('nomor_spj')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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

                        <!-- Sub Kegiatan -->
                        <div class="col-12 col-md-6">
                            <label for="sub_kegiatan" class="form-label fw-semibold small text-secondary">
                                Sub Kegiatan <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('sub_kegiatan') is-invalid @enderror" 
                                   id="sub_kegiatan" 
                                   name="sub_kegiatan" 
                                   value="{{ old('sub_kegiatan', $spj->sub_kegiatan) }}" 
                                   required>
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
                            <div class="form-text small text-muted">Sistem otomatis mengatur formatnya. (Contoh: 1.500.000).</div>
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
                                Bukti Pembayaran (Ganti Gambar Jika Diperlukan)
                            </label>
                            <div class="p-3 border rounded-3 bg-light">
                                @if ($spj->bukti_pembayaran && \Illuminate\Support\Facades\Storage::disk('public')->exists($spj->bukti_pembayaran))
                                    <div class="d-flex align-items-center gap-3 mb-3 p-2 bg-white rounded border">
                                        <img src="{{ asset('storage/' . $spj->bukti_pembayaran) }}" alt="Bukti Saat Ini" class="img-thumbnail" style="height: 70px; width: 70px; object-fit: cover;">
                                        <div>
                                            <div class="fw-bold small text-dark">File Bukti Saat Ini Tersedia</div>
                                            <small class="text-muted">Pilih file baru di bawah ini hanya jika ingin menggantinya (file lama otomatis dihapus dengan aman).</small>
                                        </div>
                                    </div>
                                @endif

                                <input type="file" 
                                       class="form-control @error('bukti_pembayaran') is-invalid @enderror" 
                                       id="bukti_pembayaran" 
                                       name="bukti_pembayaran" 
                                       accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                       onchange="previewImage(this)">
                                <div class="d-flex align-items-center justify-content-between mt-2 text-muted small">
                                    <span><i class="bi bi-file-earmark-image me-1"></i> Format: <strong>JPG, JPEG, PNG</strong></span>
                                    <span class="badge bg-warning text-dark"><i class="bi bi-shield-check me-1"></i> Maksimal 512 KB</span>
                                </div>
                                @error('bukti_pembayaran')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                <div id="previewContainer" class="mt-3 d-none">
                                    <div class="small fw-semibold text-secondary mb-1">Pratinjau File Baru:</div>
                                    <img id="imagePreview" src="#" alt="Pratinjau Bukti Baru" class="img-thumbnail rounded-3" style="max-height: 180px;">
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
    function previewImage(input) {
        const previewContainer = document.getElementById('previewContainer');
        const imagePreview = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            const file = input.files[0];
            if (file.size > 524288) {
                alert('Peringatan: Ukuran bukti pembayaran maksimal 512 KB. File Anda: ' + (file.size / 1024).toFixed(1) + ' KB.');
            }
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                previewContainer.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            previewContainer.classList.add('d-none');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const inputUang = document.getElementById('jumlah_uang');
        inputUang.addEventListener('keyup', function(e) {
            let val = this.value.replace(/[^0-9]/g, '');
            if (val) {
                this.value = parseInt(val, 10).toLocaleString('id-ID').replace(/,/g, '.');
            } else {
                this.value = '';
            }
        });
    });
</script>
@endpush
@endsection
