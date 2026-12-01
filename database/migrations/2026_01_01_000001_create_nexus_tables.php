<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'api_token')) {
                $table->string('api_token', 80)->unique()->nullable();
            }
        });

        Schema::create('elementos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('titulo');
            $table->string('tipo');
            $table->text('descripcion')->nullable();
            $table->double('x')->default(120);
            $table->double('y')->default(120);
            $table->boolean('completada')->default(false);
            $table->string('prioridad')->default('media');
            $table->string('estado_meta')->default('enProgreso');
            $table->integer('progreso_meta')->default(0);
            $table->date('fecha_limite')->nullable();
            $table->bigInteger('color_personalizado')->nullable();
            $table->jsonb('hojas')->nullable();
            $table->jsonb('recursos')->nullable();
            $table->jsonb('elementos_internos')->nullable();
            $table->timestamps();
        });

        Schema::create('conexiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('desde_id')->constrained('elementos')->onDelete('cascade');
            $table->foreignId('hasta_id')->constrained('elementos')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('rutinas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('titulo');
            $table->integer('hora')->default(9);
            $table->integer('minuto')->default(0);
            $table->jsonb('dias_semana')->nullable();
            $table->integer('racha')->default(0);
            $table->string('ultima_fecha_completada')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rutinas');
        Schema::dropIfExists('conexiones');
        Schema::dropIfExists('elementos');
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'api_token')) {
                $table->dropColumn('api_token');
            }
        });
    }
};