<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('noticias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->string('titulo', 200);
            $table->string('slug', 220)->unique();
            $table->string('resumo', 320);
            $table->longText('corpo');
            $table->string('imagem_capa', 255);
            $table->string('imagem_capa_alt', 180);
            $table->string('autor', 120)->nullable();
            $table->dateTime('publicado_em');
            $table->enum('status', ['rascunho', 'publicado'])->default('rascunho');
            $table->boolean('destaque')->default(false);
            $table->unsignedInteger('visualizacoes')->default(0);
            $table->string('meta_titulo', 70)->nullable();
            $table->string('meta_descricao', 160)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'publicado_em']);
            $table->index('destaque');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('noticias');
    }
};
