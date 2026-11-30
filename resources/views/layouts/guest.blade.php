<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') — RBP Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --kt-teal: #0f766e;
            --kt-teal-dark: #0d5f59;
        }
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top right, rgba(15,118,110,.18), transparent 40%),
                linear-gradient(160deg, #ecfdf5 0%, #f8fafc 55%, #e2e8f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 20px 50px rgba(15,61,58,.12);
        }
        .brand {
            color: var(--kt-teal-dark);
            font-weight: 700;
            font-size: 1.75rem;
        }
        .btn-teal {
            background: var(--kt-teal);
            border-color: var(--kt-teal);
            color: #fff;
        }
        .btn-teal:hover {
            background: var(--kt-teal-dark);
            border-color: var(--kt-teal-dark);
            color: #fff;
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
