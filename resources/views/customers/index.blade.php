
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customers - SubBilling</title>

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
        .sidebar a:hover, .sidebar a.active {
            background: #34415e;
            color: white;
        }
        .main {
            margin-left: 250px;
            padding: 30px;
        }
        .content-card {
            background: white;
            border: 1px solid #e9edf4;
            border-radius: 12px;
            padding: 22px;
        }
        .table th {
            color: #778197;
            font-size: 12px;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .table td {
            padding-top: 15px;
            padding-bottom: 15px;
            vertical-align: middle;
        }
        .avatar {
            width: 36px;
            height: 36px;
            background: #edf2ff;
            color: #465fe9;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 9px;
            font-weight: 600;
        }
        .form-control, .form-select {
            padding: 10px 12px;
            border-color: #e0e5ee;
        }
        .btn-primary {
            background: #465fe9;
            border-color: #465fe9;
        }
        .btn-primary:hover {
            background: #344bd0;
        }
        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }
            .sidebar .brand, .sidebar .menu-text {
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

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Customers</h3>
            <p class="text-secondary mb-0">Manage your merchant customers</p>
        </div>

        <div class="text-end">
            <div class="fw-semibold">{{ $merchant->name }}</div>
            <small class="text-secondary">Merchant #{{ $merchant->id }}</small>
        </div>
    </div>

    <div class="content-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Customer List</h5>
                <small class="text-secondary" id="customerCount">Loading customers...</small>
            </div>

            <button class="btn btn-primary" onclick="openCreateModal()">
                <i class="bi bi-plus-lg me-1"></i> Add Customer
            </button>
        </div>

        <div class="row mb-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control"
                           placeholder="Search name, email or phone...">
                </div>
            </div>
        </div>

        <div id="loading" class="text-center py-5">
            <div class="spinner-border text-primary"></div>
            <p class="text-secondary mt-2">Loading customers...</p>
        </div>

        <div id="error" class="alert alert-danger d-none"></div>
        <div id="success" class="alert alert-success d-none"></div>

        <div class="table-responsive d-none" id="tableContainer">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="customerTable"></tbody>
            </table>
        </div>

        <div id="emptyState" class="text-center py-5 d-none">
            <i class="bi bi-people display-5 text-secondary"></i>
            <h6 class="mt-3">No customers found</h6>
            <p class="text-secondary">Add your first customer to get started.</p>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
            <small class="text-secondary" id="pageInfo"></small>
            <div class="btn-group">
                <button class="btn btn-outline-secondary btn-sm" id="prevBtn"
                        onclick="changePage(previousPage)" disabled>
                    Previous
                </button>
                <button class="btn btn-outline-secondary btn-sm" id="nextBtn"
                        onclick="changePage(nextPage)" disabled>
                    Next
                </button>
            </div>
        </div>
    </div>
</main>

<!-- Customer Modal -->
<div class="modal fade" id="customerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="customerForm">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle">Add Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="formError" class="alert alert-danger d-none"></div>

                    <div class="mb-3">
                        <label class="form-label">Customer Name *</label>
                        <input type="text" class="form-control" name="name"
                               maxlength="150" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" name="email"
                               maxlength="255" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone"
                               maxlength="20">
                    </div>

                    <div class="mb-3" id="statusGroup">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">
                        Save Customer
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
                <h5 class="modal-title fw-bold">Customer Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="viewContent"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const merchantId = @json($merchant->id);
const apiUrl = '/api/customers';

let currentPage = 1;
let previousPage = null;
let nextPage = null;
let editingCustomerId = null;
let customers = [];

const customerModal = new bootstrap.Modal(document.getElementById('customerModal'));
const viewModal = new bootstrap.Modal(document.getElementById('viewModal'));

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function showMessage(type, message) {
    const element = document.getElementById(type);
    element.textContent = message;
    element.classList.remove('d-none');

    setTimeout(() => element.classList.add('d-none'), 4000);
}

async function apiRequest(url, options = {}) {
    const response = await fetch(url, {
        ...options,
        headers: {
            'Accept': 'application/json',
            ...(options.body ? {'Content-Type': 'application/json'} : {}),
            ...options.headers
        }
    });

    const result = await response.json().catch(() => ({}));

    if (!response.ok) {
        let message = result.message || 'Something went wrong.';

        if (result.errors) {
            message = Object.values(result.errors).flat().join('\n');
        }

        throw new Error(message);
    }

    return result;
}

async function loadCustomers(page = 1) {
    currentPage = page;

    const loading = document.getElementById('loading');
    const tableContainer = document.getElementById('tableContainer');
    const emptyState = document.getElementById('emptyState');
    const error = document.getElementById('error');
    const result = await apiRequest(
        `${apiUrl}?merchant_id=${merchantId}&page=${page}`
    );

    loading.classList.remove('d-none');
    tableContainer.classList.add('d-none');
    emptyState.classList.add('d-none');
    error.classList.add('d-none');

    try {
        const result = await apiRequest(
            `${apiUrl}?merchant_id=${merchantId}&page=${page}`
        );

        customers = result.data || [];

        const meta = result.meta || {};
        const links = result.links || {};

        previousPage = meta.current_page > 1
            ? meta.current_page - 1 : null;

        nextPage = meta.current_page < meta.last_page
            ? meta.current_page + 1 : null;

        document.getElementById('customerCount').textContent =
            `${meta.total ?? customers.length} customer(s)`;

        document.getElementById('pageInfo').textContent =
            meta.total
                ? `Page ${meta.current_page} of ${meta.last_page}`
                : '';

        document.getElementById('prevBtn').disabled = !previousPage;
        document.getElementById('nextBtn').disabled = !nextPage;

        renderCustomers();

    } catch (exception) {
        error.textContent = exception.message;
        error.classList.remove('d-none');
    } finally {
        loading.classList.add('d-none');
    }
}

function renderCustomers() {
    const search = document.getElementById('searchInput').value
        .trim().toLowerCase();

    const filtered = customers.filter(customer =>
        [customer.name, customer.email, customer.phone]
            .some(value => String(value || '').toLowerCase().includes(search))
    );

    const tbody = document.getElementById('customerTable');
    tbody.innerHTML = '';

    filtered.forEach(customer => {
        const statusClass = customer.status === 'active'
            ? 'bg-success-subtle text-success'
            : 'bg-secondary-subtle text-secondary';

        const row = document.createElement('tr');

        row.innerHTML = `
            <td>
                <div class="d-flex align-items-center">
                    <span class="avatar">
                        ${escapeHtml((customer.name || '?').charAt(0).toUpperCase())}
                    </span>
                    <div>
                        <div class="fw-semibold">${escapeHtml(customer.name)}</div>
                        <small class="text-secondary">${escapeHtml(customer.email)}</small>
                    </div>
                </div>
            </td>
            <td>${escapeHtml(customer.phone || '-')}</td>
            <td>
                <span class="badge ${statusClass}">
                    ${escapeHtml(customer.status || 'Unknown')}
                </span>
            </td>
            <td>${customer.created_at
                ? new Date(customer.created_at).toLocaleDateString()
                : '-'}</td>
            <td class="text-end text-nowrap">
                <button class="btn btn-sm btn-light" title="View"
                    onclick="viewCustomer(${Number(customer.id)})">
                    <i class="bi bi-eye"></i>
                </button>
                <button class="btn btn-sm btn-light text-primary" title="Edit"
                    onclick="editCustomer(${Number(customer.id)})">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-light text-danger" title="Delete"
                    onclick="deleteCustomer(${Number(customer.id)})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        tbody.appendChild(row);
    });

    document.getElementById('tableContainer')
        .classList.toggle('d-none', filtered.length === 0);

    document.getElementById('emptyState')
        .classList.toggle('d-none', filtered.length !== 0);

    if (filtered.length === 0) {
        document.querySelector('#emptyState h6').textContent =
            search ? 'No matching customers found' : 'No customers found';

        document.querySelector('#emptyState p').textContent =
            search ? 'Try another search term.' : 'Add your first customer to get started.';
    }
}

function changePage(page) {
    if (page) loadCustomers(page);
}

document.getElementById('searchInput').addEventListener('input', renderCustomers);

function openCreateModal() {
    editingCustomerId = null;
    document.getElementById('customerForm').reset();
    document.getElementById('modalTitle').textContent = 'Add Customer';
    document.getElementById('saveBtn').textContent = 'Save Customer';
    document.getElementById('statusGroup').classList.remove('d-none');
    document.getElementById('formError').classList.add('d-none');
    customerModal.show();
}

function editCustomer(id) {
    const customer = customers.find(item => Number(item.id) === Number(id));
    if (!customer) return;

    editingCustomerId = id;

    const form = document.getElementById('customerForm');
    form.elements.name.value = customer.name || '';
    form.elements.email.value = customer.email || '';
    form.elements.phone.value = customer.phone || '';
    form.elements.status.value = customer.status || 'active';

    document.getElementById('modalTitle').textContent = 'Edit Customer';
    document.getElementById('saveBtn').textContent = 'Update Customer';
    document.getElementById('statusGroup').classList.remove('d-none');
    document.getElementById('formError').classList.add('d-none');

    customerModal.show();
}

document.getElementById('customerForm').addEventListener('submit', async function(event) {
    event.preventDefault();

    const form = event.target;
    const error = document.getElementById('formError');
    const button = document.getElementById('saveBtn');

    error.classList.add('d-none');
    button.disabled = true;

    const payload = {
        merchant_id: merchantId,
        name: form.elements.name.value.trim(),
        email: form.elements.email.value.trim(),
        phone: form.elements.phone.value.trim() || null,
        status: form.elements.status.value
    };

    try {
        if (editingCustomerId) {
            await apiRequest(`${apiUrl}/${editingCustomerId}`, {
                method: 'PUT',
                body: JSON.stringify(payload)
            });
            customerModal.hide();
            showMessage('success', 'Customer updated successfully.');
        } else {
            await apiRequest(apiUrl, {
                method: 'POST',
                body: JSON.stringify(payload)
            });
            customerModal.hide();
            showMessage('success', 'Customer created successfully.');
        }

        await loadCustomers(1);

    } catch (exception) {
        error.textContent = exception.message;
        error.classList.remove('d-none');
    } finally {
        button.disabled = false;
    }
});

async function viewCustomer(id) {
    try {
        const result = await apiRequest(
            `${apiUrl}/${id}?merchant_id=${merchantId}`
        );

        const customer = result.data;

        document.getElementById('viewContent').innerHTML = `
            <div class="mb-3">
                <small class="text-secondary">Name</small>
                <div class="fw-semibold">${escapeHtml(customer.name)}</div>
            </div>
            <div class="mb-3">
                <small class="text-secondary">Email</small>
                <div>${escapeHtml(customer.email)}</div>
            </div>
            <div class="mb-3">
                <small class="text-secondary">Phone</small>
                <div>${escapeHtml(customer.phone || '-')}</div>
            </div>
            <div class="mb-3">
                <small class="text-secondary">Status</small>
                <div>${escapeHtml(customer.status || '-')}</div>
            </div>
            <div>
                <small class="text-secondary">Created At</small>
                <div>${customer.created_at
                    ? new Date(customer.created_at).toLocaleString()
                    : '-'}</div>
            </div>
        `;

        viewModal.show();

    } catch (exception) {
        showMessage('error', exception.message);
    }
}

async function deleteCustomer(id) {
    const customer = customers.find(item => Number(item.id) === Number(id));
    if (!customer) return;

    if (!confirm(`Are you sure you want to delete ${customer.name}?`)) {
        return;
    }

    try {
        await apiRequest(
            `${apiUrl}/${id}?merchant_id=${merchantId}`,
            {method: 'DELETE'}
        );

        showMessage('success', 'Customer deleted successfully.');
        await loadCustomers(currentPage);

    } catch (exception) {
        showMessage('error', exception.message);
    }
}

loadCustomers();
</script>

</body>
</html>
