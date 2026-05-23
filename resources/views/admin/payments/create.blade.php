@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-plus-circle text-primary"></i> Catat Pembayaran Baru</h1>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <!-- Form Pengisian -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ route('admin.payments.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="booking_id" class="font-weight-bold text-muted">Pilih Transaksi Rental / Invoice</label>
                            <select name="booking_id" id="booking_id" class="form-control" required>
                                <option value="">-- Pilih Kontrak Sewa --</option>
                                @foreach($bookings as $booking)
                                    <option value="{{ $booking->id }}" {{ (old('booking_id') == $booking->id || (request('booking_id') == $booking->id)) ? 'selected' : '' }}>
                                        {{ $booking->booking_code }} - {{ $booking->customer->name ?? '' }} (Sisa: Rp {{ number_format($booking->final_total - $booking->payments()->sum('amount'), 0) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="font-weight-bold text-muted">Jumlah Uang Pembayaran (Rp)</label>
                            <input type="number" name="amount" id="amount" class="form-control" placeholder="Contoh: 250000" value="{{ old('amount') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="font-weight-bold text-muted">Metode Pembayaran</label>
                            <select name="payment_method" id="payment_method" class="form-control" required>
                                <option value="cash">Tunai / Cash</option>
                                <option value="transfer">Bank Transfer</option>
                                <option value="qris">QRIS (Gopay/OVO/Dana/LinkAja)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="payment_type" class="font-weight-bold text-muted">Tipe Pembayaran</label>
                            <select name="payment_type" id="payment_type" class="form-control" required>
                                <option value="dp">Uang Muka (DP)</option>
                                <option value="cicilan">Cicilan</option>
                                <option value="pelunasan">Pelunasan Akhir</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="payment_date" class="font-weight-bold text-muted">Tanggal Pembayaran Diterima</label>
                            <input type="date" name="payment_date" id="payment_date" class="form-control" value="{{ now()->toDateString() }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="proof_image" class="font-weight-bold text-muted">Unggah Bukti Transfer / Resi Pembayaran</label>
                            <input type="file" name="proof_image" id="proof_image" class="form-control-file">
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-primary px-4">Simpan Transaksi Masuk</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- QRIS Pratinjau dinamis (Kanan) -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-qrcode"></i> Metode QRIS Pembayaran Instan</h6>
                </div>
                <div class="card-body">
                    <p class="text-xs text-muted mb-3">Tunjukkan kode QRIS ini ke pelanggan agar mereka dapat membayar menggunakan GoPay, OVO, Dana, ShopeePay atau Mobile Banking.</p>
                    <img src="https://chart.googleapis.com/chart?chs=220x220&cht=qr&chl=https://instagram.com" class="img-thumbnail rounded mb-3" style="width: 200px;" alt="QRIS QR Code">
                    <h5 class="font-weight-bold text-gray-800 mb-1">SCAN QRIS RENTAL</h5>
                    <span class="badge badge-success px-3 py-2 font-weight-bold">PROSES OTOMATIS AMAN</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
