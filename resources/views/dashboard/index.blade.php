<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Subscription Billing Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            color: #202938;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172033;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            color: white;
        }

        .brand {
            font-size: 19px;
            font-weight: 700;
            padding: 10px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #b8c2d6;
            padding: 13px 15px;
            margin-bottom: 7px;
            text-decoration: none;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #34415e;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            border: 1px solid #e9edf4;
            height: 100%;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 21px;
            background: #edf2ff;
            color: #465fe9;
        }

        .stat-value {
            font-size: 27px;
            font-weight: 700;
            margin-top: 15px;
        }

        .content-card {
            background: white;
            border: 1px solid #e9edf4;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
        }

        .table th {
            color: #778197;
            font-size: 12px;
            text-transform: uppercase;
        }

        .table td {
            padding-top: 15px;
            padding-bottom: 15px;
        }

        .avatar {
            width: 35px;
            height: 35px;
            background: #edf2ff;
            color: #465fe9;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
            font-weight: 600;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }

            .sidebar .brand,
            .sidebar .menu-text {
                display: none;
            }

            .sidebar a {
                text-align: center;
            }

            .main {
                margin-left: 70px;
                padding: 15px;
            }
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

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Dashboard</h3>
                <p class="text-secondary mb-0">
                    Subscription Billing & Usage Analytics
                </p>
            </div>

            <div class="text-end">
                <div class="fw-semibold">
                    {{ $merchant->name }}
                </div>
                <small class="text-secondary">
                    Merchant #{{ $merchant->id }}
                </small>
            </div>
        </div>

        <div id="loading" class="alert alert-info">
            <span class="spinner-border spinner-border-sm me-2"></span>
            Loading dashboard data...
        </div>

        <div id="error" class="alert alert-danger d-none"></div>

        <div id="dashboardContent" class="d-none">

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-currency-rupee"></i>
                        </div>
                        <div class="text-secondary mt-3">
                            Projected Overage Revenue
                        </div>
                        <div class="stat-value" id="revenue">₹0.00</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="text-secondary mt-3">
                            Top Usage Customers
                        </div>
                        <div class="stat-value" id="topCount">0</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div class="text-secondary mt-3">
                            Churn Risk Customers
                        </div>
                        <div class="stat-value" id="churnCount">0</div>
                    </div>
                </div>

            </div>

            <div class="row g-3">

                <div class="col-lg-7">
                    <div class="content-card">
                        <h5 class="fw-bold mb-4">Top 5 Usage Customers</h5>

                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Usage</th>
                                    </tr>
                                </thead>
                                <tbody id="topCustomers">
                                </tbody>
                            </table>
                        </div>

                        <div id="noTopCustomers" class="text-secondary text-center py-3 d-none">
                            No usage data available.
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="content-card">
                        <h5 class="fw-bold mb-4">Churn Risk Customers</h5>

                        <div id="churnCustomers"></div>

                        <div id="noChurnCustomers" class="text-secondary text-center py-3 d-none">
                            No churn risk customers found.
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </main>

    <script>
        const merchantId = @json($merchant->id);

        async function loadDashboard() {
            const loading = document.getElementById('loading');
            const error = document.getElementById('error');
            const content = document.getElementById('dashboardContent');

            try {
                const response = await fetch(
                    `/api/merchants/${merchantId}/dashboard`, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(
                        result.message || 'Unable to load dashboard.'
                    );
                }

                const data = result.data;

                const topCustomers = data.top_usage_customers || [];
                const churnCustomers = data.churn_risk_customers || [];

                document.getElementById('revenue').textContent =
                    '₹' + Number(
                        data.projected_overage_revenue || 0
                    ).toLocaleString('en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });

                document.getElementById('topCount').textContent =
                    topCustomers.length;

                document.getElementById('churnCount').textContent =
                    churnCustomers.length;

                const topBody = document.getElementById('topCustomers');

                topBody.innerHTML = '';

                topCustomers.forEach(customer => {
                    const row = document.createElement('tr');

                    const nameCell = document.createElement('td');
                    const avatar = document.createElement('span');

                    avatar.className = 'avatar';
                    avatar.textContent =
                        (customer.customer_name || '?').charAt(0).toUpperCase();

                    const name = document.createElement('span');
                    name.textContent = customer.customer_name;

                    nameCell.append(avatar, name);

                    const usageCell = document.createElement('td');
                    usageCell.className = 'fw-bold';
                    usageCell.textContent =
                        Number(customer.total_usage).toLocaleString('en-IN');

                    row.append(nameCell, usageCell);
                    topBody.appendChild(row);
                });

                document.getElementById('noTopCustomers')
                    .classList.toggle('d-none', topCustomers.length > 0);

                const churnBody =
                    document.getElementById('churnCustomers');

                churnBody.innerHTML = '';

                churnCustomers.forEach(customer => {
                    const item = document.createElement('div');
                    item.className =
                        'd-flex justify-content-between align-items-center border-bottom py-3';

                    const details = document.createElement('div');

                    const name = document.createElement('div');
                    name.className = 'fw-semibold';
                    name.textContent = customer.customer_name;

                    const usage = document.createElement('small');
                    usage.className = 'text-secondary';
                    usage.textContent =
                        `Usage: ${customer.last_month_usage} → ${customer.current_month_usage}`;

                    details.append(name, usage);

                    const badge = document.createElement('span');
                    badge.className = 'badge bg-danger-subtle text-danger';
                    badge.textContent =
                        Number(customer.usage_drop_percentage).toFixed(1) + '% drop';

                    item.append(details, badge);
                    churnBody.appendChild(item);
                });

                document.getElementById('noChurnCustomers')
                    .classList.toggle('d-none', churnCustomers.length > 0);

                loading.classList.add('d-none');
                content.classList.remove('d-none');

            } catch (exception) {
                loading.classList.add('d-none');
                error.textContent = exception.message;
                error.classList.remove('d-none');
            }
        }

        loadDashboard();
    </script>

</body>

</html>
