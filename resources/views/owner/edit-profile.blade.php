@extends('layouts.owner')

@section('content')

<style>
/* ========================================
   PAGE COLORS
======================================== */

.edit-title {
    color: #087F7B;
    font-weight: 800;
}

.edit-title i {
    color: #0F9D98;
}


/* ========================================
   MAIN CARD
======================================== */

.edit-profile-card {
    background: #FFFFFF;
    border: 1px solid #E2F1F0 !important;
    border-radius: 20px !important;
    box-shadow: 0 12px 35px rgba(8, 127, 123, 0.10) !important;
}


/* ========================================
   BACK BUTTON
======================================== */

.btn-back {
    background: #FFFFFF;
    color: #526176;
    border: 2px solid #CBD5E1;
    border-radius: 50px;
    padding: 9px 24px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: #526176;
    color: #FFFFFF;
    border-color: #526176;
    transform: translateY(-2px);
}


/* ========================================
   PROFILE IMAGE
======================================== */

.profile-image-wrapper {
    width: 170px;
    height: 170px;
    margin: auto;
    position: relative;
}

.profile-image {
    width: 170px;
    height: 170px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid #FFFFFF;
    box-shadow: 0 10px 30px rgba(8, 127, 123, 0.20);
}


/* ========================================
   CAMERA BUTTON
======================================== */

.camera-button {
    width: 46px;
    height: 46px;

    position: absolute;
    right: 2px;
    bottom: 8px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: linear-gradient(
        135deg,
        #0F9D98,
        #087F7B
    );

    color: #FFFFFF;

    border: 4px solid #FFFFFF;
    border-radius: 50%;

    cursor: pointer;
    font-size: 18px;

    box-shadow: 0 5px 15px rgba(8, 127, 123, 0.25);

    transition: all 0.3s ease;
}

.camera-button:hover {
    background: #066B68;
    color: #FFFFFF;
    transform: scale(1.08);
}


/* ========================================
   SECTION TITLE
======================================== */

.section-title {
    color: #087F7B;
    font-weight: 800;
}

.section-title i {
    color: #0F9D98;
}


/* ========================================
   FORM LABEL
======================================== */

.form-label {
    color: #0B1F3A;
}


/* ========================================
   INPUTS
======================================== */

.form-control,
.input-group-text {
    min-height: 48px;
}

.form-control {
    border-color: #D7E5E5;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #0F9D98;

    box-shadow:
        0 0 0 0.2rem
        rgba(15, 157, 152, 0.15);
}


/* ========================================
   INPUT ICON BOX
======================================== */

.input-group .input-group-text {
    background: #D9F4F2;
    color: #087F7B;
    border-color: #D7E5E5;
}

.input-group .form-control {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}


/* ========================================
   READONLY INPUTS
======================================== */

.readonly-input {
    background: #F4FAFA !important;
    color: #526176 !important;
}


/* ========================================
   CANCEL BUTTON
======================================== */

.btn-cancel {
    background: #FFFFFF;
    color: #526176;

    border: 2px solid #CBD5E1;
    border-radius: 50px;

    padding: 9px 30px;

    font-weight: 600;

    transition: all 0.3s ease;
}

.btn-cancel:hover {
    background: #526176;
    border-color: #526176;
    color: #FFFFFF;
    transform: translateY(-2px);
}


/* ========================================
   UPDATE BUTTON
======================================== */

.btn-update {
    background: linear-gradient(
        135deg,
        #0F9D98,
        #087F7B
    );

    color: #FFFFFF;

    border: none;
    border-radius: 50px;

    padding: 11px 32px;

    font-weight: 600;

    transition: all 0.3s ease;
}

.btn-update:hover {
    background: #066B68;
    color: #FFFFFF;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px
        rgba(8, 127, 123, 0.22);
}


/* ========================================
   REMOVE PHOTO BUTTON
======================================== */

.btn-remove-photo {
    background: #FFFFFF;
    color: #DC3545;

    border: 1px solid #DC3545;
    border-radius: 50px;

    padding: 6px 22px;

    font-size: 14px;
    font-weight: 600;

    transition: all 0.3s ease;
}

.btn-remove-photo:hover {
    background: #DC3545;
    color: #FFFFFF;

    transform: translateY(-2px);

    box-shadow:
        0 6px 15px
        rgba(220, 53, 69, 0.18);
}


/* ========================================
   DIVIDER
======================================== */

.profile-divider {
    border-color: #DCEBEA;
    opacity: 1;
}


/* ========================================
   MOBILE RESPONSIVE
======================================== */

@media(max-width: 576px) {

    .page-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 15px;
    }

    .btn-back {
        width: 100%;
        text-align: center;
    }

    .profile-image-wrapper,
    .profile-image {
        width: 140px;
        height: 140px;
    }

    .camera-button {
        width: 42px;
        height: 42px;
    }

    .action-buttons {
        flex-direction: column-reverse;
    }

    .action-buttons a,
    .action-buttons button {
        width: 100%;
    }
}
</style>


<div class="container-fluid">


    <!-- ========================================
         PAGE HEADER
    ========================================= -->

    <div class="d-flex justify-content-between align-items-center mb-4 page-header">

        <div>

            <h2 class="edit-title mb-1">

                <i class="bi bi-pencil-square me-2"></i>

                Edit Profile

            </h2>


            <p class="text-muted mb-0">

                Update your personal information and profile photo.

            </p>

        </div>


        <a href="{{ route('owner.profile') }}"
           class="btn btn-back">

            <i class="bi bi-arrow-left me-1"></i>

            Back

        </a>

    </div>



    <!-- ========================================
         VALIDATION ERRORS
    ========================================= -->

    @if($errors->any())

        <div class="alert alert-danger border-0 shadow-sm rounded-3">

            <h6 class="fw-bold">

                <i class="bi bi-exclamation-triangle-fill me-1"></i>

                Please correct the following errors:

            </h6>


            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif



    <!-- ========================================
         MAIN CARD
    ========================================= -->

    <div class="card edit-profile-card">

        <div class="card-body p-4 p-lg-5">


            <!-- ========================================
                 UPDATE FORM
            ========================================= -->

            <form action="{{ route('owner.profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="profileUpdateForm">

                @csrf
                @method('PUT')



                <!-- ========================================
                     PROFILE PHOTO
                ========================================= -->

                <div class="text-center mb-5">

                    <div class="profile-image-wrapper">


                        @if($owner->profile_image)

                            <img src="{{ asset('storage/' . $owner->profile_image) }}"
                                 id="imagePreview"
                                 class="profile-image"
                                 alt="{{ $owner->full_name }}">

                        @else

                            <img src="https://ui-avatars.com/api/?name={{ urlencode($owner->full_name) }}&background=087F7B&color=ffffff&size=300"
                                 id="imagePreview"
                                 class="profile-image"
                                 alt="{{ $owner->full_name }}">

                        @endif



                        <label for="profile_image"
                               class="camera-button">

                            <i class="bi bi-camera-fill"></i>

                        </label>



                        <input type="file"
                               name="profile_image"
                               id="profile_image"
                               hidden
                               accept="image/jpeg,image/png,image/jpg"
                               onchange="previewImage(event)">

                    </div>



                    <h3 class="fw-bold mt-4 mb-1">

                        {{ $owner->full_name }}

                    </h3>



                    <p class="text-muted mb-2">

                        Boarding Owner

                    </p>



                    <small class="text-muted">

                        Click the camera icon to change your profile photo.

                    </small>

                </div>



                <hr class="my-5 profile-divider">



                <!-- ========================================
                     PERSONAL INFORMATION
                ========================================= -->

                <h4 class="section-title mb-4">

                    <i class="bi bi-person-vcard-fill me-2"></i>

                    Personal Information

                </h4>



                <div class="row g-4">


                    <!-- FULL NAME -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Full Name

                        </label>


                        <div class="input-group">


                            <span class="input-group-text">

                                <i class="bi bi-person-fill"></i>

                            </span>


                            <input type="text"
                                   name="full_name"
                                   class="form-control"
                                   value="{{ old('full_name', $owner->full_name) }}"
                                   required>

                        </div>

                    </div>



                    <!-- EMAIL -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Email Address

                        </label>


                        <div class="input-group">


                            <span class="input-group-text">

                                <i class="bi bi-envelope-fill"></i>

                            </span>


                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $owner->email) }}"
                                   required>

                        </div>

                    </div>



                    <!-- PHONE -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Phone Number

                        </label>


                        <div class="input-group">


                            <span class="input-group-text">

                                <i class="bi bi-telephone-fill"></i>

                            </span>


                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   value="{{ old('phone', $owner->phone) }}"
                                   required>

                        </div>

                    </div>



                    <!-- NIC -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            NIC Number

                        </label>


                        <div class="input-group">


                            <span class="input-group-text">

                                <i class="bi bi-card-heading"></i>

                            </span>


                            <input type="text"
                                   class="form-control readonly-input"
                                   value="{{ $owner->nic }}"
                                   readonly>

                        </div>


                        <small class="text-muted">

                            NIC number cannot be changed.

                        </small>

                    </div>



                    <!-- USERNAME -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Username

                        </label>


                        <div class="input-group">


                            <span class="input-group-text">

                                <i class="bi bi-person-badge-fill"></i>

                            </span>


                            <input type="text"
                                   class="form-control readonly-input"
                                   value="{{ $owner->username }}"
                                   readonly>

                        </div>


                        <small class="text-muted">

                            Username cannot be changed.

                        </small>

                    </div>



                    <!-- STATUS -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Account Status

                        </label>


                        <div class="input-group">


                            <span class="input-group-text">

                                <i class="bi bi-shield-check"></i>

                            </span>


                            <input type="text"
                                   class="form-control readonly-input text-capitalize"
                                   value="{{ $owner->status }}"
                                   readonly>

                        </div>

                    </div>



                    <!-- ADDRESS -->

                    <div class="col-12">

                        <label class="form-label fw-semibold">

                            Address

                        </label>


                        <textarea name="address"
                                  rows="4"
                                  class="form-control"
                                  required>{{ old('address', $owner->address) }}</textarea>

                    </div>

                </div>



                <hr class="my-5 profile-divider">



                <!-- ========================================
                     ACTION BUTTONS
                ========================================= -->

                <div class="d-flex justify-content-center gap-3 flex-wrap action-buttons">


                    <a href="{{ route('owner.profile') }}"
                       class="btn btn-cancel">

                        <i class="bi bi-x-circle me-1"></i>

                        Cancel

                    </a>



                    <button type="submit"
                            id="updateProfileBtn"
                            class="btn btn-update">

                        <i class="bi bi-check-circle-fill me-1"></i>

                        Update Profile

                    </button>


                </div>

            </form>



            <!-- ========================================
                 DELETE PROFILE PHOTO
            ========================================= -->

            @if($owner->profile_image)

                <div class="text-center mt-4">


                    <form action="{{ route('owner.profile.photo.delete') }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to remove your profile photo?');">

                        @csrf
                        @method('DELETE')


                        <button type="submit"
                                class="btn btn-remove-photo">

                            <i class="bi bi-trash-fill me-1"></i>

                            Remove Profile Photo

                        </button>


                    </form>

                </div>

            @endif


        </div>

    </div>

</div>


<script>

/* ========================================
   IMAGE PREVIEW
======================================== */

function previewImage(event)
{
    const file = event.target.files[0];

    if (file)
    {
        const preview =
            document.getElementById('imagePreview');

        preview.src =
            URL.createObjectURL(file);
    }
}


/* ========================================
   UPDATE BUTTON LOADING
======================================== */

const profileForm =
    document.getElementById('profileUpdateForm');


if (profileForm)
{
    profileForm.addEventListener('submit', function()
    {
        const updateButton =
            document.getElementById('updateProfileBtn');


        updateButton.disabled = true;


        updateButton.innerHTML = `

            <span class="spinner-border spinner-border-sm me-2"></span>

            Updating...

        `;
    });
}

</script>

@endsection