@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-user-tie text-primary"></i> Data Sopir / Driver</h1>
        <a href="{{ route('admin.drivers.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Sopir
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.drivers.index') }}" method="GET" class="row">
                <div class="col-md-5 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama sopir..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4 mb-2">
                    <select name="status" class="form-control">
                        <option value="">-- Semua Status --</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Tersedia (Ready)</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Sedang Bertugas</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">Filter</button>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama Sopir</th>
                            <th>No HP / WA</th>
                            <th>No SIM</th>
                            <th>Tarif Harian</th>
                            <th>Status Kerja</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $driver)
                        <tr>
                            <td><strong>{{ $driver->name }}</strong></td>
                            <td>{{ $driver->phone }}</td>
                            <td>{{ $driver->sim_number }}</td>
                            <td><strong>Rp {{ number_format($driver->daily_rate, 2) }}</strong></td>
                            <td>
                                @if($driver->is_available)
                                    <span class="badge badge-success">Tersedia (Ready)</span>
                                @else
                                    <span class="badge badge-warning">Sedang Bertugas</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.drivers.edit', $driver->id) }}" class="btn btn-info btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.drivers.destroy', $driver->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus sopir ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada sopir terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                {{ $drivers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
