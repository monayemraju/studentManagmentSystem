
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Management')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172554;
            color: white;
        }

        .brand {
            font-size: 22px;
            font-weight: 700;
            padding: 25px 20px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 20px;
            margin: 5px 12px;
            border-radius: 8px;
            transition: .3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main-content {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            background: white;
            padding: 18px 28px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .content-area {
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,.04);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 23px;
        }

        .main-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,.04);
        }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 13px;
            padding: 16px;
            border-bottom: none;
        }

        .table tbody td {
            padding: 16px;
            vertical-align: middle;
        }

        .form-control,
        .form-select {
            padding: 12px;
            border-radius: 9px;
        }

        .btn {
            border-radius: 8px;
            padding: 9px 16px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 75px;
            }

            .sidebar .brand-text,
            .sidebar .menu-text {
                display: none;
            }

            .sidebar a {
                text-align: center;
                padding: 14px 5px;
            }

            .content-area {
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="d-flex">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-mortarboard-fill"></i>
            <span class="brand-text">StudentPro</span>
        </div>

        <div class="mt-4">

            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.index') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span class="menu-text"> Dashboard</span>
            </a>

            <a href="{{ route('students.index') }}">
                <i class="bi bi-people"></i>
                <span class="menu-text"> Students</span>
            </a>

            <a href="{{ route('students.create') }}"
               class="{{ request()->routeIs('students.create') ? 'active' : '' }}">
                <i class="bi bi-person-plus"></i>
                <span class="menu-text"> Add Student</span>
            </a>

        </div>

        <div class="mt-5 px-4 text-secondary small">
            <span class="menu-text">STUDENT MANAGEMENT</span>
        </div>

    </aside>


    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <header class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-0 fw-bold">@yield('page-heading', 'Dashboard')</h5>
                <small class="text-muted">Welcome to StudentPro Dashboard</small>
            </div>

            <div class="d-flex align-items-center gap-2">

                <div class="rounded-circle bg-primary text-white
                            d-flex align-items-center justify-content-center"
                     style="width:40px;height:40px;">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <div class="fw-semibold small">Admin</div>
                    <div class="text-muted small">Administrator</div>
                </div>

            </div>

        </header>


        <!-- Page Content -->
        <main class="content-area">

            @yield('content')

        </main>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
