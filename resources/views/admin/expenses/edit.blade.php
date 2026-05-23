@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-edit text-primary"></i> Edit Catatan Biaya Pengeluaran</h1>
        <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.expenses.update', $expense->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="type" class="font-weight-bold text-muted">Kategori Pengeluaran</label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="bensin" {{ old('type', $expense->type) == 'bensin' ? 'selected' : '' }}>Bensin / BBM</option>
                            <option value="servis" {{ old('type', $expense->type) == 'servis' ? 'selected' : '' }}>Servis / Perawatan Kendaraan</option>
                            <option value="pajak" {{ old('type', $expense->type) == 'pajak' ? 'selected' : '' }}>Pajak Kendaraan STNK</option>
                            <option value="gaji" {{ old('type', $expense->type) == 'gaji' ? 'selected' : '' }}>Gaji Sopir / Karyawan</option>
                            <option value="cuci kendaraan" {{ old('type', $expense->type) == 'cuci kendaraan' ? 'selected' : '' }}>Cuci Mobil</option>
                            <option value="parkir" {{ old('type', $expense->type) == 'parkir' ? 'selected' : '' }}>Parkir & Karcis Tol</option>
                            <option value="lain-lain" {{ old('type', $expense->type) == 'lain-lain' ? 'selected' : '' }}>Lain-Lain</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="amount" class="font-weight-bold text-muted">Jumlah Pengeluaran (Rp)</label>
                        <input type="number" name="amount" id="amount" class="form-control" value="{{ old('amount', $expense->amount) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="date" class="font-weight-bold text-muted">Tanggal Biaya</label>
                        <input type="date" name="date" id="date" class="form-control" value="{{ old('date', $expense->date ? $expense->date->format('Y-m-d') : '') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="description" class="font-weight-bold text-muted">Keterangan / Deskripsi Biaya</label>
                        <input type="text" name="description" id="description" class="form-control" value="{{ old('description', $expense->description) }}" required>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
