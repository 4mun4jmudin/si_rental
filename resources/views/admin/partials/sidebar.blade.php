<div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
            {{-- Kalau ada foto user, bisa dipasang disini --}}
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
            <a href="{{ route('admin.profile.show') }}" class="d-block">{{ Auth::user()->name }}</a>
        </div>
    </div>

    <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
            data-accordion="false">
            
            {{-- MENU DASHBOARD (UPDATED) --}}
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <p>
                        {{ __('Dashboard') }}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
                    <i class="nav-icon fa fa-address-book"></i>
                    <p>
                        {{ __('Users') }}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.types.index') }}" class="nav-link {{ request()->routeIs('admin.types.index') ? 'active' : '' }}">
                    <i class="nav-icon fa fa-inbox"></i>
                    <p>
                        {{ __('Kategori') }}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.cars.index') }}" class="nav-link {{ request()->routeIs('admin.cars.index') ? 'active' : '' }}">
                    <i class="nav-icon fa fa-car"></i>
                    <p>
                        {{ __('Mobil') }}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->routeIs('admin.bookings.index') ? 'active' : '' }}">
                    <i class="nav-icon fa fa-credit-card"></i>
                    <p>
                        {{ __('Booking') }}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.testimonials.index') }}" class="nav-link {{ request()->routeIs('admin.testimonials.index') ? 'active' : '' }}">
                    <i class="nav-icon fa fa-quote-left"></i>
                    <p>
                        {{ __('Testimonial') }}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.blogs.index') }}" class="nav-link {{ request()->routeIs('admin.blogs.index') ? 'active' : '' }}">
                    <i class="nav-icon fa fa-rss"></i>
                    <p>
                        {{ __('Blog') }}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.teams.index') }}" class="nav-link {{ request()->routeIs('admin.teams.index') ? 'active' : '' }}">
                    <i class="nav-icon fa fa-users"></i>
                    <p>
                        {{ __('Team') }}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}">
                    <i class="nav-icon fa fa-cog"></i>
                    <p>
                        {{ __('Setting') }}
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.contacts.index') }}" class="nav-link {{ request()->routeIs('admin.contacts.index') ? 'active' : '' }}">
                    <i class="nav-icon fa fa-comments"></i>
                    <p>
                        {{ __('Pesan') }}
                    </p>
                </a>
            </li>
        </ul>
    </nav>
    </div>