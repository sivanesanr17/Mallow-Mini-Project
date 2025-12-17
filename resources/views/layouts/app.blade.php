<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'BlueBus')</title>

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- Optional: Swiper for carousels if needed --}}
    @yield('swiper')
    @if(request()->is('/'))
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    @endif

    @yield('styles')
</head>

<body>
    {{-- Navigation --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
    <div class="container-fluid px-4">
            {{-- Logo --}}
            <a class="navbar-brand fw-bold fs-3" href="{{ url('/') }}">BlueBus</a>
            
            {{-- Mobile Toggle --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Navigation Links --}}
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto text-center">
                    @auth
                        {{-- Home --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                                HOME
                            </a>
                        </li>

                        {{-- My Bookings --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bookings.my') ? 'active' : '' }}" 
                               href="{{ route('bookings.my') }}">
                                MY BOOKINGS
                            </a>
                        </li>

                        {{-- Admin Links --}}
                        @can('manage buses')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('buses.*') ? 'active' : '' }}" 
                                   href="{{ route('buses.index') }}">
                                    BUSES
                                </a>
                            </li>
                        @endcan

                        @can('manage users')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" 
                                   href="{{ route('users.index') }}">
                                    USERS
                                </a>
                            </li>
                        @endcan

                        @canany(['manage roles', 'assign roles'])
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}" 
                                   href="{{ route('roles.index') }}">
                                    ROLES
                                </a>
                            </li>
                        @endcanany

                        @can('view reports')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->is('reports*') ? 'active' : '' }}" href="#">
                                    REPORTS
                                </a>
                            </li>
                        @endcan

                        @can('manage bookings')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}"
                                   href="{{ route('bookings.index') }}">
                                    ALL BOOKINGS
                                </a>
                            </li>
                        @endcan
                    @endauth
                </ul>

                {{-- Right Side Actions --}}
                <div class="d-flex align-items-center">
                    @guest
                        <div class="auth-links">
                            <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-light">Register</a>
                        </div>
                    @else
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" 
                               data-bs-toggle="dropdown">
                                <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center" 
                                     style="width: 36px; height: 36px;">
                                    {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}
                                </div>
                                <span class="ms-2 d-none d-md-inline">
                                    {{ Auth::user()->first_name }}
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.show') }}">
                                        <i class="bi bi-person me-2"></i>Profile
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    {{-- Page Content --}}
    <main class="py-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-dark text-white pt-5">
        <div class="container">
            <div class="row">
                {{-- Company Info --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <a href="{{ url('/') }}" class="text-white text-decoration-none fs-3 fw-bold mb-3 d-block">BlueBus</a>
                    <p class="text-light">
                        Explore the world with ease and excitement through our all-in-one
                        bus travel platform. Your journey begins here where smooth
                        planning meets unforgettable road experiences.
                    </p>
                    <div class="d-flex mt-3">
                        <a href="#" class="text-white me-3 fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white me-3 fs-5"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white me-3 fs-5"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                {{-- Quick Links --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-4">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Buses</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Pickup & Drop Locations</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Branches</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-4">Contact Us</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <a href="#" class="text-light text-decoration-none">
                                <i class="bi bi-telephone me-2"></i> +91 12345 67890
                            </a>
                        </li>
                        <li class="mb-3">
                            <a href="mailto:info@BlueBus" class="text-light text-decoration-none">
                                <i class="bi bi-envelope me-2"></i> info@BlueBus
                            </a>
                        </li>
                        <li class="mb-3">
                            <a href="#" class="text-light text-decoration-none">
                                <i class="bi bi-geo-alt me-2"></i> Tamil Nadu, India
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Newsletter --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-4">Subscribe</h5>
                    <form>
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Enter your email">
                            <button class="btn btn-primary" type="submit">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Copyright --}}
            <div class="border-top border-secondary pt-4 mt-4 text-center text-light">
                <p class="mb-0">Copyright © {{ date('Y') }} Mallow Technologies. All rights reserved.</p>
            </div>
        </div>
    </footer>

    {{-- JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    @if(request()->is('/'))
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @endif
    
    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    
    @yield('scripts')
</body>

</html>