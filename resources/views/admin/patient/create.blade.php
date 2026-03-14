@extends('layouts.backend.app')

@section('meta')
    <title>Patient | Admin</title>
    <!-- Dropify CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/dropify/dist/css/dropify.min.css">
@endsection

@section('style')
@endsection

@section('content')
    <!--[ Page Content ] start -->
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Add Patient</h4>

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

                    <form action="{{ route('admin.patient.store') }}" method="POST" enctype="multipart/form-data"
                        class="needs-validation" novalidate>
                        @csrf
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
                                                        placeholder="Enter Patient Name" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="mobile" class="form-label fw-bold">Mobile No.: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="text" id="mobile" name="mobile" class="form-control"
                                                        placeholder="Enter Mobile Number" maxlength="10" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>
                                            {{-- <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="age" class="form-label fw-bold">DOB: <sup
                                                            class="text-danger fs-5">*</sup> :</label>
                                                    <input type="date" id="age" name="age" class="form-control"
                                                        placeholder="Example: 25" required />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div> --}}
                                            <!-- DOB -->
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label class="fw-bold">DOB <sup class="text-danger">*</sup></label>
                                                    <input type="date" id="dob" name="age" class="form-control"
                                                        required>
                                                </div>
                                            </div>

                                            <!-- Age -->
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label class="fw-bold">Age (Years) <sup
                                                            class="text-danger">*</sup></label>
                                                    <input type="number" id="age" class="form-control"
                                                        placeholder="Enter age">
                                                </div>
                                            </div>
                                            {{-- <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="weight" class="form-label fw-bold">Weight:</label>
                                                    <input type="text" id="weight" name="weight" class="form-control"
                                                        placeholder="Enter Weight" />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div> --}}
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="temperature" class="form-label fw-bold">Temperature:</label>
                                                    <input type="text" id="temperature" name="temperature"
                                                        class="form-control" placeholder="°F" />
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
                                                        <option value="male">Male</option>
                                                        <option value="female">Female</option>
                                                    </select>
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label fw-bold">Email ID:</label>
                                                    <input type="email" id="email" name="email"
                                                        class="form-control" placeholder="Enter Email ID " />
                                                    <div class="valid-feedback">Looks good!</div>
                                                    <div class="invalid-feedback">This field is required. </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="description" class="form-label">Address:</label>
                                                    <textarea name="address" id="description" class="form-control" placeholder="Enter address. . . "></textarea>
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
                                                    <label class="form-label fw-bold">Patient photo:</label>
                                                    <input type="file" name="document"
                                                        data-allowed-file-extensions="jpg jpeg png gif pdf"
                                                        data-max-file-size="3M" class="dropify" />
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
        const dobInput = document.getElementById("dob");
        const ageInput = document.getElementById("age");

        const yearsSpan = document.getElementById("years");
        const monthsSpan = document.getElementById("months");
        const daysSpan = document.getElementById("days");

        /* DOB → Age */
        dobInput.addEventListener("change", function() {
            const dob = new Date(this.value);
            const today = new Date();

            let years = today.getFullYear() - dob.getFullYear();
            let months = today.getMonth() - dob.getMonth();
            let days = today.getDate() - dob.getDate();

            if (days < 0) {
                months--;
                days += new Date(today.getFullYear(), today.getMonth(), 0).getDate();
            }
            if (months < 0) {
                years--;
                months += 12;
            }

            ageInput.value = years;
            yearsSpan.innerText = years;
            monthsSpan.innerText = months;
            daysSpan.innerText = days;
        });

        /* Age → DOB */
        ageInput.addEventListener("input", function() {
            const age = parseInt(this.value);
            if (isNaN(age)) return;

            const today = new Date();
            const dob = new Date(
                today.getFullYear() - age,
                today.getMonth(),
                today.getDate()
            );

            dobInput.value = dob.toISOString().split("T")[0];

            yearsSpan.innerText = age;
            monthsSpan.innerText = 0;
            daysSpan.innerText = 0;
        });
    </script>
@endsection
