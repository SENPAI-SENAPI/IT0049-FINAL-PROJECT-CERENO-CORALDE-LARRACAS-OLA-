<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('sales', 'sold_by')) {
            Schema::table('sales', function (Blueprint $table) {
                $table->foreignId('sold_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('sales', 'sold_by')) {
            Schema::table('sales', function (Blueprint $table) {
                $table->dropForeign(['sold_by']);
                $table->dropColumn('sold_by');
            });
        }
    }
};
