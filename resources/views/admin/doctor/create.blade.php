@extends('layouts.backend.app')

@section('meta')
    <title>Doctor | New</title>
@endsection

@section('content')
    <!--[ Page Content ] start -->
    <div class="page-content">
        <div class="container-fluid">

            <!-- [ breadcrumb ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Add New Doctor</h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.doctor.index') }}" class="btn btn-primary waves-effect waves-light"><i
                                    class="fas fa-reply-all"></i> Back to list</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->
            <div class="container">
                <h2>Add New Doctor</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.doctor.store') }}" method="POST">
                    @csrf
                    <div class="form-group col-lg-6">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" />
                    </div>

                    <div class="form-group col-lg-6">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Enter Email">
                    </div>

                    <div class="form-group col-lg-6">
                        <label for="mobile">Mobile No.</label>
                        <input type="tel" name="mobile" id="mobile" class="form-control" maxlength="10"
                            pattern="\d{10}" inputmode="numeric" placeholder="Enter 10-digit mobile number">
                    </div>

                    <div class="form-group col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group auth-pass-inputgroup">
                                <input type="password" name="password" class="form-control" id="password"
                                    placeholder="Enter password" aria-label="Password">
                                <button class="btn btn-light" type="button"
                                    onclick="togglePasswordVisibility('password', 'password-addon1')">
                                    <i class="mdi mdi-eye-outline" id="password-addon1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <div class="input-group auth-pass-inputgroup">
                                <input type="password" name="password_confirmation" class="form-control"
                                    id="confirm-password" placeholder="Confirm password" aria-label="Password">
                                <button class="btn btn-light" type="button"
                                    onclick="togglePasswordVisibility('confirm-password', 'password-addon2')">
                                    <i class="mdi mdi-eye-outline" id="password-addon2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Create User</button>
                </form>
            </div>

        </div>
        <!-- container-fluid -->
    </div>
@endsection


@section('script')
    <script>
        function togglePasswordVisibility(passwordFieldId, iconId) {
            const passwordField = document.getElementById(passwordFieldId);
            const icon = document.getElementById(iconId);
            if (passwordField.type === "password") {
                passwordField.type = "text";
                icon.classList.replace("mdi-eye-outline", "mdi-eye-off-outline");
            } else {
                passwordField.type = "password";
                icon.classList.replace("mdi-eye-off-outline", "mdi-eye-outline");
            }
        }
    </script>

    <script>
        document.getElementById('mobile').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
@endsection
