<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabla de Dispositivos
        Schema::create('devices', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->string('platform', 100);
            $table->string('profile', 50)->nullable();
            $table->timestamps();
        });

        // 2. Tabla de Módulos
        Schema::create('modules', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->unsignedTinyInteger('device_id');
            $table->string('name', 100);
            $table->timestamps();

            $table->foreign('device_id')->references('id')->on('devices')->onDelete('cascade');
        });

        // 3. Tabla de Casos de Prueba
        Schema::create('test_cases', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('case_id', 25)->unique();
            $table->unsignedTinyInteger('device_id');
            $table->unsignedSmallInteger('module_id');
            
            $table->enum('priority', ['Crítico', 'Alto', 'Medio', 'Bajo']);
            $table->enum('technique', ['Funcional', 'Seguridad', 'Regresión']);
            $table->text('description');
            $table->text('preconditions');
            $table->text('steps');
            $table->text('expected_result');
            $table->enum('status', ['Pendiente', 'En progreso', 'Pasó', 'Falló', 'Bloqueado'])->default('Pendiente');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('device_id')->references('id')->on('devices')->onDelete('cascade');
            $table->foreign('module_id')->references('id')->on('modules')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_cases');
        Schema::dropIfExists('modules');
        Schema::dropIfExists('devices');
    }
};