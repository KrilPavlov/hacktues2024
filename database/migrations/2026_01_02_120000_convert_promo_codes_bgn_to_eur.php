<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ConvertPromoCodesBgnToEur extends Migration
{
    private const RATE = 1.95583;

    public function up()
    {
        // Step 1: Change column type to support decimal EUR values
        Schema::table('codes', function (Blueprint $table) {
            $table->decimal('value', 10, 2)->change();
        });

        // Step 2: Convert fixed-amount codes from BGN to EUR
        // Only type=2 (fixed amount), skip type=1 (percentage - already unitless)
        DB::statement("UPDATE codes SET
            value = ROUND(value / " . self::RATE . ", 2)
            WHERE type = 2");
    }

    public function down()
    {
        // Reverse conversion: multiply EUR back to BGN
        DB::statement("UPDATE codes SET
            value = ROUND(value * " . self::RATE . ", 2)
            WHERE type = 2");

        // Revert column type to integer
        Schema::table('codes', function (Blueprint $table) {
            $table->integer('value')->change();
        });
    }
}
