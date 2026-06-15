<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'icon_code')) {
                $table->string('icon_code')->nullable()->after('description');
            }
            if (!Schema::hasColumn('services', 'image_path')) {
                $table->string('image_path')->nullable()->after('icon_code');
            }
        });

        DB::table('services')->whereNotNull('icon')->whereNull('icon_code')->update([
            'icon_code' => DB::raw('icon'),
        ]);
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (Schema::hasColumn('services', 'image_path')) {
                $table->dropColumn('image_path');
            }
            if (Schema::hasColumn('services', 'icon_code')) {
                $table->dropColumn('icon_code');
            }
        });
    }
};
