#!/bin/bash
# Cambio reversible: poner en pausa solo las nuevas solicitudes.
set -euo pipefail
ruta=/etc/taller-edge/pausa.conf
case "${1:-}" in
 pausar) printf '<LocationMatch "^/cita$">\nRequire all denied\n</LocationMatch>\n' >"$ruta" ;;
 reanudar) : >"$ruta" ;;
 *) echo 'Uso: sudo bash deploy/cambio-defensa.sh pausar|reanudar';exit 2 ;;
esac
ip netns exec taller-edge /usr/sbin/apache2 -t -f /etc/taller-edge/apache.conf
systemctl reload taller-edge

