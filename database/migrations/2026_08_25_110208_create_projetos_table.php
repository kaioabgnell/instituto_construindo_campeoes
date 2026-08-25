<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projetos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 200);
            $table->string('slug', 220)->unique();
            $table->string('resumo', 320);
            $table->longText('corpo');
            $table->enum('pilar', ['esporte', 'educacao', 'cidadania', 'transformacao'])->index();
            $table->string('imagem_capa', 255);
            $table->string('imagem_capa_alt', 180);
            $table->string('local', 160)->nullable();
            $table->string('publico_alvo', 160)->nullable();
            $table->unsignedInteger('beneficiados')->nullable();
            $table->date('periodo_inicio')->nullable();
            $table->date('periodo_fim')->nullable();
            $table->text('parceiros')->nullable();
            $table->enum('status', ['ativo', 'concluido'])->default('ativo')->index();
            $table->boolean('destaque')->default(false);
            $table->smallInteger('ordem')->default(0);
            $table->string('meta_titulo', 70)->nullable();
            $table->string('meta_descricao', 160)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projetos');
    }
};
