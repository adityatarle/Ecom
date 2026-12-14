# SK Ornaments — Jewelry Ecommerce

Laravel storefront for **SK Ornaments** (Jaipur Gems): catalog, cart, wishlist, checkout, bookings, and customer account.

**Author:** [Aditya Tarle](https://github.com/adityatarle)

## Stack

- PHP 8.1+ / Laravel 11
- MySQL
- Blade + Tailwind CSS 3 + Vite
- Axios (cart / wishlist AJAX)
- Razorpay (Card, UPI, Netbanking, Wallet) + Cash on Delivery

## Features

- Tailwind storefront (home, products, PDP, cart, wishlist, checkout)
- Customer profile / account dashboard
- Promo codes: `SK10`, `JAIPUR15`, `WELCOME5`
- Checkout payments: COD + Razorpay methods
- Booking confirmation with booking number (`SK-…`)
- Product stock with row-level locking (`SELECT … FOR UPDATE`) to prevent overselling
- Admin area for catalog management

## Requirements

- PHP 8.1+ with extensions used by Laravel
- Composer
- Node.js 18+
- MySQL
- XAMPP (or equivalent) optional for local Apache/MySQL

## Setup

```bash
git clone https://github.com/adityatarle/Ecom.git
cd Ecom
composer install
cp .env.example .env
php artisan key:generate
```

Configure database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sk
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations (and seed if you use seeders):

```bash
php artisan migrate
npm install
npm run build
php artisan serve
```

App URL: `http://127.0.0.1:8000`

For hot reload during UI work:

```bash
npm run dev
```

## Razorpay

Add test/live keys from the [Razorpay Dashboard](https://dashboard.razorpay.com/app/keys):

```env
RAZORPAY_KEY_ID=rzp_test_xxxxx
RAZORPAY_KEY_SECRET=xxxxx
```

Then clear config cache:

```bash
php artisan config:clear
```

Without keys, **COD still works**; online methods stay disabled on checkout.

### Payment flow

1. Customer places order at `/checkout`
2. **COD** → stock reserved, booking created, redirect to booking page
3. **Online** → stock reserved, Razorpay order created, Checkout.js opens
4. On success → signature verified, status `booked` / payment `paid`
5. On cancel/fail → order cancelled and stock restored

## Stock & concurrency

Orders decrement `products.stock` inside a DB transaction using `lockForUpdate()` so concurrent checkouts cannot oversell the same units.

## Main routes

| Route | Description |
|-------|-------------|
| `/` | Storefront home |
| `/products` | Catalog |
| `/cart` | Cart |
| `/wishlist` | Wishlist |
| `/checkout` | Checkout (auth) |
| `/orders` | Order / booking list (auth) |
| `/orders/{id}/booking` | Booking confirmation (auth) |
| `/profile` | Account dashboard (auth) |
| `/admin/...` | Admin (auth + admin role) |

## Project layout (high level)

```
app/Http/Controllers/   # Store + checkout controllers
app/Services/           # Razorpay + order checkout (locking)
app/Support/            # Product image helpers
resources/views/        # Blade storefront
database/migrations/    # Schema including stock & payment fields
```

## License

This project is private unless otherwise stated by the author.

## Contributor

- **Aditya Tarle** — [github.com/adityatarle](https://github.com/adityatarle)
