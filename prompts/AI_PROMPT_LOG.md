# AI Prompt Log
## Subscription Billing & Usage Metering System

**Technology:** Laravel 12, PHP 8.2, MySQL, Redis

> Note: The following prompts are reconstructed from the development workflow. Replace them with the exact original prompts from the conversation history before final submission if the assignment requires verbatim prompts.

### 1. Project Requirements & Architecture
Help me build a Subscription Billing and Usage Metering System using Laravel. Review the requirements and explain the architecture, modules, database structure, and implementation plan step by step.

### 2. Laravel Project Setup
Guide me through creating the Laravel project, configuring MySQL, setting up the environment, and preparing the application for development. Provide the commands for Windows PowerShell.

### 3. Database Migrations
Create the required database migrations for merchants, customers, plans, subscriptions, subscription histories, usage events, daily usage summaries, invoices, and invoice items. Include proper relationships, constraints, and indexes.

### 4. Eloquent Models & Relationships
Create all required Laravel Eloquent models with fillable fields, casts, and relationships. Explain each model and provide complete code.

### 5. API Development
Develop REST APIs for merchant, customer, plan, and subscription management using controllers, form requests, validation, and API resources.

### 6. Subscription Management
Implement subscription creation and plan management. Validate that customers and plans belong to the correct merchant and prevent multiple active subscriptions for the same customer.

### 7. Usage Metering API
Implement a POST /usage API to record usage events. Add idempotency support to prevent duplicate events and validate customer ownership. Include API rate limiting.

### 8. Daily Usage Aggregation
Create a Laravel queue job and Artisan command to aggregate usage events into daily usage summaries. Use chunked processing and bulk upsert to support high-volume usage data.

### 9. Billing Engine
Create a BillingService to generate invoices based on subscription base price, included usage, and overage charges. Prevent duplicate invoices and use database transactions.

### 10. Proration & Plan Changes
Implement mid-cycle subscription proration and plan changes. Calculate the correct charges based on the effective date and subscription billing period.

### 11. Dashboard Analytics
Create a merchant dashboard API that returns:
- Top five customers by usage this month.
- Projected overage revenue for the current billing cycle.
- Churn-risk customers whose usage dropped by more than 50% compared with the previous month.

Ensure all dashboard queries are scoped to the correct merchant.

### 12. Automated Testing
Create feature tests for billing calculations, overage charges, proration, duplicate invoice prevention, usage aggregation, and dashboard analytics. Configure SQLite in-memory testing and ensure the tests pass.

### 13. Database & Performance Optimization
Optimize daily usage aggregation for large datasets. Use grouped queries, keyset pagination, composite indexes, and bulk upsert. Explain how the system can handle 50 lakh or more usage records.

### 14. Redis Caching
Install and configure Redis for Laravel. Create a PlanCacheService to cache plan details and merchant plan listings. Implement cache invalidation when plans are created, updated, or deleted.

### 15. Billing Cache Integration
Integrate Redis plan caching into BillingService without affecting invoice calculation correctness.

### 16. Invoice Pricing Snapshots
Add pricing snapshot fields to invoice items so historical invoices preserve the plan name, base price, included usage, overage rate, and actual usage values even if the original plan changes later.

### 17. Multi-Tenant Data Isolation
Review the APIs and implement merchant-level data scoping. Ensure customers, plans, subscriptions, usage events, and dashboard data cannot be accessed across merchants.

### 18. Final Testing & Review
Review the complete implementation, identify missing requirements, fix issues, and run the complete Laravel test suite. Provide the final test results and submission checklist.

### 19. README & Submission
Prepare a README.md containing project overview, technology stack, installation steps, environment configuration, queue worker instructions, testing instructions, performance considerations, and security notes.

### 20. Final Walkthrough
Prepare a 5–10 minute technical walkthrough script explaining the architecture, database design, usage API, queue aggregation, billing engine, Redis caching, dashboard, and automated tests.