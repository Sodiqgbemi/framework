# Frisaan E-Commerce API - Skeleton Framework

A minimal, clean skeleton framework for building a single-vendor e-commerce API.

## Quick Start

1. **Install dependencies**
   ```bash
   composer install
   ```

2. **Setup configuration**
   - Copy `.env.example` to `.env`
   - Update database and API credentials

3. **Implement core files**
   - Core classes in `core/` (Database, Request, Response, Router)
   - Controllers in `app/Controllers/API/`
   - Models in `app/Models/`

4. **Define routes**
   - Edit `routes.php` to define your API endpoints

## Project Structure

```
app/
├── Controllers/API/      # API controllers (implement endpoints)
├── Models/               # Data models (implement CRUD + custom queries)
└── Middleware/           # Request middleware

core/
├── Database.php          # Database connection & queries
├── Request.php           # HTTP request handling
├── Response.php          # HTTP response formatting
└── Router.php            # URL routing & dispatch

config/
└── app.php               # Application configuration

database/
└── schema.sql            # Database schema

public/
└── index.php             # Application entry point

routes.php                # API route definitions
bootstrap.php             # Application bootstrap
composer.json             # PHP dependencies
```

## Implementation Checklist

- [ ] Implement Core classes
- [ ] Implement API Controllers
- [ ] Implement Data Models
- [ ] Setup database
- [ ] Define all routes
- [ ] Add validation
- [ ] Add error handling
- [ ] Test endpoints
- [ ] Add authentication
- [ ] Add rate limiting
- [ ] Deploy

## Controllers to Implement

- **AuthController** - Authentication (register, login, logout)
- **CategoryController** - Category management
- **ProductController** - Product management
- **OrderController** - Order management
- **PaymentController** - Payment processing
- **ReviewController** - Product reviews

## Models to Implement

- Category, Product, Customer, Order, Payment, Review

## API Endpoints

Define your REST endpoints in `routes.php`:
- `GET /api/products` - List products
- `POST /api/products` - Create product
- `GET /api/products/{id}` - Get product
- `PUT /api/products/{id}` - Update product
- `DELETE /api/products/{id}` - Delete product

(Similar patterns for categories, orders, reviews, etc.)

---

All implementation details marked with TODO comments. Happy coding! 🚀
