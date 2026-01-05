# Currency Migration Plan: BGN to EUR (Bulgaria 2026)

## Executive Summary

This document provides a comprehensive analysis of the MaxAuto24 e-commerce platform for the required changes to migrate from Bulgarian Lev (BGN) to Euro (EUR) starting January 1, 2026. The official conversion rate is **1.95583 BGN = 1 EUR**.

**Project:** MaxAuto24 - Laravel 8 + Vue.js 2 E-commerce Platform
**Analysis Date:** December 2024
**Target Migration Date:** January 1, 2026

---

## 1. Critical Changes

### 1.1 Database Changes

#### Tables with Monetary Columns

| Table | Column | Type | Current Default | Required Change | Risk |
|-------|--------|------|-----------------|-----------------|------|
| `orders` | `amount` | float | - | Convert existing values / Store as EUR | HIGH |
| `orders` | `delivery_price` | decimal(11,2) | NULL | Convert values | HIGH |
| `orders` | `currency` | enum('BGN','EUR') | 'BGN' | Change default to 'EUR' | MEDIUM |
| `orders` | `rate` | double | 1 | Update rate handling | MEDIUM |
| `orders` | `admin_discount` | float | NULL | Convert values | MEDIUM |
| `orders` | `leasing_down_payment` | unsignedFloat | 0.0 | Convert values | MEDIUM |
| `orders_items` | `price` | float | - | Convert values | HIGH |
| `items` | `price` | float | - | Convert all product prices | HIGH |
| `items` | `promo` | float | - | Convert promotional prices | HIGH |
| `items` | `value` | float | - | Convert B2B wholesale prices | HIGH |
| `items` | `carton_product_discount` | float | NULL | Review if percentage-based | LOW |
| `brands` | `discount` | float | 0.0 | No change (percentage) | LOW |
| `brands` | `b2b_discount` | float | 0 | No change (percentage) | LOW |
| `categories` | `b2b_discount` | float | 0 | No change (percentage) | LOW |
| `users` | `discount` | float | 0 | No change (percentage) | LOW |
| `users` | `currency` | char | NULL | Remove or repurpose | LOW |
| `brand_user_discount` | `discount` | float | 0.0 | No change (percentage) | LOW |
| `quantity_discounts` | `value` | unsignedFloat | - | Convert if not percentage | MEDIUM |
| `free_deliveries` | `value` | float | 0 | Convert threshold values | MEDIUM |
| `deliveries` | `price` | float | 0 | Convert shipping prices | MEDIUM |
| `linsonmoto_products` | `price` | float | - | Convert imported prices | MEDIUM |
| `settings` (name='free') | `value` | - | Dynamic | Convert free delivery threshold | MEDIUM |

#### Migration Script Requirements

```sql
-- Example migration for orders table
UPDATE orders SET
    amount = ROUND(amount / 1.95583, 2),
    delivery_price = ROUND(delivery_price / 1.95583, 2),
    admin_discount = ROUND(admin_discount / 1.95583, 2),
    leasing_down_payment = ROUND(leasing_down_payment / 1.95583, 2),
    currency = 'EUR',
    rate = 1
WHERE currency = 'BGN';

-- Example for items table
UPDATE items SET
    price = ROUND(price / 1.95583, 2),
    promo = ROUND(promo / 1.95583, 2),
    value = ROUND(value / 1.95583, 2);
```

---

### 1.2 Configuration Updates

#### Files Requiring Changes

| File | Line | Current Value | Required Change | Risk |
|------|------|---------------|-----------------|------|
| `config/app.php` | 16 | `'bgn_to_eur' => 1.95583` | Remove or set to 1 | HIGH |
| `config/website.php` | 40 | `'eur_bgn_rate' => 1.95583` | Remove | HIGH |
| `config/website.php` | 41 | `'bgn_eur_rate' => 0.51129` | Remove | HIGH |
| `config/borica.php` | 10 | `'currency' => 'BGN'` | Change to `'EUR'` | HIGH |
| `.env` | - | `BGN_TO_EUR=1.95583` | Remove | MEDIUM |
| `.env` | - | `BORICA_CURRENCY=BGN` | Change to `EUR` | HIGH |

---

### 1.3 Payment Gateway Updates

#### Borica (Credit/Debit Card Payments)

**Files:**
- `app/Libraries/Borica.php`
- `app/Http/Controllers/BoricaController.php`
- `config/borica.php`

**Current Implementation:**
- Line 70: `$this->currency = config('borica.currency');` (defaults to BGN)
- Line 138: `'CURRENCY' => $this->currency`
- Amount format: `number_format($amount, 2, '.', '')` (2 decimal places)

**Required Changes:**
1. Update `config/borica.php` currency to EUR
2. Verify Borica terminal supports EUR transactions
3. Update amount formatting (EUR uses cents, same as BGN stotinki)
4. Test signature generation with new currency
5. Update response handling for EUR transactions

**Contact Required:**
- Borica support for terminal reconfiguration
- Verify EUR processing is enabled on merchant terminal

---

#### TBI Bank (Leasing/BNPL)

**Files:**
- `app/Libraries/TBI/TBI.php`
- `config/tbi.php`

**Current Implementation:**
- Line 121: `'currency' => 'EUR'` (Already uses EUR!)
- Lines 205-212: Converts BGN to EUR using `convertInEurFloat()`
- Product prices sent as EUR after conversion

**Required Changes:**
1. Remove BGN to EUR conversion logic (lines 205-228)
2. Send prices directly as EUR without conversion
3. Update `getTbiData()` method to use prices as-is
4. Test RegisterApplication with EUR prices

**Key Code to Modify:**
```php
// Current (app/Libraries/TBI/TBI.php lines 205-212)
$downPaymentEur = convertInEurFloat(abs($downPayment));
$deliveryPriceEur = convertInEurFloat($order->delivery_price);

// After migration - remove conversion:
$downPaymentEur = abs($downPayment);
$deliveryPriceEur = $order->delivery_price;
```

---

### 1.4 Shipping Integration Updates

#### Econt Courier

**Files:**
- `app/Libraries/Econt.php`
- `app/Http/Controllers/Api/EcontController.php`
- `app/Http/Controllers/Admin/OrderWaybillController.php`

**Current Implementation:**
- Lines 117-118: `'declaredValueCurrency' => 'BGN'` (Hardcoded!)
- Lines 166-167, 226-227, 295-296: Same pattern
- COD amounts sent as BGN

**Required Changes:**
1. Change `'declaredValueCurrency' => 'EUR'` in all occurrences (4 locations)
2. Verify Econt API accepts EUR for COD and declared values
3. Update COD amount calculations
4. Test label generation with EUR values

**Contact Required:**
- Econt support for EUR COD/insurance value support

---

#### Speedy Courier

**Files:**
- `app/Libraries/SpeedyRest.php`
- `app/Services/SpeedyCalculationService.php`
- `app/Http/Controllers/Api/SpeedyController.php`

**Current Implementation:**
- Lines 101-108: COD and declared value amounts (implicit BGN)
- Weight-based surcharges in BGN:
  - ≤3kg: 1.03 BGN
  - ≤6kg: 2.97 BGN
  - ≤10kg: 2.97 BGN
  - ≤20kg: 6.86 BGN
  - >20kg: 9.78 BGN

**Required Changes:**
1. Verify Speedy API currency handling after EUR adoption
2. Convert weight surcharges to EUR:
   - ≤3kg: 0.53 EUR
   - ≤6kg: 1.52 EUR
   - ≤10kg: 1.52 EUR
   - ≤20kg: 3.51 EUR
   - >20kg: 5.00 EUR
3. Update `SpeedyCalculationService.php` with EUR values

**Contact Required:**
- Speedy support for EUR API parameters

---

### 1.5 Backend Code Changes

#### Helper Functions (`app/helpers.php`)

| Function | Lines | Current Behavior | Required Change | Risk |
|----------|-------|------------------|-----------------|------|
| `getCurrencySymbol()` | 116-124 | Returns 'лв.' | Return '€' | HIGH |
| `getCurrency()` | 126-130 | Returns 'BGN' | Return 'EUR' | HIGH |
| `getRate()` | 132-145 | Returns rate map | Simplify to return 1 | MEDIUM |
| `convertCurrency()` | 108-114 | Divides by rate | Remove or simplify | MEDIUM |
| `convertInEur()` | 291-295 | Converts BGN→EUR + '€' | Return price + '€' directly | HIGH |
| `convertInEurFloat()` | 296-300 | Converts BGN→EUR | Return price directly | HIGH |
| `priceFormat()` | 77-80 | 2 decimal places | No change needed | LOW |
| `removeVat()` | 71-75 | Divides by 1.2 | No change (20% VAT remains) | LOW |

**Updated Helper Functions:**
```php
// After migration:
function getCurrencySymbol($currency = 'EUR') {
    return '€';
}

function getCurrency() {
    return 'EUR';
}

function getRate($currency = 'EUR') {
    return 1; // No conversion needed
}

function convertInEur($price) {
    return priceFormat($price) . ' €';
}

function convertInEurFloat($price) {
    return priceFormat($price);
}
```

---

#### Controllers with Currency Logic

| Controller | Method | Lines | Required Change |
|------------|--------|-------|-----------------|
| `CurrencyController.php` | `changeCurrency()` | 11-24 | Remove or repurpose |
| `CheckoutController.php` | `store()` | 336-358 | Update Borica currency handling |
| `CartController.php` | `add()` | 84-91 | Remove EUR conversion references |
| `B2B/CheckoutController.php` | Various | Multiple | Update B2B pricing |

---

#### Models with Currency Methods

| Model | Method | Lines | Required Change |
|-------|--------|-------|-----------------|
| `Order.php` | `getProductsTotal()` | 119-127 | Remove EUR conversion branch |
| `Order.php` | `getVatConverted()` | 224-229 | Simplify |
| `OrderItem.php` | `getPriceConverted()` | 109-114 | Remove conversion |
| `OrderItem.php` | `getTotalPriceConverted()` | 123-129 | Remove conversion |
| `Item.php` | `getPromoDifference()` | 342-347 | Remove EUR branch |
| `Item.php` | `getFinalPriceB2b()` | 496+ | Update conversion logic |

---

### 1.6 Frontend Code Changes

#### Vue.js Components

| Component | File | Method | Lines | Required Change |
|-----------|------|--------|-------|-----------------|
| Cart.vue | `resources/js/components/Cart.vue` | `convertToEur()` | 167-176 | Remove conversion |
| CartItem.vue | `resources/js/components/CartItem.vue` | `convertToEur()` | 219-221 | Remove conversion |
| Search.vue | `resources/js/components/Search.vue` | `convertToEur()` | 167-169 | Remove conversion |
| CheckoutCart.vue | `resources/js/components/CheckoutCart.vue` | Various | Multiple | Update display |

**Current JS Conversion Pattern:**
```javascript
convertToEur: function(price) {
    return (price / this.rate).toFixed(2) + ' €'
}
```

**After Migration:**
```javascript
formatPrice: function(price) {
    return parseFloat(price).toFixed(2) + ' €'
}
```

---

#### JavaScript Files (`resources/js/app.js`)

**Hardcoded Exchange Rates to Remove:**
- Line 395: `let totalEuro = (total/1.95583);`
- Line 406: `(cartonPrice/1.95583).toFixed(2)`
- Line 443: `${totalEuro.toFixed(2)} €`
- Line 724-727: Delivery price conversion
- Line 1650: `eur_rate: 1.95583`

---

#### Blade Templates with Currency Display

| Template | Path | Change Required |
|----------|------|-----------------|
| Item component | `resources/views/components/item.blade.php` | Remove dual display |
| Product controls | `resources/views/partials/products/controls.blade.php` | Remove BGN/EUR format |
| B2B controls | `resources/views/partials/products/b2b-controls.blade.php` | Update pricing display |
| Order PDF | `resources/views/orders/pdf.blade.php` | Single EUR display |
| Order printable | `resources/views/orders/printable.blade.php` | Single EUR display |
| Order email | `resources/views/mails/order.blade.php` | Update currency format |
| Checkout success | `resources/views/checkout/success.blade.php` | Remove BGN references |
| Purchase history | `resources/views/auth/purchase.blade.php` | Update display format |
| B2B success | `resources/views/checkout/b2b-success.blade.php` | Update format |

**Current Display Pattern:**
```blade
{{ number_format($price, 2) }} лв. / {{ convertInEur($price) }}
```

**After Migration:**
```blade
{{ number_format($price, 2) }} €
```

---

### 1.7 External Tracking Updates

#### Facebook Pixel

**Files:**
- `resources/views/checkout/success.blade.php`
- `resources/js/app.js` (line 283)

**Required Changes:**
```javascript
// Current:
fbq('track', 'Purchase', { currency: 'BGN' });

// After migration:
fbq('track', 'Purchase', { currency: 'EUR' });
```

---

#### Google Analytics/GTM

**Files:**
- `resources/views/checkout/success.blade.php` (lines 18, 37)

**Required Changes:**
```javascript
// Current:
'currencyCode': 'BGN',
currency: 'BGN'

// After migration:
'currencyCode': 'EUR',
currency: 'EUR'
```

---

#### Google Merchant Feed

**File:** `resources/views/exports/facebook.blade.php`

**Required Changes:**
```xml
<!-- Current -->
<g:price>{{ $item->price }} BGN</g:price>
<g:sale_price>{{ $item->promo }} BGN</g:sale_price>

<!-- After migration -->
<g:price>{{ number_format($item->price, 2) }} EUR</g:price>
<g:sale_price>{{ number_format($item->promo, 2) }} EUR</g:sale_price>
```

---

### 1.8 Document Templates

#### Invoice/PDF Templates

**Files to Update:**
- `resources/views/orders/pdf.blade.php`
- `resources/views/orders/printable.blade.php`

**Changes:**
1. Replace "лв." with "€" throughout
2. Remove dual currency display
3. Update VAT labels if needed
4. Verify legal invoice requirements for EUR

---

## 2. Integration-Specific Checklist

### 2.1 Borica Payment Gateway

- [ ] Contact Borica support to enable EUR processing
- [ ] Update terminal configuration
- [ ] Modify `config/borica.php` currency setting
- [ ] Test payment flow in sandbox
- [ ] Verify signature generation
- [ ] Update webhook/callback handling
- [ ] Production testing before go-live

### 2.2 TBI Bank Leasing

- [ ] Contact TBI for EUR transition requirements
- [ ] Remove price conversion code
- [ ] Update `getTbiData()` method
- [ ] Test RegisterApplication
- [ ] Verify installment calculations
- [ ] Test full leasing flow

### 2.3 Econt Courier

- [ ] Contact Econt about EUR COD/declared value
- [ ] Update `declaredValueCurrency` in 4 locations
- [ ] Test label generation
- [ ] Verify COD payment collection
- [ ] Test office and address deliveries

### 2.4 Speedy Courier

- [ ] Contact Speedy about EUR transition
- [ ] Update weight-based surcharges
- [ ] Test API calls with EUR values
- [ ] Verify COD handling
- [ ] Test waybill generation

### 2.5 Gensoft ERP

- [ ] Coordinate with Gensoft for EUR pricing
- [ ] Update `SyncGensoft.php` price calculations
- [ ] Verify wholesale price formula: `value = (WholeSalePrice / 0.65)`
- [ ] Test sync after migration

### 2.6 Emag Marketplace

- [ ] Check Emag EUR transition timeline
- [ ] Update `priceForEmag()` if needed
- [ ] Verify stock sync continues working
- [ ] Test product uploads

### 2.7 Linsonmoto Import

- [ ] Verify Linsonmoto feed currency
- [ ] Update import job if needed
- [ ] Test price imports

---

## 3. Testing Checklist

### 3.1 Unit Tests

- [ ] Update/create tests for `priceFormat()` helper
- [ ] Update/create tests for currency conversion removal
- [ ] Test `Order` model amount calculations
- [ ] Test `Item` model pricing methods
- [ ] Test `Discount` calculations

### 3.2 Integration Tests

- [ ] Full B2C checkout flow (each payment method)
- [ ] Full B2B checkout flow
- [ ] COD orders with Econt
- [ ] COD orders with Speedy
- [ ] Card payment via Borica
- [ ] TBI leasing flow
- [ ] Refund processing

### 3.3 Manual Testing Scenarios

| Scenario | Steps | Expected Result |
|----------|-------|-----------------|
| B2C Checkout - COD | Add items, checkout, select COD | Order created with EUR amounts |
| B2C Checkout - Card | Add items, pay with Borica | Payment in EUR processed |
| B2C Checkout - Leasing | Add items, select TBI | Leasing application in EUR |
| B2B Order | Login B2B, add items, checkout | B2B pricing in EUR |
| Invoice Generation | Complete order, generate PDF | PDF shows EUR amounts |
| Email Notifications | Complete order | Emails show EUR amounts |
| Admin Order View | View order in admin | EUR amounts displayed |
| Waybill Generation | Create waybill for order | COD amount in EUR |
| Product Import | Run Linsonmoto import | Prices stored as EUR |
| Price Export | Run Facebook export | XML shows EUR prices |
| Free Delivery | Cart ≥ threshold | Free delivery applied |
| Promo Code | Apply discount code | Discount calculated correctly |
| Quantity Discount | Add qualifying quantity | Discount applied |
| Rounding Edge Cases | Test 1.5, 2.5, etc. | Proper rounding to cents |

---

## 4. Migration Strategy Recommendations

### 4.1 Phased Approach

**Phase 1: Preparation (3-4 weeks before go-live)**
- Update all configuration files
- Prepare database migration scripts
- Update helper functions with feature flag
- Update frontend components
- Create comprehensive test suite

**Phase 2: Partner Coordination (2-4 weeks before go-live)**
- Contact all payment/shipping providers
- Verify EUR support timelines
- Obtain test credentials for EUR
- Test each integration in sandbox

**Phase 3: Database Migration (Migration Day)**
```bash
# 1. Backup database
mysqldump -u root -p database_name > backup_pre_eur.sql

# 2. Run migration
php artisan migrate

# 3. Convert existing data
php artisan eur:convert-prices

# 4. Verify data integrity
php artisan eur:verify-migration
```

**Phase 4: Code Deployment (Migration Day)**
```bash
# 1. Enable maintenance mode
php artisan down

# 2. Deploy updated code
git pull origin prod

# 3. Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# 4. Run any remaining migrations
php artisan migrate

# 5. Disable maintenance mode
php artisan up
```

### 4.2 Dual Display Period (Optional)

If Bulgarian law requires dual pricing during transition period (Jan-Jun 2026):

1. Keep `convertInEur()` helper but invert logic
2. Display: `XX.XX € (YY.YY лв.)`
3. Set flag `config('app.dual_display') = true`
4. Remove after transition period

### 4.3 Rollback Plan

1. Maintain database backup
2. Keep tagged pre-migration code version
3. Document rollback SQL scripts:
```sql
UPDATE orders SET
    amount = ROUND(amount * 1.95583, 2),
    delivery_price = ROUND(delivery_price * 1.95583, 2),
    currency = 'BGN',
    rate = 1
WHERE currency = 'EUR';
```

---

## 5. Risk Assessment

### 5.1 High-Risk Areas

| Area | Risk | Mitigation |
|------|------|------------|
| Payment Processing | Transaction failures | Extensive testing, fallback to BGN if providers not ready |
| COD Orders | Courier confusion | Clear communication with couriers, training |
| Historical Data | Data integrity | Careful migration scripts, backup strategy |
| External Integrations | API incompatibility | Early vendor coordination |
| Rounding Errors | Financial discrepancies | Consistent rounding rules, reconciliation |

### 5.2 Third-Party Dependencies

| Provider | Status | Action Required |
|----------|--------|-----------------|
| Borica | Unknown | Confirm EUR terminal support |
| TBI Bank | Ready (uses EUR) | Confirm no changes needed |
| Econt | Unknown | Confirm EUR COD support |
| Speedy | Unknown | Confirm EUR API support |
| Gensoft | Unknown | Coordinate pricing sync |
| Emag | Unknown | Follow marketplace timeline |
| Linsonmoto | Unknown | Verify feed currency |

---

## 6. Specific Code Changes Summary

### 6.1 Files Requiring Modification

**Configuration (3 files):**
- `config/app.php`
- `config/website.php`
- `config/borica.php`

**Helpers (1 file):**
- `app/helpers.php` (6 functions)

**Controllers (7 files):**
- `app/Http/Controllers/CurrencyController.php`
- `app/Http/Controllers/CheckoutController.php`
- `app/Http/Controllers/CartController.php`
- `app/Http/Controllers/BoricaController.php`
- `app/Http/Controllers/B2B/CheckoutController.php`
- `app/Http/Controllers/Api/EcontController.php`
- `app/Http/Controllers/Api/SpeedyController.php`

**Libraries (4 files):**
- `app/Libraries/Borica.php`
- `app/Libraries/TBI/TBI.php`
- `app/Libraries/Econt.php`
- `app/Libraries/SpeedyRest.php`

**Services (2 files):**
- `app/Services/SpeedyCalculationService.php`
- `app/Services/B2bOrderService.php`

**Models (4 files):**
- `app/Models/Order.php`
- `app/Models/OrderItem.php`
- `app/Models/Item.php`
- `app/Models/B2bCart.php`

**Vue Components (4 files):**
- `resources/js/components/Cart.vue`
- `resources/js/components/CartItem.vue`
- `resources/js/components/CheckoutCart.vue`
- `resources/js/components/Search.vue`

**JavaScript (1 file):**
- `resources/js/app.js` (multiple locations)

**Blade Templates (15+ files):**
- `resources/views/components/item.blade.php`
- `resources/views/partials/products/controls.blade.php`
- `resources/views/partials/products/b2b-controls.blade.php`
- `resources/views/orders/pdf.blade.php`
- `resources/views/orders/printable.blade.php`
- `resources/views/mails/order.blade.php`
- `resources/views/checkout/success.blade.php`
- `resources/views/checkout/b2b-success.blade.php`
- `resources/views/auth/purchase.blade.php`
- `resources/views/auth/purchases.blade.php`
- `resources/views/auth/purchase-b2b.blade.php`
- `resources/views/exports/facebook.blade.php`
- And others with "лв." symbol

**Export Commands (4 files):**
- `app/Console/Commands/ExportFacebook.php`
- `app/Console/Commands/ExportProductsXml.php`
- `app/Console/Commands/ExportProductsB2bXml.php`
- `app/Console/Commands/ExportProductsB2bCsv.php`

**Migrations (New):**
- Create new migration for price conversion

---

## 7. Things That Might Be Missed

### 7.1 Less Obvious Locations

- [ ] JavaScript global variables with 1.95583 rate
- [ ] CSS content with currency symbols (check for any)
- [ ] Validation rules for min/max prices
- [ ] Database seeders with price data
- [ ] Log messages containing prices
- [ ] Cache keys containing currency
- [ ] Social media meta tags (OG price tags)
- [ ] Analytics tracking (revenue in GTM/GA)
- [ ] Customer portal historical orders
- [ ] Gift cards/vouchers if any exist
- [ ] Minimum order thresholds in Settings table
- [ ] B2B minimum delivery amounts (80лв Econt/Speedy, 200лв company)
- [ ] Weight-based surcharges in SpeedyCalculationService

### 7.2 Database Seeders

Check for any seeders that insert monetary values:
- `database/seeders/` directory

### 7.3 Environment-Specific Settings

- Production `.env` file
- Staging/test environment configurations
- CI/CD pipeline configurations

---

## 8. Post-Migration Monitoring

### 8.1 Key Metrics to Monitor

- Order completion rate
- Payment success rate
- Average order value (should be ~51% of previous in EUR)
- Cart abandonment rate
- Error logs for currency-related issues
- Courier API response codes

### 8.2 Reconciliation Tasks

- Daily transaction reconciliation with payment providers
- Weekly inventory value reconciliation
- Monthly financial report verification

---

## Appendix A: Database Migration Script

```php
<?php
// database/migrations/2025_12_31_000000_convert_bgn_to_eur.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ConvertBgnToEur extends Migration
{
    private const RATE = 1.95583;

    public function up()
    {
        // Orders
        DB::statement("UPDATE orders SET
            amount = ROUND(amount / " . self::RATE . ", 2),
            delivery_price = ROUND(delivery_price / " . self::RATE . ", 2),
            admin_discount = ROUND(admin_discount / " . self::RATE . ", 2),
            leasing_down_payment = ROUND(leasing_down_payment / " . self::RATE . ", 2),
            currency = 'EUR'
            WHERE currency = 'BGN' OR currency IS NULL");

        // Order Items
        DB::statement("UPDATE orders_items SET
            price = ROUND(price / " . self::RATE . ", 2)");

        // Items
        DB::statement("UPDATE items SET
            price = ROUND(price / " . self::RATE . ", 2),
            promo = ROUND(promo / " . self::RATE . ", 2),
            value = ROUND(value / " . self::RATE . ", 2)");

        // Deliveries
        DB::statement("UPDATE deliveries SET
            price = ROUND(price / " . self::RATE . ", 2)");

        // Quantity Discounts (only if not percentage)
        DB::statement("UPDATE quantity_discounts SET
            value = ROUND(value / " . self::RATE . ", 2)
            WHERE is_percent = 0");

        // Free Deliveries
        DB::statement("UPDATE free_deliveries SET
            value = ROUND(value / " . self::RATE . ", 2)");

        // Settings - free delivery threshold
        DB::statement("UPDATE settings SET
            value = ROUND(value / " . self::RATE . ", 2)
            WHERE name = 'free'");

        // Linsonmoto Products
        DB::statement("UPDATE linsonmoto_products SET
            price = ROUND(price / " . self::RATE . ", 2)");
    }

    public function down()
    {
        // Reverse conversion
        DB::statement("UPDATE orders SET
            amount = ROUND(amount * " . self::RATE . ", 2),
            delivery_price = ROUND(delivery_price * " . self::RATE . ", 2),
            admin_discount = ROUND(admin_discount * " . self::RATE . ", 2),
            leasing_down_payment = ROUND(leasing_down_payment * " . self::RATE . ", 2),
            currency = 'BGN'");

        // ... repeat for other tables
    }
}
```

---

## Appendix B: Quick Reference Card

| Current | After Migration |
|---------|-----------------|
| `лв.` / `лв` | `€` |
| `BGN` | `EUR` |
| `1.95583` rate | `1` (no conversion) |
| `config('app.bgn_to_eur')` | Remove |
| `convertInEur($price)` | `priceFormat($price) . ' €'` |
| `getCurrencySymbol()` → 'лв.' | `getCurrencySymbol()` → '€' |
| `getCurrency()` → 'BGN' | `getCurrency()` → 'EUR' |
| Dual display: `XX лв. / YY €` | Single: `XX €` |

---

*Document generated: December 2024*
*Last updated: [Date of last update]*
