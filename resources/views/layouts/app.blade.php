<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aplikasi Pemesanan Makanan')</title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
            padding: 0.8rem 0;
        }
        .navbar-brand {
            font-weight: 700;
            color: #ff6b6b !important;
            font-size: 1.5rem;
        }
        .nav-link {
            color: #555;
            font-weight: 500;
            margin-left: 15px;
            transition: color 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            color: #ff6b6b;
        }
        .btn-primary {
            background-color: #ff6b6b;
            border-color: #ff6b6b;
            border-radius: 50rem;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background-color: #ee5253;
            border-color: #ee5253;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3);
        }
        .btn-secondary, .btn-success, .btn-danger, .btn-warning {
            border-radius: 50rem;
            padding: 10px 20px;
            font-weight: 500;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            background-color: #fff;
        }
        .form-control:focus, .form-select:focus {
            border-color: #ff6b6b;
            box-shadow: 0 0 0 0.25rem rgba(255, 107, 107, 0.15);
        }
        .table-hover tbody tr:hover {
            background-color: rgba(255, 107, 107, 0.05);
        }
        .badge {
            font-weight: 500;
            padding: 0.5em 0.8em;
        }
        
        /* Modern Table Styles */
        .table-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            overflow: hidden;
            background-color: #fff;
        }
        .table-modern {
            margin-bottom: 0;
            width: 100%;
        }
        .table-modern thead th {
            background-color: #f8f9fa;
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #edf2f7;
            border-top: none;
        }
        .table-modern tbody td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid #edf2f7;
            color: #333;
            font-size: 0.9rem;
        }
        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }
        .table-modern tbody tr:hover {
            background-color: rgba(255, 107, 107, 0.03);
        }
        
        /* Animation */
        .fade-in {
            animation: fadeIn 0.6s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}"><i class="bi bi-cash-stack me-2"></i>Qashier</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    @auth
                    {{-- Menu untuk Admin --}}
                    @if(Auth::user()->role == 'admin')
                        <li class="nav-item"><a class="nav-link {{ request()->is('home*') ? 'active' : '' }}" href="{{ url('/home') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('categories*') ? 'active' : '' }}" href="{{ url('/categories') }}">Kategori</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('menus*') ? 'active' : '' }}" href="{{ url('/menus') }}">Menu</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('orders*') ? 'active' : '' }}" href="{{ url('/orders') }}">Pesanan</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('reports*') ? 'active' : '' }}" href="{{ url('/reports') }}">Laporan</a></li>

                    {{-- Menu untuk Kasir --}}
                    @elseif(Auth::user()->role == 'cashier')
                        <li class="nav-item"><a class="nav-link {{ request()->is('home*') ? 'active' : '' }}" href="{{ url('/home') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('orders*') ? 'active' : '' }}" href="{{ url('/orders') }}">Pesanan</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('reports*') ? 'active' : '' }}" href="{{ url('/reports') }}">Laporan</a></li>

                    {{-- Menu untuk Customer --}}
                    @elseif(Auth::user()->role == 'customer')
                        <li class="nav-item"><a class="nav-link {{ request()->is('shop*') ? 'active' : '' }}" href="{{ route('shop.index') }}">Pesan Online</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('orders*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Pesanan Saya</a></li>
                    @endif
                    
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name ?? 'Akun' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5 fade-in">
        @yield('content')
    </div>

    <footer class="py-4 mt-auto" style="background:transparent;">
        <div class="container text-center">
            <small>&copy; {{ date('Y') }} Qashier | Developed By ~imr</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>