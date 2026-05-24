@extends('layouts.app')

@section('title', 'Become an Agent')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-user-tie"></i> Apply to Become an Agent</h4>
                </div>
                <div class="card-body">

                    @if($hasApplied)
                        <div class="alert alert-info">
                            <h5><i class="fas fa-clock"></i> Application Pending</h5>
                            <p class="mb-0">Your agent application has already been submitted and is under review. You will be notified by email once a decision is made.</p>
                        </div>
                    @else
                        <p class="text-muted mb-4">
                            Fill in the form below to apply for an agent account. An admin will review your application and notify you of the decision.
                        </p>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('become-agent.apply') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Agency Name <span class="text-danger">*</span></label>
                                <input type="text" name="agency_name" class="form-control"
                                       value="{{ old('agency_name') }}"
                                       placeholder="e.g. Sunrise Realty Group" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Real Estate License Number <span class="text-danger">*</span></label>
                                <input type="text" name="license_number" class="form-control"
                                       value="{{ old('license_number') }}"
                                       placeholder="e.g. LIC-2024-00123" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control"
                                       value="{{ old('phone') }}"
                                       placeholder="e.g. +1-555-0100" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Coverage Areas <span class="text-danger">*</span></label>
                                <input type="text" name="coverage_areas" class="form-control"
                                       value="{{ old('coverage_areas') }}"
                                       placeholder="e.g. Manhattan, Brooklyn, Queens" required>
                                <div class="form-text">List the areas you cover, separated by commas.</div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane"></i> Submit Application
                            </button>
                        </form>
                    @endif

                </div>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('dashboard') }}" class="text-muted">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</div>
@endsection