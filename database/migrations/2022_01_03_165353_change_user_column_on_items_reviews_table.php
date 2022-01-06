<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeUserColumnOnItemsReviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('items_reviews', function (Blueprint $table) {
            $table->unsignedBigInteger('user')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('items_reviews', function (Blueprint $table) {
            $table->dropForeign('items_reviews_user_foreign');
            $table->integer('user');
        });
    }
}
