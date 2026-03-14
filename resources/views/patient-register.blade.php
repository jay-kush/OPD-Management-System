<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration Form</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            margin-bottom: 20px;
        }

        .form-label sup {
            top: -0.5em;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <form action="{{ route('patient.register') }}" method="POST" enctype="multipart/form-data"
            class="needs-validation" novalidate>
            @csrf
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Patient Registration</h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-lg-6">
                                    <label for="name" class="form-label fw-bold">Patient Name <sup
                                            class="text-danger">*</sup></label>
                                    <input type="text" id="name" name="name" class="form-control"
                                        placeholder="Enter Patient Name" required>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">This field is required.</div>
                                </div>

                                <div class="col-lg-4">
                                    <label for="mobile" class="form-label fw-bold">Mobile No. <sup
                                            class="text-danger">*</sup></label>
                                    <input type="text" id="mobile" name="mobile" class="form-control"
                                        placeholder="Enter Mobile Number" maxlength="10" required>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">This field is required.</div>
                                </div>

                                <div class="col-lg-6">
                                    <label for="age" class="form-label fw-bold">Age <sup
                                            class="text-danger">*</sup></label>
                                    <input type="date" id="age" name="age" class="form-control"
                                        placeholder="Example: 25" required>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">This field is required.</div>
                                </div>

                                <div class="col-lg-4">
                                    <label for="weight" class="form-label fw-bold">Weight</label>
                                    <input type="text" id="weight" name="weight" class="form-control"
                                        placeholder="Enter Weight">
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">This field is required.</div>
                                </div>

                                <div class="col-lg-6">
                                    <label for="temperature" class="form-label fw-bold">Temperature</label>
                                    <input type="text" id="temperature" name="temperature" class="form-control"
                                        placeholder="°C">
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">This field is required.</div>
                                </div>

                                <div class="col-lg-4">
                                    <label for="gender" class="form-label fw-bold">Gender <sup
                                            class="text-danger">*</sup></label>
                                    <select name="gender" id="gender" class="form-select" required>
                                        <option value="">Select Gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">This field is required.</div>
                                </div>

                                <div class="col-lg-6">
                                    <label for="email" class="form-label fw-bold">Email ID</label>
                                    <input type="email" id="email" name="email" class="form-control"
                                        placeholder="Enter Email ID">
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">This field is required.</div>
                                </div>

                                <div class="col-lg-12">
                                    <label for="description" class="form-label">Address</label>
                                    <textarea name="address" id="description" class="form-control" placeholder="Enter address..." rows="3"></textarea>
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">This field is required.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h4 class="mb-0">Upload Photo</h4>
                        </div>
                        <div class="card-body">
                            <label class="form-label fw-bold">Patient Photo</label>
                            <input type="file" name="document" class="dropify"
                                data-allowed-file-extensions="jpg jpeg png gif pdf" data-max-file-size="2M">
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body d-flex justify-content-start gap-2">
                            <button type="submit" class="btn btn-success">Submit</button>
                            <button type="reset" class="btn btn-warning">Clear</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
