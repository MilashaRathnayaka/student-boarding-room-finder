@extends('layouts.auth')

@section('content')

<style>
body {
    background: #F5FBFB;
    min-height: 100vh;
}

.registration-card {
    background: #FFFFFF;
    border: 1px solid #E2F1F0;
    border-radius: 22px;
    box-shadow: 0 15px 40px rgba(8, 127, 123, 0.12);
    overflow: hidden;
}

.registration-icon {
    width: 85px;
    height: 85px;
    margin: auto;
    background: linear-gradient(135deg, #0F9D98, #087F7B);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 25px rgba(8, 127, 123, 0.25);
}

.registration-icon i {
    color: #FFFFFF;
    font-size: 38px;
}

.registration-title {
    color: #0B1F3A;
}

.registration-subtitle {
    color: #64748B;
}

.form-label {
    color: #0B1F3A;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-control {
    min-height: 50px;
    border: 1px solid #D7E5E5;
    border-radius: 10px;
    padding: 11px 14px;
    transition: all 0.3s ease;
}

textarea.form-control {
    min-height: 100px;
}

.form-control:focus {
    border-color: #0F9D98;
    box-shadow: 0 0 0 0.2rem rgba(15, 157, 152, 0.15);
}

.form-control[type="file"] {
    padding: 11px;
}

.verification-notice {
    background: #E8F8F7;
    color: #0B5F5C;
    border: 1px solid #BCE8E5;
    border-left: 4px solid #0F9D98;
    border-radius: 10px;
    padding: 16px 18px;
}

.document-section {
    background: #F8FCFC;
    border: 1px solid #E2F1F0;
    border-radius: 14px;
    padding: 22px;
    margin-top: 10px;
}

.document-title {
    color: #087F7B;
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 18px;
}

.form-check-input:checked {
    background-color: #0F9D98;
    border-color: #0F9D98;
}

.form-check-input:focus {
    border-color: #0F9D98;
    box-shadow: 0 0 0 0.2rem rgba(15, 157, 152, 0.15);
}

.btn-owner-register {
    background: linear-gradient(135deg, #0F9D98, #087F7B);
    color: #FFFFFF;
    border: none;
    border-radius: 10px;
    min-height: 50px;
    font-size: 16px;
    font-weight: 700;
    transition: all 0.3s ease;
}

.btn-owner-register:hover {
    background: #066B68;
    color: #FFFFFF;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(8, 127, 123, 0.22);
}

.login-link {
    color: #087F7B;
    font-weight: 700;
    text-decoration: none;
}

.login-link:hover {
    color: #066B68;
}

@media (max-width: 768px) {
    .registration-card .card-body {
        padding: 30px 20px !important;
    }

    .registration-icon {
        width: 75px;
        height: 75px;
    }

    .registration-icon i {
        font-size: 32px;
    }

    .document-section {
        padding: 18px 14px;
    }
}
</style>


<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card registration-card">

                <div class="card-body p-5">


                    <!-- HEADER -->

                    <div class="text-center mb-4">

                        <div class="registration-icon">

                            <i class="bi bi-house-fill"></i>

                        </div>

                        <h2 class="fw-bold mt-3 registration-title">
                            Owner Registration
                        </h2>

                        <p class="registration-subtitle">
                            Register as a Boarding Owner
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


                    <!-- VALIDATION ERRORS -->

                    @if ($errors->any())

                        <div class="alert alert-danger border-0 shadow-sm rounded-3">

                            <div class="fw-bold mb-2">

                                <i class="bi bi-exclamation-triangle-fill me-1"></i>

                                Please check the following information:

                            </div>

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <!-- VERIFICATION NOTICE -->

                    <div class="verification-notice mb-4">

                        <i class="bi bi-shield-check me-2"></i>

                        <strong>Verification Notice:</strong>

                        Upload all required documents. Your account will remain
                        pending until approved by the administrator.

                    </div>


                    <!-- REGISTRATION FORM -->

                    <form action="{{ route('owner.store') }}"
                          method="POST"
                          enctype="multipart/form-data"
                          id="ownerRegistrationForm">

                        @csrf


                        <div class="row">


                            <!-- FULL NAME -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Full Name
                                </label>

                                <input type="text"
                                       name="full_name"
                                       class="form-control @error('full_name') is-invalid @enderror"
                                       value="{{ old('full_name') }}"
                                       placeholder="Enter full name"
                                       required>

                                @error('full_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <!-- EMAIL -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Email Address
                                </label>

                                <input type="email"
                                       name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}"
                                       placeholder="Enter email address"
                                       required>

                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <!-- PHONE -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Phone Number
                                </label>

                                <input type="text"
                                       name="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone') }}"
                                       placeholder="Enter phone number"
                                       required>

                                @error('phone')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <!-- NIC -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    NIC Number
                                </label>

                                <input type="text"
                                       name="nic"
                                       class="form-control @error('nic') is-invalid @enderror"
                                       value="{{ old('nic') }}"
                                       placeholder="Enter NIC number"
                                       required>

                                @error('nic')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <!-- ADDRESS -->

                            <div class="col-12 mb-3">

                                <label class="form-label">
                                    Address
                                </label>

                                <textarea name="address"
                                          rows="3"
                                          class="form-control @error('address') is-invalid @enderror"
                                          placeholder="Enter address"
                                          required>{{ old('address') }}</textarea>

                                @error('address')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <!-- USERNAME -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Username
                                </label>

                                <input type="text"
                                       name="username"
                                       class="form-control @error('username') is-invalid @enderror"
                                       value="{{ old('username') }}"
                                       placeholder="Choose username"
                                       required>

                                @error('username')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <!-- PASSWORD -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Password
                                </label>

                                <input type="password"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Create password"
                                       required>

                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            <!-- CONFIRM PASSWORD -->

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Confirm Password
                                </label>

                                <input type="password"
                                       name="password_confirmation"
                                       class="form-control"
                                       placeholder="Confirm password"
                                       required>

                            </div>

                        </div>


                        <!-- DOCUMENT SECTION -->

                        <div class="document-section">

                            <div class="document-title">

                                <i class="bi bi-file-earmark-check-fill me-2"></i>

                                Verification Documents

                            </div>


                            <div class="row">


                                <!-- GN CERTIFICATE -->

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        GN Certificate
                                    </label>

                                    <input type="file"
                                           name="gn_certificate"
                                           class="form-control @error('gn_certificate') is-invalid @enderror"
                                           required>

                                    @error('gn_certificate')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <!-- RESIDENCE CERTIFICATE -->

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        Residence Certificate
                                    </label>

                                    <input type="file"
                                           name="residence_certificate"
                                           class="form-control @error('residence_certificate') is-invalid @enderror"
                                           required>

                                    @error('residence_certificate')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <!-- POLICE REPORT -->

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        Police Report
                                    </label>

                                    <input type="file"
                                           name="police_report"
                                           class="form-control @error('police_report') is-invalid @enderror"
                                           required>

                                    @error('police_report')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                            </div>

                        </div>


                        <!-- CONFIRM CHECKBOX -->

                        <div class="form-check mt-4">

                            <input class="form-check-input"
                                   type="checkbox"
                                   id="confirmInformation"
                                   required>

                            <label class="form-check-label"
                                   for="confirmInformation">

                                I confirm that all submitted information is correct.

                            </label>

                        </div>


                        <!-- REGISTER BUTTON -->

                        <button type="submit"
                                id="registerBtn"
                                class="btn btn-owner-register w-100 mt-4">

                            <i class="bi bi-person-plus-fill me-2"></i>

                            Register as Owner

                        </button>


                        <!-- LOGIN LINK -->

                        <div class="text-center mt-4">

                            <span class="text-muted">
                                Already have an account?
                            </span>

                            <a href="{{ route('login') }}"
                               class="login-link ms-1">

                                Login

                            </a>

                        </div>


                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<script>

/* REGISTER BUTTON LOADING */

const ownerRegistrationForm =
    document.getElementById('ownerRegistrationForm');

if (ownerRegistrationForm) {

    ownerRegistrationForm.addEventListener('submit', function() {

        const registerBtn =
            document.getElementById('registerBtn');

        registerBtn.disabled = true;

        registerBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Registering...
        `;

    });

}


/* AUTO HIDE SUCCESS ALERT */

setTimeout(function() {

    document
        .querySelectorAll('.alert-success')
        .forEach(function(alert) {

            let bsAlert =
                bootstrap.Alert.getOrCreateInstance(alert);

            bsAlert.close();

        });

}, 4000);

</script>

@endsection