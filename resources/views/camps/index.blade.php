@extends('layouts.app')

@section('title', 'Blood Donation Camps')

@section('content')
<div class="hero">
    <div class="container">
        <h1>Blood Donation Camps</h1>
        <p>Find and participate in upcoming blood donation camps near you</p>
    </div>
</div>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Active Camps</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('camps.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> New Camp
            </a>
        </div>
    </div>

    @if($camps->count() > 0)
        <div class="row">
            @foreach($camps as $camp)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        @if($camp->image_url)
                            <img src="{{ $camp->image_url }}" class="card-img-top" alt="{{ $camp->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-hospital" style="font-size: 3rem; color: #ddd;"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title">{{ $camp->name }}</h5>
                                <span class="badge badge-{{ $camp->status }}">{{ ucfirst($camp->status) }}</span>
                            </div>
                            <p class="card-text text-muted small">{{ Str::limit($camp->description, 100) }}</p>
                            
                            <div class="mb-3">
                                <p class="mb-1"><i class="bi bi-geo-alt"></i> <strong>Location:</strong> {{ $camp->location }}</p>
                                <p class="mb-1"><i class="bi bi-calendar"></i> <strong>Dates:</strong> {{ $camp->start_date->format('M d') }} - {{ $camp->end_date->format('M d, Y') }}</p>
                                <p class="mb-1"><i class="bi bi-clock"></i> <strong>Time:</strong> {{ $camp->start_time }} - {{ $camp->end_time }}</p>
                                <p class="mb-0"><i class="bi bi-person"></i> <strong>Contact:</strong> {{ $camp->contact_person }}</p>
                            </div>

                            <div class="bg-light p-3 rounded mb-3">
                                <div class="row text-center">
                                    <div class="col">
                                        <p class="mb-0"><strong class="text-primary">{{ $camp->getCompletedDonationsCount() }}</strong></p>
                                        <small class="text-muted">Donations</small>
                                    </div>
                                    <div class="col">
                                        <p class="mb-0"><strong class="text-danger">{{ $camp->getTotalUnitsCollected() }} ml</strong></p>
                                        <small class="text-muted">Collected</small>
                                    </div>
                                    <div class="col">
                                        <p class="mb-0"><strong class="text-info">{{ $camp->target_donors }}</strong></p>
                                        <small class="text-muted">Target</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-top">
                            <a href="{{ route('camps.show', $camp) }}" class="btn btn-sm btn-primary">View Details</a>
                            <a href="{{ route('camps.edit', $camp) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('camps.destroy', $camp) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-12">
                {{ $camps->links() }}
            </div>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-info-circle" style="font-size: 2rem;"></i>
            <p class="mt-3 mb-0">No camps found. <a href="{{ route('camps.create') }}">Create one now!</a></p>
        </div>
    @endif
</div>
@endsection
