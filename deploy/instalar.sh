#!/bin/bash
# Instalación nativa para la VM de prácticas descrita en la memoria.
set -euo pipefail
cd "$(dirname "$0")/.."
[[ $(id -u) = 0 && $(hostname -s) = taller-moreno ]] || { echo "Usar como root en la VM taller-moreno"; exit 1; }
export DEBIAN_FRONTEND=noninteractive
apt-get install -y --no-install-recommends apache2 apache2-utils php8.2-fpm php8.2-mysql php8.2-gd php8.2-mbstring mariadb-server phpunit nftables curl openssl >/dev/null
for u in tmborde tmreservas tmpersonal tmpruebas; do
 id "$u" >/dev/null 2>&1 || useradd --system --no-create-home --shell /usr/sbin/nologin "$u"
done
install -d -m 755 /etc/taller /etc/taller-edge /srv/taller /srv/taller/personal /srv/taller/reservas /srv/taller/presupuestos /srv/taller-publico
install -d -m 700 /root/taller-claves
install -d -m 755 /var/lib/taller
install -d -m 700 -o tmpersonal -g tmpersonal /var/lib/taller/fotos /var/lib/taller/sesiones
install -m 644 publico/* /srv/taller-publico/
install -m 644 config.php db.php login.php panel.php subir.php presupuesto.php tarifas.php salir.php info.php reglas.php sesion.php panel.css panel.js /srv/taller/personal/
install -m 644 cita.php consulta.php db.php config.php reglas.php registro.php tarifas.php /srv/taller/reservas/
install -m 640 -o root -g tmpersonal presupuestos/*.pdf /srv/taller/presupuestos/
install -m 644 deploy/seguridad.conf /etc/taller-edge/
install -m 644 deploy/seguridad.conf /etc/apache2/conf-available/taller-seguridad.conf
install -m 644 deploy/borde.conf /etc/taller-edge/apache.conf
install -m 644 deploy/interior.conf /etc/apache2/sites-available/taller.conf
install -m 644 deploy/borde.nft /etc/taller/borde.nft
install -m 755 deploy/red.sh /etc/taller/red.sh
install -m 644 deploy/red.service /etc/systemd/system/taller-red.service
install -m 644 deploy/edge.service /etc/systemd/system/taller-edge.service
install -m 644 deploy/host.nft /etc/nftables.conf
for lado in reservas personal; do
 sed "s/@LADO@/$lado/g" deploy/pool.conf >/etc/php/8.2/fpm/pool.d/taller-"$lado".conf
done
# Las claves se crean una vez. Una reinstalación conserva la identidad y las citas.
umask 077
bash deploy/tls.sh
for n in pasarela jefe mecanico; do
 test -s /root/taller-claves/"$n" || openssl rand -hex 18 >/root/taller-claves/"$n"
done
htpasswd -icB /etc/taller/pasarela.htpasswd personal </root/taller-claves/pasarela >/dev/null
chown root:www-data /etc/taller/pasarela.htpasswd; chmod 640 /etc/taller/pasarela.htpasswd
umask 022
printf '[mysqld]\nskip-networking\n' >/etc/mysql/mariadb.conf.d/90-taller.cnf
systemctl enable mariadb >/dev/null; systemctl restart mariadb
if [[ $(mariadb -Nse "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='tallermoreno' AND table_name='citas'") = 0 ]]; then
 mariadb <setup.sql
fi
mariadb <deploy/permisos.sql
php deploy/usuarios.php
printf 'Listen 192.168.28.174:443\nListen 10.221.0.1:9081\n' >/etc/apache2/ports.conf
a2dissite 000-default default-ssl >/dev/null
a2enmod ssl headers reqtimeout proxy_fcgi auth_basic >/dev/null
a2enconf taller-seguridad >/dev/null
a2ensite taller >/dev/null
install -d /etc/systemd/system/apache2.service.d
printf '[Unit]\nRequires=taller-red.service\nAfter=taller-red.service php8.2-fpm.service\n' >/etc/systemd/system/apache2.service.d/red.conf
printf 'ListenAddress 192.168.28.174\nPasswordAuthentication no\nKbdInteractiveAuthentication no\nPermitRootLogin no\nAllowUsers gestor@192.168.28.1\nAllowTcpForwarding no\nX11Forwarding no\n' >/etc/ssh/sshd_config.d/01-taller.conf
install -d /etc/systemd/system/ssh.service.d
printf '[Unit]\nWants=network-online.target\nAfter=network-online.target\n' >/etc/systemd/system/ssh.service.d/red.conf
sshd -t
nft -c -f /etc/nftables.conf
systemctl daemon-reload
systemctl enable nftables taller-red apache2 php8.2-fpm taller-edge ssh >/dev/null
systemctl restart nftables
systemctl start taller-red
php-fpm8.2 -t
systemctl restart php8.2-fpm
apache2ctl -t
systemctl restart apache2
systemctl restart taller-edge
systemctl reload ssh
systemctl is-active mariadb php8.2-fpm apache2 taller-edge nftables ssh

