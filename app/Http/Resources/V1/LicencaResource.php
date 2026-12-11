<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LicencaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'software'          => $this->software,
            'versao'            => $this->versao,
            'tipo'              => $this->tipo,
            // chave NUNCA é exposta — protegida pelo $hidden do modelo
            'quantidade_total'  => $this->quantidade_total,
            'quantidade_em_uso' => $this->quantidade_em_uso,
            'fornecedor'        => $this->fornecedor,
            'data_aquisicao'    => $this->data_aquisicao?->toIso8601String(),
            'validade'          => $this->validade?->toIso8601String(),
            'valor'             => $this->valor,
            'observacoes'       => $this->observacoes,
            'created_at'        => $this->created_at?->toIso8601String(),
            'updated_at'        => $this->updated_at?->toIso8601String(),
        ];
    }
}
