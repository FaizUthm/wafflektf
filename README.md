# WaffleKTF – Online Waffle Ordering System (BIW 30503)

Web ordering system for the waffle stall at Kafe Kolej Kediaman Tun Fatimah (KTF), UTHM.
Replaces the paper order slips with online ordering, order codes, and a live order board for the seller.

## Pages
| Page | File | Purpose |
|---|---|---|
| Home | `index.php` | Shop status (open/closed), how to order, best sellers (from DB) |
| Menu | `menu.php` | Menu loaded from database, category filter, add to cart |
| Cart & Order | `order.php` | Cart (+/−), pickup details, submit order → saved in DB |
| Check Order | `status.php` | Look up order by code + phone; status refreshes automatically (AJAX, `api/status.php`) |
| Seller login | `admin/login.php` | Password-protected seller area |
| Order board | `admin/index.php` | Today's orders, move status Diterima → Sedang Disediakan → Siap Diambil → Selesai, cancel, daily sales |
| Manage menu | `admin/menu.php` | Mark item sold out, change price, add item, open/close shop, opening hours |
| Change password | `admin/password.php` | Change the seller password |

Tech: PHP 8 + MySQL (PDO, prepared statements), HTML/CSS/vanilla JavaScript. No framework or build step.

## Deploy to InfinityFree (free PHP + MySQL hosting)
1. Sign up at infinityfree.com and create a hosting account (choose a free subdomain, e.g. `wafflektf.great-site.net`).
2. Control Panel → **MySQL Databases** → create a database. Note the *MySQL host name*, *database name*, *username* and *password* (vPanel shows them).
3. Control Panel → **phpMyAdmin** → select the database → **Import** `database/schema.sql`, then import `database/seed.sql`.
4. Edit `config.php`: set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` to the values from step 2. Keep `DB_DRIVER` as `mysql`.
5. Upload every file and folder (except `database/local.sqlite` if present) into `htdocs/` using the online File Manager or FileZilla.
6. Open `https://<your-subdomain>/index.php` and place a test order.
7. Go to `/admin/login.php`. Username `admin`, temporary password `WaffleKTF@2026`.
   **Change it immediately** at `/admin/password.php`, and do not put the new password in the report.
8. Confirm the menu names and prices with the client and edit them at `/admin/menu.php`.

Other options: XAMPP on a laptop for local demo (put the folder in `htdocs`, import the two SQL files in phpMyAdmin, set `DB_HOST` to `localhost`, user `root`, empty password).

## Quick local test without MySQL
```
DB_DRIVER=sqlite php -S localhost:8000
```
A SQLite database is created automatically in `database/local.sqlite`.
