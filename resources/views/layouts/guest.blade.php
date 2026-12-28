<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Login') - SPJ DISPERSIP Banjarmasin</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --pemko-green: #0a4d3c;
            --pemko-gold: #c59b27;
            --pemko-dark: #072c22;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #072c22 0%, #0a4d3c 60%, #0f5c49 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 12px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(circle at 80% 20%, rgba(197, 155, 39, 0.15) 0%, transparent 40%),
                        radial-gradient(circle at 20% 80%, rgba(10, 77, 60, 0.3) 0%, transparent 50%);
            pointer-events: none;
        }

        .auth-card {
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: #ffffff;
            overflow: hidden;
            position: relative;
        }

        .auth-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: linear-gradient(90deg, #0a4d3c 0%, #c59b27 50%, #0a4d3c 100%);
        }

        .btn-pemko {
            background: linear-gradient(135deg, #0a4d3c 0%, #0f5c49 100%);
            color: #ffffff;
            border: none;
            transition: all 0.25s ease;
        }

        .btn-pemko:hover {
            background: linear-gradient(135deg, #072c22 0%, #0a4d3c 100%);
            color: #fffae6;
            box-shadow: 0 4px 12px rgba(10, 77, 60, 0.4);
            transform: translateY(-1px);
        }

        .btn-pemko:active {
            transform: translateY(0);
        }

        .form-control:focus {
            border-color: #0a4d3c;
            box-shadow: 0 0 0 0.25rem rgba(10, 77, 60, 0.18);
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
