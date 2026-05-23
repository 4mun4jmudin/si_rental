@extends('layouts.app')

@section('content')
<div class="container-fluid pt-4 pb-5">
    
    <!-- Header Section -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-3">
        <div>
            <h1 class="h3 font-weight-bold mb-1" style="color: var(--text-main);"><i class="fas fa-users text-primary mr-2"></i> Data Pelanggan</h1>
            <p class="text-muted-custom mb-0" style="font-size: 0.9rem;">Kelola informasi customer, riwayat reputasi sewa, dan status blacklist.</p>
        </div>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary font-weight-bold shadow-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Pelanggan
        </a>
    </div>

    <!-- Main Table Card -->
    <div class="card">
        <!-- Filters Area -->
        <div class="card-header border-0 py-4">
            <form action="{{ route('admin.customers.index') }}" method="GET" class="row align-items-end">
                <div class="col-xl-4 col-md-4 col-sm-12 mb-3 mb-md-0">
                    <label class="text-muted-custom font-weight-bold text-xs uppercase" style="letter-spacing: 0.5px;">Cari Pelanggan</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari nama, NIK, atau nomor WhatsApp..." value="{{ request('search') }}">
                </div>
                <div class="col-xl-3 col-md-3 col-sm-6 mb-3 mb-md-0">
                    <label class="text-muted-custom font-weight-bold text-xs uppercase" style="letter-spacing: 0.5px;">Reputasi (Rating)</label>
                    <select name="rating" class="form-control">
                        <option value="">Semua Rating</option>
                        <option value="baik" {{ request('rating') == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="normal" {{ request('rating') == 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="risiko tinggi" {{ request('rating') == 'risiko tinggi' ? 'selected' : '' }}>Risiko Tinggi</option>
                    </select>
                </div>
                <div class="col-xl-3 col-md-3 col-sm-6 mb-3 mb-md-0">
                    <label class="text-muted-custom font-weight-bold text-xs uppercase" style="letter-spacing: 0.5px;">Status Pelanggan</label>
                    <select name="blacklist" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="0" {{ request('blacklist') === '0' ? 'selected' : '' }}>Aktif</option>
                        <option value="1" {{ request('blacklist') === '1' ? 'selected' : '' }}>Blacklist</option>
                    </select>
                </div>
                <div class="col-xl-2 col-md-2 col-sm-12">
                    <button type="submit" class="btn btn-primary btn-block font-weight-bold">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Table Grid -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Profil Pelanggan</th>
                            <th>Nomor Identitas (NIK)</th>
                            <th>No. WhatsApp</th>
                            <th>Riwayat Telat</th>
                            <th>Sewa Selesai</th>
                            <th>Status Akun</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center mr-3 font-weight-bold text-white shadow-sm" 
                                         style="width: 42px; height: 42px; background: linear-gradient(135deg, #0061f2, #6f42c1); font-size: 0.95rem;">
                                        {{ strtoupper(substr($customer->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.customers.show', $customer->id) }}" class="font-weight-bold text-dark-custom" style="font-size: 0.95rem; text-decoration: none;">{{ $customer->name }}</a>
                                        <div class="mt-1">
                                            @if($customer->rating == 'baik')
                                                <span class="badge badge-success" style="font-size: 0.65rem !important;"><i class="fas fa-star mr-1"></i> Baik</span>
                                            @elseif($customer->rating == 'normal')
                                                <span class="badge badge-info" style="font-size: 0.65rem !important;"><i class="fas fa-user mr-1"></i> Normal</span>
                                            @else
                                                <span class="badge badge-danger" style="font-size: 0.65rem !important;"><i class="fas fa-exclamation-triangle mr-1"></i> Risiko Tinggi</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="font-weight-bold" style="font-size: 0.85rem; color: var(--text-main);">{{ $customer->nik }}</td>
                            <td>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customer->phone) }}" target="_blank" class="font-weight-medium text-success text-decoration-none">
                                    <i class="fab fa-whatsapp mr-1"></i> {{ $customer->phone }}
                                </a>
                            </td>
                            <td>
                                <span class="badge badge-warning font-weight-bold">{{ $customer->late_count }} Kali Telat</span>
                            </td>
                            <td>
                                <span class="badge badge-secondary font-weight-bold">{{ $customer->bookings_count ?? 0 }} Kali Sewa</span>
                            </td>
                            <td>
                                @if($customer->is_blacklisted)
                                    <span class="badge badge-danger"><i class="fas fa-ban mr-1"></i> Blacklisted</span>
                                @else
                                    <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-light btn-sm shadow-sm" title="Edit" style="border: 1px solid var(--border-color);">
                                        <i class="fas fa-edit text-info"></i>
                                    </a>
                                    <form action="{{ route('admin.customers.blacklist', $customer->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-light btn-sm shadow-sm" title="{{ $customer->is_blacklisted ? 'Whitelist (Aktifkan)' : 'Blacklist' }}" style="border: 1px solid var(--border-color);">
                                            <i class="fas {{ $customer->is_blacklisted ? 'fa-user-check text-success' : 'fa-user-slash text-warning' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini dari sistem?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm shadow-sm" title="Hapus" style="border: 1px solid var(--border-color);">
                                            <i class="fas fa-trash text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted-custom py-5">
                                <i class="fas fa-users fa-2x mb-3" style="opacity: 0.3;"></i>
                                <p class="mb-0 font-weight-bold">Belum ada pelanggan terdaftar.</p>
                                <p class="text-xs text-muted">Pelanggan baru dapat ditambahkan melalui tombol Tambah Pelanggan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($customers->hasPages())
        <div class="card-footer d-flex justify-content-between align-items-center bg-white py-3 border-0">
            <span class="text-muted-custom font-weight-bold" style="font-size: 0.8rem;">Menampilkan {{ $customers->firstItem() ?? 0 }}-{{ $customers->lastItem() ?? 0 }} dari {{ $customers->total() }} pelanggan</span>
            <div>
                {{ $customers->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
