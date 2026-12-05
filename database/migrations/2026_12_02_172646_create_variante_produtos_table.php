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
        Schema::create('variante_produtos', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 50);
            $table->string('tamanho', 2);
            $table->string('nome_cor', 20);
            $table->string('hex_cor', 10);
            $table->string('imagem', 200);
            $table->decimal('preco',10,2)->nullable();
            $table->integer('stock');
            $table->timestamps();

            $table->foreignId('produto_id')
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
        Schema::dropIfExists('variante_produtos');
    }
};
