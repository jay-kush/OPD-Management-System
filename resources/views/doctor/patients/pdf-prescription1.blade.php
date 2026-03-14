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
            {{-- <h3>Prescription Data</h3> --}}

            @if (isset($prescription) && isset($prescription->data))
                {{-- ========== ALLERGY ========== --}}
                @php
                    $allergy = [
                        'drugs' => 'Drugs',
                        'reaction' => 'Reaction',
                        'intensity' => 'Intensity',
                        'duration' => 'Duration',
                        'informed' => 'Informed By',
                    ];
                @endphp
                @if (collect($allergy)->keys()->some(fn($key) => !empty($prescription->data->$key)))
                    <h4>Allergy</h4>
                    <section class="data-content">
                        <table>
                            @php $count = 0; @endphp
                            <tr>
                                @foreach ($allergy as $key => $label)
                                    @if (!empty($prescription->data->$key))
                                        <td><strong>{{ $label }}:</strong> {{ $prescription->data->$key }}</td>
                                        @php $count++; @endphp

                                        {{-- Start new row after every 3 columns --}}
                                        @if ($count % 3 == 0)
                            </tr>
                            <tr>
                @endif
            @endif
            @endforeach
            </tr>
            </table>
            </section>
            @endif

            {{-- ========== CHIEF COMPLAINTS ========== --}}
            @if (!empty($prescription->data->complaints))
                <h4>Chief Complaints</h4>
                {{-- <p>{{ $prescription->data->complaints }}</p> --}}
                <table>
                    <tr>
                        <td> {{ $prescription->data->complaints }}</td>
                    </tr>
                </table>
            @endif

            {{-- ========== PAST HISTORY ========== --}}
            @php
                $history = [
                    'past_history' => '',
                    'personal_history' => 'Personal and Socioeconomic History',
                    'family_history' => 'Family History',
                    'disease' => 'Disease',
                    'relationship' => 'Relationship',
                ];
            @endphp
            @if (collect($history)->keys()->some(fn($key) => !empty($prescription->data->$key)))
                <h4>Past History</h4>
                {{-- <div class="row">
                    @foreach ($history as $key => $label)
                        @if (!empty($prescription->data->$key))
                            <div class="col-md-6 mb-2">
                                <strong>{{ $label }}:</strong> {{ $prescription->data->$key }}
                            </div>
                        @endif
                    @endforeach
                </div> --}}
                <section class="data-content">
                    <table>
                        @php $count = 0; @endphp
                        <tr>
                            @foreach ($history as $key => $label)
                                @if (!empty($prescription->data->$key))
                                    <td><strong>{{ $label }}:</strong> {{ $prescription->data->$key }}</td>
                                    @php $count++; @endphp

                                    {{-- Start new row after every 3 columns --}}
                                    @if ($count % 3 == 0)
                        </tr>
                        <tr>
            @endif
            @endif
            @endforeach
            </tr>
            </table>
            </section>
            @endif

            {{-- ========== PHYSICAL EXAMINATION ========== --}}
            @php
                $exam = ['physical' => '', 'systemic' => 'Systemic Examination'];
            @endphp

            @if (collect($exam)->keys()->some(fn($key) => !empty($prescription->data->$key)))
                <h4>Physical Examination</h4>
                <div class="row data-content" style="padding: 5px 0">
                    @foreach ($exam as $key => $label)
                        @if (!empty($prescription->data->$key))
                            <div class="col-md-6 mb-2" style="font-size: 12px;">
                                <strong>{{ $label }}:</strong> {{ $prescription->data->$key }}
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

            {{-- ========== CLINICAL NOTES ========== --}}
            @if (!empty($prescription->data->clinical_notes))
                <h4>Clinical Notes / Old Reports</h4>
                {{-- <p>{{ $prescription->data->clinical_notes }}</p> --}}
                <table>
                    <tr>
                        <td> {{ $prescription->data->clinical_notes }}
                        </td>
                    </tr>
                </table>
            @endif

            {{-- ========== PROVISIONAL DIAGNOSIS ========== --}}
            @php
                $diagnosis = [
                    'diagnosis' => 'Diagnosis',
                    'stage' => 'Stage',
                    'type' => 'Type',
                    'diagnosis_notes' => 'Diagnosis Notes',
                ];
            @endphp
            @if (collect($diagnosis)->keys()->some(fn($key) => !empty($prescription->data->$key)))
                <h4>Provisional Diagnosis</h4>
                {{-- <div class="row">
                    @foreach ($diagnosis as $key => $label)
                        @if (!empty($prescription->data->$key))
                            <div class="col-md-6 mb-2">
                                <strong>{{ $label }}:</strong> {{ $prescription->data->$key }}
                            </div>
                        @endif
                    @endforeach
                </div> --}}
                <section class="data-content">
                    <table>
                        @php $count = 0; @endphp
                        <tr>
                            @foreach ($diagnosis as $key => $label)
                                @if (!empty($prescription->data->$key))
                                    <td><strong>{{ $label }}:</strong> {{ $prescription->data->$key }}</td>
                                    @php $count++; @endphp

                                    {{-- Start new row after every 3 columns --}}
                                    @if ($count % 3 == 0)
                        </tr>
                        <tr>
            @endif
            @endif
            @endforeach
            </tr>
            </table>
            </section>
            @endif

            {{-- ========== PROCEDURE ========== --}}
            @php
                $procedure = ['procedure' => 'Procedure Advised', 'other_procedure' => 'Other Procedure'];
            @endphp
            @if (collect($procedure)->keys()->some(fn($key) => !empty($prescription->data->$key)))
                <h4>Procedure</h4>
                {{-- <div class="row">
                    @foreach ($procedure as $key => $label)
                        @if (!empty($prescription->data->$key))
                            <div class="col-md-6 mb-2">
                                <strong>{{ $label }}:</strong> {{ $prescription->data->$key }}
                            </div>
                        @endif
                    @endforeach
                </div> --}}
                <section class="data-content">
                    <table>
                        @php $count = 0; @endphp
                        <tr>
                            @foreach ($procedure as $key => $label)
                                @if (!empty($prescription->data->$key))
                                    <td><strong>{{ $label }}:</strong> {{ $prescription->data->$key }}</td>
                                    @php $count++; @endphp

                                    {{-- Start new row after every 3 columns --}}
                                    @if ($count % 3 == 0)
                        </tr>
                        <tr>
            @endif
            @endif
            @endforeach
            </tr>
            </table>
            </section>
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


            {{-- ========== Adviced ========== --}}
            @if (!empty($prescription->data->advised))
                <h4>Adviced</h4>
                {{-- <p>{{ $prescription->data->complaints }}</p> --}}
                <table>
                    <tr>
                        <td> {{ $prescription->data->advised }}</td>
                    </tr>
                </table>
            @endif

            {{-- ========== OTHERS ========== --}}
            @php
                $others = ['examination' => 'Examination', 'next_visit' => 'Next Visit'];
            @endphp
            @if (collect($others)->keys()->some(fn($key) => !empty($prescription->data->$key)))
                <h4 style="margin-top: 10px;">Others</h4>
                <section class="data-content">
                    <table>
                        @php $count = 0; @endphp
                        <tr>
                            @foreach ($others as $key => $label)
                                @if (!empty($prescription->data->$key))
                                    <td><strong>{{ $label }}:</strong>
                                        @if ($key === 'next_visit')
                                            {{ \Carbon\Carbon::parse($prescription->data->$key)->format('d-m-Y') }}
                                        @else
                                            {{-- <!--{{ $prescription->data->$key }}--> --}}
                                            {!! nl2br(e($prescription->data->$key)) !!}
                                        @endif
                                    </td>
                                    @php $count++; @endphp

                                    {{-- Start new row after every 3 columns --}}
                                    @if ($count % 3 == 0)
                        </tr>
                        <tr>
            @endif
            @endif
            @endforeach
            </tr>
            </table>
            </section>
            @endif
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
