<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateVideoFromBlock;
use App\Jobs\TranslateBlock;
use App\Models\VideoBlock;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class VideoBlockController extends Controller
{

    /**
     * Fase 6 (Geração): Inicia a geração de vídeo para um bloco.
     */
    public function generateVideo(VideoBlock $videoBlock): JsonResponse
    {
        // GenerateVideoFromBlock::dispatch($videoBlock);

        $url_fake = "www.google.com/fake_video";

        $videoBlock->update(
            [
                'generated_video_path' => $url_fake,
                'video_generation_status' => "created",
            ]
        );




        return response()->json([
            'message' => 'Video for the block has been created.'
        ], 202);
    }
}
