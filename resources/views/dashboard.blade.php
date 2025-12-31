@extends('layouts.app')

@section('title', 'Dashboard')

@section('styles')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
        padding: 50px 0;
        margin-bottom: 40px;
    }

    .stat-card {
        text-align: center;
        padding: 30px;
        border-radius: 12px;
        background: white;
        border-left: 4px solid var(--primary-color);
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(220, 53, 69, 0.15);
    }

    .stat-card h3 {
        color: var(--primary-color);
        font-weight: 700;
        font-size: 2.5rem;
        margin: 10px 0;
    }

    .stat-card p {
        color: #666;
        margin: 0;
        font-weight: 500;
    }

    .stat-icon {
        font-size: 2.5rem;
        color: var(--primary-color);
        margin-bottom: 10px;
    }

    .quick-action-card {
        text-align: center;
        padding: 35px 25px;
        border-radius: 12px;
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        height: 100%;
    }

    .quick-action-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 25px rgba(220, 53, 69, 0.15);
    }

    .quick-action-icon {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 15px;
    }

    .quick-action-card h5 {
        font-weight: 700;
        color: #2c3e50;
        margin: 15px 0;
    }

    .quick-action-card p {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 20px;
    }

    .recent-item {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
        transition: all 0.3s ease;
    }

    .recent-item:last-child {
        border-bottom: none;
    }

    .recent-item:hover {
        background: #f8f9fa;
        padding-left: 20px;
    }

    .recent-item a {
        color: #2c3e50;
        text-decoration: none;
        font-weight: 600;
    }

    .recent-item a:hover {
        color: var(--primary-color);
    }

    .card-header-custom {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(220, 53, 69, 0.05) 100%);
        border-left: 4px solid var(--primary-color);
        padding: 15px 20px;
        border-radius: 8px 8px 0 0;
    }

    .card-header-custom h5 {
        color: var(--primary-color);
        font-weight: 700;
        margin: 0;
    }
</style>
@endsection

@section('content')
<!-- Dashboard Header -->
<div class="dashboard-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 10px;">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </h1>
                <p style="font-size: 1.1rem; opacity: 0.95; margin: 0;">
                    Welcome to Blood Donation Management System - Monitor your operations at a glance
                </p>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('dashboard') }}" class="btn btn-light" style="margin-right: 10px;">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-light">
                    <i class="bi bi-printer"></i> Print
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="container mb-5">
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-hospital"></i></div>
                <h3>{{ \App\Models\Camp::count() }}</h3>
                <p>Active Camps</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <h3>{{ \App\Models\Donor::count() }}</h3>
                <p>Registered Donors</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-droplet-half"></i></div>
                <h3>{{ \App\Models\Donation::where('status', 'completed')->count() }}</h3>
                <p>Successful Donations</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-cup"></i></div>
                <h3>{{ \App\Models\Donation::where('status', 'completed')->sum('units_donated') }}</h3>
                <p>Units Collected (ml)</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="container mb-5">
    <h3 style="font-weight: 700; color: #2c3e50; margin-bottom: 25px; font-size: 1.5rem;">
        <i class="bi bi-lightning"></i> Quick Actions
    </h3>
    <div class="row g-4">
        <div class="col-lg-4 col-md-6">
            <div class="quick-action-card">
                <div class="quick-action-icon"><i class="bi bi-hospital"></i></div>
                <h5>Create Camp</h5>
                <p>Schedule a new blood donation camp</p>
                <a href="{{ route('camps.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Create Camp
                </a>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="quick-action-card">
                <div class="quick-action-icon"><i class="bi bi-person-plus"></i></div>
                <h5>Register Donor</h5>
                <p>Add a new donor to the system</p>
                <a href="{{ route('donors.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-person-plus"></i> Register Donor
                </a>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="quick-action-card">
                <div class="quick-action-icon"><i class="bi bi-record-circle"></i></div>
                <h5>Record Donation</h5>
                <p>Record a new blood donation</p>
                <a href="{{ route('donations.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-record-circle"></i> Record Donation
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Items Section -->
<div class="container mb-5">
    <div class="row">
        <div class="col-lg-6">
            <div class="card" style="box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-header-custom">
                    <h5><i class="bi bi-calendar-event"></i> Upcoming Camps</h5>
                </div>
                <div class="card-body p-0">
                    @php
                        $upcomingCamps = \App\Models\Camp::where('status', 'upcoming')
                            ->orderBy('start_date')
                            ->limit(5)
                            ->get();
                    @endphp
                    @if($upcomingCamps->count() > 0)
                        @foreach($upcomingCamps as $camp)
                            <div class="recent-item">
                                <a href="{{ route('camps.show', $camp) }}">
                                    {{ $camp->name }}
                                </a>
                                <div style="font-size: 0.85rem; color: #999; margin-top: 5px;">
                                    <i class="bi bi-calendar"></i> {{ $camp->start_date->format('M d, Y') }} | 
                                    <i class="bi bi-geo-alt"></i> {{ $camp->location }}
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div style="padding: 20px; text-align: center; color: #999;">
                            <p style="margin: 0;"><i class="bi bi-inbox" style="font-size: 2rem;"></i></p>
                            <p style="margin: 10px 0 0;">No upcoming camps</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card" style="box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-header-custom">
                    <h5><i class="bi bi-clock-history"></i> Recent Donations</h5>
                </div>
                <div class="card-body p-0">
                    @php
                        $recentDonations = \App\Models\Donation::orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();
                    @endphp
                    @if($recentDonations->count() > 0)
                        @foreach($recentDonations as $donation)
                            <div class="recent-item">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <a href="{{ route('donations.show', $donation) }}">
                                            {{ $donation->donor->full_name }}
                                        </a>
                                        <div style="font-size: 0.85rem; color: #999; margin-top: 5px;">
                                            <span class="badge-blood">{{ $donation->blood_group }}</span>
                                            <span style="margin-left: 10px;">{{ $donation->units_donated }}ml</span>
                                        </div>
                                    </div>
                                    <span class="status-badge status-{{ strtolower($donation->status) }}">
                                        {{ ucfirst($donation->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div style="padding: 20px; text-align: center; color: #999;">
                            <p style="margin: 0;"><i class="bi bi-inbox" style="font-size: 2rem;"></i></p>
                            <p style="margin: 10px 0 0;">No recent donations</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Management Links -->
<div class="container mb-5">
    <h3 style="font-weight: 700; color: #2c3e50; margin-bottom: 25px; font-size: 1.5rem;">
        <i class="bi bi-sliders"></i> Management
    </h3>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card" style="border-top: 3px solid var(--primary-color); box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-body text-center">
                    <i class="bi bi-hospital" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                    <h5 class="mt-3 mb-2">Camp Management</h5>
                    <p class="text-muted mb-3" style="font-size: 0.95rem;">View and manage all blood donation camps</p>
                    <a href="{{ route('camps.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-arrow-right"></i> Manage Camps
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="border-top: 3px solid var(--primary-color); box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-body text-center">
                    <i class="bi bi-people" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                    <h5 class="mt-3 mb-2">Donor Management</h5>
                    <p class="text-muted mb-3" style="font-size: 0.95rem;">Register and manage donor profiles</p>
                    <a href="{{ route('donors.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-arrow-right"></i> Manage Donors
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" style="border-top: 3px solid var(--primary-color); box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div class="card-body text-center">
                    <i class="bi bi-droplet" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                    <h5 class="mt-3 mb-2">Donation Tracking</h5>
                    <p class="text-muted mb-3" style="font-size: 0.95rem;">Track and record blood donations</p>
                    <a href="{{ route('donations.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-arrow-right"></i> Manage Donations
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
