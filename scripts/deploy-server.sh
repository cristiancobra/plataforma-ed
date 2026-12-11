#!/usr/bin/env bash
# Deploy da Plataforma ED no servidor (produção ou teste).
# Executado pelo GitHub Actions via: ssh root@servidor 'DEPLOY_ENV=... bash -s' < scripts/deploy-server.sh
#
# Variáveis:
#   DEPLOY_ENV=production  -> branch master,  https://sciblock.xyz       (padrão)
#   DEPLOY_ENV=teste       -> branch develop, https://teste.sciblock.xyz
#   RUN_MIGRATIONS=true    -> (só produção) autoriza `php artisan migrate --force` quando há migrations novas.
#                             Sem isso, o deploy de produção é cancelado (antes do pull) se houver migrations
#                             novas. No ambiente de teste as migrations rodam sempre, sem pedir.
set -euo pipefail

DEPLOY_ENV="${DEPLOY_ENV:-production}"
RUN_MIGRATIONS="${RUN_MIGRATIONS:-false}"
PHP_FPM="php8.5-fpm"

case "$DEPLOY_ENV" in
    production)
        APP_DIR="/var/www/plataforma/plataforma-ed"
        BRANCH="master"
        DB_NAME="plataforma"
        SITE_URL="https://sciblock.xyz/login"
        BACKUP=true
        ;;
    teste)
        APP_DIR="/var/www/plataforma/plataforma-ed-teste"
        BRANCH="develop"
        DB_NAME="plataforma_teste"
        SITE_URL="https://teste.sciblock.xyz/login"
        BACKUP=false
        RUN_MIGRATIONS=true
        ;;
    *)
        echo "ERRO: DEPLOY_ENV inválido: $DEPLOY_ENV (use production ou teste)"
        exit 1
        ;;
esac

BACKUP_DIR="/var/www/plataforma/backups"
KEEP_CI_BACKUPS=10

echo "/// Ambiente: $DEPLOY_ENV ($APP_DIR, branch $BRANCH)"
cd "$APP_DIR"
PREVIOUS=$(git rev-parse HEAD)
echo "/// Commit atual (rollback): $(git rev-parse --short HEAD)"

echo "/// git fetch..."
git fetch --quiet origin "$BRANCH"

NEW_MIGRATIONS=$(git diff --name-only --diff-filter=A HEAD "origin/$BRANCH" -- database/migrations || true)
if [ -n "$NEW_MIGRATIONS" ]; then
    echo "/// Migrations novas neste deploy:"
    echo "$NEW_MIGRATIONS"
    if [ "$RUN_MIGRATIONS" != "true" ]; then
        echo "ERRO: há migrations novas. Rode o workflow manualmente com run_migrations=true para autorizar."
        exit 1
    fi
fi

if [ "$BACKUP" = "true" ]; then
    echo "/// Backup (banco + uploads) em $BACKUP_DIR..."
    STAMP=$(date +%Y-%m-%d_%H-%M-%S)
    mkdir -p "$BACKUP_DIR"
    mysqldump --single-transaction --routines --triggers "$DB_NAME" | gzip > "$BACKUP_DIR/ci_plataforma_${STAMP}.sql.gz"
    tar -czf "$BACKUP_DIR/ci_plataforma_uploads_${STAMP}.tar.gz" -C "$APP_DIR/storage/app" .
    gzip -t "$BACKUP_DIR/ci_plataforma_${STAMP}.sql.gz"
    tar -tzf "$BACKUP_DIR/ci_plataforma_uploads_${STAMP}.tar.gz" > /dev/null
    ls -lh "$BACKUP_DIR"/ci_plataforma_*"${STAMP}"*
    # mantém só os últimos N backups feitos pelo CI (os manuais não são tocados)
    ls -1t "$BACKUP_DIR"/ci_plataforma_2*.sql.gz 2>/dev/null | tail -n +$((KEEP_CI_BACKUPS + 1)) | xargs -r rm -f
    ls -1t "$BACKUP_DIR"/ci_plataforma_uploads_*.tar.gz 2>/dev/null | tail -n +$((KEEP_CI_BACKUPS + 1)) | xargs -r rm -f
fi

if [ "$DEPLOY_ENV" = "production" ]; then
    echo "/// git pull..."
    git pull --no-edit origin "$BRANCH"
else
    # no teste o código é sempre igual ao develop do GitHub, sem merges locais
    echo "/// git reset --hard origin/$BRANCH..."
    git checkout --quiet -B "$BRANCH" "origin/$BRANCH"
    git reset --hard --quiet "origin/$BRANCH"
fi

echo "/// composer install..."
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction --no-progress

if [ -n "$NEW_MIGRATIONS" ]; then
    echo "/// php artisan migrate --force..."
    php artisan migrate --force
fi

echo "/// Caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache

echo "/// Permissões..."
chown -R root:www-data storage/ bootstrap/cache/
chmod -R 775 storage/ bootstrap/cache/

# reload (e não restart): troca os workers sem derrubar as requisições em andamento e limpa o OPcache.
# O mesmo php-fpm atende produção e teste, então um restart no deploy do teste derrubava a produção.
echo "/// Recarregando $PHP_FPM..."
systemctl reload "$PHP_FPM"
systemctl is-active --quiet "$PHP_FPM"

echo "/// Conferindo $SITE_URL..."
sleep 2
STATUS=$(curl -s -o /dev/null -w "%{http_code}" "$SITE_URL")
if [ "$STATUS" != "200" ]; then
    echo "ERRO: $SITE_URL respondeu HTTP $STATUS. Rollback manual: git reset --hard $PREVIOUS && composer install --no-dev"
    exit 1
fi

echo "/// Deploy concluído: $(git log -1 --format='%h %s') ($SITE_URL -> $STATUS)"
