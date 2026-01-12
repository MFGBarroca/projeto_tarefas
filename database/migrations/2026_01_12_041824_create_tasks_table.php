<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            
            // Relacionamento: Liga a tarefa ao Utilizador (Requisito 11 do enunciado)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Campos obrigatórios (Requisito 23 e 24 do enunciado)
            $table->string('title'); // Título
            $table->text('description')->nullable(); // Descrição
            $table->date('due_date'); // Data de fim
            $table->enum('status', ['pendente', 'em_andamento', 'concluida'])->default('pendente'); // Status
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tasks');
    }
};