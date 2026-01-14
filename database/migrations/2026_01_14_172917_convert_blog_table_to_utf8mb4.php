<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ConvertBlogTableToUtf8mb4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Convert table charset to utf8mb4
        DB::statement('ALTER TABLE `blog` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        
        // Specifically convert text columns to utf8mb4
        DB::statement('ALTER TABLE `blog` MODIFY `name` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        DB::statement('ALTER TABLE `blog` MODIFY `text` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        DB::statement('ALTER TABLE `blog` MODIFY `url` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Convert back to utf8 (if needed)
        DB::statement('ALTER TABLE `blog` CONVERT TO CHARACTER SET utf8 COLLATE utf8_unicode_ci');
        
        DB::statement('ALTER TABLE `blog` MODIFY `name` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci');
        DB::statement('ALTER TABLE `blog` MODIFY `text` TEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci');
        DB::statement('ALTER TABLE `blog` MODIFY `url` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci');
    }
}
