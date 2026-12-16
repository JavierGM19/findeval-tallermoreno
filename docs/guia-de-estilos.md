# Guía de estilos — Taller Moreno

Antes del rediseño, las páginas eran HTML sin hoja de estilos real (formularios con
`<label><input>` apilados, un `<table border="1">` para las citas, `info.php` devolviendo
texto plano sin salida). Esta guía fija cómo se ve ahora el proyecto y por qué, para que
cualquier pantalla nueva siga la misma línea.

## Por qué este estilo y no otro

El taller es un negocio físico, no una app SaaS. Se ha evitado la paleta genérica de
"crema cálido + acento naranja" o el kit de tarjetas redondeadas con sombra gris que
usan la mayoría de paneles de ejemplo: aquí el peso visual lo lleva el **expediente**
(como un resguardo de taller real) y el **estado de la cita** (como una pastilla de
estado), que son los dos datos que de verdad le importan al cliente y al empleado.

## Paleta

| Token | Valor | Uso |
|---|---|---|
| `--verde-900` | `#123a2c` | Cabecera, botones primarios, texto del expediente |
| `--verde-600` | `#2f7d5c` | Hover, estado "listo" |
| `--metal-100` | `#eef1ef` | Fondo de página |
| `--metal-050` | `#ffffff` | Fondo de tarjetas y formularios |
| `--tinta` | `#1f2b27` | Texto |
| `--acero` | `#c9d1cb` | Bordes |
| `--senal` | `#c1501c` | Estado "en_taller", errores |

Dos hojas de estilos, una por lado, sin compartir archivo porque tampoco comparten
raíz de documentos: `publico/taller.css` (cliente, sin sesión) y `panel.css` (personal,
detrás de la pasarela). Mismos tokens de color en las dos para que se note que es el
mismo taller.

## Tipografía

Fuente del sistema (`system-ui, Arial`) en todo: la VM del laboratorio no tiene salida
a internet, así que nada de fuentes de Google Fonts. Los códigos de expediente,
matrícula y precio usan una pila monoespaciada (`ui-monospace, Consolas, "DejaVu Sans
Mono"`) porque son datos que el cliente copia o compara carácter a carácter, igual que
una matrícula real.

## Componentes

- **Pestañas** (`nav.pestanas`): alternar entre "Pedir cita" y "Consultar cita" sin
  perder el usuario de vista en qué pantalla está.
- **Resguardo** (`.resguardo`): el expediente recién creado, en una caja con borde
  discontinuo, como un tique de taller de verdad.
- **Ficha** (`dl.ficha`): el resultado de una consulta, en pares etiqueta/valor.
- **Pastilla de estado** (`.estado`, `.estado-realce`): color por estado
  (`pendiente` gris, `en_taller` naranja, `listo` verde, `entregado` gris oscuro). En
  el panel se pinta con `panel.js` sin tocar el HTML que genera PHP, para no romper las
  comprobaciones automatizadas que leen esa tabla tal cual la manda el servidor.
- **Estado del servidor** (`.estado-servidor`, `.punto`): un punto de color en vez de
  solo la palabra "operativo", y un enlace de vuelta al panel — antes `info.php` no
  tenía ni lo uno ni lo otro.

## Accesibilidad

Foco visible (`:focus-visible`) en todos los campos y botones; contraste AA en los
colores de texto sobre fondo; sin animaciones (no hacían falta).

## Qué falta por hacer tras este cambio

- Volver a desplegar en la VM (`deploy/instalar.sh`) y repetir `tests/ejecutar.sh`,
  `tests/red.sh` y `tests/recorrido.py` para tener evidencia fresca — la de
  `evidencias/` es de antes del rediseño y de antes de la consulta pública.
- Revisar `docs/memoria.pdf` / el Word de la memoria para que las capturas que
  enseñen coincidan con el nuevo diseño.
