@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-user text-primary"></i> Profil Pelanggan: {{ $customer->name }}</h1>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    <div class="row">
        <!-- Informasi Klien -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="font-weight-bold mb-1">{{ $customer->name }}</h5>
                    <p class="text-muted">Pelanggan Rental</p>
                    
                    @if($customer->is_blacklisted)
                        <span class="badge badge-danger p-2 mb-3"><i class="fas fa-ban"></i> Blacklist / Daftar Hitam</span>
                    @else
                        <span class="badge badge-success p-2 mb-3"><i class="fas fa-check-circle"></i> Status: Aktif</span>
                    @endif

                    <ul class="list-group list-group-flush text-left">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>No WhatsApp</span>
                            <strong>{{ $customer->phone }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>NIK KTP</span>
                            <strong>{{ $customer->nik }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Sering Terlambat</span>
                            <span class="badge badge-warning">{{ $customer->late_count }} Kali</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Rating Sistem</span>
                            @if($customer->rating == 'baik')
                                <span class="badge badge-success">Baik</span>
                            @elseif($customer->rating == 'normal')
                                <span class="badge badge-info">Normal</span>
                            @else
                                <span class="badge badge-danger">Risiko Tinggi</span>
                            @endif
                        </li>
                        <li class="list-group-item">
                            <span class="d-block text-muted mb-1">Alamat Rumah</span>
                            <strong>{{ $customer->address }}</strong>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Pratinjau KTP & SIM -->
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-id-card"></i> Berkas Identitas</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-2">
                            <span class="d-block text-muted text-xs mb-1">Foto KTP</span>
                            @if($customer->ktp_image)
                                <a href="{{ asset('storage/' . $customer->ktp_image) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $customer->ktp_image) }}" class="img-fluid rounded border hover-shadow" alt="KTP">
                                </a>
                            @else
                                <span class="text-xs text-muted">Belum Diupload</span>
                            @endif
                        </div>
                        <div class="col-6 mb-2">
                            <span class="d-block text-muted text-xs mb-1">Foto SIM</span>
                            @if($customer->sim_image)
                                <a href="{{ asset('storage/' . $customer->sim_image) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $customer->sim_image) }}" class="img-fluid rounded border hover-shadow" alt="SIM">
                                </a>
                            @else
                                <span class="text-xs text-muted">Belum Diupload</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Histori Transaksi Sewa -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history"></i> Histori Rental Kendaraan</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-items-center mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kode Booking</th>
                                    <th>Armada Mobil</th>
                                    <th>Tgl Rental</th>
                                    <th>Kembali</th>
                                    <th>Status</th>
                                    <th>Total Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $booking)
                                <tr>
                                    <td><a href="{{ route('admin.bookings.show', $booking->id) }}" class="font-weight-bold">{{ $booking->booking_code }}</a></td>
                                    <td>{{ $booking->car->nama_mobil ?? 'N/A' }} <br><span class="badge badge-dark">{{ $booking->car->plat_nomor ?? '' }}</span></td>
                                    <td>{{ $booking->start_date ? $booking->start_date->format('d M Y') : '' }}</td>
                                    <td>{{ $booking->end_date ? $booking->end_date->format('d M Y') : '' }}</td>
                                    <td>
                                        @if($booking->status == 'booking')
                                            <span class="badge badge-info">Booking</span>
                                        @elseif($booking->status == 'aktif')
                                            <span class="badge badge-success">Aktif</span>
                                        @elseif($booking->status == 'selesai')
                                            <span class="badge badge-secondary">Selesai</span>
                                        @else
                                            <span class="badge badge-danger">Batal</span>
                                        @endif
                                    </td>
                                    <td><strong>Rp {{ number_format($booking->final_total, 2) }}</strong></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">Belum ada riwayat rental untuk pelanggan ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white">
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
