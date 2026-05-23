@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-wallet text-primary"></i> Pemasukan / Histori Pembayaran</h1>
        <a href="{{ route('admin.payments.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Catat Pembayaran Baru
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.payments.index') }}" method="GET" class="row">
                <div class="col-md-9 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari Faktur atau nama pelanggan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">Cari Pembayaran</button>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Tanggal Bayar</th>
                            <th>Faktur Rental</th>
                            <th>Nama Pelanggan</th>
                            <th>Metode Bayar</th>
                            <th>Jenis Bayar</th>
                            <th>Bukti Transfer</th>
                            <th>Jumlah Masuk</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->payment_date ? $payment->payment_date->format('d M Y') : '' }}</td>
                            <td>
                                @if($payment->booking)
                                    <a href="{{ route('admin.bookings.show', $payment->booking->id) }}" class="font-weight-bold">{{ $payment->booking->booking_code }}</a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $payment->booking->customer->name ?? 'N/A' }}</td>
                            <td><span class="badge badge-dark">{{ strtoupper($payment->payment_method) }}</span></td>
                            <td><span class="badge badge-info">{{ strtoupper($payment->payment_type) }}</span></td>
                            <td>
                                @if($payment->proof_image)
                                    <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" class="btn btn-xs btn-outline-primary"><i class="fas fa-image"></i> Lihat Bukti</a>
                                @else
                                    <span class="text-xs text-muted">Cash / Tidak Ada</span>
                                @endif
                            </td>
                            <td><strong class="text-success">Rp {{ number_format($payment->amount, 2) }}</strong></td>
                            <td class="text-center">
                                <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus catatan pembayaran ini?')">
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
                            <td colspan="8" class="text-center text-muted py-4">Belum ada transaksi pembayaran masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
