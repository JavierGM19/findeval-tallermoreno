# Por qué el taller está montado así

El encargo tiene dos usuarios. Quien trae el coche necesita pedir una cita. Quien está en recepción necesita ver las citas de todos, cambiar estados y añadir notas. Si las dos personas entran por la misma puerta y con los mismos permisos, un descuido en un formulario puede acabar enseñando la agenda entera. La primera decisión fue separar esos dos trabajos.

## Sigue una cita desde el navegador

| Paso | Qué ocurre | Por qué hace falta |
|---|---|---|
| 1. El cliente abre la web | El Apache público escucha en `192.168.56.174`. En el puerto 80 redirige a HTTPS. En el 443 entrega el formulario estático. | Los datos del vehículo y del cliente viajan cifrados. El cliente de pruebas confía en la autoridad de certificados del aula. |
| 2. Pulsa «Pide cita» | El navegador envía un POST a `/cita` en la misma web. Apache reenvía solo esa ruta desde `10.221.0.2` a `10.221.0.1:9081/cita.php`. | El navegador se queda en la dirección que conoce. El 9081 identifica la entrada interior de reservas y el cortafuegos comprueba origen, destino y puerto. |
| 3. PHP valida la solicitud | El grupo de procesos PHP-FPM de reservas ejecuta la petición como `tmreservas`. Valida nombre, correo, matrícula, fecha y tipo de trabajo. | Un dato incorrecto recibe un mensaje de error con 422 antes de escribir en la base. |
| 4. Se guarda la cita | MariaDB reconoce al usuario del sistema a través de un socket Unix. Las dos inserciones, cliente y cita, comparten una transacción. | Una avería en la segunda escritura revierte la primera. El empleado evita tener que localizar a un cliente al que nunca llegó a asignarse cita. |
| 5. Recepción comprueba el alta | Desde `192.168.28.1` se entra en `192.168.28.174:443`. Apache pide la clave de la pasarela y PHP pide la cuenta del empleado. El personal puede cambiar el estado y las observaciones. | La lista de clientes solo se sirve en la red de gestión. El recorrido comprueba que la cita nueva aparece y que el cambio persiste tras volver a leerla. |

El enlace entre el frontal y reservas usa HTTP en un par de interfaces virtuales dentro de la misma VM. La confidencialidad de ese tramo depende del anfitrión y del kernel. Al separar estas piezas en servidores físicos, convendría autenticar y cifrar también ese enlace. [Configuración del frontal](../deploy/borde.conf) · [Entrada interior](../deploy/interior.conf) · [Recorrido registrado](../evidencias/recorrido.txt)

## Qué decisión tomaría de nuevo y cuál cambiaría

| Decisión | Alternativa considerada | Coste y beneficio en este encargo |
|---|---|---|
| Una VM Debian 12 con Apache, PHP-FPM y MariaDB | Varias VM o contenedores | La opción A parte de un monolito. Una sola VM permite ensayar en clase con un arranque y una instantánea. Los servicios comparten kernel, disco y disponibilidad. La elección responde al coste operativo. No se midió una ventaja de velocidad. |
| Un espacio de red y una cuenta para el frontal | Dos sitios Apache dentro del mismo proceso | Dos sitios distinguen nombres o rutas, pero un proceso comprometido conserva sus accesos locales. Aquí el frontal tiene rutas y reglas propias. systemd también le oculta el socket SQL, los sockets PHP y las carpetas privadas. |
| Un socket Unix para MariaDB | Escuchar en TCP 3306 y filtrarlo | Los dos procesos que necesitan SQL viven en la misma VM. El socket evita publicar otro servicio y permite asociar la identidad SQL a la cuenta Unix. Sacar la base a otra máquina exigiría cambiar este diseño. |
| Una cuenta SQL por tarea | Una cuenta de aplicación con todos los permisos | Reservas puede insertar determinadas columnas de clientes y citas. Personal necesita leer la agenda y solo actualiza estado y observaciones. Así una operación pública válida permite pedir cita sin poder descargar la agenda. |
| Pasarela de Apache y sesión del empleado | VPN o acceso individual con segundo factor | La pasarela permite ocultar incluso el formulario PHP y es fácil de demostrar en el aula. La clave de la pasarela es compartida y ambos controles usan contraseñas. Para una empresa interesa identificar y revocar a cada empleado por separado. |
| Paquetes de Debian | Docker Compose | El profesor puede seguir la escucha de cada proceso y la política nftables tal como se ejecutan. Con Compose habría que volver a comprobar los puertos publicados, el filtrado y los permisos de los volúmenes. Aquí no se realizó una comparativa de Docker. |

[Identidades y permisos SQL](../deploy/permisos.sql) · [Restricciones del proceso público](../deploy/edge.service) · [PHP y consultas preparadas](https://www.php.net/manual/es/mysqli.quickstart.prepared-statements.php) · [Autenticación por socket de MariaDB](https://mariadb.com/docs/server/reference/plugins/authentication-plugins/authentication-plugin-unix-socket)

## Cómo leer el cortafuegos

Hay dos redes de VirtualBox de tipo «solo anfitrión». Una representa a los clientes y otra al PC de gestión. El adaptador NAT sirve para la salida de mantenimiento. El término *público* en esta práctica significa accesible al cliente del aula. El servicio carece de publicación en Internet.

- **Entrada al frontal.** El cliente puede abrir 80 o 443 en la interfaz pública. Las respuestas a conexiones ya admitidas pueden volver. Una conexión nueva desde el frontal solo tiene permitido el destino de reservas en 9081.
- **Entrada de gestión.** El puerto 443 sirve el panel y el 22 sirve SSH con clave. Las reglas exigen la interfaz de gestión, la IP de origen del PC y la dirección de destino esperada.
- **Salida de la VM.** Se admiten DNS, DHCP, hora y descarga de paquetes por la interfaz de salida. El reenvío entre redes está cerrado por defecto.
- **Lectura de la prueba.** Desde el espacio de red del propio frontal se comprobó la diferencia entre el 9081 permitido y los destinos bloqueados. Se revisó aparte la visibilidad del socket y del directorio del panel desde el entorno del proceso. Comprobar solo desde el PC habría contestado a otra pregunta.

[Reglas de la VM](../deploy/host.nft) · [Reglas del frontal](../deploy/borde.nft) · [Interfaces, escuchas y permisos observados](../evidencias/red.txt)

## Si el taller dependiera de esto mañana

Una caída de MariaDB deja a recepción sin agenda y al cliente sin confirmación. La página estática puede seguir cargando. Esa diferencia explica por qué la prueba funcional termina leyendo una cita guardada. Si cae la VM entera se interrumpen ambos servicios. Un administrador de esa VM controla los dos lados de la separación.

La primera inversión sería guardar copias fuera de esa VM y restaurar una en otro equipo para comprobar hasta qué cita se recupera. Después protegería la entrada de reservas contra envíos repetidos, sustituiría la clave compartida por accesos individuales con segundo factor y vigilaría errores de alta de citas. Si el negocio creciera, mediría la carga y los tiempos de respuesta antes de decidir qué servicio separar.
