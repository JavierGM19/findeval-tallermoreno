#!/bin/bash
set -euo pipefail
cd "$(dirname "$0")/.."
[[ $(id -u) = 0 ]] || { echo "Ejecuta con sudo en la VM del taller"; exit 1; }
schema=tmqa_$(openssl rand -hex 6)
directorio=$(mktemp -d /var/tmp/taller-qa.XXXXXX)
limpiar() {
 mariadb -e "DROP DATABASE IF EXISTS \`$schema\`; REVOKE ALL PRIVILEGES ON \`$schema\`.* FROM 'tmpruebas'@'localhost'" || true
 rm -f "$directorio/tests/ReglasTest.php" "$directorio/tests/RegistroTest.php" "$directorio/reglas.php" "$directorio/registro.php" "$directorio/tarifas.php"
 rmdir "$directorio/tests" "$directorio"
}
mariadb -e "CREATE DATABASE \`$schema\` CHARACTER SET utf8mb4; CREATE USER IF NOT EXISTS 'tmpruebas'@'localhost' IDENTIFIED VIA unix_socket; GRANT ALL PRIVILEGES ON \`$schema\`.* TO 'tmpruebas'@'localhost'"
trap limpiar EXIT
sed -n '/^CREATE TABLE/,/^-- Hashes/p' setup.sql | sed '/^INSERT INTO clientes/,$d' | mariadb "$schema"
mkdir "$directorio/tests"
cp tests/*Test.php "$directorio/tests/"
cp reglas.php registro.php tarifas.php "$directorio/"
chmod 755 "$directorio"
sudo -u tmpruebas env TM_QA_SCHEMA="$schema" phpunit --do-not-cache-result --colors=never "$directorio/tests"

