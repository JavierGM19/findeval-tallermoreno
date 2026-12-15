# Taller Moreno · De la solicitud de cita al mostrador

Un cliente pide cita para su coche. En recepción, un empleado encuentra la solicitud, actualiza su estado y deja una nota para el mecánico. Este repositorio recoge la aplicación de aula, su despliegue en Debian 12 y las pruebas de ese recorrido. Es la opción A de *Puesta en producción segura*, preparada por Javier González Mejías.

![Formulario público de solicitud de cita en la máquina del laboratorio](evidencias/tienda.png)

## Por dónde empezar

La [memoria en PDF](docs/memoria.pdf) reúne el esquema de red, las capturas, los resultados y las incidencias principales en diez páginas. Las dos últimas recogen las [cuatro capturas originales de la consola](evidencias/consola).

| Si quieres… | Abre |
|---|---|
| Entender qué pidió el taller, cómo viaja una cita y por qué se eligió una VM | [Decisiones de diseño](docs/decisiones.md) |
| Repetir el montaje y ubicar las dos redes de VirtualBox | [Guía de instalación](deploy/README.md) |
| Saber qué dio problemas, qué se cambió y cómo se verificó | [Cuaderno de pruebas](docs/cuaderno-de-pruebas.md) |
| Consultar los nueve hallazgos del código original y el alcance de sus correcciones | [Informe de auditoría](informe.md) |
| Contrastar el trabajo con los requisitos del profesor | [Revisión docente](docs/revision-docente.md) |
| Ensayar la demostración con la VM encendida | [Guion de defensa](DEFENSA.md) |

## El taller en dos direcciones

| Quién entra | Dirección del laboratorio | Qué puede hacer |
|---|---|---|
| Cliente | `https://192.168.56.174/` | Pedir cita. HTTP redirige a HTTPS. |
| Personal, desde el PC de gestión | `https://192.168.28.174/login.php` | Pasar la pasarela de Apache, iniciar sesión y gestionar citas, notas, presupuestos y fotografías. |

Apache y PHP-FPM sirven la aplicación. MariaDB acepta conexiones por un socket local. El frontal público tiene su propia red y solo puede reenviar el alta de reservas. Las direcciones son de dos redes de aula de VirtualBox. [Interfaces y escuchas comprobadas](evidencias/red.txt)

![Panel de recepción de la VM con citas ficticias](evidencias/panel.png)

## Cómo comprobar que funciona

Dentro de la VM, desde la raíz del proyecto:

```sh
sudo bash tests/ejecutar.sh
sudo bash tests/red.sh
```

La primera orden ejecuta **21 casos unitarios y 3 de integración**, con **35 aserciones**. La segunda comprueba el aislamiento. Desde el PC de gestión se ejecuta aparte el recorrido HTTPS que crea una cita ficticia y la sigue hasta el panel. Las instrucciones para preparar el acceso del cliente están en la guía de instalación. [Salida de PHPUnit](evidencias/phpunit.txt) · [Recorrido HTTPS](evidencias/recorrido.txt)

## Procedencia

La revisión de partida es `c8d8762` del [proyecto del profesor](https://github.com/andriufit/findeval-tallermoreno). El [fork público de la entrega](https://github.com/JavierGM19/taller-moreno-fineval) conserva ese historial. GitHub identifica al proyecto del profesor como su repositorio de origen. Las cuentas y certificados privados del laboratorio se generan en cada instalación.
