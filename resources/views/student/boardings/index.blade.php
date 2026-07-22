@extends('layouts.student')

@section('content')

<div class="container py-4">

    <!-- PAGE TITLE -->
    <div class="text-center mb-5">

        <h2 class="fw-bold text-success">
            <i class="bi bi-search me-2"></i>
            Find Your Boarding Place
        </h2>

        <p class="text-muted mb-0">
            Search boarding places based on your preferred location,
            budget and facilities.
        </p>

    </div>


    <!-- SEARCH SECTION -->
    <div class="card shadow border-0 rounded-4 mb-5">

        <div class="card-body p-4">

            <h5 class="fw-bold text-success mb-4">
                <i class="bi bi-funnel-fill me-2"></i>
                Search Boardings
            </h5>


            <form action="{{ route('boardings.index') }}"
                  method="GET">


                <!-- MAIN SEARCH FIELDS -->
                <div class="row g-3">


                    <!-- LOCATION -->
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label fw-semibold">
                            Location
                        </label>

                        <input type="text"
                               name="location"
                               value="{{ request('location') }}"
                               class="form-control"
                               placeholder="Enter location">

                    </div>


                    <!-- MIN PRICE -->
                    <div class="col-lg-2 col-md-6">

                        <label class="form-label fw-semibold">
                            Min Price
                        </label>

                        <input type="number"
                               name="min_price"
                               value="{{ request('min_price') }}"
                               class="form-control"
                               min="0"
                               placeholder="Rs. 0">

                    </div>


                    <!-- MAX PRICE -->
                    <div class="col-lg-2 col-md-6">

                        <label class="form-label fw-semibold">
                            Max Price
                        </label>

                        <input type="number"
                               name="price"
                               value="{{ request('price') }}"
                               class="form-control"
                               min="0"
                               placeholder="Rs. 15000">

                    </div>


                    <!-- BOARDING NAME -->
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label fw-semibold">
                            Boarding Name
                        </label>

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control"
                               placeholder="Search boarding">

                    </div>


                    <!-- SEARCH BUTTON -->
                    <div class="col-lg-2 col-md-12 d-grid">

                        <label class="form-label d-none d-lg-block">
                            &nbsp;
                        </label>

                        <button type="submit"
                                class="btn btn-success">

                            <i class="bi bi-search me-1"></i>
                            Search

                        </button>

                    </div>

                </div>


                <hr class="my-4">


                <!-- FACILITIES TITLE -->
                <div class="d-flex justify-content-between align-items-center mb-3">

                    <label class="fw-bold mb-0">
                        <i class="bi bi-stars text-success me-1"></i>
                        Select Facilities
                    </label>

                    <a href="{{ route('boardings.index') }}"
                       class="btn btn-sm btn-outline-secondary rounded-pill px-3">

                        <i class="bi bi-arrow-clockwise me-1"></i>
                        Reset Filters

                    </a>

                </div>


                <!-- FACILITY FILTERS -->
                <div class="facility-filter-box">

                    <div class="row g-3">


                        <!-- MEALS / FOOD -->
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-filter">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Meals / Food"
                                       {{ in_array('Meals / Food', request('facilities', [])) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-cup-hot-fill"></i>
                                    Meals / Food
                                </span>

                            </label>

                        </div>


                        <!-- PARKING -->
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-filter">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Parking"
                                       {{ in_array('Parking', request('facilities', [])) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-car-front-fill"></i>
                                    Parking
                                </span>

                            </label>

                        </div>


                        <!-- ATTACHED BATHROOM -->
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-filter">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Attached Bathroom"
                                       {{ in_array('Attached Bathroom', request('facilities', [])) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-droplet-fill"></i>
                                    Attached Bathroom
                                </span>

                            </label>

                        </div>


                        <!-- FAN -->
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-filter">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Fan"
                                       {{ in_array('Fan', request('facilities', [])) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-fan"></i>
                                    Fan
                                </span>

                            </label>

                        </div>


                        <!-- STUDY TABLE -->
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-filter">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Study Table"
                                       {{ in_array('Study Table', request('facilities', [])) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-lamp-fill"></i>
                                    Study Table
                                </span>

                            </label>

                        </div>


                        <!-- BED & FURNITURE -->
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-filter">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Bed & Furniture"
                                       {{ in_array('Bed & Furniture', request('facilities', [])) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-house-door-fill"></i>
                                    Bed & Furniture
                                </span>

                            </label>

                        </div>


                        <!-- LAUNDRY -->
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-filter">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Laundry Facility"
                                       {{ in_array('Laundry Facility', request('facilities', [])) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-basket-fill"></i>
                                    Laundry Facility
                                </span>

                            </label>

                        </div>


                        <!-- KITCHEN -->
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-filter">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Kitchen Access"
                                       {{ in_array('Kitchen Access', request('facilities', [])) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-fire"></i>
                                    Kitchen Access
                                </span>

                            </label>

                        </div>


                        <!-- CCTV -->
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-filter">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="CCTV / Security"
                                       {{ in_array('CCTV / Security', request('facilities', [])) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-shield-check"></i>
                                    CCTV / Security
                                </span>

                            </label>

                        </div>


                        <!-- WATER SUPPLY -->
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-filter">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Water Supply"
                                       {{ in_array('Water Supply', request('facilities', [])) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-water"></i>
                                    Water Supply
                                </span>

                            </label>

                        </div>


                        <!-- ELECTRICITY -->
                        <div class="col-lg-3 col-md-4 col-sm-6">

                            <label class="facility-filter">

                                <input type="checkbox"
                                       name="facilities[]"
                                       value="Electricity"
                                       {{ in_array('Electricity', request('facilities', [])) ? 'checked' : '' }}>

                                <span>
                                    <i class="bi bi-lightning-charge-fill"></i>
                                    Electricity
                                </span>

                            </label>

                        </div>


                    </div>

                </div>


                <!-- MOBILE SEARCH BUTTON -->
                <div class="d-grid mt-4">

                    <button type="submit"
                            class="btn btn-success rounded-pill">

                        <i class="bi bi-funnel-fill me-1"></i>
                        Apply Filters

                    </button>

                </div>

            </form>

        </div>

    </div>


    <!-- RESULTS HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h4 class="fw-bold mb-0">
            Available Boardings
        </h4>

        <span class="badge bg-success rounded-pill px-3 py-2">
            {{ $boardings->count() }} Results
        </span>

    </div>


    <!-- BOARDING CARDS -->
    <div class="row g-4">

        @forelse($boardings as $boarding)

            <div class="col-lg-4 col-md-6">

                <div class="card boarding-card shadow-sm border-0 rounded-4 h-100">


                    <!-- IMAGE -->
                    @if($boarding->image)

                        <img src="{{ asset('storage/' . $boarding->image) }}"
                             class="card-img-top boarding-image"
                             alt="{{ $boarding->boarding_name }}">

                    @else

                        <div class="no-boarding-image">

                            <i class="bi bi-house-door-fill"></i>

                        </div>

                    @endif


                    <!-- CARD BODY -->
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-3">
                            {{ $boarding->boarding_name }}
                        </h4>


                        <p class="mb-2">

                            <i class="bi bi-geo-alt-fill text-danger me-2"></i>

                            {{ $boarding->location }}

                        </p>


                        <p class="fw-bold text-success mb-3">

                            <i class="bi bi-cash-stack me-2"></i>

                            Rs. {{ number_format($boarding->price, 2) }}

                            <span class="text-muted fw-normal small">
                                / month
                            </span>

                        </p>


                        <!-- FACILITIES -->
                        @if($boarding->facilities)

                            <div class="boarding-facilities mb-3">

                                @foreach(array_slice(explode(',', $boarding->facilities), 0, 4) as $facility)

                                    <span class="badge boarding-facility-badge">
                                        {{ trim($facility) }}
                                    </span>

                                @endforeach

                            </div>

                        @endif


                        <p class="text-muted description-text">

                            {{ \Illuminate\Support\Str::limit($boarding->description, 100) }}

                        </p>

                    </div>


                    <!-- CARD FOOTER -->
                    <div class="card-footer bg-white border-0 p-4 pt-0">

                        <a href="{{ route('boardings.show', $boarding->id) }}"
                           class="btn btn-success w-100 rounded-pill">

                            <i class="bi bi-eye-fill me-1"></i>
                            View Details

                        </a>

                    </div>

                </div>

            </div>


        @empty


            <!-- NO RESULTS -->
            <div class="col-12">

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body text-center py-5">

                        <div class="no-result-icon mx-auto mb-3">

                            <i class="bi bi-search"></i>

                        </div>

                        <h4 class="fw-bold">
                            No Boarding Places Found
                        </h4>

                        <p class="text-muted">
                            Try changing your location, price range or facility filters.
                        </p>

                        <a href="{{ route('boardings.index') }}"
                           class="btn btn-success rounded-pill px-4">

                            Reset Search

                        </a>

                    </div>

                </div>

            </div>


        @endforelse

    </div>

</div>


<style>

.facility-filter-box {
    background: #f8faf9;
    border: 1px solid #e2e8e5;
    border-radius: 15px;
    padding: 20px;
}

.facility-filter {
    display: block;
    cursor: pointer;
}

.facility-filter input {
    display: none;
}

.facility-filter span {
    min-height: 48px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    background: #ffffff;
    border: 2px solid #e3e8e5;
    border-radius: 10px;
    font-size: 14px;
    transition: 0.3s;
}

.facility-filter span i {
    color: #198754;
    font-size: 18px;
}

.facility-filter span:hover {
    border-color: #198754;
    background: #f1fff6;
}

.facility-filter input:checked + span {
    background: #e8f7ef;
    border-color: #198754;
    color: #146c43;
    font-weight: 600;
}

.boarding-card {
    overflow: hidden;
    transition: 0.3s;
}

.boarding-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12) !important;
}

.boarding-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.no-boarding-image {
    width: 100%;
    height: 220px;
    background: #eaf7ef;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #198754;
    font-size: 60px;
}

.boarding-facilities {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}

.boarding-facility-badge {
    background: #e8f7ef;
    color: #198754;
    border: 1px solid #b9e4cc;
    border-radius: 20px;
    padding: 6px 9px;
    font-size: 11px;
}

.description-text {
    line-height: 1.6;
    min-height: 50px;
}

.no-result-icon {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: #eaf7ef;
    color: #198754;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
}

</style>

@endsection