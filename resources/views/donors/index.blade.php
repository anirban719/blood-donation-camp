@extends('layouts.app')

@section('title', 'Registered Donors')

@section('content')
<div class="hero">
    <div class="container">
        <h1>Blood Donors</h1>
        <p>Manage and track registered blood donors</p>
    </div>
</div>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>All Donors</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('donors.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Register Donor
            </a>
        </div>
    </div>

    @if($donors->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Blood Group</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Donations</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donors as $donor)
                        <tr>
                            <td>
                                <strong>{{ $donor->full_name }}</strong><br>
                                <small class="text-muted">{{ $donor->email }}</small>
                            </td>
                            <td>
                                <span class="badge-blood">{{ $donor->blood_group }}</span>
                            </td>
                            <td>{{ $donor->phone }}</td>
                            <td>{{ $donor->city }}</td>
                            <td>
                                <span class="badge bg-info">{{ $donor->getTotalDonationsCount() }}</span>
                            </td>
                            <td>
                                @if($donor->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('donors.show', $donor) }}" class="btn btn-sm btn-outline-primary btn-action">View</a>
                                <a href="{{ route('donors.edit', $donor) }}" class="btn btn-sm btn-outline-secondary btn-action">Edit</a>
                                <form action="{{ route('donors.destroy', $donor) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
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
                {{ $donors->links() }}
            </div>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-info-circle" style="font-size: 2rem;"></i>
            <p class="mt-3 mb-0">No donors registered yet. <a href="{{ route('donors.create') }}">Register one now!</a></p>
        </div>
    @endif
</div>
@endsection
