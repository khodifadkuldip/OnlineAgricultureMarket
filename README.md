# AgriMarket 🌾

An online e-commerce marketplace for agricultural produce that connects **farmers directly to consumers**, cutting out middlemen to give farmers better income, reduce wastage, and deliver fresher produce to customers.

> **Status:** Active development (2024 project) — built for local development with XAMPP.

---

## Table of Contents

- [Description](#description)
- [Features](#features)
- [Goals](#goals)
- [Technologies](#technologies)
- [Project Structure](#project-structure)
- [Installation & Setup](#installation--setup)
- [Database](#database)
- [Usage](#usage)
- [Admin Panel](#admin-panel)
- [Security Notes](#security-notes)
- [Roadmap](#roadmap)
- [License](#license)

---

## Description

AgriMarket is a full-stack PHP e-commerce web application designed for the agricultural sector. Farmers and vendors can list their produce (vegetables, fruits, grains, and more) on a single platform, while customers can browse categories, search products, add them to a cart, and place orders online — all without intermediaries.

The system consists of:

- A **public storefront** for customers (browsing, cart, checkout, orders).
- An **admin dashboard** for managing products, categories, orders, users, and customer messages.

---

## Features

### 🛒 Customer / Storefront
- Browse products by **category**
- **Search** products by name or description
- Detailed **product pages** with images and descriptions
- **Shopping cart** — add, update quantity, and remove items
- **Checkout** with guest or registered flow
- **User registration & login**
- **User profile** management with password change
- **Order history** with per-order detail pages
- Download orders as **PDF** invoices
- **Forgot password** recovery via email (SMTP / PHPMailer)
- **Contact form** for customer support
- **Newsletter subscription**
- Responsive, theme-based UI with sliders and product galleries

### 🛠️ Admin Panel (`/admin`)
- Secure **admin login**
- Dashboard with live **statistics** (products, categories, orders, contacts, subscribers)
- **Category management** — add / edit / delete
- **Product management** — add / edit / delete with image upload
- **Order management** — view orders and order details, statuses
- **User management**
- View **contact messages**
- Manage **subscribers**

---

## Goals

1. **Empower farmers** — sell produce directly online for improved income.
2. **Remove intermediaries** — bypass middlemen and their margins.
3. **Reduce wastage** — faster route from farm to consumer.
4. **Deliver fresher produce** — shorter supply chain, better quality.
5. **Provide a complete e-commerce experience** — browsing, ordering, payment-adjacent workflow, and order tracking.
6. **Scalable admin tooling** — easy catalog and order management for operators.

---

## Technologies

### Backend
- **PHP 7.x / 8.x** (procedural, `mysqli` driver)
- **MySQL** database (`ecom`)
- **PHPMailer** for transactional email (SMTP)
- **mPDF** for PDF invoice generation

### Frontend
- **HTML5**, **CSS3**, **JavaScript**
- **jQuery** + AJAX for dynamic interactions (cart, forms, login)
- **Bootstrap**
- **Owl Carousel**, **Slick slider**, and other jQuery plugins
- **Font Awesome** / **Simple Line Icons** icons

### Tooling / Environment
- **XAMPP** (Apache + MySQL + PHP) — local development stack
- **Composer** (for the `vendor/` dependencies such as mPDF)

---

## Project Structure

```
agrimarket/
├── admin/                  # Admin panel
│   ├── assets/             # Admin CSS/JS/images
│   ├── html/               # Static HTML templates
│   ├── images/             # Admin images
│   ├── connection.inc.php  # DB config (admin)
│   ├── functions.inc.php   # Helper functions (admin)
│   ├── index.php           # Dashboard
│   ├── categories.php      # Category list
│   ├── manage_categories.php
│   ├── product.php         # Product list
│   ├── manage_product.php  # Add/edit/delete products
│   ├── order_master.php    # Orders
│   ├── order_master_detail.php
│   ├── users.php
│   ├── contact_us.php
│   ├── subscribe.php
│   └── login.php / logout.php
│
├── css/  fonts/  images/  js/   # Storefront theme assets
├── media/product/          # Uploaded product images
├── DATA/                   # Data/notebook scratch files
├── smtp/                   # PHPMailer library
├── vendor/                 # Composer dependencies (mPDF etc.)
│
├── index.php               # Home page
├── categories.php          # Browse by category
├── product.php             # Product detail
├── search.php              # Search results
├── cart.php                # Shopping cart
├── checkout.php            # Checkout
├── my_order.php            # Order history
├── my_order_details.php    # Order detail
├── order_pdf.php           # PDF invoice
├── login.php / logout.php  # Customer auth
├── register_submit.php     # Registration
├── profile.php             # Profile / password
├── forgot_password.php / forgot_password_submit.php
├── contact.php / send_message.php
├── send_subscribe.php      # Newsletter
├── top.php / footer.php    # Shared layout
├── connection.inc.php      # DB config (storefront)
├── functions.inc.php       # Helper functions
└── ecom.sql                # Database dump
```

---

## Installation & Setup

### Prerequisites
- **XAMPP** (Apache, MySQL/MariaDB, PHP) — or any Apache + MySQL + PHP stack
- **Composer** (only needed if re-installing `vendor/`)

### Steps

1. **Clone / copy** the project into your web root:
   ```
   C:\xampp\htdocs\project2024\agrimarket
   ```

2. **Start Apache and MySQL** from the XAMPP Control Panel.

3. **Create the database**
   - Open **phpMyAdmin** → `http://localhost/phpmyadmin`
   - Create a database named `ecom` (utf8mb4).
   - Import `ecom.sql` into the `ecom` database.

4. **Configure the database connection**
   - Edit `connection.inc.php` (root) and `admin/connection.inc.php`:
     ```php
     $con = mysqli_connect("localhost", "root", "", "ecom");
     ```
   - Adjust host / user / password if your MySQL setup differs.

5. **Verify install**
   - Storefront → `http://localhost/project2024/agrimarket/`
   - Admin panel → `http://localhost/project2024/agrimarket/admin/`

> **Note:** The project is configured for the `/project2024/agrimarket/` base path (see `SERVER_PATH` / `SITE_PATH` constants). Adjust these if you place the project elsewhere.

---

## Database

The schema is provided in **`ecom.sql`**. Main tables:

| Table              | Purpose                                  |
|--------------------|------------------------------------------|
| `admin_users`      | Admin login credentials                  |
| `categories`       | Product categories                       |
| `product`          | Product listings & images                |
| `users`            | Registered customers                     |
| `order`            | Order master records                     |
| `order_detail`     | Line items per order                     |
| `order_status`     | Order status reference                   |
| `contact_us`       | Customer messages                        |
| `subscribe`        | Newsletter subscribers                   |

---

## Usage

### Storefront
1. Open `index.php` to browse featured products.
2. Use **Categories** or the **search bar** to find products.
3. Click **Add to Cart**, then go to the **Cart** to review items.
4. Proceed to **Checkout** (log in or register).
5. Track orders under **My Orders** and download PDF invoices.

### Admin
1. Visit `/admin/` and log in.
2. Manage categories and products from the respective pages.
3. Process orders from **Order Master**.
4. Review contact messages and subscribers.

---

## Security Notes

> ⚠️ **Important**

- **`ecom.sql`**, **`connection.inc.php`**, and the SMTP credentials inside `forgot_password_submit.php` are currently tracked in the repository history. These contain real credentials and a full database dump.
- Remove them from Git tracking as soon as possible:
  ```bash
  git rm --cached ecom.sql connection.inc.php admin/connection.inc.php forgot_password_submit.php
  git commit -m "Remove sensitive files from tracking"
  ```
- The project currently **stores passwords in plain text** and builds SQL queries with string interpolation. Use **password hashing** (`password_hash` / `password_verify`) and **prepared statements** before deploying publicly.
- A `.gitignore` is in place to prevent future accidental commits of database files, uploads, environment configs, and OS/editor artifacts.

---

## Roadmap

- [ ] Password hashing & secure auth flows
- [ ] Prepared statements / PDO migration
- [ ] Online payment gateway integration
- [ ] Order status email notifications
- [ ] Product ratings & reviews
- [ ] Multi-language support
- [ ] Mobile-optimized admin dashboard

---

## License

This project is a student/academic project and is provided as-is. No warranty is expressed or implied.
