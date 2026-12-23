# Subscription Billing & Usage Metering System

## Overview
A Laravel-based multi-tenant SaaS subscription billing and usage metering system.

## Technology Stack
- PHP 8.2+
- Laravel 12
- MySQL
- Redis
- Laravel Queue
- Eloquent ORM
- PHPUnit

## Core Features

### Merchant & Customer Management
- Merchant and customer CRUD APIs.
- Merchant-based data filtering.

### Plan Management
- Monthly and yearly plans.
- Base pricing and included usage units.
- Overage pricing.
- Redis plan caching and invalidation.

### Subscription Management
- Subscription creation.
- Active subscription validation.
- Plan change history.
- Mid-cycle proration.

### Usage Metering
- Usage event recording.
- Idempotency-Key support.
- Duplicate event prevention.
- API rate limiting.
- Queue-based daily aggregation.
- Bulk upsert operations.

### Billing & Invoices
- Base subscription charges.
- Usage-based overage.
- Proration calculations.
- Duplicate invoice prevention.
- Invoice item pricing snapshots.

### Dashboard
- Top five usage customers.
- Projected overage revenue.
- Churn-risk identification.

## Installation

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Configure database and Redis credentials in `.env`.

## Queue Worker

```bash
php artisan queue:work
```

## Testing

```bash
php artisan test
```

Latest verified test result:
- 17 tests passed.
- 57 assertions passed.

## Performance

- Composite database indexes.
- Chunked usage aggregation.
- Bulk upsert operations.
- Queue-based processing.
- Redis caching.
- Database transactions.
- Idempotency constraints.

For datasets exceeding 50 lakh usage records, evaluate query execution plans, indexing, batch processing and monitoring. Monthly partitioning can be considered after reviewing MySQL partitioning constraints.

## Security Considerations

The current implementation includes merchant ID-based data scoping and request validation.

Production deployment requires authenticated merchant identities, authorization policies and deriving merchant ownership from the authenticated identity instead of trusting request-supplied merchant IDs.

## Future Improvements

- Laravel Sanctum authentication.
- Authorization policies.
- Payment gateway integration.
- Automated invoice scheduling.
- Production load and concurrency testing.