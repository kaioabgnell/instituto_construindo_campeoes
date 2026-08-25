<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imagens', function (Blueprint $table) {
            $table->id();
            $table->string('imageable_type', 120);
            $table->unsignedBigInteger('imageable_id');
            $table->string('caminho', 255);
            $table->string('alt', 180);
            $table->string('legenda', 255)->nullable();
            $table->unsignedSmallInteger('largura');
            $table->unsignedSmallInteger('altura');
            $table->smallInteger('ordem')->default(0);
            $table->timestamps();

            $table->index(['imageable_type', 'imageable_id', 'ordem'], 'imagens_imageable_ordem_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagens');
    }
};
