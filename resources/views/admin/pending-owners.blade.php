@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-success">
        <i class="bi bi-person-badge-fill"></i>
        Pending Boarding Owners
    </h2>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card shadow border-0 rounded-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Email / Phone</th>
                        <th>NIC</th>
                        <th>Address</th>
                        <th>Documents</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($owners as $owner)
                    <tr>
                        <td>
                            <span class="fw-bold text-dark">{{ $owner->full_name }}</span>
                        </td>
                        <td>
                            <code class="text-secondary">{{ $owner->username }}</code>
                        </td>
                        <td>
                            <div class="mb-1"><i class="bi bi-envelope me-1 text-success"></i>{{ $owner->email }}</div>
                            <div><i class="bi bi-telephone me-1 text-success"></i>{{ $owner->phone }}</div>
                        </td>
                        <td>
                            <span class="badge bg-secondary px-2 py-1">{{ $owner->nic }}</span>
                        </td>
                        <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $owner->address }}
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                @if($owner->gn_certificate)
                                    <a href="{{ asset('storage/' . $owner->gn_certificate) }}" target="_blank" class="btn btn-outline-success btn-xs text-start py-0 px-2" style="font-size: 13px;">
                                        <i class="bi bi-file-earmark-pdf me-1"></i> GN Certificate
                                    </a>
                                @endif
                                @if($owner->residence_certificate)
                                    <a href="{{ asset('storage/' . $owner->residence_certificate) }}" target="_blank" class="btn btn-outline-success btn-xs text-start py-0 px-2" style="font-size: 13px;">
                                        <i class="bi bi-file-earmark-pdf me-1"></i> Residence Cert.
                                    </a>
                                @endif
                                @if($owner->police_report)
                                    <a href="{{ asset('storage/' . $owner->police_report) }}" target="_blank" class="btn btn-outline-success btn-xs text-start py-0 px-2" style="font-size: 13px;">
                                        <i class="bi bi-file-earmark-pdf me-1"></i> Police Report
                                    </a>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.approve.owner', $owner->id) }}" class="btn btn-success btn-sm px-3">
                                    Approve
                                </a>
                                <a href="{{ route('admin.reject.owner', $owner->id) }}" class="btn btn-danger btn-sm px-3">
                                    Reject
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-person-check fs-2 d-block mb-2 text-success"></i>
                            No Pending Owners
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
