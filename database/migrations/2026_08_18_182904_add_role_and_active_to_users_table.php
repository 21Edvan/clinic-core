<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)
                ->default('assistant')
                ->after('password');

            $table->boolean('active')
                ->default(true)
                ->after('role');
        });

        /*
         * Los usuarios que ya existen pertenecen a la
         * instalación inicial, así que los dejamos como admin.
         */
        DB::table('users')->update([
            'role' => 'admin',
            'active' => true,
        ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'active',
            ]);
        });
    }
};