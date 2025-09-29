@extends('layouts.admin')

@section('page-title', 'Laporan')

@section('content')
<div class="row row-cards">
    {{-- Laporan per Event --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Laporan per Event</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.reports.index') }}">
                    <div class="row">
                        <div class="col-md-10">
                            <label class="form-label">Pilih Event</label>
                            <select name="event_id" class="form-select">
                                <option value="">-- Pilih Salah Satu Event --</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->name }} ({{ \Carbon\Carbon::parse($event->start_datetime)->format('d M Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Generate</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Laporan Pendonor Eligible --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Laporan Pendonor Eligible</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.reports.index') }}">
                    <div class="row">
                        <div class="col-md-5">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="text" name="start_date" id="start_date_picker" class="form-control" value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="text" name="end_date" id="end_date_picker" class="form-control" value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Generate</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Results Section --}}
@if($reportType === 'event_report' && isset($reportData['event_report']))
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">Hasil Laporan untuk Event: {{ $reportData['event_report']->name }}</h3>
    </div>
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap datatable-table">
            <thead>
                <tr><th>NIK</th><th>Nama</th><th>Tanggal</th><th>Status</th><th>Skor</th></tr>
            </thead>
            <tbody>
                @forelse ($reportData['event_report']->examinations as $examination)
                    <tr>
                        <td>{{ $examination->donor->nik }}</td>
                        <td>{{ $examination->donor->name }}</td>
                        <td>{{ $examination->examination_date->format('d M Y H:i') }}</td>
                        <td><span class="badge bg-{{ $examination->status == 'Layak' ? 'success' : 'danger' }}-lt">{{ $examination->status }}</span></td>
                        <td>{{ number_format($examination->final_score, 5) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4"><h4>Tidak ada data.</h4></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@elseif($reportType === 'eligible_donors_report' && isset($reportData['eligible_donors_report']))
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">Hasil Laporan Pendonor Eligible ({{ $reportData['dates']['start'] }} - {{ $reportData['dates']['end'] }})</h3>
    </div>
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap datatable-table">
            <thead>
                <tr><th>NIK</th><th>Nama</th><th>Event</th><th>Tanggal</th><th>Skor</th></tr>
            </thead>
            <tbody>
                @forelse ($reportData['eligible_donors_report'] as $examination)
                    <tr>
                        <td>{{ $examination->donor->nik }}</td>
                        <td>{{ $examination->donor->name }}</td>
                        <td>{{ $examination->event->name }}</td>
                        <td>{{ $examination->examination_date->format('d M Y') }}</td>
                        <td>{{ number_format($examination->final_score, 5) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4"><h4>Tidak ada data.</h4></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Datepicker
        new Litepicker({ element: document.getElementById('start_date_picker'), format: 'YYYY-MM-DD' });
        new Litepicker({ element: document.getElementById('end_date_picker'), format: 'YYYY-MM-DD' });

        // DataTables
        $('.datatable-table').DataTable({
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data yang ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data yang tersedia",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "search": "Cari:",
                "paginate": {
                    "previous": "Sebelumnya",
                    "next": "Berikutnya"
                }
            }
        });
    });
</script>
@endpush