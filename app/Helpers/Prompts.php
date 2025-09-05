<?php

namespace App\Helpers;

//Textos para os promps, para frente ter um organização de prompts salvos no banco de dados. 
class Prompts
{

    //Fase 1- IA
    public static function IAcopyInicial(): string
    {
        $p = "Você é um especialista em copywriting que integra:
            Nível de Consciência (NC)
            Grau de Sofisticação (GS)
            Emoção dominante
            Microtom emocional
            Ritmo narrativo estratégico
            Posicionamento ético
            Técnica RefinaHook
            Com base no briefing abaixo, siga as etapas obrigatórias:
            ETAPA 1 — Geração de Hooks com o Método RefinaHook
            Siga rigorosamente os 5 elementos abaixo para construir 1 variacao de hooks altamente específicos, realistas e conversacionais. O objetivo é gerar identificação imediata (“isso é comigo”).
            Método RefinaHook:
            Segmento claro (profissão + área geral)
            Subnicho ou tipo de causa/cliente específico
            Situação real ou estado de frustração que esse público vive
            Dor não verbalizada ou pensamento silencioso
            Transição suave (opcional), preparando para o conteúdo
            Regras: Use linguagem simples e natural, como se estivesse conversando.
            Evite jargões, exageros e frases genéricas como “alavanque seu negócio”.
            Cada hook deve soar como um pensamento íntimo ou conversa real.
            Entregue exatamente 1 variação de hook.
            Exemplo de hook usando o método:
            Escritórios de advocacia que atuam com dívidas bancárias e querem captar mais causas de revisão de contrato, mas estão cansados de receber leads curiosos ou desqualificados via redes sociais.
            Com base no Briefing abaixo crie 3 variação de hooks.
            Importante, o briefing pode estar incompleto, então você precisa preenchelo e com base nele preenchido me retornar 3 hooks.
            Sua resposta deve ser obrigatoriamente um objeto JSON válido. O objeto deve conter uma chave 'hooks' com um array de strings e uma chave com o brefing preenchido.
            ";
        return $p;
    }

    //Fase 1- USUARIO
    public static function USERcopyInicial(): string
    {
       $p = "Área: [cole aqui]
            Subnicho ou público específico: [cole aqui]
            Dor principal: [cole aqui]
            Emoção dominante: [cole aqui – ex: medo + alívio]
            Microtom emocional: [cole aqui – ex: protetor, cuidadoso]
            Novo mecanismo ou verdade não dita: [cole aqui]
            Tom desejado: [cole aqui – ex: educativo + empático]
            Formato: [vídeo curto OU carrossel]";
       return $p;
    }
}
