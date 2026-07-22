@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold text-success mb-1">
                <i class="bi bi-person-vcard-fill me-2"></i>
                Student Details
            </h2>

            <p class="text-muted mb-0">
                View and manage student information
            </p>
        </div>

        <a href="{{ route('admin.students') }}"
           class="btn btn-outline-success px-3">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Students

        </a>

    </div>


    {{-- Student Profile Header --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex align-items-center flex-wrap gap-3">

                <div class="d-flex align-items-center justify-content-center
                            bg-success text-white rounded-circle"
                     style="width: 75px; height: 75px; font-size: 32px;">

                    <i class="bi bi-person-fill"></i>

                </div>


                <div>

                    <h3 class="fw-bold mb-1">
                        {{ $student->full_name }}
                    </h3>

                    <p class="text-muted mb-1">

                        <i class="bi bi-building me-1 text-success"></i>
                        {{ $student->university }}

                    </p>

                    <span class="badge bg-success-subtle text-success px-3 py-2">

                        <i class="bi bi-book me-1"></i>
                        {{ $student->course }}

                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- Information --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-white border-0 pt-4 px-4">

            <h5 class="fw-bold text-success mb-0">

                <i class="bi bi-info-circle-fill me-2"></i>
                Personal Information

            </h5>

        </div>


        <div class="card-body p-4">

            <div class="row g-4">


                {{-- Full Name --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Full Name
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-person-fill text-success me-2"></i>

                            {{ $student->full_name }}

                        </div>

                    </div>

                </div>


                {{-- Email --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Email Address
                        </small>

                        <div class="fw-semibold text-break">

                            <i class="bi bi-envelope-fill text-success me-2"></i>

                            {{ $student->email }}

                        </div>

                    </div>

                </div>


                {{-- Phone --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Phone Number
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-telephone-fill text-success me-2"></i>

                            {{ $student->phone }}

                        </div>

                    </div>

                </div>


                {{-- Gender --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Gender
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-gender-ambiguous text-success me-2"></i>

                            {{ $student->gender }}

                        </div>

                    </div>

                </div>


                {{-- University --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            University
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-building-fill text-success me-2"></i>

                            {{ $student->university }}

                        </div>

                    </div>

                </div>


                {{-- Course --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Course
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-book-fill text-success me-2"></i>

                            {{ $student->course }}

                        </div>

                    </div>

                </div>


                {{-- Username --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Username
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-person-badge-fill text-success me-2"></i>

                            {{ $student->username }}

                        </div>

                    </div>

                </div>


                {{-- Address --}}
                <div class="col-md-6">

                    <div class="p-3 bg-light rounded-3 h-100">

                        <small class="text-muted d-block mb-2">
                            Address
                        </small>

                        <div class="fw-semibold">

                            <i class="bi bi-geo-alt-fill text-success me-2"></i>

                            {{ $student->address }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Actions --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>

                    <h5 class="fw-bold mb-1">
                        Manage Student
                    </h5>

                    <p class="text-muted mb-0">
                        Update this student's account information.
                    </p>

                </div>


               <div class="d-flex gap-2">

    <a href="{{ route('admin.students.edit', $student->id) }}"
       class="btn btn-success px-4 py-2">

        <i class="bi bi-pencil-square me-1"></i>
        Edit Student

    </a>

    <button type="button"
            class="btn btn-danger px-4 py-2"
            data-bs-toggle="modal"
            data-bs-target="#deleteStudentModal">

        <i class="bi bi-trash-fill me-1"></i>
        Delete Student

    </button>

</div>

            </div>

        </div>

    </div>

</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade"
     id="deleteStudentModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow">

            <div class="modal-header border-0">

                <h5 class="modal-title fw-bold text-danger">

                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Delete Student

                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body text-center py-4">

                <i class="bi bi-trash3-fill text-danger"
                   style="font-size: 55px;"></i>

                <h5 class="fw-bold mt-3">
                    Are you sure?
                </h5>

                <p class="text-muted mb-0">
                    Do you want to delete
                    <strong>{{ $student->full_name }}</strong>?
                </p>

            </div>

            <div class="modal-footer border-0 justify-content-center pb-4">

                <button type="button"
                        class="btn btn-light border px-4"
                        data-bs-dismiss="modal">

                    Cancel

                </button>

                <form action="{{ route('admin.students.delete', $student->id) }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger px-4">

                        <i class="bi bi-trash-fill me-1"></i>
                        Yes, Delete

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection