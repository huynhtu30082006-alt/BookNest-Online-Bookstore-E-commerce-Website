# Setup Guide 
Explain how to install, configure, and run the application

## Requirements
- PHP 8.4+, Composer, Laravel Herd (or `php artisan serve`)
- Database: PostgreSQL (create an empty database named `booknest`)
- Git

## Install
```bash
# 0. Create an empty PostgreSQL database once:  CREATE DATABASE booknest;
cd CODE
composer install
cp .env.example .env   # Windows CMD: copy .env.example .env; then set DB_PASSWORD
php artisan key:generate
php artisan migrate:fresh --seed   # WARNING: drops every table in the database
php artisan storage:link           # required once per machine (Windows: run as administrator or enable Developer Mode)
php artisan serve                  # or open http://booknest.test with Herd
```
No npm build is needed (Bootstrap is loaded from a CDN).   

## Run the automated tests
cd CODE && php artisan test   (uses in-memory SQLite, your PostgreSQL data is not touched)

## Troubleshooting
Broken cover images, "The image failed to upload." and session-table errors: see README.md, section 3.1.
To restore the original demo data after manual testing, run `php artisan migrate:fresh --seed` again.
## Test accounts
- Member: lan@example.com / Password123
- Admin: admin@booknest.test / Password123