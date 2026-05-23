@extends('frontend.layout')
@section('body_class', 'theme-dark')

@section('content')
<!-- Custom Styles matching luxury RENTALY theme -->
<style>
  /* 1. Inner Page Hero */
  .inner-hero-section {
    background: linear-gradient(135deg, rgba(7, 9, 14, 0.95) 0%, rgba(7, 9, 14, 0.8) 50%, rgba(7, 9, 14, 0.95) 100%), url('{{ asset('frontend/images/hero_1_a.jpg') }}');
    background-size: cover;
    background-position: center;
    padding: 100px 0 60px 0;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.05);
  }

  .inner-hero-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 900;
    font-size: 38px;
    letter-spacing: -0.5px;
    color: var(--text-white);
    margin-bottom: 10px;
  }

  .inner-hero-sub {
    font-size: 15px;
    color: var(--text-muted);
    max-width: 600px;
    margin: 0 auto;
  }

  /* 2. Main Showcase Grid (White background) */
  .main-showcase-grid {
    background-color: #ffffff;
    color: #07090e;
    padding: 80px 0;
    min-height: 60vh;
  }

  /* Filter Card widget (Glassmorphic dark card) */
  .filter-box-card {
    background: #07090e;
    border: 1px solid rgba(255,255,255,0.05);
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    margin-bottom: 50px;
  }

  .filter-label {
    font-size: 11px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 1px;
    color: var(--text-muted);
    margin-bottom: 8px;
    display: block;
  }

  .filter-input, .filter-select {
    background: rgba(255, 255, 255, 0.04) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    color: var(--text-white) !important;
    border-radius: 8px !important;
    height: 48px !important;
    font-weight: 600;
  }

  .filter-input::placeholder {
    color: rgba(255,255,255,0.4);
  }

  .filter-select option {
    background-color: #07090e;
    color: white;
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
    margin-bottom: 30px;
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
</style>

<!-- Inner Page Hero Section -->
<div class="inner-hero-section">
  <div class="container">
    <h1 class="inner-hero-title" data-aos="fade-up">Daftar Armada Rental</h1>
    <p class="inner-hero-sub" data-aos="fade-up" data-aos-delay="100">Temukan kendaraan terbaik dengan kondisi prima yang siap menemani perjalanan bisnis atau liburan Anda.</p>
  </div>
</div>

<!-- Main Vehicles Grid Showcase -->
<div class="main-showcase-grid">
  <div class="container">
    
    <!-- Robust Filter Card box -->
    <div class="filter-box-card" data-aos="fade-up">
      <form action="{{ route('car.index') }}" method="GET" class="row align-items-end">
        
        <!-- Search Keyword -->
        <div class="col-md-4 mb-3 mb-md-0">
          <label class="filter-label">Cari Nama Armada</label>
          <input type="text" name="search" class="form-control filter-input" placeholder="Ketik nama mobil..." value="{{ request('search') }}">
        </div>

        <!-- Category Dropdown -->
        <div class="col-md-3 mb-3 mb-md-0">
          <label class="filter-label">Kategori</label>
          <select name="type_id" class="form-control filter-select">
            <option value="">-- Semua Kategori --</option>
            @foreach($types as $type)
              <option value="{{ $type->id }}" {{ request('type_id') == $type->id ? 'selected' : '' }}>{{ $type->nama }}</option>
            @endforeach
          </select>
        </div>

        <!-- Transmission Selector -->
        <div class="col-md-3 mb-3 mb-md-0">
          <label class="filter-label">Transmisi</label>
          <select name="transmisi" class="form-control filter-select">
            <option value="">-- Semua Transmisi --</option>
            <option value="manual" {{ request('transmisi') == 'manual' ? 'selected' : '' }}>Manual</option>
            <option value="automatic" {{ request('transmisi') == 'automatic' ? 'selected' : '' }}>Automatic</option>
          </select>
        </div>

        <!-- Action Button -->
        <div class="col-md-2">
          <button type="submit" class="btn btn-gold btn-block font-weight-bold" style="height: 48px;"><i class="fas fa-filter"></i> Filter</button>
        </div>

      </form>
    </div>

    <!-- Vehicles Showcase grid -->
    <div class="row">
      @forelse($cars as $car)
      <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up">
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
      <div class="col-12 py-5 text-center text-muted" data-aos="fade-up">
        <i class="fas fa-search-minus fa-3x mb-3 text-warning"></i>
        <h4 class="font-weight-bold text-dark">Data Armada Kosong</h4>
        <p>Silakan gunakan kata kunci pencarian atau kategori filter lainnya.</p>
      </div>
      @endforelse
    </div>

  </div>
</div>
@endsection