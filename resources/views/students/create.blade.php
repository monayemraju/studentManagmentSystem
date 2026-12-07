
@extends('layouts.app')

@section('title', 'Add Student')
@section('page-heading', 'Add Student')

@section('content')

<div class="mb-4">

    <h3 class="fw-bold mb-1">Add New Student</h3>

    <p class="text-muted mb-0">
        Enter student information below.
    </p>

</div>


<div class="card main-card p-4">

    <form action="{{ route('students.store') }}" method="POST">

        @csrf

        <div class="row g-4">

            <!-- Name -->
            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Student Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Enter student name"
                       value="{{ old('name') }}">

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>


            <!-- Email -->
            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Email Address
                </label>

                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="example@gmail.com"
                       value="{{ old('email') }}">

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>


            <!-- Department -->
            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Department
                </label>

                <select name="department"
                        class="form-select @error('department') is-invalid @enderror">

                    <option value="">Select Department</option>

                    <option value="CST" {{ old('department') == 'CST' ? 'selected' : '' }}>
                        CST
                    </option>

                    <option value="Computer" {{ old('department') == 'Computer' ? 'selected' : '' }}>
                        Computer
                    </option>

                    <option value="Electrical" {{ old('department') == 'Electrical' ? 'selected' : '' }}>
                        Electrical
                    </option>

                </select>

                @error('department')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>


            <!-- Buttons -->
            <div class="col-12">

                <hr>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">

                        <i class="bi bi-check-circle me-1"></i>
                        Save Student

                    </button>

                    <a href="{{ route('students.index') }}"
                       class="btn btn-light border">

                        Cancel

                    </a>

                </div>

            </div>

        </div>

    </form>

</div>

@endsection
