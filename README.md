# Losode Multivendor E-commerce API

RESTful backend API for a multi-vendor product and inventory system built with Laravel.

## Tech Stack

- PHP 8.x
- Laravel 13
- Laravel Sanctum (token authentication)
- Pest (feature tests)
- MySQL (default DB in Docker setup)

## Implemented Requirements

### 1. Authentication
- Vendor register
- Vendor login
- Vendor logout
- Sanctum personal access tokens

### 2. Vendor Product Management
- Create product
- Update own product
- Delete own product
- View own products
- Product fields: `id`, `name`, `description`, `price`, `stock_quantity`, `status`

### 3. Public Product Access
- List active products
- View single active product
- Search active products by name

### 4. Inventory Management
- Stock adjustment on update (`stock_adjustment`)
- Prevent stock below zero
- Concurrency-safe updates using transactions + row locks

### 5. Order Simulation
- Guest/mock user can place order
- Stock reduced when order is placed
- Reject insufficient stock
- Atomic operation via transaction + row lock

### 6. Database Design
- Tables: `vendors`, `products`, `orders`
- Normalized relationships
- Foreign key constraints and indexes

### 7. API Standards
- RESTful routes and verbs
- Proper status codes (`200`, `201`, `204`, `401`, `403`, `404`, `422`)
- Consistent JSON format for success and API errors

## Bonus Implemented

- Caching on public product listing
- Pagination on product listing endpoints
- Feature tests
- Service/Repository pattern
- Dockerized application

## Architecture (Service/Repository Pattern)

Business logic and data access are separated:

- Services
  - `app/Services/InventoryService.php`
  - `app/Services/OrderPlacementService.php`
- Repositories
  - `app/Repositories/Contracts/ProductRepositoryInterface.php`
  - `app/Repositories/Contracts/OrderRepositoryInterface.php`
  - `app/Repositories/EloquentProductRepository.php`
  - `app/Repositories/EloquentOrderRepository.php`
- Bindings
  - `app/Providers/AppServiceProvider.php`

Controllers orchestrate requests/responses, services handle business rules, repositories handle DB access.

## Local Setup

1. Install dependencies:
```bash
composer install
```

2. Configure environment:
```bash
cp .env.example .env
php artisan key:generate
```

3. Configure DB in `.env`, then run:
```bash
php artisan migrate --seed
```

4. Run application:
```bash
php artisan serve
```

5. Run tests:
```bash
php artisan test --compact
```

## Docker Setup

Files:
- `Dockerfile`
- `docker-compose.yml`
- `.dockerignore`

Run:
```bash
docker compose up --build -d
```

Run migrations and seed inside container:
```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed --force
```

API is available at:
- `http://localhost:8000`

MySQL is available at:
- host `127.0.0.1`, port `3307`
- database `losode`
- user `losode`
- password `secret`

## Seed Data

`DatabaseSeeder` calls `VendorProductSeeder`, which creates:
- at least 2 vendors
- 5-10 products per vendor

Validation test coverage for this seeding rule:
- `tests/Feature/VendorProductSeederTest.php`

## API Documentation

Base URL: `/api`

### Response Format

Success:
```json
{
  "success": true,
  "message": "Human-readable message",
  "data": {}
}
```

Validation error:
```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {}
}
```

### Authentication

1. `POST /api/vendor/register`
```json
{
  "name": "Vendor One",
  "email": "vendor@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "device_name": "web"
}
```

2. `POST /api/vendor/login`
```json
{
  "email": "vendor@example.com",
  "password": "password123",
  "device_name": "web"
}
```

3. `POST /api/vendor/logout` (Bearer token required)

### Vendor Products (Bearer token required)

1. `GET /api/vendor/products?per_page=15`
2. `POST /api/vendor/products`
```json
{
  "name": "Running Shoes",
  "description": "Lightweight shoes",
  "price": 120.75,
  "stock_quantity": 10,
  "status": "active"
}
```
3. `GET /api/vendor/products/{product}`
4. `PATCH /api/vendor/products/{product}`
```json
{
  "stock_adjustment": -2
}
```
5. `DELETE /api/vendor/products/{product}`

### Public Products

1. `GET /api/products?search=shirt&per_page=15`
2. `GET /api/products/{product}`

### Orders

1. `POST /api/orders`
```json
{
  "product_id": 1,
  "quantity": 2,
  "customer_name": "Jane Doe",
  "customer_email": "jane@example.com"
}
```

## Design Decisions and Assumptions

### Design Decisions

1. Separate vendor authentication model:
- `vendors` table/model is used instead of the default `users` model for API vendor auth.

2. Clean architecture and maintainability:
- Controllers remain thin.
- Business rules are in services (`InventoryService`, `OrderPlacementService`).
- Data access is behind repository interfaces and implementations.

3. Data integrity under concurrency:
- Stock-changing operations use `DB::transaction(...)` + `lockForUpdate()`.

4. Historical pricing integrity:
- Orders persist `unit_price` and `total_price` snapshots.

5. Public catalog behavior:
- Only active products are publicly visible.
- Product listings use cache with version-based invalidation on vendor writes.

### Assumptions

1. Orders are guest-capable by design (no customer auth required in this assessment scope).
2. Product `status` domain is strictly `active` or `inactive`.
3. API versioning is intentionally omitted in URL path (`/api/...`) for this project.

### Edge Cases and Failure Handling Implemented

1. Invalid credentials -> `401 Unauthorized`.
2. Unauthorized vendor access to another vendor’s product -> `404 Not Found`.
3. Negative stock transitions blocked -> `422 Unprocessable Entity`.
4. Inactive product order attempts blocked -> `422 Unprocessable Entity`.
5. Insufficient stock order attempts blocked -> `422 Unprocessable Entity`.
6. API exceptions for validation/auth/not-found are returned as consistent JSON.

## Submission Checklist

- Code implements all required assessment features
- README includes setup, API docs, and design decisions
- Test suite passes:
```bash
php artisan test --compact
```

To publish to a public GitHub repository:
```bash
git add .
git commit -m "Implement multivendor ecommerce API assessment"
git remote add origin <your-public-repo-url>
git push -u origin <branch-name>
```
