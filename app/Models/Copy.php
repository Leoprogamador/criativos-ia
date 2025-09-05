<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Copy extends Model
{
    use HasFactory;

    protected $table = 'copy';


    protected $fillable = [
        'product_summary',
        'differentiator',
        'main_promise',
        'tone_of_voice',
        'target_audience',
        'initial_copy',
        'clean_text',
        'visual_script',
        'status',
        'final_video_path',
    ];

    /**
     * Um Projeto tem muitos Blocos de Vídeo.
     */
    public function videoBlocks(): HasMany
    {
        return $this->hasMany(VideoBlock::class)->orderBy('order');
    }
}