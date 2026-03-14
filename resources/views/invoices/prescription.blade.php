<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Prescription - JYRAJ Clinic</title>
    <style>
        @page {
            size: A4;
            margin: 20mm;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fff;
            color: #000;
        }

        .container {
            width: 100%;
            padding: 0;
            margin: 0;
        }

        .header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 10px 30px;
            border-bottom: 2px solid #888;
        }

        .doctor {
            width: 48%;
            font-size: 14px;
        }

        .clinic-logo {
            text-align: center;
            margin: 15px 0;
        }

        .clinic-logo h2 {
            margin: 5px 0;
            color: #00558a;
            font-weight: 700;
            font-size: 24px;
        }

        .clinic-logo h4 {
            margin: 0;
            font-weight: normal;
            font-size: 16px;
        }

        .patient-info {
            font-size: 15px;
            border-top: 1px dashed #ccc;
            border-bottom: 1px dashed #ccc;
            padding: 10px 30px;
        }

        .patient-info div {
            margin: 4px 0;
        }

        .patient-info span {
            display: inline-block;
            min-width: 80px;
            font-weight: bold;
        }

        .prescription {
            padding: 20px 30px;
        }

        .prescription h3 {
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
            color: #333;
        }

        .prescription ul {
            padding-left: 20px;
            margin-top: 10px;
        }

        .prescription li {
            margin-bottom: 10px;
            font-size: 15px;
        }

        .footer {
            margin-top: 40px;
            font-size: 12px;
            border-top: 1px solid #aaa;
            padding: 10px 30px;
            text-align: center;
            color: #555;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="doctor">
                <strong>Dr. Rajesh Prasad Gupta</strong><br />
                M.B.B.S, DNB (Orthopaedics), NBEMS New Delhi<br />
                Diploma in Sports Medicine (IOC, Switzerland)<br />
                Fellowship: Arthroscopy & Arthroplasty (Germany)<br />
                B.P.T (University of Delhi), MNAMS<br />
                UPMC Reg.: 96813<br />
                <em>Consultant Orthopaedics, Sports Medicine & Joint Replacement</em>
            </div>
            <div class="doctor" style="text-align: right;">
                <strong>Dr. Jyoti Gupta</strong><br />
                M.B.B.S, DGO, DNB (Obs & Gynae)<br />
                VMMC & Safdarjung Hospital, MNAMS<br />
                FNB (Fetal Medicine), Fernandez Hospital, Hyderabad<br />
                MRCOG (UK), FMF Certified (UK)<br />
                UPMC Reg.: 96818<br />
                <em>Consultant High Risk Pregnancy, Fetal Medicine & Genetics</em>
            </div>
        </div>

        <div class="clinic-logo">
            <h2>JYRAJ CLINIC</h2>
            <h4>Noida (U.P.)</h4>
        </div>

        <div class="patient-info">
            <div><span>Name:</span> <span id="pname">John Doe</span></div>
            <div><span>Age:</span> <span id="page">32</span></div>
            <div><span>Sex:</span> <span id="psex">Male</span></div>
            <div><span>Date:</span> <span id="pdate"></span></div>
        </div>

        <div class="prescription">
            <h3>Medicines Prescribed:</h3>
            <ul id="medicineList">
                <!-- Medicines will be inserted dynamically -->
            </ul>
        </div>

        <div class="footer">
            Note: Valid Only for 5 Days<br />
            Address: Shop No. 13, Ground Floor, Tower-Florence Plaza (Paramount Shopping Complex), Paramount Floraville,
            Sector-137, Noida (U.P.)<br />
            Contact: +91 120 4146049, 9407618500, 7879393914<br />
            Website: <a href="https://www.jyrajclinic.com" target="_blank">www.jyrajclinic.com</a> | Email:
            info@jyrajclinic.com
        </div>
    </div>

    <script>
        document.getElementById("pdate").textContent = new Date().toLocaleDateString();

        const medicines = [
            "Tab. Paracetamol 500mg – 1 tab twice daily after food",
            "Cap. Amoxicillin 250mg – 1 cap thrice daily before meals",
            "Tab. Calcium + Vitamin D3 – 1 tab in morning with breakfast"
        ];
        const medList = document.getElementById("medicineList");
        medicines.forEach(med => {
            const li = document.createElement("li");
            li.textContent = med;
            medList.appendChild(li);
        });
    </script>
</body>

</html>
