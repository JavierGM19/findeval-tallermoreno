#!/bin/bash
# Lectura de estado y conexiones a los servicios del esquema dentro de la VM.
set -euo pipefail
echo 'Servicios'
systemctl is-active mariadb php8.2-fpm apache2 taller-red taller-edge nftables ssh
echo 'Interfaces exteriores e interiores'
ip -br -4 addr
ip -n taller-edge -br -4 addr
echo 'Puertos del taller en la VM'
ss -lnt | grep -E '(:22 |:443 |:9081 |:3306 )'
echo 'Puertos del frontal'
ip netns exec taller-edge ss -lnt
echo 'Comprobaciones desde el mismo espacio de red del frontal'
ip netns exec taller-edge python3 - <<'PY'
import socket
for ip,port,esperado in [('10.221.0.1',9081,True),('10.221.0.1',3306,False),('192.168.28.174',443,False),('192.168.28.174',22,False)]:
    try:
        with socket.create_connection((ip,port),timeout=1.5): permitido=True
    except OSError:permitido=False
    print(ip,port,'accesible' if permitido else 'bloqueado')
    assert esperado==permitido
PY
printf 'Socket SQL y directorio del panel desde el proceso público: '
pid=$(systemctl show taller-edge -p MainPID --value)
nsenter -t "$pid" -m -- runuser -u tmborde -- sh -ec 'test ! -S /run/mysqld/mysqld.sock && test ! -r /srv/taller/personal/panel.php'
echo 'ambos inaccesibles'
echo 'Privilegios de base de datos'
mariadb -Nse "SELECT GRANTEE,TABLE_NAME,COLUMN_NAME,PRIVILEGE_TYPE FROM information_schema.COLUMN_PRIVILEGES WHERE TABLE_SCHEMA='tallermoreno' ORDER BY GRANTEE,TABLE_NAME,COLUMN_NAME; SELECT GRANTEE,TABLE_NAME,PRIVILEGE_TYPE FROM information_schema.TABLE_PRIVILEGES WHERE TABLE_SCHEMA='tallermoreno' ORDER BY GRANTEE,TABLE_NAME;"
echo 'Políticas de filtrado'
nft list table inet taller
ip netns exec taller-edge nft list table inet borde
echo 'Últimas peticiones en los registros (sin cookies ni parámetros)'
tail -n 3 /var/log/taller-edge/accesos.log /var/log/apache2/taller-admin.log

