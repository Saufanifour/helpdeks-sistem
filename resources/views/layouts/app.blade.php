<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title','Admin')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #eef4ff, #dbe7ff);
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: white;
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.08);
            transition: .3s;
            overflow: hidden;
        }

        .sidebar.collapsed {
            width: 75px;
        }

        .sidebar-header {
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
        }

        .sidebar-header h6 {
            margin: 0;
            font-weight: bold;
            white-space: nowrap;
            color: #264b6d;
        }

        .sidebar.collapsed .sidebar-header h6 {
            display: none;
        }

        .nav-link {
            color: #264b6d;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            transition: .3s;
            white-space: nowrap;
        }

        .nav-link:hover {
            background: #264b6d;
            color: white;
        }

        .sidebar.collapsed .nav-link span {
            display: none;
        }

        .nav-icon {
            width: 30px;
            font-size: 18px;
        }

        /* LOGOUT */
        .logout-btn {
            position: absolute;
            bottom: 20px;
            width: 100%;
            padding: 0 15px;
        }

        .sidebar.collapsed .logout-btn {
            padding: 0;
            display: flex;
            justify-content: center;
        }

        .sidebar.collapsed .logout-btn button {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dc3545;
            border: none;
        }

        .sidebar.collapsed .logout-text {
            display: none;
        }

        .sidebar.collapsed .logout-btn i {
            margin: 0;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            transition: .3s;
        }

        .main-content.expanded {
            margin-left: 75px;
        }

        /* CARD */
        .glass-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
            transition: .3s;
            border: 1px solid #f1f1f1;
        }

        .glass-card:hover {
            transform: translateY(-3px);
        }

        /* TABLE */
        .table {
            background: white;
        }

        .table thead {
            background: #f8f9fa;
        }

        /* RESPONSIVE */
        @media(max-width:768px) {
            .sidebar {
                position: absolute;
                z-index: 1000;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">

        <div class="sidebar-header">
            <h6>HELPDESK</h6>
            <button class="btn btn-sm btn-outline-primary" id="toggleBtn">
                <i class="bi bi-chevron-left"></i>
            </button>
        </div>

        <nav class="nav flex-column mt-3">

            <a class="nav-link" href="{{ route('dashboard') }}">
                <div class="nav-icon"><i class="bi bi-house-fill"></i></div>
                <span>Dashboard</span>
            </a>

            <a class="nav-link d-flex justify-content-between align-items-center" href="{{ route('tickets') }}">
                <div class="d-flex align-items-center">
                    <div class="nav-icon"><i class="bi bi-ticket-fill"></i></div>
                    <span>Tickets</span>
                </div>

                @if(isset($pendingCount) && $pendingCount > 0)
                <span class="badge bg-danger">{{ $pendingCount }}</span>
                @endif
            </a>

            <a class="nav-link" href="{{ route('tickets.export.page') }}">
                <div class="nav-icon"><i class="bi bi-file-earmark-arrow-down-fill"></i></div>
                <span>Export Data</span>
            </a>

            @if(auth()->user()->role == 'admin')
            <a class="nav-link" href="{{ route('users') }}">
                <div class="nav-icon"><i class="bi bi-people-fill"></i></div>
                <span>User management</span>
            </a>
            @endif


            @if(auth()->user()->role == 'admin')

            <a class="nav-link" href="{{ route('departments') }}">
                <div class="nav-icon"><i class="bi bi-building"></i></div>
                <span>Departments</span>
            </a>

            <a class="nav-link" href="{{ route('divisions') }}">
                <div class="nav-icon"><i class="bi bi-diagram-3"></i></div>
                <span>Divisions</span>
            </a>

            @endif
        </nav>

        <!-- LOGOUT -->
        <div class="logout-btn">
            <form action="{{ route('logout') }}" method="GET">
                @csrf
                <button class="btn btn-danger w-100 d-flex align-items-center justify-content-center">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="ms-2 logout-text">Logout</span>
                </button>
            </form>
        </div>

    </div>

    <!-- MAIN -->
    <div class="main-content" id="mainContent">
        @yield('content')
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const main = document.getElementById('mainContent');
        const toggle = document.getElementById('toggleBtn');

        toggle.onclick = () => {
            sidebar.classList.toggle('collapsed');
            main.classList.toggle('expanded');
        };
    </script>

</body>

</html>