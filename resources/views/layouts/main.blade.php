<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @hasSection('title')
            @yield('title')-{{ config('app.name') }}
        @else
            {{ config('app.name') }}
        @endif
    </title>
    <link rel="stylesheet" href="{{ asset('bs/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bs/css/bootstrap.min.css') }}">
    <style>
        :root {
            --bs-primary: #ff9500;
            --bs-primary-rgb: 255, 149, 0;
            --bs-body-bg: #ffffff;
            --bs-body-color: #333333;
        }

        * {
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f8f9fa;
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar Styling */
        .navbar {
            background: linear-gradient(135deg, #ff9500 0%, #ff7e00 100%) !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-bottom: 3px solid #e67e00;
        }

        .navbar-brand {
            color: #ffffff !important;
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 0 8px;
        }

        .nav-link:hover {
            color: #ffffff !important;
            transform: translateY(-2px);
        }

        .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.5);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Card Styling */
        .card {
            border: none !important;
            background-color: #ffffff !important;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
            transition: box-shadow 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 4px 16px rgba(255, 149, 0, 0.1);
        }

        .card-header {
            background-color: #f8f9fa !important;
            border-bottom: 2px solid #ff9500 !important;
            color: #333;
            font-weight: 600;
            border-radius: 8px 8px 0 0;
        }

        .card-title {
            color: #333;
            font-weight: 600;
        }

        /* Button Styling */
        .btn-primary {
            background-color: #ff9500;
            border-color: #ff9500;
            color: #ffffff;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #e67e00;
            border-color: #e67e00;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 149, 0, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-outline-secondary {
            color: #ff9500;
            border-color: #ff9500;
        }

        .btn-outline-secondary:hover {
            background-color: #ff9500;
            border-color: #ff9500;
            color: #ffffff;
        }

        /* Form Styling */
        .form-control,
        .form-select {
            border: 1px solid #e0e0e0;
            background-color: #ffffff;
            color: #333;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #ff9500;
            box-shadow: 0 0 0 0.2rem rgba(255, 149, 0, 0.15);
            color: #333;
        }

        .input-group-text {
            background-color: #f8f9fa;
            border: 1px solid #e0e0e0;
            color: #ff9500;
            font-weight: 600;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .form-control.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.15);
        }

        .invalid-feedback {
            color: #dc3545;
            font-weight: 500;
        }

        /* Dropdown Styling */
        .dropdown-menu {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 6px;
        }

        .dropdown-item {
            color: #333;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover,
        .dropdown-item:focus {
            background-color: #ff9500;
            color: #ffffff;
        }

        .dropdown-divider {
            border-color: #e0e0e0;
        }

        /* Table Styling */
        .table {
            color: #333;
            border-color: #e0e0e0;
        }

        .table thead th {
            background-color: #f8f9fa;
            color: #333;
            font-weight: 600;
            border-color: #e0e0e0;
            border-bottom: 2px solid #ff9500;
        }

        .table tbody tr:hover {
            background-color: rgba(255, 149, 0, 0.05);
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #ffffff;
        }

        .table-striped tbody tr:nth-of-type(even) {
            background-color: #f8f9fa;
        }

        /* Badge Styling */
        .badge {
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.35rem 0.65rem;
            border-radius: 4px;
        }

        .bg-success {
            background-color: #28a745 !important;
        }

        .bg-warning {
            background-color: #ffc107 !important;
            color: #333 !important;
        }

        .bg-info {
            background-color: #17a2b8 !important;
        }

        .bg-danger {
            background-color: #dc3545 !important;
        }

        /* Alert Styling */
        .alert {
            border: none;
            border-radius: 6px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border-left: 4px solid #ffc107;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }

        /* Link Styling */
        a {
            color: #ff9500;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #e67e00;
            text-decoration: underline;
        }

        /* Text Styling */
        .text-muted {
            color: #6c757d !important;
        }

        h1, h2, h3, h4, h5, h6 {
            color: #333;
            font-weight: 600;
        }

        /* Container & Spacing */
        .container {
            padding: 20px;
        }

        /* Shadow & Border */
        .shadow-sm {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08) !important;
        }

        .shadow {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .navbar-brand {
                font-size: 1.1rem;
            }
        }
    </style>
    @stack('css')
</head>

<body>
    @yield('body')
    <script src="{{ asset('bs/js/bootstrap.bundle.min.js') }}"></script>
    @stack('js')
</body>

</html>