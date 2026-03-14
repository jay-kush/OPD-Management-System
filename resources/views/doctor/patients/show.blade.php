@extends('layouts.backend.app')

@section('meta')
    <title>Patient Profile | Doctor Dashboard</title>
@endsection

@section('style')
    <style>
        .table th {
            width: 30%;
            vertical-align: middle;
            /* background-color: #f8f9fa; */
        }
    </style>
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Patient Profile</h2>
                <a href="{{ route('doctor.appointment') }}" class="btn btn-primary waves-effect waves-light">Back to List</a>
            </div>

            <div class="row">
                <!-- Patient Basic Info -->
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h3 class="mb-4 text-primary">
                                <i class="fas fa-user-circle me-2"></i>Patient Details
                            </h3>

                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <tr>
                                        <th><i class="fas fa-user me-2 text-secondary"></i>Name</th>
                                        <td>{{ $appointment->patient->name }}</td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-envelope me-2 text-secondary"></i>Email</th>
                                        <td>{{ $appointment->patient->email }}</td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-phone me-2 text-secondary"></i>Phone</th>
                                        <td>+91 {{ $appointment->patient->mobile }}</td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-venus-mars me-2 text-secondary"></i>Gender</th>
                                        <td>{{ ucfirst($appointment->patient->gender) }}</td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-hourglass-half me-2 text-secondary"></i>Age</th>
                                        {{-- <td>{{ $appointment->patient->age }} years</td> --}}
                                        <td id="ageDisplay">Calculating...</td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-weight me-2 text-secondary"></i>Weight</th>
                                        <td>{{ $appointment->patient->weight }} kg</td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-thermometer-half me-2 text-secondary"></i>Temperature</th>
                                        <td>{{ $appointment->patient->temperature }} °F</td>
                                    </tr>
                                    <tr>
                                        <th><i class="fas fa-map-marker-alt me-2 text-secondary"></i>Address</th>
                                        <td>{{ $appointment->patient->address }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                <!-- Optional: Profile Image -->
                {{-- <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <img src="{{ asset('storage/patient/' . $patient->document) ?? asset('assets/admin/images/avatar.png') }}"
                                alt="Patient Avatar" class="img-thumbnail  mb-3"
                                style="width: 170px; height: 170px; border-radius: 50%;">
                            <h5 class="mb-0">{{ $patient->name }}</h5>
                            <p class="text-muted">Patient ID: {{ $patient->id }}</p>
                        </div>
                    </div>
                </div> --}}
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            @if (!empty($patient->document))
                                <img src="{{ asset($patient->document) }}" alt="Patient Document" class="img-thumbnail mb-3"
                                    style="width: 170px; height: 170px; border-radius: 50%;">
                            @else
                                <img src="{{ asset('assets/admin/images/avatar.png') }}" alt="Patient Document"
                                    class="img-thumbnail mb-3" style="width: 170px; height: 170px; border-radius: 50%;">
                            @endif
                            <h5 class="mb-0">{{ $patient->name }}</h5>
                            <p class="text-muted">Patient ID: <b>{{ $patient->patient_id }}</b></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appointment History -->
            <div class="card mt-4 shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Appointment History</h4>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Time</th>
                                <th scope="col">Prescription</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($patient->appointments as $appt)
                                @php $dt = \Carbon\Carbon::parse($appt->date); @endphp
                                @php $prescriptions = $appt->prescriptions; @endphp
                                {{-- @php
                                    $dt = \Carbon\Carbon::parse($appt->date);
                                    $downloadUrl = route('doctor.prescription', $appt->id);
                                    $message =
                                        'Hello, please find your prescription dated ' .
                                        $dt->format('d M Y') .
                                        ' at ' .
                                        $dt->format('h:i A') .
                                        '. You can download it here: ' .
                                        $downloadUrl;
                                    $shareUrl = 'https://wa.me/?text=' . urlencode($message);
                                @endphp --}}
                                <tr>
                                    <td>{{ $dt->format('d M Y') }}</td>
                                    <td>{{ $dt->format('h:i A') }}</td>
                                    <td>
                                        <a href="{{ route('doctor.prescription', ['id' => $appt->id, 'view' => 1]) }}"
                                            class="btn btn-sm btn-info" target="_blank">View</a>

                                        <a href="{{ route('doctor.prescription', $appt->id) }}"
                                            class="btn btn-sm btn-primary">Download</a>
                                        {{-- <a href="{{ $shareUrl }}" target="_blank" class="btn btn-sm btn-success">
                                            Share on WhatsApp
                                        </a> --}}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-muted">No appointments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-9">

                    <div class="card">
                        <div class="card-header">
                            <h2 class="bg-success text-white mb-0 text-center" style="padding: 5px;">Prescription
                                Information</h2>
                        </div>
                        <div class="card-body">
                            {{-- <div class="complaints">
                                <div class="row">
                                    <h5 class="bg-success text-white">Medicines</h5>
                                </div>
                            </div> --}}
                            <form action="{{ route('doctor.prescribe', $appointment->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

                                <div class="allergy">
                                    <div class="row bg-success text-white align-items-center" style="cursor: pointer;"
                                        data-bs-toggle="collapse" href="#section" role="button" aria-expanded="false"
                                        aria-controls="section">
                                        <div class="col">
                                            <h5 class="mb-0">Allergy</h5>
                                        </div>
                                        <div class="col-auto">
                                            <i class="bi bi-chevron-down" id="icon1"></i>
                                        </div>
                                    </div>

                                    <div class="collapse" id="section">
                                        <div class="row mt-2">

                                            <div class="col-md-3 mb-2">
                                                <label class="form-label">Drugs:</label>
                                                <div class="input-group">
                                                    <textarea name="drugs" id="drugsField" class="form-control" rows="2">{{ $appointment->prescriptionData->drugs ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal4" data-type="drugs"
                                                        data-label="Drugs" data-target="#drugsField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="col-md-3 mb-2">
                                                <label class="form-label">Reaction:</label>
                                                <div class="input-group">
                                                    <textarea name="reaction" id="reactionField" class="form-control" rows="2">{{ $appointment->prescriptionData->reaction ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal4"
                                                        data-type="reaction" data-label="Reaction"
                                                        data-target="#reactionField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="col-md-3 mb-2">
                                                <label class="form-label">Intensity:</label>
                                                <div class="input-group">
                                                    <textarea name="intensity" id="intensityField" class="form-control" rows="2">{{ $appointment->prescriptionData->intensity ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal4"
                                                        data-type="intensity" data-label="Intensity"
                                                        data-target="#intensityField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="col-md-3 mb-2">
                                                <label class="form-label">Duration:</label>
                                                <div class="input-group">
                                                    <textarea name="duration" id="durationField" class="form-control" rows="2">{{ $appointment->prescriptionData->duration ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal4"
                                                        data-type="duration" data-label="Duration"
                                                        data-target="#durationField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="col-md-3 mb-2">
                                                <label class="form-label">Informed By:</label>
                                                <div class="input-group">
                                                    <textarea name="informed" id="informedField" class="form-control" rows="2">{{ $appointment->prescriptionData->informed ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal4"
                                                        data-type="informed" data-label="Informed By"
                                                        data-target="#informedField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>


                                <div class="complaints mt-3">
                                    <div class="row bg-success text-white align-items-center" style="cursor: pointer;"
                                        data-bs-toggle="collapse" href="#section1" role="button" aria-expanded="false"
                                        aria-controls="section1">
                                        <div class="col">
                                            <h5 class="mb-0">Chief Complaints</h5>
                                        </div>
                                        <div class="col-auto">
                                            <i class="bi bi-chevron-down" id="icon2"></i>
                                        </div>
                                    </div>

                                    <div class="collapse" id="section1">
                                        <div class="row mt-2">
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Chief Complaints:</label>
                                                <div class="input-group">
                                                    <textarea name="complaints" id="complaintsField" class="form-control" rows="2">{{ $appointment->prescriptionData->complaints ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openComplaintModal"
                                                        data-type="complaints" data-label="Chief Complaints"
                                                        data-target="#complaintsField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label class="form-label">History of Present Illness:</label>
                                                <div class="input-group">
                                                    <textarea name="illness" id="illnessField" class="form-control" rows="2">{{ $appointment->prescriptionData->illness ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openComplaintModal"
                                                        data-type="illness" data-label="illness"
                                                        data-target="#illnessField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- PAST HISTORY SECTION -->
                                <div class="complaints mt-3">
                                    <div class="row bg-success text-white align-items-center" style="cursor: pointer;"
                                        data-bs-toggle="collapse" href="#section2" role="button" aria-expanded="false"
                                        aria-controls="section2">
                                        <div class="col">
                                            <h5 class="mb-0">Past History</h5>
                                        </div>
                                        <div class="col-auto">
                                            <i class="bi bi-chevron-down" id="icon3"></i>
                                        </div>
                                    </div>

                                    <div class="collapse" id="section2">
                                        <div class="row mt-2">
                                            <!-- Past History -->
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Past History:</label>
                                                <div class="input-group">
                                                    <textarea name="past_history" id="pastHistoryField" class="form-control" rows="2">{{ $appointment->prescriptionData->past_history ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal"
                                                        data-type="past_history" data-label="Past History"
                                                        data-target="#pastHistoryField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Personal History -->
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Personal and Socioeconomic History:</label>
                                                <div class="input-group">
                                                    <textarea name="personal_history" id="personalHistoryField" class="form-control" rows="2">{{ $appointment->prescriptionData->personal_history ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal"
                                                        data-type="personal_history" data-label="Personal History"
                                                        data-target="#personalHistoryField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Family History -->
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Family History:</label>
                                                <div class="input-group">
                                                    <textarea name="family_history" id="familyHistory" class="form-control" rows="2">{{ $appointment->prescriptionData->family_history ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal"
                                                        data-type="family_history" data-label="Family History"
                                                        data-target="#familyHistory">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Disease -->
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Disease:</label>
                                                <div class="input-group">
                                                    <textarea name="disease" id="diseaseField" class="form-control" rows="2">{{ $appointment->prescriptionData->disease ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal"
                                                        data-type="disease" data-label="Disease"
                                                        data-target="#diseaseField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Relationship -->
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Relationship:</label>
                                                <div class="input-group">
                                                    <textarea name="relationship" id="relationalField" class="form-control" rows="2">{{ $appointment->prescriptionData->relationship ?? '' }}</textarea>

                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal"
                                                        data-type="relationship" data-label="Relationship"
                                                        data-target="#relationalField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Physical Examination --}}
                                <div class="complaints mt-3">
                                    <div class="row bg-success text-white align-items-center" style="cursor: pointer;"
                                        data-bs-toggle="collapse" href="#section3" role="button" aria-expanded="false"
                                        aria-controls="section3">
                                        <div class="col">
                                            <h5 class="mb-0">Physical Examination</h5>
                                        </div>
                                        <div class="col-auto">
                                            <i class="bi bi-chevron-down" id="icon4"></i>
                                        </div>
                                    </div>
                                    <div class="collapse" id="section3">
                                        <div class="row mt-2">
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Physical Examination:</label>
                                                <div class="input-group">
                                                    <textarea name="physical" id="physicalField" class="form-control" rows="2">{{ $appointment->prescriptionData->physical ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal1"
                                                        data-type="physical" data-label="physical"
                                                        data-target="#physicalField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Systemic Examination:</label>
                                                <div class="input-group">
                                                    <textarea name="systemic" id="systemicField" class="form-control" rows="2">{{ $appointment->prescriptionData->systemic ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal1"
                                                        data-type="systemic" data-label="systemic"
                                                        data-target="#systemicField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="complaints mt-3">
                                    <div class="row bg-success text-white align-items-center" style="cursor: pointer;"
                                        data-bs-toggle="collapse" href="#section8" role="button" aria-expanded="false"
                                        aria-controls="section8">
                                        <div class="col">
                                            <h5 class="mb-0">Investigation</h5>
                                        </div>
                                        <div class="col-auto">
                                            <i class="bi bi-chevron-down" id="icon8"></i>
                                        </div>
                                    </div>

                                    <div class="collapse" id="section8">
                                        <div class="row mt-2">
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Investigation:</label>
                                                <div class="input-group">
                                                    <textarea name="investigation" id="investigationField" class="form-control" rows="2">{{ $appointment->prescriptionData->investigation ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteInvestigationModal"
                                                        data-type="investigation" data-label="Investigation"
                                                        data-target="#investigationField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Clinical Notes --}}
                                <div class="complaints mt-3">
                                    <div class="row bg-success text-white align-items-center" style="cursor: pointer;"
                                        data-bs-toggle="collapse" href="#section4" role="button" aria-expanded="false"
                                        aria-controls="section4">
                                        <div class="col">
                                            <h5 class="mb-0">Clinical Notes/ Old Reports</h5>
                                        </div>
                                        <div class="col-auto">
                                            <i class="bi bi-chevron-down" id="icon5"></i>
                                        </div>
                                    </div>
                                    <div class="collapse" id="section4">
                                        <div class="row mt-2">
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Clinical Notes / Old Reports:</label>
                                                <div class="input-group">
                                                    <textarea name="clinical_notes" id="clinicalField" class="form-control" rows="2">{{ $appointment->prescriptionData->clinical_notes ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteClinicalModal"
                                                        data-type="clinical_notes"
                                                        data-label="Clinical Notes / Old Reports"
                                                        data-target="#clinicalField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="complaints mt-3">
                                    <div class="row bg-success text-white align-items-center" style="cursor: pointer;"
                                        data-bs-toggle="collapse" href="#section5" role="button" aria-expanded="false"
                                        aria-controls="section5">
                                        <div class="col">
                                            <h5 class="mb-0">Provisional Diagnosis</h5>
                                        </div>
                                        <div class="col-auto">
                                            <i class="bi bi-chevron-down" id="icon6"></i>
                                        </div>
                                    </div>
                                    <div class="collapse" id="section5">
                                        <div class="row mt-2">

                                            <!-- Diagnosis -->
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Diagnosis:</label>
                                                <div class="input-group">
                                                    <textarea name="diagnosis" id="diagnosisField" class="form-control" rows="2">{{ $appointment->prescriptionData->diagnosis ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal3"
                                                        data-type="diagnosis" data-label="Diagnosis"
                                                        data-target="#diagnosisField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Stage -->
                                            <div class="col-3 mb-2">
                                                <label class="form-label">Stage:</label>
                                                <div class="input-group">
                                                    <textarea name="stage" id="stageField" class="form-control" rows="2">{{ $appointment->prescriptionData->stage ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal3"
                                                        data-type="stage" data-label="Stage" data-target="#stageField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Diagnosis Type -->
                                            <div class="col-3 mb-2">
                                                <label class="form-label">Type:</label>
                                                <div class="input-group">
                                                    <textarea name="type" id="typeField" class="form-control" rows="2">{{ $appointment->prescriptionData->type ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal3"
                                                        data-type="diagnosis_type" data-label="Diagnosis Type"
                                                        data-target="#typeField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Diagnosis Notes -->
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Diagnosis Notes:</label>
                                                <div class="input-group">
                                                    <textarea name="diagnosis_notes" id="diagnosisNote" class="form-control" rows="2">{{ $appointment->prescriptionData->diagnosis_notes ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal3"
                                                        data-type="diagnosis_notes" data-label="Diagnosis Notes"
                                                        data-target="#diagnosisNote">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>


                                <div class="complaints mt-3">
                                    <div class="row bg-success text-white align-items-center" style="cursor: pointer;"
                                        data-bs-toggle="collapse" href="#section6" role="button" aria-expanded="false"
                                        aria-controls="section6">
                                        <div class="col">
                                            <h5 class="mb-0">Procedure</h5>
                                        </div>
                                        <div class="col-auto">
                                            <i class="bi bi-chevron-down" id="icon7"></i>
                                        </div>
                                    </div>
                                    <div class="collapse" id="section6">
                                        <div class="row mt-2">
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Procedure Advised:</label>
                                                <div class="input-group">
                                                    <textarea name="procedure" id="procedureField" class="form-control" rows="2">{{ $appointment->prescriptionData->procedure ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal2"
                                                        data-type="procedure" data-label="procedure"
                                                        data-target="#procedureField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Other Procedure:</label>
                                                <div class="input-group">
                                                    <textarea name="other_procedure" id="otherProcedure" class="form-control" rows="2">{{ $appointment->prescriptionData->other_procedure ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal2"
                                                        data-type="other_procedure" data-label="other_procedure"
                                                        data-target="#otherProcedure">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Medicine --}}
                                <div class="complaints mt-3">
                                    <div class="row bg-success text-white align-items-center" style="cursor: pointer;">
                                        <div class="col">
                                            <h5 class="mb-0">Medicines</h5>
                                        </div>
                                        <div class="col-auto">
                                            <i class="bi bi-chevron-down" id="icon9"></i>
                                        </div>
                                        <div class="text-end">
                                            <button type="button" class="btn btn-warning show-favorites"><i
                                                    class="bi bi-star"></i></button>
                                        </div>
                                    </div>


                                    <div id="prescription-container" class="mt-2">
                                        @php
                                            $schedules = [
                                                'Once in a day',
                                                'Twice in a day',
                                                'Thrice in a day',
                                                'Four times in a day',
                                                'Five times in a day',
                                                'Six times in a day',
                                                'Alternate day',
                                                'Once a week',
                                                'Twice a week',
                                                'Once a month',
                                                'Once every 3 months',
                                                'Once every 6 months',
                                                'Once a year',
                                                'SOS',
                                                'STAT',
                                                'As instructed',
                                                'Once every two weeks',
                                                'Once in a night',
                                                'Half Tablet',
                                                '1/4th Tablet',
                                            ];

                                            $instructions = [
                                                'Before bed time',
                                                'Before breakfast',
                                                'Before breakfast and dinner',
                                                'Before breakfast/Lunch/dinner',
                                                'Before dinner',
                                                'Before lunch',
                                                'Before meal',
                                                'After bed time',
                                                'After breakfast',
                                                'After breakfast and dinner',
                                                'After breakfast/Lunch/dinner',
                                                'After dinner',
                                                'After lunch',
                                                'After meal',
                                            ];

                                            $routes = [
                                                'Buccal Sublingual',
                                                'Dental Oral Topical',
                                                'Ear',
                                                'Epidural',
                                                'Inhalation',
                                                'Inhalation Nasal',
                                                'Inhalation Oral',
                                                'Intra-amniotic',
                                                'Intra-articular',
                                                'Intramuscular',
                                                'Intraocular',
                                                'Intrauterine',
                                                'Intravenous',
                                                'Nasal',
                                                'Ophthalmic',
                                                'Ophthalmic Topical',
                                                'Oral',
                                                'Rectal',
                                                'Sublingual',
                                                'Topical',
                                                'Vaginal',
                                            ];
                                        @endphp

                                        @forelse ($prescriptions as $index => $md)
                                            <div class="prescription-group row g-3 align-items-end mb-3">
                                                <div class="col-md-3">
                                                    <label class="form-label">Medicine</label>
                                                    <input type="text" name="medicine[]"
                                                        class="form-control medicine-input" list="medicineList"
                                                        autocomplete="off" value="{{ $md->medicine }}">
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">Schedule</label>
                                                    <select name="schedule[]" class="form-control">
                                                        <option value="">-- Select --</option>
                                                        @foreach ($schedules as $opt)
                                                            <option value="{{ $opt }}"
                                                                {{ ($md->schedule ?? '') === $opt ? 'selected' : '' }}>
                                                                {{ $opt }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">Instruction</label>
                                                    <select name="instructions[]" class="form-control">
                                                        <option value="">-- Select --</option>
                                                        @foreach ($instructions as $opt)
                                                            <option value="{{ $opt }}"
                                                                {{ ($md->instructions ?? '') === $opt ? 'selected' : '' }}>
                                                                {{ $opt }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-1">
                                                    <label class="form-label">Days</label>
                                                    <input type="text" name="days[]" class="form-control"
                                                        value="{{ $md->days }}">
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">Route</label>
                                                    <select name="route[]" class="form-control">
                                                        <option value="">-- Select --</option>
                                                        @foreach ($routes as $opt)
                                                            <option value="{{ $opt }}"
                                                                {{ ($md->route ?? '') === $opt ? 'selected' : '' }}>
                                                                {{ $opt }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-1 d-flex align-items-end">
                                                    <button type="button"
                                                        class="btn btn-success add-prescription me-2">+</button>
                                                    <button type="button"
                                                        class="btn btn-danger remove-prescription">−</button>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="prescription-group row g-3 align-items-end mb-3">
                                                <div class="col-md-3">
                                                    <label class="form-label">Medicine</label>
                                                    <input type="text" name="medicine[]"
                                                        class="form-control medicine-input" list="medicineList"
                                                        autocomplete="off">
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">Schedule</label>
                                                    <select name="schedule[]" class="form-control">
                                                        <option value="">-- Select --</option>
                                                        @foreach ($schedules as $opt)
                                                            <option value="{{ $opt }}">{{ $opt }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">Instruction</label>
                                                    <select name="instructions[]" class="form-control">
                                                        <option value="">-- Select --</option>
                                                        @foreach ($instructions as $opt)
                                                            <option value="{{ $opt }}">{{ $opt }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-1">
                                                    <label class="form-label">Days</label>
                                                    <input type="text" name="days[]" class="form-control">
                                                </div>

                                                <div class="col-md-2">
                                                    <label class="form-label">Route</label>
                                                    <select name="route[]" class="form-control">
                                                        <option value="">-- Select --</option>
                                                        @foreach ($routes as $opt)
                                                            <option value="{{ $opt }}">{{ $opt }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-1 d-flex align-items-end">
                                                    <button type="button"
                                                        class="btn btn-success add-prescription me-2">+</button>
                                                    <button type="button"
                                                        class="btn btn-danger remove-prescription">−</button>
                                                </div>
                                            </div>
                                        @endforelse

                                        <!-- Place datalist once, outside the loop -->
                                        <datalist id="medicineList">
                                            {{-- Populate with medicine options from controller if needed --}}
                                        </datalist>
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col-12 mb-2">
                                            {{-- <label class="form-label">Adviced:</label> --}}
                                            <div class="input-group">
                                                <textarea name="medicine_desc" id="medicine_desc" class="form-control" rows="2">{{ $appointment->prescriptionData->medicine_desc ?? '' }}</textarea>
                                                {{-- <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal6"
                                                        data-type="advised" data-label="Adviced"
                                                        data-target="#advisedField">
                                                        <i class="bi bi-star"></i>
                                                    </button> --}}
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                {{-- Additional Fields --}}
                                <div class="complaints mt-3">
                                    <div class="row bg-success text-white align-items-center" style="cursor: pointer;">
                                        <div class="col">
                                            <h5 class="mb-0">Others</h5>
                                        </div>
                                        <div class="col-auto">
                                            <i class="bi bi-chevron-down" id="icon10"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="row mt-2 mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Examination</label>
                                                <div class="input-group">
                                                    <textarea name="examination" id="examinationField" class="form-control" rows="2">{{ $appointment->prescriptionData->examination ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteExaminationModal"
                                                        data-type="examination" data-label="Examination"
                                                        data-target="#examinationField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Next Visit</label>
                                                <input type="date" name="next_visit" class="form-control"
                                                    value="{{ $appointment->prescriptionData->next_visit ?? '' }}"
                                                    min="{{ date('Y-m-d') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="complaints mt-3">
                                    <div class="row bg-success text-white align-items-center" style="cursor: pointer;">
                                        <div class="col">
                                            <h5 class="mb-0">Adviced</h5>
                                        </div>
                                        <div class="col-auto">
                                            <i class="bi bi-chevron-down" id="icon8"></i>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="row mt-2">
                                            <div class="col-12 mb-2">
                                                <label class="form-label">Adviced:</label>
                                                <div class="input-group">
                                                    <textarea name="advised" id="advisedField" class="form-control" rows="2">{{ $appointment->prescriptionData->advised ?? '' }}</textarea>
                                                    <button type="button"
                                                        class="btn btn-outline-success openFavoriteModal6"
                                                        data-type="advised" data-label="Adviced"
                                                        data-target="#advisedField">
                                                        <i class="bi bi-star"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <div class="card action-btn text-strat">
                                        <div class="card-body p-2">
                                            <button type="submit" class="btn btn-success m-0">Submit</button>
                                            <button type="reset"
                                                class="btn btn-warning waves-effect waves-light">Clear</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                    <!-- end card -->

                </div>
                <div class="col-lg-3">
                    <div class="card action-btn text-strat">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Prescription Download</h4>
                        </div>
                        <div class="card-body p-2">
                            <a href="{{ route('doctor.prescription', $appointment->id) }}" class="btn btn-success">
                                Download
                            </a>
                        </div>
                        <div class="card-body p-2">
                            <ul class="mb-2">
                                @foreach ($prescriptions as $md)
                                    <li>{{ $md->medicine ?? 'N/A' }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="card action-btn text-strat">
                        {{-- <div class="card-body p-2">
                                <button type="submit" class="btn btn-success m-0">Submit</button>
                                <button type="reset" class="btn btn-warning waves-effect waves-light">Clear</button>
                            </div> --}}
                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- All Models====================================================================================================================================== --}}

    <!-- Favorite Medicines Modal -->
    <div class="modal fade" id="favoritesModal" tabindex="-1" aria-labelledby="favoritesModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="favoritesModalLabel">Favorite Medicines</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="favoriteMedicineList" class="row">
                        <!-- Dynamically inserted medicine checkboxes will appear here -->
                    </div>
                    <form id="addMedicineForm" action="{{ route('doctor.new-medicine') }}" method="POST"
                        enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="row mt-3">
                            {{-- <div class="col-12 col-md-4">
                                <input type="text" name="new_medicine" class="form-control"
                                    placeholder="Add New Medicine">
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div> --}}
                            <div class="col-md-3">
                                <label class="form-label">Medicine</label>
                                <input type="text" name="new_medicine" class="form-control"
                                    placeholder="Add New Medicine" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Schedule</label>
                                <select name="new_schedule" class="form-control">
                                    <option value="">-- Select --</option>
                                    @foreach ($schedules as $opt)
                                        <option value="{{ $opt }}">{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Instruction</label>
                                <select name="new_instruction" class="form-control">
                                    <option value="">-- Select --</option>
                                    @foreach ($instructions as $opt)
                                        <option value="{{ $opt }}">{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Days</label>
                                <input type="text" name="new_day" class="form-control" placeholder="Days">
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Route</label>
                                <select name="new_route" class="form-control">
                                    <option value="">-- Select --</option>
                                    @foreach ($routes as $opt)
                                        <option value="{{ $opt }}">{{ $opt }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="d-flex text-center mt-2">
                            <button type="submit" class="btn btn-success">Add</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="addSelectedMedicines">Add Selected</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Favorite Complaints Modal -->
    {{-- <div class="modal fade" id="favoriteComplaintsModal" tabindex="-1" aria-labelledby="favoriteComplaintsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="favoriteComplaintsModalLabel">Favorite Complaints</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="favoriteComplaintList" class="row">
                        <!-- Complaints will be loaded here dynamically -->
                    </div>

                    <!-- Add New Complaint -->
                    <form id="addComplaintForm" action="{{ route('doctor.new-complaint') }}" method="POST"
                        class="needs-validation mt-3" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <input type="text" name="new_complaint" class="form-control"
                                    placeholder="Add New Complaint" required>
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="addSelectedComplaints">Add Selected</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- Favorite Complaint Modal -->
    <div class="modal fade" id="favoriteComplaintModal" tabindex="-1" aria-labelledby="favoriteComplaintModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="favoriteComplaintModalLabel">Select Favorite Complaint</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <!-- Hidden type -->
                    <input type="hidden" id="favoriteComplaintType" value="">

                    <!-- Existing favorites -->
                    <div class="row mb-3" id="favoriteComplaintList"></div>

                    <!-- Add new -->
                    <form id="addComplaintForm" action="{{ route('doctor.new-complaint') }}" method="POST"
                        enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <select name="type" class="form-control" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="complaints">Chief Complaints</option>
                                    <option value="illness">History of Illness</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" name="value" class="form-control"
                                    placeholder="Enter new favorite" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div>
                        </div>
                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" id="addSelectedComplaint" class="btn btn-success">Add Selected</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Favorite Past History Modal -->
    <div class="modal fade" id="favoriteHistoryModal" tabindex="-1" aria-labelledby="favoriteHistoryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="favoriteHistoryModalLabel">Select Favorite</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <!-- Hidden field to track which type is being edited -->
                    <input type="hidden" id="favoriteType" value="">

                    <!-- Existing favorites will load here -->
                    <div class="row mb-3" id="favoriteHistoryList"></div>

                    <!-- Add New Favorite Value -->
                    <form id="addHistoryForm" action="{{ route('doctor.new-history') }}" method="POST"
                        enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <!-- Dropdown for type -->
                                <select name="type" class="form-control" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="past_history">Past History</option>
                                    <option value="personal_history">Personal History</option>
                                    <option value="family_history">Family History</option>
                                    <option value="disease">Disease</option>
                                    <option value="relationship">Relationship</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <!-- New value -->
                                <input type="text" name="value" class="form-control"
                                    placeholder="Enter new favorite" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div>
                        </div>
                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" id="addSelectedHistory" class="btn btn-success">Add Selected</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Favorite Physical Examination Modal -->
    <div class="modal fade" id="favoritephysicalModal" tabindex="-1" aria-labelledby="favoritephysicalModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="favoritephysicalModalLabel">Select Favorite</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <!-- Hidden field to track which type is being edited -->
                    <input type="hidden" id="favoriteType" value="">

                    <!-- Existing favorites will load here -->
                    <div class="row mb-3" id="favoritePhysicalList"></div>

                    <!-- Add New Favorite Value -->
                    <form id="addPhysicalForm" action="{{ route('doctor.new-physical') }}" method="POST"
                        enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <!-- Dropdown for type -->
                                <select name="type" class="form-control" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="physical">Physical Examination</option>
                                    <option value="systemic">Systemic Examination</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <!-- New value -->
                                <input type="text" name="value" class="form-control"
                                    placeholder="Enter new favorite" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div>
                        </div>
                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" id="addSelectedPhysical" class="btn btn-success">Add Selected</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Favorite Investigations Modal -->
    <div class="modal fade" id="favoriteInvestigationsModal" tabindex="-1"
        aria-labelledby="favoriteInvestigationsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="favoriteInvestigationsModalLabel">Favorite Investigations</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="favoriteInvestigationList" class="row">
                        <!-- Investigations will be loaded here dynamically -->
                    </div>

                    <!-- Add New Investigation -->
                    <form id="addInvestigationForm" action="{{ route('doctor.new-investigation') }}" method="POST"
                        class="needs-validation mt-3" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <input type="text" name="new_investigation" class="form-control"
                                    placeholder="Add New Investigation" required>
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="addSelectedInvestigations">Add Selected</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Favorite Procedure Modal -->
    <div class="modal fade" id="favoriteprocedureModal" tabindex="-1" aria-labelledby="favoriteprocedureModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="favoriteprocedureModalLabel">Select Favorite</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <!-- Hidden field to track which type is being edited -->
                    <input type="hidden" id="favoriteType" value="">

                    <!-- Existing favorites will load here -->
                    <div class="row mb-3" id="favoriteProcedureList"></div>

                    <!-- Add New Favorite Value -->
                    <form id="addProcedureForm" action="{{ route('doctor.new-procedure') }}" method="POST"
                        enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <!-- Dropdown for type -->
                                <select name="type" class="form-control" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="procedure">Procedure Advised</option>
                                    <option value="other_procedure">Other Procedure</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <!-- New value -->
                                <input type="text" name="value" class="form-control"
                                    placeholder="Enter new favorite" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" id="addSelectedProcedure" class="btn btn-success">Add Selected</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Favorite Provisional Diagnosis Modal -->
    <div class="modal fade" id="favoriteDiagnosisModal" tabindex="-1" aria-labelledby="favoriteDiagnosisModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="favoriteDiagnosisModalLabel">Select Favorite</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <!-- Hidden field to track which type is being edited -->
                    <input type="hidden" id="favoriteType" value="">

                    <!-- Existing favorites will load here -->
                    <div class="row mb-3" id="favoriteDiagnosisList"></div>

                    <!-- Add New Favorite Value -->
                    <form id="addDiagnosisForm" action="{{ route('doctor.new-diagnosis') }}" method="POST"
                        enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <!-- Dropdown for type -->
                                <select name="type" class="form-control" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="diagnosis">Diagnosis</option>
                                    <option value="stage">Stage</option>
                                    <option value="typ">Type</option>
                                    <option value="diagnosis_notes">Diagnosis Notes</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <!-- New value -->
                                <input type="text" name="value" class="form-control"
                                    placeholder="Enter new favorite" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div>
                        </div>
                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" id="addSelectedDiagnosis" class="btn btn-success">Add Selected</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Favorite Allergy Modal -->
    <div class="modal fade" id="favoriteAllergyModal" tabindex="-1" aria-labelledby="favoriteAllergyModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="favoriteAllergyModalLabel">Favorite Allergy</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <!-- Dynamic Allergy List -->
                    <div id="favoriteAllergyList" class="row">
                        <!-- Allergies will load dynamically -->
                    </div>

                    <!-- Add New Allergy -->
                    <form id="addAllergyForm" action="{{ route('doctor.new-allergy') }}" method="POST"
                        class="needs-validation mt-3" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

                        <div class="row">
                            <div class="col-12 col-md-6 mb-2">
                                <select name="type" class="form-control" required>
                                    <option value="">-- Select Type --</option>
                                    <option value="drugs">Drugs</option>
                                    <option value="reaction">Reaction</option>
                                    <option value="intensity">Intensity</option>
                                    <option value="duration">Duration</option>
                                    <option value="informed">Informed By</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 mb-2">
                                <input type="text" name="value" class="form-control"
                                    placeholder="Enter new allergy" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="addSelectedAllergy">Add Selected</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Favorite Advised Modal -->
    <div class="modal fade" id="favoriteAdvisedModal" tabindex="-1" aria-labelledby="favoriteAdvisedModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="favoriteAdvisedModalLabel">Favorite Advised</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="favoriteAdvisedList" class="row">
                        <!-- Dynamic Advised will load here -->
                    </div>

                    <!-- Add New Complaint -->
                    <form id="favoriteAdvisedForm" action="{{ route('doctor.new-advised') }}" method="POST"
                        class="needs-validation mt-3" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <input type="text" name="new_advised" class="form-control"
                                    placeholder="Add New Advised">
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="addSelectedAdvised">Add Selected</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Favorite Clinical Notes Modal -->
    <div class="modal fade" id="favoriteClinicalModal" tabindex="-1" aria-labelledby="favoriteClinicalModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="favoriteClinicalModalLabel">Favorite Clinical</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="favoriteClinicalList" class="row">
                        <!-- Dynamic Clinical will load here -->
                    </div>

                    <!-- Add New Complaint -->
                    <form id="favoriteClinicalForm" action="{{ route('doctor.new-clinical') }}" method="POST"
                        class="needs-validation mt-3" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <input type="text" name="new_clinical" class="form-control"
                                    placeholder="Add New Clinical Notes">
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="addSelectedClinical">Add Selected</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Favorite Examination Notes Modal -->
    <div class="modal fade" id="favoriteExaminationModal" tabindex="-1"
        aria-labelledby="favoriteExaminationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="favoriteExaminationModalLabel">Favorite Examination</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="favoriteExaminationList" class="row">
                        <!-- Dynamic Examination will load here -->
                    </div>

                    <!-- Add New Complaint -->
                    <form id="favoriteExaminationForm" action="{{ route('doctor.new-examination') }}" method="POST"
                        class="needs-validation mt-3" novalidate>
                        @csrf
                        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <input type="text" name="examination" class="form-control"
                                    placeholder="Add New Examination">
                                <button type="submit" class="btn btn-success mt-2">Add</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="addSelectedExamination">Add Selected</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    {{-- <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script> --}}
    <script>
        $(document).ready(function() {
            $('#summernote').summernote();
        });
    </script>

    <script>
        // Add Prescription Row
        $(document).on('click', '.add-prescription', function() {
            let clone = $('.prescription-group').first().clone();
            clone.find('input, textarea').val('');
            $('#prescription-container').append(clone);
        });

        // Remove Prescription Row
        $(document).on('click', '.remove-prescription', function() {
            if ($('.prescription-group').length > 1) {
                $(this).closest('.prescription-group').remove();
            }
        });

        $(function() {

            let favoriteMedicines = [];
            let selectedMedicines = []; // ⭐ ORDER TRACKER

            // Load medicines into modal
            function loadMedicines() {
                $.get('/get-medicines', function(data) {
                    favoriteMedicines = data;
                    selectedMedicines = []; // reset order every open
                    renderMedicines();
                    $('#favoritesModal').modal('show');
                });
            }

            // Render medicine list
            function renderMedicines() {
                const container = $('#favoriteMedicineList');
                container.empty();

                favoriteMedicines.forEach(item => {
                    container.append(`
                    <div class="col-4 mb-2" id="medicine_${item.id}">
                        <div class="form-check d-flex align-items-center gap-2">
                            <input type="checkbox"
                                   class="form-check-input fav-medicine"
                                   value="${item.new_medicine}"
                                   id="fav_${item.id}"
                                   data-schedule="${item.new_schedule || ''}"
                                   data-instruction="${item.new_instruction || ''}"
                                   data-day="${item.new_day || ''}"
                                   data-route="${item.new_route || ''}">
                            <label class="form-check-label flex-grow-1" for="fav_${item.id}">
                                ${item.new_medicine}
                            </label>
                            <button class="btn btn-sm btn-danger deleteMedicine" data-id="${item.id}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                `);
                });
            }

            // Open modal
            $(document).on('click', '.show-favorites', function() {
                loadMedicines();
            });

            // ⭐ Track selection ORDER
            $(document).on('change', '.fav-medicine', function() {
                let el = $(this);
                let med = {
                    name: el.val(),
                    schedule: el.data('schedule'),
                    instruction: el.data('instruction'),
                    day: el.data('day'),
                    route: el.data('route')
                };

                if (this.checked) {
                    if (!selectedMedicines.find(m => m.name === med.name)) {
                        selectedMedicines.push(med);
                    }
                } else {
                    selectedMedicines = selectedMedicines.filter(m => m.name !== med.name);
                }
            });

            // ⭐ Add selected medicines → rows (IN CLICK ORDER)
            $('#addSelectedMedicines').on('click', function() {

                if (selectedMedicines.length === 0) {
                    $('#favoritesModal').modal('hide');
                    return;
                }

                selectedMedicines.forEach(med => {

                    let clone = $('.prescription-group').first().clone();

                    // Reset fields
                    clone.find('input, textarea').val('');
                    clone.find('select').prop('selectedIndex', 0);

                    // Set values
                    clone.find('input[name="medicine[]"]').val(med.name);
                    if (med.schedule) clone.find('select[name="schedule[]"]').val(med.schedule);
                    if (med.instruction) clone.find('select[name="instructions[]"]').val(med
                        .instruction);
                    if (med.day) clone.find('input[name="days[]"]').val(med.day);
                    if (med.route) clone.find('select[name="route[]"]').val(med.route);

                    $('#prescription-container').append(clone);
                });

                // Reset
                selectedMedicines = [];
                $('.fav-medicine').prop('checked', false);

                $('#favoritesModal').modal('hide');
            });

            // Add new medicine
            $('#addMedicineForm').on('submit', function(e) {
                e.preventDefault();

                $.post($(this).attr('action'), $(this).serialize(), function(res) {
                    if (res.success) {
                        loadMedicines();
                        $('#addMedicineForm')[0].reset();
                    }
                }).fail(function() {
                    alert("Error adding medicine. Please try again.");
                });
            });

            // Delete medicine
            $(document).on('click', '.deleteMedicine', function() {
                let id = $(this).data('id');

                if (!confirm("Delete this medicine?")) return;

                $.ajax({
                    url: '/medicines/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#medicine_' + id).remove();
                        }
                    },
                    error: function() {
                        alert("Error deleting medicine");
                    }
                });
            });

        });
    </script>



    <script>
        $(document).on('input', '.medicine-input', function() {
            let $input = $(this);
            let query = $input.val();

            if (query.length < 1) return;

            $.ajax({
                url: "{{ route('doctor.autocomplete.medicine') }}",
                type: "GET",
                data: {
                    query: query
                },
                success: function(data) {
                    let listId = $input.attr('list');
                    let $datalist = $('#' + listId);
                    $datalist.empty();
                    data.forEach(function(item) {
                        $datalist.append('<option value="' + item + '">');
                    });
                }
            });
        });
    </script>

    {{-- Auto calculate DOB  --}}
    <script>
        function calculateAge(dobString) {
            const today = new Date();
            const dob = new Date(dobString);
            let age = today.getFullYear() - dob.getFullYear();
            const m = today.getMonth() - dob.getMonth();

            if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                age--;
            }

            return age;
        }

        // Get the DOB from Blade (assuming it's stored in the database)
        const patientDob = "{{ $appointment->patient->age }}"; // Format should be YYYY-MM-DD
        const ageDisplay = document.getElementById('ageDisplay');

        if (patientDob) {
            const age = calculateAge(patientDob);
            ageDisplay.textContent = `${age} years`;
        } else {
            ageDisplay.textContent = `-`;
        }
    </script>

    {{-- collapsed button --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Get all collapsible sections
            document.querySelectorAll('.collapse').forEach((section, index) => {
                const icon = document.getElementById(`icon${index + 1}`);
                if (!icon) return;

                section.addEventListener('show.bs.collapse', () => {
                    icon.classList.remove('bi-chevron-down');
                    icon.classList.add('bi-chevron-up');
                });

                section.addEventListener('hide.bs.collapse', () => {
                    icon.classList.remove('bi-chevron-up');
                    icon.classList.add('bi-chevron-down');
                });
            });
        });
    </script>

    {{-- Complaint --}}
    <script>
        $(function() {

            let currentField = null;
            let currentType = null;

            // ⭐ Store selection order
            let selectedComplaints = [];

            // Load complaints into modal
            function loadComplaint(type) {
                $.get('/complaint/' + type, function(data) {

                    $('#favoriteComplaintList').html(
                        data.map(item => `
                        <div class="col-4 mb-2" id="complaint_${item.id}">
                            <div class="form-check d-flex align-items-center gap-2">
                                <input type="checkbox"
                                       class="form-check-input favorite-complaint"
                                       value="${item.value}"
                                       id="c_${item.id}">
                                <label class="form-check-label flex-grow-1" for="c_${item.id}">
                                    ${item.value}
                                </label>
                                <button class="btn btn-sm btn-danger deleteComplaint" data-id="${item.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `).join('')
                    );

                    $('#favoriteComplaintModal').modal('show');
                });
            }

            // Open modal
            $(document).on('click', '.openComplaintModal', function() {
                currentField = $(this).data('target');
                currentType = $(this).data('type');

                $('#favoriteComplaintModalLabel').text(
                    "Select Favorite " + $(this).data('label')
                );

                // Reset selection order every time modal opens
                selectedComplaints = [];

                loadComplaint(currentType);
            });

            // ⭐ Track checkbox selection ORDER
            $(document).on('change', '.favorite-complaint', function() {
                let value = $(this).val().trim();

                if (this.checked) {
                    if (!selectedComplaints.includes(value)) {
                        selectedComplaints.push(value);
                    }
                } else {
                    selectedComplaints = selectedComplaints.filter(v => v !== value);
                }
            });

            // Add selected complaints → textarea (IN CLICK ORDER)
            $('#addSelectedComplaint').on('click', function() {

                if (!currentField || selectedComplaints.length === 0) {
                    $('#favoriteComplaintModal').modal('hide');
                    return;
                }

                let oldValue = $(currentField).val().trim();
                let newValue = selectedComplaints.map(v => v + '.').join('\n');

                if (oldValue.length > 0) {
                    $(currentField).val(oldValue + '\n' + newValue);
                } else {
                    $(currentField).val(newValue);
                }

                // Optional: auto-scroll textarea
                $(currentField)[0].scrollTop = $(currentField)[0].scrollHeight;

                // Reset
                selectedComplaints = [];
                $('.favorite-complaint').prop('checked', false);

                $('#favoriteComplaintModal').modal('hide');
            });

            // Add new complaint via AJAX
            $('#addComplaintForm').on('submit', function(e) {
                e.preventDefault();

                $.post($(this).attr('action'), $(this).serialize(), function(res) {
                    if (res.success) {
                        loadComplaint(currentType);
                        $('#addComplaintForm')[0].reset();
                    }
                }).fail(function() {
                    alert("Error adding complaint. Please try again.");
                });
            });

            // Delete complaint
            $(document).on('click', '.deleteComplaint', function() {
                let id = $(this).data('id');

                if (!confirm("Delete this complaint?")) return;

                $.ajax({
                    url: '/complaint/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#complaint_' + id).remove();
                        } else {
                            alert("Delete failed");
                        }
                    },
                    error: function() {
                        alert("Error deleting complaint");
                    }
                });
            });

        });
    </script>



    {{-- Past History --}}
    <script>
        $(function() {

            let currentField = null;
            let currentType = null;

            // ⭐ Store selection order
            let selectedHistory = [];

            // Load history items into modal
            function loadHistory(type) {
                $.get('/favorites/' + type, function(data) {

                    $('#favoriteHistoryList').html(
                        data.map(item => `
                        <div class="col-4 mb-2" id="history_${item.id}">
                            <div class="form-check d-flex align-items-center gap-2">
                                <input type="checkbox"
                                       class="form-check-input favorite-history"
                                       value="${item.value}"
                                       id="fav_${item.id}">
                                <label class="form-check-label flex-grow-1" for="fav_${item.id}">
                                    ${item.value}
                                </label>
                                <button class="btn btn-sm btn-danger deleteHistory" data-id="${item.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `).join('')
                    );

                    $('#favoriteHistoryModal').modal('show');
                });
            }

            // Open modal
            $(document).on('click', '.openFavoriteModal', function() {
                currentField = $(this).data('target');
                currentType = $(this).data('type');

                $('#favoriteHistoryModalLabel').text(
                    "Select Favorite " + $(this).data('label')
                );

                // Reset selection order each time modal opens
                selectedHistory = [];

                loadHistory(currentType);
            });

            // ⭐ Track selection ORDER
            $(document).on('change', '.favorite-history', function() {
                let value = $(this).val().trim();

                if (this.checked) {
                    if (!selectedHistory.includes(value)) {
                        selectedHistory.push(value);
                    }
                } else {
                    selectedHistory = selectedHistory.filter(v => v !== value);
                }
            });

            // Add selected history → textarea (IN CLICK ORDER)
            $('#addSelectedHistory').on('click', function() {

                if (!currentField || selectedHistory.length === 0) {
                    $('#favoriteHistoryModal').modal('hide');
                    return;
                }

                let oldValue = $(currentField).val().trim();
                let newValue = selectedHistory.map(v => v + '.').join('\n');

                if (oldValue.length > 0) {
                    $(currentField).val(oldValue + '\n' + newValue);
                } else {
                    $(currentField).val(newValue);
                }

                // Optional: auto-scroll textarea
                $(currentField)[0].scrollTop = $(currentField)[0].scrollHeight;

                // Reset after insert
                selectedHistory = [];
                $('.favorite-history').prop('checked', false);

                $('#favoriteHistoryModal').modal('hide');
            });

            // Add new history via AJAX
            $('#addHistoryForm').on('submit', function(e) {
                e.preventDefault();

                $.post($(this).attr('action'), $(this).serialize(), function(res) {
                    if (res.success) {
                        loadHistory(currentType);
                        $('#addHistoryForm')[0].reset();
                    }
                }).fail(function() {
                    alert("Error adding history. Please try again.");
                });
            });

            // Delete history
            $(document).on('click', '.deleteHistory', function() {
                let id = $(this).data('id');

                if (!confirm("Delete this history?")) return;

                $.ajax({
                    url: '/history/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#history_' + id).remove();
                        } else {
                            alert("Delete failed");
                        }
                    },
                    error: function() {
                        alert("Error deleting history");
                    }
                });
            });

        });
    </script>


    {{-- Physical Examination --}}
    <script>
        $(function() {

            let currentField = null;
            let currentType = null;

            // ⭐ Store selection order
            let selectedPhysical = [];

            // Load physical items into modal
            function loadPhysical(type) {
                $.get('/physical/' + type, function(data) {

                    $('#favoritePhysicalList').html(
                        data.map(item => `
                        <div class="col-4 mb-2" id="physical_${item.id}">
                            <div class="form-check d-flex align-items-center gap-2">
                                <input type="checkbox"
                                       class="form-check-input favorite-physical"
                                       value="${item.value}"
                                       id="physical_${item.id}_chk">
                                <label class="form-check-label flex-grow-1"
                                       for="physical_${item.id}_chk">
                                    ${item.value}
                                </label>
                                <button class="btn btn-sm btn-danger deletePhysical" data-id="${item.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `).join('')
                    );

                    $('#favoritephysicalModal').modal('show');
                });
            }

            // Open modal
            $(document).on('click', '.openFavoriteModal1', function() {
                currentField = $(this).data('target');
                currentType = $(this).data('type');

                $('#favoritephysicalModalLabel').text(
                    "Select Favorite " + $(this).data('label')
                );

                // Reset selection order every time modal opens
                selectedPhysical = [];

                loadPhysical(currentType);
            });

            // ⭐ Track selection ORDER
            $(document).on('change', '.favorite-physical', function() {
                let value = $(this).val().trim();

                if (this.checked) {
                    if (!selectedPhysical.includes(value)) {
                        selectedPhysical.push(value);
                    }
                } else {
                    selectedPhysical = selectedPhysical.filter(v => v !== value);
                }
            });

            // Add selected physical → textarea (IN CLICK ORDER)
            $('#addSelectedPhysical').on('click', function() {

                if (!currentField || selectedPhysical.length === 0) {
                    $('#favoritephysicalModal').modal('hide');
                    return;
                }

                let oldValue = $(currentField).val().trim();
                let newValue = selectedPhysical.map(v => v + '.').join('\n');

                if (oldValue.length > 0) {
                    $(currentField).val(oldValue + '\n' + newValue);
                } else {
                    $(currentField).val(newValue);
                }

                // Optional: auto-scroll textarea
                $(currentField)[0].scrollTop = $(currentField)[0].scrollHeight;

                // Reset after insert
                selectedPhysical = [];
                $('.favorite-physical').prop('checked', false);

                $('#favoritephysicalModal').modal('hide');
            });

            // Add new physical via AJAX
            $('#addPhysicalForm').on('submit', function(e) {
                e.preventDefault();

                $.post($(this).attr('action'), $(this).serialize(), function(res) {
                    if (res.success) {
                        loadPhysical(currentType);
                        $('#addPhysicalForm')[0].reset();
                    }
                }).fail(function() {
                    alert("Error adding physical. Please try again.");
                });
            });

            // Delete physical
            $(document).on('click', '.deletePhysical', function() {
                let id = $(this).data('id');

                if (!confirm("Delete this physical?")) return;

                $.ajax({
                    url: '/physical/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#physical_' + id).remove();
                        } else {
                            alert("Delete failed");
                        }
                    },
                    error: function() {
                        alert("Error deleting physical");
                    }
                });
            });

        });
    </script>


    {{-- Procedure --}}
    <script>
        $(function() {

            let currentField = null;
            let currentType = null;

            // ⭐ Store selection order
            let selectedProcedure = [];

            // Load procedures into modal
            function loadProcedures(type) {
                $.get('/procedure/' + type, function(data) {

                    $('#favoriteProcedureList').html(
                        data.map(item => `
                        <div class="col-4 mb-2" id="procedure_${item.id}">
                            <div class="form-check d-flex align-items-center gap-2">
                                <input type="checkbox"
                                       class="form-check-input favorite-procedure"
                                       value="${item.value}"
                                       id="procedure_${item.id}_chk">
                                <label class="form-check-label flex-grow-1"
                                       for="procedure_${item.id}_chk">
                                    ${item.value}
                                </label>
                                <button class="btn btn-sm btn-danger deleteProcedure" data-id="${item.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `).join('')
                    );

                    $('#favoriteprocedureModal').modal('show');
                });
            }

            // Open modal
            $(document).on('click', '.openFavoriteModal2', function() {
                currentField = $(this).data('target');
                currentType = $(this).data('type');

                $('#favoriteprocedureModalLabel').text(
                    "Select Favorite " + $(this).data('label')
                );

                // Reset order every time modal opens
                selectedProcedure = [];

                loadProcedures(currentType);
            });

            // ⭐ Track selection ORDER
            $(document).on('change', '.favorite-procedure', function() {
                let value = $(this).val().trim();

                if (this.checked) {
                    if (!selectedProcedure.includes(value)) {
                        selectedProcedure.push(value);
                    }
                } else {
                    selectedProcedure = selectedProcedure.filter(v => v !== value);
                }
            });

            // Add selected procedures → textarea (IN CLICK ORDER)
            $('#addSelectedProcedure').on('click', function() {

                if (!currentField || selectedProcedure.length === 0) {
                    $('#favoriteprocedureModal').modal('hide');
                    return;
                }

                let oldValue = $(currentField).val().trim();
                let newValue = selectedProcedure.map(v => v + '.').join('\n');

                if (oldValue.length > 0) {
                    $(currentField).val(oldValue + '\n' + newValue);
                } else {
                    $(currentField).val(newValue);
                }

                // Optional: auto-scroll textarea
                $(currentField)[0].scrollTop = $(currentField)[0].scrollHeight;

                // Reset after insert
                selectedProcedure = [];
                $('.favorite-procedure').prop('checked', false);

                $('#favoriteprocedureModal').modal('hide');
            });

            // Add new procedure via AJAX
            $('#addProcedureForm').on('submit', function(e) {
                e.preventDefault();

                $.post($(this).attr('action'), $(this).serialize(), function(res) {
                    if (res.success) {
                        loadProcedures(currentType);
                        $('#addProcedureForm')[0].reset();
                    }
                }).fail(function() {
                    alert("Error adding procedure. Please try again.");
                });
            });

            // Delete procedure
            $(document).on('click', '.deleteProcedure', function() {
                let id = $(this).data('id');

                if (!confirm("Delete this procedure?")) return;

                $.ajax({
                    url: '/procedure/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#procedure_' + id).remove();
                        } else {
                            alert("Delete failed");
                        }
                    },
                    error: function() {
                        alert("Error deleting procedure");
                    }
                });
            });

        });
    </script>



    {{-- Diagnosis --}}
    <script>
        $(function() {

            let currentField = null;
            let currentType = null;

            // ⭐ Store selection order
            let selectedDiagnosis = [];

            // Load diagnosis items into modal
            function loadDiagnosis(type) {
                $.get('/diagnosis/' + type, function(data) {

                    $('#favoriteDiagnosisList').html(
                        data.map(item => `
                        <div class="col-4 mb-2" id="diagnosis_${item.id}">
                            <div class="form-check d-flex align-items-center gap-2">
                                <input type="checkbox"
                                       class="form-check-input favorite-diagnosis"
                                       value="${item.value}"
                                       id="diagnosis_${item.id}_chk">
                                <label class="form-check-label flex-grow-1"
                                       for="diagnosis_${item.id}_chk">
                                    ${item.value}
                                </label>
                                <button class="btn btn-sm btn-danger deleteDiagnosis" data-id="${item.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `).join('')
                    );

                    $('#favoriteDiagnosisModal').modal('show');
                });
            }

            // Open modal
            $(document).on('click', '.openFavoriteModal3', function() {
                currentField = $(this).data('target');
                currentType = $(this).data('type');

                $('#favoriteDiagnosisModalLabel').text(
                    "Select Favorite " + $(this).data('label')
                );

                // Reset selection order every time modal opens
                selectedDiagnosis = [];

                loadDiagnosis(currentType);
            });

            // ⭐ Track selection ORDER
            $(document).on('change', '.favorite-diagnosis', function() {
                let value = $(this).val().trim();

                if (this.checked) {
                    if (!selectedDiagnosis.includes(value)) {
                        selectedDiagnosis.push(value);
                    }
                } else {
                    selectedDiagnosis = selectedDiagnosis.filter(v => v !== value);
                }
            });

            // Add selected diagnosis → textarea (IN CLICK ORDER)
            $('#addSelectedDiagnosis').on('click', function() {

                if (!currentField || selectedDiagnosis.length === 0) {
                    $('#favoriteDiagnosisModal').modal('hide');
                    return;
                }

                let oldValue = $(currentField).val().trim();
                let newValue = selectedDiagnosis.map(v => v + '.').join('\n');

                if (oldValue.length > 0) {
                    $(currentField).val(oldValue + '\n' + newValue);
                } else {
                    $(currentField).val(newValue);
                }

                // Optional: auto-scroll textarea
                $(currentField)[0].scrollTop = $(currentField)[0].scrollHeight;

                // Reset after insert
                selectedDiagnosis = [];
                $('.favorite-diagnosis').prop('checked', false);

                $('#favoriteDiagnosisModal').modal('hide');
            });

            // Add new diagnosis via AJAX
            $('#addDiagnosisForm').on('submit', function(e) {
                e.preventDefault();

                $.post($(this).attr('action'), $(this).serialize(), function(res) {
                    if (res.success) {
                        loadDiagnosis(currentType);
                        $('#addDiagnosisForm')[0].reset();
                    }
                }).fail(function() {
                    alert("Error adding diagnosis. Please try again.");
                });
            });

            // Delete diagnosis
            $(document).on('click', '.deleteDiagnosis', function() {
                let id = $(this).data('id');

                if (!confirm("Delete this diagnosis?")) return;

                $.ajax({
                    url: '/diagnosis/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#diagnosis_' + id).remove();
                        } else {
                            alert("Delete failed");
                        }
                    },
                    error: function() {
                        alert("Error deleting diagnosis");
                    }
                });
            });

        });
    </script>


    {{-- Allergy --}}
    <script>
        $(function() {

            let currentField = null;
            let currentType = null;

            // ⭐ Store selection order
            let selectedAllergy = [];

            // Load allergies into modal
            function loadAllergies(type) {
                $.get('/allergy/' + type, function(data) {

                    $('#favoriteAllergyList').html(
                        data.map(item => `
                        <div class="col-4 mb-2" id="allergy_${item.id}">
                            <div class="form-check d-flex align-items-center gap-2">
                                <input type="checkbox"
                                       class="form-check-input favorite-allergy"
                                       value="${item.value}"
                                       id="allergy_${item.id}_chk">
                                <label class="form-check-label flex-grow-1"
                                       for="allergy_${item.id}_chk">
                                    ${item.value}
                                </label>
                                <button class="btn btn-sm btn-danger deleteAllergy" data-id="${item.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `).join('')
                    );

                    $('#favoriteAllergyModal').modal('show');
                });
            }

            // Open modal
            $(document).on('click', '.openFavoriteModal4', function() {
                currentField = $(this).data('target');
                currentType = $(this).data('type');

                $('#favoriteAllergyModalLabel').text(
                    "Select Favorite " + $(this).data('label')
                );

                // Reset order every time modal opens
                selectedAllergy = [];

                loadAllergies(currentType);
            });

            // ⭐ Track selection ORDER
            $(document).on('change', '.favorite-allergy', function() {
                let value = $(this).val().trim();

                if (this.checked) {
                    if (!selectedAllergy.includes(value)) {
                        selectedAllergy.push(value);
                    }
                } else {
                    selectedAllergy = selectedAllergy.filter(v => v !== value);
                }
            });

            // Add selected allergies → textarea (IN CLICK ORDER)
            $('#addSelectedAllergy').on('click', function() {

                if (!currentField || selectedAllergy.length === 0) {
                    $('#favoriteAllergyModal').modal('hide');
                    return;
                }

                let oldValue = $(currentField).val().trim();
                let newValue = selectedAllergy.map(v => v + '.').join('\n');

                if (oldValue.length > 0) {
                    $(currentField).val(oldValue + '\n' + newValue);
                } else {
                    $(currentField).val(newValue);
                }

                // Optional: auto-scroll textarea
                $(currentField)[0].scrollTop = $(currentField)[0].scrollHeight;

                // Reset after insert
                selectedAllergy = [];
                $('.favorite-allergy').prop('checked', false);

                $('#favoriteAllergyModal').modal('hide');
            });

            // Add new allergy via AJAX
            $('#addAllergyForm').on('submit', function(e) {
                e.preventDefault();

                $.post($(this).attr('action'), $(this).serialize(), function(res) {
                    if (res.success) {
                        loadAllergies(currentType);
                        $('#addAllergyForm')[0].reset();
                    }
                }).fail(function() {
                    alert("Error adding allergy. Please try again.");
                });
            });

            // Delete allergy
            $(document).on('click', '.deleteAllergy', function() {
                let id = $(this).data('id');

                if (!confirm("Delete this allergy?")) return;

                $.ajax({
                    url: '/allergy/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#allergy_' + id).remove();
                        } else {
                            alert("Delete failed");
                        }
                    },
                    error: function() {
                        alert("Error deleting allergy");
                    }
                });
            });

        });
    </script>



    {{-- Advised --}}
    <script>
        $(function() {

            let currentAdvisedField = null;
            let selectedAdviseds = [];

            /* ===============================
               Load Adviseds into Modal
            ================================ */
            function loadAdviseds() {
                $.get('/get-adviseds', function(data) {

                    $('#favoriteAdvisedList').html(
                        data.map(item => `
                    <div class="col-4 mb-2" id="advised_${item.id}">
                        <div class="form-check d-flex align-items-center gap-2">
                            <input type="checkbox"
                                   class="form-check-input favorite-advised"
                                   value="${item.new_advised}"
                                   id="advised_${item.id}_chk">

                            <label class="form-check-label flex-grow-1"
                                   for="advised_${item.id}_chk">
                                ${item.new_advised}
                            </label>

                            <button class="btn btn-sm btn-danger deleteAdvised"
                                    data-id="${item.id}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                `).join('')
                    );

                    $('#favoriteAdvisedModal').modal('show');
                });
            }

            /* ===============================
               Open Modal
            ================================ */
            $(document).on('click', '.openFavoriteModal6', function() {

                currentAdvisedField = $(this).data('target');

                $('#favoriteAdvisedModalLabel').text(
                    'Select Favorite ' + $(this).data('label')
                );

                selectedAdviseds = [];
                loadAdviseds();
            });

            /* ===============================
               Track Selection Order
            ================================ */
            $(document).on('change', '.favorite-advised', function() {

                let value = $(this).val().trim();

                if (this.checked) {
                    if (!selectedAdviseds.includes(value)) {
                        selectedAdviseds.push(value);
                    }
                } else {
                    selectedAdviseds = selectedAdviseds.filter(v => v !== value);
                }
            });

            /* ===============================
               Add Selected Adviseds → Textarea
            ================================ */
            $('#addSelectedAdvised').on('click', function() {

                if (!currentAdvisedField || selectedAdviseds.length === 0) {
                    $('#favoriteAdvisedModal').modal('hide');
                    return;
                }

                let oldValue = $(currentAdvisedField).val().trim();

                let existing = oldValue ?
                    oldValue.split('\n').map(v => v.trim().replace(/\.$/, '')) :
                    [];

                // Remove duplicates
                let filtered = selectedAdviseds.filter(v => !existing.includes(v));

                if (filtered.length === 0) {
                    $('#favoriteAdvisedModal').modal('hide');
                    return;
                }

                let newValue = filtered.map(v => v + '.').join('\n');

                $(currentAdvisedField).val(
                    oldValue.length ? oldValue + '\n' + newValue : newValue
                );

                // Auto scroll to bottom
                $(currentAdvisedField)[0].scrollTop =
                    $(currentAdvisedField)[0].scrollHeight;

                selectedAdviseds = [];
                $('.favorite-advised').prop('checked', false);

                $('#favoriteAdvisedModal').modal('hide');
            });

            /* ===============================
               Clear Selection on Modal Close
            ================================ */
            $('#favoriteAdvisedModal').on('hidden.bs.modal', function() {
                selectedAdviseds = [];
                $('.favorite-advised').prop('checked', false);
            });

            /* ===============================
               Add New Advised (AJAX)
            ================================ */
            $('#favoriteAdvisedForm').on('submit', function(e) {
                e.preventDefault();

                $.post($(this).attr('action'), $(this).serialize(), function(res) {
                    if (res.success) {
                        loadAdviseds();
                        $('#favoriteAdvisedForm')[0].reset();
                    }
                }).fail(function() {
                    alert('Error adding advised');
                });
            });

            /* ===============================
               Delete Advised
            ================================ */
            $(document).on('click', '.deleteAdvised', function() {

                let id = $(this).data('id');

                if (!confirm('Delete this advised?')) return;

                $.ajax({
                    url: '/adviseds/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#advised_' + id).remove();
                        }
                    }
                });
            });

        });
    </script>


    {{-- Investigation --}}
    <script>
        $(function() {

            let currentInvestigationField = null;
            let selectedInvestigations = [];

            // Load investigations into modal
            function loadInvestigations() {
                $.get('/get-investigations/', function(data) {

                    $('#favoriteInvestigationList').html(
                        data.map(item => `
                        <div class="col-4 mb-2" id="investigation_${item.id}">
                            <div class="form-check d-flex align-items-center gap-2">
                                <input type="checkbox"
                                       class="form-check-input favorite-investigation"
                                       value="${item.new_investigation}"
                                       id="investigation_${item.id}_chk">

                                <label class="form-check-label flex-grow-1"
                                       for="investigation_${item.id}_chk">
                                    ${item.new_investigation}
                                </label>

                                <button class="btn btn-sm btn-danger deleteInvestigation"
                                        data-id="${item.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `).join('')
                    );

                    $('#favoriteInvestigationsModal').modal('show');
                });
            }

            // Open modal
            $(document).on('click', '.openFavoriteInvestigationModal', function() {
                currentInvestigationField = $(this).data('target');

                $('#favoriteInvestigationsModalLabel').text(
                    "Select Favorite " + $(this).data('label')
                );

                selectedInvestigations = [];
                loadInvestigations();
            });

            // Track selection order
            $(document).on('change', '.favorite-investigation', function() {
                let value = $(this).val().trim();

                if (this.checked) {
                    if (!selectedInvestigations.includes(value)) {
                        selectedInvestigations.push(value);
                    }
                } else {
                    selectedInvestigations =
                        selectedInvestigations.filter(v => v !== value);
                }
            });

            // Add selected investigations to textarea
            $('#addSelectedInvestigations').on('click', function() {

                if (!currentInvestigationField || selectedInvestigations.length === 0) {
                    $('#favoriteInvestigationsModal').modal('hide');
                    return;
                }

                let oldValue = $(currentInvestigationField).val().trim();

                let existing = oldValue ?
                    oldValue.split('\n').map(v => v.trim().replace(/\.$/, '')) : [];

                // Remove duplicates
                let filtered = selectedInvestigations.filter(v => !existing.includes(v));

                if (filtered.length === 0) {
                    $('#favoriteInvestigationsModal').modal('hide');
                    return;
                }

                let newValue = filtered.map(v => v + '.').join('\n');

                $(currentInvestigationField).val(
                    oldValue.length ? oldValue + '\n' + newValue : newValue
                );

                $(currentInvestigationField)[0].scrollTop =
                    $(currentInvestigationField)[0].scrollHeight;

                selectedInvestigations = [];
                $('.favorite-investigation').prop('checked', false);

                $('#favoriteInvestigationsModal').modal('hide');
            });

            // Clear selection on modal close
            $('#favoriteInvestigationsModal').on('hidden.bs.modal', function() {
                selectedInvestigations = [];
                $('.favorite-investigation').prop('checked', false);
            });

            // Add new investigation
            $('#addInvestigationForm').on('submit', function(e) {
                e.preventDefault();

                $.post($(this).attr('action'), $(this).serialize(), function(res) {
                    if (res.success) {
                        loadInvestigations();
                        $('#addInvestigationForm')[0].reset();
                    }
                }).fail(function() {
                    alert('Error adding investigation');
                });
            });

            // Delete investigation
            $(document).on('click', '.deleteInvestigation', function() {
                let id = $(this).data('id');

                if (!confirm('Delete this investigation?')) return;

                $.ajax({
                    url: '/investigations/' + id,
                    type: 'GET',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#investigation_' + id).remove();
                        }
                    }
                });
            });

        });
    </script>



    {{-- Clinical --}}
    <script>
        $(function() {

            let currentField = null;

            // ⭐ Store selection order
            let selectedClinical = [];

            // Load clinical notes into modal
            function loadClinicals() {
                $.get('/get-clinicals/', function(data) {

                    $('#favoriteClinicalList').html(
                        data.map(item => `
                        <div class="col-4 mb-2" id="clinical_${item.id}">
                            <div class="form-check d-flex align-items-center gap-2">
                                <input type="checkbox"
                                       class="form-check-input favorite-clinical"
                                       value="${item.new_clinical}"
                                       id="clinical_${item.id}_chk">
                                <label class="form-check-label flex-grow-1"
                                       for="clinical_${item.id}_chk">
                                    ${item.new_clinical}
                                </label>
                                <button class="btn btn-sm btn-danger deleteClinical" data-id="${item.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `).join('')
                    );

                    $('#favoriteClinicalModal').modal('show');
                });
            }

            // Open modal
            $(document).on('click', '.openFavoriteClinicalModal', function() {
                currentField = $(this).data('target');

                $('#favoriteClinicalModalLabel').text(
                    "Select Favorite " + $(this).data('label')
                );

                // Reset selection order every time modal opens
                selectedClinical = [];

                loadClinicals();
            });

            // ⭐ Track selection ORDER
            $(document).on('change', '.favorite-clinical', function() {
                let value = $(this).val().trim();

                if (this.checked) {
                    if (!selectedClinical.includes(value)) {
                        selectedClinical.push(value);
                    }
                } else {
                    selectedClinical = selectedClinical.filter(v => v !== value);
                }
            });

            // Add selected clinicals → textarea (IN CLICK ORDER)
            $('#addSelectedClinical').on('click', function() {

                if (!currentField || selectedClinical.length === 0) {
                    $('#favoriteClinicalModal').modal('hide');
                    return;
                }

                let oldValue = $(currentField).val().trim();
                let newValue = selectedClinical.map(v => v + '.').join('\n');

                if (oldValue.length > 0) {
                    $(currentField).val(oldValue + '\n' + newValue);
                } else {
                    $(currentField).val(newValue);
                }

                // Optional: auto-scroll textarea
                $(currentField)[0].scrollTop = $(currentField)[0].scrollHeight;

                // Reset after insert
                selectedClinical = [];
                $('.favorite-clinical').prop('checked', false);

                $('#favoriteClinicalModal').modal('hide');
            });

            // Add new clinical via AJAX
            $('#favoriteClinicalForm').on('submit', function(e) {
                e.preventDefault();

                $.post($(this).attr('action'), $(this).serialize(), function(res) {
                    if (res.success) {
                        loadClinicals();
                        $('#favoriteClinicalForm')[0].reset();
                    }
                }).fail(function() {
                    alert("Error adding clinical. Please try again.");
                });
            });

            // Delete clinical
            $(document).on('click', '.deleteClinical', function() {
                let id = $(this).data('id');

                if (!confirm("Delete this clinical note?")) return;

                $.ajax({
                    url: '/clinicals/' + id,
                    type: 'GET', // keeping your existing route style
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#clinical_' + id).remove();
                        } else {
                            alert("Delete failed");
                        }
                    },
                    error: function() {
                        alert("Error deleting clinical");
                    }
                });
            });

        });
    </script>


    {{-- Examination --}}
    <script>
        $(function() {

            let currentField = null;

            // ⭐ Store selection order (NOT DB order)
            let selectedExamination = [];

            // Load examinations into modal
            function loadExaminations() {
                $.get('/get-examinations/', function(data) {

                    $('#favoriteExaminationList').html(
                        data.map(item => `
                        <div class="col-4 mb-2" id="examination_${item.id}">
                            <div class="form-check d-flex align-items-center gap-2">
                                <input type="checkbox"
                                       class="form-check-input favorite-examination"
                                       value="${item.examination}"
                                       id="examination_${item.id}_chk">
                                <label class="form-check-label flex-grow-1"
                                       for="examination_${item.id}_chk">
                                    ${item.examination}
                                </label>
                                <button class="btn btn-sm btn-danger deleteExamination"
                                        data-id="${item.id}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    `).join('')
                    );

                    $('#favoriteExaminationModal').modal('show');
                });
            }

            // Open modal
            $(document).on('click', '.openFavoriteExaminationModal', function() {
                currentField = $(this).data('target');

                $('#favoriteExaminationModalLabel').text(
                    "Select Favorite " + $(this).data('label')
                );

                // Reset order each time modal opens
                selectedExamination = [];

                loadExaminations();
            });

            // ⭐ Track selection ORDER
            $(document).on('change', '.favorite-examination', function() {
                let value = $(this).val().trim();

                if (this.checked) {
                    if (!selectedExamination.includes(value)) {
                        selectedExamination.push(value);
                    }
                } else {
                    selectedExamination = selectedExamination.filter(v => v !== value);
                }
            });

            // Add selected examinations → textarea (IN CLICK ORDER)
            $('#addSelectedExamination').on('click', function() {

                if (!currentField || selectedExamination.length === 0) {
                    $('#favoriteExaminationModal').modal('hide');
                    return;
                }

                let oldValue = $(currentField).val().trim();
                let newValue = selectedExamination.map(v => v + '.').join('\n');

                if (oldValue.length > 0) {
                    $(currentField).val(oldValue + '\n' + newValue);
                } else {
                    $(currentField).val(newValue);
                }

                // Optional UX improvement
                $(currentField)[0].scrollTop = $(currentField)[0].scrollHeight;

                // Reset after insert
                selectedExamination = [];
                $('.favorite-examination').prop('checked', false);

                $('#favoriteExaminationModal').modal('hide');
            });

            // Add new examination via AJAX
            $('#favoriteExaminationForm').on('submit', function(e) {
                e.preventDefault();

                $.post($(this).attr('action'), $(this).serialize(), function(res) {
                    if (res.success) {
                        loadExaminations();
                        $('#favoriteExaminationForm')[0].reset();
                    }
                }).fail(function() {
                    alert("Error adding examination. Please try again.");
                });
            });

            // Delete examination
            $(document).on('click', '.deleteExamination', function() {
                let id = $(this).data('id');

                if (!confirm("Delete this examination?")) return;

                $.ajax({
                    url: '/examinations/' + id,
                    type: 'GET', // keep as-is (change to DELETE if REST enabled)
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $('#examination_' + id).remove();
                        } else {
                            alert("Delete failed");
                        }
                    },
                    error: function() {
                        alert("Error deleting examination");
                    }
                });
            });

        });
    </script>
@endsection
