<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pegawai - KeuSmart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
        }
        .nav-link {
            transition: all 0.2s ease-in-out;
        }
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
            color: #fff !important;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Pegawai -->
        <div class="col-md-2 bg-info text-white sidebar d-flex flex-column align-items-center py-4 shadow-sm">
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid rounded-circle bg-white p-2 shadow-sm" style="width: 70px; height: 70px;">
                <h5 class="mt-2 fw-bold">KeuSmart</h5>
                <span class="badge bg-light text-info">Pegawai</span>
            </div>

            <nav class="nav flex-column w-100 px-3">
                <a href="/pegawai/dashboard" class="nav-link text-white py-2 px-3 rounded {{ request()->is('pegawai/dashboard') ? 'bg-white text-info fw-bold' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a href="/pegawai/barang" class="nav-link text-white py-2 px-3 rounded {{ request()->is('barang') ? 'bg-white text-info fw-bold' : '' }}">
                    <i class="bi bi-box-seam me-2"></i> Stok Barang
                </a>
            </nav>

            <div class="mt-auto w-100 text-center px-3">
                <a href="/logout" class="btn btn-danger w-100 mb-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
                <p class="text-white-50 small mb-0">&copy; {{ date('Y') }} KeuSmart</p>
            </div>
        </div>

        <!-- Konten Pegawai -->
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
