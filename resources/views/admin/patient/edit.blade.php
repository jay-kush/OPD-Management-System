@extends('layouts.backend.app')

@section('meta')
    <title>Patient | Admin</title>
@endsection

@section('style')
    
@endsection
@section('content')
    <!--[ Blog Content ] start -->
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Edit Patient</h4>

                        <div class="page-title-right">
                            <a href="{{ route('admin.patient') }}" class="btn btn-primary waves-effect waves-light"><i
                                    class="fas fa-reply-all"></i> Back to list</a>
                        </div>

                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->

            <div class="row">
                <div class="col-xl-12">

                    <form action="{{ route('admin.patient.update', $patient->id) }}" method="POST"
                        enctype="multipart/form-data" class="needs-validation" novalidate>
                        @method('PATCH')
                        @csrf
                        <input type="hidden" name="id" value="{{ $patient['id'] }}">
                        <div class="row">
                            <div class="col-lg-8">

                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Patient Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="name" class="form-label fw-bold">Patient Name <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="text" id="name" name="name" class="form-control"
                                                        placeholder="Enter Patient Name" value="{{ $patient->name }}"
                                                        required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="mobile" class="form-label fw-bold">Mobile No.: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="text" id="mobile" name="mobile" class="form-control"
                                                        placeholder="Enter Mobile Number" value="{{ $patient->mobile }}"
                                                        required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            {{-- <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="age" class="form-label fw-bold">DOB: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="date" id="age" name="age" class="form-control"
                                                        placeholder="Example: 40" value="{{ $patient->age }}" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div> --}}

                                            <!-- DOB -->
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="fw-bold">DOB <sup class="text-danger">*</sup></label>
                                                    <input type="date" id="age" name="age"
                                                        value="{{ $patient->age }}" class="form-control" required>
                                                </div>
                                            </div>

                                            <!-- Age -->
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label class="fw-bold">Age (Years) <sup
                                                            class="text-danger">*</sup></label>
                                                    <input type="number" id="dob" class="form-control"
                                                        placeholder="Enter ddob">
                                                </div>
                                            </div>

                                            {{-- <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="weight" class="form-label fw-bold">Weight:</label>
                                                    <input type="text" id="weight" name="weight" class="form-control"
                                                        placeholder="Enter Weight" value="{{ $patient->weight }}" />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div> --}}
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="temperature" class="form-label fw-bold">Temperature:</label>
                                                    <input type="text" id="temperature" name="temperature"
                                                        class="form-control" placeholder="°F"
                                                        value="{{ $patient->temperature }}" />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="gender" class="form-label fw-bold">Gender: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <select name="gender" id="gender" class="form-select" required>
                                                        <option value="">Select Gender</option>
                                                        <option value="male"
                                                            {{ $patient->gender == 'male' ? 'selected' : '' }}>Male</option>
                                                        <option value="female"
                                                            {{ $patient->gender == 'female' ? 'selected' : '' }}>Female
                                                        </option>
                                                    </select>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label fw-bold">Email ID:</label>
                                                    <input type="email" id="email" name="email"
                                                        class="form-control" placeholder="Enter Email ID "
                                                        value="{{ $patient->email }}" />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="address" class="form-label">Address:</label>
                                                    <textarea name="address" id="address" class="form-control" placeholder="Enter address. . . ">{{ $patient->address }}</textarea>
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
                                        <h4 class="card-title mb-0">Upload Photo</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label class="form-label fw-bold">Patient Photo:</label>
                                                    <input type="file" id="input-file-now" name="document"
                                                        data-allowed-file-extensions="jpg jpeg png gif pdf"
                                                        data-max-file-size="2M"
                                                        data-default-file="{{ asset($patient->document) }}"
                                                        class="dropify" />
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

            const dobInput = document.getElementById("age");
            const ageInput = document.getElementById("dob");

            function calculateAge(dobValue) {
                const dob = new Date(dobValue);
                const today = new Date();

                let age = today.getFullYear() - dob.getFullYear();
                const m = today.getMonth() - dob.getMonth();

                if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                return age;
            }

            // 🔥 AUTO-FILL AGE WHEN EDIT PAGE LOADS
            if (dobInput.value) {
                ageInput.value = calculateAge(dobInput.value);
            }

            // Optional: DOB change → Age update
            dobInput.addEventListener("change", function() {
                ageInput.value = calculateAge(this.value);
            });
        });
    </script>
@endsection
