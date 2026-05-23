@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-edit text-primary"></i> Edit Data Kendaraan</h1>
        <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <!-- Data Spesifikasi Utama -->
                    <div class="col-md-4 mb-3">
                        <label for="nama_mobil" class="font-weight-bold text-muted">Nama Mobil / Motor</label>
                        <input type="text" name="nama_mobil" id="nama_mobil" class="form-control" value="{{ old('nama_mobil', $car->nama_mobil) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="plat_nomor" class="font-weight-bold text-muted">Plat Nomor</label>
                        <input type="text" name="plat_nomor" id="plat_nomor" class="form-control" value="{{ old('plat_nomor', $car->plat_nomor) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="merk" class="font-weight-bold text-muted">Merk</label>
                        <input type="text" name="merk" id="merk" class="form-control" value="{{ old('merk', $car->merk) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="type_id" class="font-weight-bold text-muted">Kategori Kendaraan</label>
                        <select name="type_id" id="type_id" class="form-control" required>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}" {{ old('type_id', $car->type_id) == $type->id ? 'selected' : '' }}>{{ $type->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="price" class="font-weight-bold text-muted">Harga Sewa / Hari (Rp)</label>
                        <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $car->price) }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="denda_telat" class="font-weight-bold text-muted">Denda Keterlambatan / Hari (Rp)</label>
                        <input type="number" name="denda_telat" id="denda_telat" class="form-control" value="{{ old('denda_telat', $car->denda_telat) }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="penumpang" class="font-weight-bold text-muted">Kapasitas Penumpang</label>
                        <input type="number" name="penumpang" id="penumpang" class="form-control" value="{{ old('penumpang', $car->penumpang) }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="pintu" class="font-weight-bold text-muted">Jumlah Pintu</label>
                        <input type="number" name="pintu" id="pintu" class="form-control" value="{{ old('pintu', $car->pintu) }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="bbm" class="font-weight-bold text-muted">Bahan Bakar (BBM)</label>
                        <select name="bbm" id="bbm" class="form-control" required>
                            <option value="Pertalite" {{ old('bbm', $car->bbm) == 'Pertalite' ? 'selected' : '' }}>Pertalite</option>
                            <option value="Pertamax" {{ old('bbm', $car->bbm) == 'Pertamax' ? 'selected' : '' }}>Pertamax</option>
                            <option value="Solar" {{ old('bbm', $car->bbm) == 'Solar' ? 'selected' : '' }}>Solar</option>
                            <option value="Electric" {{ old('bbm', $car->bbm) == 'Electric' ? 'selected' : '' }}>Electric</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="transmisi" class="font-weight-bold text-muted">Transmisi</label>
                        <select name="transmisi" id="transmisi" class="form-control" required>
                            <option value="manual" {{ old('transmisi', $car->transmisi) == 'manual' ? 'selected' : '' }}>Manual</option>
                            <option value="automatic" {{ old('transmisi', $car->transmisi) == 'automatic' ? 'selected' : '' }}>Automatic</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="tahun" class="font-weight-bold text-muted">Tahun Pembuatan</label>
                        <input type="number" name="tahun" id="tahun" class="form-control" value="{{ old('tahun', $car->tahun) }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="warna" class="font-weight-bold text-muted">Warna Kendaraan</label>
                        <input type="text" name="warna" id="warna" class="form-control" value="{{ old('warna', $car->warna) }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="no_rangka" class="font-weight-bold text-muted">Nomor Rangka</label>
                        <input type="text" name="no_rangka" id="no_rangka" class="form-control" value="{{ old('no_rangka', $car->no_rangka) }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="no_mesin" class="font-weight-bold text-muted">Nomor Mesin</label>
                        <input type="text" name="no_mesin" id="no_mesin" class="form-control" value="{{ old('no_mesin', $car->no_mesin) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="tanggal_pajak" class="font-weight-bold text-muted">Tanggal Jatuh Tempo Pajak STNK</label>
                        <input type="date" name="tanggal_pajak" id="tanggal_pajak" class="form-control" value="{{ old('tanggal_pajak', $car->tanggal_pajak ? $car->tanggal_pajak->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="font-weight-bold text-muted">Status Kendaraan</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="tersedia" {{ old('status', $car->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="disewa" {{ old('status', $car->status) == 'disewa' ? 'selected' : '' }}>Disewa</option>
                            <option value="booking" {{ old('status', $car->status) == 'booking' ? 'selected' : '' }}>Booking</option>
                            <option value="servis" {{ old('status', $car->status) == 'servis' ? 'selected' : '' }}>Servis</option>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="description" class="font-weight-bold text-muted">Deskripsi / Catatan Tambahan</label>
                        <textarea name="description" id="description" class="form-control" rows="2" required>{{ old('description', $car->description) }}</textarea>
                    </div>

                    <!-- Gambar / Galeri -->
                    <div class="col-md-6 mb-3">
                        <label for="image" class="font-weight-bold text-muted">Unggah Foto Cover Utama Baru (Abaikan jika tidak ingin mengubah)</label>
                        <input type="file" name="image" id="image" class="form-control-file mb-2">
                        @if($car->image)
                            <img src="{{ asset('storage/' . $car->image) }}" class="img-fluid rounded border mb-2 d-block" style="width: 150px; height: 100px; object-fit: cover;">
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="images" class="font-weight-bold text-muted">Unggah Tambah Foto Galeri (Bisa dipilih bersamaan)</label>
                        <input type="file" name="images[]" id="images" class="form-control-file mb-2" multiple>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection