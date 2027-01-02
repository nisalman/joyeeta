# Joyeeta POS

Point of sale and payout system for the Joyeeta Foundation, which supports women entrepreneurs in Bangladesh. Operators record card sales for the stores at each location, and the foundation pays the stores out in batches after deducting the ekShop commission.

![Dashboard](docs/screenshots/dashboard.png)

## Features

- **Sales:** card sales with customer lookup by mobile number, automatic card charge and a printable invoice
- **Transactions:** search by ID, invoice, customer or mobile, and filter by store, status and date
- **Payouts:** group the unpaid sales of a store into a batch, then confirm the payment with an optional proof image
- **Commission report:** ekShop commission for every batch that was paid out
- **Dashboard:** daily sales, top stores and the amount waiting for payout, for 7, 30 or 90 days
- **Management:** locations, stores, users, card charges and the commission rate
- **Interface:** works on phones, with light and dark mode

## How it works

1. An operator records a sale and prints the invoice.
2. A super admin picks a store and puts its unpaid sales in a batch.
3. The super admin confirms the payout. The commission is deducted and the sales are marked as disbursed.

Each card has a charge in percent, carried by either the customer or the shop. For a sale of ৳1,000 with a 1.5% charge:

| Charge carried by | Customer pays | Counted for the store |
|---|---|---|
| Customer | ৳1,015 | ৳1,015 |
| Shop owner | ৳1,000 | ৳985 |

The commission is taken from the batch total, which is the sum of the last column.

A sale can be cancelled until it is paid out. Cancelling it also removes it from its batch.

## Roles

| | Super Admin | Admin | Operator |
|---|:---:|:---:|:---:|
| Dashboard, sales and transactions | All locations | Own location | Own location |
| Stores | All locations | Own location | No |
| Batches, payouts and commission report | Yes | No | No |
| Locations, users, card charges and rates | Yes | No | No |

Admins and operators are assigned to a location on its edit page.

## Screenshots

| New sale | Invoice |
|---|---|
| ![New sale form](docs/screenshots/new-sale.png) | ![Invoice](docs/screenshots/invoice.png) |

| Transactions | Create batch |
|---|---|
| ![Transaction list](docs/screenshots/transactions.png) | ![Selecting sales for a batch](docs/screenshots/create-batch.png) |

| Confirm payout | Dark mode |
|---|---|
| ![Payout confirmation](docs/screenshots/confirm-payout.png) | ![Dashboard in dark mode](docs/screenshots/dashboard-dark.png) |

<p>
  <img src="docs/screenshots/mobile-dashboard.png" width="260" alt="Dashboard on a phone">
  <img src="docs/screenshots/mobile-new-sale.png" width="260" alt="New sale form on a phone">
</p>

All screenshots show demo data.

## Built with

- PHP 8.4 and Laravel 13
- MySQL
- Blade, Bootstrap 5.3, jQuery and DataTables

CSS, JavaScript and fonts are served from `public/theme`, so there is no Node build step.

## Installation

You need PHP 8.4 or newer with the `pdo_mysql` extension, Composer and MySQL.

```bash
git clone https://github.com/nisalman/joyeeta.git
cd joyeeta
composer install
cp .env.example .env
php artisan key:generate
```

Create an empty database and set `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env`. Then create the tables with demo data and start the server:

```bash
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000 and sign in with a demo account. The password is `123456` for all of them.

| Role | Email |
|---|---|
| Super Admin | `admin@admin.com` |
| Admin | `ladmin@gmail.com` |
| Operator | `operator@ekshop.com` |

These accounts are for local development only. The seeder refuses to run when `APP_ENV` is `production`.

### With Docker

```bash
docker compose up --build
```

This starts the app and MySQL, creates the tables and adds the demo data. Open http://localhost:8000 and sign in with a demo account from the table above. Set `JOYEETA_PORT` to use another port. `docker compose down -v` removes the containers and the data.

## Tests

```bash
php artisan test
```

The tests use an in-memory SQLite database and need the `pdo_sqlite` extension. They do not touch the database in `.env`.

## Deployment

Back up the database before updating an existing installation, then run:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
```

- Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`.
- Point the web server at the `public` folder.
- Make `storage`, `bootstrap/cache` and `public/uploads` writable. Payment proofs are stored in `public/uploads`.

## Project structure

| Path | Contents |
|---|---|
| `app/Http/Controllers` | One controller per section |
| `app/Concerns/BelongsToLocation.php` | Limits stores and transactions to the locations of the user |
| `app/Card.php` | Card charge calculation |
| `app/Http/Controllers/DisbursementController.php` | Batches, commission and payouts |
| `resources/views` | Blade views, with shared parts in `components` |
| `public/theme` | Theme CSS, JavaScript, fonts and libraries |
| `tests/Feature` | Tests for access, sales, payouts and management |
