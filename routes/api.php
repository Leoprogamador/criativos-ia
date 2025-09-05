<?php

// routes/api.php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CopyController;
use App\Http\Controllers\Api\VideoBlockController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aqui é onde você pode registrar as rotas da API para sua aplicação.
|
*/

// Rotas de Projetos
Route::prefix('copy')->name('copy.')->controller(CopyController::class)->group(function () {

    
    Route::post('/generate-hooks', 'generateHooks')->name('generateHooks');

    // Retorna o status e os dados de um projeto, incluindo seus blocos
    Route::get('/{copy}', 'show')->name('show');

    // Fase 2: Disparar a divisão do roteiro em blocos
    Route::post('/{copy}/clean-text', 'cleanText')->name('clean-text');

    // Fase 3: Disparar a divisão do roteiro em blocos
    Route::post('/{copy}/visual-script', 'visualScript')->name('visual-script');

    // Fase 4: Disparar a divisão do roteiro em blocos
    Route::post('/{copy}/generate-blocks', 'generateBlocks')->name('generate-blocks');

    // Fase 5: Disparar a tradução de um ou mais blocos
    Route::post('/{copy}/translate-all-blocks', 'translateAllBlocks')->name('translate-all-blocks');



    // Fase 7: Disparar a compilação do vídeo final
    // Route::post('/{copy}/compile-video', 'compileVideo')->name('compile-video');
});

// Rotas de Blocos de Vídeo
Route::prefix('blocks')->name('blocks.')->controller(VideoBlockController::class)->group(function () {

    // Fase 6 (Geração): Disparar a geração de vídeo para um único bloco
    Route::post('/{videoBlock}/generate-video', 'generateVideo')->name('generate-video');
});

// (Opcional) Endpoint de Webhook para receber a notificação da VEO 3
// Route::post('/webhooks/veo3-completed', [VideoWebhookController::class, 'handleVeo3Completion']);
