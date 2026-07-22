@extends('layouts.auth')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0 rounded-4">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center"
                             style="width:80px;height:80px;">

                            <i class="bi bi-person-fill text-white fs-2"></i>

                        </div>

                        <h2 class="fw-bold mt-3">
                            Student Registration
                        </h2>

                        <p class="text-muted">
                            Create your student account
                        </p>

                    </div>

                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('student.store') }}" method="POST">

                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Full Name</label>

                                <input type="text"
                                       name="full_name"
                                       class="form-control"
                                       value="{{ old('full_name') }}"
                                       placeholder="Enter full name">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Email Address</label>

                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email') }}"
                                       placeholder="Enter email">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Phone Number</label>

                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       value="{{ old('phone') }}"
                                       placeholder="Enter phone number">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Student ID
                                </label>

                                <input type="text"
                                    name="student_id"
                                    class="form-control"
                                    value="{{ old('student_id') }}"
                                    placeholder="Enter student ID">

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    NIC Number
                                </label>

                                <input type="text"
                                    name="nic"
                                    class="form-control"
                                    value="{{ old('nic') }}"
                                    placeholder="Enter NIC number">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Gender</label>

                                <select name="gender" class="form-select">

                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>

                                </select>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">University / Institute</label>

                                <input type="text"
                                       name="university"
                                       class="form-control"
                                       value="{{ old('university') }}"
                                       placeholder="Enter university">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Course</label>

                                <input type="text"
                                       name="course"
                                       class="form-control"
                                       value="{{ old('course') }}"
                                       placeholder="Enter course">

                            </div>

                            <div class="col-12 mb-3">

                                <label class="form-label">Address</label>

                                <textarea
                                    name="address"
                                    rows="3"
                                    class="form-control"
                                    placeholder="Enter address">{{ old('address') }}</textarea>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Username</label>

                                <input type="text"
                                       name="username"
                                       class="form-control"
                                       value="{{ old('username') }}"
                                       placeholder="Choose username">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Password</label>

                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Create password">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">Confirm Password</label>

                                <input type="password"
                                       name="password_confirmation"
                                       class="form-control"
                                       placeholder="Confirm password">

                            </div>

                        </div>

                        <div class="form-check mt-3">

                            <input class="form-check-input"
                                   type="checkbox"
                                   required>

                            <label class="form-check-label">

                                I agree to the Terms & Conditions

                            </label>

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100 mt-4 py-2">

                            Register

                        </button>

                        <div class="text-center mt-3">

                            Already have an account?

                            <a href="{{ route('login') }}">
                                Login
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection