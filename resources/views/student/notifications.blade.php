@extends('layouts.student')

@section('content')

<div class="container">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold text-success mb-1">
                <i class="bi bi-bell-fill me-2"></i>
                My Notifications
            </h2>

            <p class="text-muted mb-0">
                View your latest booking updates and notifications.
            </p>
        </div>

        <a href="{{ route('student.dashboard') }}"
           class="btn btn-outline-success">

            <i class="bi bi-arrow-left me-1"></i>
            Dashboard

        </a>

    </div>


    <!-- NOTIFICATIONS -->

    @if($notifications->count())

        <div class="row">

            @foreach($notifications as $notification)

                <div class="col-12 mb-3">

                    <div class="card border-0 shadow-sm rounded-4">

                        <div class="card-body p-4">

                            <div class="d-flex align-items-start">

                                <!-- ICON -->

                                <div class="me-3">

                                    @if($notification->type == 'approved')

                                        <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center"
                                             style="width:55px; height:55px;">

                                            <i class="bi bi-check-circle-fill fs-4"></i>

                                        </div>

                                    @elseif($notification->type == 'rejected')

                                        <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center"
                                             style="width:55px; height:55px;">

                                            <i class="bi bi-x-circle-fill fs-4"></i>

                                        </div>

                                    @else

                                        <div class="bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center"
                                             style="width:55px; height:55px;">

                                            <i class="bi bi-send-check-fill fs-4"></i>

                                        </div>

                                    @endif

                                </div>


                                <!-- CONTENT -->

                                <div class="flex-grow-1">

                                    <div class="d-flex justify-content-between align-items-start">

                                        <h5 class="fw-bold mb-2">
                                            {{ $notification->title }}
                                        </h5>

                                        @if(!$notification->is_read)

                                            <span class="badge bg-success">
                                                New
                                            </span>

                                        @endif

                                    </div>

                                    <p class="text-muted mb-2">
                                        {{ $notification->message }}
                                    </p>

                                    <small class="text-secondary">

                                        <i class="bi bi-clock me-1"></i>

                                        {{ $notification->created_at->diffForHumans() }}

                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body text-center py-5">

                <i class="bi bi-bell-slash text-muted"
                   style="font-size:60px;"></i>

                <h4 class="fw-bold mt-3">
                    No Notifications Yet
                </h4>

                <p class="text-muted mb-0">
                    Your booking updates will appear here.
                </p>

            </div>

        </div>

    @endif

</div>

@endsection