#!/bin/sh
# Prepara o Laravel a cada start: migrations, caches e o scheduler em segundo plano.
set -e
cd /var/www/html
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/private
chown -R www-data:www-data storage bootstrap/cache

# Demo isolada: sem MySQL. Gera o modelo SQLite e só limpa cópias inativas
# (nenhuma rotina do scheduler roda sobre dados de visitantes).
if [ "$DEMO_ISOLADO" = "true" ]; then
  php artisan demo:template
  chown -R www-data:www-data storage
  php artisan optimize
  su -s /bin/sh www-data -c 'while true; do php artisan demo:limpar; sleep 900; done' >/proc/1/fd/1 2>&1 &
  exec "$@"
fi

# Espera o banco aceitar conexões (até ~60 s).
i=0
until php artisan db:show >/dev/null 2>&1; do
  i=$((i+1)); [ "$i" -ge 30 ] && { echo "banco indisponível" >&2; exit 1; }
  sleep 2
done

php artisan migrate --force
# Primeira subida em ambiente de demonstração: popula dados de exemplo.
if [ "$APP_ENV" = "demo" ] && [ "$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tail -1)" = "0" ]; then
  php artisan db:seed --force
fi
php artisan storage:link >/dev/null 2>&1 || true
php artisan optimize

# Scheduler (alertas, revogações agendadas, backup) no mesmo container.
su -s /bin/sh www-data -c 'php artisan schedule:work' >/proc/1/fd/1 2>&1 &

exec "$@"
