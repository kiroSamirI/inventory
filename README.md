# Inventory API (Laravel 12)

A simplified RESTful API for managing inventory across multiple warehouses.

## Features
- Warehouses, Inventory Items, Stocks, and Stock Transfers
- Search and filters for inventory items (name, sku, description; price range; warehouse)
- Pagination with `per_page`
- Caching for per-warehouse inventory listing
- Events: `LowStockDetected` (queueable listener placeholder)
- Authentication via Laravel Sanctum (Bearer token)
- Validation via Form Requests
- Tests: unit, feature, and event tests

## Getting Started

### Requirements
- PHP 8.2+
- Composer
- Database (MySQL/PostgreSQL/SQLite). For tests, SQLite is auto-configured.

### Install
```bash
composer install
cp .env.example .env
php artisan key:generate
# configure DB in .env
php artisan migrate
php artisan db:seed
```

### Auth (Sanctum)
- Login to receive a token:
```http
POST /api/login
{ "email": "admin@admin.com", "password": "12345678" }
```
- Use the token in subsequent requests:
```
Authorization: Bearer <token>
```

## API
All endpoints under `/api` are protected by `auth:sanctum` unless noted.

### Inventory Items
- GET `/api/inventory-items` (alias: `/api/inventory`)
  - Query params:
    - `search`: string (matches name, description, sku)
    - `price_range`: `min,max` (open-ended supported: `,100` or `50,`)
    - `warehouse_id`: integer (filters by availability in a warehouse)
    - `per_page`: 1–100
- POST `/api/inventory-items`
- GET `/api/inventory-items/{id}`
- PUT/PATCH `/api/inventory-items/{id}`
- DELETE `/api/inventory-items/{id}`

Response uses `InventoryItemResource` and includes aggregated `quantity` when listing.

### Warehouses
- GET `/api/warehouses`
- POST `/api/warehouses`
- GET `/api/warehouses/{id}`
- PUT/PATCH `/api/warehouses/{id}`
- DELETE `/api/warehouses/{id}`
- GET `/api/warehouses/{id}/inventory` (cached 5 minutes)

### Stocks
- Resource: `/api/stocks` (create/update/delete stock entries)

### Stock Transfers
- POST `/api/stock-transfers`
```json
{
  "from_warehouse_id": 1,
  "to_warehouse_id": 2,
  "inventory_item_id": 10,
  "quantity": 3,
  "reason": "Rebalance"
}
```
- Validates availability and performs an atomic transfer.
- Dispatches `LowStockDetected` when source stock goes below threshold.

## Events & Listeners
- Event: `App\Events\LowStockDetected`
- Listener: `App\Listeners\NotifyAdminOfLowStock` (queueable; logs, placeholder for email)

## Caching
- `GET /api/warehouses/{id}/inventory`: cached for 5 minutes via `Cache::remember`.

## Testing
- Run all tests:
```bash
php artisan test
```

- Filter:
```bash
php artisan test --filter=StockTransferFeatureTest
```
- If you see "could not find driver" for SQLite, install the PHP SQLite driver and retry:
```bash
PHPV=$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;'); sudo apt-get install -y php${PHPV}-sqlite3
```
- Current test coverage: Total: 98.5%

## Postman
- Import `storage/Inventory.postman_collection.json`
  - Login captures token and calls a protected endpoint automatically.

## Notes
- All protected routes use `auth:sanctum`.
- Input validation is enforced via Form Requests.
- For role-based authorization (beyond authenticated), add policies.
