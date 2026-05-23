@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-undo-alt text-primary"></i> Proses Pengembalian Armada</h1>
        <a href="{{ route('admin.returns.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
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
        <!-- Informasi Kiri -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-info-circle"></i> Ringkasan Kontrak Sewa</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Kode Kontrak:</span>
                            <strong>{{ $booking->booking_code }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Nama Pelanggan:</span>
                            <strong>{{ $booking->customer->name ?? 'N/A' }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Armada Mobil:</span>
                            <strong>{{ $booking->car->nama_mobil ?? 'N/A' }} ({{ $booking->car->plat_nomor ?? '' }})</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Tanggal Pinjam:</span>
                            <strong>{{ $booking->start_date ? $booking->start_date->format('d M Y') : '' }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Tanggal Jatuh Tempo:</span>
                            <strong class="text-danger">{{ $booking->end_date ? $booking->end_date->format('d M Y') : '' }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Kilometer Awal:</span>
                            <strong>{{ $booking->kilometer_awal }} KM</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Denda Keterlambatan Armada:</span>
                            <strong class="text-warning">Rp {{ number_format($booking->car->denda_telat ?? 0, 0) }}/Hari</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Form Input Pengembalian -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-check-double"></i> Ceklis Fisik & Kilometer</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.returns.store', $booking->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="kilometer_akhir" class="font-weight-bold text-muted">Kilometer Akhir Kendaraan (KM)</label>
                            <input type="number" name="kilometer_akhir" id="kilometer_akhir" class="form-control" placeholder="Harus lebih besar dari {{ $booking->kilometer_awal }} KM" required>
                        </div>

                        <div class="mb-3">
                            <label for="bbm_kembali" class="font-weight-bold text-muted">Kondisi Tangki BBM Saat Kembali</label>
                            <select name="bbm_kembali" id="bbm_kembali" class="form-control" required>
                                <option value="Full">Erat / Full (Sesuai awal)</option>
                                <option value="Setengah">Setengah Tangki</option>
                                <option value="Hampir Habis">Hampir Habis</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="return_date" class="font-weight-bold text-muted">Tanggal Dikembalikan Secara Fisik</label>
                            <input type="date" name="return_date" id="return_date" class="form-control" value="{{ now()->toDateString() }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="denda_kerusakan_akhir" class="font-weight-bold text-muted">Biaya Denda Kerusakan Fisik (Rp) - Opsional</label>
                            <input type="number" name="denda_kerusakan_akhir" id="denda_kerusakan_akhir" class="form-control" placeholder="Contoh: 100000" value="0">
                        </div>

                        <div class="mb-4">
                            <label for="kondisi_kembali_foto" class="font-weight-bold text-muted">Unggah Foto Kondisi Kendaraan Kembali</label>
                            <input type="file" name="kondisi_kembali_foto" id="kondisi_kembali_foto" class="form-control-file">
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-success btn-block font-weight-bold p-2"><i class="fas fa-undo"></i> Selesaikan Pengembalian & Hitung Denda</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
