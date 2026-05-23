@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4 pb-5">
    
    <!-- Header Section -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-3">
        <div>
            <h1 class="h3 font-weight-bold mb-1" style="color: var(--text-main);"><i class="fas fa-car text-primary mr-2"></i> Manajemen Armada</h1>
            <p class="text-muted-custom mb-0" style="font-size: 0.9rem;">Daftar lengkap semua unit kendaraan sewa dan status operasionalnya.</p>
        </div>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-primary font-weight-bold shadow-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Kendaraan
        </a>
    </div>

    <!-- Main Content Card -->
    <div class="card">
        <!-- Filter Toolbar -->
        <div class="card-header border-0 py-4">
            <form action="{{ route('admin.cars.index') }}" method="GET" class="row align-items-end">
                <div class="col-xl-4 col-md-3 col-sm-12 mb-3 mb-md-0">
                    <label class="text-muted-custom font-weight-bold text-xs uppercase" style="letter-spacing: 0.5px;">Cari Kendaraan</label>
                    <div class="position-relative">
                        <input type="text" name="search" class="form-control" placeholder="Cari nama mobil, merk, atau plat..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-xl-3 col-md-3 col-sm-6 mb-3 mb-md-0">
                    <label class="text-muted-custom font-weight-bold text-xs uppercase" style="letter-spacing: 0.5px;">Kategori</label>
                    <select name="type_id" class="form-control">
                        <option value="">Semua Kategori</option>
                        @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ request('type_id') == $type->id ? 'selected' : '' }}>{{ $type->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-3 col-md-3 col-sm-6 mb-3 mb-md-0">
                    <label class="text-muted-custom font-weight-bold text-xs uppercase" style="letter-spacing: 0.5px;">Status Mobil</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="disewa" {{ request('status') == 'disewa' ? 'selected' : '' }}>Disewa</option>
                        <option value="booking" {{ request('status') == 'booking' ? 'selected' : '' }}>Booking</option>
                        <option value="servis" {{ request('status') == 'servis' ? 'selected' : '' }}>Servis</option>
                    </select>
                </div>
                <div class="col-xl-2 col-md-3 col-sm-12 text-right">
                    <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                        <i class="fas fa-filter mr-1"></i> Filter data
                    </button>
                </div>
            </form>
        </div>

        <!-- Table Grid -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 120px;">Gambar</th>
                            <th>Detail Kendaraan</th>
                            <th>Plat Nomor</th>
                            <th>Kategori</th>
                            <th>Harga Sewa / Hari</th>
                            <th>Status Operasional</th>
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cars as $car)
                        <tr>
                            <td>
                                @if($car->image)
                                    <img src="{{ asset('storage/' . $car->image) }}" class="rounded shadow-sm" style="width: 80px; height: 50px; object-fit: cover; border: 1px solid var(--border-color);">
                                @else
                                    <div class="rounded d-flex align-items-center justify-content-center bg-light text-muted" style="width: 80px; height: 50px; border: 1px solid var(--border-color); font-size: 0.75rem;">No Image</div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.cars.show', $car->id) }}" class="font-weight-bold text-lg" style="color: var(--text-main); font-size: 0.95rem; text-decoration: none;">{{ $car->nama_mobil }}</a>
                                <div class="text-muted-custom" style="font-size: 0.75rem; font-weight: 500; margin-top: 2px;">{{ $car->merk }} &bull; Th. {{ $car->tahun }}</div>
                            </td>
                            <td>
                                <span class="badge badge-secondary font-weight-bold" style="font-size: 0.75rem;">{{ $car->plat_nomor }}</span>
                            </td>
                            <td class="font-weight-bold" style="font-size: 0.85rem; color: var(--text-main);">
                                {{ $car->type->nama ?? 'N/A' }}
                            </td>
                            <td class="font-weight-bold text-dark-custom" style="font-size: 0.9rem;">
                                Rp {{ number_format($car->price, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($car->status == 'tersedia')
                                    <span class="badge badge-success"><i class="fas fa-circle mr-1" style="font-size: 0.55em;"></i> Tersedia</span>
                                @elseif($car->status == 'disewa')
                                    <span class="badge badge-danger"><i class="fas fa-circle mr-1" style="font-size: 0.55em;"></i> Disewa</span>
                                @elseif($car->status == 'booking')
                                    <span class="badge badge-info"><i class="fas fa-circle mr-1" style="font-size: 0.55em;"></i> Booking</span>
                                @else
                                    <span class="badge badge-warning"><i class="fas fa-circle mr-1" style="font-size: 0.55em;"></i> Servis</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.cars.show', $car->id) }}" class="btn btn-light btn-sm shadow-sm" title="Detail" style="border: 1px solid var(--border-color);">
                                        <i class="fas fa-eye text-primary"></i>
                                    </a>
                                    <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-light btn-sm shadow-sm" title="Edit" style="border: 1px solid var(--border-color);">
                                        <i class="fas fa-edit text-info"></i>
                                    </a>
                                    <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit kendaraan sewa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm shadow-sm" title="Hapus" style="border: 1px solid var(--border-color);">
                                            <i class="fas fa-trash text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted-custom py-5">
                                <i class="fas fa-car fa-2x mb-3" style="opacity: 0.3;"></i>
                                <p class="mb-0 font-weight-bold">Belum ada armada mobil terdaftar.</p>
                                <p class="text-xs text-muted mb-0">Klik tombol Tambah Kendaraan untuk mendaftarkan unit baru.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        @if($cars->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center bg-white py-3 border-0">
            <span class="text-muted-custom font-weight-bold" style="font-size: 0.8rem;">Menampilkan {{ $cars->firstItem() ?? 0 }}-{{ $cars->lastItem() ?? 0 }} dari {{ $cars->total() }} unit</span>
            <div>
                {{ $cars->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection