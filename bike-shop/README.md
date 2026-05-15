# VeloBlack Bike Shop

A modern, fully responsive e-commerce website for a Bike Parts Shop built with PHP, MySQL, HTML5, CSS3, and Vanilla JavaScript.

## Setup Instructions

### Requirements
- PHP 7.4+ (PHP 8.x recommended)
- MySQL 5.7+ or MariaDB 10.3+
- Apache with mod_rewrite enabled (or Nginx)
- A local server like XAMPP, WAMP, or Laragon

### Installation

1. **Clone/copy** the `bike-shop` folder into your web server root (e.g., `htdocs/` for XAMPP)

2. **Create the database:**
   - Open phpMyAdmin or MySQL CLI
   - Run the SQL file: `database.sql`
   ```sql
   SOURCE /path/to/bike-shop/database.sql;
   ```

3. **Configure database connection:**
   - Edit `includes/db.php`
   - Update `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` as needed

4. **Access the site:**
   - Frontend: `http://localhost/bike-shop/`
   - Admin panel: `http://localhost/bike-shop/admin/`

### Default Admin Credentials
- Email: `admin@bikeshop.com`
- Password: `password` (change immediately after first login)

> **Note:** The seeded admin password hash in `database.sql` uses `password_hash('password', PASSWORD_DEFAULT)`. Update it via phpMyAdmin or the profile page.

## Project Structure

```
bike-shop/
â”œâ”€â”€ index.php              # Homepage
â”œâ”€â”€ login.php              # Login page
â”œâ”€â”€ register.php           # Registration page
â”œâ”€â”€ logout.php             # Logout handler
â”œâ”€â”€ products.php           # Product listing with filters
â”œâ”€â”€ product-details.php    # Single product page
â”œâ”€â”€ cart.php               # Shopping cart
â”œâ”€â”€ checkout.php           # Checkout page
â”œâ”€â”€ dashboard.php          # User dashboard
â”œâ”€â”€ database.sql           # Database schema + seed data
â”œâ”€â”€ .htaccess              # Apache config
â”‚
â”œâ”€â”€ admin/
â”‚   â”œâ”€â”€ dashboard.php      # Admin overview
â”‚   â”œâ”€â”€ products.php       # Product management (CRUD)
â”‚   â”œâ”€â”€ orders.php         # Order management
â”‚   â””â”€â”€ users.php          # User management
â”‚
â”œâ”€â”€ api/
â”‚   â”œâ”€â”€ cart.php           # Cart AJAX API
â”‚   â”œâ”€â”€ wishlist.php       # Wishlist AJAX API
â”‚   â””â”€â”€ search.php         # Live search API
â”‚
â”œâ”€â”€ assets/
â”‚   â”œâ”€â”€ css/
â”‚   â”‚   â”œâ”€â”€ style.css      # Base styles, navbar, layout
â”‚   â”‚   â”œâ”€â”€ components.css # Product cards, buttons
â”‚   â”‚   â”œâ”€â”€ components2.css# Hero, flash sale, toasts, cart sidebar
â”‚   â”‚   â””â”€â”€ pages.css      # Page-specific styles, responsive
â”‚   â”œâ”€â”€ js/
â”‚   â”‚   â””â”€â”€ main.js        # All JavaScript functionality
â”‚   â””â”€â”€ images/            # Product and hero images
â”‚
â””â”€â”€ includes/
    â”œâ”€â”€ db.php             # Database connection
    â”œâ”€â”€ auth.php           # Auth helpers, session management
    â”œâ”€â”€ header.php         # Shared header/navbar
    â”œâ”€â”€ footer.php         # Shared footer
    â””â”€â”€ product_card.php   # Reusable product card component
```

## Features

- **User Auth** â€” Register, login, logout with PHP sessions and bcrypt passwords
- **Product Catalog** â€” Browse, search, filter by category/brand/price, sort
- **Product Details** â€” Gallery, tabs (description/specs/reviews), related products
- **Shopping Cart** â€” AJAX add/update/remove, live totals, cart sidebar
- **Wishlist** â€” AJAX toggle, persisted per user
- **Checkout** â€” Shipping form, payment method selection (COD/GCash/Card)
- **User Dashboard** â€” Order history, wishlist, profile editing
- **Admin Panel** â€” Full CRUD for products, order status management, user list
- **Flash Sale** â€” Countdown timer, discounted pricing
- **Live Search** â€” Debounced AJAX search suggestions
- **Responsive** â€” Mobile-first, works on all screen sizes
- **Security** â€” CSRF tokens, prepared statements, password hashing, input sanitization

## Design

- **Theme:** Black & white minimalist
- **Font:** Poppins (Google Fonts)
- **Colors:** #000 black, #fff white, #f5f5f5 gray, #222 dark
- **Inspired by:** Shopee's shopping flow and usability