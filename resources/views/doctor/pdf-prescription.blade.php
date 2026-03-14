<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- App favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/admin/images/favicon.ico') }}">
    <title>Prescription - JYRAJ Clinic</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        @page {
            size: A4;
        }

        @media print {
            .button {
                display: none;
            }
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
            color: #222;
        }

        .clinic-logo {
            margin-top: 190px;
            text-align: center;
        }

        .clinic-logo h2 {
            color: #00558a;
            font-weight: 700;
            margin: 0;
            font-size: 22px;
        }

        .clinic-logo h4 {
            margin: 5px 0 15px;
            font-weight: normal;
            color: #555;
        }

        .patient-info {
            font-size: 15px;
            border-top: 1px dashed #ccc;
            border-bottom: 1px dashed #ccc;
            padding: 15px 30px;
            line-height: 1.5;
        }

        .label {
            font-weight: bold;
            color: #444;
            display: inline-block;
            min-width: 100px;
        }

        .prescription {
            padding: 0;
        }

        .prescription h3 {
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
            color: #00558a;
        }

        .prescription h4 {
            margin: 3px 0;
            font-size: 15px;
            /* background-color: rgba(0, 128, 0, 0.473); */
            padding: 2px 3px;
        }

        .prescription td {
            font-size: 13px;
        }

        .prescription ul {
            padding-left: 20px;
            /* margin-top: 10px; */
        }

        .prescription li {
            /* margin-bottom: 10px; */
            font-size: 15px;
        }

        .footer {
            margin-top: 40px;
            font-size: 13px;
            border-top: 1px solid #aaa;
            padding: 15px 30px;
            text-align: center;
            color: #555;
            background-color: #f1f1f1;
        }

        .footer a {
            color: #00558a;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .prescription .row>div {
            font-size: 14px;
            line-height: 1.5;
        }

        .data-content {
            margin: 0px;
        }

        .data-content table {
            width: 100%;
        }

        .data-content td {
            padding: 2px;
        }

        table th {
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="clinic-logo">
            {{-- <h2>JYRAJ CLINIC - NOIDA (U.P.)</h2> --}}
        </div>

        <div class="patient-info">
            <div class="row">
                <!-- Column 1 -->
                <div class="col-6" style="float: left; width: 50%;">
                    <div>
                        <span class="label" style="display: inline-block; vertical-align: middle;">Name:</span>
                        <span
                            style="display: inline-block; vertical-align: middle;">{{ $appointment->patient->name }}</span>
                    </div>
                    <div>
                        <span class="label" style="display: inline-block; vertical-align: middle;">Age:</span>
                        <span
                            style="display: inline-block; vertical-align: middle;">{{ $appointment->patient->age ? \Carbon\Carbon::parse($appointment->patient->age)->age . ' years' : '-' }}</span>
                    </div>
                    <div>
                        <span class="label" style="display: inline-block; vertical-align: middle;">Sex:</span>
                        <span
                            style="display: inline-block; vertical-align: middle;">{{ $appointment->patient->gender }}</span>
                    </div>
                </div>

                <!-- Column 2 -->
                <div class="col-6" style="float: right; width: 50%;">
                    <div>
                        <span class="label" style="display: inline-block; vertical-align: middle;">Weight:</span>
                        <span style="display: inline-block; vertical-align: middle;">{{ $appointment->patient->weight }}
                            kg</span>
                    </div>
                    <div>
                        <span class="label" style="display: inline-block; vertical-align: middle;">Temp.:</span>
                        <span
                            style="display: inline-block; vertical-align: middle;">{{ $appointment->patient->temperature }}°F</span>
                    </div>
                </div>
            </div>

            <div style="clear: both;"></div>

        </div>

        <div class="prescription">
            {{-- <h3>Medicines Prescribed:</h3> --}}
            <ul style="font-size: 8px;">
                @foreach ($appointment->prescriptions as $prescription)
                @endforeach
            </ul>
        </div>

        @php
            $uniqueExaminations = $appointment->prescriptions->pluck('examination')->unique();
        @endphp

        <div class="prescription">
            {{-- ========== ALLERGY ========== --}}
            @if ($appointment->allergies->count() > 0)
                <h4>Allergy</h4>
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
                    <tr>
                        <th>Drugs</th>
                        <th>Reaction</th>
                        <th>Intensity</th>
                        <th>Duration</th>
                        <th>Informed By</th>
                    </tr>
                    <tr>
                        <td>{{ optional($appointment->allergies->where('type', 'drugs')->first())->value }}</td>
                        <td>{{ optional($appointment->allergies->where('type', 'reaction')->first())->value }}</td>
                        <td>{{ optional($appointment->allergies->where('type', 'intensity')->first())->value }}</td>
                        <td>{{ optional($appointment->allergies->where('type', 'duration')->first())->value }}</td>
                        <td>{{ optional($appointment->allergies->where('type', 'informed')->first())->value }}</td>
                    </tr>
                </table>
            @endif

            {{-- ========== CHIEF COMPLAINTS ========== --}}
            @if ($appointment->complaints->count() > 0)
                <h4>Chief Complaints</h4>
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
                    @foreach ($appointment->complaints as $complaint)
                        <tr>
                            <td>{{ $complaint->new_complaint }}</td>
                        </tr>
                    @endforeach
                </table>
            @endif

            {{-- ========== PAST HISTORY ========== --}}
            @if ($appointment->pastHistories->count() > 0)
                <h4>Past History</h4>
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
                    <tr>
                        <th>Past History</th>
                        <th>Personal/Socioeconomic History</th>
                        <th>Family History</th>
                        <th>Disease</th>
                        <th>Relationship</th>
                    </tr>
                    <tr>
                        <td>{{ optional($appointment->pastHistories->where('type', 'past_history')->first())->value }}
                        </td>
                        <td>{{ optional($appointment->pastHistories->where('type', 'personal_history')->first())->value }}
                        </td>
                        <td>{{ optional($appointment->pastHistories->where('type', 'family_history')->first())->value }}
                        </td>
                        <td>{{ optional($appointment->pastHistories->where('type', 'disease')->first())->value }}</td>
                        <td>{{ optional($appointment->pastHistories->where('type', 'relationship')->first())->value }}
                        </td>
                    </tr>
                </table>
            @endif

            {{-- ========== PHYSICAL EXAMINATION ========== --}}
            @if ($appointment->physicalExamis->count() > 0)
                <h4>Physical Examination</h4>
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
                    <tr>
                        <th>Physical</th>
                        <th>Systemic</th>
                    </tr>
                    <tr>
                        <td>{{ optional($appointment->physicalExamis->where('type', 'physical')->first())->value }}
                        </td>
                        <td>{{ optional($appointment->physicalExamis->where('type', 'systemic')->first())->value }}
                        </td>
                    </tr>
                </table>
            @endif

            {{-- ========== CLINICAL NOTES ========== --}}
            @if ($appointment->clinicals->count() > 0)
                <h4>Clinical Notes / Old Reports</h4>
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
                    @foreach ($appointment->clinicals as $clinical)
                        <tr>
                            <td>{{ $clinical->new_clinical }}</td>
                        </tr>
                    @endforeach
                </table>
            @endif

            {{-- ========== PROVISIONAL DIAGNOSIS ========== --}}
            @if ($appointment->diagnosis->count() > 0)
                <h4>Provisional Diagnosis</h4>
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
                    <tr>
                        <th>Diagnosis</th>
                        <th>Stage</th>
                        <th>Type</th>
                        <th>Diagnosis Notes</th>
                    </tr>
                    <tr>
                        <td>{{ optional($appointment->diagnosis->where('type', 'diagnosis')->first())->value }}
                        </td>
                        <td>{{ optional($appointment->diagnosis->where('type', 'stage')->first())->value }}</td>
                        <td>{{ optional($appointment->diagnosis->where('type', 'type')->first())->value }}</td>
                        <td>{{ optional($appointment->diagnosis->where('type', 'diagnosis_notes')->first())->value }}
                        </td>
                    </tr>
                </table>
            @endif

            {{-- ========== PROCEDURE ========== --}}
            @if ($appointment->procedures->count() > 0)
                <h4>Procedure</h4>
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
                    <tr>
                        <th>Procedure Advised</th>
                        <th>Other Procedure</th>
                    </tr>
                    <tr>
                        <td>{{ optional($appointment->procedures->where('type', 'procedure')->first())->value }}
                        </td>
                        <td>{{ optional($appointment->procedures->where('type', 'other_procedure')->first())->value }}
                        </td>
                    </tr>
                </table>
            @endif

            {{-- ========== MEDICINES PRESCRIBED (MOVE THIS HERE) ========== --}}
            @if ($appointment->prescriptions->count())
                <h4>Medicine Advised</h4>
                <table class="prescription-table"
                    style="width: 100%; border-collapse: collapse; border: 1px solid #000;">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #000; padding: 8px;">Sno</th>
                            <th style="border: 1px solid #000; padding: 8px;">Medicine</th>
                            <th style="border: 1px solid #000; padding: 8px;">Dosage</th>
                            <th style="border: 1px solid #000; padding: 8px;">Instruction</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($appointment->prescriptions as $index => $p)
                            <tr>
                                <td style="border: 1px solid #000; padding: 8px;">{{ $index + 1 }}</td>
                                <td style="border: 1px solid #000; padding: 8px;">
                                    {{ $p->medicine }}
                                    @if (!empty($p->composition))
                                        <br /><small>({{ $p->composition }})</small>
                                    @endif
                                </td>
                                <td style="border: 1px solid #000; padding: 8px;">{{ $p->dosage }}</td>
                                <td style="border: 1px solid #000; padding: 8px;">{{ $p->instructions }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif


            {{-- ========== ADVICED ========== --}}
            @if ($appointment->adviseds->count() > 0)
                <h4>Adviced</h4>
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
                    @foreach ($appointment->adviseds as $advised)
                        <tr>
                            <td>{{ $advised->new_advised }}</td>
                        </tr>
                    @endforeach
                </table>
            @endif

            {{-- ========== OTHERS ========== --}}
            @if (!empty($prescription->data->examination) || !empty($prescription->data->next_visit))
                <h4>Others</h4>
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
                    <tr>
                        <th>Examination</th>
                        <th>Next Visit</th>
                    </tr>
                    <tr>
                        <td>
                            {!! !empty($prescription->data->examination) ? nl2br(e($prescription->data->examination)) : '' !!}
                        </td>
                        <td>
                            @if (!empty($prescription->data->next_visit))
                                {{ \Carbon\Carbon::parse($prescription->data->next_visit)->format('d-m-Y') }}
                            @endif
                        </td>
                    </tr>
                </table>
            @endif
        </div>
        @if (auth()->user()->email == 'DRRAJESHPHYSIO@GMAIL.COM')
            <div class="" style="text-align: right; position: relative; bottom: 0; margin-top: 30px;">
                <h5 style="margin-bottom: 0;">Dr. Rajesh Prasad Gupta</h5>
                <h5 style="margin:0; margin-top: 2px;">MBBS, DNB (Orthopedics)</h5>
            </div>
        @elseif (auth()->user()->email == 'JYOTIGUPTADR@GMAIL.COM')
            <div class="" style="text-align: right; position: relative; bottom: 0; margin-top: 30px;">
                <h5 style="margin-bottom: 0;">Dr. Jyoti Gupta</h5>
                <h5 style="margin:0; margin-top: 2px;">MBBS, DNB (OBS & GYNAE)</h5>
            </div>
        @endif
    </div>
</body>

</html>
