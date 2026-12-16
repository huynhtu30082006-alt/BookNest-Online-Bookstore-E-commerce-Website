# Setup Guide

How to install, configure and run BookNest, followed by a short user guide.

## 1. Requirements

- PHP **8.4 or newer** with these extensions enabled: `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `xml`, `ctype`, `tokenizer`
- Composer
- PostgreSQL (tested on 16 and 18) with an **empty database named `booknest`**
- Git
- Laravel Herd (optional, it provides PHP and Composer) or just `php artisan serve`
- Internet access in the browser (Bootstrap and Tailwind CSS are loaded from a CDN, so no `npm install` or `npm run build` is needed)

## 2. Install

```bash
# 0. Get the code
git clone https://github.com/huynhtu30082006-alt/BookNest-Online-Bookstore-E-commerce-Website.git
cd BookNest-Online-Bookstore-E-commerce-Website

# 1. Create the database once (psql or pgAdmin):  CREATE DATABASE booknest;

# 2. Install dependencies and configure
cd CODE
composer install
cp .env.example .env              # Windows CMD: copy .env.example .env
php artisan key:generate
```

Open `CODE/.env` and set your PostgreSQL password (and the user name if it is not `postgres`):

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=booknest
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

`.env` contains personal passwords and is never committed. Sessions are stored in the database, so run the migrations
before opening the site.

```bash
# 3. Create the tables and the demo data  (WARNING: drops every table in the database)
php artisan migrate:fresh --seed

# 4. Link the image folder (REQUIRED, once per machine)
php artisan storage:link
```

> **Step 4 is required.** Book covers uploaded in the admin area are saved in `storage/app/public` and served through
> the link `public/storage`. Without it every uploaded cover appears as a broken image.
> On **Windows**, open the terminal with **Run as administrator** or turn on **Developer Mode**
> (Settings → System → For developers). If the link exists but is broken, run `php artisan storage:link --force`.

## 3. Run

```bash
php artisan serve        # http://127.0.0.1:8000
```

With Laravel Herd the site is available at `http://booknest.test`.

Optional settings in `.env`:

| Variable | Default | Meaning |
|---|---|---|
| `BOOKNEST_DELIVERY_FEE` | `30000` | Delivery fee in VND for every non-empty order |
| `APP_TIMEZONE` | `Asia/Ho_Chi_Minh` | Time zone used for order dates and reports |

### Alternative: import the SQL scripts instead of the migrations

The folder `DATABASE/` contains a PostgreSQL dump. Use it **instead of** step 3, on an empty database:

```bash
psql -U postgres -d booknest -f DATABASE/schema.sql
psql -U postgres -d booknest -f DATABASE/sample-database-data.sql
```

If `psql` reports an error on a line starting with `\restrict`, delete that line (and the `\unrestrict` line at the end of
the file). The recommended way is still `php artisan migrate:fresh --seed`.

## 4. Test accounts and demo data

| Item | Value |
|---|---|
| Member | `lan@example.com` / `Password123` |
| Administrator | `admin@booknest.test` / `Password123` |
| Coupon `WELCOME25` | −25.000 ₫, minimum order 200.000 ₫, members only, one use per member (a cancelled order releases it) |
| Coupon `BOOK50` | −50.000 ₫, minimum order 500.000 ₫, members only |
| Coupon `EXPIRED10` | inactive |
| Books | 12 books in 4 categories, each with a guest price and a lower member price. *Minna no Nihongo – Sơ cấp 1* has stock 0 (out-of-stock demo) |

To restore the original demo data after manual testing, run `php artisan migrate:fresh --seed` again.

## 5. User guide

**Guest (no account needed)**
1. Open the home page, search by title or author, filter by category or sort the list.
2. Open a book and click **Add to cart** (guest prices are used).
3. Open the cart, change the quantity or remove items, then **Proceed to checkout**.
4. Enter name, email, phone, address (at least 10 characters) and choose a payment method, then place the order.
5. Use **Track an order** in the footer (order reference such as `BN-000012` + email) to see the status later.

**Member**
1. **Register** (name, email, Vietnamese phone, password with letters and numbers). A welcome voucher `WELCOME25` is shown and member prices are applied.
2. In the cart, enter a coupon code and click **Apply** (coupons are for members only; the guest cart only shows an invitation to register).
3. Check out (the form is pre-filled from the profile). **My orders** lists all orders; a **Pending** order can be cancelled.

**Administrator** (log in with the admin account, then open the account menu → *Admin dashboard*, or go to `/admin/dashboard`)
- **Categories, Products, Coupons:** create, edit, activate or deactivate. A book that already appears in an order cannot be deleted; it is set to inactive instead. A cover image must be JPG, PNG or WebP and at most 2 MB.
- **Orders:** view the details and update the order status (Pending → Confirmed → Shipping → Completed, or Cancelled; cancelling restores the stock) and the payment status.
- **Customers:** search customers, view their order history, lock or unlock an account (a locked account cannot log in).
- **Reports:** *Revenue report* and *Best-selling books* for a selected date range (the end date must not be before the start date).

## 6. Run the automated tests

```bash
cd CODE
php artisan test
```

The tests use an in-memory SQLite database (see `phpunit.xml`); your PostgreSQL data is not touched.

## 7. Troubleshooting

| Problem | Cause | Fix |
|---|---|---|
| Uploaded book cover shows a broken image (the product is created, `/storage/products/...` returns 404) | The `public/storage` link is missing | Run `php artisan storage:link` from `CODE` (Windows: as administrator or with Developer Mode). If the link is broken, use `--force` |
| Creating a product shows **"The image failed to upload."** or the page shows **419 Page Expired** after choosing a large image | PHP limits (`upload_max_filesize`, `post_max_size`) or an unwritable temporary upload folder | See *Upload problems* below |
| Error that the image must be an image or a file of type jpg, jpeg, png, webp | The `fileinfo` extension is disabled, or the file is not a real JPG/PNG/WebP | Enable `extension=fileinfo` in `php.ini` and use a real image file |
| Database error about the `sessions` table | Migrations were not run (sessions are stored in the database) | Run `php artisan migrate:fresh --seed`, then open the site |
| `could not find driver` | The PHP extension `pdo_pgsql` is disabled | Enable `extension=pdo_pgsql` and `extension=pgsql` in `php.ini`, then restart |
| Order dates show the wrong hour | Old orders were saved in UTC, or the time zone setting is not applied | Run `php artisan config:clear`; recreate the data with `php artisan migrate:fresh --seed` |
| Changes to `.env` or `php.ini` have no effect | The server still runs with the old settings | Stop `php artisan serve` (Ctrl+C) and start it again, or restart Herd |

### Upload problems (Windows)

1. Create a writable folder, for example `C:\php_tmp`.
2. Run `php --ini` and open the file shown at **Loaded Configuration File** (with Herd it is inside `...\.config\herd\bin\php8x\`).
3. Set these lines (remove a leading `;` if present):
   ```ini
   upload_tmp_dir = "C:\php_tmp"
   upload_max_filesize = 10M
   post_max_size = 12M
   ```
4. Restart the server and try again. Cover images are still limited to 2 MB by the application.
