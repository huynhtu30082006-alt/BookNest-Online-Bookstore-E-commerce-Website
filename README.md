# BookNest – Online Bookstore E-commerce Website

BookNest is a web-based online bookstore for students and young professionals. Visitors can browse and buy printed
books **as a guest**, or **register to get lower member prices**, a welcome voucher and order tracking.
Administrators manage books, categories, orders, coupons and customers, and read sales reports.

- **Course:** Web Programming – Web E-commerce Project
- **Team:** WEB_2627302_01 · University of Transport Ho Chi Minh City (UTH)
- **Repository:** <https://github.com/huynhtu30082006-alt/BookNest-Online-Bookstore-E-commerce-Website>
- **Demo video:** the YouTube link is in [`VIDEO/DEMO_LINK.txt`](VIDEO/DEMO_LINK.txt)

## Features

| Area | What it offers |
|---|---|
| Storefront | Home page with best-selling books, search by title or author, category filter, sorting, pagination, book detail page, guest price and member price |
| Customer | Register / log in / profile, AJAX shopping cart, member-only coupons, guest and member checkout, simulated payment (COD, card, e-wallet), order confirmation, order history, guest order tracking, cancelling a Pending order |
| Administrator | Dashboard, category / book / coupon management, order and payment status management, customer list with lock / unlock account, revenue report and best-selling books report |

**Key business rules:** members pay the member price and guests the guest price · a coupon is for members only and can be
used once per member (cancelling the order releases it) · stock is checked at every step and restored when an order is
cancelled · the delivery fee is a fixed 30.000 ₫ · the order total is `subtotal − discount + delivery fee`.

## Technology

PHP 8.4+ and **Laravel 13** · **PostgreSQL** · Blade templates · Bootstrap 5 (storefront) and Tailwind CSS (admin pages),
both loaded from a CDN · JavaScript `fetch` (AJAX) · PHPUnit 12 · Laravel Herd, Git and GitHub.

## Quick start

Detailed installation, troubleshooting and a short user guide: [`DOCUMENTATION/SETUP.md`](DOCUMENTATION/SETUP.md).

```bash
# Create an empty PostgreSQL database named "booknest" first
cd CODE
composer install
cp .env.example .env              # Windows CMD: copy .env.example .env  (then set DB_PASSWORD)
php artisan key:generate
php artisan migrate:fresh --seed  # WARNING: drops every table in the database
php artisan storage:link          # required once per machine
php artisan serve                 # http://127.0.0.1:8000  (Herd: http://booknest.test)
```

### Demo accounts and coupons (created by the seeders)

| Item | Value |
|---|---|
| Member | `lan@example.com` / `Password123` |
| Administrator | `admin@booknest.test` / `Password123` (admin area: `/admin/dashboard`) |
| Coupon `WELCOME25` | −25.000 ₫ for orders from 200.000 ₫ (members only, one use per member) |
| Coupon `BOOK50` | −50.000 ₫ for orders from 500.000 ₫ (members only) |
| Coupon `EXPIRED10` | inactive, shows the "no longer active" message |

## Automated tests

```bash
cd CODE
php artisan test
```

The tests use an in-memory SQLite database (see `CODE/phpunit.xml`), so your PostgreSQL data is never touched.

## Repository structure

```
BookNest/
├── CODE/            Laravel application (app, routes, resources, database/migrations and seeders, tests)
├── DATABASE/        schema.sql, sample-database-data.sql, ERD (BookNest_ERD_H6.png / .drawio)
├── DATA/            sample-data/  (CSV files with the demo records)
├── DOCUMENTATION/   SETUP.md, STUDENT_INFO.md, TEST_CASES.xlsx, FINAL_REPORT.pdf, CUSTOMER_FLOW.md
├── VIDEO/           DEMO_LINK.txt
└── README.md
```

| Document | Content |
|---|---|
| [`SETUP.md`](DOCUMENTATION/SETUP.md) | Installation, configuration, user guide, troubleshooting |
| [`STUDENT_INFO.md`](DOCUMENTATION/STUDENT_INFO.md) | Team and student information |
| `TEST_CASES.xlsx` | Test case workbook with results and proof screenshots |
| `FINAL_REPORT.pdf` | Final project report |
| [`CUSTOMER_FLOW.md`](DOCUMENTATION/CUSTOMER_FLOW.md) | Notes on the customer flow |

## Team

| Member | Student ID | Main responsibility |
|---|---|---|
| Huynh Thanh Tu | 054206000112 | Customer flow and business logic, Git coordination |
| Truong Ho Anh Thu | 056306012648 | Database and administrator area, report writing |
| Tran Van Linh | 068206000050 | UI, product browsing, responsive layout, AJAX |
