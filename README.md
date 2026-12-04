# Karcher Catalog & Storefront

A Laravel 13 + Filament 5 application for managing a Karcher product catalog and serving the public storefront.

## What is included

- **Catalog admin** (`/catalog`): products, brands, categories, units, and CSV/XLSX catalog import.
- **Storefront** (`/`): home, product listing/detail, category pages, search, and a session-based cart.

There is no checkout. The cart is session-only and no orders are created.

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
createdb karcher
php artisan migrate --seed
npm run build
```

The default seeder creates a demo admin user (`test@example.com`) and a Karcher-specific demo catalog.
No product images are seeded, so the storefront shows placeholders until images are uploaded.

## Local URL

Herd serves the project at <http://karcher.test>.

## Testing

```bash
php -n -d memory_limit=1G vendor/bin/pest --compact
```

## Formatting

```bash
vendor/bin/pint --dirty
```
