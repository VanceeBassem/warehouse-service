# Warehouse Service
This is the **Warehouse Service** for the eCommerce Microservices project.  
It manages stock levels, reservations, and releases.

---

## Requirements
- PHP >= 8.1
- Composer
- MySQL
- Laravel


## Setup
1. Clone the repository:
git clone https://github.com/VanceeBassem/warehouse-service.git
git clone 
cd users-service
2. Install dependencies:
composer install
3. Copy .env.example to .env and configure your database:
cp .env.example .env
4. Generate app key:
php artisan key:generate
5. Run migrations (and optional seeders):
php artisan migrate --seed
6. Start the service:
php artisan serve --port=8004

## End Points

Authentication
GET /api/stock/{product_id} → Show stock for product
POST /api/stock/{product_id}/adjust → Adjust stock (admin/seller only)
POST /api/reserve → Reserve stock (called by Orders Service)
POST /api/release → Release stock (called by Orders Service)
GET /api/stocks → List all stock (admin only)

## Notes
Database used: warehouse_service
Works directly with Orders Service to manage reservations
Stock rows are locked in transactions to prevent race conditions
JWT authentication required