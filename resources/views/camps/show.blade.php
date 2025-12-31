@extends('layouts.app')

@section('title', $camp->name)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            @if($camp->image_url)
                <img src="{{ $camp->image_url }}" class="img-fluid rounded mb-4" alt="{{ $camp->name }}" style="height: 400px; object-fit: cover; width: 100%;">
            @else
                <div class="bg-light rounded mb-4 d-flex align-items-center justify-content-center" style="height: 400px;">
                    <i class="bi bi-hospital" style="font-size: 5rem; color: #ddd;"></i>
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h1 class="mb-0">{{ $camp->name }}</h1>
                        <span class="badge bg-{{ $camp->status === 'completed' ? 'success' : ($camp->status === 'upcoming' ? 'warning' : 'info') }} p-2">
                            {{ ucfirst($camp->status) }}
                        </span>
                    </div>

                    <p class="text-muted mb-4">{{ $camp->description }}</p>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-2"><i class="bi bi-geo-alt text-danger"></i> <strong>Location</strong></p>
                            <p class="ms-4">{{ $camp->location }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><i class="bi bi-calendar text-danger"></i> <strong>Dates</strong></p>
                            <p class="ms-4">{{ $camp->start_date->format('M d, Y') }} to {{ $camp->end_date->format('M d, Y') }}</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-2"><i class="bi bi-clock text-danger"></i> <strong>Operating Hours</strong></p>
                            <p class="ms-4">{{ $camp->start_time }} - {{ $camp->end_time }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><i class="bi bi-person text-danger"></i> <strong>Contact Person</strong></p>
                            <p class="ms-4">{{ $camp->contact_person }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><i class="bi bi-envelope text-danger"></i> <strong>Email</strong></p>
                            <p class="ms-4"><a href="mailto:{{ $camp->contact_email }}">{{ $camp->contact_email }}</a></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><i class="bi bi-telephone text-danger"></i> <strong>Phone</strong></p>
                            <p class="ms-4"><a href="tel:{{ $camp->contact_phone }}">{{ $camp->contact_phone }}</a></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Donations in This Camp</h5>
                </div>
                <div class="card-body">
                    @if($camp->donations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Donor</th>
                                        <th>Blood Group</th>
                                        <th>Units (ml)</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($camp->donations as $donation)
                                        <tr>
                                            <td><a href="{{ route('donors.show', $donation->donor) }}">{{ $donation->donor->full_name }}</a></td>
                                            <td><span class="badge-blood">{{ $donation->blood_group }}</span></td>
                                            <td>{{ $donation->units_donated }}</td>
                                            <td>{{ $donation->donation_date->format('M d, Y') }}</td>
                                            <td><span class="status-badge status-{{ strtolower($donation->status) }}">{{ ucfirst($donation->status) }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No donations recorded yet.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="stat-card mb-3">
                        <p>Donations Completed</p>
                        <h3>{{ $completedDonations }}</h3>
                    </div>
                    <div class="stat-card mb-3">
                        <p>Blood Collected</p>
                        <h3>{{ $totalUnits }} ml</h3>
                    </div>
                    <div class="stat-card">
                        <p>Target Donors</p>
                        <h3>{{ $camp->target_donors }}</h3>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('camps.edit', $camp) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil"></i> Edit Camp
                    </a>
                    <a href="{{ route('donations.create') }}" class="btn btn-outline-success">
                        <i class="bi bi-plus-circle"></i> Record Donation
                    </a>
                    <form action="{{ route('camps.destroy', $camp) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash"></i> Delete Camp
                        </button>
                    </form>
                    <a href="{{ route('camps.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Camps
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
