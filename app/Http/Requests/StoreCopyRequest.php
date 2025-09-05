<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

//Validador de request para criar a copy
class StoreCopyRequest extends FormRequest
{
    /**
     * Determina se o usuário está autorizado a fazer esta requisição.
     */
    public function authorize(): bool
    {
        // Em uma API real, você poderia verificar se o usuário está autenticado.
        // Por enquanto, permitiremos a todos.
        return true;
    }

    /**
     * Retorna as regras de validação que se aplicam à requisição.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'produto' => ['required', 'string', 'min:5' , 'max:500'],
            'area' => ['nullable', 'string'],
            'subnicho_ou_publico_especifico' => ['nullable', 'string'],
            'dor_principal' => ['nullable', 'string'],
            'nc_nivel_de_consciencia' => ['nullable', 'string'],
            'gs_grau_de_sofisticacao' => ['nullable', 'string'],
            'emocao_dominante' => ['nullable', 'string'],
            'microtom_emocional' => ['nullable', 'string'],
            'novo_mecanismo_ou_verdade_nao_dita' => ['nullable', 'string'],
            'tom_desejado' => ['nullable', 'string'],
            'formato' => ['nullable', 'string'],
            'objetivo' => ['nullable', 'string'],
            'autoridade' => ['nullable', 'string'],
            'como_gera_confianca_hoje' => ['nullable', 'string'],
        ];
    }
}
