#!/bin/bash
set -euo pipefail
umask 077
dirca=/root/taller-claves
if [[ ! -s $dirca/ca.crt ]]; then
 openssl req -x509 -newkey rsa:3072 -nodes -days 730 -sha256 -subj '/CN=Taller Moreno - CA de aula' -addext 'basicConstraints=critical,CA:TRUE,pathlen:0' -addext 'keyUsage=critical,keyCertSign,cRLSign' -keyout "$dirca/ca.key" -out "$dirca/ca.crt" 2>/dev/null
fi
install -m 644 "$dirca/ca.crt" /etc/taller/ca.crt
for rol in web admin; do
 dir=/etc/taller-edge; ip=192.168.56.174
 if [[ $rol = admin ]]; then dir=/etc/taller;ip=192.168.28.174;fi
 if [[ -s $dir/$rol.crt ]] && openssl verify -CAfile "$dirca/ca.crt" "$dir/$rol.crt" >/dev/null 2>&1; then continue; fi
 openssl req -new -newkey rsa:2048 -nodes -subj "/CN=$ip" -keyout "$dir/$rol.key" -out "$dirca/$rol.csr" 2>/dev/null
 printf 'subjectAltName=IP:%s\nbasicConstraints=critical,CA:FALSE\nkeyUsage=critical,digitalSignature,keyEncipherment\nextendedKeyUsage=serverAuth\nsubjectKeyIdentifier=hash\nauthorityKeyIdentifier=keyid,issuer\n' "$ip" >"$dirca/$rol.ext"
 openssl x509 -req -in "$dirca/$rol.csr" -CA "$dirca/ca.crt" -CAkey "$dirca/ca.key" -CAcreateserial -days 365 -sha256 -extfile "$dirca/$rol.ext" -out "$dir/$rol.crt"
 chmod 644 "$dir/$rol.crt"
done
chown root:tmborde /etc/taller-edge/web.key; chmod 640 /etc/taller-edge/web.key

