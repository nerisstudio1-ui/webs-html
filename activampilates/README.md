# Tema Activa'M Pilates (WordPress, editor de bloques)

Tema basado en el diseño de www.activampilates.cat. Incluye todas sus fotos y vídeos. Las páginas se editan con el **editor normal de WordPress** (bloques). **No hace falta Elementor** ni ningún otro maquetador.

- `activam-pilates.zip`: el tema listo para subir a WordPress.
- `activam-pilates/`: el código del tema (por si hay que retocarlo).

## Instalación (5 minutos)

1. **WordPress actualizado** (Escritorio → Actualizaciones). Las páginas están hechas con los bloques de la última versión de WordPress.
2. **Plugin**: Plugins → Añadir nuevo → **Contact Form 7** (para el formulario de contacto). Si tenías Elementor y no lo usas para nada más, lo puedes desactivar.
3. **Subir el tema**: Apariencia → Temas → Añadir nuevo → Subir tema → `activam-pilates.zip` → Activar.
   > El zip pesa unos 20 MB. Si el hosting lo rechaza por tamaño, súbelo por FTP / Administrador de archivos a `wp-content/themes/` (descomprimido).
4. **Importar la web**: Apariencia → **Importar web Activa'M** → *Importar la web*.

El importador hace todo esto:

- Sube las fotos, los iconos, el logo y los vídeos a la Biblioteca de medios.
- Crea las páginas **Inicio, Sobre nosotros, Horarios, Servicios y tarifas, Contacto y Preguntas frecuentes** con bloques, además de **Aviso legal, Política de privacidad y Política de cookies**.
- Pone *Inicio* como portada y crea el **menú principal** y el **menú legal** del pie.
- Crea el **formulario de contacto** (Contact Form 7). Los mensajes llegan al email del Personalizador.
- Pone el **logo** y el **icono del sitio**.

No borra nada. Si ya existe una página con el mismo nombre, crea la nueva al lado (por ejemplo `/contacto-2/`). Si la web ya se había importado antes con Elementor, al volver a importar las páginas pasan a bloques.

## Qué se edita y dónde

| Qué | Dónde |
| --- | --- |
| Textos, fotos, vídeos, secciones y orden de cada página | Páginas → *Editar* (editor de bloques) |
| Colores y tipografías de un bloque | Selecciona el bloque → panel derecho → *Estilos* (están los colores y fuentes de la marca) |
| Logo e icono | Apariencia → Personalizar → Identidad del sitio |
| Menú superior y menú legal | Apariencia → Menús |
| Cabecera (transparente sobre el vídeo, fija, botón) | Apariencia → Personalizar → Tema Activa'M → Cabecera |
| Pie: frase y botón bajo el logo, título del menú, dirección, teléfono, email, redes, copyright, logo del pie | Apariencia → Personalizar → Tema Activa'M → Pie de página y contacto |
| Botón flotante de WhatsApp | Apariencia → Personalizar → Tema Activa'M → Botón de WhatsApp |

### Trucos del editor

- **Cambiar una foto**: haz clic en la imagen → *Reemplazar*.
- **Cambiar el vídeo de la portada**: haz clic en el bloque *Portada* (Cover) → *Reemplazar*.
- **Añadir un testimonio**: en *Experiencias Reales*, selecciona un testimonio → menú ⋮ → *Duplicar* y cambia el texto.
- **Añadir una pregunta frecuente**: selecciona una pregunta → menú ⋮ → *Duplicar*.
- **Horarios**: haz clic en una celda de la tabla y escribe. Para añadir filas: menú de la tabla → *Insertar fila*.
- **Página nueva con el mismo aspecto**: en el panel derecho → *Plantilla* → **Ancho completo (sin título)**.
- La lista de bloques (icono ☰ arriba a la izquierda) ayuda a mover secciones enteras.

### Clases CSS del tema (Bloque → Avanzado → Clases CSS adicionales)

- `activam-card`: tarjeta blanca con borde fino (Servicios y tarifas).
- `activam-circle`: imagen recortada en círculo (Nosotros).
- `activam-slider`: en un Grupo, convierte lo que hay dentro en carrusel de 2 en 2 con puntos (testimonios).
- `activam-checks`: lista con check redondo (tarifas).
- `activam-line`: rayita fina bajo los títulos (bloque Separador).
- `activam-zoom`: la imagen crece al pasar el ratón.
- `activam-video`: vídeo vertical con esquinas redondeadas.
- `activam-marquee`: texto en movimiento continuo.
- `activam-schedule`: tabla de horarios.
- `activam-faq`: pregunta desplegable (bloque Detalles).

## Instagram automático

La sección "Síguenos en Instagram" de la portada (bloque *Código corto* con `[activam_instagram]`) muestra las últimas publicaciones de la cuenta y se actualiza sola cada hora.

1. Ve a **Apariencia → Instagram**.
2. Pega el token de la cuenta. La misma página explica cómo conseguirlo, y solo hace falta una vez. El tema renueva el token cada semana, así que no caduca.
3. Elige cuántas publicaciones mostrar (4, 8 o 12).
   - También puedes usar `[activam_instagram numero="8"]` en cualquier página.

- **Alternativa sin token:** instala el plugin gratuito *Smash Balloon Social Photo Feed* y conecta la cuenta allí. El tema lo usa automáticamente.
- **Antes de conectar nada:** se ven vídeos de muestra, y solo el administrador ve un aviso.
- **Si Instagram falla:** se siguen mostrando las últimas publicaciones que se cargaron bien.

## Pendiente de completar

- **Feed de Instagram**: en la web original, debajo de los testimonios hay un feed de Instagram hecho con un plugin (Trustindex). En el tema ese espacio lleva cuatro vídeos de las clases. Si instalas un plugin de feed, sustituye ese bloque por un bloque *Shortcode* con su código.
- **Idiomas**: la web actual usa Weglot para el catalán. Basta con instalarlo de nuevo; el tema es compatible.
