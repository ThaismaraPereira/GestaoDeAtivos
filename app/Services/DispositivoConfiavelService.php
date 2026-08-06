<?php

namespace App\Services;

use App\Models\DispositivoConfiavel;
use App\Models\User;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

/**
 * RNF03 mantém o 2FA obrigatório para perfis sensíveis — este serviço não
 * torna o 2FA opcional, apenas evita repeti-lo a cada login já verificado
 * no mesmo navegador, guardando um token de dispositivo confiável por até
 * 30 dias (opt-in do usuário, marcado no desafio de 2FA).
 */
class DispositivoConfiavelService
{
    private const DIAS_VALIDADE = 30;

    private static function nomeCookie(User $user): string
    {
        return "dispositivo_confiavel_{$user->id}";
    }

    /**
     * Verifica se o navegador atual já tem um dispositivo confiável válido
     * para este usuário (cookie presente + hash correspondente não expirado
     * no banco). Atualiza "último uso" quando encontra um registro válido.
     */
    public static function estaConfiavel(User $user): bool
    {
        $token = request()->cookie(self::nomeCookie($user));

        if (! $token) {
            return false;
        }

        $dispositivo = DispositivoConfiavel::query()
            ->where('usuario_id', $user->id)
            ->where('token_hash', hash('sha256', $token))
            ->where('expira_em', '>', now())
            ->first();

        if (! $dispositivo) {
            return false;
        }

        $dispositivo->update(['ultimo_uso_em' => now()]);

        return true;
    }

    /**
     * Marca o navegador atual como confiável: gera um token aleatório,
     * grava o hash no banco (RNF03: o segredo em si nunca é persistido)
     * e envia um cookie assinado/criptografado pelo Laravel ao usuário.
     */
    public static function confiar(User $user): void
    {
        $token = Str::random(64);

        DispositivoConfiavel::create([
            'usuario_id' => $user->id,
            'token_hash' => hash('sha256', $token),
            'user_agent' => substr((string) request()->userAgent(), 0, 255),
            'ip' => request()->ip(),
            'expira_em' => now()->addDays(self::DIAS_VALIDADE),
        ]);

        Cookie::queue(
            self::nomeCookie($user),
            $token,
            60 * 24 * self::DIAS_VALIDADE,
            httpOnly: true,
        );

        AuditLogService::registrar('confiar_dispositivo', $user, null, ['user_agent' => request()->userAgent()]);
    }

    public static function revogar(DispositivoConfiavel $dispositivo): void
    {
        AuditLogService::registrar('revogar_dispositivo_confiavel', $dispositivo, $dispositivo->toArray(), null);

        $dispositivo->delete();
    }

    public static function revogarTodos(User $user): void
    {
        AuditLogService::registrar('revogar_todos_dispositivos_confiaveis', $user, null, null);

        $user->dispositivosConfiaveis()->delete();
    }
}
