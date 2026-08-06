<?php

namespace App\Http\Controllers;

use App\Models\Candidatura;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CandidaturaCurriculoController extends Controller
{
    /**
     * Download autorizado do currículo — arquivo fica em disco privado,
     * nunca exposto por URL pública direta (STRIDE: Information Disclosure).
     */
    public function __invoke(Candidatura $candidatura): StreamedResponse
    {
        Gate::authorize('view', $candidatura);

        abort_unless($candidatura->curriculo_path, 404);
        abort_unless(Storage::disk('local')->exists($candidatura->curriculo_path), 404);

        return Storage::disk('local')->download(
            $candidatura->curriculo_path,
            "curriculo-{$candidatura->nome}.pdf"
        );
    }
}
