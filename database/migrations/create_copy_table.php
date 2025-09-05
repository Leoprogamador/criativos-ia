<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('copy', function (Blueprint $table) {
            $table->id();
            $table->text('product_summary');
            $table->text('differentiator');
            $table->text('main_promise');
            $table->string('tone_of_voice');
            $table->string('target_audience');
            $table->text('initial_copy')->nullable();
            $table->text('clean_text')->nullable();
            $table->text('visual_script')->nullable();
            $table->string('status')->default('pending');
            $table->string('final_video_path')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('copy'); }
};