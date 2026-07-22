@extends('layouts.owner')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold text-success mb-1">
                <i class="bi bi-pencil-square me-2"></i>
                Edit Boarding
            </h2>

            <p class="text-muted mb-0">
                Update your boarding place information.
            </p>
        </div>

        <a href="{{ route('owner.boardings') }}"
           class="btn btn-outline-secondary rounded-pill px-4">

            <i class="bi bi-arrow-left me-1"></i>
            Back

        </a>

    </div>


    {{-- INFO MESSAGE --}}
    <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">

        <i class="bi bi-info-circle-fill me-2"></i>

        After updating this boarding, the status will change to
        <strong>Pending</strong> for admin approval.

    </div>


    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())

        <div class="alert alert-danger rounded-3">

            <h6 class="fw-bold">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                Please correct the following errors:
            </h6>

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <form action="{{ route('owner.boarding.update', $boarding->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')


        <div class="card border-0 shadow rounded-4">

            <div class="card-body p-4 p-lg-5">


                {{-- CURRENT IMAGE --}}
                <div class="text-center mb-5">

                    <h5 class="fw-bold text-success mb-3">
                        Boarding Image
                    </h5>


                    @if($boarding->image)

                        <img src="{{ asset('storage/' . $boarding->image) }}"
                             id="imagePreview"
                             class="current-image"
                             alt="{{ $boarding->boarding_name }}">

                    @else

                        <div id="noImageBox"
                             class="no-image-box mx-auto">

                            <i class="bi bi-image"></i>

                        </div>

                        <img id="imagePreview"
                             class="current-image d-none"
                             alt="Image Preview">

                    @endif


                    <div class="mt-3">

                        <label for="image"
                               class="btn btn-outline-success rounded-pill px-4">

                            <i class="bi bi-camera-fill me-1"></i>
                            Change Image

                        </label>

                        <input type="file"
                               name="image"
                               id="image"
                               class="d-none"
                               accept="image/jpeg,image/png,image/jpg"
                               onchange="previewImage(event)">

                    </div>

                    <small class="text-muted d-block mt-2">
                        Leave empty if you do not want to change the current image.
                    </small>

                </div>


                <hr class="mb-4">


                <div class="row g-4">


                    {{-- BOARDING NAME --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Boarding Name
                        </label>

                        <input type="text"
                               name="boarding_name"
                               class="form-control form-control-lg"
                               value="{{ old('boarding_name', $boarding->boarding_name) }}"
                               required>

                    </div>


                    {{-- OWNER NAME --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Owner Name
                        </label>

                        <input type="text"
                               name="owner_name"
                               class="form-control form-control-lg"
                               value="{{ old('owner_name', $boarding->owner_name) }}"
                               required>

                    </div>


                    {{-- EMAIL --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control form-control-lg"
                               value="{{ old('email', $boarding->email) }}"
                               required>

                    </div>


                    {{-- PHONE --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Phone
                        </label>

                        <input type="text"
                               name="phone"
                               class="form-control form-control-lg"
                               value="{{ old('phone', $boarding->phone) }}"
                               required>

                    </div>


                    {{-- LOCATION --}}
                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Location
                        </label>

                        <input type="text"
                               name="location"
                               class="form-control form-control-lg"
                               value="{{ old('location', $boarding->location) }}"
                               required>

                    </div>


                    {{-- PRICE --}}
                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Monthly Price (Rs.)
                        </label>

                        <input type="number"
                               name="price"
                               class="form-control form-control-lg"
                               min="0"
                               step="0.01"
                               value="{{ old('price', $boarding->price) }}"
                               required>

                    </div>


                    {{-- ROOMS --}}
                    <div class="col-md-3">

                        <label class="form-label fw-semibold">
                            Available Rooms
                        </label>

                        <input type="number"
                               name="available_rooms"
                               class="form-control form-control-lg"
                               min="0"
                               value="{{ old('available_rooms', $boarding->available_rooms) }}"
                               required>

                    </div>

                </div>


                <hr class="my-5">


                {{-- FACILITIES --}}
                <h5 class="fw-bold text-success mb-2">

                    <i class="bi bi-stars me-1"></i>
                    Facilities

                </h5>

                <p class="text-muted mb-4">
                    Select the facilities available at your boarding place.
                </p>


                @php

                    $selectedFacilities = old(
                        'facilities',
                        $boarding->facilities
                            ? explode(',', $boarding->facilities)
                            : []
                    );

                    $selectedFacilities = array_map(
                        'trim',
                        $selectedFacilities
                    );

                @endphp


                <div class="facility-box">

                    <div class="row g-3">


                        {{-- MEALS / FOOD --}}
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-option">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Meals / Food"
                                       {{ in_array('Meals / Food', $selectedFacilities) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-cup-hot-fill"></i>
                                    Meals / Food
                                </span>

                            </label>

                        </div>


                        {{-- PARKING --}}
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-option">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Parking"
                                       {{ in_array('Parking', $selectedFacilities) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-car-front-fill"></i>
                                    Parking
                                </span>

                            </label>

                        </div>


                        {{-- ATTACHED BATHROOM --}}
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-option">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Attached Bathroom"
                                       {{ in_array('Attached Bathroom', $selectedFacilities) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-droplet-fill"></i>
                                    Attached Bathroom
                                </span>

                            </label>

                        </div>


                        {{-- FAN --}}
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-option">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Fan"
                                       {{ in_array('Fan', $selectedFacilities) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-fan"></i>
                                    Fan
                                </span>

                            </label>

                        </div>


                        {{-- STUDY TABLE --}}
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-option">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Study Table"
                                       {{ in_array('Study Table', $selectedFacilities) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-lamp-fill"></i>
                                    Study Table
                                </span>

                            </label>

                        </div>


                        {{-- BED & FURNITURE --}}
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-option">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Bed & Furniture"
                                       {{ in_array('Bed & Furniture', $selectedFacilities) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-house-door-fill"></i>
                                    Bed & Furniture
                                </span>

                            </label>

                        </div>


                        {{-- LAUNDRY --}}
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-option">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Laundry Facility"
                                       {{ in_array('Laundry Facility', $selectedFacilities) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-basket-fill"></i>
                                    Laundry Facility
                                </span>

                            </label>

                        </div>


                        {{-- KITCHEN --}}
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-option">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Kitchen Access"
                                       {{ in_array('Kitchen Access', $selectedFacilities) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-fire"></i>
                                    Kitchen Access
                                </span>

                            </label>

                        </div>


                        {{-- CCTV --}}
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-option">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="CCTV / Security"
                                       {{ in_array('CCTV / Security', $selectedFacilities) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-shield-check"></i>
                                    CCTV / Security
                                </span>

                            </label>

                        </div>


                        {{-- WATER --}}
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-option">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Water Supply"
                                       {{ in_array('Water Supply', $selectedFacilities) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-water"></i>
                                    Water Supply
                                </span>

                            </label>

                        </div>


                        {{-- ELECTRICITY --}}
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-option">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Electricity"
                                       {{ in_array('Electricity', $selectedFacilities) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-lightning-charge-fill"></i>
                                    Electricity
                                </span>

                            </label>

                        </div>

                    </div>

                </div>


                <hr class="my-5">


                {{-- DESCRIPTION --}}
                <div class="mb-4">

                    <label class="form-label fw-bold">
                        Description
                    </label>

                    <textarea name="description"
                              rows="6"
                              class="form-control"
                              required>{{ old('description', $boarding->description) }}</textarea>

                </div>


                {{-- BUTTONS --}}
                <div class="d-flex justify-content-end gap-2 flex-wrap">

                    <a href="{{ route('owner.boardings') }}"
                       class="btn btn-outline-secondary rounded-pill px-4">

                        Cancel

                    </a>


                    <button type="submit"
                            class="btn btn-success rounded-pill px-5">

                        <i class="bi bi-check-circle-fill me-1"></i>

                        Update Boarding

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>


<style>

.current-image {
    width: 320px;
    height: 210px;
    max-width: 100%;
    object-fit: cover;
    border-radius: 18px;
    border: 4px solid #ffffff;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.no-image-box {
    width: 320px;
    height: 210px;
    max-width: 100%;
    background: #eaf7ef;
    color: #198754;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 60px;
}

.form-control,
.form-select {
    border-radius: 10px;
}

.form-control:focus,
.form-select:focus {
    border-color: #198754;
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.15);
}

.facility-box {
    background: #f8faf9;
    border: 1px solid #e2e8e5;
    padding: 20px;
    border-radius: 15px;
}

.facility-option {
    display: block;
    cursor: pointer;
}

.facility-option input {
    display: none;
}

.facility-option span {
    min-height: 52px;
    background: #ffffff;
    border: 2px solid #e3e8e5;
    border-radius: 10px;
    padding: 10px 13px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: 0.25s;
    font-size: 14px;
}

.facility-option span i {
    color: #198754;
    font-size: 18px;
}

.facility-option span:hover {
    border-color: #198754;
    background: #f3fff7;
}

.facility-option input:checked + span {
    background: #e8f7ef;
    color: #146c43;
    border-color: #198754;
    font-weight: 600;
}

</style>


<script>

function previewImage(event) {

    const file = event.target.files[0];

    if (file) {

        const preview = document.getElementById('imagePreview');

        const noImageBox = document.getElementById('noImageBox');

        preview.src = URL.createObjectURL(file);

        preview.classList.remove('d-none');

        if (noImageBox) {
            noImageBox.style.display = 'none';
        }
    }
}

</script>

@endsection