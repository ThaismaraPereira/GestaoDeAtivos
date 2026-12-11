<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use App\Http\Resources\V1\ChipResource;
use App\Models\Chip;

class ChipController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Chip::class);

        return ChipResource::collection(
            Chip::query()->with('usuario')->paginate(25)
        );
    }

    public function show(Chip $chip)
    {
        Gate::authorize('view', $chip);
        $chip->loadMissing('usuario');

        return new ChipResource($chip);
    }
}
