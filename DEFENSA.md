# Guion de defensa de Taller Moreno

1. Arranca en VirtualBox la VM **Taller Moreno - FinEval**. Comprueba en el PC que las dos redes «solo anfitrión» conservan las IP 192.168.56.1 y 192.168.28.1. El primer adaptador de la VM utiliza NAT para instalar actualizaciones. No hay reenvíos desde Internet.
2. En la web pública abre https://192.168.56.174 y solicita una cita con datos inventados y fecha futura. El certificado pertenece a la CA local del laboratorio.
3. Entra en https://192.168.28.174/login.php desde el PC de gestión. La primera barrera pide el usuario **personal**. La siguiente admite **jefe@tallermoreno.es** o **mecanico@tallermoreno.es** con su clave propia. Las credenciales de esta instalación están fuera del ZIP. Busca la cita, cambia su estado y añade una nota.
4. En la sesión SSH con clave y usuario **gestor**, ejecuta `cd ~/proyecto`, `sudo bash tests/red.sh` y `sudo bash tests/ejecutar.sh`. Explica por qué el resultado de red se prueba desde el mismo espacio de red del frontal. La base de datos trabaja por un socket local y usa cuentas de mínimos privilegios.
5. Para demostrar un cambio, ejecuta `sudo bash deploy/cambio-defensa.sh pausar`. La portada sigue visible y se rechazan nuevas solicitudes. Ejecuta `sudo bash deploy/cambio-defensa.sh reanudar` y vuelve a enviar el formulario.
6. Si se pide auditoría, abre informe.md. Sigue un caso concreto, por ejemplo una nota de una cita, desde el formulario hasta la página que la muestra. Explica por qué preparar la consulta SQL y codificar el HTML resuelven problemas distintos.

La instantánea «Defensa - Taller operativo» permite volver al estado de referencia. Restaurarla sustituye los cambios posteriores, incluidas las nuevas citas. Para un arranque normal basta con iniciar la VM.

