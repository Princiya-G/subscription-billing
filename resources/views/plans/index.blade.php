
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plan Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background: #f5f7fb; font-family: Arial, sans-serif; }
        .sidebar {
            width: 250px; min-height: 100vh; position: fixed;
            background: #172033; color: white; padding: 24px 15px;
        }
        .brand { font-size: 21px; font-weight: 700; padding: 0 12px 30px; }
        .sidebar a {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 14px; color: #cbd5e1; text-decoration: none;
            border-radius: 8px; margin-bottom: 5px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #293750; color: white;
        }
        .main { margin-left: 250px; padding: 30px; }
        .stat-card, .content-card {
            background: white; border: 0; border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.04);
        }
        .stat-card { padding: 20px; }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 10px;
            display: grid; place-items: center; font-size: 21px;
            background: #eef2ff; color: #4f46e5;
        }
        .table th { color: #64748b; font-size: 13px; font-weight: 600; }
        .table td { vertical-align: middle; padding-top: 15px; padding-bottom: 15px; }
        .badge-active { background: #dcfce7; color: #15803d; }
        .badge-inactive { background: #fee2e2; color: #b91c1c; }
        .action-btn { width: 32px; height: 32px; padding: 0; }
        @media(max-width: 768px) {
            .sidebar { width: 70px; padding: 20px 8px; }
            .brand { font-size: 0; padding: 0 10px 25px; }
            .sidebar a { justify-content: center; }
            .sidebar a span { display: none; }
            .main { margin-left: 70px; padding: 15px; }
        }
    </style>
</head>
<body>

@php
    $merchantId = $merchant->id;
@endphp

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
            <h3 class="fw-bold mb-1">Plan Management</h3>
            <p class="text-secondary mb-0">Manage your subscription plans and pricing.</p>
        </div>

        <button class="btn btn-primary" onclick="openAddModal()">
            <i class="bi bi-plus-lg me-1"></i> Add New Plan
        </button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Total Plans</p>
                    <h3 class="fw-bold mb-0" id="totalPlans">0</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Active Plans</p>
                    <h3 class="fw-bold mb-0 text-success" id="activePlans">0</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Inactive Plans</p>
                    <h3 class="fw-bold mb-0 text-danger" id="inactivePlans">0</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-pause-circle"></i></div>
            </div>
        </div>
    </div>

    <div class="content-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <h5 class="fw-bold mb-0">All Plans</h5>

            <input type="search" id="searchInput"
                   class="form-control" style="max-width:280px"
                   placeholder="Search plan name...">
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>PLAN</th>
                        <th>BASE PRICE</th>
                        <th>BILLING CYCLE</th>
                        <th>INCLUDED UNITS</th>
                        <th>OVERAGE RATE</th>
                        <th>STATUS</th>
                        <th class="text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="plansTable">
                    <tr>
                        <td colspan="7" class="text-center py-4">Loading plans...</td>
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

<!-- Add / Edit Modal -->
<div class="modal fade" id="planModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="planForm">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle">Add New Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="planId">

                    <div class="mb-3">
                        <label class="form-label">Plan Name *</label>
                        <input type="text" id="name" class="form-control"
                               maxlength="150" required placeholder="Example: Premium Plan">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Base Price *</label>
                        <input type="number" id="base_price" class="form-control"
                               min="0" step="0.01" required placeholder="999.00">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Billing Cycle *</label>
                        <select id="billing_cycle" class="form-select" required>
                            <option value="monthly">Monthly</option>
                            <option value="yearly">Yearly</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Included Usage Units *</label>
                        <input type="number" id="included_usage_units"
                               class="form-control" min="0" step="1" required value="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Overage Rate Per Unit *</label>
                        <input type="number" id="overage_rate_per_unit"
                               class="form-control" min="0" step="0.0001" required value="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status *</label>
                        <select id="status" class="form-select" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="alert alert-danger d-none mb-0" id="formError"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">
                        Save Plan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Plan Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="planDetails"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const merchantId = @json($merchant->id);
const apiUrl = '/api/plans';

let currentPage = 1;
let lastPage = 1;
let planModal;
let viewModal;
let allPlans = [];

document.addEventListener('DOMContentLoaded', () => {
    planModal = new bootstrap.Modal(document.getElementById('planModal'));
    viewModal = new bootstrap.Modal(document.getElementById('viewModal'));

    document.getElementById('planForm').addEventListener('submit', savePlan);
    document.getElementById('searchInput').addEventListener('input', () => {
        renderPlans();
    });

    loadPlans();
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
    } catch (e) {
        throw new Error('Invalid server response.');
    }

    if (!response.ok) {
        const errors = result.errors
            ? Object.values(result.errors).flat().join('\n')
            : result.message;

        throw new Error(errors || 'Something went wrong.');
    }

    return result;
}

async function loadPlans(page = 1) {
    currentPage = page;

    const tbody = document.getElementById('plansTable');
    tbody.innerHTML = `
        <tr><td colspan="7" class="text-center py-4">
            <div class="spinner-border spinner-border-sm text-primary"></div>
            Loading plans...
        </td></tr>`;

    try {
        const result = await apiRequest(
            `${apiUrl}?merchant_id=${merchantId}&page=${page}`
        );

        const plans = result.data || [];

        allPlans = plans;

        const meta = result.meta || {};
        currentPage = meta.current_page || page;
        lastPage = meta.last_page || 1;

        updateStats(plans, meta.total ?? plans.length);
        renderPlans();
        renderPagination(meta);
    } catch (error) {
        tbody.innerHTML = `
            <tr><td colspan="7" class="text-center text-danger py-4">
                ${escapeHtml(error.message)}
            </td></tr>`;
    }
}

function updateStats(plans, total) {
    document.getElementById('totalPlans').textContent = total;

    document.getElementById('activePlans').textContent =
        plans.filter(plan => plan.status === 'active').length;

    document.getElementById('inactivePlans').textContent =
        plans.filter(plan => plan.status === 'inactive').length;
}

function renderPlans() {
    const tbody = document.getElementById('plansTable');
    const search = document.getElementById('searchInput').value.toLowerCase();

    const filtered = allPlans.filter(plan =>
        (plan.name || '').toLowerCase().includes(search)
    );

    if (!filtered.length) {
        tbody.innerHTML = `
            <tr><td colspan="7" class="text-center text-secondary py-4">
                No plans found.
            </td></tr>`;
        return;
    }

    tbody.innerHTML = filtered.map(plan => `
        <tr>
            <td>
                <div class="fw-semibold">${escapeHtml(plan.name)}</div>
                <small class="text-secondary">#${Number(plan.id)}</small>
            </td>
            <td class="fw-semibold">₹${Number(plan.base_price).toFixed(2)}</td>
            <td>
                <span class="badge text-bg-light">
                    ${escapeHtml(capitalize(plan.billing_cycle))}
                </span>
            </td>
            <td>${Number(plan.included_usage_units).toLocaleString('en-IN')}</td>
            <td>₹${Number(plan.overage_rate_per_unit).toFixed(4)}</td>
            <td>
                <span class="badge ${plan.status === 'active' ? 'badge-active' : 'badge-inactive'}">
                    ${escapeHtml(capitalize(plan.status))}
                </span>
            </td>
            <td class="text-end text-nowrap">
                <button class="btn btn-light btn-sm action-btn"
                        title="View" onclick="viewPlan(${Number(plan.id)})">
                    <i class="bi bi-eye"></i>
                </button>
                <button class="btn btn-light btn-sm action-btn"
                        title="Edit" onclick="editPlan(${Number(plan.id)})">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-light btn-sm action-btn text-danger"
                        title="Delete" onclick="deletePlan(${Number(plan.id)})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

function renderPagination(meta) {
    const pagination = document.getElementById('pagination');

    const from = meta.from ?? 0;
    const to = meta.to ?? allPlans.length;
    const total = meta.total ?? allPlans.length;

    document.getElementById('paginationInfo').textContent =
        `Showing ${from}–${to} of ${total} plans`;

    let html = `
        <li class="page-item ${currentPage <= 1 ? 'disabled' : ''}">
            <button class="page-link" onclick="loadPlans(${currentPage - 1})">Previous</button>
        </li>`;

    for (let i = 1; i <= lastPage; i++) {
        html += `
            <li class="page-item ${i === currentPage ? 'active' : ''}">
                <button class="page-link" onclick="loadPlans(${i})">${i}</button>
            </li>`;
    }

    html += `
        <li class="page-item ${currentPage >= lastPage ? 'disabled' : ''}">
            <button class="page-link" onclick="loadPlans(${currentPage + 1})">Next</button>
        </li>`;

    pagination.innerHTML = html;
}

function openAddModal() {
    document.getElementById('planForm').reset();
    document.getElementById('planId').value = '';
    document.getElementById('modalTitle').textContent = 'Add New Plan';
    document.getElementById('saveBtn').textContent = 'Save Plan';
    document.getElementById('formError').classList.add('d-none');

    planModal.show();
}

async function savePlan(event) {
    event.preventDefault();

    const id = document.getElementById('planId').value;

    const payload = {
        merchant_id: merchantId,
        name: document.getElementById('name').value.trim(),
        base_price: document.getElementById('base_price').value,
        billing_cycle: document.getElementById('billing_cycle').value,
        included_usage_units: document.getElementById('included_usage_units').value,
        overage_rate_per_unit: document.getElementById('overage_rate_per_unit').value,
        status: document.getElementById('status').value
    };

    const saveBtn = document.getElementById('saveBtn');
    const errorBox = document.getElementById('formError');

    saveBtn.disabled = true;
    saveBtn.textContent = 'Saving...';
    errorBox.classList.add('d-none');

    try {
        if (id) {
            await apiRequest(`${apiUrl}/${id}`, {
                method: 'PUT',
                body: JSON.stringify(payload)
            });
        } else {
            await apiRequest(apiUrl, {
                method: 'POST',
                body: JSON.stringify(payload)
            });
        }

        planModal.hide();
        await loadPlans(currentPage);

        alert(id ? 'Plan updated successfully.' : 'Plan created successfully.');
    } catch (error) {
        errorBox.textContent = error.message;
        errorBox.classList.remove('d-none');
    } finally {
        saveBtn.disabled = false;
        saveBtn.textContent = 'Save Plan';
    }
}

async function editPlan(id) {
    try {
        const result = await apiRequest(
            `${apiUrl}/${id}?merchant_id=${merchantId}`
        );

        const plan = result.data || result;

        document.getElementById('planId').value = plan.id;
        document.getElementById('name').value = plan.name;
        document.getElementById('base_price').value = plan.base_price;
        document.getElementById('billing_cycle').value = plan.billing_cycle;
        document.getElementById('included_usage_units').value = plan.included_usage_units;
        document.getElementById('overage_rate_per_unit').value = plan.overage_rate_per_unit;
        document.getElementById('status').value = plan.status;

        document.getElementById('modalTitle').textContent = 'Edit Plan';
        document.getElementById('saveBtn').textContent = 'Update Plan';
        document.getElementById('formError').classList.add('d-none');

        planModal.show();
    } catch (error) {
        alert(error.message);
    }
}

async function viewPlan(id) {
    try {
        const result = await apiRequest(
            `${apiUrl}/${id}?merchant_id=${merchantId}`
        );

        const plan = result.data || result;

        document.getElementById('planDetails').innerHTML = `
            <div class="mb-3">
                <small class="text-secondary">Plan Name</small>
                <h5 class="fw-bold">${escapeHtml(plan.name)}</h5>
            </div>
            <div class="row g-3">
                <div class="col-6">
                    <small class="text-secondary">Base Price</small>
                    <div class="fw-semibold">₹${Number(plan.base_price).toFixed(2)}</div>
                </div>
                <div class="col-6">
                    <small class="text-secondary">Billing Cycle</small>
                    <div class="fw-semibold">${escapeHtml(capitalize(plan.billing_cycle))}</div>
                </div>
                <div class="col-6">
                    <small class="text-secondary">Included Units</small>
                    <div class="fw-semibold">${Number(plan.included_usage_units).toLocaleString('en-IN')}</div>
                </div>
                <div class="col-6">
                    <small class="text-secondary">Overage Rate</small>
                    <div class="fw-semibold">₹${Number(plan.overage_rate_per_unit).toFixed(4)}</div>
                </div>
                <div class="col-6">
                    <small class="text-secondary">Status</small>
                    <div class="fw-semibold">${escapeHtml(capitalize(plan.status))}</div>
                </div>
                <div class="col-6">
                    <small class="text-secondary">Plan ID</small>
                    <div class="fw-semibold">#${Number(plan.id)}</div>
                </div>
            </div>`;

        viewModal.show();
    } catch (error) {
        alert(error.message);
    }
}

async function deletePlan(id) {
    if (!confirm('Are you sure you want to delete this plan?')) {
        return;
    }

    try {
        await apiRequest(`${apiUrl}/${id}?merchant_id=${merchantId}`, {
            method: 'DELETE'
        });

        alert('Plan deleted successfully.');

        if (allPlans.length === 1 && currentPage > 1) {
            await loadPlans(currentPage - 1);
        } else {
            await loadPlans(currentPage);
        }
    } catch (error) {
        alert(error.message);
    }
}

function capitalize(value) {
    if (!value) return '';
    return value.charAt(0).toUpperCase() + value.slice(1);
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
</script>

</body>
</html>
