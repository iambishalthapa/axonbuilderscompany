<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Unsubscribe Confirmation</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .unsubscribe-container {
            max-width: 500px;
            margin: 80px auto;
            padding: 40px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            text-align: center;
        }

        .unsubscribe-container h1 {
            color: #dc3545;
            font-size: 28px;
            margin-bottom: 20px;
        }

        .unsubscribe-container p {
            font-size: 16px;
            color: #555;
            margin-bottom: 30px;
        }

        .btn-custom {
            background: #0d6efd;
            color: #fff;
            padding: 10px 25px;
            border-radius: 30px;
            transition: background 0.3s;
        }

        .btn-custom:hover {
            background: #0b5ed7;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="unsubscribe-container">
    <h1>{{ $message }}</h1>
    <p>Thank you for staying with us. If you want to subscribe again, please visit our homepage.</p>
    <a href="{{ url('/') }}" class="btn btn-custom">Go to Home</a>
</div>

<!-- Bootstrap JS (optional for interaction) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
