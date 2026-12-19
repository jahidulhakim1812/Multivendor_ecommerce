# MultiShop — Multi-Vendor E-Commerce (PHP + MySQL)

One **Super Admin** controls the whole marketplace. Every **Vendor** gets a separate panel, a separate login and a
separate profit & loss. Sellers can only join after the Super Admin approves them and sends a confirmation email.

## 1. Install (5 minutes, XAMPP / any PHP host)

Requirements: PHP 7.4+ (8.x recommended) with `pdo_mysql`, `mbstring`, `fileinfo`; MySQL 5.7+ / MariaDB 10.3+.

1. Copy the `multishop` folder into `htdocs` (XAMPP) or your web root. The folder name does not matter, the URL path is detected automatically.
2. Start Apache + MySQL, open **http://localhost/multishop/install/**
3. Fill the form (database is created for you; XAMPP default user `root`, empty password), choose the super admin e-mail/password, keep **Install demo data** ticked for a first look.
4. Done. **Delete the `install/` folder** afterwards.

For an existing installation, apply the SQL file in `database/migrations/20261219_add_user_profile_image.sql` once before using profile-photo uploads. Fresh installs apply it automatically.

| Area | URL |
|---|---|
| Shop | `/` |
| Super Admin | `/admin/login.php` |
| Vendor panel | `/vendor/login.php` |
| Become a seller | `/become-seller.php` |

Demo logins (only if demo data was installed): vendors `techworld@demo.test`, `fashionhub@demo.test`, `homeliving@demo.test`,
`gadgetpoint@demo.test`, `beautymart@demo.test` — password `Vendor@123`; customer `customer1@demo.test` — `Customer@123`.
Change or delete these before going live. A demo seller application (Reza Electronics) is waiting for approval so you can try the flow.

## 2. How seller onboarding works

1. Visitor submits **Request to Join** (business info + NID front/back, optional trade licence). Documents are stored in `storage/private/` and only the Super Admin can open them.
2. Super Admin → **Seller applications** → review → **Approve & email vendor** (set the commission rate) or **Reject** (with reason, e-mailed).
3. On approval the vendor account + store are created and a **confirmation e-mail** with a 72-hour "set your password" link is sent.
4. The vendor sets a password, signs in at `/vendor/login.php` and starts adding products. Until approved they cannot sign in.

> **E-mail on localhost:** PHP `mail()` normally does not deliver on XAMPP. Open **Admin → Settings → Email (SMTP)**, enter your SMTP
> details (Gmail: `smtp.gmail.com`, 587, TLS, *app password*) and press *Send test email*. If an email cannot be sent, the admin screen
> shows the password-setup link so you can pass it to the vendor manually. Every email is stored in **Admin → Email log**.

## 3. Money model (profit / loss per vendor)

* Each order is split per vendor. The vendor's commission % is stored on every order line at the time of sale.
* Revenue is counted when an item is **Delivered**. For each vendor:
  `Net profit/loss = Revenue − product cost − marketplace commission − vendor expenses` (negative = loss, shown in red).
* Vendors enter their **cost price** per product (private) and record **expenses** (ads, rent, packaging…).
* **Payout balance** = earnings of delivered items (revenue − commission) − payouts already paid/requested. Vendors request payouts; the admin marks them paid (e-mail sent).
* Coupon discounts are funded by the marketplace: vendors still earn their full share; platform earnings = commission − coupon discounts.
* Super Admin → **Profit & loss** shows platform earnings and every vendor's P&L for any date range (CSV export + print).

## 4. What the Super Admin controls

Seller applications • vendors (commission, suspend, verified/featured badge, resend confirmation) • product approval/reject, featured, flash-sale flags •
categories (with sub-categories, icons, colours) • brands • orders (every item's status, payment status, cancel) • customers (suspend) •
reviews • coupons • vendor payouts • banners & hero slider • CMS pages • newsletter list • email log • settings (name, commission, shipping,
payment methods, flash-sale end time, SMTP, social links, product-approval switch, close seller registration).

## 5. Vendor panel

Dashboard (sales, profit, charts) • products (images, sale price, cost price, live margin, draft/publish) • orders (confirm → ship with courier/tracking → deliver, cancel) •
profit & loss (by day and by product, CSV) • expenses • payout requests • reviews • store profile (logo, banner, payout account).

## 6. Security notes

* PDO prepared statements everywhere, CSRF token on every POST, `password_hash`, login throttling, session regeneration, separate admin/vendor/customer sessions.
* Uploaded images are re-validated (real image check, random file names) and `uploads/` blocks script execution (Apache `.htaccess`).
* `config/`, `includes/`, `database/`, `storage/` are blocked by `.htaccess` on Apache. **On nginx** add equivalent `deny all` rules for those folders.
* Set `APP_DEBUG` only on a development machine. Use HTTPS in production.

## 7. Folder map

```
admin/     super admin panel            vendor/    vendor panel          customer/  customer account
includes/  core PHP (db, auth, orders, finance, mailer, ui)               install/    web installer + demo seeder
assets/    css, js, bundled Bootstrap / Icons / Chart.js (works offline)   database/  schema.sql
uploads/   public images               storage/private/  seller documents
```
