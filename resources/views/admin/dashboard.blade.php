@extends('layouts.admin')

@section('page-title', 'Dashboard Admin')

@section('content')
{{-- Stats Cards --}}
<div class="row row-deck row-cards">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Total Event</div>
                </div>
                <div class="h1 mb-3">{{ $stats['total_events'] }}</div>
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
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Event Selesai</div>
                </div>
                <div class="h1 mb-3">{{ $stats['completed_events'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">Petugas Aktif</div>
                </div>
                <div class="h1 mb-3">{{ $stats['active_petugas'] }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Charts --}}
<div class="row row-deck row-cards mt-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Tren Pemeriksaan (12 Bulan Terakhir)</h3>
                <div style="height: 300px;">
                    <canvas id="donorTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Distribusi Golongan Darah</h3>
                <div style="height: 300px;">
                    <canvas id="bloodTypeChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Donor Trend Chart (Line)
        new Chart(document.getElementById('donorTrendChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($donorTrendLabels) !!},
                datasets: [{
                    label: 'Jumlah Pemeriksaan',
                    data: {!! json_encode($donorTrendData) !!},
                    borderColor: '#DC2626',
                    tension: 0.1,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Blood Type Distribution Chart (Doughnut)
        new Chart(document.getElementById('bloodTypeChart'), {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($bloodTypeDistribution->keys()) !!},
                datasets: [{
                    label: 'Jumlah Pendonor',
                    data: {!! json_encode($bloodTypeDistribution->values()) !!},
                    backgroundColor: [
                        '#D63939', // A
                        '#206BC4', // B
                        '#F76707', // AB
                        '#795548', // O
                        '#667382', // Other
                    ],
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    });
</script>
@endpush