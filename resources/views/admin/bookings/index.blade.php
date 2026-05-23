@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-list-alt text-primary"></i> Riwayat Rental / Booking</h1>
        <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Buat Booking Baru
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.bookings.index') }}" method="GET" class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari Faktur, nama pelanggan, plat..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <select name="status" class="form-control">
                        <option value="">-- Semua Status Rental --</option>
                        <option value="booking" {{ request('status') == 'booking' ? 'selected' : '' }}>Booking</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif (Jalan)</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <select name="payment_status" class="form-control">
                        <option value="">-- Semua Status Bayar --</option>
                        <option value="belum lunas" {{ request('payment_status') == 'belum lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="dp" {{ request('payment_status') == 'dp' ? 'selected' : '' }}>DP</option>
                        <option value="lunas" {{ request('payment_status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">Filter</button>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Faktur / Kode</th>
                            <th>Pelanggan</th>
                            <th>Kendaraan</th>
                            <th>Tgl Sewa</th>
                            <th>Durasi</th>
                            <th>Status Rental</th>
                            <th>Status Bayar</th>
                            <th>Total Akhir</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td>
                                <a href="{{ route('admin.bookings.show', $booking->id) }}" class="font-weight-bold">{{ $booking->booking_code }}</a>
                            </td>
                            <td>{{ $booking->customer->name ?? 'N/A' }}</td>
                            <td>
                                {{ $booking->car->nama_mobil ?? 'N/A' }} <br>
                                <span class="badge badge-dark text-xs">{{ $booking->car->plat_nomor ?? '' }}</span>
                            </td>
                            <td>
                                <span class="text-xs text-muted">
                                    {{ $booking->start_date ? $booking->start_date->format('d M Y') : '' }} s/d <br>
                                    {{ $booking->end_date ? $booking->end_date->format('d M Y') : '' }}
                                </span>
                            </td>
                            <td><span class="badge badge-secondary">{{ $booking->duration_days }} Hari</span></td>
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
                            <td>
                                @if($booking->payment_status == 'lunas')
                                    <span class="badge badge-success">Lunas</span>
                                @elseif($booking->payment_status == 'dp')
                                    <span class="badge badge-warning">DP</span>
                                @else
                                    <span class="badge badge-danger">Belum Lunas</span>
                                @endif
                            </td>
                            <td><strong>Rp {{ number_format($booking->final_total, 2) }}</strong></td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-warning btn-sm" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.bookings.invoice', $booking->id) }}" target="_blank" class="btn btn-primary btn-sm" title="Invoice">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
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
                            <td colspan="9" class="text-center text-muted py-4">Belum ada transaksi sewa terdaftar.</td>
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
@endsection