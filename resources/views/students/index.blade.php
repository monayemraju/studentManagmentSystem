
@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Student Overview</h3>
        <p class="text-muted mb-0">Manage your students efficiently.</p>
    </div>

    <a href="{{ route('students.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add New Student
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistics -->
<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-4">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Students</p>
                    <h3 class="fw-bold mb-0">{{ $totalStudents }}</h3>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Departments</p>
                    <h3 class="fw-bold mb-0">{{ $totalDepartments }}</h3>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-building"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Showing Results</p>
                    <h3 class="fw-bold mb-0">{{ $students->total() }}</h3>
                </div>
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-list-check"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Search and Filters -->
<div class="card main-card p-4 mb-4">

    <form action="{{ route('students.index') }}" method="GET">

        <div class="row g-3 align-items-end">

            <div class="col-lg-4">
                <label class="form-label fw-semibold">Search Student</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search by name or email..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-lg-3">
                <label class="form-label fw-semibold">Department</label>
                <select name="department" class="form-select">
                    <option value="">All Departments</option>

                    @foreach($departments as $department)
                        <option value="{{ $department }}"
                            {{ request('department') == $department ? 'selected' : '' }}>
                            {{ $department }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2">
                <label class="form-label fw-semibold">Sort By</label>
                <select name="sort" class="form-select">
                    <option value="id" {{ request('sort', 'id') == 'id' ? 'selected' : '' }}>ID</option>
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name</option>
                    <option value="email" {{ request('sort') == 'email' ? 'selected' : '' }}>Email</option>
                    <option value="department" {{ request('sort') == 'department' ? 'selected' : '' }}>Department</option>
                </select>
            </div>

            <div class="col-lg-1">
                <label class="form-label fw-semibold">Order</label>
                <select name="direction" class="form-select">
                    <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>ASC</option>
                    <option value="desc" {{ request('direction', 'desc') == 'desc' ? 'selected' : '' }}>DESC</option>
                </select>
            </div>

            <div class="col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-search"></i> Search
                </button>

                <a href="{{ route('students.index') }}" class="btn btn-light border">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>

        </div>

    </form>

</div>

<!-- Student Table -->
<div class="card main-card">

    <div class="card-header bg-white border-0 p-4">
        <h5 class="fw-bold mb-1">All Students</h5>
        <p class="text-muted small mb-0">
            Showing {{ $students->firstItem() ?? 0 }}
            to {{ $students->lastItem() ?? 0 }}
            of {{ $students->total() }} students
        </p>
    </div>

    <div class="table-responsive">

        <table class="table table-hover mb-0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>STUDENT</th>
                    <th>EMAIL</th>
                    <th>DEPARTMENT</th>
                    <th>ACTION</th>
                </tr>
            </thead>

            <tbody>

                @forelse($students as $student)

                    <tr>
                        <td class="text-muted">#{{ $student->id }}</td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-primary-subtle text-primary
                                            d-flex align-items-center justify-content-center fw-bold"
                                     style="width:38px;height:38px;">
                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                </div>

                                <span class="fw-semibold">{{ $student->name }}</span>
                            </div>
                        </td>

                        <td>{{ $student->email }}</td>

                        <td>
                            <span class="badge bg-info-subtle text-info-emphasis">
                                {{ $student->department }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="{{ route('students.show', $student->id) }}"
                                   class="btn btn-sm btn-outline-success"
                                   title="View">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('students.edit', $student->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('students.destroy', $student->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this student?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-search fs-1 text-muted"></i>
                            <h6 class="mt-3">No Students Found</h6>
                            <p class="text-muted small">
                                Try another search or add a new student.
                            </p>
                            <a href="{{ route('students.create') }}"
                               class="btn btn-primary btn-sm">
                                Add Student
                            </a>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    @if($students->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $students->links('pagination::bootstrap-5') }}
        </div>
    @endif

</div>

@endsection
