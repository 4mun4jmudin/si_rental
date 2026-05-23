@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-tools text-primary"></i> Servis & Perawatan Kendaraan</h1>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Catat Servis Baru
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.services.index') }}" method="GET" class="row">
                <div class="col-md-9 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari Jenis Servis atau plat nomor..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">Cari Catatan</button>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Tanggal Servis</th>
                            <th>Armada Mobil</th>
                            <th>Jenis Perawatan</th>
                            <th>Rincian Deskripsi</th>
                            <th>Nota / Bon</th>
                            <th>Estimasi Servis Selanjutnya</th>
                            <th>Biaya</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $service)
                        <tr>
                            <td>{{ $service->service_date ? $service->service_date->format('d M Y') : '' }}</td>
                            <td>
                                <strong>{{ $service->car->nama_mobil ?? 'N/A' }}</strong> <br>
                                <span class="badge badge-dark text-xs">{{ $service->car->plat_nomor ?? '' }}</span>
                            </td>
                            <td><span class="badge badge-info">{{ $service->service_type }}</span></td>
                            <td>{{ $service->description }}</td>
                            <td>
                                @if($service->invoice_image)
                                    <a href="{{ asset('storage/' . $service->invoice_image) }}" target="_blank" class="btn btn-xs btn-outline-primary"><i class="fas fa-file-invoice"></i> Lihat Nota</a>
                                @else
                                    <span class="text-xs text-muted">Tidak Ada</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-danger font-weight-bold">
                                    {{ $service->next_service_date ? $service->next_service_date->format('d M Y') : 'Belum Ditentukan' }}
                                </span>
                            </td>
                            <td><strong class="text-danger">Rp {{ number_format($service->cost, 2) }}</strong></td>
                            <td class="text-center">
                                <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus catatan servis ini? Biaya operasional terkait juga akan dihapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada perawatan armada diservis.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                {{ $services->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
