@extends('layouts.app')

@section('title', 'All Donations')

@section('content')
<div class="hero">
    <div class="container">
        <h1>Blood Donations</h1>
        <p>Track and manage all blood donation records</p>
    </div>
</div>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>All Donations</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('donations.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Record Donation
            </a>
        </div>
    </div>

    @if($donations->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Donor</th>
                        <th>Camp</th>
                        <th>Date</th>
                        <th>Blood Group</th>
                        <th>Units (ml)</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donations as $donation)
                        <tr>
                            <td>
                                <a href="{{ route('donors.show', $donation->donor) }}">{{ $donation->donor->full_name }}</a>
                            </td>
                            <td>
                                <a href="{{ route('camps.show', $donation->camp) }}">{{ $donation->camp->name }}</a>
                            </td>
                            <td>{{ $donation->donation_date->format('M d, Y') }}</td>
                            <td>
                                <span class="badge-blood">{{ $donation->blood_group }}</span>
                            </td>
                            <td>{{ $donation->units_donated }}</td>
                            <td>
                                <span class="status-badge status-{{ strtolower($donation->status) }}">{{ ucfirst($donation->status) }}</span>
                            </td>
                            <td>
                                <a href="{{ route('donations.show', $donation) }}" class="btn btn-sm btn-outline-primary btn-action">View</a>
                                <a href="{{ route('donations.edit', $donation) }}" class="btn btn-sm btn-outline-secondary btn-action">Edit</a>
                                <form action="{{ route('donations.destroy', $donation) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-action">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-12">
                {{ $donations->links() }}
            </div>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-info-circle" style="font-size: 2rem;"></i>
            <p class="mt-3 mb-0">No donations recorded yet. <a href="{{ route('donations.create') }}">Record one now!</a></p>
        </div>
    @endif
</div>
@endsection
