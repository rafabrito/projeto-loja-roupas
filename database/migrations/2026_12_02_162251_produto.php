<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_produto', 50);
            $table->string('descricao', 200);
            $table->string('genero', 50);
            $table->decimal('preco',10,2);
            $table->boolean('em_destaque');
            $table->boolean('visivel');
            $table->timestamp('deleted_at');
            $table->timestamps();

            $table->foreignId('categoria_id')
                ->constrained()
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
