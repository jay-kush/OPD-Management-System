<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- App favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/admin/images/favicon.ico') }}">
    <title>Prescription - JYRAJ Clinic</title>

    <style>
        @page {
            size: A4;
            /* margin-bottom: 150px; */
            margin: 30px 50px 150px 50px;
        }

        /* @media print {
            .button {
                display: none;
            }
        } */

        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
            color: #222;
        }

        .clinic-logo {
            text-align: center;
            margin-top: 168px;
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
            /* border-top: 1px dashed #ccc; */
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

        .data-content table {
            width: 100%;
        }

        .page-break-avoid {
            page-break-inside: avoid;
            page-break-before: auto;
            page-break-after: auto;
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
                    <div>
                        <span class="label" style="display: inline-block; vertical-align: middle;">Date:</span>
                        <span
                            style="display: inline-block; vertical-align: middle;">{{ \Carbon\Carbon::now('Asia/Kolkata')->format('d-m-Y') }},
                            <b>Time:</b> {{ \Carbon\Carbon::now('Asia/Kolkata')->format('h:i A') }}</span>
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

        <div class="prescription">
            {{-- <h3>Prescription Data</h3> --}}

            @if ($appointment->prescriptionData)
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

                @if (collect($allergy)->keys()->some(fn($key) => !empty($appointment->prescriptionData->$key)))
                    <div class="page-break-avoid" style="padding: 5px 0;">
                        <strong style="display:inline-block; margin-bottom:5px;">
                            Allergy
                        </strong>

                        <section class="data-content" style="padding: 5px 0;">
                            <table class="table table-borderless" style="font-size: 12px; width:100%;">
                                @php $count = 0; @endphp
                                <tr>
                                    @foreach ($allergy as $key => $label)
                                        @if (!empty($appointment->prescriptionData->$key))
                                            <td style="vertical-align: top; width:33%;">
                                                <strong
                                                    style="text-decoration: underline; display:inline-block; margin-bottom:5px;">
                                                    {{ $label }}
                                                </strong>
                                                <pre style="white-space: pre-wrap; margin:0; font-family: inherit;">{{ $appointment->prescriptionData->$key }}</pre>
                                            </td>
                                            @php $count++; @endphp
                                            @if ($count % 3 == 0)
                                </tr>
                                <tr>
                @endif
            @endif
            @endforeach
            </tr>
            </table>
            </section>
        </div>
        @endif
        @endif

        {{-- ========== CHIEF COMPLAINTS ========== --}}
        @php
            $complaints = [
                'complaints' => 'Chief Complaints',
                'illness' => 'History of Present Illness',
            ];
        @endphp

        @if (collect($complaints)->keys()->some(fn($key) => !empty($appointment->prescriptionData->$key)))
            <div class="data-content page-break-avoid" style="padding: 5px 0">
                <table class="table table-borderless" style="font-size: 12px; width:100%;">
                    @foreach ($complaints as $key => $label)
                        @if (!empty($appointment->prescriptionData->$key))
                            <tr>
                                <td style="width:100%; vertical-align: top;">
                                    <strong
                                        style="text-decoration: underline; display:inline-block; margin-bottom: 5px;">{{ $label }}</strong>
                                    <pre style="white-space: pre-wrap; margin:0; font-family: inherit;">{{ $appointment->prescriptionData->$key }}</pre>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </table>
            </div>
        @endif

        {{-- ========== PAST HISTORY ========== --}}
        @php
            $history = [
                'past_history' => 'Past History',
                'personal_history' => 'Personal and Socioeconomic History',
                'family_history' => 'Family History',
                'disease' => 'Disease',
                'relationship' => 'Relationship',
            ];
        @endphp

        @if (collect($history)->keys()->some(fn($key) => !empty($appointment->prescriptionData->$key)))
            <section class="data-content page-break-avoid" style="padding: 5px 0">
                <table class="table table-borderless" style="font-size: 12px; width:100%;">
                    @php $count = 0; @endphp
                    <tr>
                        @foreach ($history as $key => $label)
                            @if (!empty($appointment->prescriptionData->$key))
                                <td style="vertical-align: top; width:33%;">
                                    <strong
                                        style="text-decoration: underline; display:inline-block; margin-bottom:5px;">
                                        {{ $label }}
                                    </strong>
                                    <pre style="white-space: pre-wrap; margin:0; font-family: inherit;">{{ $appointment->prescriptionData->$key }}</pre>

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

        {{-- ========== PHYSICAL EXAMINATION ========== --}}
        @php
            $exam = [
                'physical' => 'Physical Examination',
                'systemic' => 'Systemic Examination',
            ];
        @endphp

        @if (collect($exam)->keys()->some(fn($key) => !empty($appointment->prescriptionData->$key)))
            <div class="data-content page-break-avoid" style="padding: 5px 0">
                <table class="table table-borderless" style="font-size: 12px; width:100%;">
                    @foreach ($exam as $key => $label)
                        @if (!empty($appointment->prescriptionData->$key))
                            <tr>
                                <td style="width:100%; vertical-align: top;">
                                    <strong
                                        style="text-decoration: underline; display:inline-block; margin-bottom: 5px;">
                                        {{ $label }}
                                    </strong>
                                    <pre style="white-space: pre-wrap; margin:0; font-family: inherit;">{{ $appointment->prescriptionData->$key }}</pre>

                                </td>
                            </tr>
                        @endif
                    @endforeach
                </table>
            </div>
        @endif

        {{-- ========== Investigation ========== --}}
        @if (!empty($appointment->prescriptionData->investigation))
            <div class="data-content page-break-avoid" style="padding: 5px 0">

                <!-- Underlined Heading with 10px bottom margin -->
                <strong style="text-decoration: underline; display:inline-block; margin-bottom:5px;">
                    Investigation
                </strong>

                <table class="table table-borderless" style="font-size: 12px; width:100%;">
                    <tr>
                        <td style="vertical-align: top;">
                            <pre style="white-space: pre-wrap; margin:0; font-family: inherit;">{{ $appointment->prescriptionData->investigation }}</pre>

                        </td>
                    </tr>
                </table>
            </div>
        @endif

        {{-- ========== CLINICAL NOTES ========== --}}
        @if (!empty($appointment->prescriptionData->clinical_notes))
            <div class="data-content page-break-avoid" style="padding: 5px 0">

                <!-- Underlined Heading with 10px bottom margin -->
                <strong style="text-decoration: underline; display:inline-block; margin-bottom:5px;">
                    Clinical Notes / Old Reports
                </strong>
                <table class="table table-borderless" style="font-size: 12px; width:100%;">
                    <tr>
                        <td style="vertical-align: top;">
                            <pre style="white-space: pre-wrap; margin:0; font-family: inherit;">{{ $appointment->prescriptionData->clinical_notes }}</pre>
                        </td>
                    </tr>
                </table>
            </div>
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

        @if (collect($diagnosis)->keys()->some(fn($key) => !empty($appointment->prescriptionData->$key)))
            <!-- Underlined Heading with 10px bottom margin -->
            <div class="page-break-avoid" style="padding: 5px 0;">
                <strong style="text-decoration: underline; display:inline-block; margin-bottom:10px;">
                    Provisional Diagnosis
                </strong>

                <section class="data-content" style="padding: 5px 0;">
                    <table class="table table-borderless" style="font-size: 12px; width:100%;">
                        @php $count = 0; @endphp
                        <tr>
                            @foreach ($diagnosis as $key => $label)
                                @if (!empty($appointment->prescriptionData->$key))
                                    <td style="vertical-align: top; width:33%;">
                                        <strong
                                            style="text-decoration: underline; display:inline-block; margin-bottom:5px;">
                                            {{ $label }}
                                        </strong>
                                        <pre style="white-space: pre-wrap; margin:0; font-family: inherit;">{{ $appointment->prescriptionData->$key }}</pre>
                                    </td>
                                    @php $count++; @endphp
                                    @if ($count % 3 == 0)
                        </tr>
                        <tr>
        @endif
        @endif
        @endforeach
        </tr>
        </table>
        </section>
    </div>
    @endif

    {{-- ========== PROCEDURE ========== --}}
    @php
        $procedure = [
            'procedure' => 'Procedure Advised',
            'other_procedure' => 'Other Procedure',
        ];
    @endphp

    @if (collect($procedure)->keys()->some(fn($key) => !empty($appointment->prescriptionData->$key)))
        <!-- Underlined Heading with 10px bottom margin -->
        <div class="page-break-avoid" style="padding: 5px 0;">
            <strong style="text-decoration: underline; display:inline-block; margin-bottom:10px;">
                Procedure
            </strong>

            <section class="data-content" style="padding: 5px 0;">
                <table class="table table-borderless" style="font-size: 12px; width:100%;">
                    @foreach ($procedure as $key => $label)
                        @if (!empty($appointment->prescriptionData->$key))
                            <tr>
                                <td style="vertical-align: top;">
                                    <strong
                                        style="text-decoration: underline; display:inline-block; margin-bottom:5px;">
                                        {{ $label }}
                                    </strong>
                                    <pre style="white-space: pre-wrap; margin:0; font-family: inherit;">{{ $appointment->prescriptionData->$key }}</pre>

                                </td>
                            </tr>
                        @endif
                    @endforeach
                </table>
            </section>
        </div>
    @endif

    {{-- ========== MEDICINES PRESCRIBED (MOVE THIS HERE) ========== --}}
    @if ($appointment->prescriptions->count())
        <h4>Medicine Advised</h4>
        <table class="prescription-table" style="width: 100%; border-collapse: collapse; border: 1px solid #000;">
            <thead>
                <tr>
                    <th style="border: 1px solid #000; padding: 8px;">Sno</th>
                    <th style="border: 1px solid #000; padding: 8px;">Medicine</th>
                    <th style="border: 1px solid #000; padding: 8px;">Schedule</th>
                    <th style="border: 1px solid #000; padding: 8px;">Instruction</th>
                    <th style="border: 1px solid #000; padding: 8px;">Days</th>
                    <th style="border: 1px solid #000; padding: 8px;">Route</th>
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
                        <td style="border: 1px solid #000; padding: 8px;">{{ $p->schedule }}</td>
                        <td style="border: 1px solid #000; padding: 8px;">{{ $p->instructions }}</td>
                        <td style="border: 1px solid #000; padding: 8px;">{{ $p->days }}</td>
                        <td style="border: 1px solid #000; padding: 8px;">{{ $p->route }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ========== Medicine Desc ========== --}}
    @if (!empty($appointment->prescriptionData->medicine_desc))
        <div class="page-break-avoid" style="padding: 5px 0;">
            <table class="table table-borderless" style="font-size: 12px; width:100%;">
                <tr>
                    <td style="vertical-align: top;">
                        <pre style="white-space: pre-wrap; margin:0; font-family: inherit;">{{ $appointment->prescriptionData->medicine_desc }}</pre>
                    </td>
                </tr>
            </table>
        </div>
    @endif

    {{-- ========== Adviced ========== --}}
    @if (!empty($appointment->prescriptionData->advised))
        <div class="page-break-avoid" style="padding: 5px 0;">

            <!-- Underlined Heading with 10px bottom margin -->
            <strong style="text-decoration: underline; display:inline-block; margin-bottom:10px;">
                Adviced
            </strong>

            <table class="table table-borderless" style="font-size: 12px; width:100%;">
                <tr>
                    <td style="vertical-align: top;">

                        <!-- Preserve exact formatting -->
                        <pre style="white-space: pre-wrap; margin:0; font-family: inherit;">{{ $appointment->prescriptionData->advised }}</pre>

                    </td>
                </tr>
            </table>

        </div>
    @endif

    {{-- ========== OTHERS ========== --}}
    @php
        $others = [
            'examination' => 'Examination',
            'next_visit' => 'Next Visit',
        ];
    @endphp

    @if (collect($others)->keys()->some(fn($key) => !empty($appointment->prescriptionData->$key)))
        <div class="page-break-avoid" style="padding: 5px 0;">
            <strong style="display:inline-block; margin-bottom:5px;">
                Others
            </strong>

            <section class="data-content">
                <table class="table table-borderless" style="font-size: 12px; width:100%;">
                    @php $count = 0; @endphp
                    <tr>
                        @foreach ($others as $key => $label)
                            @if (!empty($appointment->prescriptionData->$key))
                                <td style="vertical-align: top; width:33%;">
                                    <strong style="text-decoration: underline; display:inline-block;">
                                        {{ $label }}:
                                    </strong>

                                    @if ($key === 'next_visit')
                                        {{ \Carbon\Carbon::parse($appointment->prescriptionData->$key)->format('d-m-Y') }}
                                    @else
                                        <pre style="white-space: pre-wrap; margin:0; font-family: inherit;">{{ $appointment->prescriptionData->$key }}</pre>
                                    @endif

                                </td>
                                @php $count++; @endphp
                                @if ($count % 3 == 0)
                    </tr>
                    <tr>
    @endif
    @endif
    @endforeach
    </tr>
    </table>
    </section>

    </div>
    @endif


    </div>
    </div>

    @if ($userEmail == 'DRRAJESHPHYSIO@GMAIL.COM')
        <div class="page-break-avoid" style="text-align: right; position: relative; bottom: 0; margin-top: 30px;">
            <h5 style="margin-bottom: 0;">Dr. Rajesh Prasad Gupta</h5>
            <h5 style="margin:0; margin-top: 2px;">MBBS, DNB (Orthopedics)</h5>
            <h5 style="margin:0; margin-top: 2px;">UPMC Reg:- 96813</h5>
            <img src="data:image/png;base64,{{ $signBase64 }}" style="width:120px; margin-top: 2px;"
                alt="">
        </div>
    @elseif ($userEmail == 'JYOTIGUPTADR@GMAIL.COM')
        <div class="page-break-avoid" style="text-align: right; position: relative; bottom: 0; margin-top: 30px;">
            <h5 style="margin-bottom: 0;">Dr. Jyoti Gupta</h5>
            <h5 style="margin:0; margin-top: 2px;">MBBS, DNB (OBS & GYNAE)</h5>
        </div>
    @elseif ($userEmail == 'doctor@gmail.com')
        <div class="page-break-avoid" style="text-align: right; position: relative; bottom: 0; margin-top: 30px;">
            <h5 style="margin-bottom: 0;">Dr. Rajesh Prasad Gupta</h5>
            <h5 style="margin:0; margin-top: 2px;">MBBS, DNB (Orthopedics)</h5>
            <img src="data:image/png;base64,{{ $signBase64 }}" style="width:120px; margin-top: 2px;"
                alt="">
        </div>
    @endif


    {{-- ✅ DOMPDF PAGE NUMBER SCRIPT --}}
    <script type="text/php">
    if (isset($pdf)) {
        $text = "Page {PAGE_NUM}/{PAGE_COUNT}";
        $size = 9;
        $font = $fontMetrics->getFont("Helvetica", "normal");

        $x = $pdf->get_width() - 80;
        $y = $pdf->get_height() - 30;

        $pdf->page_text($x, $y, $text, $font, $size);
    }
    </script>
</body>

</html>
