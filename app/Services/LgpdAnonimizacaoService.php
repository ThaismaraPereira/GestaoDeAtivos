<?php

namespace App\Services;

use App\Models\Candidatura;
use Illuminate\Support\Facades\Storage;

class LgpdAnonimizacaoService
{
    /**
     * Anonimiza os dados pessoais de uma candidatura (LGPD art. 16, IV):
     * remove o currículo do disco e substitui os dados de identificação
     * por valores neutros, preservando o registro apenas para fins
     * estatísticos e de auditoria (sem possibilidade de reidentificação).
     */
    public static function anonimizarCandidatura(Candidatura $candidatura, string $motivo): void
    {
        if ($candidatura->nome === 'Candidato anonimizado') {
            return; // já anonimizada
        }

        if ($candidatura->curriculo_path) {
            Storage::disk('local')->delete($candidatura->curriculo_path);
        }

        AuditLogService::atualizar($candidatura, [
            'nome'           => 'Candidato anonimizado',
            'email'          => "anonimizado+{$candidatura->id}@removido.local",
            'telefone'       => null,
            'curriculo_path' => null,
            'observacoes'    => null,
        ], "anonimizar:{$motivo}");
    }
}
