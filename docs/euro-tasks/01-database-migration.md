# Task 01: Database Migration

## Objective
Convert all monetary values from BGN to EUR in the database.

## Conversion Rate
**1.95583 BGN = 1 EUR** (fixed rate)

---

## Tables Requiring Data Conversion

### HIGH Priority (Order Data)

#### `orders` table
| Column | Type | Action |
|--------|------|--------|
| `amount` | float | Divide by 1.95583 |
| `delivery_price` | decimal(11,2) | Divide by 1.95583 |
| `admin_discount` | float | Divide by 1.95583 |
| `leasing_down_payment` | unsignedFloat | Divide by 1.95583 |
| `currency` | enum('BGN','EUR') | Set to 'EUR' |
| `rate` | double | Set to 1 |

#### `orders_items` table
| Column | Type | Action |
|--------|------|--------|
| `price` | float | Divide by 1.95583 |

### HIGH Priority (Product Data)

#### `items` table
| Column | Type | Action |
|--------|------|--------|
| `price` | float | Divide by 1.95583 |
| `promo` | float | Divide by 1.95583 |
| `value` | float | Divide by 1.95583 (B2B wholesale) |

### MEDIUM Priority

#### `deliveries` table
| Column | Type | Action |
|--------|------|--------|
| `price` | float | Divide by 1.95583 |

#### `quantity_discounts` table
| Column | Type | Action |
|--------|------|--------|
| `value` | unsignedFloat | Divide by 1.95583 **only if `is_percent = 0`** |

#### `free_deliveries` table
| Column | Type | Action |
|--------|------|--------|
| `value` | float | Divide by 1.95583 |

#### `settings` table (where name='free')
| Column | Type | Action |
|--------|------|--------|
| `value` | mixed | Divide by 1.95583 |

#### `linsonmoto_products` table
| Column | Type | Action |
|--------|------|--------|
| `price` | float | Divide by 1.95583 |

### NO Change Required (Percentages)
- `brands.discount` - percentage
- `brands.b2b_discount` - percentage
- `categories.b2b_discount` - percentage
- `users.discount` - percentage
- `brand_user_discount.discount` - percentage
- `items.carton_product_discount` - percentage

---

## Migration File

Create: `database/migrations/2025_12_31_000000_convert_bgn_to_eur.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ConvertBgnToEur extends Migration
{
    private const RATE = 1.95583;

    public function up()
    {
        // 1. Orders table
        DB::statement("UPDATE orders SET
            amount = ROUND(amount / " . self::RATE . ", 2),
            delivery_price = ROUND(delivery_price / " . self::RATE . ", 2),
            admin_discount = ROUND(admin_discount / " . self::RATE . ", 2),
            leasing_down_payment = ROUND(leasing_down_payment / " . self::RATE . ", 2),
            currency = 'EUR',
            rate = 1
            WHERE currency = 'BGN' OR currency IS NULL");

        // 2. Order Items
        DB::statement("UPDATE orders_items SET
            price = ROUND(price / " . self::RATE . ", 2)");

        // 3. Items (products)
        DB::statement("UPDATE items SET
            price = ROUND(price / " . self::RATE . ", 2),
            promo = ROUND(promo / " . self::RATE . ", 2),
            value = ROUND(value / " . self::RATE . ", 2)");

        // 4. Deliveries
        DB::statement("UPDATE deliveries SET
            price = ROUND(price / " . self::RATE . ", 2)");

        // 5. Quantity Discounts (only fixed amounts, not percentages)
        DB::statement("UPDATE quantity_discounts SET
            value = ROUND(value / " . self::RATE . ", 2)
            WHERE is_percent = 0");

        // 6. Free Deliveries thresholds
        DB::statement("UPDATE free_deliveries SET
            value = ROUND(value / " . self::RATE . ", 2)");

        // 7. Settings - free delivery threshold
        DB::statement("UPDATE settings SET
            value = ROUND(CAST(value AS DECIMAL(10,2)) / " . self::RATE . ", 2)
            WHERE name = 'free'");

        // 8. Linsonmoto imported products
        DB::statement("UPDATE linsonmoto_products SET
            price = ROUND(price / " . self::RATE . ", 2)");
    }

    public function down()
    {
        // Reverse: multiply by rate
        DB::statement("UPDATE orders SET
            amount = ROUND(amount * " . self::RATE . ", 2),
            delivery_price = ROUND(delivery_price * " . self::RATE . ", 2),
            admin_discount = ROUND(admin_discount * " . self::RATE . ", 2),
            leasing_down_payment = ROUND(leasing_down_payment * " . self::RATE . ", 2),
            currency = 'BGN',
            rate = 1");

        DB::statement("UPDATE orders_items SET
            price = ROUND(price * " . self::RATE . ", 2)");

        DB::statement("UPDATE items SET
            price = ROUND(price * " . self::RATE . ", 2),
            promo = ROUND(promo * " . self::RATE . ", 2),
            value = ROUND(value * " . self::RATE . ", 2)");

        DB::statement("UPDATE deliveries SET
            price = ROUND(price * " . self::RATE . ", 2)");

        DB::statement("UPDATE quantity_discounts SET
            value = ROUND(value * " . self::RATE . ", 2)
            WHERE is_percent = 0");

        DB::statement("UPDATE free_deliveries SET
            value = ROUND(value * " . self::RATE . ", 2)");

        DB::statement("UPDATE settings SET
            value = ROUND(CAST(value AS DECIMAL(10,2)) * " . self::RATE . ", 2)
            WHERE name = 'free'");

        DB::statement("UPDATE linsonmoto_products SET
            price = ROUND(price * " . self::RATE . ", 2)");
    }
}
```

---

## Pre-Migration Checklist

- [ ] Create full database backup: `mysqldump -u root -p database_name > backup_pre_eur.sql`
- [ ] Verify all code changes are deployed first
- [ ] Put site in maintenance mode
- [ ] Run migration in staging first

## Post-Migration Verification

```sql
-- Check sample orders
SELECT id, amount, delivery_price, currency FROM orders ORDER BY id DESC LIMIT 10;

-- Check products
SELECT id, name, price, promo, value FROM items ORDER BY id DESC LIMIT 10;

-- Verify no BGN currency remains
SELECT COUNT(*) FROM orders WHERE currency = 'BGN';
```

---

## Schema Changes (Optional)

If you want to update the `orders.currency` enum default:

```php
// Additional migration
Schema::table('orders', function (Blueprint $table) {
    DB::statement("ALTER TABLE orders MODIFY currency ENUM('BGN','EUR') DEFAULT 'EUR'");
});
```

## Notes
- Run this migration **AFTER** all code changes are deployed
- This is the final step in the migration process
- Keep backup for at least 30 days post-migration
