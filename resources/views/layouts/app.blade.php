<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- ✅ CSRF token for AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>School System</title>

    <!-- ✅ Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .navbar .btn {
            margin-left: 8px;
        }
        .nav-btn-active {
            background-color: #0d6efd !important;
            color: #fff !important;
        }
        .card-container {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <i class="bi bi-mortarboard-fill"></i> School System
            </a>
            <div>
                <a class="btn btn-outline-light btn-sm {{ request()->is('users*') ? 'nav-btn-active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-people-fill"></i> Users
                </a>
                <a class="btn btn-outline-light btn-sm {{ request()->is('classes*') ? 'nav-btn-active' : '' }}" href="{{ route('classes.index') }}">
                    <i class="bi bi-building"></i> Classes
                </a>
                <a class="btn btn-outline-light btn-sm {{ request()->is('subjects*') ? 'nav-btn-active' : '' }}" href="{{ route('subjects.index') }}">
                    <i class="bi bi-book"></i> Subjects
                </a>
                <a class="btn btn-outline-light btn-sm {{ request()->is('slots*') ? 'nav-btn-active' : '' }}" href="{{ route('slots.index') }}">
                    <i class="bi bi-calendar-week"></i> Slots
                </a>
                <a class="btn btn-outline-light btn-sm {{ request()->is('enrollments*') ? 'nav-btn-active' : '' }}" href="{{ route('enrollments.index') }}">
                    <i class="bi bi-journal-check"></i> Enrollments
                </a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="card-container">
            @yield('content')
        </div>
    </div>

    <!-- ✅ jQuery for AJAX support -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- ✅ Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ✅ Include page-specific JS -->
    @yield('scripts')
</body>
</html>
