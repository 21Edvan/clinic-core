<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['dentist_id']);
            $table->dropIndex([
                'dentist_id',
                'scheduled_at',
            ]);
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->renameColumn(
                'dentist_id',
                'professional_id'
            );
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->foreign('professional_id')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->index([
                'professional_id',
                'scheduled_at',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['professional_id']);
            $table->dropIndex([
                'professional_id',
                'scheduled_at',
            ]);
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->renameColumn(
                'professional_id',
                'dentist_id'
            );
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->foreign('dentist_id')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->index([
                'dentist_id',
                'scheduled_at',
            ]);
        });
    }
};