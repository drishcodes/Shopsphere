# 👗 ShopSphere — Clothing E-Commerce Marketplace

A full-stack clothing e-commerce marketplace built with **Laravel**, enabling multiple sellers to list products and buyers to browse, purchase, and manage orders through a unified platform.

---

## ✨ Features

### Authentication & Security
- Laravel Breeze/Sanctum-based authentication (login/register)
- Role-based accounts (Buyer / Seller / Admin)
- Password hashing via Laravel's built-in Bcrypt hashing
- Email verification and password reset flows

### Marketplace Functionality
- 🛍️ Multi-vendor product listings (sellers can list, edit, and manage their own products)
- 🔍 Product search, category filters, and sorting (price, popularity, newest)
- 🛒 Shopping cart and checkout flow
- 📦 Order tracking and order history for buyers
- ⭐ Product ratings and reviews
- 💳 Payment gateway integration (e.g., Stripe/Razorpay)
- 📊 Seller dashboard for managing inventory, orders, and sales

### Admin Panel
- Manage users, sellers, and product listings
- Approve/reject seller product submissions
- View platform-wide sales and order analytics
- Manage categories and site content

### Frontend
- 🎨 Blade templating with responsive, mobile-friendly UI
- 🧵 Tailwind CSS / Bootstrap for styling
- 🖼️ Product image galleries with zoom/preview
- 🔔 Flash messages and form validation feedback

### Backend
- 🐘 Laravel (PHP) MVC architecture
- 🗄️ Eloquent ORM with MySQL database
- 🛣️ RESTful route structure with resource controllers
- 🛡️ Middleware for role-based route protection
- 📝 Form request validation classes

---

## 🏗️ Project Structure

```
shopsphere/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                # Authentication controllers
│   │   │   ├── ProductController.php
│   │   │   ├── CartController.php
│   │   │   ├── OrderController.php
│   │   │   ├── SellerController.php
│   │   │   └── AdminController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/                # Form validation classes
│   ├── Models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Cart.php
│   │   └── Review.php
│   └── Providers/
│
├── database/
│   ├── migrations/                  # Schema definitions
│   └── seeders/                     # Demo data seeders
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── auth/
│   │   ├── products/
│   │   ├── cart/
│   │   ├── orders/
│   │   ├── seller/
│   │   └── admin/
│   ├── css/
│   └── js/
│
├── routes/
│   ├── web.php
│   └── api.php
│
├── public/
├── .env.example
└── composer.json
```

---

## 🚀 Setup & Installation

### Prerequisites
- PHP 8.1+
- Composer
- MySQL
- Node.js & npm (for compiling frontend assets)

### 1. Clone and install dependencies

```bash
git clone https://github.com/drishcodes/shopsphere.git
cd shopsphere

composer install
npm install
```

### 2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_NAME=ShopSphere
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shopsphere
DB_USERNAME=root
DB_PASSWORD=

PAYMENT_GATEWAY_KEY=your_key_here
```

### 3. Run migrations and seed demo data

```bash
php artisan migrate --seed
```

### 4. Build frontend assets

```bash
npm run dev
```

### 5. Start the development server

```bash
php artisan serve
```

Open http://localhost:8000

---

## 🔑 Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@shopsphere.com | admin123 |
| Seller | seller@shopsphere.com | seller123 |
| Buyer | buyer@shopsphere.com | buyer123 |

---

## 📡 Key Routes

### Auth
| Method | Route | Description |
|--------|-------|-------------|
| GET/POST | /register | Buyer/seller registration |
| GET/POST | /login | Login |
| POST | /logout | Logout |

### Products & Marketplace
| Method | Route | Description | Access |
|--------|-------|-------------|--------|
| GET | /products | Browse/search products | Public |
| GET | /products/{id} | Product detail page | Public |
| GET/POST | /seller/products | Create/manage listings | Seller |
| PUT | /seller/products/{id} | Update listing | Seller |
| DELETE | /seller/products/{id} | Remove listing | Seller |

### Cart & Orders
| Method | Route | Description | Access |
|--------|-------|-------------|--------|
| POST | /cart/add | Add item to cart | Buyer |
| GET | /cart | View cart | Buyer |
| POST | /checkout | Place order | Buyer |
| GET | /orders | Order history | Buyer |
| GET | /seller/orders | View incoming orders | Seller |

### Admin
| Method | Route | Description |
|--------|-------|-------------|
| GET | /admin/users | Manage users |
| GET | /admin/products | Approve/reject listings |
| GET | /admin/analytics | Platform sales analytics |

---

## 🎨 Design System

- **Framework**: Blade templates + Tailwind CSS / Bootstrap
- **Theme**: Clean, product-forward layout suited to clothing/fashion retail
- **Aesthetic**: Card-based product grids, large imagery, minimal chrome

---

## 🧪 Tech Stack

**Backend:** Laravel (PHP), MySQL, Eloquent ORM
**Frontend:** Blade, Tailwind CSS / Bootstrap, JavaScript
**Other:** Composer, Laravel Breeze/Sanctum (auth), Payment gateway integration

---

## 📋 Roadmap / Future Enhancements

- [ ] Wishlist functionality
- [ ] Real-time order status notifications
- [ ] Seller payout/settlement dashboard
- [ ] Coupon and discount code system
- [ ] Product recommendation engine
