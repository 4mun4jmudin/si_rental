@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 font-weight-bold"><i class="fas fa-plus-circle text-primary"></i> Tambah Kendaraan Baru</h1>
        <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary btn-sm shadow-sm">Kembali</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <!-- Data Spesifikasi Utama -->
                    <div class="col-md-4 mb-3">
                        <label for="nama_mobil" class="font-weight-bold text-muted">Nama Mobil / Motor</label>
                        <input type="text" name="nama_mobil" id="nama_mobil" class="form-control" placeholder="Contoh: Toyota Avanza" value="{{ old('nama_mobil') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="plat_nomor" class="font-weight-bold text-muted">Plat Nomor</label>
                        <input type="text" name="plat_nomor" id="plat_nomor" class="form-control" placeholder="Contoh: B 1234 CD" value="{{ old('plat_nomor') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="merk" class="font-weight-bold text-muted">Merk</label>
                        <input type="text" name="merk" id="merk" class="form-control" placeholder="Contoh: Toyota" value="{{ old('merk') }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="type_id" class="font-weight-bold text-muted">Kategori Kendaraan</label>
                        <select name="type_id" id="type_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}">{{ $type->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="price" class="font-weight-bold text-muted">Harga Sewa / Hari (Rp)</label>
                        <input type="number" name="price" id="price" class="form-control" placeholder="Contoh: 350000" value="{{ old('price') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="denda_telat" class="font-weight-bold text-muted">Denda Keterlambatan / Hari (Rp)</label>
                        <input type="number" name="denda_telat" id="denda_telat" class="form-control" placeholder="Contoh: 50000" value="{{ old('denda_telat', 50000) }}" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="penumpang" class="font-weight-bold text-muted">Kapasitas Penumpang</label>
                        <input type="number" name="penumpang" id="penumpang" class="form-control" placeholder="Contoh: 7" value="{{ old('penumpang') }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="pintu" class="font-weight-bold text-muted">Jumlah Pintu</label>
                        <input type="number" name="pintu" id="pintu" class="form-control" placeholder="Contoh: 4" value="{{ old('pintu', 4) }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="bbm" class="font-weight-bold text-muted">Bahan Bakar (BBM)</label>
                        <select name="bbm" id="bbm" class="form-control" required>
                            <option value="Pertalite">Pertalite</option>
                            <option value="Pertamax">Pertamax</option>
                            <option value="Solar">Solar</option>
                            <option value="Electric">Electric</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="transmisi" class="font-weight-bold text-muted">Transmisi</label>
                        <select name="transmisi" id="transmisi" class="form-control" required>
                            <option value="manual">Manual</option>
                            <option value="automatic">Automatic</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="tahun" class="font-weight-bold text-muted">Tahun Pembuatan</label>
                        <input type="number" name="tahun" id="tahun" class="form-control" placeholder="Contoh: 2023" value="{{ old('tahun') }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="warna" class="font-weight-bold text-muted">Warna Kendaraan</label>
                        <input type="text" name="warna" id="warna" class="form-control" placeholder="Contoh: Hitam Metalik" value="{{ old('warna') }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="no_rangka" class="font-weight-bold text-muted">Nomor Rangka</label>
                        <input type="text" name="no_rangka" id="no_rangka" class="form-control" placeholder="Nomor Rangka" value="{{ old('no_rangka') }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="no_mesin" class="font-weight-bold text-muted">Nomor Mesin</label>
                        <input type="text" name="no_mesin" id="no_mesin" class="form-control" placeholder="Nomor Mesin" value="{{ old('no_mesin') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="tanggal_pajak" class="font-weight-bold text-muted">Tanggal Jatuh Tempo Pajak STNK</label>
                        <input type="date" name="tanggal_pajak" id="tanggal_pajak" class="form-control" value="{{ old('tanggal_pajak') }}">
                    </div>

                    <div class="col-md-8 mb-3">
                        <label for="description" class="font-weight-bold text-muted">Deskripsi / Catatan Tambahan</label>
                        <textarea name="description" id="description" class="form-control" rows="2" placeholder="Fasilitas AC, charger, audio, dll" required>{{ old('description') }}</textarea>
                    </div>

                    <!-- Gambar / Galeri -->
                    <div class="col-md-6 mb-3">
                        <label for="image" class="font-weight-bold text-muted">Foto Cover Utama</label>
                        <input type="file" name="image" id="image" class="form-control-file" required>
                        <small class="text-muted">Gunakan format JPEG/PNG. Maks 4MB.</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="images" class="font-weight-bold text-muted">Unggah Banyak Foto Galeri (Bisa dipilih bersamaan)</label>
                        <input type="file" name="images[]" id="images" class="form-control-file" multiple>
                        <small class="text-muted">Bisa memilih lebih dari 1 file gambar.</small>
                    </div>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary px-4">Simpan Kendaraan</button>
            </form>
        </div>
    </div>
</div>
@endsection