<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_settings', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150)->default('Clinic Core');
            $table->string('short_name', 80)->nullable();
            $table->string('specialty', 120)->nullable();

            $table->string('professional_label', 80)->default('Profesional');
            $table->string('professionals_label', 80)->default('Profesionales');

            $table->string('service_label', 80)->default('Servicio');
            $table->string('services_label', 80)->default('Servicios');

            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();

            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('whatsapp', 50)->nullable();
            $table->text('address')->nullable();

            $table->string('currency', 10)->default('HNL');
            $table->string('timezone', 80)
                ->default('America/Tegucigalpa');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinic_settings');
    }
};