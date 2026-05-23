<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $booking->booking_code }}</title>
    <!-- AdminLTE Style / Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Source Sans Pro', sans-serif;
        }
        .invoice-card {
            background: white;
            border: 0;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 40px;
            margin-top: 30px;
            margin-bottom: 30px;
        }
        .invoice-title {
            color: #4e73df;
            font-weight: 800;
            text-transform: uppercase;
        }
        .table thead th {
            background-color: #f1f3f9;
            border-bottom: 0;
            color: #4e73df;
        }
        @media print {
            body {
                background-color: white;
            }
            .invoice-card {
                box-shadow: none;
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="no-print text-right pt-4">
            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak Invoice / Simpan PDF</button>
        </div>

        <div class="card invoice-card">
            <!-- Header -->
            <div class="row align-items-center mb-5">
                <div class="col-sm-6">
                    <h2 class="invoice-title">RENTAL KU</h2>
                    <p class="text-muted">Layanan Rental Mobil & Motor Profesional Terpercaya</p>
                </div>
                <div class="col-sm-6 text-sm-right">
                    <h4 class="font-weight-bold text-muted">FAKTUR INVOICE</h4>
                    <h5 class="text-primary font-weight-bold">{{ $booking->booking_code }}</h5>
                    <span class="text-sm">Tanggal Buat: <strong>{{ $booking->created_at->format('d M Y H:i') }}</strong></span>
                </div>
            </div>

            <hr>

            <!-- Alamat & Informasi -->
            <div class="row mb-5">
                <div class="col-sm-6">
                    <span class="text-muted d-block text-xs mb-1">DITERBITKAN UNTUK:</span>
                    <h5 class="font-weight-bold mb-1">{{ $booking->customer->name ?? 'N/A' }}</h5>
                    <p class="text-sm text-muted">
                        NIK: {{ $booking->customer->nik ?? '-' }} <br>
                        No WA: {{ $booking->customer->phone ?? '-' }} <br>
                        Alamat: {{ $booking->customer->address ?? '-' }}
                    </p>
                </div>
                <div class="col-sm-6 text-sm-right">
                    <span class="text-muted d-block text-xs mb-1">DETAIL ARMADA SEWA:</span>
                    <h5 class="font-weight-bold mb-1">{{ $booking->car->nama_mobil ?? 'N/A' }}</h5>
                    <p class="text-sm text-muted">
                        Plat Nomor: <span class="badge badge-dark">{{ $booking->car->plat_nomor ?? '' }}</span> <br>
                        Tgl Pinjam: {{ $booking->start_date ? $booking->start_date->format('d M Y') : '' }} <br>
                        Tgl Kembali: {{ $booking->end_date ? $booking->end_date->format('d M Y') : '' }}
                    </p>
                </div>
            </div>

            <!-- Tabel Rincian -->
            <div class="table-responsive mb-5">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Item Deskripsi Layanan</th>
                            <th class="text-center">Tarif Harian</th>
                            <th class="text-center">Durasi</th>
                            <th class="text-right">Total Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Sewa Kendaraan: <strong>{{ $booking->car->nama_mobil ?? 'N/A' }}</strong> ({{ $booking->car->plat_nomor ?? '' }})</td>
                            <td class="text-center">Rp {{ number_format($booking->car->price ?? 0, 0) }}</td>
                            <td class="text-center">{{ $booking->duration_days }} Hari</td>
                            <td class="text-right">Rp {{ number_format(($booking->car->price ?? 0) * $booking->duration_days, 2) }}</td>
                        </tr>
                        @if($booking->type === 'dengan sopir' && $booking->driver)
                        <tr>
                            <td>Layanan Sopir / Driver: <strong>{{ $booking->driver->name }}</strong></td>
                            <td class="text-center">Rp {{ number_format($booking->driver->daily_rate, 0) }}</td>
                            <td class="text-center">{{ $booking->duration_days }} Hari</td>
                            <td class="text-right">Rp {{ number_format($booking->driver->daily_rate * $booking->duration_days, 2) }}</td>
                        </tr>
                        @endif
                        @if($booking->denda_telat_akhir > 0)
                        <tr>
                            <td class="text-warning">Denda Keterlambatan Pengembalian</td>
                            <td class="text-center">-</td>
                            <td class="text-center">-</td>
                            <td class="text-right text-warning">+ Rp {{ number_format($booking->denda_telat_akhir, 2) }}</td>
                        </tr>
                        @endif
                        @if($booking->denda_kerusakan_akhir > 0)
                        <tr>
                            <td class="text-warning">Denda Kerusakan Armada</td>
                            <td class="text-center">-</td>
                            <td class="text-center">-</td>
                            <td class="text-right text-warning">+ Rp {{ number_format($booking->denda_kerusakan_akhir, 2) }}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Rincian Biaya Bawah -->
            <div class="row">
                <div class="col-sm-6">
                    <div class="alert alert-secondary">
                        <h6 class="font-weight-bold">Ketentuan & Kebijakan:</h6>
                        <ul class="text-xs pl-3 mb-0">
                            <li>Kendaraan harus dikembalikan dalam kondisi bersih dan bensin setara awal.</li>
                            <li>Keterlambatan akan dikenakan denda sesuai tarif denda per hari.</li>
                            <li>Segala kerusakan fisik kendaraan menjadi tanggung jawab penyewa sesuai perjanjian.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6 text-right">
                    <div class="mb-2">
                        <span class="text-muted">Jumlah Dasar:</span>
                        <strong class="ml-3">Rp {{ number_format($booking->total_price, 2) }}</strong>
                    </div>
                    @if($booking->diskon > 0)
                    <div class="mb-2">
                        <span class="text-muted">Potongan Diskon:</span>
                        <strong class="ml-3 text-danger">- Rp {{ number_format($booking->diskon, 2) }}</strong>
                    </div>
                    @endif
                    @if($booking->denda_total > 0)
                    <div class="mb-2">
                        <span class="text-muted">Total Denda:</span>
                        <strong class="ml-3 text-warning">+ Rp {{ number_format($booking->denda_total, 2) }}</strong>
                    </div>
                    @endif
                    <hr>
                    <div class="mb-4">
                        <h5 class="font-weight-bold text-gray-800">TOTAL AKHIR:</h5>
                        <h3 class="font-weight-bold text-success">Rp {{ number_format($booking->final_total, 2) }}</h3>
                    </div>

                    <div>
                        <span class="text-muted mr-2">Status Pembayaran:</span>
                        @if($booking->payment_status === 'lunas')
                            <span class="badge badge-success p-2">LUNAS</span>
                        @elseif($booking->payment_status === 'dp')
                            <span class="badge badge-warning p-2">DP / SEBAGIAN</span>
                        @else
                            <span class="badge badge-danger p-2">BELUM LUNAS</span>
                        @endif
                    </div>
                </div>
            </div>

            <hr class="mt-5">
            <div class="text-center text-muted text-xs">
                Terima kasih atas kepercayaan Anda menyewa armada di **Rental KU**!
            </div>
        </div>
    </div>
</body>
</html>
