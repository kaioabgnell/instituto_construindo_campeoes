<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('redirecionamentos', function (Blueprint $table) {
            $table->id();
            $table->string('de', 255)->unique();
            $table->string('para', 255);
            $table->smallInteger('codigo')->default(301);
            $table->unsignedInteger('hits')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('redirecionamentos');
    }
};
