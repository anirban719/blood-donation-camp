@extends('layouts.app')

@section('title', 'Donation Details')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Donation Record</h3>
                        <span class="status-badge status-{{ strtolower($donation->status) }}">{{ ucfirst($donation->status) }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-2"><strong><i class="bi bi-person"></i> Donor</strong></p>
                            <p class="ms-4">
                                <a href="{{ route('donors.show', $donation->donor) }}">{{ $donation->donor->full_name }}</a><br>
                                <small class="text-muted">{{ $donation->donor->email }}</small>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong><i class="bi bi-hospital"></i> Camp</strong></p>
                            <p class="ms-4">
                                <a href="{{ route('camps.show', $donation->camp) }}">{{ $donation->camp->name }}</a><br>
                                <small class="text-muted">{{ $donation->camp->location }}</small>
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <p class="mb-2"><strong><i class="bi bi-calendar"></i> Donation Date</strong></p>
                            <p class="ms-4">{{ $donation->donation_date->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-2"><strong><i class="bi bi-clock"></i> Time</strong></p>
                            <p class="ms-4">{{ $donation->donation_date->format('g:i A') }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-2"><strong><i class="bi bi-info-circle"></i> Status</strong></p>
                            <p class="ms-4"><span class="status-badge status-{{ strtolower($donation->status) }}">{{ ucfirst($donation->status) }}</span></p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <p class="mb-2"><strong><i class="bi bi-droplet"></i> Blood Group</strong></p>
                            <p class="ms-4"><span class="badge-blood">{{ $donation->blood_group }}</span></p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-2"><strong><i class="bi bi-cup"></i> Units Collected</strong></p>
                            <p class="ms-4">{{ $donation->units_donated }} ml</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-2"><strong><i class="bi bi-person-check"></i> Collection Staff</strong></p>
                            <p class="ms-4">{{ $donation->collection_staff ?? 'Not specified' }}</p>
                        </div>
                    </div>

                    @if($donation->notes)
                        <hr>
                        <p class="mb-2"><strong><i class="bi bi-chat-left-text"></i> Notes</strong></p>
                        <p class="ms-4">{{ $donation->notes }}</p>
                    @endif

                    <hr>

                    <div class="row text-muted small">
                        <div class="col-md-6">
                            <p class="mb-0">Created: {{ $donation->created_at->format('M d, Y g:i A') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-0">Last Updated: {{ $donation->updated_at->format('M d, Y g:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ route('donations.edit', $donation) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil"></i> Edit Donation
                    </a>
                    <a href="{{ route('donors.show', $donation->donor) }}" class="btn btn-outline-info">
                        <i class="bi bi-person"></i> View Donor
                    </a>
                    <a href="{{ route('camps.show', $donation->camp) }}" class="btn btn-outline-info">
                        <i class="bi bi-hospital"></i> View Camp
                    </a>
                    <form action="{{ route('donations.destroy', $donation) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash"></i> Delete Donation
                        </button>
                    </form>
                    <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Donations
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
