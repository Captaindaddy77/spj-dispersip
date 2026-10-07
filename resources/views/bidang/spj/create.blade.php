@extends('layouts.app')

@section('title', 'Buat Pengajuan SPJ')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <!-- Header -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-plus-circle text-primary me-2"></i>Form Buat Pengajuan SPJ</h4>
                <p class="text-muted small mb-0">Isi data pengajuan SPJ secara lengkap. Berkas baru akan disimpan dengan status <strong>DRAFT</strong>.</p>
            </div>
            <a href="{{ route('bidang.spj.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('bidang.spj.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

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
                                   value="{{ old('nomor_spj') }}" 
                                   placeholder="Contoh: 027/SPJ-SEKR/X/2026" 
                                   required>
                            <div class="form-text small text-muted">
                                <i class="bi bi-info-circle me-1"></i> Diinput manual sesuai nomor surat resmi dari Dinas.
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
                                   value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}" 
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
                                   value="{{ old('sub_kegiatan') }}" 
                                   placeholder="Contoh: Pengadaan Alat Tulis Kantor dan Penjilidan" 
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
                                       value="{{ old('jumlah_uang') }}" 
                                       placeholder="1.500.000" 
                                       required>
                                @error('jumlah_uang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text small text-muted">
                                Sistem otomatis mengatur formatnya. (Contoh: <code>1.500.000</code>).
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
                                      placeholder="Jelaskan rincian keperluan pengeluaran SPJ secara detail..." 
                                      required>{{ old('uraian') }}</textarea>
                            @error('uraian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Upload Bukti Pembayaran (Prompt 6: Maksimal 512 KB, JPG/JPEG/PNG) -->
                        <div class="col-12">
                            <label for="bukti_pembayaran" class="form-label fw-semibold small text-secondary">
                                Bukti Pembayaran / Nota (Opsional)
                            </label>
                            <div class="p-3 border rounded-3 bg-light">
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

                                <!-- Image Preview Container -->
                                <div id="previewContainer" class="mt-3 d-none">
                                    <div class="small fw-semibold text-secondary mb-1">Pratinjau Gambar:</div>
                                    <img id="imagePreview" src="#" alt="Pratinjau Bukti" class="img-thumbnail rounded-3" style="max-height: 180px;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Actions -->
                    <div class="d-flex align-items-center justify-content-end gap-2">
                        <a href="{{ route('bidang.spj.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i> Simpan Sebagai DRAFT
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
            // Validasi client-side ramah pengguna jika melebihi 512 KB (524288 bytes)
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
