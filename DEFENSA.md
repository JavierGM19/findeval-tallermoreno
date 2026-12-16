# Guion de defensa de Taller Moreno

1. Arranca en VirtualBox la VM **Taller Moreno - FinEval**. Comprueba en el PC que las dos redes «solo anfitrión» conservan las IP 192.168.56.1 y 192.168.28.1. El primer adaptador de la VM utiliza NAT para instalar actualizaciones. No hay reenvíos desde Internet.
2. En la web pública abre https://192.168.56.174 y solicita una cita con datos inventados y fecha futura. El certificado pertenece a la CA local del laboratorio. Apunta el número de expediente del resguardo y pulsa "Consultar cita": así, sin llamar al taller, el cliente ve la fecha, la matrícula y el estado. El expediente es aleatorio, no el id de la tabla, para que no se pueda adivinar la cita de otro cliente probando números seguidos.
3. Entra en https://192.168.28.174/login.php desde el PC de gestión. La primera barrera pide el usuario **personal**. La siguiente admite **jefe@tallermoreno.es** o **mecanico@tallermoreno.es** con su clave propia. Las credenciales de esta instalación están fuera del ZIP. Busca la cita, cambia su estado y añade una nota.
4. En la sesión SSH con clave y usuario **gestor**, ejecuta `cd ~/proyecto`, `sudo bash tests/red.sh` y `sudo bash tests/ejecutar.sh`. Explica por qué el resultado de red se prueba desde el mismo espacio de red del frontal. La base de datos trabaja por un socket local y usa cuentas de mínimos privilegios.
5. Para demostrar un cambio, ejecuta `sudo bash deploy/cambio-defensa.sh pausar`. La portada sigue visible y se rechazan nuevas solicitudes. Ejecuta `sudo bash deploy/cambio-defensa.sh reanudar` y vuelve a enviar el formulario.
6. Si se pide auditoría, abre informe.md. Sigue un caso concreto, por ejemplo una nota de una cita, desde el formulario hasta la página que la muestra. Explica por qué preparar la consulta SQL y codificar el HTML resuelven problemas distintos.

La instantánea «Defensa revisada - diciembre» incluye el parche del panel y el recorrido revisado. La instantánea anterior, «Defensa - Taller operativo», conserva el montaje previo a ese parche. Restaurarla sustituye los cambios posteriores, incluidas las nuevas citas. Para un arranque normal basta con iniciar la VM.

## Cuatro imágenes para una explicación de tres minutos

| Tiempo | Qué enseñar | Pregunta que responde |
|---|---|---|
| 0:00–0:35 | El formulario público, con una cita ficticia | ¿Qué necesitaba el cliente cuando llamó al taller? |
| 0:35–1:15 | La misma cita en el panel y el cambio de estado | ¿Cómo sabe recepción que la solicitud quedó guardada? |
| 1:15–2:10 | Las líneas de la prueba de red que muestran 9081 permitido y los accesos privados bloqueados | ¿Cómo se guarda algo en la base sin dar acceso directo al frontal? |
| 2:10–3:00 | La prueba de reversión y el recuento final de clientes | Si la segunda escritura falla, ¿qué trabajo le ahorramos a recepción? |

Para ensayar con alguien, pídele que elija una de las [preguntas de la revisión docente](docs/revision-docente.md) y que cambie una condición a mitad de tu respuesta. Empieza por predecir el resultado y después enséñalo en la VM.

