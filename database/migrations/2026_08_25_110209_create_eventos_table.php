<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_evento_id')->nullable()->constrained('tipos_evento')->nullOnDelete();
            $table->foreignId('projeto_id')->nullable()->constrained('projetos')->nullOnDelete();
            $table->string('titulo', 200);
            $table->string('slug', 220)->unique();
            $table->string('resumo', 320);
            $table->longText('corpo')->nullable();
            $table->string('imagem_capa', 255)->nullable();
            $table->string('imagem_capa_alt', 180)->nullable();
            $table->dateTime('data_inicio')->index();
            $table->dateTime('data_fim')->nullable();
            $table->boolean('dia_inteiro')->default(false);
            $table->string('local_nome', 160);
            $table->string('local_endereco', 255)->nullable();
            $table->string('cidade', 80);
            $table->string('uf', 2)->default('GO');
            $table->string('inscricao_url', 255)->nullable();
            $table->boolean('gratuito')->default(true);
            $table->boolean('destaque')->default(false);
            $table->boolean('publicado')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
