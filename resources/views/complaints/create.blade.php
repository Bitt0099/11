@extends('layouts.app')

@section('title', 'Formulir Laporan Kerusakan Fasilitas')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Form Laporan Kerusakan</h2>
                    <p class="text-muted">Isi data laporan fasilitas di bawah ini secara jelas agar cepat ditangani tim Sarpras.</p>
                </div>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-octagon-fill me-2"></i> Periksa kembali isian formulir:</h6>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm p-4 bg-white">
                <form action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Identitas Pelapor -->
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-person-badge me-2"></i> Identitas Pelapor</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="reporter_name" class="form-control @error('reporter_name') is-invalid @enderror" 
                                   value="{{ old('reporter_name', Auth::user()->name ?? '') }}" placeholder="Contoh: Budi Santoso" required>
                            @error('reporter_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">NIM Mahasiswa / NIP</label>
                            <input type="text" name="reporter_nim" class="form-control @error('reporter_nim') is-invalid @enderror" 
                                   value="{{ old('reporter_nim', Auth::user()->nim ?? '') }}" placeholder="Contoh: 2210114001 (Opsional)">
                            @error('reporter_nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. WhatsApp / HP Aktif <span class="text-danger">*</span></label>
                            <input type="text" name="reporter_phone" class="form-control @error('reporter_phone') is-invalid @enderror" 
                                   value="{{ old('reporter_phone') }}" placeholder="Contoh: 081234567890" required>
                            <div class="form-text">Untuk konfirmasi teknisi jika diperlukan arahan lokasi.</div>
                            @error('reporter_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Alamat Email</label>
                            <input type="email" name="reporter_email" class="form-control @error('reporter_email') is-invalid @enderror" 
                                   value="{{ old('reporter_email', Auth::user()->email ?? '') }}" placeholder="nama@kampus.ac.id">
                            @error('reporter_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Detail Kerusakan Fasilitas -->
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-tools me-2"></i> Detail Kerusakan Fasilitas</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori Fasilitas <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="" disabled selected>-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', request('category_id')) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tingkat Urgensi <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                                <option value="rendah" {{ old('priority') == 'rendah' ? 'selected' : '' }}>Rendah (Kerusakan minor tidak ganggu kuliah)</option>
                                <option value="sedang" {{ old('priority', 'sedang') == 'sedang' ? 'selected' : '' }}>Sedang (Perlu perbaikan dalam 1-2 hari)</option>
                                <option value="tinggi" {{ old('priority') == 'tinggi' ? 'selected' : '' }}>Tinggi (Mengganggu proses pembelajaran)</option>
                                <option value="darurat" {{ old('priority') == 'darurat' ? 'selected' : '' }}>Darurat (Bahaya keselamatan / korsleting/banjir)</option>
                            </select>
                            @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Lokasi Spesifik Fasilitas <span class="text-danger">*</span></label>
                            <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" 
                                   value="{{ old('location') }}" placeholder="Contoh: Gedung B Lantai 3 Ruang 304, dekat jendela" required>
                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi Keluhan / Kerusakan <span class="text-danger">*</span></label>
                            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" 
                                      placeholder="Jelaskan secara detail bagian mana yang rusak, apa yang terjadi, dan kendala yang ditimbulkan..." required>{{ old('description') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Upload Bukti Foto Kerusakan</label>
                            <input type="file" name="evidence_photo" id="evidenceInput" class="form-control @error('evidence_photo') is-invalid @enderror" accept="image/*" onchange="previewImage(this)">
                            <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal ukuran file 5 MB.</div>
                            @error('evidence_photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            
                            <!-- Image Preview Container -->
                            <div id="previewContainer" class="mt-3 d-none">
                                <p class="small text-muted mb-1">Pratinjau Foto:</p>
                                <img id="imagePreview" src="#" alt="Preview" class="img-thumbnail rounded-3 shadow-sm" style="max-height: 220px;">
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                            <i class="bi bi-send-fill me-2"></i> Kirim Laporan Pengaduan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const container = document.getElementById('previewContainer');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            container.classList.add('d-none');
        }
    }
</script>
@endpush
