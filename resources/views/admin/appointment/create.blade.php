@extends('layouts.backend.app')

@section('meta')
    <title>Appointment | Admin</title>
@endsection

@section('content')
    <!--[ Page Content ] start -->
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Add Appointment</h4>

                        <div class="page-title-right">
                            <a href="{{ route('admin.appointment') }}" class="btn btn-primary waves-effect waves-light"><i
                                    class="fas fa-reply-all"></i> Back to list</a>
                        </div>

                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <div class="row">
                <div class="col-xl-12">

                    <form action="{{ route('admin.appointment.store') }}" method="POST" enctype="multipart/form-data"
                        class="needs-validation" novalidate>
                        @csrf
                        <div class="row">
                            <div class="col-lg-8">

                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Appointment Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="" class="form-label fw-bold">Patient: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <select name="patient_id" id="" class="form-select select2"
                                                        required>
                                                        <option value="">Select Patient</option>
                                                        @foreach ($patients as $patient)
                                                            <option value="{{ $patient->id }}">{{ $patient->name }}
                                                                [{{ $patient->patient_id }}]
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="" class="form-label fw-bold">Doctor: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <select name="doctor_id" id="" class="form-select select2"
                                                        required>
                                                        <option value="">Select Doctor</option>
                                                        @foreach ($doctors as $doctor)
                                                            <option value="{{ $doctor->id }}">{{ $doctor->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="" class="form-label fw-bold">Department: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <select name="department_id" id="" class="form-select select2"
                                                        required>
                                                        <option value="">Select Department</option>
                                                        @foreach ($departments as $department)
                                                            <option value="{{ $department->id }}">{{ $department->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="date" class="form-label fw-bold">Select Date & Time:
                                                        <sup class="text-danger fs-5">*</sup> :</label>
                                                    <input type="datetime-local" id="date" name="date"
                                                        class="form-control" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="name" class="form-label fw-bold">Status: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <select name="status" id="name" class="form-select" required>
                                                        <option value="">Select Status</option>
                                                        <option value="pending">Pending</option>
                                                        <option value="complete">Complete</option>
                                                    </select>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2">
                                                <div class="form-group">
                                                    <label for="payment_status" class="form-label fw-bold">Payment Status:
                                                        <sup class="text-danger fs-5">*</sup> :</label>
                                                    <select name="payment_status" id="payment_status" class="form-select"
                                                        required>
                                                        <option value="">Select Status</option>
                                                        <option value="paid">Paid</option>
                                                        <option value="unpaid">Unpaid</option>
                                                    </select>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4" id="remark" style="display: none;">
                                                <div class="form-group">
                                                    <label for="remark" class="form-label fw-bold">Remark:</label>
                                                    <input type="text" id="remark" name="remark"
                                                        class="form-control" placeholder="Enter Remark" />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <!-- end card -->

                            </div>

                            <div class="col-lg-4">

                                <!-- [ Advance Configuration ] Start -->
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Upload Documents</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Documents Image:</label>
                                                    {{-- <input type="file" id="input-file-now" name="document"
                                                        class="dropify" /> --}}
                                                    <input type="file" name="document[]" class="dropify"
                                                        data-allowed-file-extensions="jpg jpeg png gif pdf" multiple />
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-12">
                                <div class="card action-btn text-strat">
                                    <div class="card-body p-2">
                                        <button type="submit" class="btn btn-success m-0">Submit</button>
                                        <button type="reset"
                                            class="btn btn-warning waves-effect waves-light">Clear</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </form>

                </div> <!-- end col -->
            </div> <!-- end row -->

        </div>
        <!-- container-fluid -->
    </div>
@endsection


@section('script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const statusSelect = document.getElementById("payment_status");
            const remarkField = document.getElementById("remark");
            const remarkInput = remarkField.querySelector("input");

            statusSelect.addEventListener("change", function() {
                if (this.value === "unpaid") {
                    remarkInput.value = "";
                    remarkField.style.display = "block";
                } else {
                    remarkInput.value = "";
                    remarkField.style.display = "none";
                }
            });
        });
    </script>
@endsection
