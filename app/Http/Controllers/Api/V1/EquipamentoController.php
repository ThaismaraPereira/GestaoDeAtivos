<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use App\Http\Resources\V1\EquipamentoResource;
use App\Models\Equipamento;
use Illuminate\Http\Request;

class EquipamentoController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Equipamento::class);

        $query = Equipamento::query()->with(['tipo', 'usuario']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('tipo_id')) {
            $query->where('tipo_id', (int) $request->input('tipo_id'));
        }

        if ($request->filled('busca')) {
            $termo = $request->input('busca');
            $query->where(function ($q) use ($termo) {
                $q->where('patrimonio', 'like', "%{$termo}%")
                  ->orWhere('marca', 'like', "%{$termo}%")
                  ->orWhere('modelo', 'like', "%{$termo}%")
                  ->orWhere('numero_serie', 'like', "%{$termo}%");
            });
        }

        return EquipamentoResource::collection($query->paginate(25));
    }

    public function show(Equipamento $equipamento)
    {
        Gate::authorize('view', $equipamento);
        $equipamento->loadMissing(['tipo', 'usuario']);

        return new EquipamentoResource($equipamento);
    }

    public function updateStatus(Request $request, Equipamento $equipamento)
    {
        Gate::authorize('update', $equipamento);

        $dados = $request->validate([
            'status'     => 'required|in:disponivel,em_uso,manutencao,descartado,aguardando_avaliacao',
            'usuario_id' => 'nullable|required_if:status,em_uso|prohibited_if:status,disponivel,descartado,aguardando_avaliacao|exists:users,id',
        ]);

        $equipamento->update([
            'status'     => $dados['status'],
            'usuario_id' => $dados['usuario_id'] ?? null,
        ]);

        $equipamento->loadMissing(['tipo', 'usuario']);

        return new EquipamentoResource($equipamento);
    }
}
