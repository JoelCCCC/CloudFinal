<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel') - KORT JOMNAY</title>
    {{-- We'll use Bootstrap for the base layout and icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">

    {{-- Custom CSS to match your design --}}
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background-color: #ffffff !important;
            border-right: 1px solid #dee2e6;
        }
        .sidebar .nav-link {
            color: #495057;
            font-weight: 500;
        }
        .sidebar .nav-link.active {
            background-color: #0d6efd !important;
            color: #fff;
            border-radius: 0.375rem;
        }
        .sidebar .nav-link:not(.active):hover {
            color: #0d6efd;
            background-color: #e9ecef !important;
            border-radius: 0.375rem;
        }
        .sidebar .nav-link .bi {
            margin-right: 10px;
        }
        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: #212529;
        }
        .main-content {
            background-color: #f4f7f6;
            width: 100%;
        }
        /* The custom Stat Card styling */
        .stat-card {
            background-color: #fff;
            border: 1px solid #e9ecef;
            border-left: 5px solid #a369ff; /* The distinctive purple border */
            border-radius: 0.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.2s ease-in-out;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .stat-card-number {
            font-size: 2.25rem;
            font-weight: 700;
        }
        .stat-card-text {
            color: #6c757d; /* Muted text color */
        }
        /* Styles for the "active" nav-link from your screenshot */
        .sidebar .nav-link.active {
            background-color: #0d6efd !important;
            color: #fff;
        }
        /* Removing hover effect from non-active links to match the screenshot */
         .sidebar .nav-link:not(.active):hover {
            background-color: transparent !important;
            color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="d-flex flex-column flex-shrink-0 p-3 bg-light" style="width: 280px; height: 100vh;">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-decoration-none sidebar-brand">
                <i class="bi bi-wallet2 me-2"></i>
                KORT JOMNAY
            </a>
            <hr>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item mb-2">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Overview
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        User Management
                    </a>
                </li>
            </ul>
            <hr>
            <div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light w-100 text-start"><i class="bi bi-box-arrow-right me-2"></i>Sign out</button>
                </form>
            </div>
        </div>
        
        <!-- Main Content -->
        <main class="main-content p-4">
            @yield('content')
        </main>
    </div>
</body>
</html>