<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'RRA') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;700&display=swap" rel="stylesheet">

    <link href="{{ asset('fe/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('fe/css/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('fe/css/apexcharts.css') }}" rel="stylesheet">
    <link href="{{ asset('fe/css/tooplate-mini-finance.css') }}" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .main-wrapper {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body>
    <main class="main-wrapper">
        @yield('content')
    </main>

    <script src="{{ asset('fe/js/jquery.min.js') }}"></script>
    <script src="{{ asset('fe/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('fe/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('fe/js/custom.js') }}"></script>
</body>

</html>
