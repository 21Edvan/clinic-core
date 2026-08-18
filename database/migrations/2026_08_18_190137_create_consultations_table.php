<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_id')
                ->unique()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('patient_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('professional_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('consultation_date');

            $table->text('chief_complaint');

            $table->text('clinical_evaluation');

            $table->text('diagnosis')
                ->nullable();

            $table->text('indications')
                ->nullable();

            $table->text('notes')
                ->nullable();

            $table->timestamps();

            $table->index([
                'patient_id',
                'consultation_date',
            ]);

            $table->index([
                'professional_id',
                'consultation_date',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};