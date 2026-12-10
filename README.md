# Taller Moreno — gestión de cita previa del taller mecánico

> **Material de laboratorio para la práctica de fin de evaluación (Módulo 5023).** Contiene
> vulnerabilidades **deliberadas**. Ejecutar SOLO en `localhost`/redes del laboratorio.
> Nunca desplegarlo en producción ni usarlo fuera de clase.

## Qué es esto

Aplicación interna de **Taller Moreno S.L.** (taller mecánico de Getafe): los clientes piden cita
previa y el personal del taller gestiona citas, notas, presupuestos y fotos de los vehículos.
Es un **monolito PHP típico de hace 10 años**: formularios que recargan la página, sesiones del
propio PHP y base de datos única. La versión original carecía de un framework, una API independiente y pruebas. Esta entrega añade pruebas del backend.

## Stack

| Pieza | Tecnología |
|---|---|
| Backend | PHP 8 (procedural, sin framework) |
| Servidor | Apache (XAMPP local, Apache en Ubuntu cuando se despliegue) |
| Base de datos | MariaDB / MySQL 8 |

## Versión del laboratorio
La web pública acepta solicitudes de cita. El personal confirma el acceso en la pasarela HTTPS y después inicia sesión en el panel para gestionar citas, notas, presupuestos y fotografías.

La guía de instalación se encuentra en [deploy/README.md](deploy/README.md). La base de datos se inicializa desde setup.sql con datos ficticios. El despliegue crea las claves del aula de forma aleatoria. Las pruebas unitarias y de integración se ejecutan con `sudo bash tests/ejecutar.sh` dentro de la VM.
