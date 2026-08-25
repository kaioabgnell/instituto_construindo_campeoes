<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contatos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 140);
            $table->string('email', 160);
            $table->string('telefone', 24)->nullable();
            $table->string('assunto', 160);
            $table->text('mensagem');
            $table->boolean('consentimento');
            $table->string('ip', 45);
            $table->string('user_agent', 255)->nullable();
            $table->string('origem', 60)->default('formulario-contato');
            $table->boolean('lido')->default(false)->index();
            $table->boolean('respondido')->default(false);
            $table->boolean('email_entregue')->default(true);
            $table->text('notas_internas')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contatos');
    }
};
