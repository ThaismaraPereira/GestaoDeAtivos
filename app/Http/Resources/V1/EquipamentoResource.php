<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EquipamentoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'patrimonio'     => $this->patrimonio,
            'tipo'           => $this->whenLoaded('tipo', fn () => [
                'id'   => $this->tipo->id,
                'nome' => $this->tipo->nome,
            ]),
            'marca'          => $this->marca,
            'modelo'         => $this->modelo,
            'numero_serie'   => $this->numero_serie,
            'status'         => $this->status,
            'usuario'        => $this->whenLoaded('usuario', fn () => [
                'id'   => $this->usuario->id,
                'nome' => $this->usuario->name,
                'email' => $this->usuario->email,
            ]),
            'data_aquisicao' => $this->data_aquisicao?->toIso8601String(),
            'valor_aquisicao' => $this->valor_aquisicao,
            'garantia_ate'   => $this->garantia_ate?->toIso8601String(),
            'observacoes'    => $this->observacoes,
            'created_at'     => $this->created_at?->toIso8601String(),
            'updated_at'     => $this->updated_at?->toIso8601String(),
        ];
    }
}
