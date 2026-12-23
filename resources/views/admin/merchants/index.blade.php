
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Merchant Management</title>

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
        }

        .table td {
            padding-top: 15px;
            padding-bottom: 15px;
        }

        .merchant-avatar {
            width: 38px;
            height: 38px;
            background: #edf2ff;
            color: #465fe9;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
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

    <a href="{{ url('/dashboard/1') }}">
        <i class="bi bi-speedometer2 me-2"></i>
        <span class="menu-text">Dashboard</span>
    </a>

    <a href="{{ route('admin.merchants.index') }}" class="active">
        <i class="bi bi-shop me-2"></i>
        <span class="menu-text">Merchants</span>
    </a>

    <a href="{{ url('/dashboard/1/customers') }}">
        <i class="bi bi-people me-2"></i>
        <span class="menu-text">Customers</span>
    </a>

    <a href="{{ url('/dashboard/1/plans') }}">
        <i class="bi bi-layers me-2"></i>
        <span class="menu-text">Plans</span>
    </a>

    <a href="{{ url('/dashboard/1/subscriptions') }}">
        <i class="bi bi-arrow-repeat me-2"></i>
        <span class="menu-text">Subscriptions</span>
    </a>

    <a href="#">
        <i class="bi bi-activity me-2"></i>
        <span class="menu-text">Usage Metering</span>
    </a>

    <a href="#">
        <i class="bi bi-calendar-check me-2"></i>
        <span class="menu-text">Daily Usage</span>
    </a>

    <a href="{{ url('/dashboard/1/invoices') }}">
        <i class="bi bi-receipt me-2"></i>
        <span class="menu-text">Invoices</span>
    </a>
</aside>

<main class="main">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Merchant Management</h3>
            <p class="text-secondary mb-0">
                Manage all merchants and their account details
            </p>
        </div>

        <a href="{{ route('admin.merchants.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Merchant
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">All Merchants</h5>
                <small class="text-secondary">
                    Total {{ $merchants->total() }} merchants
                </small>
            </div>

            <div style="max-width: 280px; width: 100%;">
                <input type="text"
                       id="merchantSearch"
                       class="form-control"
                       placeholder="Search merchants...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle" id="merchantTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Merchant</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Currency</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($merchants as $merchant)
                        <tr>
                            <td>#{{ $merchant->id }}</td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="merchant-avatar">
                                        {{ strtoupper(substr($merchant->name, 0, 1)) }}
                                    </span>
                                    <div>
                                        <div class="fw-semibold">
                                            {{ $merchant->name }}
                                        </div>
                                        <small class="text-secondary">
                                            {{ $merchant->slug }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $merchant->email ?? '-' }}</td>

                            <td>{{ $merchant->phone ?? '-' }}</td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $merchant->currency }}
                                </span>
                            </td>

                            <td>
                                @if($merchant->status === 'active')
                                    <span class="badge bg-success-subtle text-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="text-end">
                                <a href="{{ route('admin.merchants.edit', $merchant->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.merchants.destroy', $merchant->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this merchant?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                                <a href="{{ url('/dashboard/' . $merchant->id) }}"
                                   class="btn btn-sm btn-outline-secondary"
                                   title="View Dashboard">
                                    <i class="bi bi-speedometer2"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                No merchants found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $merchants->links('pagination::bootstrap-5') }}
        </div>

    </div>

</main>

<script>
    document.getElementById('merchantSearch').addEventListener('input', function () {
        const search = this.value.toLowerCase();

        document.querySelectorAll('#merchantTable tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(search)
                ? ''
                : 'none';
        });
    });
</script>

</body>
</html>
