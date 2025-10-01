@extends('layouts.petugas')

@section('page-title', 'Detail Event')

@section('content')
{{-- Event Information --}}
<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Event</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Event</label>
                            <p>{{ $event->name }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Lokasi</label>
                            <p>{{ $event->location }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Mulai</label>
                            <p>{{ \Carbon\Carbon::parse($event->start_datetime)->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Selesai</label>
                            <p>{{ \Carbon\Carbon::parse($event->end_datetime)->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    @if($event->description)
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi</label>
                                <p>{{ $event->description }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                @php
                    $now = now();
                    $start = \Carbon\Carbon::parse($event->start_datetime);
                    $end = \Carbon\Carbon::parse($event->end_datetime);
                    $canExamine = $now->between($start, $end);
                @endphp

                @if($canExamine)
                    <div class="mt-3">
                        <a href="{{ route('petugas.examinations.create', $event->id) }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            Tambah Pemeriksaan Baru
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Statistics Cards --}}
<div class="row row-deck row-cards mb-3">
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Total Pemeriksaan</div>
                </div>
                <div class="h1 mb-0">{{ $stats['total_examinations'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Layak Donor</div>
                </div>
                <div class="h1 mb-0 text-success">{{ $stats['layak_count'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Tidak Layak</div>
                </div>
                <div class="h1 mb-0 text-danger">{{ $stats['tidak_layak_count'] }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Examination List --}}
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Pemeriksaan</h3>
            </div>
            <div class="card-body">
                @if($examinations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Nama Pendonor</th>
                                    <th>NIK</th>
                                    <th>Golongan Darah</th>
                                    <th>Status</th>
                                    <th>Waktu Pemeriksaan</th>
                                    <th class="w-1">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($examinations as $exam)
                                    <tr>
                                        <td>{{ $exam->donor->name }}</td>
                                        <td>{{ $exam->donor->nik }}</td>
                                        <td>{{ $exam->donor->blood_type }}</td>
                                        <td>
                                            @if($exam->status === 'layak')
                                                <span class="badge bg-success">Layak</span>
                                            @else
                                                <span class="badge bg-danger">Tidak Layak</span>
                                            @endif
                                        </td>
                                        <td>{{ $exam->created_at->format('d M Y, H:i') }}</td>
                                        <td>
                                            <a href="{{ route('petugas.examinations.show', $exam->id) }}" class="btn btn-sm btn-primary">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $examinations->links() }}
                    </div>
                @else
                    <div class="empty">
                        <div class="empty-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
                                <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"></path>
                                <line x1="9" y1="9" x2="10" y2="9"></line>
                                <line x1="9" y1="13" x2="15" y2="13"></line>
                                <line x1="9" y1="17" x2="15" y2="17"></line>
                            </svg>
                        </div>
                        <p class="empty-title">Belum ada pemeriksaan</p>
                        <p class="empty-subtitle text-muted">
                            Anda belum melakukan pemeriksaan untuk event ini.
                        </p>
                        @if($canExamine)
                            <div class="empty-action">
                                <a href="{{ route('petugas.examinations.create', $event->id) }}" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <line x1="12" y1="5" x2="12" y2="19"></line>
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                    </svg>
                                    Tambah Pemeriksaan
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
