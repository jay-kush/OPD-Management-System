@extends('layouts.backend.app')

@section('meta')
    <title>
        Appointment | Admin</title>
@endsection

@section('content')
    <!--[ Blog Content ] start -->
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Appointments History</h4>

                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card border">
                        <div class="card-body">
                            <form method="GET" action="{{ route('doctor.appointment-history') }}" class="mb-3">
                                <div class="row mb-2">

                                    <div class="form-group col-md-3">
                                        <input type="text" name="search" class="form-control"
                                            placeholder="Search Patient Name or ID" value="{{ request('search') }}">
                                    </div>

                                    <!-- Department -->
                                    <div class="form-group col-md-3">
                                        <select name="department_id" class="form-control">
                                            <option value="">Select Department</option>
                                            @foreach ($departments as $dept)
                                                <option value="{{ $dept->id }}"
                                                    {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                                    {{ $dept->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-3">
                                        <input type="date" name="date_from" class="form-control"
                                            value="{{ request('date_from') }}" placeholder="Select Date">
                                    </div>

                                </div>

                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('doctor.appointment-history') }}" class="btn btn-secondary">Reset</a>
                            </form>
                            <table class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th class="col-1">Sr.No.</th>
                                        <th>Patient ID</th>
                                        <th>Patient Name</th>
                                        <th>Time</th>
                                        <th>Date</th>
                                        <th>Images</th>
                                        <th>Status</th>
                                        <th class="col-1 text-center">Action</th>
                                    </tr>
                                </thead>


                                <tbody>
                                    @foreach ($appointments as $key => $appointment)
                                        <tr>
                                            {{-- <td>{{ $key + 1 }}</td> --}}
                                            <td>{{ ($appointments->currentPage() - 1) * $appointments->perPage() + $key + 1 }}
                                            </td>
                                            <td>{{ $appointment->patient->patient_id }}</td>
                                            <td class="text-wrap"><a style="font-size: 16px; font-weight: bold;"
                                                    href="{{ route('doctor.appointment.show', $appointment->id) }}">{{ $appointment->patient->name ?? 'null' }}</a>
                                            </td>
                                            @php
                                                $dateTime = \Carbon\Carbon::parse($appointment->date);
                                            @endphp
                                            <td>{{ $dateTime->format('h:i A') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($appointment->date)->format('d-m-Y') }}</td>
                                            <td>
                                                {{-- @if ($appointment->document)
                                                    @foreach (json_decode($appointment->document) as $doc)
                                                        <img src="{{ asset('storage/appointment/' . $doc) }}"
                                                            alt="Document" width="60" height="60" class="me-1 mb-1">
                                                    @endforeach
                                                @else
                                                    No image
                                                @endif --}}
                                                <a href="{{ route('doctor.appointment.downloadDocuments', $appointment->id) }}"
                                                    class="btn btn-success">
                                                    Download
                                                </a>
                                            </td>
                                            <td>
                                                <form method="POST"
                                                    action="{{ route('doctor.statusToggle1', $appointment->id) }}">
                                                    @csrf
                                                    <select name="status" onchange="this.form.submit()"
                                                        class="form-select">
                                                        <option value="pending"
                                                            {{ $appointment->status == 'pending' ? 'selected' : '' }}>
                                                            Pending
                                                        </option>
                                                        <option value="complete"
                                                            {{ $appointment->status == 'complete' ? 'selected' : '' }}>
                                                            Complete
                                                        </option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('doctor.appointment.show', $appointment->id) }}"
                                                    class="btn btn-soft-info btn-sm waves-effect waves-light"><i
                                                        class="fa fa-eye font-size-16" style="padding: 1px 0 1px 0;"
                                                        aria-hidden="true"></i></a>
                                                <a href="javascript:void(0);"
                                                    class="btn btn-soft-danger btn-sm waves-effect waves-light sa-delete"
                                                    title="Delete Brand" data-id="{{ $appointment->id }}"
                                                    data-link="/doctor/appointment/delete/"><i
                                                        class="bx bx-trash font-size-16"></i></a>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Custom Pagination -->
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-end">
                                    @if ($appointments->onFirstPage())
                                        <li class="page-item disabled">
                                            <a class="page-link" tabindex="-1">Previous</a>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $appointments->previousPageUrl() }}">Previous</a>
                                        </li>
                                    @endif

                                    @foreach ($appointments->links()->elements[0] as $page => $url)
                                        <li class="page-item {{ $appointments->currentPage() === $page ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach

                                    @if ($appointments->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $appointments->nextPageUrl() }}">Next</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <a class="page-link">Next</a>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div> <!-- end col -->

            </div>

        </div>
    </div>
@endsection
