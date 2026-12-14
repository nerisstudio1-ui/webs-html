# Tema Activa'M Pilates (WordPress + Elementor)

Tema basado en el diseño de www.activampilates.cat. Incluye todas sus fotos y vídeos. Todo se edita con **Elementor**.

- `activam-pilates.zip`: el tema listo para subir a WordPress.
- `activam-pilates/`: el código del tema (por si hay que retocarlo).

## Instalación (5 minutos)

1. **Plugins** (Plugins → Añadir nuevo):
   - **Elementor**: obligatorio (la versión gratuita basta).
   - **Contact Form 7**: para el formulario de contacto.
2. **Subir el tema**: Apariencia → Temas → Añadir nuevo → Subir tema → `activam-pilates.zip` → Activar.
   > El zip pesa unos 20 MB. Si el hosting lo rechaza por tamaño, súbelo por FTP / Administrador de archivos a `wp-content/themes/` (descomprimido).
3. **Importar la web**: Apariencia → **Importar web Activa'M** → *Importar la web*.

El importador hace todo esto:

- Sube las **19 imágenes (fotos, logo e icono) y los 10 vídeos** a la Biblioteca de medios.
- Crea las páginas **Inicio, Sobre nosotros, Horarios, Servicios y tarifas, Contacto y Preguntas frecuentes**, montadas con Elementor, además de **Aviso legal, Política de privacidad y Política de cookies**.
- Pone *Inicio* como portada y crea el **menú principal** y el **menú legal** del pie.
- Crea el **formulario de contacto** (Contact Form 7). Los mensajes llegan al email del Personalizador.
- Aplica los **colores y tipografías globales** en Elementor → Ajustes del sitio (Gayathri, Poppins, Fredoka y Gilda Display).
- Pone el **logo** y el **icono del sitio**.

No borra nada. Si ya existe una página con el mismo nombre, crea la nueva al lado (por ejemplo `/contacto-2/`).

## Qué se edita y dónde

| Qué | Dónde |
| --- | --- |
| Textos, fotos, vídeos, secciones y orden de cada página | Páginas → *Editar con Elementor* |
| Colores y tipografías de todos los bloques | Elementor → Ajustes del sitio → Colores / Tipografía globales |
| Logo e icono | Apariencia → Personalizar → Identidad del sitio |
| Menú superior y menú legal | Apariencia → Menús |
| Cabecera (transparente sobre el vídeo, fija, botón) | Apariencia → Personalizar → Tema Activa'M → Cabecera |
| Pie: frase y botón bajo el logo, título del menú, dirección, teléfono, email, redes, copyright, logo del pie | Apariencia → Personalizar → Tema Activa'M → Pie de página y contacto |
| Botón flotante de WhatsApp | Apariencia → Personalizar → Tema Activa'M → Botón de WhatsApp |
| Colores de cabecera, pie y fondo | Apariencia → Personalizar → Colores / Cabecera / Pie |

Con **Elementor Pro** o con **Elementor Header & Footer Builder** también se pueden diseñar la cabecera y el pie arrastrando bloques. El tema los detecta y deja de mostrar los suyos.

### Clases CSS del tema (Elementor → Avanzado → Clases CSS)

- `activam-zoom`: la imagen crece al pasar el ratón.
- `activam-feature`: tarjeta de beneficio con foto.
- `activam-testimonial` / `activam-price`: tarjeta blanca con sombra.
- `activam-video`: vídeo vertical con esquinas redondeadas.
- `activam-marquee`: texto en movimiento continuo.
- `activam-schedule`: tabla de horarios con el estilo de la marca.
- `activam-faq`: acordeón de preguntas frecuentes.
- `activam-map`: mapa con esquinas redondeadas y tono cálido.

## Pendiente de completar

- **Horarios**: en la web actual el horario sale de un plugin y no tiene datos visibles, así que las tablas vienen con las horas como ejemplo y los días con "—". Hay que editarlas en Horarios → Editar con Elementor → tabla (widget Editor de texto).
- **Idiomas**: la web actual usa Weglot para el catalán. Basta con instalarlo de nuevo; el tema es compatible.
