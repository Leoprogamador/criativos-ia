<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('video_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('copy_id')->constrained()->onDelete('cascade');
            $table->integer('order');
            $table->text('original_script_text');
            $table->text('translated_script_text')->nullable();
            $table->string('video_generation_status')->default('pending');
            $table->string('generated_video_path')->nullable();
            $table->integer('duration_seconds')->default(8);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('video_blocks'); }
};