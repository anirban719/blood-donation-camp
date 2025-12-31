<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Blood Donation Camp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #dc3545;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --info-color: #0dcaf0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, #c82333 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            transition: all 0.3s ease;
            margin: 0 8px;
            font-weight: 500;
            position: relative;
            padding: 8px 0 !important;
        }

        .nav-link:hover {
            color: white !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: white;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, #c82333 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
            margin-bottom: 40px;
        }

        .hero h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #c82333;
            border-color: #c82333;
        }

        .badge-blood {
            background-color: var(--primary-color);
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            font-weight: 600;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }

        .status-scheduled {
            background-color: #cce5ff;
            color: #004085;
        }

        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-upcoming {
            background-color: #fff3cd;
            color: #856404;
        }

        .stat-card {
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            background: white;
            border-left: 4px solid var(--primary-color);
        }

        .stat-card h3 {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 2rem;
            margin: 10px 0;
        }

        .stat-card p {
            color: #666;
            margin: 0;
        }

        footer {
            background-color: #2c3e50;
            color: white;
            padding: 40px 0;
            margin-top: 60px;
        }

        .table-hover tbody tr:hover {
            background-color: #f5f5f5;
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 10px 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        .btn-action {
            padding: 6px 10px;
            font-size: 0.85rem;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-heart-pulse"></i> Blood Donation
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="background-image: url('data:image/svg+xml,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 30 30%27%3e%3cpath stroke=%27white%27 stroke-linecap=%27round%27 stroke-miterlimit=%2710%27 stroke-width=%272%27 d=%27M4 7h22M4 15h22M4 23h22%27/%3e%3c/svg%3e');"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('camps.index') }}">Camps</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('donors.index') }}">Donors</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('donations.index') }}">Donations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Messages -->
    @if($message = Session::get('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if($message = Session::get('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer style="background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%); color: white; padding: 50px 0 20px; margin-top: 80px;">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4 mb-4">
                    <h5 style="font-weight: 700; margin-bottom: 15px;">
                        <i class="bi bi-heart-pulse" style="color: #dc3545;"></i> Blood Donation System
                    </h5>
                    <p style="opacity: 0.8; line-height: 1.6;">
                        A professional platform dedicated to managing blood donation camps and saving lives through organized blood collection.
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 style="font-weight: 700; margin-bottom: 15px;">Quick Links</h5>
                    <ul style="list-style: none; padding: 0;">
                        <li><a href="{{ route('camps.index') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: color 0.3s;">Camps</a></li>
                        <li><a href="{{ route('donors.index') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: color 0.3s;">Donors</a></li>
                        <li><a href="{{ route('donations.index') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: color 0.3s;">Donations</a></li>
                        <li><a href="{{ route('dashboard') }}" style="color: rgba(255,255,255,0.8); text-decoration: none; transition: color 0.3s;">Dashboard</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 style="font-weight: 700; margin-bottom: 15px;">Contact Info</h5>
                    <p style="opacity: 0.8; margin-bottom: 10px;">
                        <i class="bi bi-envelope" style="color: #dc3545;"></i> 
                        <a href="mailto:info@blooddonation.com" style="color: rgba(255,255,255,0.8); text-decoration: none;">
                            info@blooddonation.com
                        </a>
                    </p>
                    <p style="opacity: 0.8;">
                        <i class="bi bi-telephone" style="color: #dc3545;"></i> 
                        <a href="tel:+18005386282" style="color: rgba(255,255,255,0.8); text-decoration: none;">
                            +1-800-DONATE
                        </a>
                    </p>
                </div>
            </div>
            <hr style="opacity: 0.2; border-color: white;">
            <div style="text-align: center; padding-top: 20px; opacity: 0.7;">
                <p style="margin: 0; font-size: 0.95rem;">
                    &copy; {{ date('Y') }} Blood Donation Management System. All rights reserved. | Built with <i class="bi bi-heart-fill" style="color: #dc3545;"></i> for healthcare
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
