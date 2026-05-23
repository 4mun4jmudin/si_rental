@extends('frontend.layout')
@section('body_class', 'theme-dark')

@section('content')
<style>
  .contact-hero {
    background: linear-gradient(135deg, rgba(7, 9, 14, 0.9) 0%, rgba(7, 9, 14, 0.7) 100%), url('{{ asset('frontend/images/hero_1_a.jpg') }}');
    background-size: cover;
    background-position: center;
    padding: 150px 0 80px 0;
    text-align: center;
  }
  .contact-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 900;
    font-size: 42px;
    color: var(--text-white);
    margin-bottom: 15px;
  }
  .breadcrumb-custom {
    color: var(--primary-gold);
    font-weight: 600;
  }
  .breadcrumb-custom a {
    color: var(--text-muted);
    text-decoration: none;
    transition: color 0.3s;
  }
  .breadcrumb-custom a:hover {
    color: var(--text-white);
  }
  .contact-section {
    background-color: var(--bg-dark);
    padding: 80px 0;
    color: var(--text-white);
  }
  .contact-form-card {
    background: rgba(17, 21, 32, 0.6);
    border: 1px solid var(--border-glass);
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
  }
  .form-control-dark {
    background: rgba(255, 255, 255, 0.04) !important;
    border: 1px solid var(--border-glass) !important;
    color: var(--text-white) !important;
    border-radius: 8px;
    padding: 15px;
    transition: all 0.3s;
  }
  .form-control-dark:focus {
    border-color: var(--primary-gold) !important;
    box-shadow: 0 0 0 3px rgba(246, 194, 62, 0.15) !important;
  }
  .info-card {
    background: rgba(17, 21, 32, 0.6);
    border: 1px solid var(--border-glass);
    border-radius: 16px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
  }
  .info-card h3 {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    color: var(--text-white);
    margin-bottom: 25px;
    font-size: 24px;
  }
  .info-list li {
    margin-bottom: 20px;
    display: flex;
    align-items: flex-start;
  }
  .info-list i {
    color: var(--primary-gold);
    font-size: 20px;
    margin-right: 15px;
    margin-top: 3px;
  }
  .info-label {
    display: block;
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 5px;
  }
  .info-value {
    color: var(--text-white);
    font-size: 16px;
    font-weight: 500;
  }
</style>

<div class="contact-hero" data-aos="fade-in">
  <div class="container">
    <h1 class="contact-title">Kontak Kami</h1>
    <div class="breadcrumb-custom">
      <a href="{{ url('/') }}">Beranda</a> <span class="mx-2">/</span> <span>Kontak</span>
    </div>
  </div>
</div>

<div class="contact-section" id="contact-section">
  <div class="container">
    <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
      <div class="col-lg-7">
        <h2 class="font-weight-bold" style="font-family: 'Poppins', sans-serif;">Hubungi Kami</h2>
        <p class="text-muted">Saran dan kritik yang membangun sangat kami harapkan untuk meningkatkan kualitas layanan.</p>
        
        @if(count($errors) > 0 )
          <div class="alert alert-danger" style="background: rgba(220, 53, 69, 0.1); border: 1px solid rgba(220, 53, 69, 0.3); color: #ff6b6b; border-radius: 8px;">
            <ul class="text-left mb-0">
              @foreach($errors->all() as $error)
                <li>{{$error}}</li>
              @endforeach
            </ul>
          </div>
        @endif
        
        @if(session()->has('message'))
          <div class="alert alert-{{ session()->get('alert-type') == 'success' ? 'success' : 'info' }}" style="background: rgba(40, 167, 69, 0.1); border: 1px solid rgba(40, 167, 69, 0.3); color: #2ecc71; border-radius: 8px;">
            <strong>{{ session()->get('message') }}</strong>
          </div>
        @endif
      </div>
    </div>

    <div class="row">
      <div class="col-lg-7 mb-5 mb-lg-0" data-aos="fade-right" data-aos-delay="100">
        <div class="contact-form-card">
          <form action="{{ route('contact.store') }}" method="post">
            @csrf 
            <div class="row mb-4">
              <div class="col-md-6 mb-4 mb-md-0">
                <input type="text" class="form-control form-control-dark" name="nama_awal" placeholder="Nama Depan" required />
              </div>
              <div class="col-md-6">
                <input type="text" name="nama_akhir" class="form-control form-control-dark" placeholder="Nama Belakang" required />
              </div>
            </div>

            <div class="row mb-4">
              <div class="col-md-12">
                <input type="email" name="email" class="form-control form-control-dark" placeholder="Alamat Email" required />
              </div>
            </div>

            <div class="row mb-4">
              <div class="col-md-12">
                <textarea name="pesan" id="pesan" class="form-control form-control-dark" placeholder="Tulis pesan atau pertanyaan Anda di sini..." cols="30" rows="6" required></textarea>
              </div>
            </div>
            
            <div class="row">
              <div class="col-md-12">
                <button type="submit" class="btn btn-gold btn-block py-3 font-weight-bold" style="font-size: 16px; border-radius: 8px;">
                  <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-5" data-aos="fade-left" data-aos-delay="200">
        <div class="info-card">
          <h3>Informasi Kontak</h3>
          <ul class="list-unstyled info-list mt-4">
            <li>
              <i class="fas fa-map-marker-alt"></i>
              <div>
                <span class="info-label">Alamat Lengkap</span>
                <span class="info-value">{{ $setting->alamat ?? 'Jl. Raya Perjalanan No. 123, Kota Anda' }}</span>
              </div>
            </li>
            <li>
              <i class="fas fa-phone-alt"></i>
              <div>
                <span class="info-label">Telepon / WhatsApp</span>
                <span class="info-value">{{ $setting->phone ?? '+62 812-3456-7890' }}</span>
              </div>
            </li>
            <li>
              <i class="fas fa-envelope"></i>
              <div>
                <span class="info-label">Email</span>
                <span class="info-value">{{ $setting->email ?? 'info@rentaly.com' }}</span>
              </div>
            </li>
            <li>
              <i class="fas fa-clock"></i>
              <div>
                <span class="info-label">Jam Operasional</span>
                <span class="info-value">Setiap Hari: 08:00 - 22:00</span>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection