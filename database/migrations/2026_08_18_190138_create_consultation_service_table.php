<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_service', function (Blueprint $table) {
            $table->id();

            $table->foreignId('consultation_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('service_id')
                ->constrained()
                ->restrictOnDelete();

            $table->unsignedSmallInteger('quantity')
                ->default(1);

            $table->decimal('unit_price', 10, 2)
                ->default(0);

            $table->timestamps();

            $table->unique([
                'consultation_id',
                'service_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'consultation_service'
        );
    }
};