@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-undo text-primary"></i> Pengembalian Kendaraan</h1>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.returns.index') }}" method="GET" class="row">
                <div class="col-md-8 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari Faktur atau nama pelanggan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">Cari Penyewaan Aktif</button>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Faktur</th>
                            <th>Pelanggan</th>
                            <th>Kendaraan</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Kilometer Awal</th>
                            <th>Status Rental</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($active_rentals as $rental)
                        <tr>
                            <td><strong>{{ $rental->booking_code }}</strong></td>
                            <td>{{ $rental->customer->name ?? 'N/A' }}</td>
                            <td>
                                {{ $rental->car->nama_mobil ?? 'N/A' }} <br>
                                <span class="badge badge-dark text-xs">{{ $rental->car->plat_nomor ?? '' }}</span>
                            </td>
                            <td>{{ $rental->start_date ? $rental->start_date->format('d M Y') : '' }}</td>
                            <td>{{ $rental->end_date ? $rental->end_date->format('d M Y') : '' }}</td>
                            <td>{{ $rental->kilometer_awal }} KM</td>
                            <td>
                                @if($rental->status == 'booking')
                                    <span class="badge badge-info">Booking</span>
                                @else
                                    <span class="badge badge-success">Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.returns.create', $rental->id) }}" class="btn btn-success btn-sm font-weight-bold">
                                    <i class="fas fa-undo"></i> Proses Kembali
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">Tidak ada penyewaan aktif yang siap dikembalikan saat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                {{ $active_rentals->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
