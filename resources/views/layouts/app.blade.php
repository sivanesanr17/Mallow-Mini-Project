<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'BlueBus')</title>

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('img/bus.png') }}" type="image/x-icon">

    {{-- Core Styles --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', system-ui, -apple-system, BlinkMacSystemFont,
                'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            font-weight: 400;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 600;
        }

        .navbar-brand {
            font-weight: 700;
        }
    </style>

</head>

<body class="d-flex flex-column min-vh-100">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
        <div class="container-fluid px-4">

            {{-- Brand --}}
            <a class="navbar-brand fw-bold fs-3" href="{{ route('home') }}">
                BlueBus
            </a>

            {{-- Mobile Toggle --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Navigation --}}
            <div class="collapse navbar-collapse" id="navbarNav">

                {{-- Center Links --}}
                <ul class="navbar-nav mx-auto text-center">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                Home
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bookings.my') ? 'active' : '' }}"
                                href="{{ route('bookings.my') }}">
                                My Bookings
                            </a>
                        </li>

                        @can('manage buses')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('buses.*') ? 'active' : '' }}"
                                    href="{{ route('buses.index') }}">
                                    Buses
                                </a>
                            </li>
                        @endcan

                        @can('manage users')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                                    href="{{ route('users.index') }}">
                                    Users
                                </a>
                            </li>
                        @endcan

                        @canany(['manage roles', 'assign roles'])
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}"
                                    href="{{ route('roles.index') }}">
                                    Roles
                                </a>
                            </li>
                        @endcanany

                        @can('view reports')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                                    href="{{ route('reports.index') }}">
                                    Reports
                                </a>
                            </li>
                        @endcan

                        @can('manage bookings')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}"
                                    href="{{ route('bookings.index') }}">
                                    All Bookings
                                </a>
                            </li>
                        @endcan
                    @endauth
                </ul>

                {{-- Right Actions --}}
                <div class="d-flex align-items-center">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-light">Register</a>
                    @else
                        <div class="dropdown">
                            <a class="text-white text-decoration-none dropdown-toggle cursor-pointer user-select-none"
                                data-bs-toggle="dropdown">
                                {{ ucfirst(Auth::user()->first_name) }} {{ ucfirst(Auth::user()->last_name) }}
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.show') }}">
                                        <i class="bi bi-person me-2"></i> Profile
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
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

    {{-- MAIN --}}
    <main class="flex-grow-1 py-4">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-dark text-white pt-5">
        <div class="container">

            <div class="row">
                {{-- Company --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <a href="{{ route('home') }}" class="fs-3 fw-bold text-white text-decoration-none d-block mb-1">
                        BlueBus
                    </a>
                    <p class="text-light">
                        Your trusted platform for seamless and comfortable bus travel experiences across Tamil Nadu.
                    </p>
                </div>

                {{-- Links (Can add extra links based on needs)) --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-2">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a class="text-light text-decoration-none" href="{{ route('home') }}">Home</a></li>
                        <li><a class="text-light text-decoration-none"
                                href="{{ route('locations.index') }}">Locations</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-2">Contact</h5>
                    <p class="mb-1"><i class="bi bi-telephone me-2"></i> +91 12345 67890</p>
                    <p class="mb-1"><i class="bi bi-envelope me-2"></i> info@bluebus.com</p>
                    <p><i class="bi bi-geo-alt me-2"></i> Tamil Nadu, India</p>
                </div>

                {{-- Newsletter --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="mb-2">Subscribe</h5>
                    <form>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Email">
                            <button class="btn btn-primary">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mb-3 border-top border-secondary pt-1 text-center">
                <small>© {{ date('Y') }} BlueBus. All rights reserved.</small>
            </div>
        </div>
    </footer>

    {{-- SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
