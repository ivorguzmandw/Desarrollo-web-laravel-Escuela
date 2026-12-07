<?php declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
    {
    /**
     * php artisan make:migration cambiar_propiedades_to_users_table
     */
    public function up(): void
        {
        Schema::table('users', function (Blueprint $table) {

            $table->string('name', 255)->nullable(true)->change();

            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
        {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 255)->nullable(false)->change();
            });
        }
    };
