@extends('layouts.admin')

@section('page-title', 'Manajemen Event')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Event Donor Darah</h3>
        <div class="card-actions">
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 5l0 14"></path><path d="M5 12l14 0"></path></svg>
                Buat Event Baru
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap">
            <thead>
                <tr>
                    <th>Nama Event</th>
                    <th>Lokasi</th>
                    <th>Tanggal Mulai</th>
                    <th>Status</th>
                    <th class="text-center">Petugas Bertugas</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>
                            <a href="{{ route('admin.events.show', $event) }}">{{ $event->name }}</a>
                        </td>
                        <td>{{ $event->location }}</td>
                        <td>{{ \Carbon\Carbon::parse($event->start_datetime)->format('d F Y, H:i') }}</td>
                        <td>
                            @php
                                $statusClass = match($event->status) {
                                    'planned' => 'secondary',
                                    'ongoing' => 'success',
                                    'completed' => 'danger',
                                    default => 'dark',
                                };
                            @endphp
                            <span class="badge bg-{{ $statusClass }}-lt">{{ ucfirst($event->status) }}</span>
                        </td>
                        <td class="text-center">{{ $event->petugas_count }} Orang</td>
                        <td class="text-end">
                            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-sm btn-outline-info">Detail</a>
                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <h4>Belum ada data event</h4>
                            <p>Silakan buat event baru untuk memulai.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($events->hasPages())
    <div class="card-footer d-flex align-items-center">
        {{ $events->links() }}
    </div>
    @endif
</div>
@endsection
