@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h2 class="fw-bold text-success mb-1">
                <i class="bi bi-pencil-square me-2"></i>
                Edit Owner
            </h2>

            <p class="text-muted mb-0">
                Update boarding owner information
            </p>
        </div>

        <a href="{{ route('admin.owners.show', $owner->id) }}"
           class="btn btn-outline-success">

            <i class="bi bi-arrow-left me-1"></i>
            Back

        </a>

    </div>


    @if($errors->any())

        <div class="alert alert-danger rounded-3">

            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                Please check the following information:
            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-success text-white py-3 px-4">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-person-lines-fill me-2"></i>
                Owner Information
            </h5>

        </div>


        <div class="card-body p-4">

            <form action="{{ route('admin.owners.update', $owner->id) }}"
                  method="POST">

                @csrf
                @method('PUT')


                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Full Name
                        </label>

                        <input type="text"
                               name="full_name"
                               class="form-control"
                               value="{{ old('full_name', $owner->full_name) }}"
                               required>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Email Address
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $owner->email) }}"
                               required>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Phone Number
                        </label>

                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone', $owner->phone) }}"
                               required>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            NIC Number
                        </label>

                        <input type="text"
                               name="nic"
                               class="form-control"
                               value="{{ old('nic', $owner->nic) }}"
                               required>

                    </div>


                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            Username
                        </label>

                        <input type="text"
                               name="username"
                               class="form-control"
                               value="{{ old('username', $owner->username) }}"
                               required>

                    </div>


                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Address
                        </label>

                        <textarea name="address"
                                  class="form-control"
                                  rows="3"
                                  required>{{ old('address', $owner->address) }}</textarea>

                    </div>


                    <div class="col-12">

                        <hr>

                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.owners.show', $owner->id) }}"
                               class="btn btn-light border px-4">

                                Cancel

                            </a>

                            <button type="submit"
                                    class="btn btn-success px-4">

                                <i class="bi bi-check-circle-fill me-1"></i>
                                Update Owner

                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection