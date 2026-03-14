<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Appointment Confirmation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .email-wrapper {
            width: 100%;
            padding: 40px 0;
            background-color: #f2f2f2;
        }

        .container {
            background-color: #ffffff;
            width: 90%;
            margin: 0 auto;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background-color: #2c3e50;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }

        .main-heading {
            font-size: 30px;
            font-weight: bold;
            color: #27ae60;
            text-align: center;
            margin: 30px 0 10px;
        }

        .content {
            padding: 30px;
            font-size: 16px;
            color: #333333;
            line-height: 1.7;
        }

        .content p {
            margin: 10px 0;
        }

        .button {
            display: inline-block;
            background-color: #27ae60;
            color: #ffffff;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 20px;
        }

        .footer {
            background-color: #f9f9f9;
            color: #888888;
            font-size: 13px;
            padding: 20px;
            text-align: center;
        }

        @media (max-width: 600px) {
            .content {
                padding: 20px;
            }

            .main-heading {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <div class="container">
            <div class="header">
                <h1>Jyraj Clinic</h1>
            </div>

            <div class="content">
                <div class="main-heading">
                    Your appointment has been confirmed
                </div>

                <p>Hello <strong>{{ $patient->name }}</strong>,</p>
                <p>We’re pleased to confirm your appointment at <strong>Jyraj Clinic</strong>.</p>

                <p><strong>Doctor:</strong> {{ $doctor->name }}</p>
                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($data['date'])->format('d M Y') }}</p>
                <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($data['date'])->format('h:i A') }}</p>

                <p>If you have any questions or need to reschedule, feel free to contact us at:</p>
                <p><strong>📞 9407618500</strong></p>

                <a href="tel:9407618500" class="button">Call Jyraj Clinic</a>

                <p>We look forward to seeing you soon!</p>
            </div>

            <div class="footer">
                — Team Jyraj Clinic <br>
                Developed by Help Together Group
            </div>
        </div>
    </div>
</body>

</html>
