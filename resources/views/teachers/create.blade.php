@extends('layouts.app')

@section('title', 'Add Teacher')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="mb-4">
            <a href="{{ route('teachers.index') }}"
               class="text-decoration-none text-secondary">
                <i class="bi bi-arrow-left"></i> Back to Teachers
            </a>

            <h2 class="page-title mt-3">Add New Teacher</h2>
            <p class="text-secondary">
                Enter the teacher's information below.
            </p>
        </div>

        <div class="card content-card p-4">

            <form action="{{ route('teachers.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text"
                           name="full_name"
                           class="form-control"
                           placeholder="Enter full name"
                           value="{{ old('full_name') }}">

                    @error('full_name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gender</label>

                    <select name="gender" class="form-select">
                        <option value="">Select Gender</option>
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>

                    @error('gender')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Telephone</label>
                    <input type="text"
                           name="tel"
                           class="form-control"
                           placeholder="Enter telephone number"
                           value="{{ old('tel') }}">

                    @error('tel')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg"></i> Save Teacher
                    </button>

                    <a href="{{ route('teachers.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
