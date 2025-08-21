<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLinsonmotoProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('linsonmoto_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('linsonmoto_id');
            $table->float('price');
            $table->boolean('in_stock')->default(false);
            $table->string('name');
            $table->string('brand');
            $table->string('category');
            $table->text('options');
            $table->text('description');
            $table->string('main_image')->nullable();
            $table->text('other_images')->nullable();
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
        Schema::dropIfExists('linsonmoto_products');
    }
}
