# Revisión como profesor

Dos agentes de IA revisaron por separado el mismo material con una pregunta común: «¿Qué podría pedir el profesor que demuestres y qué evidencia respalda tu respuesta?». El primero siguió el flujo del empleado y las condiciones del enunciado. El segundo comprobó qué se ejecutaba realmente en cada prueba. Esta revisión sirve para preparar la defensa. La calificación corresponde al profesor y depende de la demostración presencial.

**Valoración inicial de ambos revisores: aproximadamente 6 sobre los 7 puntos posibles de la opción A.** Coincidieron en que el proyecto tiene un recorrido completo demostrable y una separación verificable. Los dos señalaron el requisito del fork y el alcance de la verificación de seguridad. Después de esa revisión se creó y verificó el fork formal. El enunciado no reparte puntos por apartado.

| Requisitos del enunciado | Qué abrir en clase | Observación de la revisión |
|---|---|---|
| 1 · Servicio completo | [Recorrido desde cliente y empleado](../evidencias/recorrido.txt) | Sigue la misma cita desde el alta pública hasta la nota guardada. El recorrido comprueba también la descarga y la foto. |
| 2, 3 y 7 · Red y aislamiento | [Tabla de flujos y decisiones](decisiones.md) y [resultado de red](../evidencias/red.txt) | Enseña desde qué entorno se probó cada conexión. El alcance es el de una VM con un kernel compartido. |
| 4 y 6 · Gestión y pasarela | [Configuración del panel](../deploy/interior.conf) y [recorrido](../evidencias/recorrido.txt) | Llegar al panel requiere el PC de gestión, pasar la pasarela y abrir sesión como empleado. Hay dos comprobaciones de contraseña. |
| 5 · Acceso a los datos | [Permisos SQL](../deploy/permisos.sql) y [denegación real](../evidencias/bastionado.txt) | La prueba de permisos reales y la prueba funcional con la cuenta temporal responden a preguntas distintas. |
| 8 · Bastionado | [Mediciones](../evidencias/bastionado.txt) y [configuración](../deploy/seguridad.conf) | Se comprobaron métodos, cabeceras e índices. Se midió también el cierre tras 3 segundos de inactividad en las dos entradas HTTPS. [Medición](../evidencias/bastionado-ambos-sitios.txt). Falta cotejar la lista literal que se usó en clase. |
| 9 y 10 · Forma de despliegue y averías | [Decisiones y consecuencias](decisiones.md) | La opción A usa una VM con paquetes nativos. No hay publicación de puertos Docker que probar. Una avería de esa VM afecta a todo el taller. |
| 11 · Suite del backend | [PHPUnit](../evidencias/phpunit.txt) y [cuaderno de pruebas](cuaderno-de-pruebas.md) | 21 casos unitarios y 3 de integración. El recorrido HTTPS es una comprobación adicional. No se midió capacidad bajo carga. |
| 12 y 14 · Auditoría y remediación | [Nueve hallazgos con fuente, impacto y corrección](../informe.md) | Se revisó el original y se verificaron comportamientos después del parche. La explotación y su repetición pedidas en el enunciado quedan sin acreditar. |
| 13 · Historial y fork | [Original del profesor](https://github.com/andriufit/findeval-tallermoreno) y [entrega pública](https://github.com/JavierGM19/taller-moreno-fineval) | GitHub identifica la entrega como fork público de andriufit/findeval-tallermoreno. La rama principal contiene los commits de corrección y las evidencias. [Relación registrada por GitHub](https://api.github.com/repos/JavierGM19/taller-moreno-fineval). |
| 15 · Justificación y defensa | [Decisiones](decisiones.md), [incidencias](cuaderno-de-pruebas.md) y [guion de defensa](../DEFENSA.md) | Se distingue lo que se eligió por facilidad de operación de aquello que se midió. La exposición y los cambios delante del profesor quedan pendientes. |

## Qué cambió tras la primera lectura

- **Revisor 1.** Detectó que el README mezclaba el entorno de origen con el montado y que el panel parecía guardar cambios en citas ausentes. Se corrigieron el README y el aviso al empleado. Pidió precisar el efecto de HSTS sobre una IP; se ha incluido el límite en el cuaderno y en la memoria.
- **Revisor 2.** Encontró que el ensayo del acceso incorrecto solo usaba un correo inexistente. Se añadió el caso de empleado conocido con clave errónea y se comprobó que seguía sin acceso al panel. También se aclaró qué demuestra ejecutar las pruebas desde el ZIP sobre una VM preparada.
- **Coincidencia.** Ambos exigían que el informe separase los indicios del original, la regresión posterior y la evidencia que falta. Las nueve filas de auditoría describen la operación, el impacto posible, el cambio y su comprobación. La entrega pasó de una copia independiente al fork que pide el punto 13. El informe conserva el límite de la verificación de los puntos 12 y 14.

## Tres ejercicios para ensayar sin leer un discurso

En una segunda lectura, los dos revisores comprobaron los textos y los resultados nuevos. Uno detectó un matiz en la respuesta 422 del formulario público: el usuario recibe un mensaje de error. El otro encontró que la palabra «listo» podía aparecer en el desplegable aunque faltase en la fila que se quería comprobar. Se acotó la prueba a la celda de la cita y se repitió el recorrido. La prueba de la foto acredita la aceptación del PNG y la confirmación del servidor. El guardado como JPEG figura en el código; el cliente HTTP no vuelve a abrir el fichero generado.

1. **El cliente llama: «He pedido cita, ¿la tenéis?»** Enseña la solicitud y localízala por el nombre ficticio en el panel. Antes de pulsar, predice qué debería ocurrir si la fecha estuviera en el pasado. Si el profesor pregunta por el 3306, sigue el camino de PHP hasta el socket.
2. **El jefe quiere parar las citas nuevas cinco minutos.** Di qué dos resultados esperas mientras la pausa está activa. Aplica la pausa, enseña la portada y prueba el formulario. Vuelve a abrir reservas y comprueba una solicitud válida. Si afirmas que el empleado pudo seguir trabajando, compruébalo abriendo también su panel.
3. **La reserva falla después de guardar el cliente.** Abre el caso de integración y localiza las dos escrituras, el error provocado y la consulta final. Explica por qué el cliente queda fuera también y qué verías si faltara la transacción.

**Repreguntas que merece la pena practicar:** ¿por qué dan 401 dos barreras distintas?, ¿cómo distinguir el fallo de la web del fallo de la base?, ¿qué conserva alguien que controla solo el frontal?, ¿qué perderías al restaurar la instantánea?, ¿qué prueba te falta para poner esto delante de clientes reales? En cada respuesta intenta dar una decisión, una consecuencia observable y el archivo o la pantalla donde la enseñarías.

[Visibilidad de los forks en GitHub](https://docs.github.com/en/pull-requests/reference/forks#visibility-of-forks) · [Autenticación en Apache](https://httpd.apache.org/docs/2.4/howto/auth.html)
