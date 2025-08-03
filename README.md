````markdown
# Multi-Tenant eCommerce Platform

A Laravel-based multi-tenant eCommerce platform supporting isolated databases per tenant and a rich set of features for tenant management, eCommerce operations, and robust API interactions.

---

## 🚀 Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd multitenant-ecommerce
````

2. **Install dependencies**

   ```bash
   composer install
   npm install
   ```

3. **Configure environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Set up database settings** in `.env`

5. **Run migrations and seeder**

   ```bash
   php artisan migrate
   php artisan migrate "--path=/database/migrations/tenant"

   php artisan db:seed "--class=Database\\Seeders\\TenantSeeder"
   ```

6. **Build assets**

   ```bash
   npm run dev
   ```

---

## 🏗️ Creating Tenants

### Via Artisan Command

```bash
php artisan tenant:create "Store Name" "email@example.com" "subdomain.domain.com"
```

### Via Web Interface

* Visit `/admin/tenants` to manage tenants through the UI.

---

## 🧱 Architecture

### Database Structure

* **Central Database**: Stores tenant metadata and domain mappings.
* **Tenant Databases**: Each tenant gets its own isolated database.

### Tenancy Implementation

* Powered by `stancl/tenancy` package.
* Automatic database creation and migrations.
* Domain-based tenant resolution.

---

## 🔐 Security Features

* Input validation and sanitization
* Rate limiting (per tenant)
* SQL injection prevention
* CSRF protection
* Role-based access control (RBAC)

---

## 📡 API Endpoints

### 🔐 Authentication

* `POST /auth/login` — Login
* `POST /auth/register` — Register
* `POST /auth/logout` — Logout
* `GET /auth/user` — Get authenticated user info

### 🛍️ Products

* `GET /api/products` — List products
* `GET /api/products/{id}` — Product details
* `POST /api/admin/products` — Create (Admin)
* `PUT /api/admin/products/{id}` — Update (Admin)
* `DELETE /api/admin/products/{id}` — Delete (Admin)

### 🛒 Cart

* `GET /api/cart` — View cart
* `POST /api/cart/add` — Add item
* `PUT /api/cart/update/{id}` — Update item
* `DELETE /api/cart/remove/{id}` — Remove item
* `DELETE /api/cart/clear` — Clear cart

### 📦 Orders

* `GET /api/orders` — List orders
* `POST /api/orders` — Create order
* `GET /api/orders/{id}` — Order details

---

## ✅ Testing

Run all tests:

```bash
php artisan test
```

Run specific suites:

```bash
# Unit tests
php artisan test --testsuite=Unit

# Feature tests
php artisan test --testsuite=Feature

# Tenant-specific tests
php artisan test tests/Feature/TenantTest.php
```

---

## ⚙️ Performance Optimization

### Caching

* Redis for session and cache
* Optimized database queries
* Minified and compiled assets

### Database Optimization

* Indexing for frequently queried columns
* Connection pooling
* Query isolation between tenants

### Monitoring & Logging

* Application logs in `storage/logs`
* Per-tenant logging support
* Integrated performance hooks and error tracking

---

## 📄 License

This project is licensed under \[Your Preferred License].

---