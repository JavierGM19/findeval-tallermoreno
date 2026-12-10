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

