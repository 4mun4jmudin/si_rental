@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-user-edit text-primary"></i> Edit Data Pelanggan</h1>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="font-weight-bold text-muted">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $customer->name) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nik" class="font-weight-bold text-muted">Nomor NIK (KTP)</label>
                        <input type="text" name="nik" id="nik" class="form-control" value="{{ old('nik', $customer->nik) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="font-weight-bold text-muted">Nomor WhatsApp / HP</label>
                        <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $customer->phone) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="rating" class="font-weight-bold text-muted">Rating Pelanggan</label>
                        <select name="rating" id="rating" class="form-control">
                            <option value="baik" {{ old('rating', $customer->rating) == 'baik' ? 'selected' : '' }}>Baik</option>
                            <option value="normal" {{ old('rating', $customer->rating) == 'normal' ? 'selected' : '' }}>Normal</option>
                            <option value="risiko tinggi" {{ old('rating', $customer->rating) == 'risiko tinggi' ? 'selected' : '' }}>Risiko Tinggi</option>
                        </select>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="address" class="font-weight-bold text-muted">Alamat Lengkap</label>
                        <textarea name="address" id="address" class="form-control" rows="2" required>{{ old('address', $customer->address) }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="ktp_image" class="font-weight-bold text-muted">Unggah KTP Baru (Abaikan jika tidak ingin mengubah)</label>
                        <input type="file" name="ktp_image" id="ktp_image" class="form-control-file mb-2">
                        @if($customer->ktp_image)
                            <a href="{{ asset('storage/' . $customer->ktp_image) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-1"><i class="fas fa-id-card"></i> Lihat KTP Lama</a>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sim_image" class="font-weight-bold text-muted">Unggah SIM Baru (Abaikan jika tidak ingin mengubah)</label>
                        <input type="file" name="sim_image" id="sim_image" class="form-control-file mb-2">
                        @if($customer->sim_image)
                            <a href="{{ asset('storage/' . $customer->sim_image) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-1"><i class="fas fa-id-card"></i> Lihat SIM Lama</a>
                        @endif
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
