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
            $table->decimal('preco',10,2)->nullable();
            $table->decimal('peso',8,2);
            $table->boolean('ativo');
            $table->timestamps();

            $table->foreignId('produto_id')
                ->constrained()
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('cor_id')
                ->constrained('cores')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('tamanho_id')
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
