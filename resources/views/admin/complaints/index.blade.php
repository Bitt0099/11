@extends('layouts.admin')

@section('page_title', 'Daftar Antrean Pengaduan Fasilitas')

@section('content')
<div class="card border-0 shadow-sm bg-white mb-4">
    <div class="card-body p-3">
        <!-- Form Filter & Pencarian -->
        <form action="{{ route('admin.complaints.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari nomor tiket, pelapor, lokasi..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel-fill me-1"></i> Filter</button>
                <a href="{{ route('admin.complaints.index') }}" class="btn btn-light border" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm bg-white">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Total Tiket: {{ $complaints->total() }} Data</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tiket & Tanggal</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Lokasi Kerusakan</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($complaints as $c)
                    <tr>
                        <td>
                            <span class="fw-bold text-primary font-monospace">{{ $c->ticket_number }}</span>
                            <div class="text-muted small">{{ $c->created_at->format('d/m/Y H:i') }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $c->reporter_name }}</div>
                            <small class="text-muted">{{ $c->reporter_phone }}</small>
                            @if($c->reporter_nim)
                                <div class="badge bg-light text-muted border" style="font-size: 10px;">{{ $c->reporter_nim }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $c->category->name }}</span>
                        </td>
                        <td>
                            <div>{{ Str::limit($c->location, 35) }}</div>
                            <small class="text-muted">{{ Str::limit($c->description, 40) }}</small>
                        </td>
                        <td>
                            @php
                                $badgePriority = match($c->priority) {
                                    'darurat' => 'bg-danger',
                                    'tinggi' => 'bg-warning text-dark',
                                    'sedang' => 'bg-info text-white',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badgePriority }} text-uppercase">{{ $c->priority }}</span>
                        </td>
                        <td>
                            <span class="badge badge-status-{{ $c->status }} px-3 py-1 rounded-pill">
                                {{ ucfirst($c->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a href="{{ route('admin.complaints.show', $c->id) }}" class="btn btn-sm btn-primary" title="Tindak Lanjut">
                                    <i class="bi bi-pencil-square"></i> Proses
                                </a>
                                <form action="{{ route('admin.complaints.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data tiket ini?')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 text-secondary d-block mb-2"></i>
                            Tidak ada data tiket pengaduan yang cocok dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($complaints->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $complaints->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
