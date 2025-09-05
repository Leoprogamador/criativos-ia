<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\CompileFinalVideo;
use App\Jobs\ProcessCopyInitialPhases;
use App\Http\Requests\StoreCopyRequest; // <-- Importe a nova request
use App\Jobs\SplitScriptIntoBlocks;
use App\Models\Copy;
use App\Services\GPTService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\AdCreative;

use Throwable;

class CopyController extends Controller
{
    /**
     * Fase 1: Cria um novo projeto
     */
    public function generateHooks(StoreCopyRequest $request, GPTService $gptService): JsonResponse
    {
        $dados = $request->validated();
        $dadosCompletos = $gptService->generateHooks($dados);

        $hooks = $dadosCompletos['hooks'];
        $briefingIA = $dadosCompletos['briefing'];

        // Variável para armazenar o criativo que será criado
        $adCreative = null;

        try {
            // 2. Usar uma transaction para garantir a integridade dos dados
            DB::transaction(function () use ($briefingIA, $hooks, &$adCreative) {

                // 3. Mapear os dados do briefing da IA para as colunas do banco
                // Isso é necessário porque as chaves do array não são iguais aos nomes das colunas
                $mappedData = [
                    'produto' => $briefingIA['Produto'] ?? null,
                    'area' => $briefingIA['Área'] ?? null,
                    'publico_alvo' => $briefingIA['Subnicho ou público específico'] ?? null,
                    'dor_principal' => $briefingIA['Dor principal'] ?? null,
                    'nivel_consciencia' => $briefingIA['NC (Nível de Consciência)'] ?? null,
                    'grau_sofisticacao' => $briefingIA['GS (Grau de Sofisticação)'] ?? null,
                    'emocao_dominante' => $briefingIA['Emoção dominante'] ?? null,
                    'microtom_emocional' => $briefingIA['Microtom emocional'] ?? null,
                    'novo_mecanismo' => $briefingIA['Novo mecanismo ou verdade não dita'] ?? null,
                    'tom_desejado' => $briefingIA['Tom desejado'] ?? null,
                    'formato' => $briefingIA['Formato'] ?? null,
                    'objetivo' => $briefingIA['Objetivo'] ?? null,
                    'autoridade' => $briefingIA['Autoridade (anos ou títulos)'] ?? null,
                    'gerador_confianca' => $briefingIA['Como gera confiança hoje?'] ?? null,
                    // 'status' terá o valor padrão 'draft' definido na migration
                ];

                // 4. Criar o registro principal na tabela 'ad_creatives'
                $adCreative = AdCreative::create($mappedData);

                // 5. Criar os hooks relacionados usando o relacionamento Eloquent
                if (!empty($hooks)) {
                    foreach ($hooks as $hookText) {
                        // O método create() no relacionamento já preenche o 'ad_creative_id' automaticamente
                        $adCreative->hooks()->create(['text' => $hookText]);
                    }
                }
            });

            // Retorna uma resposta de sucesso com os dados e o ID do projeto criado.
            return response()->json([
                'message' => 'Criativo e hooks salvos com sucesso.',
                'id' => $adCreative->id, // Id do projeto criado....
                'hooks' => $hooks,
            ], 200);
        } catch (\Exception $e) {
            // Em caso de erro em qualquer ponto da transaction, captura a exceção
            // Você pode querer logar o erro para depuração
            // Log::error('Erro ao criar AdCreative: ' . $e->getMessage());

            return response()->json([
                'message' => 'Ocorreu um erro ao salvar os dados. Tente novamente.',
                'error' => $e->getMessage() // Opcional: enviar a mensagem de erro em ambiente de dev
            ], 500);
        }
    }

    public function cleanText(Request $request, Copy $copy,  GPTService $gptService): JsonResponse
    {
        $initial_copy = $copy->initial_copy;
        $clean_text = $gptService->generateCleanText($initial_copy);

        $copy->update(['clean_text' => $clean_text]);

        return response()->json([
            'message' => 'Criativo limpo com sucesso.',
            'clean_text' => $clean_text,
            'project_id' => $copy->id
        ], 200);
    }

    public function visualScript(Request $request, Copy $copy,  GPTService $gptService): JsonResponse
    {
        $clean_text = $copy->clean_text;
        $visual_script = $gptService->generateVisualScript($clean_text);

        $copy->update(['visual_script' => $visual_script]);

        return response()->json([
            'message' => 'Script Visual Gerado com sucesso.',
            'clean_text' => $clean_text,
            'project_id' => $copy->id
        ], 200);
    }

    public function generateBlocks(Request $request, Copy $copy, GPTService $gptService): JsonResponse
    {
        // 1. Validação inicial e obtenção de dados
        if (empty($copy->visual_script)) {
            return response()->json(['message' => 'O roteiro visual ainda não foi gerado.'], 422);
        }

        // Pega os parâmetros da requisição validada ou usa valores padrão
        // $maxBlocks = $request->validated('max_blocks', 4);
        // $blockDuration = $request->validated('block_duration', 8);

        $maxBlocks = 4;
        $blockDuration = 8;

        try {
            // 2. Chama o serviço da IA para dividir o roteiro
            // $copy->update(['status' => 'splitting_script']);

            $scriptBlocks = $gptService->generateBlocksScripts(
                $copy->visual_script,
                $maxBlocks,
                $blockDuration
            );

            if (empty($scriptBlocks)) {
                throw new \Exception('A IA não retornou blocos de roteiro válidos.');
            }

            // 3. Salva os novos blocos no banco de dados dentro de uma transação
            DB::transaction(function () use ($scriptBlocks, $copy, $blockDuration) {
                // Primeiro, apaga blocos antigos para evitar duplicatas
                $copy->videoBlocks()->delete();

                // Itera sobre os textos retornados pela IA e cria os registros
                foreach ($scriptBlocks as $index => $scriptText) {
                    $copy->videoBlocks()->create([
                        'order' => $index + 1,
                        'original_script_text' => $scriptText,
                        'video_generation_status' => 'pending',
                        'duration_seconds' => $blockDuration,
                    ]);
                }
            });

            // 4. Atualiza o status final e prepara a resposta de sucesso
            // $copy->update(['status' => 'blocks_ready']);

            return response()->json([
                'message' => 'Blocos gerados com sucesso.',
                'blocks' => $copy->videoBlocks()->get() // Retorna os blocos recém-criados
            ], 200); // 200 OK para uma operação síncrona bem-sucedida

        } catch (Throwable $e) {
            // 5. Em caso de qualquer erro, atualiza o status para falha e retorna um erro 500
            // $copy->update(['status' => 'split_failed']);

            return response()->json([
                'message' => 'Ocorreu um erro ao gerar os blocos de roteiro.',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }

    public function translateAllBlocks(Request $request, Copy $copy, GptService $gptService): JsonResponse
    {
        $targetLanguage = "English";

        // 1. Pega todos os blocos do projeto que precisam de tradução
        $blocksToTranslate = $copy->videoBlocks;

        if ($blocksToTranslate->isEmpty()) {
            return response()->json(['message' => 'Este projeto não possui blocos para traduzir.'], 404);
        }

        // 2. Prepara um array apenas com os textos originais
        $originalTexts = $blocksToTranslate->pluck('original_script_text')->all();

        try {
            // 3. Chama o serviço UMA ÚNICA VEZ com todos os textos
            $translatedTexts = $gptService->translateBulk($originalTexts, $targetLanguage);

            // 4. Validação crucial: o número de traduções deve ser igual ao de originais
            if (count($originalTexts) !== count($translatedTexts)) {
                throw new \Exception('A resposta da IA não correspondeu ao número de blocos enviados.');
            }

            // 5. Atualiza todos os blocos no banco de dados
            DB::transaction(function () use ($blocksToTranslate, $translatedTexts) {
                foreach ($blocksToTranslate as $index => $block) {
                    $block->update([
                        'translated_script_text' => $translatedTexts[$index]
                    ]);
                }
            });

            // 6. Retorna a resposta de sucesso com os dados atualizados
            return response()->json([
                'message' => 'Todos os blocos foram traduzidos com sucesso.',
                'blocks' => $copy->videoBlocks()->get() // Recarrega os blocos do DB
            ], 200);
        } catch (Throwable $e) {

            return response()->json([
                'message' => 'Ocorreu um erro ao traduzir os blocos.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Copy $Copy): JsonResponse
    {
        $Copy->load('videoBlocks'); // Carrega os blocos junto
        return response()->json($Copy);
    }

    public function compileVideo(Copy $Copy): JsonResponse
    {
        // Lógica para verificar se todos os blocos estão prontos...

        // CompileFinalVideo::dispatch($project);

        return response()->json([
            'message' => 'Final video compilation has been initiated.'
        ], 202);
    }
}
