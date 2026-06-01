<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root { --sidebar-width: 260px; --primary: #4e73df; --primary-dark: #224abe; }
        body { font-family: 'Inter', 'Segoe UI', sans-serif; background: #f8f9fc; overflow-x: hidden; }
        .sidebar {
            width: var(--sidebar-width); height: 100vh; position: fixed;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white; z-index: 1000; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.75); padding: 12px 20px;
            border-radius: 8px; margin: 4px 12px;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white; background: rgba(255,255,255,0.15);
            transform: translateX(5px);
        }
        .sidebar .nav-link i { width: 24px; font-size: 1.1rem; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; transition: all 0.3s; }
        .topbar {
            height: 70px; background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 0.15rem 1.75rem rgba(33,40,50,0.05);
            position: sticky; top: 0; z-index: 900;
        }
        .page-content { padding: 1.5rem; animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card { border: none; border-radius: 12px; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); transition: all 0.3s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1); }
        .card-stats { border-left: 4px solid; }
        .avatar-sm { width: 38px; height: 38px; object-fit: cover; border-radius: 50%; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: 0 0 20px rgba(0,0,0,0.2); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- SIDEBAR --}}
    <nav class="sidebar d-flex flex-column" id="sidebar">
        <div class="p-4 text-center">
            <h4 class="mb-0"><i class="fas fa-cube me-2"></i>LARAVEL APP</h4>
        </div>
        <hr class="text-white-50 mx-3 my-2">
        <ul class="nav flex-column flex-grow-1">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="fas fa-table"></i> Data Tables
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.create') ? 'active' : '' }}" href="{{ route('users.create') }}">
                    <i class="fas fa-edit"></i> Forms
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">
                    <i class="fas fa-user"></i> Profile
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                    <i class="fas fa-info-circle"></i> About
                </a>
            </li>
        </ul>
        <hr class="text-white-50 mx-3 my-2">
        <div class="p-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link bg-transparent border-0 w-100 text-start">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <div class="main-content">
        {{-- TOPBAR --}}
        <nav class="topbar d-flex align-items-center justify-content-between px-4">
            <button class="btn btn-link d-md-none" id="sidebarToggle">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            <h5 class="mb-0 text-gray-800">@yield('page_title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <a class="text-decoration-none text-dark dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'endriendsa') }}&background=4e73df&color=fff" class="rounded-circle" width="35" alt="User">
                        <span class="ms-2 d-none d-lg-inline">{{ auth()->user()->name ?? 'endriendsa' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-user fa-sm me-2"></i> Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt fa-sm me-2"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

    {{-- PAGE CONTENT --}}
        <div class="page-content">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('show');
        });

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    </script>
    @stack('scripts')
</body>
</html>