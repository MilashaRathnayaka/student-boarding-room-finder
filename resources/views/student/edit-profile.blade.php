@extends('layouts.student')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold text-success mb-1">
                <i class="bi bi-pencil-square me-2"></i>
                Edit Profile
            </h3>

            <p class="text-muted mb-0">
                Update your personal information and profile photo.
            </p>
        </div>

        <a href="{{ route('student.profile') }}"
           class="btn btn-outline-success">

            <i class="bi bi-arrow-left me-1"></i>
            Back to Profile

        </a>

    </div>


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

            <form action="{{ route('student.profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')


                <!-- PROFILE IMAGE -->

                <div class="text-center mb-5">

                    <div class="profile-wrapper">

                        @if($student->profile_image)

                            <img src="{{ asset($student->profile_image) }}"
                                 id="preview"
                                 class="profile-image">

                        @else

                            <img src="https://ui-avatars.com/api/?name={{ urlencode($student->full_name) }}&background=198754&color=ffffff&size=300"
                                 id="preview"
                                 class="profile-image">

                        @endif


                        <label for="profile_image"
                               class="camera-btn">

                            <i class="bi bi-camera-fill"></i>

                        </label>


                        <input type="file"
                               id="profile_image"
                               name="profile_image"
                               hidden
                               accept="image/*"
                               onchange="previewImage(event)">

                    </div>


                    <h3 class="fw-bold mt-4 mb-1">

                        {{ $student->full_name }}

                    </h3>


                    <p class="text-muted">

                        Click the camera icon to change your photo.

                    </p>

                </div>


                <!-- FORM FIELDS -->

                <div class="row">


                    <!-- FULL NAME -->

                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-bold">

                            Full Name

                        </label>

                        <input type="text"
                               name="full_name"
                               class="form-control"
                               value="{{ old('full_name', $student->full_name) }}"
                               required>

                    </div>


                    <!-- EMAIL -->

                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-bold">

                            Email

                        </label>

                        <input type="email"
                               class="form-control bg-light"
                               value="{{ $student->email }}"
                               readonly>

                    </div>


                    <!-- PHONE -->

                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-bold">

                            Phone

                        </label>

                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone', $student->phone) }}"
                               required>

                    </div>


                    <!-- UNIVERSITY -->

                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-bold">

                            University / Institute

                        </label>

                        <input type="text"
                               name="university"
                               class="form-control"
                               value="{{ old('university', $student->university) }}"
                               required>

                    </div>


                    <!-- COURSE -->

                    <div class="col-md-6 mb-4">

                        <label class="form-label fw-bold">

                            Course / Department

                        </label>

                        <input type="text"
                               name="course"
                               class="form-control"
                               value="{{ old('course', $student->course) }}"
                               required>

                    </div>


                    <!-- ADDRESS -->

                    <div class="col-12 mb-4">

                        <label class="form-label fw-bold">

                            Current Address

                        </label>

                        <textarea name="address"
                                  class="form-control"
                                  rows="4"
                                  required>{{ old('address', $student->address) }}</textarea>

                    </div>

                </div>


                <!-- BUTTONS -->

                <div class="d-flex justify-content-center gap-3 mt-3">

                    <button type="submit"
                            class="btn btn-success px-5">

                        <i class="bi bi-check-circle me-2"></i>
                        Save Changes

                    </button>


                    <a href="{{ route('student.profile') }}"
                       class="btn btn-outline-secondary px-5">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

function previewImage(event)
{
    const file = event.target.files[0];

    if (file) {

        document.getElementById('preview').src =
            URL.createObjectURL(file);

    }
}

</script>

@endsection