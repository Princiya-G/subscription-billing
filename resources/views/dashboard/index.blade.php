<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Subscription Billing Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --sidebar: #172033;
            --primary: #465fe9;
            --background: #f5f7fb;
            --text: #202938;
            --muted: #8490a5;
            --border: #e9edf4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--background);
            font-family: Arial, sans-serif;
            color: var(--text);
            margin: 0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar);
            padding: 25px 15px;
            color: white;
            overflow-y: auto;
            z-index: 1000;
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            padding: 10px;
            margin-bottom: 35px;
        }

        .sidebar-label {
            color: #71809c;
            font-size: 11px;
            font-weight: 700;
            padding: 12px 15px 8px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #b8c2d6;
            padding: 13px 15px;
            margin-bottom: 6px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #34415e;
            color: white;
        }

        .sidebar a i {
            font-size: 17px;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h3 {
            font-size: 25px;
            font-weight: 700;
        }

        .merchant-info {
            background: white;
            border: 1px solid var(--border);
            padding: 10px 18px;
            border-radius: 10px;
        }

        .stat-card,
        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 2px 8px rgba(20, 35, 70, 0.025);
        }

        .stat-card {
            transition: transform .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 21px;
        }

        .icon-blue {
            background: #edf2ff;
            color: #465fe9;
        }

        .icon-green {
            background: #e8f8ef;
            color: #16a05d;
        }

        .icon-orange {
            background: #fff3e5;
            color: #e58a19;
        }

        .icon-red {
            background: #fff0f0;
            color: #e14e4e;
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
            margin-top: 17px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            margin-top: 7px;
            color: var(--text);
        }

        .card-heading {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .card-subtitle {
            font-size: 12px;
            color: var(--muted);
        }

        .table th {
            color: var(--muted);
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
            border-bottom: 1px solid var(--border);
            padding: 13px 8px;
        }

        .table td {
            padding: 15px 8px;
            vertical-align: middle;
            font-size: 13px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            background: #edf2ff;
            color: var(--primary);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 9px;
            font-weight: 700;
        }

        .churn-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            padding: 15px 0;
            gap: 10px;
        }

        .churn-item:last-child {
            border-bottom: none;
        }

        .chart-wrapper {
            height: 320px;
            position: relative;
            width: 100%;
        }

        .empty-state {
            color: var(--muted);
            font-size: 13px;
            text-align: center;
            padding: 25px 10px;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }

            .sidebar .brand,
            .sidebar-label,
            .sidebar .menu-text {
                display: none;
            }

            .sidebar a {
                justify-content: center;
                padding: 14px 8px;
            }

            .main {
                margin-left: 70px;
                padding: 15px;
            }

            .page-header {
                align-items: flex-start !important;
                gap: 15px;
                flex-direction: column;
            }

            .page-header h3 {
                font-size: 21px;
            }

            .stat-value {
                font-size: 23px;
            }

            .chart-wrapper {
                height: 260px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-grid-1x2-fill me-2"></i>
            SubBilling
        </div>

        <div class="sidebar-label">Main Menu</div>

        <a href="{{ url('/dashboard/' . $merchant->id) }}"
           class="{{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="{{ route('admin.merchants.index') }}"
           class="{{ request()->routeIs('admin.merchants.*') ? 'active' : '' }}">
            <i class="bi bi-shop"></i>
            <span class="menu-text">Merchants</span>
        </a>

        <div class="sidebar-label">Management</div>

        <a href="{{ route('dashboard.customers.index', $merchant->id) }}"
           class="{{ request()->routeIs('dashboard.customers.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span class="menu-text">Customers</span>
        </a>

        <a href="{{ route('dashboard.plans.index', $merchant->id) }}"
           class="{{ request()->routeIs('dashboard.plans.*') ? 'active' : '' }}">
            <i class="bi bi-layers"></i>
            <span class="menu-text">Plans</span>
        </a>

        <a href="{{ route('dashboard.subscriptions.index', $merchant->id) }}"
           class="{{ request()->routeIs('dashboard.subscriptions.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-repeat"></i>
            <span class="menu-text">Subscriptions</span>
        </a>

        <div class="sidebar-label">Analytics</div>

        <a href="{{ route('dashboard.usage.index', $merchant->id) }}"
           class="{{ request()->routeIs('dashboard.usage.*') ? 'active' : '' }}">
            <i class="bi bi-activity"></i>
            <span class="menu-text">Usage Metering</span>
        </a>

        <a href="{{ route('dashboard.daily-usage.index', $merchant->id) }}"
           class="{{ request()->routeIs('dashboard.daily-usage.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i>
            <span class="menu-text">Daily Usage</span>
        </a>

        <a href="{{ route('dashboard.invoices.index', $merchant->id) }}"
           class="{{ request()->routeIs('dashboard.invoices.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span class="menu-text">Invoices</span>
        </a>

    </aside>

    <!-- Main Content -->
    <main class="main">

        <!-- Header -->
        <div class="page-header d-flex justify-content-between align-items-center">

            <div>
                <h3 class="mb-1">Dashboard Overview</h3>
                <p class="text-secondary mb-0">
                    Subscription Billing & Usage Analytics
                </p>
            </div>

            <div class="merchant-info">
                <div class="fw-bold">
                    <i class="bi bi-shop me-2 text-primary"></i>
                    {{ $merchant->name }}
                </div>
                <small class="text-secondary">
                    Merchant #{{ $merchant->id }}
                </small>
            </div>

        </div>

        <!-- Loading -->
        <div id="loading" class="alert alert-info">
            <span class="spinner-border spinner-border-sm me-2"></span>
            Loading dashboard data...
        </div>

        <!-- Error -->
        <div id="error" class="alert alert-danger d-none"></div>

        <!-- Dashboard -->
        <div id="dashboardContent" class="d-none">

            <!-- Stat Cards -->
            <div class="row g-3 mb-4">

                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon icon-blue">
                            <i class="bi bi-currency-rupee"></i>
                        </div>
                        <div class="stat-label">Projected Overage Revenue</div>
                        <div class="stat-value" id="revenue">₹0.00</div>
                        <small class="text-secondary">Estimated this billing cycle</small>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon icon-green">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <div class="stat-label">Active Subscriptions</div>
                        <div class="stat-value" id="activeSubscriptions">0</div>
                        <small class="text-secondary">Currently active</small>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon icon-orange">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stat-label">Top Usage Customers</div>
                        <div class="stat-value" id="topCount">0</div>
                        <small class="text-secondary">Top 5 customers</small>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon icon-red">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div class="stat-label">Churn Risk Customers</div>
                        <div class="stat-value" id="churnCount">0</div>
                        <small class="text-secondary">Usage dropped over 50%</small>
                    </div>
                </div>

            </div>

            <!-- Daily Usage Chart -->
            <div class="row g-3 mb-4">

                <div class="col-12">

                    <div class="content-card">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div>
                                <h5 class="card-heading">Daily Usage Trend</h5>
                                <div class="card-subtitle">
                                    Last 30 days usage analytics
                                </div>
                            </div>

                            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                                Last 30 Days
                            </span>

                        </div>

                        <div class="chart-wrapper">
                            <canvas id="dailyUsageChart"></canvas>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Tables -->
            <div class="row g-3">

                <!-- Top Customers -->
                <div class="col-lg-7">

                    <div class="content-card">

                        <div class="mb-4">
                            <h5 class="card-heading">Top 5 Usage Customers</h5>
                            <div class="card-subtitle">
                                Highest usage customers this month
                            </div>
                        </div>

                        <div class="table-responsive">

                            <table class="table align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Usage Units</th>
                                    </tr>
                                </thead>

                                <tbody id="topCustomers"></tbody>

                            </table>

                        </div>

                        <div id="noTopCustomers" class="empty-state d-none">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            No usage data available.
                        </div>

                    </div>

                </div>

                <!-- Churn Risk -->
                <div class="col-lg-5">

                    <div class="content-card">

                        <div class="mb-4">
                            <h5 class="card-heading">Churn Risk Customers</h5>
                            <div class="card-subtitle">
                                Customers with significant usage decline
                            </div>
                        </div>

                        <div id="churnCustomers"></div>

                        <div id="noChurnCustomers" class="empty-state d-none">
                            <i class="bi bi-check-circle fs-3 d-block mb-2"></i>
                            No churn risk customers found.
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <script>

        const merchantId = @json($merchant->id);

        let dailyUsageChart = null;

        // Currency formatter
        function formatCurrency(value) {
            return '₹' + Number(value || 0).toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // Number formatter
        function formatNumber(value) {
            return Number(value || 0).toLocaleString('en-IN');
        }

        // Daily usage chart
        function renderDailyUsageChart(trend) {

            const canvas = document.getElementById('dailyUsageChart');

            if (dailyUsageChart) {
                dailyUsageChart.destroy();
            }

            dailyUsageChart = new Chart(canvas, {

                type: 'line',

                data: {
                    labels: trend.map(item => item.label),

                    datasets: [{
                        label: 'Daily Usage',
                        data: trend.map(item => Number(item.total_usage)),
                        borderColor: '#465fe9',
                        backgroundColor: 'rgba(70, 95, 233, 0.10)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointHoverRadius: 7,
                        pointBackgroundColor: '#465fe9'
                    }]
                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {

                        legend: {
                            display: true,
                            position: 'top'
                        },

                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ' Usage: ' + formatNumber(context.parsed.y) + ' units';
                                }
                            }
                        }

                    },

                    scales: {

                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Usage Units'
                            },
                            grid: {
                                color: '#f0f2f7'
                            }
                        },

                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                maxTicksLimit: 10
                            }
                        }

                    }

                }

            });

        }

        // Top customers
        function renderTopCustomers(customers) {

            const tbody = document.getElementById('topCustomers');

            tbody.innerHTML = '';

            customers.forEach(customer => {

                const row = document.createElement('tr');

                const nameCell = document.createElement('td');

                const avatar = document.createElement('span');
                avatar.className = 'avatar';

                avatar.textContent =
                    (customer.customer_name || '?').charAt(0).toUpperCase();

                const name = document.createElement('span');
                name.className = 'fw-semibold';
                name.textContent = customer.customer_name || 'Unknown';

                nameCell.append(avatar, name);

                const usageCell = document.createElement('td');
                usageCell.className = 'fw-bold';
                usageCell.textContent = formatNumber(customer.total_usage);

                row.append(nameCell, usageCell);

                tbody.appendChild(row);

            });

            document.getElementById('noTopCustomers')
                .classList.toggle('d-none', customers.length > 0);

        }

        // Churn risk customers
        function renderChurnCustomers(customers) {

            const container = document.getElementById('churnCustomers');

            container.innerHTML = '';

            customers.forEach(customer => {

                const item = document.createElement('div');
                item.className = 'churn-item';

                const details = document.createElement('div');

                const name = document.createElement('div');
                name.className = 'fw-semibold';
                name.textContent = customer.customer_name || 'Unknown';

                const usage = document.createElement('small');
                usage.className = 'text-secondary';

                usage.textContent =
                    `Usage: ${formatNumber(customer.last_month_usage)} → ${formatNumber(customer.current_month_usage)}`;

                details.append(name, usage);

                const badge = document.createElement('span');
                badge.className = 'badge bg-danger-subtle text-danger';

                badge.textContent =
                    Number(customer.usage_drop_percentage).toFixed(1) + '% drop';

                item.append(details, badge);

                container.appendChild(item);

            });

            document.getElementById('noChurnCustomers')
                .classList.toggle('d-none', customers.length > 0);

        }

        // Load dashboard API
        async function loadDashboard() {

            const loading = document.getElementById('loading');
            const error = document.getElementById('error');
            const content = document.getElementById('dashboardContent');

            try {

                const response = await fetch(
                    `/api/merchants/${merchantId}/dashboard`,
                    {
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

                const data = result.data || {};

                const topCustomers = data.top_usage_customers || [];
                const churnCustomers = data.churn_risk_customers || [];
                const dailyTrend = data.daily_usage_trend || [];

                // Stat cards
                document.getElementById('revenue').textContent =
                    formatCurrency(data.projected_overage_revenue);

                document.getElementById('activeSubscriptions').textContent =
                    formatNumber(data.active_subscriptions);

                document.getElementById('topCount').textContent =
                    topCustomers.length;

                document.getElementById('churnCount').textContent =
                    churnCustomers.length;

                // Chart
                renderDailyUsageChart(dailyTrend);

                // Tables
                renderTopCustomers(topCustomers);
                renderChurnCustomers(churnCustomers);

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
