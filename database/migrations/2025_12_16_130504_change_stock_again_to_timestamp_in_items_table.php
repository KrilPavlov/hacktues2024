<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChangeStockAgainToTimestampInItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Промяна на колоната от boolean на integer (timestamp)
        DB::statement('ALTER TABLE items MODIFY COLUMN stock_again INT UNSIGNED NULL DEFAULT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Връщане обратно към boolean
        DB::statement('ALTER TABLE items MODIFY COLUMN stock_again TINYINT(1) NOT NULL DEFAULT 0');
    }
}
