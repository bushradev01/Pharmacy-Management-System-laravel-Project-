<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>PharmaCare | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Lato', sans-serif;
        }
        .bg-image {
            background-image: url('{{ asset('images/image3.jpg') }}');
            height: 100%;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .btn-login {
            background-color: #002f6c;
            color: #fff;
            padding: 1rem 4rem;
            border-radius: 50px;
            margin: 10px;
            font-weight: 700;
        }
        .btn-back {
            background-color: #fff;
            color: #002f6c;
            padding: 1rem 4rem;
            border-radius: 50px;
            margin: 10px;
            border: 2px solid #002f6c;
            font-weight: 700;
        }
    </style>
</head>

<body>
<div class="bg-image">
    <a href="{{ url('/panel') }}" class="btn btn-login">Login</a>
    <a href="{{ url('/') }}" class="btn btn-back">Back</a>
</div>
</body>
</html>
