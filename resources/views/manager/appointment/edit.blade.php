@extends('layouts.backend.app')

@section('meta')
    <title>Appointment | Manager</title>
@endsection

@section('content')
    <!--[ Blog Content ] start -->
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Edit Appointment</h4>

                        <div class="page-title-right">
                            <a href="{{ route('manager.appointment') }}" class="btn btn-primary waves-effect waves-light"><i
                                    class="fas fa-reply-all"></i> Back to list</a>
                        </div>

                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <div class="row">
                <div class="col-xl-12">

                    <form action="{{ route('manager.appointment.update', $appointment->id) }}" method="POST"
                        enctype="multipart/form-data" class="needs-validation" novalidate>
                        @method('PATCH')
                        @csrf
                        <input type="hidden" name="id" value="{{ $appointment['id'] }}">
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
                                                            <option value="{{ $patient->id }}"
                                                                {{ $appointment->patient_id == $patient->id ? 'selected' : '' }}>
                                                                {{ $patient->name }} [{{ $patient->patient_id }}]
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
                                                            <option value="{{ $doctor->id }}"
                                                                {{ $appointment->doctor_id == $doctor->id ? 'selected' : '' }}>
                                                                {{ $doctor->name }}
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
                                                            <option value="{{ $department->id }}"
                                                                {{ $appointment->department_id == $department->id ? 'selected' : '' }}>
                                                                {{ $department->name }}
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
                                                        class="form-control" value="{{ $appointment->date }}" required />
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
                                                        <option value="Pending"
                                                            {{ $appointment->status == 'pending' ? 'selected' : '' }}>
                                                            Pending
                                                        </option>
                                                        <option value="Complete"
                                                            {{ $appointment->status == 'complete' ? 'selected' : '' }}>
                                                            Complete
                                                        </option>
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
                                                        <option value="paid"
                                                            {{ $appointment->payment_status == 'paid' ? 'selected' : '' }}>
                                                            Paid</option>
                                                        <option value="unpaid"
                                                            {{ $appointment->payment_status == 'unpaid' ? 'selected' : '' }}>
                                                            Unpaid</option>
                                                    </select>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4" id="remark"
                                                style="display: {{ $appointment->payment_status == 'unpaid' ? 'block' : 'none' }};">
                                                <div class="form-group">
                                                    <label for="remark" class="form-label fw-bold">Remark:</label>
                                                    <input type="text" id="remark" name="remark"
                                                        value="{{ $appointment->remark }}" class="form-control"
                                                        placeholder="Enter Remark" />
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
                                                {{-- <div class="form-group">
                                                    <label class="form-label fw-bold">Documents Image:</label>
                                                    <input type="file" id="input-file-now" name="document"
                                                        data-default-file="{{ asset('storage/appointment/' . $appointment->document) }}"
                                                        class="dropify" />
                                                </div> --}}
                                                <!-- Upload New Documents -->
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Upload More Documents:</label>
                                                    <input type="file" name="document[]" class="form-control dropify"
                                                        data-allowed-file-extensions="jpg jpeg png gif pdf" multiple>
                                                </div>

                                                <!-- Show Existing Documents -->
                                                <div class="form-group mt-2">
                                                    <label class="form-label fw-bold">Existing Documents:</label>
                                                    <div class="d-flex flex-wrap">
                                                        @if ($appointment->document)
                                                            @foreach (json_decode($appointment->document) as $doc)
                                                                <div class="me-2 mb-2">
                                                                    <img src="{{ asset('storage/appointment/' . $doc) }}"
                                                                        width="80" height="80" alt="Document"
                                                                        style="object-fit:cover;">
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <p>No documents uploaded.</p>
                                                        @endif
                                                    </div>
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
        $(window).on('load', function() {
            ClassicEditor.create(document.querySelector('#description'))
                .catch(error => {
                    console.error(error);
                });
        });

        $(document).ready(function() {
            $('.dropify').dropify();
        });
    </script>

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
