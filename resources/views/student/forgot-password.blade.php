@extends('layouts.auth')

@section('content')

<style>
body {
    background: #F5FBFB;
    min-height: 100vh;
}

/* RESET CARD */
.reset-card {
    border: 1px solid #E2F1F0;
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(8, 127, 123, 0.12);
    background: #FFFFFF;
    overflow: hidden;
}

/* RESET LOGO */
.reset-logo {
    width: 90px;
    height: 90px;
    background: linear-gradient(
        135deg,
        #0F9D98,
        #087F7B
    );
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: auto;
    box-shadow: 0 10px 25px rgba(8, 127, 123, 0.25);
}

.reset-logo i {
    color: #FFFFFF;
    font-size: 40px;
}

/* TITLE */
.reset-card h2 {
    color: #0B1F3A;
}

/* FORM LABEL */
.form-label {
    color: #0B1F3A;
}

/* FORM INPUT */
.form-control {
    height: 50px;
    border: 1px solid #D7E5E5;
    border-radius: 10px;
    padding: 10px 14px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #0F9D98;
    box-shadow: 0 0 0 .2rem rgba(15, 157, 152, 0.15);
}

/* RESET BUTTON */
.btn-reset {
    background: linear-gradient(
        135deg,
        #0F9D98,
        #087F7B
    );
    color: #FFFFFF;
    height: 50px;
    border: none;
    border-radius: 10px;
    font-size: 17px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-reset:hover {
    background: #066B68;
    color: #FFFFFF;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(8, 127, 123, 0.22);
}

/* TEAL LINK */
.text-teal {
    color: #087F7B;
    text-decoration: none;
    transition: 0.3s;
}

.text-teal:hover {
    color: #066B68;
}

/* RESPONSIVE */
@media(max-width: 576px) {

    .reset-card .card-body {
        padding: 30px 22px !important;
    }

    .reset-logo {
        width: 75px;
        height: 75px;
    }

    .reset-logo i {
        font-size: 34px;
    }
}
</style>


<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-5 col-md-7">

            <div class="card reset-card">

                <div class="card-body p-5">


                    <!-- HEADER -->

                    <div class="text-center mb-4">

                        <div class="reset-logo">

                            <i class="bi bi-key-fill"></i>

                        </div>

                        <h2 class="fw-bold mt-3">

                            Forgot Password

                        </h2>

                        <p class="text-muted">

                            Reset your student account password

                        </p>

                    </div>


                    <!-- ERROR MESSAGE -->

                    @if(session('error'))

                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3">

                            <i class="bi bi-exclamation-triangle-fill me-2"></i>

                            {{ session('error') }}

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert">
                            </button>

                        </div>

                    @endif


                    <!-- VALIDATION ERRORS -->

                    @if($errors->any())

                        <div class="alert alert-danger border-0 shadow-sm rounded-3">

                            <ul class="mb-0">

                                @foreach($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <!-- RESET PASSWORD FORM -->

                    <form action="{{ route('student.reset.password') }}"
                          method="POST"
                          id="resetPasswordForm">

                        @csrf




                        <!-- REGISTERED EMAIL -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Registered Email
                            </label>

                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="Enter Registered Email"
                                   autocomplete="email"
                                   required>

                            @error('email')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        <!-- NEW PASSWORD -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                New Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Enter New Password"
                                   autocomplete="new-password"
                                   required>

                            @error('password')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        <!-- CONFIRM PASSWORD -->

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Confirm Password
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Confirm Password"
                                   autocomplete="new-password"
                                   required>

                        </div>


                        <!-- RESET BUTTON -->

                        <button type="submit"
                                id="resetBtn"
                                class="btn btn-reset w-100">

                            <i class="bi bi-arrow-repeat me-2"></i>

                            Reset Password

                        </button>

                    </form>


                    <!-- BACK TO LOGIN -->

                    <div class="text-center mt-4">

                        <a href="{{ route('student.login') }}"
                           class="text-teal fw-bold">

                            <i class="bi bi-arrow-left me-1"></i>

                            Back to Login

                        </a>

                    </div>


                </div>

            </div>

        </div>

    </div>

</div>


<script>

/* RESET BUTTON LOADING */

const resetPasswordForm =
    document.getElementById('resetPasswordForm');

if (resetPasswordForm) {

    resetPasswordForm.addEventListener('submit', function() {

        const resetBtn =
            document.getElementById('resetBtn');

        resetBtn.disabled = true;

        resetBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Resetting Password...
        `;

    });

}


/* AUTO HIDE ALERTS */

setTimeout(function() {

    document
        .querySelectorAll('.alert')
        .forEach(function(alert) {

            let bsAlert =
                bootstrap.Alert.getOrCreateInstance(alert);

            bsAlert.close();

        });

}, 4000);

</script>

@endsection