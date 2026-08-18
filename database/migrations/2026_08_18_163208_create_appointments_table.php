<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('dentist_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->dateTime('scheduled_at');

            $table->unsignedSmallInteger('duration_minutes')
                ->default(30);

            $table->string('reason', 255)->nullable();

            $table->string('status', 30)
                ->default('scheduled');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index([
                'dentist_id',
                'scheduled_at',
            ]);

            $table->index([
                'patient_id',
                'scheduled_at',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};