@extends('layouts.app')

@section('title', 'Lacak Status Tiket Pengaduan Fasilitas')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Pelacakan Status Aduan Fasilitas</h2>
                <p class="text-muted">Ketikkan nomor tiket aduan Anda di bawah ini untuk melihat progres penanganan secara transparan.</p>
            </div>

            <!-- Box Input Nomor Tiket -->
            <div class="card p-3 shadow-sm border-0 mb-4 bg-white">
                <form action="{{ route('complaints.track') }}" method="GET" class="row g-2">
                    <div class="col-md-9">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                            <input type="text" name="ticket_number" class="form-control form-control-lg" 
                                   placeholder="Masukkan Nomor Tiket (Contoh: TKT-{{ date('Ymd') }}-0001)" 
                                   value="{{ request('ticket_number') }}" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            Cari Tiket
                        </button>
                    </div>
                </form>
            </div>

            @if(request()->filled('ticket_number') && !$ticket)
                <div class="card border-0 shadow-sm p-5 text-center bg-white">
                    <div class="mb-3">
                        <i class="bi bi-ticket-detailed text-muted" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Nomor Tiket Tidak Ditemukan</h5>
                    <p class="text-muted mb-3">Tidak ada catatan aduan dengan nomor tiket "<strong>{{ request('ticket_number') }}</strong>". Pastikan penulisan nomor tiket Anda sudah tepat.</p>
                    <div>
                        <a href="{{ route('complaints.create') }}" class="btn btn-outline-primary btn-sm">Buat Pengaduan Baru</a>
                    </div>
                </div>
            @endif

            @if($ticket)
                <!-- Detail Tiket & Stepper Progress -->
                <div class="card border-0 shadow-sm mb-4 bg-white overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <span class="text-muted small">Nomor Tiket:</span>
                            <h4 class="fw-bold text-primary mb-0 font-monospace">{{ $ticket->ticket_number }}</h4>
                        </div>
                        <div class="text-end">
                            <span class="badge badge-status-{{ $ticket->status }} px-3 py-2 rounded-pill fs-6">
                                {{ strtoupper($ticket->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Visual Progress Stepper -->
                    <div class="p-4 bg-light border-bottom">
                        <div class="row text-center g-2">
                            @php
                                $step = match($ticket->status) {
                                    'diajukan' => 1,
                                    'diproses' => 2,
                                    'selesai' => 3,
                                    'ditolak' => -1,
                                    default => 1
                                };
                            @endphp

                            @if($ticket->status == 'ditolak')
                                <div class="col-12">
                                    <div class="alert alert-danger mb-0">
                                        <i class="bi bi-x-circle-fill me-2"></i> Laporan ini ditolak atau tidak dapat ditindaklanjuti. Silakan periksa catatan penanganan di bawah.
                                    </div>
                                </div>
                            @else
                                <div class="col-4">
                                    <div class="p-2 rounded {{ $step >= 1 ? 'bg-primary text-white fw-bold shadow-sm' : 'bg-white text-muted border' }}">
                                        <i class="bi bi-envelope-check me-1"></i> 1. Diajukan
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 rounded {{ $step >= 2 ? 'bg-info text-white fw-bold shadow-sm' : 'bg-white text-muted border' }}">
                                        <i class="bi bi-gear-fill me-1"></i> 2. Diproses
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 rounded {{ $step >= 3 ? 'bg-success text-white fw-bold shadow-sm' : 'bg-white text-muted border' }}">
                                        <i class="bi bi-check-circle-fill me-1"></i> 3. Selesai
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-7">
                                <h6 class="fw-bold text-secondary text-uppercase small mb-3">Informasi Fasilitas Dilaporkan</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td class="text-muted" style="width: 140px;">Kategori:</td>
                                        <td class="fw-semibold">{{ $ticket->category->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Lokasi Fasilitas:</td>
                                        <td class="fw-semibold"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $ticket->location }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Tingkat Urgensi:</td>
                                        <td>
                                            <span class="badge bg-secondary text-uppercase">{{ $ticket->priority }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Nama Pelapor:</td>
                                        <td>{{ $ticket->reporter_name }} {{ $ticket->reporter_nim ? "({$ticket->reporter_nim})" : '' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Waktu Lapor:</td>
                                        <td>{{ $ticket->created_at->format('d F Y, H:i') }} WIB ({{ $ticket->created_at->diffForHumans() }})</td>
                                    </tr>
                                </table>

                                <div class="p-3 bg-light rounded-3 mt-3 border">
                                    <h6 class="fw-bold text-dark small mb-2">Penjelasan Kerusakan:</h6>
                                    <p class="mb-0 text-secondary">{{ $ticket->description }}</p>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <h6 class="fw-bold text-secondary text-uppercase small mb-3">Bukti Foto Pelapor</h6>
                                @if($ticket->evidence_photo_url)
                                    <a href="{{ $ticket->evidence_photo_url }}" target="_blank">
                                        <img src="{{ $ticket->evidence_photo_url }}" alt="Bukti Foto" class="img-fluid rounded-3 border shadow-sm w-100" style="max-height: 250px; object-fit: cover;">
                                    </a>
                                    <small class="text-muted d-block mt-1 text-center"><i class="bi bi-zoom-in me-1"></i> Klik untuk perbesar</small>
                                @else
                                    <div class="border rounded-3 p-4 text-center bg-light text-muted">
                                        <i class="bi bi-image text-secondary" style="font-size: 2.5rem;"></i>
                                        <p class="small mb-0 mt-2">Tidak ada foto bukti yang dilampirkan pelapor.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat & Catatan Penanganan Sarpras -->
                <div class="card border-0 shadow-sm bg-white p-4">
                    <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history text-primary"></i> Riwayat & Catatan Penanganan Sarpras
                    </h5>

                    @if($ticket->handlings->count() > 0)
                        <div class="timeline mt-3">
                            @foreach($ticket->handlings as $log)
                                <div class="border-start border-3 border-primary ps-3 pb-4 ms-2 position-relative">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="fw-bold text-dark mb-0">
                                            Status: <span class="badge badge-status-{{ $log->current_status }}">{{ ucfirst($log->current_status) }}</span>
                                        </h6>
                                        <small class="text-muted">{{ $log->created_at->format('d M Y, H:i') }} WIB</small>
                                    </div>
                                    <div class="small text-muted mb-2">Ditangani oleh: <strong>{{ $log->handler->name ?? 'Staf Sarpras' }}</strong></div>
                                    
                                    <div class="p-3 bg-light rounded border text-secondary small">
                                        {{ $log->handling_notes }}
                                    </div>

                                    @if($log->action_photo_url)
                                        <div class="mt-2">
                                            <small class="text-muted d-block mb-1">Foto Bukti Pengerjaan:</small>
                                            <a href="{{ $log->action_photo_url }}" target="_blank">
                                                <img src="{{ $log->action_photo_url }}" alt="Bukti Perbaikan" class="img-thumbnail rounded" style="max-height: 140px;">
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-light border text-muted py-4 text-center mb-0">
                            <i class="bi bi-hourglass-split fs-3 text-secondary d-block mb-2"></i>
                            Laporan aduan Anda saat ini masih berada dalam antrean peninjauan petugas Sarana & Prasarana.
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
