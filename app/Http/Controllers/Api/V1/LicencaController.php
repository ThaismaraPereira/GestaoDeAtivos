<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use App\Http\Resources\V1\LicencaResource;
use App\Models\Licenca;

class LicencaController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Licenca::class);

        return LicencaResource::collection(Licenca::query()->paginate(25));
    }

    public function show(Licenca $licenca)
    {
        Gate::authorize('view', $licenca);

        return new LicencaResource($licenca);
    }
}
