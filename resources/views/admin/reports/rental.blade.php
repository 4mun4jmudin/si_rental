@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-car text-primary"></i> Laporan Aktivitas Rental</h1>
        <a href="{{ route('admin.reports.financial') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    <!-- Statistik Ringkas -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm text-center py-4 bg-white">
                <h5 class="text-muted font-weight-bold">Rental Aktif / Berjalan</h5>
                <h2 class="font-weight-bold text-success">{{ $active_rentals }} Transaksi</h2>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm text-center py-4 bg-white">
                <h5 class="text-muted font-weight-bold">Rental Selesai Dikembalikan</h5>
                <h2 class="font-weight-bold text-primary">{{ $completed_rentals }} Transaksi</h2>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Mobil Paling Sering Disewa -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-fire"></i> Top 5 Armada Paling Sering Disewa (Populer)</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-items-center mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Gambar</th>
                                    <th>Mobil</th>
                                    <th>Plat Nomor</th>
                                    <th>Total Disewa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($most_rented_cars as $car)
                                <tr>
                                    <td>
                                        <img src="{{ asset('storage/' . $car->image) }}" class="rounded shadow-sm" style="width: 70px; height: 40px; object-fit: cover;">
                                    </td>
                                    <td><strong>{{ $car->nama_mobil }}</strong></td>
                                    <td><span class="badge badge-dark p-2">{{ $car->plat_nomor }}</span></td>
                                    <td><strong class="text-success">{{ $car->total_rented }} Kali Penyewaan</strong></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada armada populer.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pelanggan Teraktif -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-medal"></i> Top 5 Pelanggan Paling Aktif (Loyalitas)</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-items-center mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nama Pelanggan</th>
                                    <th>No WhatsApp</th>
                                    <th>Total Sewa</th>
                                    <th>Reputasi Rating</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($active_customers as $customer)
                                <tr>
                                    <td><strong>{{ $customer->name }}</strong></td>
                                    <td>{{ $customer->phone }}</td>
                                    <td><strong class="text-primary">{{ $customer->bookings_count }} Kali Sewa</strong></td>
                                    <td>
                                        @if($customer->rating == 'baik')
                                            <span class="badge badge-success">Baik</span>
                                        @elseif($customer->rating == 'normal')
                                            <span class="badge badge-info">Normal</span>
                                        @else
                                            <span class="badge badge-danger">Risiko Tinggi</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada pelanggan loyal terdaftar.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
