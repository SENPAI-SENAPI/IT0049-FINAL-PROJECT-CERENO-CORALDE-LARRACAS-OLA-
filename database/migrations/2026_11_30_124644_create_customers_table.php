
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->increments('id');
                $table->string('full_name', 100);
                $table->string('email', 100);
                $table->string('phone', 20)->nullable();
                $table->dateTime('created_at');
            });
        }
    }

    public function down(): void
    {
        // Preserve the existing imported customers table.
    }
};
