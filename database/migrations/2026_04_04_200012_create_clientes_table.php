<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nome_completo', 200);
            $table->string('cpf', 14)->unique();
            $table->string('email', 150)->unique();
            $table->string('telefone', 20);
            $table->date('data_nascimento');
            
            // Endereço (todos opcionais)
            $table->string('logradouro', 150)->nullable();
            $table->string('numero', 10)->nullable();
            $table->string('complemento', 100)->nullable();
            $table->string('bairro', 100)->nullable();
            $table->string('cidade', 100)->nullable();
            $table->string('estado', 2)->nullable();
            $table->string('cep', 9)->nullable();
            
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->timestamps();
            $table->softDeletes(); // adiciona deleted_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};