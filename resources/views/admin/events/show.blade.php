@extends('layouts.admin')

@section('page-title')
    Detail Event: {{ $event->name }}
@endsection

@push('styles')
    {{-- You can add styles for a multi-select library like TomSelect or Select2 here --}}
@endpush

@section('content')
<div class="row g-4">
    {{-- Event Details & Stats Column --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header justify-content-between">
                <h3 class="card-title">Detail Informasi Event</h3>
                <div class="card-actions">
                     <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-primary">Edit Event</a>
                </div>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-3">Nama Event:</dt>
                    <dd class="col-9">{{ $event->name }}</dd>
                    <dt class="col-3">Lokasi:</dt>
                    <dd class="col-9">{{ $event->location }}</dd>
                    <dt class="col-3">Waktu Mulai:</dt>
                    <dd class="col-9">{{ \Carbon\Carbon::parse($event->start_datetime)->format('d F Y, H:i') }}</dd>
                    <dt class="col-3">Waktu Selesai:</dt>
                    <dd class="col-9">{{ \Carbon\Carbon::parse($event->end_datetime)->format('d F Y, H:i') }}</dd>
                    <dt class="col-3">Status:</dt>
                    <dd class="col-9">
                        @php
                            $statusClass = match($event->status) {
                                'planned' => 'secondary',
                                'ongoing' => 'success',
                                'completed' => 'danger',
                                default => 'dark',
                            };
                        @endphp
                        <span class="badge bg-{{ $statusClass }}-lt">{{ ucfirst($event->status) }}</span>
                    </dd>
                </dl>
            </div>
        </div>

        <div class="card mt-4">
             <div class="card-header">
                <h3 class="card-title">Statistik Pemeriksaan</h3>
            </div>
            <div class="card-body text-center text-muted">
                <p>Fitur statistik pemeriksaan untuk event ini akan tersedia di update selanjutnya.</p>
            </div>
        </div>
    </div>

    {{-- Petugas Assignment Column --}}
    <div class="col-lg-4">
        <form action="{{ route('admin.events.assignPetugas', $event) }}" method="POST" class="card">
            <div class="card-header">
                <h3 class="card-title">Petugas Bertugas</h3>
            </div>
            <div class="card-body">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Pilih Petugas</label>
                    <div class="form-selectgroup form-selectgroup-pills">
                         @forelse($all_petugas as $petugas)
                            <label class="form-selectgroup-item">
                                <input type="checkbox" name="petugas_ids[]" value="{{ $petugas->id }}" class="form-selectgroup-input" {{ $event->petugas->contains($petugas) ? 'checked' : '' }}>
                                <span class="form-selectgroup-label">{{ $petugas->name }}</span>
                            </label>
                        @empty
                            <p class="text-muted">Tidak ada petugas yang tersedia.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    {{-- You can add scripts for a multi-select library here --}}
@endpush
