@extends('layouts.petugas')

@section('page-title', 'Pemeriksaan Pendonor')

@section('content')
<form action="{{ route('petugas.examinations.store', $event) }}" method="POST">
    @csrf
    <div class="row g-4">
        {{-- Donor Information Column --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">1. Data Calon Pendonor</h3>
                </div>
                <div class="card-body">
                    <p class="card-subtitle mb-3">Saat ini hanya mendukung pendaftaran pendonor baru.</p>
                    <div class="mb-3">
                        <label class="form-label required">NIK</label>
                        <input type="text" name="donor[nik]" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Nama Lengkap</label>
                        <input type="text" name="donor[name]" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Tanggal Lahir</label>
                        <input type="date" name="donor[birth_date]" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Jenis Kelamin</label>
                        <select name="donor[gender]" class="form-select" required>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                     <div class="row">
                        <div class="col-6">
                             <div class="mb-3">
                                <label class="form-label">Gol. Darah</label>
                                <select name="donor[blood_type]" class="form-select">
                                    <option value="">Tidak Tahu</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="AB">AB</option>
                                    <option value="O">O</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                             <div class="mb-3">
                                <label class="form-label">Rhesus</label>
                                 <select name="donor[rhesus]" class="form-select">
                                    <option value="">Tidak Tahu</option>
                                    <option value="+">+</option>
                                    <option value="-">-</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Alamat</label>
                        <textarea name="donor[address]" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Nomor Telepon</label>
                        <input type="text" name="donor[phone_number]" class="form-control" required>
                    </div>
                </div>
            </div>
        </div>

        {{-- Examination Criteria Column --}}
        <div class="col-lg-7">
            <div class="card">
                 <div class="card-header">
                    <h3 class="card-title">2. Data Pemeriksaan Kesehatan</h3>
                </div>
                <div class="card-body">
                    @foreach($criterias as $criteria)
                        <div class="mb-3">
                            <label class="form-label required">{{ $criteria->name }}</label>
                            @if($criteria->subCriterias->isNotEmpty())
                                <select name="criteria[{{ $criteria->id }}]" class="form-select" required>
                                    <option value="">-- Pilih Opsi --</option>
                                    @foreach($criteria->subCriterias as $sub)
                                        <option value="{{ $sub->id }}">{{ $sub->description }} (Nilai: {{ $sub->value }})</option>
                                    @endforeach
                                </select>
                            @else
                                 <input type="number" step="any" name="criteria[{{ $criteria->id }}]" class="form-control" required>
                                 @if($criteria->code == 'C5') {{-- Umur --}}
                                    <small class="form-hint">Umur akan dihitung otomatis dari tanggal lahir, namun tetap inputkan umur manual sebagai konfirmasi.</small>
                                 @endif
                            @endif
                        </div>
                    @endforeach
                </div>
                 <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary btn-lg">Proses & Hitung Kelayakan</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
