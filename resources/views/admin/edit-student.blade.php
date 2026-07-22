@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold text-success mb-1">
                <i class="bi bi-pencil-square me-2"></i>
                Edit Student
            </h2>

            <p class="text-muted mb-0">
                Update student account information
            </p>
        </div>

        <a href="{{ route('admin.students.show', $student->id) }}"
           class="btn btn-outline-success">

            <i class="bi bi-arrow-left me-1"></i>
            Back

        </a>

    </div>


    {{-- Validation Errors --}}
    @if($errors->any())

        <div class="alert alert-danger rounded-3">

            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                Please check the following information:
            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- Edit Form Card --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-success text-white py-3 px-4">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-person-lines-fill me-2"></i>
                Student Information
            </h5>

        </div>


        <div class="card-body p-4">

            <form action="{{ route('admin.students.update', $student->id) }}"
                  method="POST">

                @csrf
                @method('PUT')


                <div class="row g-4">


                    {{-- Full Name --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Full Name
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-person-fill text-success"></i>
                            </span>

                            <input type="text"
                                   name="full_name"
                                   class="form-control"
                                   value="{{ old('full_name', $student->full_name) }}"
                                   required>

                        </div>

                    </div>


                    {{-- Email --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Email Address
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-envelope-fill text-success"></i>
                            </span>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $student->email) }}"
                                   required>

                        </div>

                    </div>


                    {{-- Phone --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Phone Number
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-telephone-fill text-success"></i>
                            </span>

                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   value="{{ old('phone', $student->phone) }}"
                                   required>

                        </div>

                    </div>


                    {{-- Gender --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Gender
                        </label>

                        <select name="gender"
                                class="form-select"
                                required>

                            <option value="Male"
                                {{ old('gender', $student->gender) == 'Male' ? 'selected' : '' }}>
                                Male
                            </option>

                            <option value="Female"
                                {{ old('gender', $student->gender) == 'Female' ? 'selected' : '' }}>
                                Female
                            </option>

                            <option value="Other"
                                {{ old('gender', $student->gender) == 'Other' ? 'selected' : '' }}>
                                Other
                            </option>

                        </select>

                    </div>


                    {{-- University --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            University
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-building-fill text-success"></i>
                            </span>

                            <input type="text"
                                   name="university"
                                   class="form-control"
                                   value="{{ old('university', $student->university) }}"
                                   required>

                        </div>

                    </div>


                    {{-- Course --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Course
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-book-fill text-success"></i>
                            </span>

                            <input type="text"
                                   name="course"
                                   class="form-control"
                                   value="{{ old('course', $student->course) }}"
                                   required>

                        </div>

                    </div>


                    {{-- Username --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Username
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-person-badge-fill text-success"></i>
                            </span>

                            <input type="text"
                                   name="username"
                                   class="form-control"
                                   value="{{ old('username', $student->username) }}"
                                   required>

                        </div>

                    </div>


                    {{-- Address --}}
                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Address
                        </label>

                        <textarea name="address"
                                  class="form-control"
                                  rows="3"
                                  required>{{ old('address', $student->address) }}</textarea>

                    </div>


                    {{-- Buttons --}}
                    <div class="col-12">

                        <hr class="my-2">

                        <div class="d-flex justify-content-end gap-2 mt-3">

                            <a href="{{ route('admin.students.show', $student->id) }}"
                               class="btn btn-light border px-4">

                                <i class="bi bi-x-circle me-1"></i>
                                Cancel

                            </a>

                            <button type="submit"
                                    class="btn btn-success px-4">

                                <i class="bi bi-check-circle-fill me-1"></i>
                                Update Student

                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection