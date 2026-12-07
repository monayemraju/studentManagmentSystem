
@extends('layouts.app')

@section('title', 'Edit Student')
@section('page-heading', 'Edit Student')

@section('content')

<div class="mb-4">

    <h3 class="fw-bold mb-1">Edit Student</h3>

    <p class="text-muted mb-0">
        Update student information.
    </p>

</div>


<div class="card main-card p-4">

    <form action="{{ route('students.update', $student->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="row g-4">

            <!-- Name -->
            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Student Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $student->name) }}">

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
                       value="{{ old('email', $student->email) }}">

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

                    <option value="CST" {{ old('department', $student->department) == 'CST' ? 'selected' : '' }}>
                        CST
                    </option>

                    <option value="Computer" {{ old('department', $student->department) == 'Computer' ? 'selected' : '' }}>
                        Computer
                    </option>

                    <option value="Electrical" {{ old('department', $student->department) == 'Electrical' ? 'selected' : '' }}>
                        Electrical
                    </option>

                </select>

                @error('department')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>


            <div class="col-12">

                <hr>

                <button type="submit" class="btn btn-primary">

                    <i class="bi bi-save me-1"></i>
                    Update Student

                </button>

                <a href="{{ route('students.index') }}"
                   class="btn btn-light border">

                    Cancel

                </a>

            </div>

        </div>

    </form>

</div>

@endsection
