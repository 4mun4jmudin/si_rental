@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-user-plus text-primary"></i> Tambah Pelanggan Baru</h1>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.customers.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="font-weight-bold text-muted">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Nama Lengkap Pelanggan" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nik" class="font-weight-bold text-muted">Nomor NIK (KTP)</label>
                        <input type="text" name="nik" id="nik" class="form-control" placeholder="Nomor NIK 16 digit" value="{{ old('nik') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="font-weight-bold text-muted">Nomor WhatsApp / HP</label>
                        <input type="text" name="phone" id="phone" class="form-control" placeholder="Contoh: 081234567890" value="{{ old('phone') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="address" class="font-weight-bold text-muted">Alamat Lengkap</label>
                        <textarea name="address" id="address" class="form-control" rows="2" placeholder="Alamat lengkap sesuai KTP" required>{{ old('address') }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="ktp_image" class="font-weight-bold text-muted">Upload Foto KTP</label>
                        <input type="file" name="ktp_image" id="ktp_image" class="form-control-file">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sim_image" class="font-weight-bold text-muted">Upload Foto SIM A / C</label>
                        <input type="file" name="sim_image" id="sim_image" class="form-control-file">
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary px-4">Simpan Pelanggan</button>
            </form>
        </div>
    </div>
</div>
@endsection
