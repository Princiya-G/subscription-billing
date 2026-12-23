
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($merchant) ? 'Edit Merchant' : 'Add Merchant' }}</title>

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
            padding: 25px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control,
        .form-select {
            padding: 11px 13px;
            border-color: #e1e6ef;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: none;
            border-color: #465fe9;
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
            <h3 class="fw-bold mb-1">
                {{ isset($merchant) ? 'Edit Merchant' : 'Add Merchant' }}
            </h3>
            <p class="text-secondary mb-0">
                {{ isset($merchant) ? 'Update merchant information' : 'Create a new merchant account' }}
            </p>
        </div>

        <a href="{{ route('admin.merchants.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Merchants
        </a>
    </div>

    <div class="content-card">

        <h5 class="fw-bold mb-4">Merchant Information</h5>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ isset($merchant)
                    ? route('admin.merchants.update', $merchant->id)
                    : route('admin.merchants.store') }}">

            @csrf

            @if(isset($merchant))
                @method('PUT')
            @endif

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="form-label">Merchant Name *</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Enter merchant name"
                           value="{{ old('name', $merchant->name ?? '') }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Slug *</label>
                    <input type="text"
                           name="slug"
                           class="form-control"
                           placeholder="example-merchant"
                           value="{{ old('slug', $merchant->slug ?? '') }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email Address</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="merchant@example.com"
                           value="{{ old('email', $merchant->email ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone Number</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           placeholder="Enter phone number"
                           value="{{ old('phone', $merchant->phone ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Currency *</label>
                    <select name="currency" class="form-select" required>
                        <option value="INR"
                            {{ old('currency', $merchant->currency ?? 'INR') == 'INR' ? 'selected' : '' }}>
                            INR - Indian Rupee
                        </option>

                        <option value="USD"
                            {{ old('currency', $merchant->currency ?? '') == 'USD' ? 'selected' : '' }}>
                            USD - US Dollar
                        </option>

                        <option value="EUR"
                            {{ old('currency', $merchant->currency ?? '') == 'EUR' ? 'selected' : '' }}>
                            EUR - Euro
                        </option>

                        <option value="GBP"
                            {{ old('currency', $merchant->currency ?? '') == 'GBP' ? 'selected' : '' }}>
                            GBP - British Pound
                        </option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="active"
                            {{ old('status', $merchant->status ?? 'active') == 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="inactive"
                            {{ old('status', $merchant->status ?? '') == 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.merchants.index') }}"
                   class="btn btn-light border">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>
                    {{ isset($merchant) ? 'Update Merchant' : 'Create Merchant' }}
                </button>
            </div>

        </form>
    </div>

</main>

</body>
</html>
