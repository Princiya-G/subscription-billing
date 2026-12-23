
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard') - Subscription SaaS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #172033;
            color: white;
            padding: 25px 15px;
            transition: .3s;
            z-index: 1000;
        }

        .brand {
            font-size: 21px;
            font-weight: 700;
            padding: 0 12px 30px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            margin-bottom: 6px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            white-space: nowrap;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #293750;
            color: #fff;
        }

        .sidebar i {
            font-size: 18px;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
            transition: .3s;
        }

        .content-card,
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 12px rgba(0,0,0,.05);
        }

        .page-header {
            margin-bottom: 25px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 0;
                padding: 0 10px 30px;
            }

            .sidebar a {
                justify-content: center;
                padding: 13px 5px;
            }

            .sidebar a span {
                display: none;
            }

            .main {
                margin-left: 70px;
                padding: 18px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <aside class="sidebar">
        <div class="brand">
            Subscription
        </div>

        <a href="{{ url('/dashboard/1') }}"
           class="{{ request()->is('dashboard') || request()->is('dashboard/*') ? '' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.merchants.index') }}"
           class="{{ request()->routeIs('admin.merchants.*') ? 'active' : '' }}">
            <i class="bi bi-shop"></i>
            <span>Merchant Management</span>
        </a>

        <a href="{{ url('/dashboard/1/customers') }}">
            <i class="bi bi-people"></i>
            <span>Customers</span>
        </a>

        <a href="{{ url('/dashboard/1/plans') }}">
            <i class="bi bi-card-list"></i>
            <span>Plans</span>
        </a>

        <a href="{{ url('/dashboard/1/subscriptions') }}">
            <i class="bi bi-arrow-repeat"></i>
            <span>Subscriptions</span>
        </a>

        <a href="{{ url('/dashboard/1/invoices') }}">
            <i class="bi bi-receipt"></i>
            <span>Invoices</span>
        </a>
    </aside>

    <main class="main">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
