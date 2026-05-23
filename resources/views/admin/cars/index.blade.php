@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-car text-primary"></i> Semua Kendaraan</h1>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Kendaraan
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.cars.index') }}" method="GET" class="row">
                <div class="col-md-3 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama atau plat..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <select name="type_id" class="form-control">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ request('type_id') == $type->id ? 'selected' : '' }}>{{ $type->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <select name="status" class="form-control">
                        <option value="">-- Semua Status --</option>
                        <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="disewa" {{ request('status') == 'disewa' ? 'selected' : '' }}>Disewa</option>
                        <option value="booking" {{ request('status') == 'booking' ? 'selected' : '' }}>Booking</option>
                        <option value="servis" {{ request('status') == 'servis' ? 'selected' : '' }}>Servis</option>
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
                            <th>Gambar</th>
                            <th>Nama Kendaraan</th>
                            <th>Plat Nomor</th>
                            <th>Kategori</th>
                            <th>Harga Sewa / Hari</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cars as $car)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $car->image) }}" class="rounded shadow-sm" style="width: 80px; height: 50px; object-fit: cover;">
                            </td>
                            <td>
                                <a href="{{ route('admin.cars.show', $car->id) }}" class="font-weight-bold">{{ $car->nama_mobil }}</a>
                                <br><span class="text-muted text-xs">{{ $car->merk }} ({{ $car->tahun }})</span>
                            </td>
                            <td><span class="badge badge-dark p-2">{{ $car->plat_nomor }}</span></td>
                            <td>{{ $car->type->nama ?? 'N/A' }}</td>
                            <td><strong>Rp {{ number_format($car->price, 2) }}</strong></td>
                            <td>
                                @if($car->status == 'tersedia')
                                    <span class="badge badge-success">Tersedia</span>
                                @elseif($car->status == 'disewa')
                                    <span class="badge badge-danger">Disewa</span>
                                @elseif($car->status == 'booking')
                                    <span class="badge badge-info">Booking</span>
                                @else
                                    <span class="badge badge-warning">Servis</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.cars.show', $car->id) }}" class="btn btn-warning btn-sm" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-info btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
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
                            <td colspan="7" class="text-center text-muted py-4">Belum ada armada mobil terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                {{ $cars->links() }}
            </div>
        </div>
    </div>
</div>
@endsection