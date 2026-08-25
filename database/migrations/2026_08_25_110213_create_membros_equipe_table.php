<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membros_equipe', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 140);
            $table->string('cargo', 140);
            $table->enum('tipo', ['diretoria', 'equipe', 'conselho'])->index();
            $table->text('bio')->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('foto_alt', 180)->nullable();
            $table->string('instagram', 255)->nullable();
            $table->string('linkedin', 255)->nullable();
            $table->smallInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membros_equipe');
    }
};
