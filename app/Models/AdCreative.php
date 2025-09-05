<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdCreative extends Model
{
    use HasFactory;

    /**
     * O nome da tabela associada com o model.
     *
     * @var string
     */
    protected $table = 'ad_creatives';

    /**
     * Os atributos que podem ser atribuídos em massa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'produto',
        'area',
        'publico_alvo', // Corresponde a 'Subnicho ou público específico'
        'dor_principal',
        'nivel_consciencia', // Corresponde a 'NC (Nível de Consciência)'
        'grau_sofisticacao', // Corresponde a 'GS (Grau de Sofisticação)'
        'emocao_dominante',
        'microtom_emocional',
        'novo_mecanismo', // Corresponde a 'Novo mecanismo ou verdade não dita'
        'tom_desejado',
        'formato',
        'objetivo',
        'autoridade',
        'gerador_confianca', // Corresponde a 'Como gera confiança hoje?'
        'status', // Adicionado como um campo útil para controle de fluxo
    ];

    /**
     * Um Criativo de Anúncio tem muitos Hooks.
     */
    public function hooks(): HasMany
    {
        return $this->hasMany(Hook::class);
    }
}