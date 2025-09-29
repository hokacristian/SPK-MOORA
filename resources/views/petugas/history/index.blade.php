@extends('layouts.petugas')

@section('page-title', 'Riwayat Pemeriksaan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Riwayat Pemeriksaan Saya</h3>
    </div>
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Nama Pendonor</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($examinations as $examination)
                    <tr>
                        <td>{{ $examination->event->name }}</td>
                        <td>{{ $examination->donor->name }}</td>
                        <td>{{ $examination->examination_date->format('d M Y') }}</td>
                        <td>
                            @if($examination->status == 'Layak')
                                <span class="badge bg-success-lt">Layak</span>
                            @else
                                <span class="badge bg-danger-lt">Tidak Layak</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('petugas.examinations.show', $examination) }}" class="btn btn-sm btn-outline-info">Lihat Hasil</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <h4>Anda belum memiliki riwayat pemeriksaan.</h4>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($examinations->hasPages())
    <div class="card-footer d-flex align-items-center">
        {{ $examinations->links() }}
    </div>
    @endif
</div>
@endsection
