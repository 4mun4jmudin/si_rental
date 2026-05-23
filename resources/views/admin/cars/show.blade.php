@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-car text-primary"></i> Detail Armada: {{ $car->nama_mobil }}</h1>
        <div>
            <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-info btn-sm shadow-sm"><i class="fas fa-edit"></i> Edit</a>
            <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
        </div>
    </div>

    <div class="row">
        <!-- Informasi Kiri -->
        <div class="col-lg-4 mb-4">
            <!-- QR Code & Status -->
            <div class="card shadow-sm border-0 text-center mb-4">
                <div class="card-body">
                    <span class="d-block text-muted text-xs mb-2">QR CODE PINDAI CEPAT</span>
                    <img src="https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl={{ urlencode(route('admin.cars.show', $car->id)) }}" class="img-thumbnail rounded mb-3" alt="QR Code">
                    
                    <h5 class="font-weight-bold mb-1">{{ $car->nama_mobil }}</h5>
                    <span class="badge badge-dark p-2 mb-3">{{ $car->plat_nomor }}</span>
                    
                    <div>
                        @if($car->status == 'tersedia')
                            <span class="badge badge-success p-2">Status: Tersedia</span>
                        @elseif($car->status == 'disewa')
                            <span class="badge badge-danger p-2">Status: Disewa</span>
                        @elseif($car->status == 'booking')
                            <span class="badge badge-info p-2">Status: Booking</span>
                        @else
                            <span class="badge badge-warning p-2">Status: Servis</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Spesifikasi Box -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list-alt"></i> Spesifikasi Teknis</h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between text-sm">
                            <span>Merk & Tipe</span>
                            <strong>{{ $car->merk }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between text-sm">
                            <span>Tahun</span>
                            <strong>{{ $car->tahun }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between text-sm">
                            <span>Warna</span>
                            <strong>{{ $car->warna }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between text-sm">
                            <span>Bahan Bakar</span>
                            <strong>{{ $car->bbm }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between text-sm">
                            <span>Transmisi</span>
                            <strong>{{ ucfirst($car->transmisi) }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between text-sm">
                            <span>Nomor Rangka</span>
                            <strong>{{ $car->no_rangka ?? '-' }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between text-sm">
                            <span>Nomor Mesin</span>
                            <strong>{{ $car->no_mesin ?? '-' }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between text-sm">
                            <span>Jatuh Tempo Pajak</span>
                            <strong class="text-danger">{{ $car->tanggal_pajak ? $car->tanggal_pajak->format('d M Y') : '-' }}</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Rincian Kanan & Galeri -->
        <div class="col-lg-8 mb-4">
            <!-- Galeri Foto / Karusel -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-images"></i> Galeri Foto Kendaraan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <span class="d-block text-muted text-xs mb-1">Foto Cover Utama</span>
                            <img src="{{ asset('storage/' . $car->image) }}" class="img-fluid rounded border shadow-sm" style="width: 100%; height: 130px; object-fit: cover;">
                        </div>
                        @foreach($car->galleries as $gallery)
                        <div class="col-md-4 mb-2">
                            <span class="d-block text-muted text-xs mb-1">Foto Tambahan</span>
                            <img src="{{ asset('storage/' . $gallery->image) }}" class="img-fluid rounded border shadow-sm" style="width: 100%; height: 130px; object-fit: cover;">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Tab Riwayat Rental & Servis -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white p-2">
                    <ul class="nav nav-pills" id="carTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="rental-tab" data-toggle="tab" href="#rental" role="tab" aria-controls="rental" aria-selected="true"><i class="fas fa-history"></i> Riwayat Rental</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="service-tab" data-toggle="tab" href="#service" role="tab" aria-controls="service" aria-selected="false"><i class="fas fa-tools"></i> Riwayat Servis</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-0">
                    <div class="tab-content" id="carTabContent">
                        <!-- Riwayat Rental -->
                        <div class="tab-pane fade show active" id="rental" role="tabpanel" aria-labelledby="rental-tab">
                            <div class="table-responsive">
                                <table class="table table-hover align-items-center mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Faktur</th>
                                            <th>Pelanggan</th>
                                            <th>Tgl Pinjam</th>
                                            <th>Tgl Kembali</th>
                                            <th>Status</th>
                                            <th>Biaya</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($bookings as $booking)
                                        <tr>
                                            <td><a href="{{ route('admin.bookings.show', $booking->id) }}" class="font-weight-bold">{{ $booking->booking_code }}</a></td>
                                            <td>{{ $booking->customer->name ?? 'N/A' }}</td>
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
                                            <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat rental untuk armada ini.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3">
                                {{ $bookings->links() }}
                            </div>
                        </div>

                        <!-- Riwayat Servis -->
                        <div class="tab-pane fade" id="service" role="tabpanel" aria-labelledby="service-tab">
                            <div class="table-responsive">
                                <table class="table table-hover align-items-center mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Jenis Servis</th>
                                            <th>Deskripsi</th>
                                            <th>Biaya</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($services as $service)
                                        <tr>
                                            <td>{{ $service->service_date ? $service->service_date->format('d M Y') : '' }}</td>
                                            <td><span class="badge badge-info">{{ $service->service_type }}</span></td>
                                            <td>{{ $service->description }}</td>
                                            <td><strong>Rp {{ number_format($service->cost, 2) }}</strong></td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Belum ada riwayat perawatan servis untuk armada ini.</td>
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
    </div>
</div>
@endsection
