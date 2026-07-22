@extends('layouts.admin')

@section('content')

<style>
    .messages-header {
        margin-bottom: 28px;
    }

    .messages-header h2 {
        color: #0B1F3A;
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .messages-header p {
        color: #6B7280;
        margin: 0;
    }

    .messages-card {
        background: #FFFFFF;
        border: none;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(8, 127, 123, 0.10);
    }

    .messages-card-header {
        background: #087F7B;
        color: #FFFFFF;
        padding: 18px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .messages-card-header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
    }

    .message-count {
        background: rgba(255, 255, 255, 0.18);
        padding: 6px 13px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .messages-table {
        margin: 0;
    }

    .messages-table thead th {
        background: #F0FAF9;
        color: #087F7B;
        border: none;
        padding: 16px 18px;
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
    }

    .messages-table tbody td {
        padding: 16px 18px;
        vertical-align: middle;
        border-color: #E8F1F0;
        color: #374151;
        font-size: 14px;
    }

    .messages-table tbody tr {
        transition: 0.2s;
    }

    .messages-table tbody tr:hover {
        background: #F8FCFC;
    }

    .user-badge {
        display: inline-block;
        background: #D9F4F2;
        color: #087F7B;
        border-radius: 20px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .btn-view-message {
        background: #087F7B;
        color: #FFFFFF;
        border: none;
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-view-message:hover {
        background: #066B68;
        color: #FFFFFF;
        transform: translateY(-1px);
    }

    .empty-messages {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-messages i {
        font-size: 55px;
        color: #A7DCD9;
        display: block;
        margin-bottom: 15px;
    }

    .empty-messages h5 {
        color: #0B1F3A;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .empty-messages p {
        color: #6B7280;
        margin: 0;
    }

    /* MODAL */

    .message-modal .modal-content {
        border: none;
        border-radius: 18px;
        overflow: hidden;
    }

    .message-modal .modal-header {
        background: #087F7B;
        color: #FFFFFF;
        border: none;
        padding: 18px 22px;
    }

    .message-modal .modal-title {
        font-weight: 700;
    }

    .message-modal .btn-close {
        filter: brightness(0) invert(1);
    }

    .message-modal .modal-body {
        padding: 25px;
    }

    .message-detail {
        background: #F5FBFB;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 14px;
    }

    .message-detail label {
        display: block;
        color: #087F7B;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }

    .message-detail p {
        color: #374151;
        margin: 0;
        line-height: 1.7;
        word-break: break-word;
    }

    .message-content-box {
        background: #FFFFFF;
        border: 1px solid #DCEBEA;
        border-left: 4px solid #0F9D98;
        border-radius: 10px;
        padding: 18px;
        line-height: 1.8;
        color: #374151;
        white-space: pre-wrap;
    }

    @media(max-width: 768px) {
        .messages-header h2 {
            font-size: 25px;
        }
    }
</style>


<div class="messages-header">

    <h2>
        <i class="bi bi-envelope-fill me-2"></i>
        Contact Messages
    </h2>

    <p>
        View messages submitted through the website contact form.
    </p>

</div>


<div class="messages-card">

    <div class="messages-card-header">

        <h5>
            <i class="bi bi-inbox-fill me-2"></i>
            Inbox
        </h5>

        <span class="message-count">
            {{ $contacts->count() }} Messages
        </span>

    </div>


    @if($contacts->count() > 0)

        <div class="table-responsive">

            <table class="table messages-table">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>User Type</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>

                </thead>


                <tbody>

                    @foreach($contacts as $contact)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>


                            <td>

                                <div class="fw-semibold">
                                    {{ $contact->name }}
                                </div>

                                <small class="text-muted">
                                    {{ $contact->email }}
                                </small>

                            </td>


                            <td>

                                <span class="user-badge">
                                    {{ $contact->user_type }}
                                </span>

                            </td>


                            <td>
                                {{ $contact->subject }}
                            </td>


                            <td>

                                {{ $contact->created_at->format('M d, Y') }}

                                <br>

                                <small class="text-muted">
                                    {{ $contact->created_at->format('h:i A') }}
                                </small>

                            </td>


                            <td>

                                <button
                                    type="button"
                                    class="btn btn-view-message"
                                    data-bs-toggle="modal"
                                    data-bs-target="#messageModal{{ $contact->id }}"
                                >

                                    <i class="bi bi-eye-fill me-1"></i>

                                    View

                                </button>

                            </td>

                        </tr>


                        <!-- MESSAGE MODAL -->

                        <div
                            class="modal fade message-modal"
                            id="messageModal{{ $contact->id }}"
                            tabindex="-1"
                            aria-hidden="true"
                        >

                            <div class="modal-dialog modal-dialog-centered modal-lg">

                                <div class="modal-content">


                                    <div class="modal-header">

                                        <h5 class="modal-title">

                                            <i class="bi bi-envelope-open-fill me-2"></i>

                                            Message Details

                                        </h5>


                                        <button
                                            type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"
                                        ></button>

                                    </div>


                                    <div class="modal-body">


                                        <div class="row g-3">


                                            <div class="col-md-6">

                                                <div class="message-detail">

                                                    <label>
                                                        Sender Name
                                                    </label>

                                                    <p>
                                                        {{ $contact->name }}
                                                    </p>

                                                </div>

                                            </div>


                                            <div class="col-md-6">

                                                <div class="message-detail">

                                                    <label>
                                                        User Type
                                                    </label>

                                                    <p class="text-capitalize">
                                                        {{ $contact->user_type }}
                                                    </p>

                                                </div>

                                            </div>


                                            <div class="col-md-6">

                                                <div class="message-detail">

                                                    <label>
                                                        Email Address
                                                    </label>

                                                    <p>
                                                        {{ $contact->email }}
                                                    </p>

                                                </div>

                                            </div>


                                            <div class="col-md-6">

                                                <div class="message-detail">

                                                    <label>
                                                        Date & Time
                                                    </label>

                                                    <p>
                                                        {{ $contact->created_at->format('M d, Y - h:i A') }}
                                                    </p>

                                                </div>

                                            </div>


                                            <div class="col-12">

                                                <div class="message-detail">

                                                    <label>
                                                        Subject
                                                    </label>

                                                    <p>
                                                        {{ $contact->subject }}
                                                    </p>

                                                </div>

                                            </div>


                                            <div class="col-12">

                                                <label class="fw-bold mb-2"
                                                       style="color:#087F7B;">

                                                    Message

                                                </label>


                                                <div class="message-content-box">{{ $contact->message }}</div>

                                            </div>


                                        </div>


                                    </div>


                                </div>

                            </div>

                        </div>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="empty-messages">

            <i class="bi bi-inbox"></i>

            <h5>
                No Messages Yet
            </h5>

            <p>
                Contact form messages will appear here.
            </p>

        </div>

    @endif

</div>

@endsection