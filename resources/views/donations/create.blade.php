@extends('layouts.app')

@section('title', 'Record New Donation')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Record Blood Donation</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('donations.store') }}" method="POST">
                        @csrf

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Please ensure the donor is eligible to donate before recording the donation
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="donor_id" class="form-label">Donor *</label>
                                <select class="form-select @error('donor_id') is-invalid @enderror" 
                                        id="donor_id" name="donor_id" required onchange="updateDonorInfo()">
                                    <option value="">Select Donor</option>
                                    @foreach($donors as $donor)
                                        <option value="{{ $donor->id }}" 
                                                data-blood="{{ $donor->blood_group }}"
                                                data-eligible="{{ $donor->isEligibleToDonate() ? 'true' : 'false' }}"
                                                {{ old('donor_id') == $donor->id ? 'selected' : '' }}>
                                            {{ $donor->full_name }} ({{ $donor->blood_group }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('donor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="camp_id" class="form-label">Camp *</label>
                                <select class="form-select @error('camp_id') is-invalid @enderror" 
                                        id="camp_id" name="camp_id" required>
                                    <option value="">Select Camp</option>
                                    @foreach($camps as $camp)
                                        <option value="{{ $camp->id }}" {{ old('camp_id') == $camp->id ? 'selected' : '' }}>
                                            {{ $camp->name }} ({{ $camp->start_date->format('M d, Y') }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('camp_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div id="donorInfoAlert" class="alert alert-warning d-none" role="alert">
                            <i class="bi bi-exclamation-triangle"></i> <span id="donorWarningText"></span>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="donation_date" class="form-label">Donation Date & Time *</label>
                                <input type="datetime-local" class="form-control @error('donation_date') is-invalid @enderror" 
                                       id="donation_date" name="donation_date" value="{{ old('donation_date') }}" required>
                                @error('donation_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="blood_group" class="form-label">Blood Group *</label>
                                <input type="text" class="form-control @error('blood_group') is-invalid @enderror" 
                                       id="blood_group" name="blood_group" value="{{ old('blood_group') }}" readonly>
                                @error('blood_group')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="units_donated" class="form-label">Units Donated (ml) * (Standard: 450ml)</label>
                                <input type="number" class="form-control @error('units_donated') is-invalid @enderror" 
                                       id="units_donated" name="units_donated" value="{{ old('units_donated', 450) }}" min="1" max="500" required>
                                @error('units_donated')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Donation Status *</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="scheduled" {{ old('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="rejected" {{ old('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="collection_staff" class="form-label">Collection Staff Name</label>
                            <input type="text" class="form-control @error('collection_staff') is-invalid @enderror" 
                                   id="collection_staff" name="collection_staff" value="{{ old('collection_staff') }}">
                            @error('collection_staff')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" placeholder="Any additional notes or observations">{{ old('notes') }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Record Donation</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateDonorInfo() {
    const donorSelect = document.getElementById('donor_id');
    const selectedOption = donorSelect.options[donorSelect.selectedIndex];
    const bloodGroup = selectedOption.getAttribute('data-blood');
    const isEligible = selectedOption.getAttribute('data-eligible');
    const alertDiv = document.getElementById('donorInfoAlert');
    const alertText = document.getElementById('donorWarningText');

    // Update blood group field
    document.getElementById('blood_group').value = bloodGroup || '';

    // Show/hide eligibility warning
    if (selectedOption.value === '') {
        alertDiv.classList.add('d-none');
    } else if (isEligible === 'false') {
        alertText.textContent = 'This donor is not currently eligible to donate. Please verify before proceeding.';
        alertDiv.classList.remove('d-none');
    } else {
        alertDiv.classList.add('d-none');
    }
}

// Call on page load if donor is already selected
document.addEventListener('DOMContentLoaded', updateDonorInfo);
</script>
@endsection
