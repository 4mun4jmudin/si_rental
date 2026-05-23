@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-user-edit text-primary"></i> Edit Data Sopir</h1>
        <a href="{{ route('admin.drivers.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.drivers.update', $driver->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="font-weight-bold text-muted">Nama Sopir</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $driver->name) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="font-weight-bold text-muted">No WhatsApp / HP</label>
                        <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $driver->phone) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sim_number" class="font-weight-bold text-muted">Nomor SIM A Aktif</label>
                        <input type="text" name="sim_number" id="sim_number" class="form-control" value="{{ old('sim_number', $driver->sim_number) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="daily_rate" class="font-weight-bold text-muted">Tarif Sopir Harian (Rp)</label>
                        <input type="number" name="daily_rate" id="daily_rate" class="form-control" value="{{ old('daily_rate', $driver->daily_rate) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="is_available" class="font-weight-bold text-muted">Status Ketersediaan</label>
                        <select name="is_available" id="is_available" class="form-control">
                            <option value="1" {{ old('is_available', $driver->is_available) ? 'selected' : '' }}>Tersedia (Ready)</option>
                            <option value="0" {{ !old('is_available', $driver->is_available) ? 'selected' : '' }}>Sedang Bertugas</option>
                        </select>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
