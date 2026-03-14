<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Successful</title>
    <link rel="shortcut icon" href="{{ asset('assets/favicon.png') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        body {
            background: linear-gradient(135deg, #e0f7e9, #c6f1d6);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .success-card {
            max-width: 600px;
            margin: auto;
            background: #fff;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
        }

        .success-card h1 {
            color: #28a745;
            font-weight: bold;
        }

        .btn-custom {
            background-color: #28a745;
            color: white;
            border-radius: 30px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #218838;
            color: white;
        }

        .success-img {
            width: 200px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <div class="container d-flex align-items-center justify-content-center min-vh-100">
        <div class="success-card text-center">
            <img src="{{ asset('assets/success.gif') }}" alt="Success" class="success-img">
            <h1>Submitted Successfully</h1>
            <p class="mt-3 text-muted">Thank you! The patient information has been saved successfully.</p>


        </div>
    </div>

</body>

</html>
