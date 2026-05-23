@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-plus-circle text-primary"></i> Catat Servis Kendaraan</h1>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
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

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="car_id" class="font-weight-bold text-muted">Pilih Kendaraan Untuk Diservis</label>
                        <select name="car_id" id="car_id" class="form-control" required>
                            <option value="">-- Pilih Kendaraan --</option>
                            @foreach($cars as $car)
                                <option value="{{ $car->id }}">{{ $car->nama_mobil }} ({{ $car->plat_nomor }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="service_type" class="font-weight-bold text-muted">Jenis Perawatan (Servis)</label>
                        <input type="text" name="service_type" id="service_type" class="form-control" placeholder="Contoh: Ganti Oli, Ban, Ganti Aki" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="cost" class="font-weight-bold text-muted">Biaya Servis (Rp)</label>
                        <input type="number" name="cost" id="cost" class="form-control" placeholder="Contoh: 350000" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="service_date" class="font-weight-bold text-muted">Tanggal Servis</label>
                        <input type="date" name="service_date" id="service_date" class="form-control" value="{{ now()->toDateString() }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="next_service_date" class="font-weight-bold text-muted">Tanggal Servis Selanjutnya (Reminder)</label>
                        <input type="date" name="next_service_date" id="next_service_date" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="invoice_image" class="font-weight-bold text-muted">Unggah Foto Nota / Bon Bengkel</label>
                        <input type="file" name="invoice_image" id="invoice_image" class="form-control-file">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="description" class="font-weight-bold text-muted">Detail Perbaikan / Penggantian Sparepart</label>
                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Ganti oli Shell Helix 4 Liter, saringan oli, tune up mesin."></textarea>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary px-4">Simpan & Masukkan Pengeluaran</button>
            </form>
        </div>
    </div>
</div>
@endsection
