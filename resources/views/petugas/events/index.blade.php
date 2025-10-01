@extends('layouts.petugas')

@section('page-title', 'Daftar Event')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Event yang Ditugaskan</h3>
            </div>
            <div class="card-body">
                @if($events->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Nama Event</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Status</th>
                                    <th class="w-1">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($events as $event)
                                    <tr>
                                        <td>{{ $event->name }}</td>
                                        <td>{{ $event->location }}</td>
                                        <td>{{ \Carbon\Carbon::parse($event->start_datetime)->format('d M Y, H:i') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($event->end_datetime)->format('d M Y, H:i') }}</td>
                                        <td>
                                            @php
                                                $now = now();
                                                $start = \Carbon\Carbon::parse($event->start_datetime);
                                                $end = \Carbon\Carbon::parse($event->end_datetime);
                                            @endphp

                                            @if($now->lt($start))
                                                <span class="badge bg-blue">Akan Datang</span>
                                            @elseif($now->between($start, $end))
                                                <span class="badge bg-green">Berlangsung</span>
                                            @else
                                                <span class="badge bg-secondary">Selesai</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('petugas.events.show', $event->id) }}" class="btn btn-sm btn-primary">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $events->links() }}
                    </div>
                @else
                    <div class="empty">
                        <div class="empty-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-off" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M19.823 19.824a2 2 0 0 1 -1.823 1.176h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 1.175 -1.823m3.825 -.177h9a2 2 0 0 1 2 2v9"></path>
                                <line x1="16" y1="3" x2="16" y2="7"></line>
                                <line x1="8" y1="3" x2="8" y2="4"></line>
                                <path d="M4 11h7m4 0h5"></path>
                                <line x1="11" y1="15" x2="12" y2="15"></line>
                                <line x1="12" y1="15" x2="12" y2="18"></line>
                                <line x1="3" y1="3" x2="21" y2="21"></line>
                            </svg>
                        </div>
                        <p class="empty-title">Tidak ada event yang ditugaskan</p>
                        <p class="empty-subtitle text-muted">
                            Anda belum memiliki event yang ditugaskan oleh admin.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
