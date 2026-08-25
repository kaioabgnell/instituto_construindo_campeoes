<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('numeros_impacto', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('valor');
            $table->string('prefixo', 6)->nullable();
            $table->string('sufixo', 12)->nullable();
            $table->string('rotulo', 80);
            $table->string('icone', 40);
            $table->smallInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('numeros_impacto');
    }
};
