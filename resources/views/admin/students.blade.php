@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="fw-bold text-success mb-0">
        <i class="bi bi-people-fill me-2"></i>
        Students
    </h2>

</div>


<div class="card border-0 shadow rounded-4">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-success">

                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>University</th>
                        <th>Course</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($students as $student)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>


                            <td class="fw-semibold">

                                <i class="bi bi-person-circle text-success me-1"></i>

                                {{ $student->full_name }}

                            </td>


                            <td>
                                {{ $student->email }}
                            </td>


                            <td>
                                {{ $student->phone }}
                            </td>


                            <td>
                                {{ $student->gender }}
                            </td>


                            <td>
                                {{ $student->university }}
                            </td>


                            <td>
                                {{ $student->course }}
                            </td>


                            {{-- Action --}}
                            <td>

                                <a href="{{ route('admin.students.show', $student->id) }}"
                                   class="btn btn-primary btn-sm">

                                    <i class="bi bi-eye-fill me-1"></i>

                                    View

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="text-center py-5">

                                <i class="bi bi-people fs-1 text-success"></i>

                                <p class="text-muted mt-3 mb-0">
                                    No Students Found
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection