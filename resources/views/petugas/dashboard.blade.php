@extends('layouts.petugas')

@section('page-title', 'Dashboard Petugas')

@section('content')
{{-- Greeting Card --}}
<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Selamat Datang, {{ Auth::user()->name }}!</h3>
                <p class="text-muted mb-0">
                    Ini adalah panel petugas. Anda dapat melihat event yang ditugaskan kepada Anda dan melakukan pemeriksaan pendonor.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Stats Cards --}}
<div class="row row-deck row-cards">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Total Event</div>
                </div>
                <div class="h1 mb-3">{{ $stats['total_events'] }}</div>
                <div class="text-muted">Event yang ditugaskan</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Event Akan Datang</div>
                </div>
                <div class="h1 mb-3">{{ $stats['upcoming_events'] }}</div>
                <div class="text-muted">Event yang akan datang</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Event Berlangsung</div>
                </div>
                <div class="h1 mb-3">{{ $stats['ongoing_events'] }}</div>
                <div class="text-muted">Event sedang berlangsung</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Pemeriksaan Bulan Ini</div>
                </div>
                <div class="h1 mb-3">{{ $stats['this_month_examinations'] }}</div>
                <div class="text-muted">dari {{ $stats['total_examinations'] }} total</div>
            </div>
        </div>
    </div>
</div>

{{-- Upcoming Events & Recent Examinations --}}
<div class="row row-deck row-cards mt-4">
    {{-- Upcoming Events --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Event Akan Datang</h3>
            </div>
            <div class="card-body">
                @if($upcomingEventsList->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($upcomingEventsList as $event)
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="badge bg-blue">{{ \Carbon\Carbon::parse($event->start_datetime)->format('d M') }}</span>
                                    </div>
                                    <div class="col text-truncate">
                                        <a href="{{ route('petugas.events.show', $event->id) }}" class="text-reset d-block">{{ $event->name }}</a>
                                        <div class="text-muted text-truncate mt-n1">{{ $event->location }}</div>
                                    </div>
                                    <div class="col-auto">
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($event->start_datetime)->format('H:i') }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('petugas.events.index') }}" class="btn btn-link">Lihat Semua Event</a>
                    </div>
                @else
                    <p class="text-muted mb-0">Tidak ada event yang akan datang.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Examinations --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pemeriksaan Terakhir</h3>
            </div>
            <div class="card-body">
                @if($recentExaminations->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentExaminations as $exam)
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col text-truncate">
                                        <a href="{{ route('petugas.examinations.show', $exam->id) }}" class="text-reset d-block">{{ $exam->donor->name }}</a>
                                        <div class="text-muted text-truncate mt-n1">{{ $exam->event->name ?? '-' }}</div>
                                    </div>
                                    <div class="col-auto">
                                        @if($exam->status === 'layak')
                                            <span class="badge bg-success">Layak</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Layak</span>
                                        @endif
                                    </div>
                                    <div class="col-auto">
                                        <small class="text-muted">{{ $exam->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('petugas.history.index') }}" class="btn btn-link">Lihat Semua Riwayat</a>
                    </div>
                @else
                    <p class="text-muted mb-0">Belum ada pemeriksaan yang dilakukan.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
