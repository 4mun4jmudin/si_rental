<!-- Sidebar -->
<div class="sidebar">
    <!-- Sidebar Menu -->
    <nav class="mt-4">
        <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
            
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-home"></i>
                    <p>{{ __('Dashboard') }}</p>
                </a>
            </li>

            <!-- FLEET MANAGEMENT -->
            <li class="nav-header">FLEET MANAGEMENT</li>
            <li class="nav-item">
                <a href="{{ route('admin.cars.index') }}" class="nav-link {{ request()->routeIs('admin.cars.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-car"></i>
                    <p>Kendaraan</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.types.index') }}" class="nav-link {{ request()->routeIs('admin.types.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-tags"></i>
                    <p>Kategori</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-wrench"></i>
                    <p>Servis & Perawatan</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.car_documents.index') }}" class="nav-link {{ request()->routeIs('admin.car_documents.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-file-alt"></i>
                    <p>Dokumen Kendaraan</p>
                </a>
            </li>

            <!-- RENTAL MANAGEMENT -->
            <li class="nav-header">RENTAL MANAGEMENT</li>
            <li class="nav-item">
                <a href="{{ route('admin.bookings.create') }}" class="nav-link {{ request()->routeIs('admin.bookings.create') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-calendar-check"></i>
                    <p>Booking</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->routeIs('admin.bookings.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-exchange-alt"></i>
                    <p>Transaksi Rental</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.returns.index') }}" class="nav-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-undo"></i>
                    <p>Pengembalian</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-wallet"></i>
                    <p>Pembayaran</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-exclamation-circle"></i>
                    <p>Denda</p>
                </a>
            </li>

            <!-- CUSTOMER -->
            <li class="nav-header">CUSTOMER</li>
            <li class="nav-item">
                <a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Pelanggan</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.customers.index', ['blacklist' => 1]) }}" class="nav-link">
                    <i class="nav-icon fas fa-user-slash"></i>
                    <p>Blacklist</p>
                </a>
            </li>

            <!-- FINANCE -->
            <li class="nav-header">FINANCE</li>
            <li class="nav-item">
                <a href="{{ route('admin.payments.index') }}" class="nav-link">
                    <i class="nav-icon fas fa-arrow-down" style="color: var(--success-color);"></i>
                    <p>Pemasukan</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.expenses.index') }}" class="nav-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-arrow-up" style="color: var(--danger-color);"></i>
                    <p>Pengeluaran</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.reports.financial') }}" class="nav-link {{ request()->routeIs('admin.reports.financial') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-chart-line"></i>
                    <p>Laba Rugi</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-money-check-alt"></i>
                    <p>Cashflow</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-chart-pie"></i>
                    <p>ROI Kendaraan</p>
                </a>
            </li>

            <!-- REPORTS -->
            <li class="nav-header">REPORTS</li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-file-invoice"></i>
                    <p>Laporan Rental</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-file-invoice-dollar"></i>
                    <p>Laporan Keuangan</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-clipboard-list"></i>
                    <p>Laporan Kendaraan</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-address-book"></i>
                    <p>Laporan Pelanggan</p>
                </a>
            </li>

            <!-- WEBSITE CMS -->
            <li class="nav-header">WEBSITE CMS</li>
            <li class="nav-item">
                <a href="{{ route('admin.banners.index') }}" class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-image"></i>
                    <p>Banner</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.promos.index') }}" class="nav-link {{ request()->routeIs('admin.promos.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-percentage"></i>
                    <p>Promo</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-pager"></i>
                    <p>Halaman</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-question-circle"></i>
                    <p>FAQ</p>
                </a>
            </li>

            <!-- PENGATURAN -->
            <li class="nav-item mt-4">
                <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-cog"></i>
                    <p>Pengaturan</p>
                </a>
            </li>
        </ul>
    </nav>
    <!-- /.sidebar-menu -->
</div>
<!-- /.sidebar -->