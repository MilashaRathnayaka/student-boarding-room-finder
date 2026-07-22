@extends('layouts.auth')

@section('content')

<style>
body {
    background: #F5FBFB;
    min-height: 100vh;
}


/* ================= LOGIN CARD ================= */

.login-card {
    border: 1px solid #E2F1F0;
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(8, 127, 123, 0.12);
    overflow: hidden;
    background: #FFFFFF;
}


/* ================= LOGIN LOGO ================= */

.login-logo {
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


.login-logo i {
    color: #FFFFFF;
    font-size: 40px;
}


/* ================= FORM ================= */

.form-control {
    height: 50px;

    border: 1px solid #D7E5E5;

    border-radius: 10px;

    transition: 0.3s;
}


.form-control:focus {
    border-color: #0F9D98;

    box-shadow:
        0 0 0 .2rem rgba(15, 157, 152, 0.15);
}


/* PASSWORD BUTTON */

.input-group .btn {
    border-radius: 0 10px 10px 0;

    border-color: #D7E5E5;

    color: #087F7B;
}


.input-group .btn:hover {
    background: #D9F4F2;

    border-color: #0F9D98;

    color: #087F7B;
}


/* ================= LOGIN BUTTON ================= */

.btn-login {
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

    transition: 0.3s;
}


.btn-login:hover {
    background: #066B68;

    color: #FFFFFF;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(8, 127, 123, 0.22);
}


/* ================= BACK LINK ================= */

.text-teal-link {
    color: #087F7B;

    text-decoration: none;

    transition: 0.3s;
}


.text-teal-link:hover {
    color: #066B68;
}


/* ================= RESPONSIVE ================= */

@media(max-width: 576px) {

    .login-card .card-body {
        padding: 30px 22px !important;
    }

    .login-logo {
        width: 75px;
        height: 75px;
    }

    .login-logo i {
        font-size: 34px;
    }

}
</style>


<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-5 col-md-7">


            <!-- BACK LINK -->

            <div class="mb-3">

                <a href="{{ route('login') }}"
                   class="text-teal-link fw-semibold">

                    <i class="bi bi-arrow-left me-1"></i>

                    Back to Portal Selection

                </a>

            </div>


            <!-- LOGIN CARD -->

            <div class="card login-card">

                <div class="card-body p-5">


                    <!-- HEADER -->

                    <div class="text-center mb-4">

                        <div class="login-logo">

                            <i class="bi bi-shield-lock-fill"></i>

                        </div>


                        <h2 class="fw-bold mt-3">

                            Admin Portal

                        </h2>


                        <p class="text-muted">

                            Enter administrative credentials to continue

                        </p>

                    </div>


                    <!-- SUCCESS MESSAGE -->

                    @if(session('success'))

                        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3">

                            <i class="bi bi-check-circle-fill me-2"></i>

                            {{ session('success') }}


                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert">
                            </button>

                        </div>

                    @endif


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

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <!-- LOGIN FORM -->

                    <form action="{{ route('admin.authenticate') }}"
                          method="POST"
                          id="loginForm">

                        @csrf


                        <!-- USERNAME -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Username

                            </label>


                            <input type="text"
                                   name="username"
                                   value="{{ old('username') }}"
                                   class="form-control @error('username') is-invalid @enderror"
                                   placeholder="Enter admin username"
                                   autocomplete="username"
                                   autofocus
                                   required>


                            @error('username')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>


                        <!-- PASSWORD -->

                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Password

                            </label>


                            <div class="input-group">

                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Enter admin password"
                                       autocomplete="current-password"
                                       required>


                                <button class="btn btn-outline-secondary"
                                        type="button"
                                        onclick="togglePassword()">

                                    <i class="bi bi-eye"
                                       id="eyeIcon">
                                    </i>

                                </button>

                            </div>


                            @error('password')

                                <div class="invalid-feedback d-block">

                                    {{ $message }}

                                </div>

                            @enderror

                        </div>


                        <!-- LOGIN BUTTON -->

                        <button type="submit"
                                id="loginBtn"
                                class="btn btn-login w-100 mt-4">

                            <i class="bi bi-box-arrow-in-right me-2"></i>

                            Access Admin Dashboard

                        </button>

                    </form>


                </div>

            </div>

        </div>

    </div>

</div>


<script>

/* ===============================
   SHOW / HIDE PASSWORD
================================ */

function togglePassword() {

    const password =
        document.getElementById('password');

    const eyeIcon =
        document.getElementById('eyeIcon');


    if (password.type === 'password') {

        password.type = 'text';

        eyeIcon.classList.remove('bi-eye');

        eyeIcon.classList.add('bi-eye-slash');

    }

    else {

        password.type = 'password';

        eyeIcon.classList.remove('bi-eye-slash');

        eyeIcon.classList.add('bi-eye');

    }

}


/* ===============================
   LOGIN BUTTON LOADING
================================ */

const form =
    document.getElementById('loginForm');


if (form) {

    form.addEventListener('submit', function() {

        const btn =
            document.getElementById('loginBtn');


        btn.disabled = true;


        btn.innerHTML = `

            <span class="spinner-border spinner-border-sm me-2"></span>

            Authorizing...

        `;

    });

}


/* ===============================
   AUTO HIDE ALERTS
================================ */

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