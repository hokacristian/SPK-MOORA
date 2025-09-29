@extends('layouts.admin')

@section('page-title', 'Master Data Kriteria')

@section('content')

@if(session('success'))
    <div class="alert alert-success" role="alert">
        <h4 class="alert-title">Sukses!</h4>
        <div class="text-muted">{{ session('success') }}</div>
    </div>
@endif
@if(session('error'))
     <div class="alert alert-danger" role="alert">
        <h4 class="alert-title">Error!</h4>
        <div class="text-muted">{{ session('error') }}</div>
    </div>
@endif

<form action="{{ route('admin.criteria.updateAll') }}" method="POST" id="form-update-weights">
    @csrf
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Kriteria & Bobot</h3>
            <div class="card-actions">
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-floppy" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" /><path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M14 4l0 4l-6 0l0 -4" /></svg>
                    Simpan Perubahan Bobot
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table card-table table-vcenter">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th style="width: 15%;">Bobot (%)</th>
                        <th>Jenis</th>
                        <th>Sub-Kriteria (Opsi & Nilai)</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalBobot = 0; @endphp
                    @forelse ($criterias as $criteria)
                        @php $totalBobot += $criteria->weight; @endphp
                        <tr>
                            <td><span class="badge bg-primary-lt">{{ $criteria->code }}</span></td>
                            <td>{{ $criteria->name }}</td>
                            <td>
                                <input type="number" name="weights[{{ $criteria->id }}]" class="form-control" value="{{ $criteria->weight }}" min="0" max="100" step="0.01" required>
                            </td>
                            <td>
                                @if($criteria->type == 'benefit')
                                    <span class="badge bg-success-lt">Benefit</span>
                                @else
                                    <span class="badge bg-danger-lt">Cost</span>
                                @endif
                            </td>
                            <td>
                                @if($criteria->subCriterias->isNotEmpty())
                                    <ul class="list-unstyled mb-0">
                                    @foreach($criteria->subCriterias->sortBy('value') as $sub)
                                        <li>{{ $sub->description }} <span class="text-muted">(Nilai: {{ $sub->value }})</span></li>
                                    @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">(Input Nilai Langsung)</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <h4>Belum ada data kriteria</h4>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                 <tfoot>
                    <tr>
                        <td colspan="2" class="text-end fw-bold">Total Bobot</td>
                        <td><strong id="total-bobot">{{ $totalBobot }}%</strong></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const weightInputs = document.querySelectorAll('input[name^="weights"]');
    const totalBobotEl = document.getElementById('total-bobot');

    function updateTotal() {
        let total = 0;
        weightInputs.forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        total = Math.round(total * 100) / 100; // Round to 2 decimal places
        totalBobotEl.textContent = total + '%';
        if (total !== 100) {
            totalBobotEl.classList.add('text-danger');
        } else {
            totalBobotEl.classList.remove('text-danger');
        }
    }

    weightInputs.forEach(input => {
        input.addEventListener('input', updateTotal);
    });

    document.getElementById('form-update-weights').addEventListener('submit', function(e) {
        e.preventDefault();
        let total = 0;
        weightInputs.forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        total = Math.round(total * 100) / 100;

        if (total !== 100) {
            Swal.fire({
                icon: 'error',
                title: 'Total Bobot Salah',
                text: 'Total bobot harus 100%. Saat ini totalnya adalah ' + total + '%.',
            });
        } else {
            Swal.fire({
                title: 'Anda yakin?',
                text: "Anda akan menyimpan perubahan bobot kriteria ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                cancelButtonText: 'Batal',
                confirmButtonText: 'Ya, simpan!'
            }).then((result) => {
                if (result.isConfirmed) {
                    e.target.submit();
                }
            })
        }
    });

    updateTotal();
});
</script>
@endpush