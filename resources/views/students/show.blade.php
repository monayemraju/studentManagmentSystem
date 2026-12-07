
@extends('layouts.app')

@section('title', 'Student Details')
@section('page-heading', 'Student Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Student Details</h3>
        <p class="text-muted mb-0">Complete student information.</p>
    </div>

    <a href="{{ route('students.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="card main-card p-4">

    <div class="text-center py-3">

        <div class="rounded-circle bg-primary-subtle text-primary
                    d-flex align-items-center justify-content-center
                    fw-bold mx-auto mb-3"
             style="width:85px;height:85px;font-size:32px;">

            {{ strtoupper(substr($student->name, 0, 1)) }}

        </div>

        <h4 class="fw-bold">{{ $student->name }}</h4>
        <span class="badge bg-primary-subtle text-primary">
            {{ $student->department }}
        </span>

    </div>

    <hr>

    <div class="row g-4">

        <div class="col-md-6">
            <small class="text-muted">Student ID</small>
            <h6 class="fw-semibold">#{{ $student->id }}</h6>
        </div>

        <div class="col-md-6">
            <small class="text-muted">Student Name</small>
            <h6 class="fw-semibold">{{ $student->name }}</h6>
        </div>

        <div class="col-md-6">
            <small class="text-muted">Email Address</small>
            <h6 class="fw-semibold">{{ $student->email }}</h6>
        </div>

        <div class="col-md-6">
            <small class="text-muted">Department</small>
            <h6 class="fw-semibold">{{ $student->department }}</h6>
        </div>

        <div class="col-md-6">
            <small class="text-muted">Created At</small>
            <h6 class="fw-semibold">
                {{ $student->created_at->format('d M Y, h:i A') }}
            </h6>
        </div>

        <div class="col-md-6">
            <small class="text-muted">Last Updated</small>
            <h6 class="fw-semibold">
                {{ $student->updated_at->format('d M Y, h:i A') }}
            </h6>
        </div>

    </div>

    <hr>

    <div class="d-flex gap-2">

        <a href="{{ route('students.edit', $student->id) }}"
           class="btn btn-primary">
            <i class="bi bi-pencil-square me-1"></i> Edit Student
        </a>

        <a href="{{ route('students.index') }}"
           class="btn btn-light border">
            Back
        </a>

    </div>

</div>

@endsection
