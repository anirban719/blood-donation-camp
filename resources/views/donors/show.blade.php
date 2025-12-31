@extends('layouts.app')

@section('title', $donor->full_name)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h1 class="mb-2">{{ $donor->full_name }}</h1>
                            <p class="text-muted mb-0">{{ $donor->email }}</p>
                        </div>
                        <div class="text-end">
                            <span class="badge-blood">{{ $donor->blood_group }}</span><br>
                            <small class="text-muted">Blood Group</small>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-2"><i class="bi bi-telephone text-danger"></i> <strong>Phone</strong></p>
                            <p class="ms-4"><a href="tel:{{ $donor->phone }}">{{ $donor->phone }}</a></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><i class="bi bi-calendar text-danger"></i> <strong>Age</strong></p>
                            <p class="ms-4">{{ $donor->age }} years old</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-2"><i class="bi bi-person text-danger"></i> <strong>Gender</strong></p>
                            <p class="ms-4">{{ ucfirst($donor->gender) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><i class="bi bi-scale text-danger"></i> <strong>Weight</strong></p>
                            <p class="ms-4">{{ $donor->weight }} kg</p>
                        </div>
                    </div>

                    <hr>

                    <h5 class="mb-3">Address</h5>
                    <p class="ms-4 mb-4">
                        {{ $donor->address }}<br>
                        {{ $donor->city }}, {{ $donor->state }} {{ $donor->postal_code }}
                    </p>

                    @if($donor->medical_history)
                        <hr>
                        <h5 class="mb-3">Medical History</h5>
                        <p class="ms-4">{{ $donor->medical_history }}</p>
                    @endif

                    <hr>
                    <h5 class="mb-3">Donation Status</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stat-card">
                                <p>Total Donations</p>
                                <h3>{{ $totalDonations }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <p>Last Donation</p>
                                <h3>{{ $donor->last_donation_date ? $donor->last_donation_date->format('M d, Y') : 'Never' }}</h3>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <p>Eligible Now</p>
                                <h3>{{ $isEligible ? 'Yes' : 'No' }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Donation History</h5>
                </div>
                <div class="card-body">
                    @if($donor->donations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Camp</th>
                                        <th>Date</th>
                                        <th>Units</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($donor->donations as $donation)
                                        <tr>
                                            <td><a href="{{ route('camps.show', $donation->camp) }}">{{ $donation->camp->name }}</a></td>
                                            <td>{{ $donation->donation_date->format('M d, Y') }}</td>
                                            <td>{{ $donation->units_donated }} ml</td>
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
                    <h5 class="mb-0">Eligibility Info</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Status:</strong><br>
                        @if($donor->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </p>
                    <p class="mb-2">
                        <strong>Consent Given:</strong><br>
                        @if($donor->consent_given)
                            <span class="badge bg-success">Yes</span>
                        @else
                            <span class="badge bg-danger">No</span>
                        @endif
                    </p>
                    <p class="mb-0">
                        <strong>Can Donate Now:</strong><br>
                        @if($isEligible)
                            <span class="badge bg-success">Eligible</span>
                        @else
                            <span class="badge bg-warning">Not Eligible</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('donors.edit', $donor) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil"></i> Edit Donor
                    </a>
                    @if($isEligible)
                        <a href="{{ route('donations.create') }}" class="btn btn-outline-success">
                            <i class="bi bi-plus-circle"></i> Record Donation
                        </a>
                    @endif
                    <form action="{{ route('donors.destroy', $donor) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash"></i> Delete Donor
                        </button>
                    </form>
                    <a href="{{ route('donors.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Donors
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
