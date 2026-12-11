# Taller Moreno en Debian 12
Una VM con dos segmentos de laboratorio y un adaptador NAT de salida para instalar paquetes. La web está en https://192.168.56.174 y el personal en https://192.168.28.174. El ordenador de gestión usa 192.168.28.1. El motor de base de datos no escucha por TCP.

En una VM Debian 12 limpia, con hostname taller-moreno, usuario gestor con clave SSH y las interfaces salida, gestion y publica indicadas en la memoria, copia el proyecto a ~/proyecto. Desde ese directorio ejecuta:

```sh
sudo apt-get update
sudo bash deploy/instalar.sh
sudo bash tests/ejecutar.sh
```

El instalador configura paquetes nativos y conserva el volumen de MariaDB y las claves entre ejecuciones. Los dos trabajadores PHP tienen usuarios del sistema y permisos SQL distintos. Las claves de la pasarela y de los empleados se generan dentro de la VM, en /root/taller-claves. El certificado público de confianza del laboratorio está en /etc/taller/ca.crt. Los datos son de demostración.

Para la defensa vuelve a arrancar la VM de VirtualBox. El cortafuegos, la red pública aislada, Apache, PHP-FPM, SSH y MariaDB arrancan automáticamente. No se necesitan imágenes de Docker.


## Crear la VM desde una imagen limpia
En VirtualBox hacen falta dos adaptadores de tipo solo anfitrión, con DHCP desactivado. El del público usa 192.168.56.1/24 en el PC y el de gestión usa 192.168.28.1/24. Comprueba que las IP .174 están libres en ambas redes. Enumera sus nombres con VBoxManage list hostonlyifs. Esta VM se prepara de forma independiente de otras prácticas.

1. Descarga la imagen debian-12-generic-amd64.qcow2 y su SHA512SUMS desde https://cloud.debian.org/images/cloud/bookworm/latest/. Comprueba la suma publicada para esa versión.
2. En un PC con Python 3.11 o posterior instala pycdlib en un entorno local. Prepara una clave SSH exclusiva para la VM con ssh-keygen y conserva la privada en el PC de gestión.
3. Ejecuta este ejemplo desde la raíz del proyecto. Sustituye el valor SHA512 y las rutas por los de tu equipo.

~~~powershell
py deploy/crear-vm.py --imagen debian-12-generic-amd64.qcow2 --sha512 SUMA_PUBLICADA --directorio G:/TallerVM --clave-publica gestor.pub --red-gestion "VirtualBox Host-Only Ethernet Adapter #2" --red-publica "VirtualBox Host-Only Ethernet Adapter"
~~~

4. Cuando cloud-init haya terminado, copia el contenido de la entrega a /home/gestor/proyecto por SCP desde la red de gestión. Inicia sesión con ssh -i RUTA_CLAVE gestor@192.168.28.174. Ejecuta los comandos de instalación indicados arriba. Para una instalación nueva, copia la CA de esa instalación al cliente de pruebas.
5. Para repetir el recorrido HTTP desde Windows usa Python 3 y configura TM_PRIVADO con la ruta de un directorio privado que contenga ca.crt, jefe y pasarela de esa VM. Ejecuta py tests/recorrido.py. Las credenciales y las claves de la VM se conservan fuera del material de entrega.

El verificador está previsto para la cuenta gestor y la VM exclusiva de esta práctica. El instalador configura Apache, MariaDB, SSH y la política nftables del invitado.
