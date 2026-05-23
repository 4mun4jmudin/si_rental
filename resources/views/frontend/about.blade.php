@extends('frontend.layout')
@section('body_class', 'theme-dark')

@section('content')
<style>
  .about-hero {
    background: linear-gradient(135deg, rgba(7, 9, 14, 0.9) 0%, rgba(7, 9, 14, 0.7) 100%), url('{{ asset('frontend/images/hero_1_a.jpg') }}');
    background-size: cover;
    background-position: center;
    padding: 150px 0 80px 0;
    text-align: center;
  }
  .about-title {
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
  
  .section-dark {
    background-color: var(--bg-dark);
    color: var(--text-white);
    padding: 80px 0;
  }
  .section-glass {
    background-color: rgba(17, 21, 32, 0.9);
    color: var(--text-white);
    padding: 80px 0;
    border-top: 1px solid var(--border-glass);
    border-bottom: 1px solid var(--border-glass);
  }
  
  .text-gold {
    color: var(--primary-gold);
  }
  .font-poppins {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
  }
  
  .team-card {
    background: rgba(17, 21, 32, 0.6);
    border: 1px solid var(--border-glass);
    border-radius: 16px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s ease;
    height: 100%;
  }
  .team-card:hover {
    transform: translateY(-5px);
    border-color: var(--primary-gold);
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
  }
  .team-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--primary-gold);
    margin-bottom: 20px;
    padding: 3px;
  }
  .team-name {
    font-family: 'Poppins', sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: var(--text-white);
    margin-bottom: 5px;
  }
  .team-role {
    font-size: 13px;
    color: var(--primary-gold);
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
    margin-bottom: 15px;
    display: block;
  }
  .team-bio {
    font-size: 14px;
    color: var(--text-muted);
    line-height: 1.6;
  }
  
  .img-premium {
    border-radius: 16px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.5);
    border: 1px solid rgba(255,255,255,0.1);
  }
</style>

<div class="about-hero" data-aos="fade-in">
  <div class="container">
    <h1 class="about-title">Tentang Kami</h1>
    <div class="breadcrumb-custom">
      <a href="{{ url('/') }}">Beranda</a> <span class="mx-2">/</span> <span>Tentang Kami</span>
    </div>
  </div>
</div>

<div class="section-dark">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-5 mb-lg-0 order-lg-2" data-aos="fade-left">
        <img src="{{ asset('frontend/images/hero_2.jpg') }}" alt="Perusahaan Kami" class="img-fluid img-premium">
      </div>
      <div class="col-lg-5 mr-auto order-lg-1" data-aos="fade-right">
        <span class="text-gold font-weight-bold" style="letter-spacing: 2px; text-transform: uppercase; font-size: 12px;">PERUSAHAAN KAMI</span>
        <h2 class="font-poppins mb-4 mt-2" style="font-size: 36px;">Rental Kendaraan Premium</h2>
        <p class="text-muted" style="line-height: 1.8;">{{ $setting->tentang_perusahaan }}</p>
      </div>
    </div>
  </div>
</div>

<div class="section-glass">
  <div class="container">
    <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
      <div class="col-md-6">
        <span class="text-gold font-weight-bold" style="letter-spacing: 2px; text-transform: uppercase; font-size: 12px;">TIM PROFESIONAL KAMI</span>
        <h2 class="font-poppins mb-4 mt-2" style="font-size: 36px;">Berkenalan dengan Tim Kami</h2>
      </div>
    </div>
    <div class="row justify-content-center">
      @forelse($teams as $team)
        <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
          <div class="team-card">
            <img src="{{ Storage::url($team->photo) }}" alt="{{ $team->nama }}" class="team-img">
            <h3 class="team-name">{{ $team->nama }}</h3>
            <span class="team-role">{{ $team->jabatan }}</span>
            <p class="team-bio">{{ $team->bio }}</p>
          </div>
        </div>
      @empty
        <div class="col-12 text-center text-muted">
          <p>Data tim belum tersedia.</p>
        </div>
      @endforelse
    </div>
  </div>
</div>

<div class="section-dark">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
        <img src="{{ asset('frontend/images/hero_1.jpg') }}" alt="Sejarah Kami" class="img-fluid img-premium">
      </div>
      <div class="col-lg-5 ml-auto" data-aos="fade-left">
        <span class="text-gold font-weight-bold" style="letter-spacing: 2px; text-transform: uppercase; font-size: 12px;">PERJALANAN KAMI</span>
        <h2 class="font-poppins mb-4 mt-2" style="font-size: 36px;">Sejarah Perusahaan</h2>
        <p class="text-muted" style="line-height: 1.8;">{{ $setting->sejarah_perusahaan }}</p>
      </div>
    </div>
  </div>
</div>
@endsection