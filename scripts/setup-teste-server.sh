#!/usr/bin/env bash
# Monta (ou atualiza os dados do) ambiente de teste https://teste.sciblock.xyz no servidor de produção.
# Rodar como root no servidor:
#
#   bash setup-teste-server.sh             -> instalação inicial: clona o repo (branch develop), cria .env,
#                                             copia banco + uploads da produção, cria vhost nginx + HTTPS
#   bash setup-teste-server.sh --refresh   -> só recopia banco + uploads da produção para o teste
#                                             (apaga os dados atuais do teste)
#
# O ambiente de teste é uma CÓPIA FIEL da produção (dados reais de clientes). Para não afetar clientes,
# o .env do teste manda e-mails para o log (MAIL_MAILER=log) em vez de enviá-los.
set -euo pipefail

PROD_DIR="/var/www/plataforma/plataforma-ed"
TESTE_DIR="/var/www/plataforma/plataforma-ed-teste"
PROD_DB="plataforma"
TESTE_DB="plataforma_teste"
DOMAIN="teste.sciblock.xyz"
BRANCH="develop"
PHP_FPM="php8.5-fpm"
VHOST="/etc/nginx/sites-available/$DOMAIN"

MODE="${1:-install}"

copy_data() {
    echo "/// Copiando banco $PROD_DB -> $TESTE_DB..."
    mysql -e "DROP DATABASE IF EXISTS \`$TESTE_DB\`; CREATE DATABASE \`$TESTE_DB\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    mysqldump --single-transaction --routines --triggers "$PROD_DB" | mysql "$TESTE_DB"

    echo "/// Copiando uploads (storage/app)..."
    mkdir -p "$TESTE_DIR/storage/app"
    rsync -a --delete "$PROD_DIR/storage/app/" "$TESTE_DIR/storage/app/"
}

finish_app() {
    cd "$TESTE_DIR"
    php artisan migrate --force
    php artisan storage:link --force
    php artisan cache:clear
    php artisan config:cache
    php artisan route:cache
    php artisan view:clear
    chown -R root:www-data storage/ bootstrap/cache/
    chmod -R 775 storage/ bootstrap/cache/
}

if [ "$MODE" = "--refresh" ]; then
    [ -d "$TESTE_DIR" ] || { echo "ERRO: $TESTE_DIR não existe. Rode primeiro sem --refresh."; exit 1; }
    copy_data
    finish_app
    echo "/// Dados do teste atualizados com a produção."
    exit 0
fi

[ -e "$TESTE_DIR" ] && { echo "ERRO: $TESTE_DIR já existe. Para só recopiar os dados use --refresh."; exit 1; }
[ -e "$VHOST" ] && { echo "ERRO: $VHOST já existe."; exit 1; }

echo "/// Clonando o repositório (branch $BRANCH)..."
REPO_URL=$(git -C "$PROD_DIR" remote get-url origin)
SSH_CMD=$(git -C "$PROD_DIR" config --get core.sshCommand || true)
if [ -n "$SSH_CMD" ]; then
    GIT_SSH_COMMAND="$SSH_CMD" git clone --branch "$BRANCH" "$REPO_URL" "$TESTE_DIR"
    git -C "$TESTE_DIR" config core.sshCommand "$SSH_CMD"
else
    git clone --branch "$BRANCH" "$REPO_URL" "$TESTE_DIR"
fi

echo "/// Criando .env do teste a partir do .env da produção..."
cp "$PROD_DIR/.env" "$TESTE_DIR/.env"
set_env() {  # set_env CHAVE valor  (troca a linha ou acrescenta no fim)
    if grep -q "^$1=" "$TESTE_DIR/.env"; then
        sed -i "s@^$1=.*@$1=$2@" "$TESTE_DIR/.env"
    else
        echo "$1=$2" >> "$TESTE_DIR/.env"
    fi
}
set_env APP_ENV staging
set_env APP_DEBUG false
set_env APP_URL "https://$DOMAIN"
set_env DB_DATABASE "$TESTE_DB"
set_env MAIL_MAILER log
set_env SESSION_COOKIE plataforma_teste_session
set_env SESSION_DOMAIN null
chmod 640 "$TESTE_DIR/.env"
chown root:www-data "$TESTE_DIR/.env"

echo "/// Dando ao usuário do banco da produção acesso ao banco do teste..."
DB_USER=$(grep -E "^DB_USERNAME=" "$PROD_DIR/.env" | cut -d= -f2- | tr -d '"')
if [ -n "$DB_USER" ] && [ "$DB_USER" != "root" ]; then
    for HOST in $(mysql -N -e "SELECT host FROM mysql.user WHERE user='$DB_USER'"); do
        mysql -e "GRANT ALL PRIVILEGES ON \`$TESTE_DB\`.* TO '$DB_USER'@'$HOST';"
    done
    mysql -e "FLUSH PRIVILEGES;"
fi

copy_data

echo "/// composer install..."
cd "$TESTE_DIR"
COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --optimize-autoloader --no-interaction --no-progress
finish_app

echo "/// Criando vhost nginx $VHOST..."
cat > "$VHOST" <<NGINX
server {
    listen 80;
    listen [::]:80;
    server_name $DOMAIN;
    root $TESTE_DIR/public;
    index index.php;
    charset utf-8;
    client_max_body_size 64M;

    # ambiente de teste: não indexar em buscadores
    add_header X-Robots-Tag "noindex, nofollow" always;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php\$ {
        fastcgi_pass unix:/run/php/$PHP_FPM.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
NGINX
ln -s "$VHOST" "/etc/nginx/sites-enabled/$DOMAIN"
nginx -t
systemctl reload nginx

echo "/// Certificado HTTPS (Let's Encrypt)..."
if command -v certbot > /dev/null; then
    certbot --nginx -d "$DOMAIN" --redirect --keep-until-expiring
else
    echo "AVISO: certbot não encontrado. Instale (apt install certbot python3-certbot-nginx) e rode:"
    echo "       certbot --nginx -d $DOMAIN --redirect"
fi

STATUS=$(curl -s -o /dev/null -w "%{http_code}" "https://$DOMAIN/login" || true)
echo "/// https://$DOMAIN/login -> HTTP $STATUS"
echo "/// Ambiente de teste pronto."
