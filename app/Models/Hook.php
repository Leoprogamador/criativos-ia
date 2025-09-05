<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hook extends Model
{
    use HasFactory;

    /**
     * O nome da tabela associada com o model.
     *
     * @var string
     */
    protected $table = 'hooks';

    /**
     * Os atributos que podem ser atribuídos em massa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'ad_creative_id', // Chave estrangeira para ligar ao AdCreative
        'text', // O conteúdo do hook
    ];
    
    /**
     * Define que o timestamp não é necessário para este model.
     *
     * @var bool
     */
    public $timestamps = false;


    /**
     * Um Hook pertence a um Criativo de Anúncio.
     */
    public function adCreative(): BelongsTo
    {
        return $this->belongsTo(AdCreative::class);
    }
}