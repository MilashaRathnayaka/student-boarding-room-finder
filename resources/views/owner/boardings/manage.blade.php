@extends('layouts.owner')

@section('content')

<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold text-success mb-1">
                <i class="bi bi-gear-fill me-2"></i>
                Manage Boarding
            </h2>

            <p class="text-muted mb-0">
                Manage and update all information related to your boarding place.
            </p>
        </div>

        <a href="{{ route('owner.boardings') }}"
           class="btn btn-outline-secondary rounded-pill px-4">

            <i class="bi bi-arrow-left me-1"></i>

            Back to My Boardings

        </a>

    </div>


    <!-- Status Card -->

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body d-flex justify-content-between align-items-center">

            <div>

                <h5 class="mb-1 fw-bold">

                    {{ $boarding->boarding_name }}

                </h5>

                <small class="text-muted">

                    Current Boarding Status

                </small>

            </div>

            <div>

                @if($boarding->status=='approved')

                    <span class="badge bg-success px-4 py-2">

                        Approved

                    </span>

                @elseif($boarding->status=='pending')

                    <span class="badge bg-warning text-dark px-4 py-2">

                        Pending

                    </span>

                @else

                    <span class="badge bg-danger px-4 py-2">

                        Rejected

                    </span>

                @endif

            </div>

        </div>

    </div>


    <!-- Warning -->

    <div class="alert alert-warning">

        <i class="bi bi-info-circle-fill me-2"></i>

        Any changes you make will send this boarding back to the Admin for approval.

    </div>


    @if ($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

    @endif


    <form action="{{ route('owner.boarding.update',$boarding->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @method('PUT')


        <div class="card border-0 shadow rounded-4">

            <div class="card-body p-4">


                <!-- Boarding Image -->

                <div class="text-center mb-5">

                    @if($boarding->image)

                        <img src="{{ asset('storage/'.$boarding->image) }}"
                             id="imagePreview"
                             class="img-fluid rounded shadow"
                             style="max-width:350px;">

                    @else

                        <img id="imagePreview"
                             class="img-fluid rounded shadow d-none"
                             style="max-width:350px;">

                    @endif


                    <div class="mt-3">

                        <label for="image"
                               class="btn btn-success rounded-pill">

                            <i class="bi bi-camera-fill me-1"></i>

                            Change Image

                        </label>

                        <input type="file"
                               id="image"
                               name="image"
                               class="d-none"
                               onchange="previewImage(event)">

                    </div>

                </div>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Boarding Name

                        </label>

                        <input type="text"
                               name="boarding_name"
                               class="form-control"
                               value="{{ old('boarding_name',$boarding->boarding_name) }}">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Owner Name

                        </label>

                        <input type="text"
                               name="owner_name"
                               class="form-control"
                               value="{{ old('owner_name',$boarding->owner_name) }}">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Email

                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email',$boarding->email) }}">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Phone

                        </label>

                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone',$boarding->phone) }}">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Location

                        </label>

                        <input type="text"
                               name="location"
                               class="form-control"
                               value="{{ old('location',$boarding->location) }}">

                    </div>


                    <div class="col-md-3 mb-3">

                        <label class="form-label">

                            Monthly Price

                        </label>

                        <input type="number"
                               name="price"
                               class="form-control"
                               value="{{ old('price',$boarding->price) }}">

                    </div>


                    <div class="col-md-3 mb-3">

                        <label class="form-label">

                            Available Rooms

                        </label>

                        <input type="number"
                               name="available_rooms"
                               class="form-control"
                               value="{{ old('available_rooms',$boarding->available_rooms) }}">

                    </div>

                </div>

                <hr class="my-5">
                                {{-- FACILITIES --}}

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

                    $facilities = [
                        'Meals / Food',
                        'Parking',
                        'Attached Bathroom',
                        'Fan',
                        'Study Table',
                        'Bed & Furniture',
                        'Laundry Facility',
                        'Kitchen Access',
                        'CCTV / Security',
                        'Water Supply',
                        'Electricity'
                    ];
                @endphp

                <h4 class="fw-bold text-success mb-3">
                    Facilities
                </h4>

                <div class="row mb-5">

                    @foreach($facilities as $facility)

                    <div class="col-md-4 col-lg-3 mb-3">

                        <div class="form-check">

                            <input class="form-check-input"
                                   type="checkbox"
                                   name="facilities[]"
                                   value="{{ $facility }}"
                                   id="{{ Str::slug($facility) }}"
                                   {{ in_array($facility,$selectedFacilities) ? 'checked' : '' }}>

                            <label class="form-check-label"
                                   for="{{ Str::slug($facility) }}">

                                {{ $facility }}

                            </label>

                        </div>

                    </div>

                    @endforeach

                </div>


                {{-- DESCRIPTION --}}

                <div class="mb-5">

                    <label class="form-label fw-bold">

                        Description

                    </label>

                    <textarea
                        name="description"
                        rows="6"
                        class="form-control"
                        required>{{ old('description',$boarding->description) }}</textarea>

                </div>


                {{-- BUTTONS --}}

                <div class="d-flex justify-content-between flex-wrap gap-3">

                    <button
                        type="submit"
                        form="delete-boarding-form"
                        class="btn btn-danger rounded-pill px-4">

                        <i class="bi bi-trash-fill me-1"></i>

                        Delete Boarding

                    </button>


                    <div>

                        <a href="{{ route('owner.boardings') }}"
                           class="btn btn-outline-secondary rounded-pill px-4">

                            Cancel

                        </a>

                        <button
                            type="submit"
                            class="btn btn-success rounded-pill px-5">

                            <i class="bi bi-check-circle-fill me-1"></i>

                            Save Changes

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>

    <form id="delete-boarding-form"
          action="{{ route('owner.boarding.delete', $boarding->id) }}"
          method="POST"
          style="display: none;"
          onsubmit="return confirm('Are you sure you want to delete this boarding?')">
        @csrf
        @method('DELETE')
    </form>

</div>



<style>

.form-control{
    border-radius:10px;
}

.form-control:focus{

    border-color:#198754;

    box-shadow:0 0 0 .2rem rgba(25,135,84,.15);

}

.form-check{

    background:#f8f9fa;

    padding:15px;

    border-radius:10px;

}

</style>


<script>

function previewImage(event){

    const file = event.target.files[0];

    if(file){

        const preview=document.getElementById('imagePreview');

        preview.src=URL.createObjectURL(file);

        preview.classList.remove('d-none');

    }

}

</script>

@endsection