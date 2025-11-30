<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bagian AK</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #343a40; 
            padding-top: 20px;
            color: white;
        }
        .sidebar a {
            padding: 15px 25px;
            text-decoration: none;
            font-size: 16px;
            color: #d1d1d1;
            display: block;
            transition: 0.3s;
        }
        .sidebar a:hover {
            color: #f1f1f1;
            background-color: #495057;
            padding-left: 30px; 
        }
        .sidebar .menu-header {
            padding: 10px 25px;
            font-size: 12px;
            text-transform: uppercase;
            color: #6c757d;
            font-weight: bold;
            margin-top: 10px;
        }
        .sidebar .brand {
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
            color: #fff;
        }
        .main-content {
            margin-left: 250px; 
            padding: 20px;
        }
        .active-link {
            background-color: #0d6efd;
            color: white !important;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-print"></i> PRATAMA JAYA PRINT
        </div>
        <div class="menu-header">MASTER DATA</div>
        <a href="{{ route('ak.pengguna') }}" class="{{ request()->routeIs('ak.pengguna') ? 'active-link' : '' }}">
            <i class="fas fa-users me-2"></i> Data Pengguna
        </a>
        <a href="{{ route('ak.pelanggan') }}" class="{{ request()->routeIs('ak.pelanggan') ? 'active-link' : '' }}">
            <i class="fas fa-user-tie me-2"></i> Data Pelanggan
        </a>

        <div class="menu-header">TRANSAKSI</div>
        <a href="{{ route('ak.pesanan') }}">
            <i class="fas fa-shopping-cart me-2"></i> Pesanan
        </a>
        <a href="{{ route('ak.hitung') }}">
            <i class="fas fa-calculator me-2"></i> Hitung Harga
        </a>
        <a href="{{ route('ak.pembayaran') }}">
            <i class="fas fa-money-bill-wave me-2"></i> Pembayaran
        </a>

        <div class="menu-header">REPORT</div>
        <a href="{{ route('ak.laporan') }}">
            <i class="fas fa-file-alt me-2"></i> Laporan
        </a>
    </div>

    <div class="main-content">
<nav class="navbar navbar-light bg-white shadow-sm mb-4 rounded">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1 ps-3">Bagian AK (Administrasi)</span>
                <div class="d-flex pe-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>