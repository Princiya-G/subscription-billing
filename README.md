# Subscription Billing & Usage Metering System

## Overview

A Laravel-based multi-tenant SaaS subscription billing and usage metering system developed as part of the Mallow Technologies Senior Laravel Developer assignment.

The application supports merchant management, subscription plans, customer subscriptions, high-volume usage tracking, automated billing, invoice generation, and usage analytics.

## Technology Stack

- PHP 8.2+
- Laravel 12
- MySQL
- Eloquent ORM
- Laravel Queue
- Laravel Cache (Redis-compatible)
- PHPUnit
- Bootstrap 5

## Core Features

### 1. Merchant Management
- Create, update, view, and delete merchants.
- Merchant-specific data management.
- Merchant-level data isolation in application queries.

### 2. Customer Management
- Customer CRUD operations.
- Merchant-based customer association.
- Merchant-scoped email validation.

### 3. Plan Management
- Monthly and yearly billing cycles.
- Base subscription pricing.
- Included usage limits.
- Configurable overage rates.
- Cached plan and pricing lookups.
- Cache invalidation when plan information changes.

### 4. Subscription Management
- Create customer subscriptions.
- Validate subscription ownership.
- Support subscription renewals.
- Support immediate and end-of-period cancellation.
- Subscription reactivation.
- Plan changes during an active billing cycle.
- Proration calculations.
- Subscription plan change history.

### 5. Usage Metering
- Record customer usage events through the usage API.
- Require an `Idempotency-Key` for usage requests.
- Prevent duplicate usage events.
- Support usage event metadata.
- Apply API rate limiting.
- Store usage events with merchant and customer references.
- Aggregate usage through queued jobs.
- Use chunked processing and bulk upsert operations.

### 6. Billing & Invoice Generation
- Automatically generate invoices for due subscriptions.
- Calculate base subscription charges.
- Calculate usage-based overage charges.
- Support mid-cycle subscription proration.
- Support plan change proration.
- Prevent duplicate invoice generation.
- Store invoice item pricing snapshots.
- Support invoice due dates and payment statuses.
- Generate invoice PDFs.

### 7. Payment Management
- Record partial payments.
- Mark invoices as paid after full payment.
- Reject overpayments.
- Maintain payment history.
- Prevent payments against draft invoices.

### 8. Dashboard & Analytics
- Display the top five customers by usage.
- Calculate projected overage revenue.
- Identify churn-risk customers based on usage decline.
- Apply merchant-level data filtering.

## Billing Calculation

The billing calculation follows this general structure:

**Invoice Total = Base Amount + Overage Amount + Proration Amount + Tax**

Overage is calculated using:

`Overage Units = max(0, Actual Usage - Included Usage)`

`Overage Amount = Overage Units × Overage Rate`

Proration is applied when a subscription starts or changes plans during an active billing period.

## Usage Processing Architecture

1. The client submits a usage event through `POST /usage`.
2. The API validates the request and idempotency key.
3. The usage event is stored in the database.
4. Duplicate requests are ignored using a database unique constraint.
5. A queued job processes usage events in chunks.
6. Daily usage summaries are stored using bulk upsert operations.
7. Billing services use aggregated usage for invoice calculations.

## Installation

### Requirements
- PHP 8.2+
- Composer
- MySQL
- Laravel-compatible cache and queue drivers

### Setup

Clone the repository:

```bash
git clone <YOUR_GITHUB_REPOSITORY_URL>
cd subscription-billing
```

Install dependencies:

```bash
composer install
```

Create the environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure database, cache, and queue settings in `.env`.

Run migrations:

```bash
php artisan migrate
```

Start the development server:

```bash
php artisan serve
```

## Queue Processing

Start the queue worker:

```bash
php artisan queue:work
```

For local testing, process pending jobs and exit:

```bash
php artisan queue:work --stop-when-empty
```

## Scheduled Tasks

The application schedules recurring billing-related tasks, including daily usage aggregation, invoice generation, and overdue invoice updates.

Check scheduled tasks:

```bash
php artisan schedule:list
```

Run the scheduler manually:

```bash
php artisan schedule:run
```

Generate due subscription invoices manually for testing:

```bash
php artisan billing:generate-invoices
```

The dispatched jobs must be processed by a running queue worker.

## Testing

Run the complete test suite:

```bash
php artisan test
```

### Latest Verified Test Results

**32 tests passed — 109 assertions passed.**

Test coverage includes:

- Base subscription price calculation.
- Overage calculation.
- Duplicate invoice prevention.
- Mid-cycle subscription proration.
- Plan change proration.
- Invoice pricing snapshots.
- Invoice status and due date.
- Subscription renewal and cancellation.
- Payment validation and payment history.
- Dashboard usage and revenue calculations.
- Merchant data isolation.
- Daily usage aggregation.
- Usage idempotency.

## Database Design & Scalability

The database uses normalized tables for merchants, customers, plans, subscriptions, usage events, daily usage summaries, invoices, and related billing records.

### Usage Events Table

Important fields:

- `merchant_id`
- `customer_id`
- `quantity`
- `event_type`
- `idempotency_key`
- `usage_date`
- `occurred_at`
- `metadata`

### Indexing Strategy

Composite indexes are used to support common queries:

- Merchant, usage date, and customer.
- Customer and usage date.
- Customer and idempotency key.
- Merchant, usage date, and aggregated usage.

### Scalability for 50 Lakh+ Records

For large usage datasets:

1. Use chunked database reads rather than loading all events into memory.
2. Use bulk inserts and upserts for aggregation.
3. Keep database indexes aligned with query patterns.
4. Process aggregation and invoice generation through queues.
5. Monitor slow queries and inspect execution plans using `EXPLAIN`.
6. Consider monthly or range-based partitioning after evaluating MySQL partitioning constraints and unique-key requirements.
7. Archive older usage records according to retention requirements.
8. Monitor queue throughput, database load, and cache hit rates.

Daily summaries reduce the need to repeatedly scan raw usage events for billing and reporting.

## Cache Strategy

Plan and pricing lookups use a cache service to reduce repeated database reads.

When plan information changes, the relevant cached data is invalidated using the cache versioning strategy.

The configured Laravel cache driver determines whether the application uses file, database, Redis, or another supported cache backend.

## Assumptions

- Each customer belongs to a merchant.
- Each subscription belongs to a customer and a plan.
- Usage events are associated with both a merchant and a customer.
- The idempotency key is unique per customer.
- Usage is aggregated by customer and usage date.
- Billing calculations use the subscription billing period.
- Invoice generation is performed asynchronously through queued jobs.
- Tax calculation depends on the configured tax amount and applicable business rules.

## Security Considerations

The application implements request validation, merchant-based query filtering, and database constraints.

Authentication and production-grade authorization are not yet implemented in the current development version.

Before production deployment, implement authenticated merchant identities, authorization policies, and tenant ownership derived from the authenticated user rather than trusting client-supplied merchant IDs.

## Project Documentation

The `/prompts` directory contains the development prompt log required for the assignment submission.

## Future Improvements

- Laravel Sanctum authentication.
- Role-based authorization.
- Production load and concurrency testing.
- Advanced monitoring and alerting.
- Payment gateway integration.
- Automated database archival.
- Production deployment configuration.

## Author

Developed as a Senior Laravel Developer technical assignment for Mallow Technologies.
