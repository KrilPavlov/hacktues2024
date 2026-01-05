# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

MaxAuto24 is a Laravel 8 + Vue.js 2 e-commerce platform for automotive parts with both B2B and B2C sales channels.

## Tech Stack

- **Backend**: Laravel 8.40, PHP ^7.3|^8.0, MySQL
- **Frontend**: Vue.js 2.6.14, Vuex 3.6.2, Bootstrap 3.4.1, SASS/SCSS
- **Build**: Laravel Mix 6.0.49
- **Key packages**: barryvdh/laravel-dompdf, bumbummen99/shoppingcart, maatwebsite/excel, yajra/laravel-datatables-oracle, spatie/laravel-sitemap

## Build Commands

```bash
# Frontend
npm run dev          # Development build
npm run watch        # Watch for changes
npm run prod         # Production build (minified, versioned)

# Backend
php artisan serve              # Dev server
php artisan migrate            # Run migrations
php artisan tinker             # Interactive shell
php artisan schedule:list      # View scheduled tasks
php artisan queue:work         # Process jobs

# Testing
./vendor/bin/phpunit           # All tests
./vendor/bin/phpunit tests/Unit      # Unit only
./vendor/bin/phpunit tests/Feature   # Feature only

# Production cache
php artisan config:cache && php artisan view:clear
```

## Architecture

### Multi-Channel System
- **B2C**: Standard e-commerce checkout at `/checkout`
- **B2B**: Wholesale ordering at `/b2b` with dedicated auth (`B2bAuthMiddleware`)
- Separate controllers, middleware, and checkout flows for each channel

### Directory Structure
- `app/Console/Commands/` - 30+ artisan commands for exports, imports, syncs
- `app/Http/Controllers/` - Organized by: Admin/, Api/, Auth/, B2B/, Data/
- `app/Models/` - 71 Eloquent models
- `app/Jobs/` - Async jobs for heavy operations (imports, exports)
- `app/Services/` - Business logic services (see Key Services below)
- `app/Libraries/` - External API integrations (Borica, Econt, Speedy, TBI)
- `app/helpers.php` - Global helper functions (autoloaded via composer)

### External Integrations
- **Borica** - Payment processing
- **Econt/Speedy** - Shipping/logistics
- **TBI** - Leasing calculations
- **Gensoft** - Product data sync
- **Emag** - Marketplace integration
- **Linsonmoto** - Product feed import
- **Klaviyo** - Email marketing

### Key Services
- `ItemService` - Product data operations
- `OrderService` / `B2bOrderService` - Order processing for B2C/B2B
- `ProductImportService` - Bulk product imports
- `SeoService` - Meta tags, SEO data
- `SpeedyCalculationService` - Speedy courier pricing
- `KlaviyoService` - Email marketing integration
- `PaginationService` - Custom pagination

### Admin Middleware Roles
Route middleware defined in `app/Http/Kernel.php`:
- `admin` - Full admin access
- `user` - User-level access
- `marketing` - Marketing staff
- `content` - Content editors
- `shop` - Shop operators
- `b2b.auth` - B2B customer authentication

### Vue Components
Located in `resources/js/components/`:
- Cart, CartItem, CheckoutCart - Shopping cart UI
- Search, SearchByCar - Product search
- CategoryList, ProductCategories - Navigation
- TBICalculator - Vehicle compatibility

### Routes
- `routes/web.php` - Main web routes
- `routes/api.php` - REST API
- `routes/b2b-auth.php` - B2B authentication
- `routes/redirects.php` - URL redirects handling

## Scheduled Tasks

Requires cron: `* * * * * cd /path && php artisan schedule:run >> /dev/null 2>&1`

Key scheduled commands:
- `export:facebook` - daily
- `sync:gensoft --all` - every 2 hours
- `generate:sitemap` - daily
- `generate:sitemap-items-images` - daily at 01:00
- `generate:products-export-xml` - every 4 hours
- `generate:products-export-b2b-xml` - every 4 hours (multiple warehouse variants)
- `import:linsonmoto` - daily at 06:00
- `export:b2c-customers` - daily at 06:00
- `orders:check-delivery` - hourly
- `sync:emag` - hourly
- `queue:work` - every minute (with --stop-when-empty)
- `ReleaseStaleLockedOrders` job - every 5 minutes

## Deployment

Via Bitbucket Pipelines:
- `deploy-to-prod`: Full deployment with migrations
- `deploy-to-prod-simple`: Git pull only

Production branch: `prod`
Main branch: `master`

## Development Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
```
