@extends('layouts.owner')

@section('content')

<style>
/* ========================================
   PAGE HEADER
======================================== */

.page-title {
    color: #087F7B;
    font-weight: 800;
}

.page-title i {
    color: #0F9D98;
}


/* ========================================
   BACK BUTTON
======================================== */

.btn-back {
    background: #64748B;
    color: #FFFFFF;
    border: none;
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: #475569;
    color: #FFFFFF;
    transform: translateY(-2px);
}


/* ========================================
   MAIN FORM CARD
======================================== */

.boarding-form-card {
    background: #FFFFFF;
    border: 1px solid #E2F1F0 !important;
    border-radius: 20px !important;

    box-shadow:
        0 12px 35px rgba(8, 127, 123, 0.10) !important;

    overflow: hidden;
}


/* ========================================
   FORM LABEL
======================================== */

.form-label {
    color: #0B1F3A;
}


/* ========================================
   FORM INPUT
======================================== */

.form-control {
    min-height: 50px;
    border: 1px solid #D7E5E5;
    border-radius: 10px;
    padding: 10px 14px;
    transition: all 0.3s ease;
}

textarea.form-control {
    min-height: 130px;
}

.form-control:focus {
    border-color: #0F9D98;

    box-shadow:
        0 0 0 .2rem rgba(15, 157, 152, 0.15);
}


/* ========================================
   FACILITY TITLE
======================================== */

.facility-title {
    color: #0B1F3A;
    font-size: 17px;
}

.facility-title i {
    color: #0F9D98;
}


/* ========================================
   FACILITY BOX
======================================== */

.facility-box {
    background: #F8FCFC;

    border: 1px solid #E2F1F0;

    border-radius: 15px;

    padding: 20px;
}


/* ========================================
   FACILITY ITEMS
======================================== */

.facility-item {
    display: block;
    cursor: pointer;
}

.facility-item input {
    display: none;
}

.facility-item span {
    display: flex;
    align-items: center;

    gap: 8px;

    min-height: 50px;

    padding: 10px 14px;

    background: #FFFFFF;

    border: 2px solid #E2F1F0;

    border-radius: 10px;

    font-size: 14px;

    color: #334155;

    transition: all 0.3s ease;
}

.facility-item span i {
    color: #087F7B;
    font-size: 18px;
}

.facility-item span:hover {
    border-color: #0F9D98;

    background: #F1FAF9;

    transform: translateY(-2px);

    box-shadow:
        0 5px 15px rgba(8, 127, 123, 0.10);
}

.facility-item input:checked + span {
    background: #D9F4F2;

    border-color: #0F9D98;

    color: #087F7B;

    font-weight: 700;

    box-shadow:
        0 5px 15px rgba(8, 127, 123, 0.12);
}

.facility-item input:checked + span i {
    color: #087F7B;
}


/* ========================================
   SUBMIT BUTTON
======================================== */

.btn-submit-boarding {
    background: linear-gradient(
        135deg,
        #0F9D98,
        #087F7B
    );

    color: #FFFFFF;

    border: none;

    border-radius: 10px;

    padding: 11px 25px;

    font-weight: 600;

    transition: all 0.3s ease;
}

.btn-submit-boarding:hover {
    background: #066B68;

    color: #FFFFFF;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(8, 127, 123, 0.22);
}


/* ========================================
   RESPONSIVE
======================================== */

@media(max-width: 768px) {

    .page-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 15px;
    }

    .btn-back {
        width: 100%;
        text-align: center;
    }

    .boarding-form-card .card-body {
        padding: 25px 18px !important;
    }

    .facility-box {
        padding: 15px;
    }

    .submit-area {
        text-align: center !important;
    }

    .btn-submit-boarding {
        width: 100%;
    }
}
</style>


<div class="container-fluid">


    <!-- ========================================
         PAGE HEADER
    ========================================= -->

    <div class="d-flex justify-content-between align-items-center mb-4 page-header">

        <h2 class="page-title mb-0">

            <i class="bi bi-house-add-fill me-2"></i>

            Add New Boarding

        </h2>


        <a href="{{ route('owner.dashboard') }}"
           class="btn btn-back">

            <i class="bi bi-arrow-left me-1"></i>

            Back

        </a>

    </div>



    <!-- ========================================
         VALIDATION ERRORS
    ========================================= -->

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



    <!-- ========================================
         FORM
    ========================================= -->

    <form action="{{ route('owner.boarding.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="boardingForm">

        @csrf


        <div class="card boarding-form-card">

            <div class="card-body p-4">

                <div class="row">


                    <!-- BOARDING NAME -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">

                            Boarding Name

                        </label>

                        <input type="text"
                               name="boarding_name"
                               value="{{ old('boarding_name') }}"
                               class="form-control @error('boarding_name') is-invalid @enderror"
                               placeholder="Enter boarding name"
                               required>

                        @error('boarding_name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    <!-- OWNER NAME -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">

                            Owner Name

                        </label>

                        <input type="text"
                               name="owner_name"
                               value="{{ old('owner_name', session('owner_name')) }}"
                               class="form-control @error('owner_name') is-invalid @enderror"
                               placeholder="Enter owner name"
                               required>

                        @error('owner_name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    <!-- EMAIL -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">

                            Email

                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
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

                        <label class="form-label fw-semibold">

                            Phone

                        </label>

                        <input type="text"
                               name="phone"
                               value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="Enter phone number"
                               required>

                        @error('phone')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    <!-- LOCATION -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">

                            Location

                        </label>

                        <input type="text"
                               name="location"
                               value="{{ old('location') }}"
                               class="form-control @error('location') is-invalid @enderror"
                               placeholder="Enter boarding location"
                               required>

                        @error('location')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    <!-- MONTHLY PRICE -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">

                            Monthly Price (Rs.)

                        </label>

                        <input type="number"
                               name="price"
                               value="{{ old('price') }}"
                               class="form-control @error('price') is-invalid @enderror"
                               placeholder="Enter monthly price"
                               min="0"
                               required>

                        @error('price')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    <!-- AVAILABLE ROOMS -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">

                            Available Rooms

                        </label>

                        <input type="number"
                               name="available_rooms"
                               value="{{ old('available_rooms') }}"
                               class="form-control @error('available_rooms') is-invalid @enderror"
                               placeholder="Enter available room count"
                               min="0"
                               required>

                        @error('available_rooms')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    <!-- BOARDING IMAGE -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">

                            Boarding Image

                        </label>

                        <input type="file"
                               name="image"
                               class="form-control @error('image') is-invalid @enderror"
                               accept="image/*">

                        @error('image')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    <!-- ========================================
                         FACILITIES
                    ========================================= -->

                    <div class="col-12 mb-4">

                        <label class="form-label fw-bold mb-3 facility-title">

                            <i class="bi bi-stars me-1"></i>

                            Available Facilities

                        </label>


                        <div class="facility-box">

                            <div class="row g-3">


                                <!-- MEALS / FOOD -->

                                <div class="col-lg-3 col-md-4 col-sm-6">

                                    <label class="facility-item">

                                        <input type="checkbox"
                                               name="facilities[]"
                                               value="Meals / Food"
                                               {{ in_array('Meals / Food', old('facilities', [])) ? 'checked' : '' }}>

                                        <span>

                                            <i class="bi bi-cup-hot-fill"></i>

                                            Meals / Food

                                        </span>

                                    </label>

                                </div>



                                <!-- PARKING -->

                                <div class="col-lg-3 col-md-4 col-sm-6">

                                    <label class="facility-item">

                                        <input type="checkbox"
                                               name="facilities[]"
                                               value="Parking"
                                               {{ in_array('Parking', old('facilities', [])) ? 'checked' : '' }}>

                                        <span>

                                            <i class="bi bi-car-front-fill"></i>

                                            Parking

                                        </span>

                                    </label>

                                </div>



                                <!-- ATTACHED BATHROOM -->

                                <div class="col-lg-3 col-md-4 col-sm-6">

                                    <label class="facility-item">

                                        <input type="checkbox"
                                               name="facilities[]"
                                               value="Attached Bathroom"
                                               {{ in_array('Attached Bathroom', old('facilities', [])) ? 'checked' : '' }}>

                                        <span>

                                            <i class="bi bi-droplet-fill"></i>

                                            Attached Bathroom

                                        </span>

                                    </label>

                                </div>



                                <!-- FAN -->

                                <div class="col-lg-3 col-md-4 col-sm-6">

                                    <label class="facility-item">

                                        <input type="checkbox"
                                               name="facilities[]"
                                               value="Fan"
                                               {{ in_array('Fan', old('facilities', [])) ? 'checked' : '' }}>

                                        <span>

                                            <i class="bi bi-fan"></i>

                                            Fan

                                        </span>

                                    </label>

                                </div>



                                <!-- STUDY TABLE -->

                                <div class="col-lg-3 col-md-4 col-sm-6">

                                    <label class="facility-item">

                                        <input type="checkbox"
                                               name="facilities[]"
                                               value="Study Table"
                                               {{ in_array('Study Table', old('facilities', [])) ? 'checked' : '' }}>

                                        <span>

                                            <i class="bi bi-lamp-fill"></i>

                                            Study Table

                                        </span>

                                    </label>

                                </div>



                                <!-- BED & FURNITURE -->

                                <div class="col-lg-3 col-md-4 col-sm-6">

                                    <label class="facility-item">

                                        <input type="checkbox"
                                               name="facilities[]"
                                               value="Bed & Furniture"
                                               {{ in_array('Bed & Furniture', old('facilities', [])) ? 'checked' : '' }}>

                                        <span>

                                            <i class="bi bi-house-door-fill"></i>

                                            Bed & Furniture

                                        </span>

                                    </label>

                                </div>



                                <!-- LAUNDRY -->

                                <div class="col-lg-3 col-md-4 col-sm-6">

                                    <label class="facility-item">

                                        <input type="checkbox"
                                               name="facilities[]"
                                               value="Laundry Facility"
                                               {{ in_array('Laundry Facility', old('facilities', [])) ? 'checked' : '' }}>

                                        <span>

                                            <i class="bi bi-basket-fill"></i>

                                            Laundry Facility

                                        </span>

                                    </label>

                                </div>



                                <!-- KITCHEN ACCESS -->

                                <div class="col-lg-3 col-md-4 col-sm-6">

                                    <label class="facility-item">

                                        <input type="checkbox"
                                               name="facilities[]"
                                               value="Kitchen Access"
                                               {{ in_array('Kitchen Access', old('facilities', [])) ? 'checked' : '' }}>

                                        <span>

                                            <i class="bi bi-fire"></i>

                                            Kitchen Access

                                        </span>

                                    </label>

                                </div>



                                <!-- CCTV -->

                                <div class="col-lg-3 col-md-4 col-sm-6">

                                    <label class="facility-item">

                                        <input type="checkbox"
                                               name="facilities[]"
                                               value="CCTV / Security"
                                               {{ in_array('CCTV / Security', old('facilities', [])) ? 'checked' : '' }}>

                                        <span>

                                            <i class="bi bi-shield-check"></i>

                                            CCTV / Security

                                        </span>

                                    </label>

                                </div>



                                <!-- WATER SUPPLY -->

                                <div class="col-lg-3 col-md-4 col-sm-6">

                                    <label class="facility-item">

                                        <input type="checkbox"
                                               name="facilities[]"
                                               value="Water Supply"
                                               {{ in_array('Water Supply', old('facilities', [])) ? 'checked' : '' }}>

                                        <span>

                                            <i class="bi bi-water"></i>

                                            Water Supply

                                        </span>

                                    </label>

                                </div>



                                <!-- ELECTRICITY -->

                                <div class="col-lg-3 col-md-4 col-sm-6">

                                    <label class="facility-item">

                                        <input type="checkbox"
                                               name="facilities[]"
                                               value="Electricity"
                                               {{ in_array('Electricity', old('facilities', [])) ? 'checked' : '' }}>

                                        <span>

                                            <i class="bi bi-lightning-charge-fill"></i>

                                            Electricity

                                        </span>

                                    </label>

                                </div>


                            </div>

                        </div>

                    </div>



                    <!-- DESCRIPTION -->

                    <div class="col-12 mb-3">

                        <label class="form-label fw-semibold">

                            Description

                        </label>

                        <textarea name="description"
                                  rows="5"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Enter boarding description"
                                  required>{{ old('description') }}</textarea>

                        @error('description')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                </div>



                <!-- ========================================
                     SUBMIT BUTTON
                ========================================= -->

                <div class="text-end mt-3 submit-area">

                    <button type="submit"
                            id="submitBtn"
                            class="btn btn-submit-boarding">

                        <i class="bi bi-check-circle me-1"></i>

                        Submit Boarding

                    </button>

                </div>


            </div>

        </div>

    </form>

</div>


<script>
/* ========================================
   SUBMIT BUTTON LOADING
======================================== */

const boardingForm =
    document.getElementById('boardingForm');

if (boardingForm) {

    boardingForm.addEventListener('submit', function() {

        const submitBtn =
            document.getElementById('submitBtn');

        submitBtn.disabled = true;

        submitBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Submitting...
        `;

    });

}
</script>

@endsection