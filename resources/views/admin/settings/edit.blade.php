@extends('layouts.app')

@section('content')
<section class="content pt-4">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-white">
            <h3 class="card-title font-weight-bold text-primary"><i class="fas fa-cog"></i> Pengaturan Website & Branding</h3>
          </div>
          <div class="card-body">
            <form method="post" action="{{ route('admin.settings.update', $setting) }}" enctype="multipart/form-data">
                @csrf 
                @method('put')
                
                <div class="form-group row border-bottom pb-4">
                    <label for="nama_rental" class="col-sm-2 col-form-label font-weight-bold text-muted">Nama Rental</label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" name="nama_rental" value="{{ old('nama_rental', $setting->nama_rental) }}" id="nama_rental" required>
                    </div>
                </div>

                <div class="form-group row border-bottom pb-4">
                    <label for="logo" class="col-sm-2 col-form-label font-weight-bold text-muted">Logo Rental</label>
                    <div class="col-sm-10">
                      <input type="file" class="form-control-file mb-2" name="logo" id="logo">
                      @if($setting->logo)
                        <img src="{{ asset('storage/' . $setting->logo) }}" class="img-thumbnail" style="height: 60px; object-fit: contain;">
                      @endif
                    </div>
                </div>

                <div class="form-group row border-bottom pb-4">
                    <label for="alamat" class="col-sm-2 col-form-label font-weight-bold text-muted">Alamat Kantor</label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" name="alamat" value="{{ old('alamat', $setting->alamat) }}" id="alamat" required>
                    </div>
                </div>

                <div class="form-group row border-bottom pb-4">
                    <label for="email" class="col-sm-2 col-form-label font-weight-bold text-muted">Alamat Email</label>
                    <div class="col-sm-10">
                      <input type="email" class="form-control" name="email" value="{{ old('email', $setting->email) }}" id="email" required>
                    </div>
                </div>

                <div class="form-group row border-bottom pb-4">
                    <label for="phone" class="col-sm-2 col-form-label font-weight-bold text-muted">No WhatsApp Perusahaan</label>
                    <div class="col-sm-10">
                      <input type="text" class="form-control" name="phone" value="{{ old('phone', $setting->phone) }}" id="phone" required>
                    </div>
                </div>

                <div class="form-group row border-bottom pb-4">
                    <label for="footer_description" class="col-sm-2 col-form-label font-weight-bold text-muted">Footer Description</label>
                    <div class="col-sm-10">
                      <textarea name="footer_description" id="footer_description" class="form-control" cols="30" rows="4" required>{{ old('footer_description', $setting->footer_description) }}</textarea>
                    </div>
                </div>

                <div class="form-group row border-bottom pb-4">
                    <label for="tentang_perusahaan" class="col-sm-2 col-form-label font-weight-bold text-muted">Tentang Perusahaan</label>
                    <div class="col-sm-10">
                      <textarea name="tentang_perusahaan" id="tentang_perusahaan" class="form-control" cols="30" rows="4" required>{{ old('tentang_perusahaan', $setting->tentang_perusahaan) }}</textarea>
                    </div>
                </div>

                <div class="form-group row border-bottom pb-4">
                    <label for="sejarah_perusahaan" class="col-sm-2 col-form-label font-weight-bold text-muted">Sejarah Perusahaan</label>
                    <div class="col-sm-10">
                      <textarea name="sejarah_perusahaan" id="sejarah_perusahaan" class="form-control" cols="30" rows="4" required>{{ old('sejarah_perusahaan', $setting->sejarah_perusahaan) }}</textarea>
                    </div>
                </div>

                <div class="form-group row border-bottom pb-4">
                    <label for="facebook" class="col-sm-2 col-form-label font-weight-bold text-muted">Tautan Facebook</label>
                    <div class="col-sm-10">
                      <input type="text" placeholder="https://facebook.com/nama-rental" class="form-control" name="facebook" value="{{ old('facebook', $setting->facebook) }}" id="facebook">
                    </div>
                </div>

                <div class="form-group row border-bottom pb-4">
                    <label for="instagram" class="col-sm-2 col-form-label font-weight-bold text-muted">Tautan Instagram</label>
                    <div class="col-sm-10">
                      <input type="text" placeholder="https://instagram.com/nama-rental" class="form-control" name="instagram" value="{{ old('instagram', $setting->instagram) }}" id="instagram">
                    </div>
                </div>

                <div class="form-group row border-bottom pb-4">
                    <label for="linkedin" class="col-sm-2 col-form-label font-weight-bold text-muted">Tautan Linkedin</label>
                    <div class="col-sm-10">
                      <input type="text" placeholder="https://linkedin.com/in/nama-rental" class="form-control" name="linkedin" value="{{ old('linkedin', $setting->linkedin) }}" id="linkedin">
                    </div>
                </div>

                <div class="form-group row border-bottom pb-4">
                    <label for="twitter" class="col-sm-2 col-form-label font-weight-bold text-muted">Tautan Twitter / X</label>
                    <div class="col-sm-10">
                      <input type="text" placeholder="https://twitter.com/nama-rental" class="form-control" name="twitter" value="{{ old('twitter', $setting->twitter) }}" id="twitter">
                    </div>
                </div>

                <button type="submit" class="btn btn-success px-4 py-2 font-weight-bold"><i class="fas fa-save"></i> Simpan Perubahan Pengaturan</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection