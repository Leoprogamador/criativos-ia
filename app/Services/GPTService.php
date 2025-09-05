<?php

namespace App\Services;

use App\Models\Project;
use App\Helpers\Prompts;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Throwable;


class GPTService
{
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        // $this->apiKey = config('services.openai.key');
        $this->apiKey = "";//Sua chave de api aqui
        $this->apiUrl = 'https://api.openai.com/v1/chat/completions';
    }

    public function generateHooks($dados): array
    {
        $produto                       = $dados['produto'] ?? "";
        $area                          = $dados['area'] ?? "";
        $subnichoOuPublicoEspecifico   = $dados['subnicho_ou_publico_especifico'] ?? "";
        $dorPrincipal                  = $dados['dor_principal'] ?? "";
        $ncNivelDeConsciencia          = $dados['nc_nivel_de_consciencia'] ?? "";
        $gsGrauDeSofisticacao          = $dados['gs_grau_de_sofisticacao'] ?? "";
        $emocaoDominante               = $dados['emocao_dominante'] ?? "";
        $microtomEmocional             = $dados['microtom_emocional'] ?? "";
        $novoMecanismoOuVerdadeNaoDita = $dados['novo_mecanismo_ou_verdade_nao_dita'] ?? "";
        $tomDesejado                   = $dados['tom_desejado'] ?? "";
        $formato                       = $dados['formato'] ?? "";
        $objetivo                      = $dados['objetivo'] ?? "";
        $autoridade                    = $dados['autoridade'] ?? "";
        $comoGeraConfiancaHoje         = $dados['como_gera_confianca_hoje'] ?? "";
        $briefingCompleto = <<<BRIEFING
            Briefing -
            Produto: {$produto}
            Área: {$area}
            Subnicho ou público específico: {$subnichoOuPublicoEspecifico}
            Dor principal: {$dorPrincipal}
            NC (Nível de Consciência): {$ncNivelDeConsciencia}
            GS (Grau de Sofisticação): {$gsGrauDeSofisticacao}
            Emoção dominante: {$emocaoDominante}
            Microtom emocional: {$microtomEmocional}
            Novo mecanismo ou verdade não dita: {$novoMecanismoOuVerdadeNaoDita}
            Tom desejado: {$tomDesejado}
            Formato: {$formato}
            Objetivo: {$objetivo}
            Autoridade (anos ou títulos): {$autoridade}
            Como gera confiança hoje?: {$comoGeraConfiancaHoje}
        BRIEFING;

        $promptGeradorDeHooks = Prompts::IAcopyInicial();

        // $response = Http::withToken($this->apiKey)->post($this->apiUrl, [
        //     'model' => 'gpt-4o-mini',
        //     'messages' => [
        //         ['role' => 'system', 'content' => $promptGeradorDeHooks],
        //         ['role' => 'user', 'content' => $briefingCompleto]
        //     ],
        //     'response_format' => ['type' => 'json_object'],
        // ]);

        // if ($response->failed()) {

        //     var_dump($response->json());
        //     Log::error('GPT API call failed for script splitting', $response->json());
        //     throw new \Exception('Failed to split script via GPT.');
        // }

        // $content = $response->json('choices.0.message.content');
        // $decoded = json_decode($content, true);


        // echo "<pre>";
        // print_r($decoded);
        // echo "</pre>";

        $dadosCompletos = [
            'briefing' => [
                'Produto' => 'headset',
                'Área' => 'tecnologia',
                'Subnicho ou público específico' => 'profissionais que trabalham em home office',
                'Dor principal' => 'dificuldade em manter a concentração devido ao barulho externo',
                'NC (Nível de Consciência)' => 'consciente da solução (dispositivos de áudio)',
                'GS (Grau de Sofisticação)' => 'médio (já conhece headsets, procura algo melhor)',
                'Emoção dominante' => 'frustração',
                'Microtom emocional' => 'necessidade de foco e qualidade no trabalho',
                'Novo mecanismo ou verdade não dita' => 'um bom headset pode transformar a experiência de trabalho remoto',
                'Tom desejado' => 'conversacional e acessível',
                'Formato' => 'texto',
                'Objetivo' => 'vender headsets com cancelamento de ruído',
                'Autoridade (anos ou títulos)' => '5 anos no mercado de tecnologia de áudio',
                'Como gera confiança hoje?' => 'por meio de avaliações positivas e recomendações de usuários'
            ],
            'hooks' => [
                'Profissionais que trabalham em home office e estão exaustos de tentar se concentrar com barulhos ao redor, só desejam um headset que realmente faça a diferença na hora de focar.',
                'Trabalhadores remotos que já tentaram diversos headsets mas continuam lutando contra o ruído externo, sabem que precisam de algo mais eficaz para manter a produtividade sem distrações.',
                'Quem passa horas em chamadas de vídeo em home office, mas se sente frustrado porque o barulho dos familiares ou vizinhos atrapalha, precisa de um headset que ofereça verdadeira imersão e silêncio.'
            ]
        ];

        // $hooks = $dadosCompletos['hooks'];
        // $briefingIA = $dadosCompletos['briefing'];

        return $dadosCompletos;
    }

    public function generateCopyInicial(string $prompt): string
    {
        return 'Você quer ter controle total da sua saúde? O SmartWatch Pro chegou para revolucionar sua rotina. Com monitoramento 24 horas de batimentos cardíacos, qualidade do sono e níveis de stress, você terá dados precisos na palma da sua mão. O GPS integrado acompanha todos os seus treinos, enquanto a bateria de 30 dias elimina a preocupação com carregamento diário. Resistente à água até 50 metros, é o companheiro perfeito para qualquer atividade. Resultados reais, dados precisos, vida mais saudável. Aproveite nossa oferta limitada com 50% de desconto e transforme sua rotina hoje mesmo!';
    }













    public function generateVisualScript(string $prompt): string
    {
        return 'Ei, você aí! Cansado de não saber como anda sua saúde? Olha só, eu vou te mostrar algo que vai mudar sua vida: o SmartWatch Pro. Escuta isso: ele monitora seus batimentos, seu sono, seu stress, tudo isso 24 horas por dia! E não para por aí... Tem GPS integrado pra você não se perder nunca mais nos seus treinos. Ah, e sabe o que é melhor? A bateria dura 30 dias! Isso mesmo, 30 dias! Você pode até nadar com ele porque é resistente à água até 50 metros. Olha, eu vou ser direto com você: dados precisos, resultados reais, vida mais saudável. E hoje, só hoje, você leva com 50% de desconto! Não perde essa chance de transformar sua rotina!';
    }

    public function generateBlocksScripts(string $visualScript, int $maxBlocks, int $duration): array
    {
        // Este prompt é crucial. Ele instrui a IA a formatar a saída como um JSON válido.
        $prompt = "Divida o seguinte roteiro de vídeo em um máximo de {$maxBlocks} cenas. Cada cena deve ter uma duração visual aproximada de {$duration} segundos. Sua resposta DEVE ser um array JSON contendo strings, onde cada string é o texto de uma cena. Não inclua nenhum texto ou formatação fora do array JSON. Roteiro: \"{$visualScript}\"";

        // --- SIMULAÇÃO ---
        // A chamada real para a API do OpenAI seria assim:
        /*
        $response = Http::withToken($this->apiKey)->post($this->apiUrl, [
            'model' => 'gpt-4', // ou o modelo que você preferir
            'messages' => [
                ['role' => 'system', 'content' => 'Você é um assistente que retorna apenas respostas em formato JSON.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'response_format' => ['type' => 'json_object'], // Força a saída em JSON nos modelos mais recentes
        ]);

        if ($response->failed()) {
            Log::error('GPT API call failed for script splitting', $response->json());
            throw new \Exception('Failed to split script via GPT.');
        }

        $content = $response->json('choices.0.message.content');
        // O GPT pode retornar o array dentro de uma chave, ex: {"cenas": [...]}. Precisamos tratar isso.
        $decoded = json_decode($content, true);
        
        // Retorna o primeiro array que encontrar no JSON, ou um array vazio se falhar.
        return is_array($decoded) ? array_shift($decoded) : [];
        */

        // Retorno simulado para fins de teste:
        return [
            "CENA 1: O SmartWatch Pro! Escuta isso: ele monitora seus batimentos, seu sono, seu stress, tudo isso 24 horas por dia!",
            "CENA 2: E não para por aí... Tem GPS integrado pra você não se perder nunca mais nos seus treinos.",
            "CENA 3: Ah, e sabe o que é melhor? A bateria dura 30 dias! Isso mesmo, 30 dias! Você pode até nadar com ele.",
            "CENA 4: Olha, eu vou ser direto com você: dados precisos, resultados reais, vida mais saudável.'."
        ];
    }

    public function translateBulk(array $textsArray, string $targetLanguage): array
    {
        // Converte o array PHP em uma string JSON para enviar no prompt
        $jsonTexts = json_encode($textsArray);

        // Prompt otimizado para tradução em lote e resposta estruturada
        $prompt = "You will receive a JSON array of strings. Translate each string in the array to {$targetLanguage}. Your response MUST be a single, valid JSON array containing the translated strings. The order of the translated strings in your response array must exactly match the order of the original strings in the input array. Do not include any other text, explanations, or formatting outside of the final JSON array. Here is the JSON array: {$jsonTexts}";

        // --- SIMULAÇÃO ---
        // A chamada real para a API do OpenAI seria assim:
        /*
        $response = Http::withToken($this->apiKey)->post($this->apiUrl, [
            'model' => 'gpt-4',
            'messages' => [
                ['role' => 'user', 'content' => $prompt]
            ],
            // A melhor prática seria forçar a resposta em JSON se o modelo suportar
            // 'response_format' => ['type' => 'json_object'], 
        ]);

        if ($response->failed()) {
            throw new \Exception('GPT API call failed for bulk translation.');
        }

        $content = $response->json('choices.0.message.content');
        $translatedArray = json_decode($content, true);

        // Validação básica para garantir que a resposta é um array
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($translatedArray)) {
            throw new \Exception('Failed to decode a valid JSON array from GPT response.');
        }

        return $translatedArray;
        */

        // Retorno simulado para fins de teste:
        $translatedTexts = [];
        foreach ($textsArray as $text) {
            $translatedTexts[] = "[Translated to {$targetLanguage}] " . $text;
        }
        return $translatedTexts;
    }
}
