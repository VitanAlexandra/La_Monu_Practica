<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected function isMysql(): bool
    {
        return Schema::getConnection()->getDriverName() === 'mysql';
    }

    protected function isSqlite(): bool
    {
        return Schema::getConnection()->getDriverName() === 'sqlite';
    }

    public function up(): void
    {
        if ($this->isMysql()) {
            DB::statement('ALTER TABLE `gallery` MODIFY `title` VARCHAR(255) NULL');
            return;
        }

        if ($this->isSqlite()) {
            Schema::table('gallery', function ($table) {
                $table->string('title')->nullable();
            });
            return;
        }

        Schema::table('gallery', function ($table) {
            $table->string('title')->nullable()->change();
        });
    }

    public function down(): void
    {
        if ($this->isMysql()) {
            DB::statement('ALTER TABLE `gallery` MODIFY `title` VARCHAR(255) NOT NULL');
            return;
        }

        if ($this->isSqlite()) {
            Schema::table('gallery', function ($table) {
                $table->string('title')->nullable(false);
            });
            return;
        }

        Schema::table('gallery', function ($table) {
            $table->string('title')->nullable(false)->change();
        });
    }
};
