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
        Schema::create('ad_creatives', function (Blueprint $table) {
            $table->id();
            $table->string('produto')->nullable();
            $table->string('area')->nullable();
            $table->string('publico_alvo')->nullable();
            $table->text('dor_principal')->nullable();
            $table->string('nivel_consciencia')->nullable();
            $table->string('grau_sofisticacao')->nullable();
            $table->string('emocao_dominante')->nullable();
            $table->string('microtom_emocional')->nullable();
            $table->text('novo_mecanismo')->nullable();
            $table->string('tom_desejado')->nullable();
            $table->string('formato')->nullable();
            $table->text('objetivo')->nullable();
            $table->string('autoridade')->nullable();
            $table->text('gerador_confianca')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps(); // Cria as colunas created_at e updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_creatives');
    }
};
