@extends('layouts.petugas')

@section('page-title', 'Dashboard Petugas')

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Selamat Datang, {{ Auth::user()->name }}!</h3>
                <p class="text-muted">
                    Ini adalah Panel Petugas. Anda dapat melihat event yang ditugaskan kepada Anda dan melakukan pemeriksaan pendonor melalui menu di samping.
                </p>
            </div>
        </div>
    </div>
    {{-- Nanti di sini akan ada daftar event yang akan datang dan statistik personal --}}
</div>
@endsection
