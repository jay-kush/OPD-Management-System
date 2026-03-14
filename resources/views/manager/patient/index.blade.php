@extends('layouts.backend.app')

@section('meta')
    <title>Patient | Manager</title>
@endsection

@section('content')
    <!--[ Blog Content ] start -->
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">All Patients</h4>
                        <div class="page-title-right">
                            <a href="{{ route('manager.patient.create') }}"
                                class="btn btn-primary waves-effect waves-light"><i class="fas fa-plus"></i> Add
                                New Patient</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card border">
                        <div class="card-body">
                            <form method="GET" action="{{ route('manager.patient') }}" class="mb-3">
                                <div class="row mb-2">
                                    <div class="form-group col-md-4">
                                        <input type="text" name="search" class="form-control"
                                            placeholder="Search by Name or Patient ID" value="{{ request('search') }}">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <input type="date" name="date" class="form-control"
                                            value="{{ request('date') }}">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="{{ route('manager.patient') }}" class="btn btn-secondary">Reset</a>
                            </form>
                            <table class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th class="col-1">Sr.No.</th>
                                        <th>Patient ID</th>
                                        <th>Patient Name</th>
                                        <th>Patient Email ID</th>
                                        <th>Patient Mobile No.</th>
                                        <th class="col-1 text-center">Action</th>
                                    </tr>
                                </thead>


                                <tbody>
                                    @foreach ($patients as $key => $patient)
                                        <tr>
                                            {{-- <td>{{ $key + 1 }}</td> --}}
                                            <td>{{ ($patients->currentPage() - 1) * $patients->perPage() + $key + 1 }}
                                            </td>
                                            <td class="text-wrap">{{ $patient->patient_id }}</td>
                                            <td class="text-wrap">{{ $patient->name }}</td>
                                            <td>{{ $patient->email }}</td>
                                            <td>{{ $patient->mobile }}</td>
                                            <td class="text-center">
                                                <a href="{{ 'patient/' . $patient->id . '/edit' }}"
                                                    class="btn btn-soft-info btn-sm waves-effect waves-light"><i
                                                        class="bx bx-pencil font-size-16"></i></a>
                                                <a href="javascript:void(0);"
                                                    class="btn btn-soft-danger btn-sm waves-effect waves-light sa-delete"
                                                    title="Delete Brand" data-id="{{ $patient->id }}"
                                                    data-link="/manager/patient/delete/"><i
                                                        class="bx bx-trash font-size-16"></i></a>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Custom Pagination -->
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-end">
                                    @if ($patients->onFirstPage())
                                        <li class="page-item disabled">
                                            <a class="page-link" tabindex="-1">Previous</a>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $patients->previousPageUrl() }}">Previous</a>
                                        </li>
                                    @endif

                                    @foreach ($patients->links()->elements[0] as $page => $url)
                                        <li class="page-item {{ $patients->currentPage() === $page ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach

                                    @if ($patients->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $patients->nextPageUrl() }}">Next</a>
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
