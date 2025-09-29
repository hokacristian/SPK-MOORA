@extends('layouts.admin')

@section('page-title', 'Detail & Riwayat Pendonor')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title mb-3">Data Pendonor</h3>
                <p><strong>NIK:</strong><br>{{ $donor->nik }}</p>
                <p><strong>Nama:</strong><br>{{ $donor->name }}</p>
                <p><strong>Tanggal Lahir:</strong><br>{{ \Carbon\Carbon::parse($donor->birth_date)->format('d F Y') }} ({{ \Carbon\Carbon::parse($donor->birth_date)->age }} tahun)</p>
                <p><strong>Jenis Kelamin:</strong><br>{{ $donor->gender }}</p>
                <p><strong>Gol. Darah:</strong><br>{{ $donor->blood_type ?: '-' }} {{ $donor->rhesus ? "('{$donor->rhesus}')" : '' }}</p>
                <p><strong>Telepon:</strong><br>{{ $donor->phone_number }}</p>
                <p><strong>Alamat:</strong><br>{{ $donor->address }}</p>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Riwayat Pemeriksaan (Donasi)</h3>
            </div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap">
                    <thead>
                        <tr>
                            <th>Nama Event</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($donor->examinations as $examination)
                            <tr>
                                <td>{{ $examination->event->name }}</td>
                                <td>{{ $examination->examination_date->format('d M Y') }}</td>
                                <td>
                                    @if($examination->status == 'Layak')
                                        <span class="badge bg-success-lt">Layak</span>
                                    @else
                                        <span class="badge bg-danger-lt">Tidak Layak</span>
                                    @endif
                                </td>
                                <td>{{ number_format($examination->final_score, 5) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    <h4>Pendonor ini belum memiliki riwayat pemeriksaan.</h4>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
