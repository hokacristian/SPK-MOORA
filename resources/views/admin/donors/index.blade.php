@extends('layouts.admin')

@section('page-title', 'Manajemen Pendonor')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Semua Pendonor</h3>
        {{-- <div class="card-actions">
            <a href="{{ route('admin.donors.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 5l0 14"></path><path d="M5 12l14 0"></path></svg>
                Tambah Pendonor Manual
            </a>
        </div> --}}
    </div>
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap">
            <thead>
                <tr>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Gol. Darah</th>
                    <th>Telepon</th>
                    <th>Tanggal Daftar</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($donors as $donor)
                    <tr>
                        <td>{{ $donor->nik }}</td>
                        <td>
                            <a href="{{ route('admin.donors.show', $donor) }}">{{ $donor->name }}</a>
                        </td>
                        <td>{{ $donor->blood_type ?: '-' }} {{ $donor->rhesus }}</td>
                        <td>{{ $donor->phone_number }}</td>
                        <td>{{ $donor->created_at->format('d F Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.donors.show', $donor) }}" class="btn btn-sm btn-outline-info">Lihat History</a>
                            {{-- <a href="{{ route('admin.donors.edit', $donor) }}" class="btn btn-sm btn-outline-primary">Edit</a> --}}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <h4>Belum ada data pendonor</h4>
                            <p class="text-muted">Data pendonor akan otomatis ditambahkan saat petugas melakukan pemeriksaan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($donors->hasPages())
    <div class="card-footer d-flex align-items-center">
        {{ $donors->links() }}
    </div>
    @endif
</div>
@endsection
