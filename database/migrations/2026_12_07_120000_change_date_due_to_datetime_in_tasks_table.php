<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// O prazo da tarefa guarda data e hora (o formulário junta date_due e time_due), e a coluna já foi alterada
// direto no banco de produção para datetime. Esta migration registra a mudança para os bancos novos e os testes.
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getColumnType('tasks', 'date_due') === 'datetime') {
            return;
        }

        Schema::table('tasks', function (Blueprint $table) {
            $table->dateTime('date_due')->change();
        });
    }

    public function down(): void
    {
        // Sem volta: voltar para date apagaria a hora dos prazos.
    }
};
