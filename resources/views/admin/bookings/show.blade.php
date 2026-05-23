@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-file-invoice text-primary"></i> Detail Transaksi: {{ $booking->booking_code }}</h1>
        <div>
            @if(in_array($booking->status, ['booking', 'aktif']))
                <a href="{{ route('admin.returns.create', $booking->id) }}" class="btn btn-success btn-sm shadow-sm"><i class="fas fa-undo"></i> Proses Pengembalian</a>
            @endif
            @if(in_array($booking->payment_status, ['belum lunas', 'dp']))
                <a href="{{ route('admin.payments.create', ['booking_id' => $booking->id]) }}" class="btn btn-warning btn-sm shadow-sm"><i class="fas fa-money-bill-wave"></i> Catat Pelunasan</a>
            @endif
            <a href="{{ route('admin.bookings.invoice', $booking->id) }}" target="_blank" class="btn btn-primary btn-sm shadow-sm"><i class="fas fa-print"></i> Cetak Invoice</a>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
        </div>
    </div>

    <div class="row">
        <!-- Rincian Data Klien & Kendaraan -->
        <div class="col-lg-8 mb-4">
            <!-- Profil Rental -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-info-circle"></i> Ringkasan Kontrak Sewa</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Pelanggan -->
                        <div class="col-md-6 mb-3 border-right">
                            <span class="d-block text-muted text-xs mb-1">DATA PELANGGAN</span>
                            <h5 class="font-weight-bold mb-1">{{ $booking->customer->name ?? 'N/A' }}</h5>
                            <span class="d-block text-sm">NIK: <strong>{{ $booking->customer->nik ?? '-' }}</strong></span>
                            <span class="d-block text-sm">No WA: <strong>{{ $booking->customer->phone ?? '-' }}</strong></span>
                            
                            <div class="mt-3">
                                <div class="d-flex flex-column" style="gap: 5px;">
                                    <!-- Kirim Invoice -->
                                    @php
                                        $waInvoiceText = "Halo *" . ($booking->customer->name ?? '') . "*, Berikut adalah Invoice Sewa Kendaraan dari *" . ($globalSetting->nama_rental ?? 'Rental KU') . "*:\n"
                                                       . "- *No Faktur*: " . $booking->booking_code . "\n"
                                                       . "- *Kendaraan*: " . ($booking->car->nama_mobil ?? '') . " (" . ($booking->car->plat_nomor ?? '') . ")\n"
                                                       . "- *Tanggal Sewa*: " . ($booking->start_date ? $booking->start_date->format('d-m-Y') : '') . " s/d " . ($booking->end_date ? $booking->end_date->format('d-m-Y') : '') . "\n"
                                                       . "- *Total Akhir*: Rp " . number_format($booking->final_total, 0, ',', '.') . "\n"
                                                       . "- *Status Bayar*: " . strtoupper($booking->payment_status) . "\n\n"
                                                       . "Terima kasih atas kepercayaan Anda menyewa di *" . ($globalSetting->nama_rental ?? 'Rental KU') . "*!";
                                    @endphp
                                    <a href="https://web.whatsapp.com/send?phone={{ $booking->customer->phone ?? '' }}&text={{ urlencode($waInvoiceText) }}" target="_blank" class="btn btn-sm btn-success text-left mb-1">
                                        <i class="fab fa-whatsapp"></i> Kirim Invoice via WA
                                    </a>

                                    <!-- Kirim Reminder Jatuh Tempo -->
                                    @php
                                        $waReminderText = "Halo *" . ($booking->customer->name ?? '') . "*, ini adalah pengingat sewa dari *" . ($globalSetting->nama_rental ?? 'Rental KU') . "*.\n"
                                                        . "Masa sewa kendaraan *" . ($booking->car->nama_mobil ?? '') . "* (" . ($booking->car->plat_nomor ?? '') . ") Anda jatuh tempo pada *" . ($booking->end_date ? $booking->end_date->format('d-m-Y') : '') . "*.\n\n"
                                                        . "Mohon mengembalikan kendaraan tepat waktu untuk kenyamanan bersama dan menghindari denda keterlambatan.\n"
                                                        . "Terima kasih banyak!";
                                    @endphp
                                    <a href="https://web.whatsapp.com/send?phone={{ $booking->customer->phone ?? '' }}&text={{ urlencode($waReminderText) }}" target="_blank" class="btn btn-sm btn-outline-success text-left mb-1">
                                        <i class="fab fa-whatsapp"></i> Kirim Reminder Jatuh Tempo WA
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Kendaraan -->
                        <div class="col-md-6 mb-3 pl-md-4">
                            <span class="d-block text-muted text-xs mb-1">ARMADA KENDARAAN</span>
                            <h5 class="font-weight-bold mb-1">{{ $booking->car->nama_mobil ?? 'N/A' }}</h5>
                            <span class="badge badge-dark p-2 mb-1">{{ $booking->car->plat_nomor ?? '' }}</span>
                            <span class="d-block text-sm">Merk: <strong>{{ $booking->car->merk ?? '-' }}</strong></span>
                            <span class="d-block text-sm">Transmisi: <strong>{{ ucfirst($booking->car->transmisi ?? '-') }}</strong></span>
                            <span class="d-block text-sm">Kilometer Awal: <strong>{{ $booking->kilometer_awal }} KM</strong></span>
                            @if($booking->kilometer_akhir)
                                <span class="d-block text-sm text-success">Kilometer Akhir: <strong>{{ $booking->kilometer_akhir }} KM</strong></span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Tanggal & Sopir -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-calendar-alt"></i> Detail Waktu & Sopir</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <span class="d-block text-muted text-xs">TANGGAL PINJAM</span>
                            <strong class="text-primary">{{ $booking->start_date ? $booking->start_date->format('d M Y') : '-' }}</strong>
                        </div>
                        <div class="col-md-4 mb-2">
                            <span class="d-block text-muted text-xs">TANGGAL KEMBALI</span>
                            <strong class="text-primary">{{ $booking->end_date ? $booking->end_date->format('d M Y') : '-' }}</strong>
                        </div>
                        <div class="col-md-4 mb-2">
                            <span class="d-block text-muted text-xs">LAMA SEWA</span>
                            <strong class="badge badge-secondary">{{ $booking->duration_days }} Hari</strong>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <span class="d-block text-muted text-xs">METODE SEWA</span>
                            <strong>{{ ucfirst($booking->type) }}</strong>
                        </div>
                        <div class="col-md-6 mb-2">
                            <span class="d-block text-muted text-xs">SOPIR / DRIVER</span>
                            <strong>{{ $booking->driver->name ?? 'Lepas Kunci (Tanpa Sopir)' }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Histori Pembayaran -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-credit-card"></i> Histori Transaksi Pembayaran</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-items-center mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Metode</th>
                                    <th>Jumlah Bayar</th>
                                    <th>Bukti</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($booking->payments as $payment)
                                <tr>
                                    <td>{{ $payment->payment_date ? $payment->payment_date->format('d M Y') : '' }}</td>
                                    <td><span class="badge badge-info">{{ strtoupper($payment->payment_type) }}</span></td>
                                    <td><span class="badge badge-secondary">{{ strtoupper($payment->payment_method) }}</span></td>
                                    <td><strong>Rp {{ number_format($payment->amount, 2) }}</strong></td>
                                    <td>
                                        @if($payment->proof_image)
                                            <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" class="btn btn-xs btn-outline-primary"><i class="fas fa-eye"></i> Lihat Bukti</a>
                                        @else
                                            <span class="text-xs text-muted">Cash / Tidak Ada</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada pembayaran yang dicatat.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rincian Biaya Sewa & Denda (Kanan) -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-calculator"></i> Rincian Biaya & Invoice</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 d-flex justify-content-between">
                        <span class="text-muted">Tarif Dasar Armada:</span>
                        <strong>Rp {{ number_format($booking->total_price, 2) }}</strong>
                    </div>
                    <div class="mb-3 d-flex justify-content-between">
                        <span class="text-muted">Potongan Diskon:</span>
                        <strong class="text-danger">- Rp {{ number_format($booking->diskon, 2) }}</strong>
                    </div>
                    
                    @if($booking->denda_telat_akhir > 0)
                    <div class="mb-3 d-flex justify-content-between">
                        <span class="text-muted">Denda Keterlambatan:</span>
                        <strong class="text-warning">+ Rp {{ number_format($booking->denda_telat_akhir, 2) }}</strong>
                    </div>
                    @endif

                    @if($booking->denda_kerusakan_akhir > 0)
                    <div class="mb-3 d-flex justify-content-between">
                        <span class="text-muted">Denda Kerusakan:</span>
                        <strong class="text-warning">+ Rp {{ number_format($booking->denda_kerusakan_akhir, 2) }}</strong>
                    </div>
                    @endif

                    <hr>
                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold text-gray-800">TOTAL AKHIR:</span>
                        <h4 class="font-weight-bold text-success mb-0">Rp {{ number_format($booking->final_total, 2) }}</h4>
                    </div>

                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item d-flex justify-content-between text-sm px-0">
                            <span>Status Rental:</span>
                            @if($booking->status == 'booking')
                                <span class="badge badge-info">Booking</span>
                            @elseif($booking->status == 'aktif')
                                <span class="badge badge-success">Aktif</span>
                            @elseif($booking->status == 'selesai')
                                <span class="badge badge-secondary">Selesai</span>
                            @else
                                <span class="badge badge-danger">Batal</span>
                            @endif
                        </li>
                        <li class="list-group-item d-flex justify-content-between text-sm px-0">
                            <span>Status Pembayaran:</span>
                            @if($booking->payment_status == 'lunas')
                                <span class="badge badge-success">Lunas</span>
                            @elseif($booking->payment_status == 'dp')
                                <span class="badge badge-warning">DP</span>
                            @else
                                <span class="badge badge-danger">Belum Lunas</span>
                            @endif
                        </li>
                    </ul>

                    @if($booking->catatan)
                    <div class="alert alert-secondary text-xs mb-0">
                        <strong>Catatan Admin:</strong> <br>
                        {{ $booking->catatan }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
