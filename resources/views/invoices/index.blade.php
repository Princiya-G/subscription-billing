
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background:#f5f7fb; font-family:Arial,sans-serif; }

        .sidebar {
            width:250px; min-height:100vh; position:fixed;
            background:#172033; color:white; padding:24px 15px;
        }

        .brand { font-size:20px; font-weight:bold; padding:0 12px 30px; }

        .sidebar a {
            display:flex; align-items:center; gap:12px;
            padding:12px 14px; color:#cbd5e1;
            text-decoration:none; border-radius:8px; margin-bottom:5px;
        }

        .sidebar a:hover,.sidebar a.active { background:#293750; color:white; }

        .main { margin-left:250px; padding:30px; }

        .content-card,.stat-card {
            background:white; border:0; border-radius:12px;
            box-shadow:0 2px 12px rgba(0,0,0,.04);
        }

        .stat-card { padding:20px; }

        .stat-icon {
            width:44px; height:44px; border-radius:10px;
            display:grid; place-items:center;
            background:#eef2ff; color:#4f46e5; font-size:21px;
        }

        .table th { color:#64748b; font-size:12px; white-space:nowrap; }

        .table td { vertical-align:middle; padding-top:15px; padding-bottom:15px; }

        .status-paid { background:#dcfce7; color:#15803d; }
        .status-issued { background:#dbeafe; color:#1d4ed8; }
        .status-overdue { background:#fee2e2; color:#b91c1c; }
        .status-draft { background:#fef3c7; color:#92400e; }
        .status-cancelled { background:#e2e8f0; color:#475569; }

        .action-btn { width:32px; height:32px; padding:0; }

        .detail-label { color:#64748b; font-size:12px; }
        .detail-value { font-weight:600; }

        @media(max-width:768px) {
            .sidebar { width:70px; padding:20px 8px; }
            .brand { font-size:0; padding:0 10px 25px; }
            .sidebar a { justify-content:center; }
            .sidebar a span { display:none; }
            .main { margin-left:70px; padding:15px; }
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

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Invoice Management</h3>
        <p class="text-secondary mb-0">View customer invoices and billing details.</p>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Total Invoices</p>
                    <h3 class="fw-bold mb-0" id="totalCount">0</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Paid</p>
                    <h3 class="fw-bold text-success mb-0" id="paidCount">0</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Issued</p>
                    <h3 class="fw-bold text-primary mb-0" id="issuedCount">0</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-send"></i></div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-secondary mb-1">Overdue</p>
                    <h3 class="fw-bold text-danger mb-0" id="overdueCount">0</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-exclamation-circle"></i></div>
            </div>
        </div>

    </div>

    <!-- Invoice Table -->
    <div class="content-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <h5 class="fw-bold mb-0">All Invoices</h5>

            <div class="d-flex gap-2 flex-wrap">
                <input type="search" id="searchInput"
                    class="form-control" style="max-width:220px"
                    placeholder="Search invoice/customer...">

                <select id="statusFilter" class="form-select" style="max-width:160px">
                    <option value="">All Status</option>
                    <option value="draft">Draft</option>
                    <option value="issued">Issued</option>
                    <option value="paid">Paid</option>
                    <option value="overdue">Overdue</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>INVOICE</th>
                        <th>CUSTOMER</th>
                        <th>BILLING PERIOD</th>
                        <th>ISSUED DATE</th>
                        <th>DUE DATE</th>
                        <th>AMOUNT</th>
                        <th>STATUS</th>
                        <th class="text-end">ACTION</th>
                    </tr>
                </thead>

                <tbody id="invoicesTable">
                    <tr>
                        <td colspan="8" class="text-center py-4">Loading...</td>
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

<!-- Invoice Details Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-receipt me-2"></i>Invoice Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="invoiceDetails">
                Loading...
            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal">
                    Close
                </button>

                <a href="#" id="downloadInvoicePdf"
                class="btn btn-danger"
                target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i>
                    Download PDF
                </a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const merchantId = @json($merchant->id);
const invoiceApi = '/api/invoices';

let currentPage = 1;
let lastPage = 1;
let invoices = [];
let viewModal;

document.addEventListener('DOMContentLoaded', () => {

    viewModal = new bootstrap.Modal(document.getElementById('viewModal'));

    document.getElementById('searchInput')
        .addEventListener('input', debounce(() => loadInvoices(1), 400));

    document.getElementById('statusFilter')
        .addEventListener('change', () => loadInvoices(1));

    loadInvoices();

});

async function apiRequest(url) {

    const response = await fetch(url, {
        headers: {
            'Accept': 'application/json'
        }
    });

    let result = {};

    try {
        result = await response.json();
    } catch (error) {
        throw new Error('Invalid server response.');
    }

    if (!response.ok) {
        throw new Error(result.message || 'Request failed.');
    }

    return result;
}

async function loadInvoices(page = 1) {

    currentPage = page;

    const tbody = document.getElementById('invoicesTable');

    tbody.innerHTML = `
        <tr>
            <td colspan="8" class="text-center py-4">Loading invoices...</td>
        </tr>
    `;

    const search = document.getElementById('searchInput').value;
    const status = document.getElementById('statusFilter').value;

    const params = new URLSearchParams({
        merchant_id: merchantId,
        page: page,
        per_page: 15
    });

    if (search.trim()) params.append('search', search.trim());
    if (status) params.append('status', status);

    try {

        const result = await apiRequest(`${invoiceApi}?${params.toString()}`);

        invoices = result.data || [];

        const meta = result.meta || {};

        currentPage = meta.current_page || page;
        lastPage = meta.last_page || 1;

        updateStats(meta.total ?? invoices.length);

        renderInvoices();
        renderPagination(meta);

    } catch (error) {

        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center text-danger py-4">
                    ${escapeHtml(error.message)}
                </td>
            </tr>
        `;
    }
}

function updateStats(total) {

    // These counts represent the currently loaded page.
    document.getElementById('totalCount').textContent = total;

    document.getElementById('paidCount').textContent =
        invoices.filter(item => item.status === 'paid').length;

    document.getElementById('issuedCount').textContent =
        invoices.filter(item => item.status === 'issued').length;

    document.getElementById('overdueCount').textContent =
        invoices.filter(item => item.status === 'overdue').length;
}

function renderInvoices() {

    const tbody = document.getElementById('invoicesTable');

    if (!invoices.length) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center text-secondary py-4">
                    No invoices found.
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = invoices.map(item => `

        <tr>

            <td>
                <div class="fw-semibold">
                    ${escapeHtml(item.invoice_number)}
                </div>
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
                <div>${formatDate(item.billing_period_start)}</div>
                <small class="text-secondary">
                    to ${formatDate(item.billing_period_end)}
                </small>
            </td>

            <td>${formatDate(item.issued_at)}</td>

            <td>${formatDate(item.due_at)}</td>

            <td>
                <div class="fw-semibold">
                    ${formatMoney(item.total_amount, item.currency)}
                </div>
            </td>

            <td>
                <span class="badge ${statusClass(item.status)}">
                    ${escapeHtml(capitalize(item.status))}
                </span>
            </td>

            <td class="text-end">
                <button class="btn btn-light btn-sm action-btn"
                    onclick="viewInvoice(${Number(item.id)})"
                    title="View Invoice">
                    <i class="bi bi-eye"></i>
                </button>
            </td>

        </tr>

    `).join('');
}

function renderPagination(meta) {

    const pagination = document.getElementById('pagination');

    document.getElementById('paginationInfo').textContent =
        `Showing ${meta.from ?? 0}–${meta.to ?? 0} of ${meta.total ?? 0} invoices`;

    let html = `
        <li class="page-item ${currentPage <= 1 ? 'disabled' : ''}">
            <button class="page-link"
                onclick="loadInvoices(${currentPage - 1})">Previous</button>
        </li>
    `;

    for (let i = 1; i <= lastPage; i++) {

        html += `
            <li class="page-item ${i === currentPage ? 'active' : ''}">
                <button class="page-link"
                    onclick="loadInvoices(${i})">${i}</button>
            </li>
        `;
    }

    html += `
        <li class="page-item ${currentPage >= lastPage ? 'disabled' : ''}">
            <button class="page-link"
                onclick="loadInvoices(${currentPage + 1})">Next</button>
        </li>
    `;

    pagination.innerHTML = html;
}

async function viewInvoice(id) {

    document.getElementById('invoiceDetails').innerHTML =
        'Loading invoice details...';

    const pdfButton = document.getElementById('downloadInvoicePdf');

    pdfButton.href = `/dashboard/${merchantId}/invoices/${id}/pdf`;

    viewModal.show();

    try {

        const result = await apiRequest(
            `${invoiceApi}/${id}?merchant_id=${merchantId}`
        );

        const item = result.data || result;

        const items = item.items || [];

        const itemsHtml = items.length ? items.map(invoiceItem => `

            <tr>
                <td>
                    <div class="fw-semibold">
                        ${escapeHtml(invoiceItem.description)}
                    </div>
                    <small class="text-secondary">
                        ${escapeHtml(invoiceItem.item_type || '')}
                    </small>
                </td>

                <td>${escapeHtml(invoiceItem.plan_name || '-')}</td>

                <td class="text-end">
                    ${Number(invoiceItem.quantity || 0).toFixed(4)}
                </td>

                <td class="text-end">
                    ${formatMoney(invoiceItem.unit_price, item.currency)}
                </td>

                <td class="text-end fw-semibold">
                    ${formatMoney(invoiceItem.amount, item.currency)}
                </td>
            </tr>

        `).join('') : `
            <tr>
                <td colspan="5" class="text-center text-secondary py-3">
                    No invoice items found.
                </td>
            </tr>
        `;

        document.getElementById('invoiceDetails').innerHTML = `

            <div class="row g-4 mb-4">

                <div class="col-md-6">

                    <h5 class="fw-bold mb-1">
                        ${escapeHtml(item.invoice_number)}
                    </h5>

                    <span class="badge ${statusClass(item.status)}">
                        ${escapeHtml(capitalize(item.status))}
                    </span>

                    <div class="mt-3">
                        <div class="detail-label">Customer</div>
                        <div class="detail-value">
                            ${escapeHtml(item.customer?.name || 'Customer #' + item.customer_id)}
                        </div>
                        <small class="text-secondary">
                            ${escapeHtml(item.customer?.email || '')}
                        </small>
                    </div>

                    <div class="mt-3">
                        <div class="detail-label">Subscription</div>
                        <div class="detail-value">
                            SUB-${Number(item.subscription_id)}
                        </div>
                    </div>

                </div>

                <div class="col-md-6 text-md-end">

                    <div class="detail-label">Invoice Total</div>

                    <h3 class="fw-bold text-primary">
                        ${formatMoney(item.total_amount, item.currency)}
                    </h3>

                    <div class="detail-label mt-3">Issued At</div>
                    <div class="detail-value">${formatDate(item.issued_at)}</div>

                    <div class="detail-label mt-2">Due At</div>
                    <div class="detail-value">${formatDate(item.due_at)}</div>

                    <div class="detail-label mt-2">Paid At</div>
                    <div class="detail-value">${formatDate(item.paid_at)}</div>

                </div>

            </div>

            <hr>

            <h6 class="fw-bold mb-3">Billing Period</h6>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <div class="detail-label">Period Start</div>
                    <div class="detail-value">
                        ${formatDate(item.billing_period_start)}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Period End</div>
                    <div class="detail-value">
                        ${formatDate(item.billing_period_end)}
                    </div>
                </div>

            </div>

            <hr>

            <h6 class="fw-bold mb-3">Invoice Items</h6>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Description</th>
                            <th>Plan Snapshot</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>

                    <tbody>${itemsHtml}</tbody>
                </table>
            </div>

            <div class="row justify-content-end mt-4">

                <div class="col-md-5">

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Base Amount</span>
                        <strong>${formatMoney(item.base_amount, item.currency)}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Overage Amount</span>
                        <strong>${formatMoney(item.overage_amount, item.currency)}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Proration Amount</span>
                        <strong>${formatMoney(item.proration_amount, item.currency)}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Subtotal</span>
                        <strong>${formatMoney(item.subtotal, item.currency)}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Tax</span>
                        <strong>${formatMoney(item.tax_amount, item.currency)}</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <h5 class="fw-bold">Total</h5>
                        <h5 class="fw-bold text-primary">
                            ${formatMoney(item.total_amount, item.currency)}
                        </h5>
                    </div>
                    <div class="mt-4" id="paymentSection">
                        Loading payment history...
                    </div>

                </div>

            </div>
        `;
        await loadPaymentSection(item.id, item.currency, item.status);

    } catch (error) {

        document.getElementById('invoiceDetails').innerHTML = `
            <div class="alert alert-danger">
                ${escapeHtml(error.message)}
            </div>
        `;
    }
}

function statusClass(status) {

    const classes = {
        paid: 'status-paid',
        issued: 'status-issued',
        overdue: 'status-overdue',
        draft: 'status-draft',
        cancelled: 'status-cancelled'
    };

    return classes[status] || 'status-cancelled';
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
        day:'2-digit',
        month:'short',
        year:'numeric',
        timeZone:'UTC'
    });
}

function formatMoney(amount, currency = 'INR') {

    return new Intl.NumberFormat('en-IN', {
        style:'currency',
        currency: currency || 'INR'
    }).format(Number(amount || 0));
}

function escapeHtml(value) {

    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&':'&amp;',
        '<':'&lt;',
        '>':'&gt;',
        '"':'&quot;',
        "'":'&#039;'
    })[char]);
}

function debounce(callback, delay) {

    let timeout;

    return function (...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => callback.apply(this, args), delay);
    };
}

async function loadPaymentSection(invoiceId, currency, status) {

    const section = document.getElementById('paymentSection');

    try {
        const result = await apiRequest(
            `${invoiceApi}/${invoiceId}/payments?merchant_id=${merchantId}`
        );

        const payments = result.data || [];
        const balance = Number(result.balance_due || 0);

        const historyHtml = payments.length
            ? payments.map(payment => `
                <tr>
                    <td>${formatDate(payment.paid_at)}</td>
                    <td>${escapeHtml(payment.payment_method)}</td>
                    <td>${escapeHtml(payment.transaction_reference || '-')}</td>
                    <td class="text-end fw-semibold">
                        ${formatMoney(payment.amount, currency)}
                    </td>
                </tr>
            `).join('')
            : `<tr>
                <td colspan="4" class="text-center text-secondary">
                    No payments recorded.
                </td>
            </tr>`;

        const canPay = ['issued', 'overdue'].includes(status) && balance > 0;

        section.innerHTML = `
            <hr>

            <h6 class="fw-bold mb-3">Payment Tracking</h6>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <div class="detail-label">Invoice Total</div>
                    <h6>${formatMoney(result.invoice_total, currency)}</h6>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Total Paid</div>
                    <h6 class="text-success">
                        ${formatMoney(result.total_paid, currency)}
                    </h6>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Balance Due</div>
                    <h6 class="text-danger">
                        ${formatMoney(balance, currency)}
                    </h6>
                </div>
            </div>

            <h6 class="fw-semibold mt-4">Payment History</h6>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Payment Date</th>
                            <th>Method</th>
                            <th>Reference</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>${historyHtml}</tbody>
                </table>
            </div>

            ${canPay ? `
                <div class="card border-0 bg-light p-3 mt-3">
                    <h6 class="fw-bold mb-3">Record Payment</h6>

                    <form onsubmit="recordInvoicePayment(event, ${Number(invoiceId)})">

                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label">Amount</label>
                                <input type="number"
                                    name="amount"
                                    class="form-control"
                                    min="0.01"
                                    max="${balance.toFixed(2)}"
                                    step="0.01"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method"
                                    class="form-select" required>
                                    <option value="upi">UPI</option>
                                    <option value="cash">Cash</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="card">Card</option>
                                    <option value="cheque">Cheque</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Reference</label>
                                <input type="text"
                                    name="transaction_reference"
                                    class="form-control"
                                    maxlength="100">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea name="notes"
                                    class="form-control"
                                    rows="2"></textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit"
                                    class="btn btn-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Record Payment
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            ` : ''}
        `;

    } catch (error) {
        section.innerHTML = `
            <div class="alert alert-danger">
                ${escapeHtml(error.message)}
            </div>
        `;
    }
}


async function recordInvoicePayment(event, invoiceId) {

    event.preventDefault();

    const form = event.target;
    const button = form.querySelector('button[type="submit"]');

    const formData = new FormData(form);

    const payload = {
        merchant_id: merchantId,
        amount: Number(formData.get('amount')),
        payment_method: formData.get('payment_method'),
        transaction_reference:
            formData.get('transaction_reference') || null,
        notes: formData.get('notes') || null
    };

    button.disabled = true;
    button.textContent = 'Processing...';

    try {

        const response = await fetch(
            `${invoiceApi}/${invoiceId}/payments`,
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(
                result.message || 'Payment recording failed.'
            );
        }

        alert('Payment recorded successfully!');

        await viewInvoice(invoiceId);
        await loadInvoices(currentPage);

    } catch (error) {

        alert(error.message);

        button.disabled = false;
        button.textContent = 'Record Payment';
    }
}

</script>

</body>
</html>
