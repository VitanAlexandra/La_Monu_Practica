<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        DB::statement('ALTER TABLE menu_items MODIFY category_id BIGINT UNSIGNED NULL');

        Schema::table('menu_items', function (Blueprint $table) {
            $table->foreign('category_id')->references('id')->on('menu_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        DB::statement('ALTER TABLE menu_items MODIFY category_id BIGINT UNSIGNED NOT NULL');

        Schema::table('menu_items', function (Blueprint $table) {
            $table->foreign('category_id')->references('id')->on('menu_categories')->onDelete('cascade');
        });
    }
};
