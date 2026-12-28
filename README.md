# SK Ornaments · Jewellery storefront

**Laravel 11 · MySQL · Blade · Tailwind CSS · Axios · Razorpay**

Customers browse jewellery, save items to a wishlist and complete a booking using cash on delivery or online payment. The storefront tracks stock through checkout, including the case where payment is cancelled after an item has been reserved.

## Checkout and inventory

~~~mermaid
flowchart TD
  A[Authenticated checkout] --> B[Lock product rows and check stock]
  B --> C{Stock available?}
  C -->|No| D[Reject checkout]
  C -->|Yes| E[Reserve stock]
  E --> F{Payment method}
  F -->|Cash on delivery| G[Confirm booking]
  F -->|Online| H[Razorpay checkout]
  H -->|Verified payment| G
  H -->|Cancelled or failed| I[Cancel and restore stock]
~~~

[Checkout services](app/Services) handle the stock and payment workflow. [Web routes](routes/web.php) connect the catalogue, cart, wishlist and customer account to the [controllers](app/Http/Controllers).

## Storefront features

Customers can review bookings in their account and use promotional codes such as SK10, JAIPUR15 and WELCOME5. Administrators manage the catalogue separately.

## Requirements

- PHP 8.2+ with extensions used by Laravel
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
DB_USERNAME=your_local_user
DB_PASSWORD=your_local_password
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

For local testing, use test keys from the [Razorpay Dashboard](https://dashboard.razorpay.com/app/keys):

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

## Manual checkout checks

Use sample products and Razorpay test mode. These are expected outcomes to verify locally.

| Scenario | Expected result |
| --- | --- |
| Cash on delivery without gateway keys | A booking is created without opening Razorpay. |
| Two buyers request the last unit | Only one checkout can reserve it. |
| Online payment is cancelled | The order is cancelled and the reserved quantity returns to stock. |
| Online payment succeeds | The booking is confirmed after signature verification. |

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
