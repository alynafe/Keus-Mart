<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'KeuSmart App' }}</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            background-color: #0d6efd;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 8px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #0b5ed7;
        }      
        .sidebar .nav-link {
            transition: all 0.2s ease-in-out;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
            color: #fff !important;
        }
        .sidebar img {
            transition: transform 0.3s;
        }
        .sidebar img:hover {
            transform: scale(1.05);
        }
        .pagination {
            margin-bottom: 0;
        }
        .page-link {
            border-radius: 8px;

        }
        .nav-link {
            transition: all 0.25s ease;
        }
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
            color: #fff !important;
        }
        .nav-link i {
            width: 22px;
        }
        <style>
        /* Warna dasar modal */
        .modal-content {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.15);
        }

        /* Header berwarna sesuai peran */
        .modal-header.bg-warning {
            background-color: #f7c04a !important;
            color: #fff;
        }

        .modal-header.bg-primary {
            background-color: #0d6efd !important;
            color: #fff;
        }

        /* Tombol close putih */
        .btn-close-white {
            filter: invert(1);
        }

        /* Footer rapi dan solid */
        .modal-footer {
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        /* Efek hover tombol */
        .btn-warning:hover {
            background-color: #e0a800 !important;
            color: #fff !important;
        }

        .btn-primary:hover {
            background-color: #0b5ed7 !important;
        }
</style>


        
</style>


        

    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        @php
        $user = session('user');
        $role = $user->role ?? 'guest';
        @endphp

        <!-- Sidebar -->
        <div class="col-md-2 d-flex flex-column align-items-center {{ $role === 'pegawai' ? 'bg-info' : 'bg-primary' }} text-white py-4 shadow-sm" style="min-height: 100vh;">
    <!-- Logo -->
    <div class="text-center mb-4">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid rounded-circle bg-white p-2 shadow-sm" style="width: 70px; height: 70px;">
        <h5 class="mt-2 fw-bold">KeuSmart</h5>
        <span class="badge bg-light text-primary text-capitalize">{{ $role }}</span>
    </div>

    <!-- Menu Sidebar -->
    <nav class="nav flex-column w-100 px-3">
        @if ($role === 'admin')
            <a href="/dashboard" class="nav-link text-white py-2 px-3 rounded {{ request()->is('dashboard') ? 'bg-white text-primary fw-bold' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="/laporan" class="nav-link text-white py-2 px-3 rounded {{ request()->is('laporan') ? 'bg-white text-primary fw-bold' : '' }}">
                <i class="bi bi-graph-up me-2"></i> Laporan
            </a>
            <a href="/hutang-piutang" class="nav-link text-white py-2 px-3 rounded {{ request()->is('hutang-piutang') ? 'bg-white text-primary fw-bold' : '' }}">
                <i class="bi bi-wallet2 me-2"></i> Hutang & Piutang
            </a>
            <a href="/barang" class="nav-link text-white py-2 px-3 rounded {{ request()->is('barang') ? 'bg-white text-primary fw-bold' : '' }}">
                <i class="bi bi-box-seam me-2"></i> Kelola Barang
            </a>
            <a href="/users" class="nav-link text-white py-2 px-3 rounded {{ request()->is('users') ? 'bg-white text-primary fw-bold' : '' }}">
                <i class="bi bi-people me-2"></i> Kelola Pegawai
            </a>

        @elseif ($role === 'pegawai')
            <a href="/pegawai/dashboard" class="nav-link text-white py-2 px-3 rounded {{ request()->is('pegawai/dashboard') ? 'bg-white text-primary fw-bold' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="/pegawai/transaksi" class="nav-link text-white py-2 px-3 rounded {{ request()->is('pegawai/transaksi') ? 'bg-white text-primary fw-bold' : '' }}">
                <i class="bi bi-cash-coin me-2"></i> Input Transaksi
            </a>
            <a href="/pegawai/hutang-piutang" class="nav-link text-white py-2 px-3 rounded {{ request()->is('pegawai/hutang-piutang') ? 'bg-white text-primary fw-bold' : '' }}">
                <i class="bi bi-wallet2 me-2"></i> Hutang & Piutang
            </a>
        @endif
    </nav>

    <!-- Logout -->
    <div class="mt-auto w-100 text-center px-3">
        <a href="/logout" class="btn btn-danger w-100 mb-3">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
        </a>
        <p class="text-white-50 small mb-0">&copy; {{ date('Y') }} KeuSmart</p>
    </div>
</div>



        <!-- Content -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold">{{ $title ?? 'Dashboard' }}</h4>
                <span>👋 Halo, <b>{{ session('user.username') }}</b></span>
            </div>

            <div class="bg-white rounded shadow-sm p-4">
                @yield('content')
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>
</html>
