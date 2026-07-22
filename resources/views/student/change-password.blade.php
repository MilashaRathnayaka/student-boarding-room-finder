@extends('layouts.student')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-center mb-4">
        <h3 class="fw-bold text-success">Change Password</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-5">

            <form action="{{ route('student.update.password') }}" method="POST">

                @csrf

                <div class="mb-4">
                    <label class="form-label fw-bold">Current Password</label>
                    <input type="password"
                           name="current_password"
                           class="form-control"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">New Password</label>
                    <input type="password"
                           name="new_password"
                           class="form-control"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Confirm New Password</label>
                    <input type="password"
                           name="new_password_confirmation"
                           class="form-control"
                           required>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success px-5">
                        Update Password
                    </button>

                    <a href="{{ route('student.profile') }}"
                       class="btn btn-secondary px-5 ms-2">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection