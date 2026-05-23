@extends('frontend.layout')
@section('body_class', 'theme-dark')

@section('content')
<!-- Premium Custom CSS for Vehicle Details & Booking -->
<style>
  /* 1. Detail Hero Section */
  .detail-hero-section {
    background: linear-gradient(135deg, rgba(7, 9, 14, 0.95) 0%, rgba(7, 9, 14, 0.8) 50%, rgba(7, 9, 14, 0.95) 100%), url('{{ asset('frontend/images/hero_1_a.jpg') }}');
    background-size: cover;
    background-position: center;
    padding: 120px 0 60px 0;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,0.05);
  }

  .detail-hero-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 900;
    font-size: 42px;
    letter-spacing: -0.5px;
    color: var(--text-white);
    margin-bottom: 8px;
    text-transform: uppercase;
  }

  .detail-hero-tag {
    font-size: 14px;
    font-weight: 800;
    color: var(--primary-gold);
    letter-spacing: 2px;
    text-transform: uppercase;
  }

  /* 2. Main content area (White background) */
  .detail-main-content {
    background-color: #ffffff;
    color: #07090e;
    padding: 80px 0;
  }

  /* Left Panel: Vehicle Showcase Card */
  .car-specs-card {
    background: #ffffff;
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 16px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.03);
    padding: 30px;
    margin-bottom: 30px;
  }

  .car-detail-img-box {
    background-color: #f7f9fc;
    border-radius: 12px;
    padding: 30px;
    text-align: center;
    margin-bottom: 30px;
    overflow: hidden;
  }

  .car-detail-img-box img {
    max-width: 85%;
    max-height: 250px;
    object-fit: contain;
    filter: drop-shadow(0 10px 20px rgba(0,0,0,0.05));
    transition: transform 0.3s ease;
  }

  .car-detail-img-box:hover img {
    transform: scale(1.04);
  }

  .spec-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin-top: 25px;
  }

  .spec-box-item {
    background: #f7f9fc;
    border: 1px solid rgba(0,0,0,0.03);
    padding: 15px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .spec-box-icon {
    font-size: 20px;
    color: var(--primary-gold);
    flex-shrink: 0;
  }

  .spec-box-label {
    font-size: 11px;
    color: #888888;
    text-transform: uppercase;
    font-weight: 700;
    margin-bottom: 2px;
    display: block;
  }

  .spec-box-value {
    font-size: 14px;
    font-weight: 700;
    color: #07090e;
  }

  .car-description-box {
    margin-top: 30px;
    border-top: 1px solid rgba(0,0,0,0.06);
    padding-top: 25px;
  }

  .description-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 800;
    font-size: 20px;
    color: #07090e;
    margin-bottom: 12px;
  }

  /* Right Panel: Elegant Glassmorphic Booking Form Card */
  .booking-form-card {
    background: #07090e;
    border: 1px solid rgba(255,255,255,0.05);
    border-radius: 16px;
    padding: 35px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    position: sticky;
    top: 100px;
  }

  .booking-card-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 800;
    font-size: 22px;
    color: var(--text-white);
    margin-bottom: 8px;
  }

  .booking-card-sub {
    font-size: 13px;
    color: var(--text-muted);
    margin-bottom: 25px;
    display: block;
  }

  .booking-label {
    font-size: 12px;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: var(--text-muted);
    margin-bottom: 8px;
    display: block;
  }

  .booking-input {
    background: rgba(255, 255, 255, 0.04) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    color: var(--text-white) !important;
    border-radius: 8px !important;
    height: 48px !important;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .booking-input:focus {
    border-color: var(--primary-gold) !important;
    box-shadow: 0 0 0 3px rgba(246, 194, 62, 0.15) !important;
  }

  .price-summary-box {
    background: rgba(255,255,255,0.02);
    border: 1px solid rgba(255,255,255,0.05);
    border-radius: 10px;
    padding: 20px;
    margin: 25px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .summary-label {
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 500;
  }

  .summary-price {
    font-size: 24px;
    font-weight: 900;
    color: var(--primary-gold);
  }
</style>

<!-- Detail Hero Section -->
<div class="detail-hero-section">
  <div class="container">
    <span class="detail-hero-tag" data-aos="fade-up">SEWA ARMADA</span>
    <h1 class="detail-hero-title" data-aos="fade-up" data-aos-delay="100">{{ $car->nama_mobil }}</h1>
  </div>
</div>

<!-- Main Content Area -->
<div class="detail-main-content">
  <div class="container">
    
    <!-- Success/Error alert box -->
    @if(count($errors) > 0)
      <div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm" role="alert" data-aos="fade-up">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h6 class="font-weight-bold"><i class="fas fa-exclamation-triangle mr-2"></i> Mohon Perbaiki Inputan Anda:</h6>
        <ul class="pl-3 mb-0 text-sm">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if(session()->has('message'))
      <div class="alert alert-{{ session()->get('alert-type') }} alert-dismissible fade show mb-4 shadow-sm" role="alert" data-aos="fade-up">
        <strong class="text-sm"><i class="fas fa-check-circle mr-2"></i> {{ session()->get('message') }}</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    @endif

    <div class="row">
      
      <!-- Left Panel: Vehicle Showcase Card -->
      <div class="col-lg-7 mb-5 mb-lg-0" data-aos="fade-right">
        <div class="car-specs-card">
          
          <!-- Image Box -->
          <div class="car-detail-img-box">
            <img src="{{ Storage::url($car->image) }}" alt="{{ $car->nama_mobil }}">
          </div>

          <!-- Title & Specs Grid -->
          <h3 class="font-weight-bold mb-3" style="font-family: 'Poppins', sans-serif; font-size: 24px;">Spesifikasi Lengkap</h3>
          <div class="spec-grid">
            
            <!-- Spec 1: Transmisi -->
            <div class="spec-box-item">
              <div class="spec-box-icon"><i class="fas fa-cog"></i></div>
              <div>
                <span class="spec-box-label">Transmisi</span>
                <span class="spec-box-value">{{ ucfirst($car->transmisi) }}</span>
              </div>
            </div>

            <!-- Spec 2: Penumpang -->
            <div class="spec-box-item">
              <div class="spec-box-icon"><i class="fas fa-user-friends"></i></div>
              <div>
                <span class="spec-box-label">Kapasitas</span>
                <span class="spec-box-value">{{ $car->penumpang }} Kursi</span>
              </div>
            </div>

            <!-- Spec 3: BBM -->
            <div class="spec-box-item">
              <div class="spec-box-icon"><i class="fas fa-gas-pump"></i></div>
              <div>
                <span class="spec-box-label">Bahan Bakar</span>
                <span class="spec-box-value">{{ $car->bbm ?? 'Pertalite/Solar' }}</span>
              </div>
            </div>

            <!-- Spec 4: Pintu -->
            <div class="spec-box-item">
              <div class="spec-box-icon"><i class="fas fa-door-open"></i></div>
              <div>
                <span class="spec-box-label">Jumlah Pintu</span>
                <span class="spec-box-value">{{ $car->pintu }} Pintu</span>
              </div>
            </div>

          </div>

          <!-- Vehicle Description -->
          <div class="car-description-box">
            <h4 class="description-title">Deskripsi Armada</h4>
            <p class="text-muted" style="line-height: 1.7; font-size: 14px;">
              {{ $car->description ?? 'Kendaraan ini dalam kondisi sangat terawat, wangi, bersih, AC super dingin, dan siap digunakan untuk perjalanan dalam kota maupun luar kota secara nyaman.' }}
            </p>
          </div>

        </div>
      </div>

      <!-- Right Panel: Elegant Glassmorphic Booking Form Card -->
      <div class="col-lg-5" data-aos="fade-left">
        <div class="booking-form-card">
          
          <h3 class="booking-card-title">Isi Data Anda</h3>
          <span class="booking-card-sub">Isi data di bawah ini untuk mengajukan pemesanan sewa kendaraan.</span>

          <form action="{{ route('car.store') }}" method="POST">
            @csrf
            <input type="hidden" name="car_id" value="{{ $car->id }}">

            <!-- Input 1: Nama Lengkap -->
            <div class="form-group mb-4">
              <label for="nama" class="booking-label">Nama Lengkap</label>
              <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control booking-input" id="nama" placeholder="Masukkan nama lengkap Anda..." required>
            </div>

            <!-- Input 2: Alamat Lengkap -->
            <div class="form-group mb-4">
              <label for="alamat" class="booking-label">Alamat Lengkap</label>
              <input type="text" name="alamat_lengkap" value="{{ old('alamat_lengkap') }}" class="form-control booking-input" id="alamat" placeholder="Masukkan alamat lengkap..." required>
            </div>

            <!-- Input 3: Nomor Whatsapp -->
            <div class="form-group mb-4">
              <label for="nomer_wa" class="booking-label">Nomor WhatsApp Aktif</label>
              <input type="text" name="nomer_wa" value="{{ old('nomer_wa') }}" class="form-control booking-input" id="nomer_wa" placeholder="Contoh: 08123456789" required>
            </div>

            <!-- Summary Box -->
            <div class="price-summary-box">
              <span class="summary-label">Harga Dasar Sewa:</span>
              <div>
                <span class="summary-price">Rp {{ number_format($car->price, 0, ',', '.') }}</span>
                <span class="summary-label" style="font-size: 11px;">/hari</span>
              </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-gold btn-block font-weight-bold" style="height: 52px; font-size: 16px;">
              <i class="fas fa-calendar-check mr-2"></i> Kirim Pengajuan Sewa
            </button>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection