@extends('layouts.app')

@section('title', 'Home - Blood Donation Management')

@section('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 50%, #b51c30 100%);
        color: white;
        padding: 100px 0 80px 0;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    .hero-section::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: 5%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite reverse;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
    }

    .hero-content h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .hero-content p {
        font-size: 1.3rem;
        opacity: 0.95;
        margin-bottom: 40px;
        font-weight: 300;
    }

    .hero-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .hero-buttons .btn {
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .hero-buttons .btn-light {
        background: white;
        color: #dc3545;
        border: none;
    }

    .hero-buttons .btn-light:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        background: #f8f9fa;
    }

    .hero-buttons .btn-outline-light {
        border: 2px solid white;
        color: white;
    }

    .hero-buttons .btn-outline-light:hover {
        background: white;
        color: #dc3545;
        transform: translateY(-3px);
    }

    .features-section {
        padding: 80px 0;
        background: #f8f9fa;
    }

    .feature-card {
        height: 100%;
        text-align: center;
        padding: 40px 30px;
        border-radius: 15px;
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(220, 53, 69, 0.15);
    }

    .feature-icon {
        font-size: 3.5rem;
        color: #dc3545;
        margin-bottom: 20px;
        display: inline-block;
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(220, 53, 69, 0.05) 100%);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .feature-card h5 {
        font-weight: 700;
        font-size: 1.3rem;
        margin: 20px 0;
        color: #2c3e50;
    }

    .feature-card p {
        color: #666;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .feature-card .btn {
        margin-top: auto;
    }

    .stats-section {
        padding: 60px 0;
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
    }

    .stat-box {
        text-align: center;
        padding: 30px;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        display: block;
    }

    .stat-label {
        font-size: 1rem;
        opacity: 0.9;
    }

    .about-section {
        padding: 80px 0;
    }

    .about-card {
        background: white;
        border-radius: 15px;
        padding: 50px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .about-card h2 {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 30px;
        font-size: 2rem;
    }

    .about-card p {
        color: #555;
        line-height: 1.8;
        margin-bottom: 20px;
        font-size: 1.05rem;
    }

    .feature-list {
        list-style: none;
        padding: 0;
    }

    .feature-list li {
        padding: 12px 0;
        padding-left: 35px;
        position: relative;
        color: #555;
        font-size: 1rem;
    }

    .feature-list li::before {
        content: '✓';
        position: absolute;
        left: 0;
        font-weight: 700;
        color: #dc3545;
        font-size: 1.2rem;
    }

    .cta-section {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
        padding: 60px 0;
        text-align: center;
        border-radius: 15px;
        margin: 60px 0;
    }

    .cta-section h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .cta-section p {
        font-size: 1.1rem;
        margin-bottom: 30px;
        opacity: 0.95;
    }

    .cta-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .cta-buttons .btn {
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 8px;
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1><i class="bi bi-heart-pulse"></i> Blood Donation Management System</h1>
            <p>Save Lives Through Organized Blood Donation Camps</p>
            <div class="hero-buttons">
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('camps.index') }}" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-hospital"></i> View Camps
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-box">
                    <span class="stat-number">{{ \App\Models\Camp::count() }}</span>
                    <span class="stat-label">Active Camps</span>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-box">
                    <span class="stat-number">{{ \App\Models\Donor::count() }}</span>
                    <span class="stat-label">Registered Donors</span>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-box">
                    <span class="stat-number">{{ \App\Models\Donation::where('status', 'completed')->count() }}</span>
                    <span class="stat-label">Successful Donations</span>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-box">
                    <span class="stat-number">{{ \App\Models\Donation::where('status', 'completed')->sum('units_donated') }}</span>
                    <span class="stat-label">Units Collected (ml)</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="features-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="font-size: 2.5rem; font-weight: 700; color: #2c3e50; margin-bottom: 20px;">
                Core Features
            </h2>
            <p style="font-size: 1.1rem; color: #666; max-width: 600px; margin: 0 auto;">
                Comprehensive tools designed to streamline blood donation management
            </p>
        </div>

        <div class="row g-4">
            <!-- Camp Management -->
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-hospital"></i>
                    </div>
                    <h5>Camp Management</h5>
                    <p>Create, schedule, and manage blood donation camps with comprehensive tracking and statistics.</p>
                    <a href="{{ route('camps.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-arrow-right"></i> View Camps
                    </a>
                </div>
            </div>

            <!-- Donor Management -->
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h5>Donor Registry</h5>
                    <p>Register and maintain detailed donor profiles with medical history and eligibility tracking.</p>
                    <a href="{{ route('donors.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-arrow-right"></i> View Donors
                    </a>
                </div>
            </div>

            <!-- Donation Tracking -->
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-droplet"></i>
                    </div>
                    <h5>Donation Tracking</h5>
                    <p>Record and monitor donations with automatic eligibility verification and history tracking.</p>
                    <a href="{{ route('donations.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-arrow-right"></i> View Donations
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container mt-5 mb-5">
    <div class="cta-section">
        <h3>Ready to Get Started?</h3>
        <p>Choose what you'd like to do next</p>
        <div class="cta-buttons">
            <a href="{{ route('camps.create') }}" class="btn btn-light">
                <i class="bi bi-plus-circle"></i> Create Camp
            </a>
            <a href="{{ route('donors.create') }}" class="btn btn-light">
                <i class="bi bi-person-plus"></i> Register Donor
            </a>
            <a href="{{ route('donations.create') }}" class="btn btn-light">
                <i class="bi bi-record-circle"></i> Record Donation
            </a>
        </div>
    </div>
</div>

<!-- About Section -->
<div class="about-section" style="background: #f8f9fa;">
    <div class="container">
        <div class="about-card">
            <h2><i class="bi bi-info-circle"></i> About This System</h2>
            
            <p>
                The Blood Donation Management System is a professional, comprehensive solution designed to streamline blood donation camp operations and donor management. Built with modern technology and user-friendly design, this system helps organizations save lives through organized blood collection.
            </p>

            <div class="row mt-4 mb-4">
                <div class="col-md-6">
                    <h5 style="color: #dc3545; font-weight: 700; margin-bottom: 15px;">Key Features</h5>
                    <ul class="feature-list">
                        <li>Schedule and manage multiple blood donation camps</li>
                        <li>Comprehensive donor registration and tracking</li>
                        <li>Automatic eligibility verification</li>
                        <li>Real-time donation statistics</li>
                        <li>Medical history and blood group management</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 style="color: #dc3545; font-weight: 700; margin-bottom: 15px;">Donor Requirements</h5>
                    <ul class="feature-list">
                        <li>Age: 18-65 years old</li>
                        <li>Minimum weight: 45 kg</li>
                        <li>Male donors: 56 days between donations</li>
                        <li>Female donors: 84 days between donations</li>
                        <li>Valid health and consent status</li>
                    </ul>
                </div>
            </div>

            <div style="background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(220, 53, 69, 0.05) 100%); padding: 20px; border-radius: 10px; border-left: 4px solid #dc3545;">
                <p style="margin: 0; color: #555;">
                    <strong>🎯 Mission:</strong> To facilitate safe and efficient blood donation management, ensuring a continuous supply of safe blood for patients in need.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
