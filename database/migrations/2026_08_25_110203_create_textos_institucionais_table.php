<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('textos_institucionais', function (Blueprint $table) {
            $table->id();
            $table->string('chave', 60)->unique();
            $table->string('titulo', 180);
            $table->string('subtitulo', 255)->nullable();
            $table->longText('corpo')->nullable();
            $table->string('imagem', 255)->nullable();
            $table->string('imagem_alt', 180)->nullable();
            $table->smallInteger('ordem')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('textos_institucionais');
    }
};
