<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 60)->nullable();
            $table->string('titulo', 160);
            $table->string('subtitulo', 300)->nullable();
            $table->enum('tipo', ['video', 'imagem'])->default('imagem');
            $table->string('imagem', 255)->nullable();
            $table->string('imagem_alt', 180)->nullable();
            $table->string('video', 255)->nullable();
            $table->string('video_webm', 255)->nullable();
            $table->string('poster', 255)->nullable();
            $table->string('cta_rotulo', 40)->nullable();
            $table->string('cta_url', 255)->nullable();
            $table->string('cta2_rotulo', 40)->nullable();
            $table->string('cta2_url', 255)->nullable();
            $table->smallInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->date('publicado_de')->nullable();
            $table->date('publicado_ate')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
