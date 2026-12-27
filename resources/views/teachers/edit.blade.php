@extends('layouts.app')

@section('title', 'Edit Teacher')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="mb-4">
            <a href="{{ route('teachers.index') }}"
               class="text-decoration-none text-secondary">
                <i class="bi bi-arrow-left"></i> Back to Teachers
            </a>

            <h2 class="page-title mt-3">Edit Teacher</h2>
            <p class="text-secondary">
                Update teacher information.
            </p>
        </div>

        <div class="card content-card p-4">

            <form action="{{ route('teachers.update', $teacher->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>

                    <input type="text"
                           name="full_name"
                           class="form-control"
                           value="{{ old('full_name', $teacher->full_name) }}">

                    @error('full_name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gender</label>

                    <select name="gender" class="form-select">
                        <option value="Male"
                            {{ old('gender', $teacher->gender) == 'Male' ? 'selected' : '' }}>
                            Male
                        </option>

                        <option value="Female"
                            {{ old('gender', $teacher->gender) == 'Female' ? 'selected' : '' }}>
                            Female
                        </option>

                        <option value="Other"
                            {{ old('gender', $teacher->gender) == 'Other' ? 'selected' : '' }}>
                            Other
                        </option>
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
                           value="{{ old('tel', $teacher->tel) }}">

                    @error('tel')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i> Update Teacher
                </button>

                <a href="{{ route('teachers.index') }}"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>
</div>

@endsection
