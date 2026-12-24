<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Subscription Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            position: fixed;
            background: #172033;
            color: white;
            padding: 24px 15px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            padding: 0 12px 30px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #293750;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .content-card,
        .stat-card {
            background: white;
            border: 0;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .04);
        }

        .stat-card {
            padding: 20px;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 21px;
        }

        .table th {
            color: #64748b;
            font-size: 12px;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            padding-top: 15px;
            padding-bottom: 15px;
        }

        .status-active {
            background: #dcfce7;
            color: #15803d;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-other {
            background: #e2e8f0;
            color: #475569;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            padding: 0;
        }

        @media(max-width:768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 0;
                padding: 0 10px 25px;
            }

            .sidebar a {
                justify-content: center;
            }

            .sidebar a span {
                display: none;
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

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Subscription Management</h3>
                <p class="text-secondary mb-0">Manage customer subscriptions and billing periods.</p>
            </div>

            <button class="btn btn-primary" onclick="openCreateModal()">
                <i class="bi bi-plus-lg me-1"></i> Create Subscription
            </button>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Total Subscriptions</p>
                        <h3 class="fw-bold mb-0" id="totalCount">0</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-arrow-repeat"></i></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Active Subscriptions</p>
                        <h3 class="fw-bold mb-0 text-success" id="activeCount">0</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Other Status</p>
                        <h3 class="fw-bold mb-0 text-warning" id="otherCount">0</h3>
                    </div>
                    <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
                </div>
            </div>
        </div>

        <div class="content-card p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                <h5 class="fw-bold mb-0">All Subscriptions</h5>
                <input type="search" id="searchInput" class="form-control" style="max-width:280px"
                    placeholder="Search customer or ID...">
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>SUBSCRIPTION</th>
                            <th>CUSTOMER</th>
                            <th>PLAN</th>
                            <th>START DATE</th>
                            <th>PERIOD END</th>
                            <th>STATUS</th>
                            <th class="text-end">ACTION</th>
                        </tr>
                    </thead>
                    <tbody id="subscriptionsTable">
                        <tr>
                            <td colspan="7" class="text-center py-4">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-secondary" id="paginationInfo"></small>
                <nav>
                    <ul class="pagination pagination-sm mb-0" id="pagination"></ul>
                </nav>
            </div>
        </div>
    </main>

    <!-- Create Subscription Modal -->
    <div class="modal fade" id="createModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form id="subscriptionForm">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Create Subscription</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Customer *</label>
                            <select id="customer_id" class="form-select" required>
                                <option value="">Select Customer</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Plan *</label>
                            <select id="plan_id" class="form-select" required>
                                <option value="">Select Plan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subscription Start Date *</label>
                            <input type="date" id="starts_at" class="form-control" required>
                        </div>



                        <div class="alert alert-info small">
    <i class="bi bi-info-circle me-1"></i>
    Billing period dates will be calculated automatically
    based on the selected plan and subscription start date.
</div>

                        <div class="alert alert-danger d-none" id="formError"></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="saveBtn">Create Subscription</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Subscription Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Subscription Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="subscriptionDetails"></div>
            </div>
        </div>
    </div>


    <!-- Change Subscription Plan Modal -->
    <div class="modal fade" id="changePlanModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <form id="changePlanForm">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-arrow-left-right me-2"></i>
                            Change Subscription Plan
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <input type="hidden" id="change_subscription_id">

                        <div class="alert alert-light border">
                            <small class="text-secondary">Current Plan</small>
                            <h6 class="fw-bold mb-0" id="currentPlanName">-</h6>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Plan *</label>
                            <select id="new_plan_id" class="form-select" required>
                                <option value="">Select New Plan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Effective Date *</label>
                            <input type="date" id="effective_at" class="form-control" required>
                            <small class="text-secondary">
                                Select a date within the current billing period.
                            </small>
                        </div>

                        <div class="alert alert-info small">
                            The billing system will calculate the applicable
                            prorated charges when the invoice is generated.
                        </div>

                        <div class="alert alert-danger d-none" id="changePlanError"></div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-primary" id="changePlanBtn">
                            Change Plan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const merchantId = @json($merchant->id);

        const subscriptionApi = '/api/subscriptions';
        const customerApi = '/api/customers';
        const planApi = '/api/plans';

        let currentPage = 1;
        let lastPage = 1;
        let subscriptions = [];
        let createModal;
        let viewModal;
        let changePlanModal;

        document.addEventListener('DOMContentLoaded', () => {
            createModal = new bootstrap.Modal(document.getElementById('createModal'));
            viewModal = new bootstrap.Modal(document.getElementById('viewModal'));

            document.getElementById('subscriptionForm')
                .addEventListener('submit', createSubscription);

            document.getElementById('searchInput')
                .addEventListener('input', renderSubscriptions);

            changePlanModal = new bootstrap.Modal(
                document.getElementById('changePlanModal')
            );

            document.getElementById('changePlanForm')
                .addEventListener('submit', submitChangePlan);

            loadSubscriptions();
        });

        async function apiRequest(url, options = {}) {
            const response = await fetch(url, {
                ...options,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    ...(options.headers || {})
                }
            });

            let result = {};

            try {
                result = await response.json();
            } catch (error) {
                throw new Error('Invalid server response.');
            }

            if (!response.ok) {
                const message = result.errors ?
                    Object.values(result.errors).flat().join('\n') :
                    result.message;

                throw new Error(message || 'Request failed.');
            }

            return result;
        }

        async function loadSubscriptions(page = 1) {
            currentPage = page;

            const tbody = document.getElementById('subscriptionsTable');

            tbody.innerHTML = `
        <tr><td colspan="7" class="text-center py-4">
            Loading subscriptions...
        </td></tr>`;

            try {
                const result = await apiRequest(
                    `${subscriptionApi}?merchant_id=${merchantId}&page=${page}`
                );

                subscriptions = result.data || [];

                const meta = result.meta || {};

                currentPage = meta.current_page || page;
                lastPage = meta.last_page || 1;

                updateStats(meta.total ?? subscriptions.length);
                renderSubscriptions();
                renderPagination(meta);

            } catch (error) {
                tbody.innerHTML = `
            <tr><td colspan="7" class="text-center text-danger py-4">
                ${escapeHtml(error.message)}
            </td></tr>`;
            }
        }

        function updateStats(total) {
            const active = subscriptions.filter(
                item => item.status === 'active'
            ).length;

            document.getElementById('totalCount').textContent = total;
            document.getElementById('activeCount').textContent = active;
            document.getElementById('otherCount').textContent =
                subscriptions.length - active;
        }

        function renderSubscriptions() {
            const tbody = document.getElementById('subscriptionsTable');

            const search = document.getElementById('searchInput')
                .value.toLowerCase();

            const filtered = subscriptions.filter(item => {
                const customer = item.customer?.name || '';
                const plan = item.plan?.name || '';

                return String(item.id).includes(search) ||
                    customer.toLowerCase().includes(search) ||
                    plan.toLowerCase().includes(search);
            });

            if (!filtered.length) {
                tbody.innerHTML = `
            <tr><td colspan="7" class="text-center text-secondary py-4">
                No subscriptions found.
            </td></tr>`;
                return;
            }

            tbody.innerHTML = filtered.map(item => `
        <tr>
            <td>
                <div class="fw-semibold">SUB-${Number(item.id)}</div>
                <small class="text-secondary">#${Number(item.id)}</small>
            </td>

            <td>
                <div class="fw-semibold">
                    ${escapeHtml(item.customer?.name || 'Customer #' + item.customer_id)}
                </div>
                <small class="text-secondary">
                    ${escapeHtml(item.customer?.email || '')}
                </small>
            </td>

            <td>
                <div class="fw-semibold">
                    ${escapeHtml(item.plan?.name || 'Plan #' + item.plan_id)}
                </div>
                <small class="text-secondary">
                    ${escapeHtml(item.plan?.billing_cycle || '')}
                </small>
            </td>

            <td>${formatDate(item.starts_at)}</td>
            <td>${formatDate(item.current_period_end)}</td>

            <td>
                <span class="badge ${statusClass(item.status)}">
                    ${escapeHtml(capitalize(item.status))}
                </span>
            </td>

            <td class="text-end">
    <button class="btn btn-light btn-sm action-btn"
        onclick="viewSubscription(${Number(item.id)})"
        title="View">
        <i class="bi bi-eye"></i>
    </button>

    ${item.status === 'active' ? `
            <button class="btn btn-primary btn-sm action-btn"
                onclick="openChangePlanModal(${Number(item.id)})"
                title="Change Plan">
                <i class="bi bi-arrow-left-right"></i>
            </button>
        ` : ''}
</td>
        </tr>
    `).join('');
        }

        function renderPagination(meta) {
            const pagination = document.getElementById('pagination');

            document.getElementById('paginationInfo').textContent =
                `Showing ${meta.from ?? 0}–${meta.to ?? 0} of ${meta.total ?? 0} subscriptions`;

            let html = `
        <li class="page-item ${currentPage <= 1 ? 'disabled' : ''}">
            <button class="page-link"
                onclick="loadSubscriptions(${currentPage - 1})">Previous</button>
        </li>`;

            for (let i = 1; i <= lastPage; i++) {
                html += `
            <li class="page-item ${i === currentPage ? 'active' : ''}">
                <button class="page-link"
                    onclick="loadSubscriptions(${i})">${i}</button>
            </li>`;
            }

            html += `
        <li class="page-item ${currentPage >= lastPage ? 'disabled' : ''}">
            <button class="page-link"
                onclick="loadSubscriptions(${currentPage + 1})">Next</button>
        </li>`;

            pagination.innerHTML = html;
        }

        async function openCreateModal() {
            document.getElementById('subscriptionForm').reset();
            document.getElementById('formError').classList.add('d-none');

            document.getElementById('customer_id').innerHTML =
                '<option value="">Loading customers...</option>';

            document.getElementById('plan_id').innerHTML =
                '<option value="">Loading plans...</option>';

            createModal.show();

            try {
                await Promise.all([
                    loadCustomers(),
                    loadPlansForDropdown()
                ]);
            } catch (error) {
                showFormError(error.message);
            }
        }

        async function loadCustomers() {
            const result = await apiRequest(
                `${customerApi}?merchant_id=${merchantId}`
            );

            const customers = result.data || [];

            const select = document.getElementById('customer_id');

            select.innerHTML = '<option value="">Select Customer</option>';

            customers
                .filter(customer => customer.status === 'active')
                .forEach(customer => {
                    select.innerHTML += `
                <option value="${Number(customer.id)}">
                    ${escapeHtml(customer.name)} (${escapeHtml(customer.email || '')})
                </option>`;
                });
        }

        async function loadPlansForDropdown() {
            const result = await apiRequest(
                `${planApi}?merchant_id=${merchantId}`
            );

            const plans = result.data || [];

            const select = document.getElementById('plan_id');

            select.innerHTML = '<option value="">Select Plan</option>';

            plans
                .filter(plan => plan.status === 'active')
                .forEach(plan => {
                    select.innerHTML += `
                <option value="${Number(plan.id)}">
                    ${escapeHtml(plan.name)} -
                    ₹${Number(plan.base_price).toFixed(2)}
                    (${escapeHtml(plan.billing_cycle || '')})
                </option>`;
                });
        }

async function createSubscription(event) {
    event.preventDefault();

    const payload = {
        merchant_id: merchantId,
        customer_id: Number(document.getElementById('customer_id').value),
        plan_id: Number(document.getElementById('plan_id').value),
        starts_at: document.getElementById('starts_at').value
    };

    const saveBtn = document.getElementById('saveBtn');

    saveBtn.disabled = true;
    saveBtn.textContent = 'Creating...';

    document.getElementById('formError').classList.add('d-none');

    try {
        await apiRequest(subscriptionApi, {
            method: 'POST',
            body: JSON.stringify(payload)
        });

        createModal.hide();

        alert('Subscription created successfully.');

        await loadSubscriptions(1);

    } catch (error) {
        showFormError(error.message);
    } finally {
        saveBtn.disabled = false;
        saveBtn.textContent = 'Create Subscription';
    }
}


async function viewSubscription(id) {
    try {
        const result = await apiRequest(
            `${subscriptionApi}/${id}?merchant_id=${merchantId}`
        );

        const item = result.data || result;

        const histories = item.histories || [];

        const historyHtml = histories.length
            ? histories.map((history, index) => {

                const oldPlan = history.from_plan?.name || 'Initial Plan';

                const newPlan = history.to_plan?.name || '-';

                const changeType = history.change_type || 'change';

                let badgeClass = 'bg-secondary';

                if (changeType === 'upgrade') {
                    badgeClass = 'bg-success';
                } else if (changeType === 'downgrade') {
                    badgeClass = 'bg-warning text-dark';
                } else if (changeType === 'initial') {
                    badgeClass = 'bg-primary';
                }

                return `
                    <div class="border rounded-3 p-3 mb-3">

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Change #${index + 1}</strong>

                            <span class="badge ${badgeClass}">
                                ${escapeHtml(capitalize(changeType))}
                            </span>
                        </div>

                        <div class="row g-3">

                            <div class="col-6">
                                <small class="text-secondary">Previous Plan</small>
                                <div class="fw-semibold">
                                    ${escapeHtml(oldPlan)}
                                </div>
                                ${history.from_plan ? `
                                    <small class="text-secondary">
                                        ₹${Number(history.from_plan.base_price).toFixed(2)}
                                    </small>
                                ` : ''}
                            </div>

                            <div class="col-6">
                                <small class="text-secondary">New Plan</small>
                                <div class="fw-semibold">
                                    ${escapeHtml(newPlan)}
                                </div>
                                ${history.to_plan ? `
                                    <small class="text-secondary">
                                        ₹${Number(history.to_plan.base_price).toFixed(2)}
                                    </small>
                                ` : ''}
                            </div>

                            <div class="col-6">
                                <small class="text-secondary">Effective Date</small>
                                <div class="fw-semibold">
                                    ${formatDate(history.effective_at)}
                                </div>
                            </div>

                            <div class="col-6">
                                <small class="text-secondary">Changed Date</small>
                                <div class="fw-semibold">
                                    ${formatDate(history.changed_at)}
                                </div>
                            </div>

                            <div class="col-12">
                                <small class="text-secondary">Proration Amount</small>
                                <div class="fw-semibold">
                                    ₹${Number(history.proration_amount || 0).toFixed(2)}
                                </div>
                            </div>

                        </div>
                    </div>
                `;
            }).join('')
            : `
                <div class="alert alert-light border text-secondary">
                    No subscription history available.
                </div>
            `;

        document.getElementById('subscriptionDetails').innerHTML = `

            <div class="mb-3">
                <small class="text-secondary">Subscription ID</small>
                <h5 class="fw-bold">SUB-${Number(item.id)}</h5>
            </div>

            <div class="row g-3">

                <div class="col-6">
                    <small class="text-secondary">Customer</small>
                    <div class="fw-semibold">
                        ${escapeHtml(item.customer?.name || 'Customer #' + item.customer_id)}
                    </div>
                </div>

                <div class="col-6">
                    <small class="text-secondary">Current Plan</small>
                    <div class="fw-semibold">
                        ${escapeHtml(item.plan?.name || 'Plan #' + item.plan_id)}
                    </div>
                </div>

                <div class="col-6">
                    <small class="text-secondary">Start Date</small>
                    <div class="fw-semibold">
                        ${formatDate(item.starts_at)}
                    </div>
                </div>

                <div class="col-6">
                    <small class="text-secondary">Status</small>
                    <span class="badge ${statusClass(item.status)}">
                        ${escapeHtml(capitalize(item.status))}
                    </span>
                </div>

                <div class="col-6">
                    <small class="text-secondary">Period Start</small>
                    <div class="fw-semibold">
                        ${formatDate(item.current_period_start)}
                    </div>
                </div>

                <div class="col-6">
                    <small class="text-secondary">Period End</small>
                    <div class="fw-semibold">
                        ${formatDate(item.current_period_end)}
                    </div>
                </div>

                <div class="col-6">
                    <small class="text-secondary">Ends At</small>
                    <div class="fw-semibold">
                        ${formatDate(item.ends_at)}
                    </div>
                </div>

                <div class="col-6">
                    <small class="text-secondary">Cancel At Period End</small>
                    <div class="fw-semibold">
                        ${item.cancel_at_period_end ? 'Yes' : 'No'}
                    </div>
                </div>

            </div>

            <hr class="my-4">

            <h6 class="fw-bold mb-3">
                <i class="bi bi-clock-history me-2"></i>
                Subscription Plan History
            </h6>

            ${historyHtml}
        `;

        viewModal.show();

    } catch (error) {
        alert(error.message);
    }
}


        function showFormError(message) {
            const box = document.getElementById('formError');
            box.textContent = message;
            box.classList.remove('d-none');
        }

        function statusClass(status) {
            if (status === 'active') return 'status-active';
            if (status === 'cancelled') return 'status-cancelled';
            if (status === 'pending') return 'status-pending';
            return 'status-other';
        }

        function capitalize(value) {
            if (!value) return '-';
            return value.charAt(0).toUpperCase() + value.slice(1);
        }

        function formatDate(value) {
            if (!value) return '-';

            const date = new Date(value);

            if (Number.isNaN(date.getTime())) return escapeHtml(value);

            return date.toLocaleDateString('en-IN', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                timeZone: 'UTC'
            });
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
        }


async function openChangePlanModal(subscriptionId) {

    const subscription = subscriptions.find(
        item => Number(item.id) === Number(subscriptionId)
    );

    if (!subscription) {
        alert('Subscription not found.');
        return;
    }

    if (subscription.status !== 'active') {
        alert('Only active subscriptions can change plans.');
        return;
    }

    document.getElementById('changePlanForm').reset();

    document.getElementById('change_subscription_id').value =
        subscription.id;

    document.getElementById('currentPlanName').textContent =
        subscription.plan?.name || 'Plan #' + subscription.plan_id;

    document.getElementById('changePlanError').classList.add('d-none');

    const planSelect = document.getElementById('new_plan_id');

    planSelect.innerHTML =
        '<option value="">Loading plans...</option>';

    const effectiveInput = document.getElementById('effective_at');

    const periodStart = String(
        subscription.current_period_start
    ).substring(0, 10);

    const periodEnd = String(
        subscription.current_period_end
    ).substring(0, 10);

    effectiveInput.min = periodStart;

    // Effective date must be earlier than period end.
    const lastEffectiveDate = new Date(periodEnd + 'T00:00:00Z');
    lastEffectiveDate.setUTCDate(
        lastEffectiveDate.getUTCDate() - 1
    );

    effectiveInput.max = lastEffectiveDate
        .toISOString()
        .substring(0, 10);

    effectiveInput.value = periodStart;

    changePlanModal.show();

    try {
        const result = await apiRequest(
            `${planApi}?merchant_id=${merchantId}`
        );

        const plans = result.data || [];

        planSelect.innerHTML =
            '<option value="">Select New Plan</option>';

        plans
            .filter(plan =>
                plan.status === 'active' &&
                Number(plan.id) !== Number(subscription.plan_id)
            )
            .forEach(plan => {

                planSelect.innerHTML += `
                    <option value="${Number(plan.id)}">
                        ${escapeHtml(plan.name)} -
                        ₹${Number(plan.base_price).toFixed(2)}
                        (${escapeHtml(plan.billing_cycle || '')})
                    </option>
                `;
            });

        if (planSelect.options.length === 1) {
            planSelect.innerHTML =
                '<option value="">No other active plans available</option>';
        }

    } catch (error) {
        showChangePlanError(error.message);
    }
}


async function submitChangePlan(event) {

    event.preventDefault();

    const subscriptionId =
        document.getElementById('change_subscription_id').value;

    const planId =
        document.getElementById('new_plan_id').value;

    const effectiveAt =
        document.getElementById('effective_at').value;

    if (!planId) {
        showChangePlanError('Please select a new plan.');
        return;
    }

    if (!effectiveAt) {
        showChangePlanError('Please select an effective date.');
        return;
    }

    const confirmed = confirm(
        'Are you sure you want to change this subscription plan?'
    );

    if (!confirmed) {
        return;
    }

    const button = document.getElementById('changePlanBtn');

    button.disabled = true;
    button.textContent = 'Changing...';

    document.getElementById('changePlanError')
        .classList.add('d-none');

    try {

        const result = await apiRequest(
            `${subscriptionApi}/${subscriptionId}/change-plan`,
            {
                method: 'PUT',
                body: JSON.stringify({
                    merchant_id: merchantId,
                    plan_id: Number(planId),
                    effective_at: effectiveAt
                })
            }
        );

        changePlanModal.hide();

        alert('Subscription plan changed successfully.');

        await loadSubscriptions(currentPage);

    } catch (error) {

        showChangePlanError(error.message);

    } finally {

        button.disabled = false;
        button.textContent = 'Change Plan';
    }
}


function showChangePlanError(message) {

    const box = document.getElementById('changePlanError');

    box.textContent = message;
    box.classList.remove('d-none');
}
async function cancelSubscription(id, atPeriodEnd) {
    const message = atPeriodEnd
        ? 'Cancel this subscription at the end of the current period?'
        : 'Cancel this subscription immediately?';

    if (!confirm(message)) return;

    try {
        await apiRequest(`${subscriptionApi}/${id}/cancel`, {
            method: 'POST',
            body: JSON.stringify({
                merchant_id: merchantId,
                cancel_at_period_end: atPeriodEnd
            })
        });

        alert('Subscription updated successfully.');
        await loadSubscriptions(currentPage);

    } catch (error) {
        alert(error.message);
    }
}

async function reactivateSubscription(id) {
    if (!confirm('Reactivate this subscription?')) return;

    try {
        await apiRequest(`${subscriptionApi}/${id}/reactivate`, {
            method: 'POST',
            body: JSON.stringify({
                merchant_id: merchantId
            })
        });

        alert('Subscription reactivated successfully.');
        await loadSubscriptions(currentPage);

    } catch (error) {
        alert(error.message);
    }
}

    </script>

</body>

</html>
