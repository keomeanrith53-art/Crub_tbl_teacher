<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Teacher Management')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #172554;
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: .5px;
        }

        .main-container {
            max-width: 1150px;
            margin: 40px auto;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,.05);
        }

        .page-title {
            font-weight: 700;
            color: #172554;
        }

        .btn-primary {
            background: #2563eb;
            border: none;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .table thead th {
            background: #eff4ff;
            color: #334155;
            padding: 15px;
            border: none;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
        }

        .form-control, .form-select {
            padding: 11px;
            border-radius: 8px;
        }

        footer {
            color: #64748b;
            text-align: center;
            padding: 25px;
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-dark navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ route('teachers.index') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>
                Teacher Management
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container main-container">

        @yield('content')

    </div>

    <footer>
        Teacher Management System &copy; {{ date('Y') }}
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
