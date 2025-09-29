@extends('layouts.admin')

@section('page-title', 'Manajemen Petugas')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Petugas</h3>
        <div class="card-actions">
            <a href="{{ route('admin.petugas.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M12 5l0 14"></path><path d="M5 12l14 0"></path></svg>
                Tambah Petugas
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Tanggal Bergabung</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($petugas as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->status == 'active')
                                <span class="badge bg-success me-1"></span> Aktif
                            @else
                                <span class="badge bg-danger me-1"></span> Tidak Aktif
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('d F Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.petugas.edit', $user->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.petugas.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Anda yakin ingin menghapus petugas ini? Tindakan ini tidak dapat dibatalkan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <h4>Belum ada data petugas</h4>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($petugas->hasPages())
    <div class="card-footer d-flex align-items-center">
        {{ $petugas->links() }}
    </div>
    @endif
</div>
@endsection
