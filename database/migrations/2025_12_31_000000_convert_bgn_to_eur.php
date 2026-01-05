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
