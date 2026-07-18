<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #1a1a2e; }
        .sidebar a { color: #adb5bd; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background: rgba(255,255,255,0.1); border-radius: 6px; }
        .sidebar .brand { color: #fff; font-size: 1.2rem; font-weight: 700; }
        .main-content { padding: 2rem; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">

        {{-- Sidebar --}}
        <nav class="col-md-2 d-none d-md-block sidebar py-3 px-2">
            <div class="brand mb-4 px-2"><i class="bi bi-diagram-3-fill me-2"></i>Mini CRM</div>

            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 px-2 py-2 mb-1">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                    <a href="{{ route('projects.index') }}" class="d-flex align-items-center gap-2 px-2 py-2 mb-1">
                        <i class="bi bi-folder2-open"></i> Projects
                    </a>
                    <a href="{{ route('employees.index') }}" class="d-flex align-items-center gap-2 px-2 py-2 mb-1">
                        <i class="bi bi-people"></i> Employees
                    </a>
                    <a href="{{ route('assignments.index') }}" class="d-flex align-items-center gap-2 px-2 py-2 mb-1">
                        <i class="bi bi-clipboard-check"></i> Assignments
                    </a>
                @else
                    <a href="{{ route('employee.panel') }}" class="d-flex align-items-center gap-2 px-2 py-2 mb-1">
                        <i class="bi bi-person-workspace"></i> My Projects
                    </a>
                @endif

                <hr style="border-color:#444;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger w-100">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            @endauth
        </nav>

        {{-- Main Content --}}
        <main class="col-md-10 col-12 main-content">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
