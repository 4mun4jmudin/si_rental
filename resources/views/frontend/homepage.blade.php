@extends('frontend.layout')
@section('body_class', 'theme-dark')

@section('content')
@php
    $globalSetting = \App\Models\Setting::first();
    $cleanPhone = preg_replace('/[^0-9]/', '', $globalSetting->phone ?? '081234567890');
    if (str_starts_with($cleanPhone, '0')) {
        $cleanPhone = '62' . substr($cleanPhone, 1);
    }
@endphp

<!-- RENTALY Premium Styles for Homepage -->
<style>
  /* 1. Hero Section */
  .hero-section {
    @if(isset($banner) && $banner->image)
      background: linear-gradient(135deg, rgba(7, 9, 14, 0.9) 0%, rgba(7, 9, 14, 0.6) 50%, rgba(7, 9, 14, 0.9) 100%), url('{{ asset('storage/'.$banner->image) }}');
    @else
      background: linear-gradient(135deg, rgba(7, 9, 14, 0.9) 0%, rgba(7, 9, 14, 0.6) 50%, rgba(7, 9, 14, 0.9) 100%), url('{{ asset('frontend/images/hero_1_a.jpg') }}');
    @endif
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    padding: 180px 0 140px 0;
    min-height: 90vh;
    display: flex;
    align-items: center;
    position: relative;
  }

  .hero-headline {
    font-size: 54px;
    line-height: 1.15;
    font-weight: 900;
    margin-bottom: 24px;
    letter-spacing: -1px;
    color: var(--text-white);
    font-family: 'Poppins', sans-serif;
  }

  .hero-subheadline {
    font-size: 18px;
    color: var(--text-muted);
    margin-bottom: 40px;
    line-height: 1.6;
    max-width: 500px;
  }

  /* 2. Floating Search Box Widget */
  .search-box-card {
    background: rgba(17, 21, 32, 0.9);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid var(--border-glass);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    margin-top: -65px;
    position: relative;
    z-index: 99;
  }

  .search-label {
    font-size: 12px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: var(--text-muted);
    margin-bottom: 8px;
    display: block;
  }

  .search-select, .search-input {
    background: rgba(255, 255, 255, 0.04) !important;
    border: 1px solid var(--border-glass) !important;
    color: var(--text-white) !important;
    border-radius: 10px !important;
    height: 52px !important;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .search-select:focus, .search-input:focus {
    border-color: var(--primary-gold) !important;
    box-shadow: 0 0 0 3px rgba(246, 194, 62, 0.15) !important;
  }

  .search-select option {
    background-color: var(--bg-dark);
    color: var(--text-white);
  }

  /* 3. Iconic Features Strip (White background) */
  .features-strip-section {
    background-color: #ffffff;
    color: #07090e;
    padding: 80px 0;
  }

  .feature-strip-card {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 10px;
    transition: all 0.3s ease;
  }

  .feature-strip-icon-box {
    background-color: #f7f9fc;
    border: 1px solid rgba(0,0,0,0.05);
    color: #000000;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    flex-shrink: 0;
    transition: all 0.3s ease;
  }

  .feature-strip-card:hover .feature-strip-icon-box {
    background-color: var(--primary-gold);
    color: #000000;
    transform: rotateY(180deg);
  }

  .feature-strip-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 18px;
    margin-bottom: 4px;
    color: #07090e;
  }

  .feature-strip-desc {
    font-size: 13px;
    color: #6c7a8e;
    margin-bottom: 0;
  }

  /* 4. Popular Vehicles Showcase (White background) */
  .vehicles-showcase-section {
    background-color: #ffffff;
    color: #07090e;
    padding: 0 0 100px 0;
  }

  .section-tag-gold {
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--primary-gold);
    margin-bottom: 12px;
    display: block;
  }

  .section-title-dark {
    font-family: 'Poppins', sans-serif;
    font-size: 38px;
    font-weight: 900;
    color: #07090e;
    margin-bottom: 40px;
    letter-spacing: -0.5px;
  }

  /* Category tabs */
  .category-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 45px;
  }

  .category-tab-btn {
    background: transparent;
    border: 1px solid rgba(0,0,0,0.08);
    color: #555555;
    padding: 10px 24px;
    border-radius: 30px;
    font-weight: 700;
    font-size: 14px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
  }

  .category-tab-btn:hover {
    border-color: #000000;
    color: #000000;
  }

  .category-tab-btn.active {
    background-color: var(--primary-gold);
    border-color: var(--primary-gold);
    color: #000000;
    box-shadow: 0 5px 15px rgba(246, 194, 62, 0.3);
  }

  /* Premium Car Cards */
  .car-card-premium {
    background: #ffffff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 5px 25px rgba(0,0,0,0.03);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .car-card-premium:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    border-color: rgba(246, 194, 62, 0.3);
  }

  .car-card-img-container {
    position: relative;
    width: 100%;
    height: 220px;
    background-color: #f7f9fc;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .car-card-img-container img {
    max-width: 90%;
    max-height: 80%;
    object-fit: contain;
    transition: transform 0.5s ease;
  }

  .car-card-premium:hover .car-card-img-container img {
    transform: scale(1.06);
  }

  .availability-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    z-index: 2;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  }

  .badge-available { background-color: #2ec4b6; color: #ffffff; }
  .badge-rented { background-color: #ff3366; color: #ffffff; }
  .badge-booked { background-color: #00b4d8; color: #ffffff; }
  .badge-servicing { background-color: #ffb703; color: #000000; }

  .car-card-body {
    padding: 25px;
  }

  .car-card-title {
    font-family: 'Poppins', sans-serif;
    font-size: 22px;
    font-weight: 800;
    color: #07090e;
    margin-bottom: 12px;
  }

  .car-card-specs {
    border-top: 1px solid rgba(0,0,0,0.05);
    border-bottom: 1px solid rgba(0,0,0,0.05);
    padding: 12px 0;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
  }

  .car-spec-pill {
    font-size: 13px;
    color: #6c7a8e;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .car-spec-pill i {
    color: var(--primary-gold);
    font-size: 14px;
  }

  .car-card-price-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .car-card-price {
    font-size: 22px;
    font-weight: 900;
    color: #07090e;
  }

  .car-card-price-unit {
    font-size: 13px;
    color: #888888;
    font-weight: 500;
  }

  .btn-car-detail {
    background-color: #07090e;
    color: #ffffff !important;
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 13px;
    padding: 10px 22px;
    border-radius: 8px;
    transition: all 0.3s ease;
    text-decoration: none !important;
  }

  .btn-car-detail:hover {
    background-color: var(--primary-gold);
    color: #000000 !important;
    box-shadow: 0 5px 15px rgba(246, 194, 62, 0.3);
  }

  /* 5. Why Choose Us (Dark Theme mix with statistics) */
  .why-choose-section {
    background-color: #f7f9fc;
    color: #07090e;
    padding: 100px 0;
  }

  .stat-badge-dark {
    background: #07090e;
    color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    transition: all 0.3s ease;
  }

  .stat-badge-dark:hover {
    transform: translateY(-5px);
    border: 1px solid rgba(246, 194, 62, 0.2);
  }

  .stat-number {
    font-family: 'Poppins', sans-serif;
    font-size: 32px;
    font-weight: 900;
    color: var(--primary-gold);
    margin-bottom: 5px;
  }

  .stat-label {
    font-size: 12px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: var(--text-muted);
  }

  .why-choose-card-grid {
    background: #ffffff;
    border: 1px solid rgba(0,0,0,0.05);
    padding: 30px;
    border-radius: 16px;
    height: 100%;
    box-shadow: 0 5px 20px rgba(0,0,0,0.02);
    transition: all 0.3s ease;
  }

  .why-choose-card-grid:hover {
    border-color: var(--primary-gold);
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
  }

  .why-choose-card-grid i {
    color: var(--primary-gold);
    font-size: 32px;
    margin-bottom: 20px;
    display: block;
  }

  /* 6. Special Promos (Dark Theme) */
  .promos-section {
    background-color: var(--bg-dark);
    color: var(--text-white);
    padding: 100px 0;
  }

  .promo-card {
    background: linear-gradient(145deg, #111520 0%, #07090e 100%);
    border: 1px solid var(--border-glass);
    border-radius: 20px;
    padding: 35px;
    height: 100%;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.3s ease;
  }

  .promo-card:hover {
    border-color: rgba(246, 194, 62, 0.3);
    transform: scale(1.02);
  }

  .promo-badge-circle {
    position: absolute;
    top: 30px;
    right: 30px;
    background: var(--primary-gold);
    color: #000000;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 800;
    box-shadow: 0 5px 15px rgba(246, 194, 62, 0.4);
  }

  .promo-title-tag {
    font-size: 13px;
    font-weight: 800;
    color: var(--primary-gold);
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 10px;
    display: block;
  }

  .promo-headline {
    font-family: 'Poppins', sans-serif;
    font-size: 28px;
    font-weight: 900;
    color: var(--text-white);
    margin-bottom: 12px;
  }

  .promo-sub {
    font-size: 14px;
    color: var(--text-muted);
    margin-bottom: 25px;
  }

  /* 7. Testimonials (White background) */
  .testimonials-section {
    background-color: #ffffff;
    color: #07090e;
    padding: 100px 0;
  }

  .testimonial-card-premium {
    background: #f7f9fc;
    border: 1px solid rgba(0,0,0,0.04);
    border-radius: 16px;
    padding: 35px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 5px 20px rgba(0,0,0,0.01);
    transition: all 0.3s ease;
  }

  .testimonial-card-premium:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
  }

  .star-rating {
    color: var(--primary-gold);
    font-size: 13px;
    margin-bottom: 20px;
  }

  .testimonial-quote {
    font-size: 15px;
    line-height: 1.6;
    color: #49586f;
    font-style: italic;
    margin-bottom: 30px;
  }

  .client-photo {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 15px;
    border: 2px solid #ffffff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }

  .client-name {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 15px;
    color: #07090e;
    margin-bottom: 2px;
  }

  .client-role {
    font-size: 12px;
    color: #888888;
  }

  /* FAQ Accordion Dark Theme styling in homepage */
  .faq-section {
    background-color: var(--bg-dark);
    color: var(--text-white);
    padding: 100px 0;
  }

  .faq-premium-card {
    background: rgba(17, 21, 32, 0.6) !important;
    border: 1px solid var(--border-glass) !important;
    border-radius: 12px !important;
    margin-bottom: 16px;
    overflow: hidden;
  }

  .faq-btn {
    color: var(--text-white) !important;
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 16px;
    text-decoration: none !important;
    width: 100%;
    text-align: left;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background: transparent;
    border: none;
    outline: none !important;
  }

  .faq-btn:after {
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    content: '\f078';
    font-size: 14px;
    color: var(--primary-gold);
    transition: transform 0.3s ease;
  }

  .faq-btn[aria-expanded="true"]:after {
    transform: rotate(180deg);
  }
</style>

<!-- 1. HERO SECTION -->
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left Column: Headline & Action Buttons -->
      <div class="col-lg-6 pr-lg-5 mb-5 mb-lg-0" data-aos="fade-right">
        <h1 class="hero-headline">
          @if(isset($banner) && $banner->title)
            {{ $banner->title }}
          @else
            Rental Kendaraan<br>
            <span style="color: var(--primary-gold);">Terbaik Untuk</span><br>
            Perjalanan Anda
          @endif
        </h1>
        <p class="hero-subheadline">
          @if(isset($banner) && $banner->subtitle)
            {{ $banner->subtitle }}
          @else
            Tersedia mobil dan motor berbagai pilihan dengan kondisi terbaik dan harga bersahabat.
          @endif
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="#vehicles" class="btn btn-gold px-4 py-3 btn-lg mr-3 shadow"><i class="fas fa-car mr-2"></i> Lihat Kendaraan</a>
          <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20Admin,%20saya%20butuh%20rental%20kendaraan%20cepat." target="_blank" class="btn btn-outline-light px-4 py-3 btn-lg" style="border-width: 2px; font-weight: 700;"><i class="fab fa-whatsapp mr-2"></i> Hubungi Kami</a>
        </div>
      </div>
      
      <!-- Right Column: Premium Car Hero Image (Fortuner-like Front-View) -->
      <div class="col-lg-6 d-none d-lg-block text-center" data-aos="fade-left">
        <!-- We use the pre-loaded premium car mockup image directly -->
        <img src="{{ asset('frontend/images/feature_01.png') }}" class="img-fluid" alt="Premium Black Fortuner" style="max-height: 480px; filter: drop-shadow(0 15px 30px rgba(0,0,0,0.6)); transition: all 0.5s ease;">
      </div>

    </div>
  </div>
</section>

<!-- 2. FLOATING TRIP SEARCH BOX WIDGET -->
<div class="container">
  <div class="search-box-card shadow-lg" data-aos="fade-up" data-aos-delay="100">
    <form class="trip-form" method="GET" action="{{ route('car.index') }}">
      <div class="row align-items-end">
        
        <!-- Field 1: Jenis Kendaraan -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3 mb-lg-0">
          <label class="search-label">Jenis Kendaraan</label>
          <select name="category_id" class="form-control search-select select-wrap">
            <option value="">Pilih Jenis</option>
            @foreach($types as $type)
              <option value="{{ $type->id }}">{{ $type->nama }}</option>
            @endforeach
          </select>
        </div>

        <!-- Field 2: Ambil Tanggal -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3 mb-lg-0">
          <label class="search-label">Tanggal Ambil</label>
          <div class="position-relative">
            <input type="text" name="start_date" class="form-control search-input datepicker" id="cf-3" placeholder="Pilih Tanggal" autocomplete="off">
            <i class="far fa-calendar-alt text-warning position-absolute" style="right: 15px; top: 18px; font-size: 16px;"></i>
          </div>
        </div>

        <!-- Field 3: Kembali Tanggal -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3 mb-lg-0">
          <label class="search-label">Tanggal Kembali</label>
          <div class="position-relative">
            <input type="text" name="end_date" class="form-control search-input datepicker" id="cf-4" placeholder="Pilih Tanggal" autocomplete="off">
            <i class="far fa-calendar-alt text-warning position-absolute" style="right: 15px; top: 18px; font-size: 16px;"></i>
          </div>
        </div>

        <!-- Field 4: Cari Button -->
        <div class="col-lg-3 col-md-6 col-sm-12">
          <button type="submit" class="btn btn-gold btn-block font-weight-bold" style="height: 52px; font-size: 16px;">
            <i class="fas fa-search mr-2"></i> Cari Sekarang
          </button>
        </div>

      </div>
    </form>
  </div>
</div>

<!-- 3. FEATURE STRIP (White Background) -->
<section class="features-strip-section">
  <div class="container">
    <div class="row">
      
      <!-- Feature 1: Unit Terawat -->
      <div class="col-md-6 col-lg-3 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-strip-card">
          <div class="feature-strip-icon-box">
            <i class="fas fa-shield-alt"></i>
          </div>
          <div>
            <h4 class="feature-strip-title">Unit Terawat</h4>
            <p class="feature-strip-desc">Kendaraan selalu dalam kondisi prima</p>
          </div>
        </div>
      </div>

      <!-- Feature 2: Harga Terbaik -->
      <div class="col-md-6 col-lg-3 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-strip-card">
          <div class="feature-strip-icon-box">
            <i class="fas fa-tags"></i>
          </div>
          <div>
            <h4 class="feature-strip-title">Harga Terbaik</h4>
            <p class="feature-strip-desc">Harga kompetitif dan transparan</p>
          </div>
        </div>
      </div>

      <!-- Feature 3: Proses Cepat -->
      <div class="col-md-6 col-lg-3 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-strip-card">
          <div class="feature-strip-icon-box">
            <i class="fas fa-bolt"></i>
          </div>
          <div>
            <h4 class="feature-strip-title">Proses Cepat</h4>
            <p class="feature-strip-desc">Booking mudah dan tanpa ribet</p>
          </div>
        </div>
      </div>

      <!-- Feature 4: Layanan 24 Jam -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="feature-strip-card">
          <div class="feature-strip-icon-box">
            <i class="fas fa-headset"></i>
          </div>
          <div>
            <h4 class="feature-strip-title">Layanan 24 Jam</h4>
            <p class="feature-strip-desc">Siap melayani kebutuhan Anda</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 4. POPULAR VEHICLES GRID WITH CLIENT-SIDE CATEGORY FILTER -->
<section id="vehicles" class="vehicles-showcase-section">
  <div class="container">
    
    <div class="text-center" data-aos="fade-up">
      <span class="section-tag-gold">PILIH KENDARAAN</span>
      <h2 class="section-title-dark">Kendaraan Populer Kami</h2>
    </div>

    <!-- Category Tabs Navigation -->
    <div class="category-tabs justify-content-center" data-aos="fade-up">
      <button class="category-tab-btn active" data-filter="semua">Semua</button>
      @foreach($types as $type)
        <button class="category-tab-btn" data-filter="{{ strtolower($type->nama) }}">{{ $type->nama }}</button>
      @endforeach
    </div>

    <!-- Car cards Showcase grid -->
    <div class="row" id="cars-grid-container">
      @forelse($cars as $car)
      <div class="col-lg-4 col-md-6 mb-4 car-filter-item" data-category="{{ strtolower($car->type->nama ?? '') }}" data-aos="fade-up">
        <div class="car-card-premium shadow-sm">
          
          <!-- Image container -->
          <div class="car-card-img-container">
            <!-- Availability Badge -->
            @if($car->status == 'tersedia')
              <span class="availability-badge badge-available">Tersedia</span>
            @elseif($car->status == 'disewa')
              <span class="availability-badge badge-rented">Disewa</span>
            @elseif($car->status == 'booking')
              <span class="availability-badge badge-booked">Booked</span>
            @else
              <span class="availability-badge badge-servicing">Servis</span>
            @endif
            
            <img src="{{ Storage::url($car->image) }}" alt="{{ $car->nama_mobil }}">
          </div>

          <!-- Card Body info -->
          <div class="car-card-body">
            <h4 class="car-card-title">{{ $car->nama_mobil }}</h4>
            
            <!-- Specs Row -->
            <div class="car-card-specs">
              <span class="car-spec-pill"><i class="fas fa-cog"></i> {{ ucfirst($car->transmisi) }}</span>
              <span class="car-spec-pill"><i class="fas fa-user-friends"></i> {{ $car->penumpang }} Kursi</span>
            </div>

            <!-- Price tag & CTA booking detail -->
            <div class="car-card-price-box">
              <div>
                <span class="car-card-price">Rp {{ number_format($car->price, 0, ',', '.') }}</span>
                <span class="car-card-price-unit">/hari</span>
              </div>
              <a href="{{ route('car.show', $car) }}" class="btn-car-detail">Lihat Detail</a>
            </div>
          </div>

        </div>
      </div>
      @empty
      <div class="col-12 text-center py-5 text-muted">
        <i class="fas fa-car-side fa-3x mb-3 text-warning"></i>
        <h4 class="font-weight-bold text-dark">Data Kendaraan Kosong</h4>
      </div>
      @endforelse
    </div>

  </div>
</section>

<!-- 5. WHY CHOOSE US ("Pelayanan Terbaik Untuk Anda" with Left stats & Right cards grid) -->
<section class="why-choose-section">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left Column: Title, description, and stats blocks -->
      <div class="col-lg-5 mb-5 mb-lg-0 pr-lg-5" data-aos="fade-right">
        <span class="section-tag-gold">KENAPA MEMILIH KAMI?</span>
        <h2 class="section-title-dark mb-4">Pelayanan Terbaik<br>Untuk Anda</h2>
        <p class="text-muted mb-5" style="line-height: 1.7;">
          Kami berkomitmen memberikan pengalaman rental kendaraan yang mudah, aman, dan nyaman untuk setiap perjalanan Anda.
        </p>

        <!-- Stats Boxes grid -->
        <div class="row">
          <div class="col-4">
            <div class="stat-badge-dark">
              <span class="stat-number">1200+</span>
              <span class="stat-label">Pelanggan</span>
            </div>
          </div>
          <div class="col-4">
            <div class="stat-badge-dark">
              <span class="stat-number">850+</span>
              <span class="stat-label">Armada</span>
            </div>
          </div>
          <div class="col-4">
            <div class="stat-badge-dark">
              <span class="stat-number">15+</span>
              <span class="stat-label">Tahun</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: 2x2 grid card boxes -->
      <div class="col-lg-7" data-aos="fade-left">
        <div class="row">
          
          <!-- Card 1: Banyak Pilihan -->
          <div class="col-md-6 mb-4">
            <div class="why-choose-card-grid">
              <i class="fas fa-car-side"></i>
              <h4 class="font-weight-bold mb-3" style="font-size: 18px; font-family: 'Poppins', sans-serif;">Banyak Pilihan</h4>
              <p class="text-muted text-sm mb-0" style="font-size: 13px;">Tersedia banyak pilihan mobil dan motor dari berbagai merk ternama.</p>
            </div>
          </div>

          <!-- Card 2: Kondisi Prima -->
          <div class="col-md-6 mb-4">
            <div class="why-choose-card-grid">
              <i class="fas fa-hand-holding-heart"></i>
              <h4 class="font-weight-bold mb-3" style="font-size: 18px; font-family: 'Poppins', sans-serif;">Kondisi Prima</h4>
              <p class="text-muted text-sm mb-0" style="font-size: 13px;">Kendaraan selalu terawat, wangi, bersih, dan diservis berkala secara rutin.</p>
            </div>
          </div>

          <!-- Card 3: Harga Transparan -->
          <div class="col-md-6 mb-4 mb-md-0">
            <div class="why-choose-card-grid">
              <i class="fas fa-hand-holding-usd"></i>
              <h4 class="font-weight-bold mb-3" style="font-size: 18px; font-family: 'Poppins', sans-serif;">Harga Transparan</h4>
              <p class="text-muted text-sm mb-0" style="font-size: 13px;">Harga sewa jujur sesuai brosur tanpa ada biaya tambahan siluman.</p>
            </div>
          </div>

          <!-- Card 4: Asuransi -->
          <div class="col-md-6">
            <div class="why-choose-card-grid">
              <i class="fas fa-user-shield"></i>
              <h4 class="font-weight-bold mb-3" style="font-size: 18px; font-family: 'Poppins', sans-serif;">Asuransi</h4>
              <p class="text-muted text-sm mb-0" style="font-size: 13px;">Setiap kendaraan sudah terproteksi asuransi demi keamanan perjalanan Anda.</p>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- 6. SPECIAL PROMOS SECTION (Dark Theme) -->
<section id="promos" class="promos-section">
  <div class="container">
    
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="section-tag-gold">PROMO TERBAIK</span>
      <h2 class="font-weight-bold text-white mb-2" style="font-family: 'Poppins', sans-serif; font-size: 38px;">Promo Spesial Untuk Anda</h2>
    </div>

    <div class="row">
      
      <!-- Promo 1: Weekend Deal -->
      <div class="col-md-6 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="100">
        <div class="promo-card">
          <span class="promo-badge-circle">%</span>
          <div>
            <span class="promo-title-tag">Promo Terbatas</span>
            <h3 class="promo-headline">Diskon 20%<br>Weekend Deal</h3>
            <p class="promo-sub">Berlaku untuk semua jenis mobil setiap akhir pekan.</p>
          </div>
          <div>
            <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20Admin,%20saya%20tertarik%20dengan%20Promo%20Diskon%2020%25%20Weekend%20Deal." target="_blank" class="btn btn-gold px-4 py-3 font-weight-bold"><i class="fas fa-calendar-check mr-2"></i> Booking Sekarang</a>
          </div>
        </div>
      </div>

      <!-- Promo 2: Sewa 3 Hari Gratis 1 -->
      <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="promo-card">
          <span class="promo-badge-circle"><i class="fas fa-gift"></i></span>
          <div>
            <span class="promo-title-tag">Promo Populer</span>
            <h3 class="promo-headline">Sewa 3 Hari<br>Gratis 1 Hari</h3>
            <p class="promo-sub">Berlaku untuk semua jenis mobil minimal sewa 3 hari.</p>
          </div>
          <div>
            <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20Admin,%20saya%20tertarik%20dengan%20Promo%20Sewa%203%20Hari%20Gratis%201%20Hari." target="_blank" class="btn btn-gold px-4 py-3 font-weight-bold"><i class="fas fa-calendar-check mr-2"></i> Booking Sekarang</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- 7. TESTIMONIALS SECTION -->
<section class="testimonials-section">
  <div class="container">
    
    <div class="text-center" data-aos="fade-up">
      <span class="section-tag-gold">TESTIMONI PELANGGAN</span>
      <h2 class="section-title-dark">Apa Kata Mereka?</h2>
    </div>

    <div class="row">
      @forelse($testimonials as $testimonial)
      <div class="col-md-4 mb-4" data-aos="fade-up">
        <div class="testimonial-card-premium">
          
          <div>
            <!-- Star Ratings -->
            <div class="star-rating">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </div>
            <p class="testimonial-quote">"{{ $testimonial->pesan }}"</p>
          </div>
          
          <div class="d-flex align-items-center">
            <img src="{{ Storage::url($testimonial->profile) }}" alt="{{ $testimonial->name }}" class="client-photo">
            <div>
              <h5 class="client-name">{{ $testimonial->name }}</h5>
              <span class="client-role">{{ $testimonial->pekerjaan }}</span>
            </div>
          </div>

        </div>
      </div>
      @empty
      <!-- Mockup Fallback Testimonials if DB seeder is not run completely -->
      <div class="col-md-4 mb-4" data-aos="fade-up">
        <div class="testimonial-card-premium">
          <div>
            <div class="star-rating">
              <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <p class="testimonial-quote">"Pelayanan sangat memuaskan, mobil bersih dan wangi, proses cepat dan mudah. Recommended!"</p>
          </div>
          <div class="d-flex align-items-center">
            <div class="client-photo bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 50%;">BS</div>
            <div>
              <h5 class="client-name">Budi Santoso</h5>
              <span class="client-role">Pelanggan</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="fade-up">
        <div class="testimonial-card-premium">
          <div>
            <div class="star-rating">
              <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <p class="testimonial-quote">"Harga terjangkau dan unit kendaraan dalam kondisi prima. Puas banget!"</p>
          </div>
          <div class="d-flex align-items-center">
            <div class="client-photo bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 50%;">DL</div>
            <div>
              <h5 class="client-name">Dewi Lestari</h5>
              <span class="client-role">Pelanggan</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="fade-up">
        <div class="testimonial-card-premium">
          <div>
            <div class="star-rating">
              <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <p class="testimonial-quote">"Sangat membantu perjalanan keluarga kami, sukses terus RENTALY!"</p>
          </div>
          <div class="d-flex align-items-center">
            <div class="client-photo bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 50%;">RP</div>
            <div>
              <h5 class="client-name">Rizky Pratama</h5>
              <span class="client-role">Pelanggan</span>
            </div>
          </div>
        </div>
      </div>
      @endforelse
    </div>

  </div>
</section>

<!-- 8. FAQ ACCORDION SECTION (Dark Theme) -->
<section class="faq-section">
  <div class="container">
    
    <div class="text-center" data-aos="fade-up">
      <span class="section-tag-gold">PERTANYAAN UMUM</span>
      <h2 class="font-weight-bold text-white mb-5" style="font-family: 'Poppins', sans-serif; font-size: 38px;">Pertanyaan Umum (FAQ)</h2>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8" data-aos="fade-up">
        <div class="accordion" id="faqAccordion">
          
          <!-- FAQ 1 -->
          <div class="card faq-premium-card">
            <div class="card-header p-0" id="faqHeadingOne">
              <h2 class="mb-0">
                <button class="faq-btn" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                  Apa saja syarat menyewa mobil lepas kunci?
                </button>
              </h2>
            </div>
            <div id="collapseOne" class="collapse show" aria-labelledby="faqHeadingOne" data-parent="#faqAccordion">
              <div class="card-body text-muted" style="background-color: #07090e; font-size: 14px; line-height: 1.6;">
                Untuk syarat sewa lepas kunci, penyewa wajib melampirkan foto KTP aktif, foto SIM A yang masih berlaku, dan bersedia diverifikasi data KK serta penjamin jika dibutuhkan oleh tim surveyor kami.
              </div>
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="card faq-premium-card">
            <div class="card-header p-0" id="faqHeadingTwo">
              <h2 class="mb-0">
                <button class="faq-btn collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  Bagaimana jika pengembalian kendaraan terlambat?
                </button>
              </h2>
            </div>
            <div id="collapseTwo" class="collapse" aria-labelledby="faqHeadingTwo" data-parent="#faqAccordion">
              <div class="card-body text-muted" style="background-color: #07090e; font-size: 14px; line-height: 1.6;">
                Keterlambatan pengembalian melebihi batas waktu toleransi (biasanya 1 jam) akan dikenakan denda keterlambatan proporsional per hari sesuai harga denda harian yang tertera pada masing-masing armada.
              </div>
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="card faq-premium-card">
            <div class="card-header p-0" id="faqHeadingThree">
              <h2 class="mb-0">
                <button class="faq-btn collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                  Apakah melayani sewa ke luar kota?
                </button>
              </h2>
            </div>
            <div id="collapseThree" class="collapse" aria-labelledby="faqHeadingThree" data-parent="#faqAccordion">
              <div class="card-body text-muted" style="background-color: #07090e; font-size: 14px; line-height: 1.6;">
                Ya, kami melayani perjalanan baik dalam kota maupun luar kota. Untuk perjalanan luar kota disarankan menggunakan metode "Dengan Sopir" agar perjalanan Anda jauh lebih aman dan nyaman.
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
</section>

@endsection

@push('script-alt')
<script>
  $(document).ready(function() {
    // Elegant client-side category filtering
    $('.category-tab-btn').on('click', function() {
      // Toggle active class
      $('.category-tab-btn').removeClass('active');
      $(this).addClass('active');
      
      var filterValue = $(this).attr('data-filter').trim().toLowerCase();
      
      if (filterValue === 'semua') {
        $('.car-filter-item').fadeIn(400);
      } else {
        $('.car-filter-item').each(function() {
          var itemCategory = $(this).attr('data-category').trim().toLowerCase();
          if (itemCategory === filterValue) {
            $(this).fadeIn(400);
          } else {
            $(this).fadeOut(400);
          }
        });
      }
      
      // Trigger waypoints refresh or AOS layout refresh if any
      setTimeout(function() {
        AOS.refresh();
      }, 500);
    });
  });
</script>
@endpush