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
        Schema::create('hooks', function (Blueprint $table) {
            $table->id();

            // Cria a chave estrangeira e a restrição do banco de dados
            $table->foreignId('ad_creative_id')
                ->constrained('ad_creatives') // Aponta para a tabela 'ad_creatives'
                ->onDelete('cascade'); // Se um criativo for deletado, seus hooks também serão

            $table->text('text'); // Coluna para o texto do hook

            // Note que não incluímos $table->timestamps() aqui,
            // pois definimos no Model Hook que não usaríamos timestamps.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hooks');
    }
};
