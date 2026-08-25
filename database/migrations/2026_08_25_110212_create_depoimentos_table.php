<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('depoimentos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 120);
            $table->string('papel', 120);
            $table->string('cidade', 80)->nullable();
            $table->string('texto', 600);
            $table->string('foto', 255)->nullable();
            $table->string('foto_alt', 180)->nullable();
            $table->smallInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depoimentos');
    }
};
