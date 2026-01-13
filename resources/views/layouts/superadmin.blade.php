<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin - Retail App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="bg-dark p-3" style="width: 250px; min-height: 100vh;">
            <h5 class="text-white mb-4">Super Admin Menu</h5>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('superadmin.dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('superadmin.owner') }}">Manajemen Owner</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('superadmin.kasir') }}">Manajemen Kasir</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('superadmin.role') }}">Manajemen Role</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('superadmin.log') }}">Log Aktivitas</a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link text-danger" href="/">Logout</a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="flex-grow-1">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <span class="navbar-brand">Super Admin Dashboard</span>
                    <span class="ms-auto">{{ auth()->user()->name ?? 'Guest' }}</span>
                </div>
            </nav>
            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>