<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHomeProductSlidersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('home_product_sliders', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->boolean('active')->default(false);
            $table->smallInteger('products_count')->default(4);
            $table->boolean('show_price')->default(true);
            $table->boolean('show_view_btn')->default(true);
            $table->boolean('show_quantity')->default(true);
            $table->enum('type', ['custom', 'category', 'brand', 'promo']);
            $table->integer('order')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('home_product_sliders');
    }
}
