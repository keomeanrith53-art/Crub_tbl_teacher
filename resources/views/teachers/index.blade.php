@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="page-title">Teacher Dashboard</h2>
        <p class="text-secondary mb-0">
            Manage your teacher information.
        </p>
    </div>

    <a href="{{ route('teachers.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Teacher
    </a>
</div>

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card content-card p-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary-subtle text-primary rounded-3 p-3">
                    <i class="bi bi-people-fill fs-3"></i>
                </div>

                <div>
                    <p class="text-secondary mb-1">Total Teachers</p>
                    <h3 class="fw-bold mb-0">{{ $teachers->count() }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}

        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Teacher Table -->
<div class="card content-card">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">Teacher List</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>Telephone</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td>{{ $teacher->id }}</td>

                            <td class="fw-semibold">
                                {{ $teacher->full_name }}
                            </td>

                            <td>
                                <span class="badge bg-info-subtle text-info-emphasis">
                                    {{ $teacher->gender }}
                                </span>
                            </td>

                            <td>{{ $teacher->tel }}</td>

                            <td class="text-center">

                                <a href="{{ route('teachers.edit', $teacher->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>


<button type="button"
        class="btn btn-sm btn-danger"
        data-bs-toggle="modal"
        data-bs-target="#deleteModal{{ $teacher->id }}">
    <i class="bi bi-trash"></i> Delete
</button>

<!-- Delete Confirmation Modal -->
<div class="modal fade"
     id="deleteModal{{ $teacher->id }}"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">

            <div class="modal-body text-center p-4">

                <!-- Warning Icon -->
                <div class="mb-4">
                    <i class="bi bi-exclamation-circle"
                       style="font-size: 75px; color: #e5b978;">
                    </i>
                </div>

                <!-- Title -->
                <h2 class="fw-semibold mb-3">
                    Delete Confirmation
                </h2>

                <!-- Message -->
                <p class="text-secondary fs-5 mb-4">
                    Are you sure you want to delete this item?
                </p>

                <!-- Buttons -->
                <div class="d-flex justify-content-center gap-3">

                    <form action="{{ route('teachers.destroy', $teacher->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-danger px-4 py-2">
                            Confirm Delete
                        </button>

                    </form>

                    <button type="button"
                            class="btn btn-primary px-4 py-2"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                </div>

            </div>
        </div>
    </div>
</div>


                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-person-x fs-1 text-secondary"></i>
                                <p class="text-secondary mt-2">
                                    No teachers found.
                                </p>

                                <a href="{{ route('teachers.create') }}"
                                   class="btn btn-primary btn-sm">
                                    Add Your First Teacher
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>



@endsection
