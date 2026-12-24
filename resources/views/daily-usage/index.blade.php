<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daily Usage - SubBilling</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            color: #172033;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #172033;
            padding: 24px 15px;
            overflow-y: auto;
        }

        .brand {
            color: #fff;
            font-size: 21px;
            font-weight: 700;
            padding: 5px 12px 30px;
        }

        .menu-label {
            color: #8490a5;
            font-size: 11px;
            text-transform: uppercase;
            padding: 10px 13px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 8px;
            font-size: 14px;
        }

        .sidebar a i { font-size: 17px; }

        .sidebar a:hover,
        .sidebar a.active {
            background: #293750;
            color: #fff;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .page-header { margin-bottom: 25px; }

        .page-header h3 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #7b8495;
            font-size: 14px;
            margin: 0;
        }

        .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
            border: 1px solid #edf0f5;
        }

        .table-title {
            font-size: 17px;
            font-weight: 700;
        }

        .search-box {
            position: relative;
            width: 260px;
        }

        .search-box input {
            padding: 10px 12px 10px 38px;
            border: 1px solid #e1e5ec;
            border-radius: 8px;
            font-size: 13px;
        }

        .search-box i {
            position: absolute;
            left: 13px;
            top: 11px;
            color: #8992a2;
        }

        .table {
            margin-top: 20px;
            font-size: 13px;
            vertical-align: middle;
        }

        .table thead th {
            background: #f7f8fb;
            color: #697386;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 15px 12px;
            border-bottom: 1px solid #e9edf3;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
            border-bottom: 1px solid #f0f2f6;
            color: #424c5e;
        }

        .table tbody tr:hover { background: #fafbfe; }

        .usage-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #edf3ff;
            color: #3767c7;
            font-size: 11px;
            font-weight: 600;
        }

        .total-value {
            font-weight: 700;
            color: #172033;
        }

        .empty-state {
            padding: 45px 15px !important;
            text-align: center;
            color: #8992a2 !important;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }

            .brand, .menu-label, .sidebar a span {
                display: none;
            }

            .sidebar a {
                justify-content: center;
                padding: 13px 5px;
            }

            .main {
                margin-left: 70px;
                padding: 15px;
            }

            .content-card { padding: 15px; }

            .search-box {
                width: 100%;
                margin-top: 15px;
            }

            .table-toolbar { display: block !important; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <i class="bi bi-grid-1x2-fill me-2"></i>
        SubBilling
    </div>

    <a href="{{ url('/dashboard/' . $merchant->id) }}"
       class="{{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
        <i class="bi bi-speedometer2 me-2"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="{{ route('admin.merchants.index') }}"
       class="{{ request()->routeIs('admin.merchants.*') ? 'active' : '' }}">
        <i class="bi bi-shop me-2"></i>
        <span class="menu-text">Merchants</span>
    </a>

    <a href="{{ route('dashboard.customers.index', $merchant->id) }}"
       class="{{ request()->routeIs('dashboard.customers.*') ? 'active' : '' }}">
        <i class="bi bi-people me-2"></i>
        <span class="menu-text">Customers</span>
    </a>

    <a href="{{ route('dashboard.plans.index', $merchant->id) }}"
       class="{{ request()->routeIs('dashboard.plans.*') ? 'active' : '' }}">
        <i class="bi bi-layers me-2"></i>
        <span class="menu-text">Plans</span>
    </a>

    <a href="{{ route('dashboard.subscriptions.index', $merchant->id) }}"
       class="{{ request()->routeIs('dashboard.subscriptions.*') ? 'active' : '' }}">
        <i class="bi bi-arrow-repeat me-2"></i>
        <span class="menu-text">Subscriptions</span>
    </a>

    <a href="{{ route('dashboard.usage.index', $merchant->id) }}">
        <i class="bi bi-activity me-2"></i>
        <span class="menu-text">Usage Metering</span>
    </a>

    <a href="{{ route('dashboard.daily-usage.index', $merchant->id) }}">
        <i class="bi bi-calendar-check me-2"></i>
        <span class="menu-text">Daily Usage</span>
    </a>

    <a href="{{ route('dashboard.invoices.index', $merchant->id) }}"
       class="{{ request()->routeIs('dashboard.invoices.*') ? 'active' : '' }}">
        <i class="bi bi-receipt me-2"></i>
        <span class="menu-text">Invoices</span>
    </a>
</aside>

<main class="main">

    <div class="page-header">
        <h3>Daily Usage</h3>
        <p>View customer-wise daily usage summaries.</p>
    </div>

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap table-toolbar">

            <div>
                <div class="table-title">Daily Usage Summaries</div>
                <small class="text-muted">
                    Merchant: {{ $merchant->name }}
                </small>
            </div>

            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="usageSearch"
                       class="form-control"
                       placeholder="Search daily usage...">
            </div>

        </div>

        <div class="table-responsive">

            <table class="table" id="usageTable">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Usage Date</th>
                        <th>Total Usage</th>
                        <th>Total Events</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dailyUsages as $usage)

                        <tr>
                            <td>#{{ $usage->id }}</td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $usage->customer_name }}
                                </div>
                                <small class="text-muted">
                                    Customer ID: {{ $usage->customer_id }}
                                </small>
                            </td>

                            <td>{{ $usage->usage_date }}</td>

                            <td>
                                <span class="total-value">
                                    {{ number_format($usage->total_usage) }}
                                </span>
                            </td>

                            <td>
                                <span class="usage-badge">
                                    {{ number_format($usage->total_events) }} Events
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                                No daily usage records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

            <small class="text-muted">
                Showing {{ $dailyUsages->firstItem() ?? 0 }}
                to {{ $dailyUsages->lastItem() ?? 0 }}
                of {{ $dailyUsages->total() }} records
            </small>

            {{ $dailyUsages->links('pagination::bootstrap-5') }}

        </div>

    </div>

</main>

<script>
    document.getElementById('usageSearch').addEventListener('keyup', function () {
        let searchValue = this.value.toLowerCase();

        document.querySelectorAll('#usageTable tbody tr').forEach(function (row) {
            row.style.display = row.innerText.toLowerCase().includes(searchValue)
                ? ''
                : 'none';
        });
    });
</script>

</body>
</html>

