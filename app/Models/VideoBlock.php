<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'copy_id',
        'order',
        'original_script_text',
        'translated_script_text',
        'video_generation_status',
        'generated_video_path',
        'duration_seconds',
    ];

    /**
     * Um Bloco de Vídeo pertence a um Projeto.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Copy::class);
    }
}