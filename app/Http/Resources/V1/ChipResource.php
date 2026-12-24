<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChipResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'numero'          => $this->numero,
            'operadora'       => $this->operadora,
            'iccid'           => $this->iccid,
            'status'          => $this->status,
            'equipamento_id'  => $this->equipamento_id,
            'usuario'         => $this->whenLoaded('usuario', fn () => [
                'id'   => $this->usuario->id,
                'nome' => $this->usuario->name,
            ]),
            'plano'           => $this->plano,
            'valor_mensal'    => $this->valor_mensal,
            'data_ativacao'   => $this->data_ativacao?->toIso8601String(),
            'contrato_inicio' => $this->contrato_inicio?->toIso8601String(),
            'fidelidade_ate'  => $this->fidelidade_ate?->toIso8601String(),
            'multa_cancelamento' => $this->multa_cancelamento,
            'observacoes'     => $this->observacoes,
            'created_at'      => $this->created_at?->toIso8601String(),
            'updated_at'      => $this->updated_at?->toIso8601String(),
        ];
    }
}
