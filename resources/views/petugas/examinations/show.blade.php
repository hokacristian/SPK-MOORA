@extends('layouts.petugas')

@section('page-title', 'Hasil Pemeriksaan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-lg">
            <div class="card-body text-center">
                <p class="text-muted">Status Kelayakan untuk Pendonor</p>
                <h1 class="display-4 fw-bold my-3 
                    @if($examination->status == 'Layak') text-success @else text-danger @endif">
                    {{ strtoupper($examination->status) }}
                </h1>
                <h3>Skor Akhir: <span class="fw-bold">{{ number_format($examination->final_score, 5) }}</span></h3>
                <hr class="my-4">
                <div class="text-start">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Detail Pendonor:</h4>
                            <p class="text-muted">
                                <strong>Nama:</strong> {{ $examination->donor->name }}<br>
                                <strong>NIK:</strong> {{ $examination->donor->nik }}
                            </p>
                        </div>
                        <div class="col-md-6">
                             <h4>Detail Event:</h4>
                            <p class="text-muted">
                                <strong>Event:</strong> {{ $examination->event->name }}<br>
                                <strong>Tanggal:</strong> {{ $examination->examination_date->format('d F Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">Rincian Nilai Pemeriksaan</h3>
            </div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th>Nilai yang Digunakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($examination->details as $detail)
                        <tr>
                            <td>{{ $detail->criteria->name }}</td>
                            <td>{{ $detail->value }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('petugas.examinations.create', $examination->event) }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                Lakukan Pemeriksaan Baru
            </a>
            <a href="{{ route('petugas.events.index') }}" class="btn btn-outline-secondary">
                Kembali ke Daftar Event
            </a>
        </div>
    </div>
</div>
@endsection
