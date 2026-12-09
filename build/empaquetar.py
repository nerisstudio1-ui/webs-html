#!/usr/bin/env python3
"""
Empaqueta la web en un solo archivo HTML.

Genera dos versiones:

  dist/cristina-falcon-completa.html
      Todo dentro: estilos, guiones, tipografías e imágenes en base64.
      Se abre con doble clic, sin servidor. Los vídeos NO se empotran
      (pesan 12 MB) y se quedan enlazados a BASE.

  dist/cristina-falcon-widget.html
      Para pegar en un bloque HTML de WordPress. Estilos y guiones dentro,
      pero todo el CSS va encerrado bajo #cfm-web para que no toque nada
      del tema. Imágenes y vídeos se sirven desde BASE.
"""
import base64, io, mimetypes, os, pathlib, re, sys

RAIZ = pathlib.Path(__file__).resolve().parent.parent
ENVOLTORIO = "cfm-web"

# Dónde estarán las imágenes y los vídeos una vez subidos a WordPress.
BASE = sys.argv[1] if len(sys.argv) > 1 else "https://TU-DOMINIO.com/wp-content/uploads/cristina/"


def leer(rel):
    return (RAIZ / rel).read_text(encoding="utf-8")


def a_datos(rel):
    ruta = RAIZ / rel
    tipo = mimetypes.guess_type(str(ruta))[0] or "application/octet-stream"
    return f"data:{tipo};base64," + base64.b64encode(ruta.read_bytes()).decode()


# ---------------------------------------------------------------- tipografías
def sin_comentarios(css):
    """Fuera los comentarios. Importa porque dentro hay un bloque comentado
    (Hatton y Agrandir) que apunta a archivos que no están."""
    return re.sub(r"/\*.*?\*/", "", css, flags=re.S)


def fuentes_en_linea(css):
    """Mete cada .woff2 dentro del propio CSS, en base64."""
    def cambio(m):
        rel = "assets/fonts/" + m.group(1)
        return 'url("%s")' % a_datos(rel) if (RAIZ / rel).exists() else m.group(0)
    return re.sub(r'url\("\.\./fonts/([^"]+)"\)', cambio, css)


# ------------------------------------------------------------------- alcance
NO_TOCAR = ("@font-face", "@keyframes", "@-webkit-keyframes", "@import", "@charset")
RECURSIVAS = ("@media", "@supports", "@container", "@layer")


def acotar_selector(sel):
    sel = sel.strip()
    if not sel or sel.startswith("%"):
        return sel
    if sel in (":root", "html", "body"):
        return "#" + ENVOLTORIO
    if sel.startswith(("html ", "body ")):
        return "#%s %s" % (ENVOLTORIO, sel.split(" ", 1)[1])
    if sel.startswith("html.") or sel.startswith("body."):
        # p. ej. body.nav-open .nav
        resto = sel.split(" ", 1)
        clase = resto[0].split(".", 1)[1]
        cola = " " + resto[1] if len(resto) > 1 else ""
        return "#%s.%s%s" % (ENVOLTORIO, clase, cola)
    if sel == "*":
        return "#%s, #%s *" % (ENVOLTORIO, ENVOLTORIO)
    if sel.startswith("*::"):
        return "#%s *%s" % (ENVOLTORIO, sel[1:])
    if sel.startswith("::selection") or sel.startswith(":focus-visible"):
        return "#%s %s" % (ENVOLTORIO, sel)
    return "#%s %s" % (ENVOLTORIO, sel)


def acotar(css):
    """Encierra todas las reglas bajo #cfm-web, respetando las @-reglas."""
    salida, i, n = [], 0, len(css)
    while i < n:
        llave = css.find("{", i)
        if llave == -1:
            salida.append(css[i:])
            break
        cabeza = css[i:llave]
        # comentarios sueltos antes del selector
        pre, sel = "", cabeza
        ult = cabeza.rfind("*/")
        if ult != -1:
            pre, sel = cabeza[:ult + 2], cabeza[ult + 2:]

        # buscar el cierre equilibrado
        prof, j = 1, llave + 1
        while j < n and prof:
            if css[j] == "{":
                prof += 1
            elif css[j] == "}":
                prof -= 1
            j += 1
        cuerpo = css[llave + 1:j - 1]

        limpio = sel.strip()
        if limpio.startswith(NO_TOCAR):
            salida.append(pre + sel + "{" + cuerpo + "}")
        elif limpio.startswith(RECURSIVAS):
            salida.append(pre + sel + "{" + acotar(cuerpo) + "}")
        else:
            nuevos = ", ".join(acotar_selector(s) for s in limpio.split(",") if s.strip())
            salida.append(pre + "\n" + nuevos + " {" + cuerpo + "}")
        i = j
    return "".join(salida)


# --------------------------------------------------------------------- medios
def leer_ubicaciones():
    """Dónde vive cada archivo en la biblioteca de medios.

    WordPress reparte lo que subes en carpetas por año y mes, según cuándo
    lo subes, así que una sola base no sirve: lo de septiembre quedó en
    /uploads/2026/09/ y lo de octubre en /uploads/2026/10/. En
    build/medios-url.txt se anota la dirección completa de los que no están
    en la carpeta por defecto.
    """
    f = os.path.join(os.path.dirname(os.path.abspath(__file__)), "medios-url.txt")
    if not os.path.exists(f):
        return {}
    mapa = {}
    with io.open(f, encoding="utf-8") as h:
        for linea in h:
            linea = linea.split("#")[0].strip()
            if "=" in linea:
                nombre, url = linea.split("=", 1)
                mapa[nombre.strip()] = url.strip()
    return mapa


UBICACIONES = leer_ubicaciones()


def url_de(nombre):
    return UBICACIONES.get(nombre, BASE + nombre)


def a_ruta_de_raiz(texto):
    """Quita el dominio de las direcciones de la biblioteca de medios.

    En el widget las imágenes viven en el MISMO WordPress que sirve la
    página, así que no hace falta nombrar el dominio: basta con la ruta
    desde la raíz. Y conviene no nombrarlo, porque el dominio cambia.

    Pasó en diciembre de 2026: la web se dejó de servir desde la dirección
    temporal de Hostinger, esa quedó aparcada, y las sesenta y tantas
    imágenes seguían pidiéndose allí. La página se veía entera —el HTML va
    pegado dentro de la entrada— pero no cargaba ni una foto.

    Con la ruta desde la raíz da igual desde qué dominio se sirva: hoy, el
    día que se conecte el definitivo y el día que se mude otra vez.
    """
    return re.sub(r'https?://[^/"\'\s]+/wp-content/uploads/', '/wp-content/uploads/', texto)


def carpetas_de_medios():
    """Todas las carpetas de la biblioteca que se usan, sin repetir."""
    bases = [BASE]
    for url in UBICACIONES.values():
        b = url.rsplit("/", 1)[0] + "/"
        if b not in bases:
            bases.append(b)
    return bases


# El guion de rescate va arriba del todo del widget, antes de que el
# navegador encuentre la primera <img>: así el detector está puesto cuando
# empiezan a fallar.
RESCATE = """
/* WordPress guarda cada subida en una carpeta por año y mes, segun el dia
   en que se sube. El HTML lleva anotada la carpeta de cada archivo, pero si
   una subida acaba en otra distinta —porque se hizo otro mes, o se repitio—
   la imagen da 404 y en la pagina queda un hueco con el texto alternativo.

   Esto lo recoge: cuando una imagen falla, se vuelve a pedir el mismo
   nombre en las demas carpetas conocidas, una detras de otra. Si no esta en
   ninguna se deja como estaba y no se insiste mas. */
(function () {
  var CARPETAS = %(carpetas)s;

  function reintentar(img) {
    var src = img.getAttribute('src') || '';
    var nombre = src.split('?')[0].split('/').pop();
    if (!nombre) return;
    var i = +(img.getAttribute('data-carpeta') || 0);
    while (i < CARPETAS.length && CARPETAS[i] + nombre === src) i++;
    if (i >= CARPETAS.length) return;
    img.setAttribute('data-carpeta', i + 1);
    img.src = CARPETAS[i] + nombre;
  }

  document.addEventListener('error', function (ev) {
    var t = ev.target;
    if (t && t.tagName === 'IMG') reintentar(t);
  }, true);

  /* Por si alguna se cayo antes de llegar aqui, o mas tarde al entrar en
     pantalla: una imagen terminada y sin pixeles es una imagen rota. */
  function barrido() {
    var todas = document.querySelectorAll('img');
    for (var k = 0; k < todas.length; k++) {
      var im = todas[k];
      if (im.complete && im.naturalWidth === 0 && im.getAttribute('src')) reintentar(im);
    }
  }
  if (document.readyState === 'complete') barrido();
  else window.addEventListener('load', barrido);
})();
"""


def medios(texto, empotrar_imagenes):
    """Cambia las rutas de assets/img y assets/video.

    Los SVG van siempre dentro del archivo: WordPress los rechaza al subir,
    por seguridad, y el logotipo es un SVG. Además pesan poco.
    """
    def cambio(m):
        rel = m.group(1)
        if rel.endswith(".svg"):
            return m.group(0).replace(rel, a_datos(rel))
        if rel.startswith(("assets/video/", "assets/docs/")):
            return m.group(0).replace(rel, url_de(rel.split("/")[-1]))
        if empotrar_imagenes:
            return m.group(0).replace(rel, a_datos(rel))
        return m.group(0).replace(rel, url_de(rel.split("/")[-1]))
    return re.sub(r'(?:src|href|poster)="(assets/(?:img|video|docs)/[^"]+)"', cambio, texto)


# ---------------------------------------------------------------------- build
def comprobar_etiquetas(cuerpo):
    """Aborta si las <div> no cuadran.

    En el widget todo el contenido cuelga de un <div id="cfm-web">, y de ahí
    cuelga también el alcance del CSS. Un </div> de más lo cierra antes de
    tiempo: el navegador saca de dentro todo lo que venga después, esas
    secciones se quedan sin ninguna regla aplicada, las imágenes salen a su
    tamaño natural y la página se va de ancho. Se ve raro, pero no da ningún
    error, así que conviene que el empaquetado no lo deje pasar.
    """
    prof, minimo = 0, 0
    for m in re.finditer(r"<(/?)div\b[^>]*?(/?)>", cuerpo):
        if m.group(2) == "/":        # <div/>, que no abre nada
            continue
        prof += -1 if m.group(1) else 1
        minimo = min(minimo, prof)
    if prof or minimo:
        sys.exit("index.html tiene las <div> descuadradas: saldo %d, mínimo %d.\n"
                 "Sobra un </div> o falta un <div>. No se ha generado nada."
                 % (prof, minimo))


def construir(widget, destino):
    html = leer("index.html")

    cuerpo = re.search(r"<body>(.*)</body>", html, re.S).group(1)
    comprobar_etiquetas(cuerpo)
    cuerpo = re.sub(r'\s*<script src="[^"]+"></script>', "", cuerpo)

    css = (fuentes_en_linea(sin_comentarios(leer("assets/css/fonts.css")))
           + "\n" + leer("assets/css/styles.css"))
    if widget:
        css = acotar(css)
    js = "\n".join(leer("assets/js/" + f) for f in ("config.js", "i18n.js", "main.js"))

    cuerpo = medios(cuerpo, empotrar_imagenes=not widget)
    css = medios(css, empotrar_imagenes=not widget)

    carpetas = carpetas_de_medios()
    if widget:
        cuerpo = a_ruta_de_raiz(cuerpo)
        css = a_ruta_de_raiz(css)
        carpetas = [a_ruta_de_raiz(c) for c in carpetas]
    rescate = RESCATE % {"carpetas": repr(carpetas).replace("'", '"')}

    if widget:
        # Dentro de una página de WordPress hay que renunciar a un par de
        # cosas que sí valen cuando la web ocupa la pantalla entera.
        css += """

/* ----------------------------------------------------------------------
   Ajustes para vivir dentro de una página de WordPress
   ---------------------------------------------------------------------- */

/* La cabecera fija se sale del bloque y se planta encima de la del tema.
   Dentro de una página tiene que quedarse quieta donde está. */
#%(w)s .header { position: static; background: var(--crema); box-shadow: 0 1px 0 var(--line); }
#%(w)s .header.is-stuck { backdrop-filter: none; }

/* La portada a pantalla completa deja de tener sentido cuando encima hay
   una cabecera del tema y debajo un pie. */
#%(w)s .hero { min-height: 82vh; padding-top: clamp(2rem, 5vw, 4rem); }

/* El menú de móvil. Estuvo un tiempo en «absolute», pensando en no tapar
   la cabecera del tema, pero dentro de WordPress la cabecera de la web
   deja de estar posicionada y un «absolute» sin ancestro posicionado se va
   al origen del documento: con la página desplazada, el panel se abría
   fuera de la pantalla. Fijo a la ventana y por encima del tema, que es lo
   que se espera de un menú de móvil. */
@media (max-width: 62rem) {
  #%(w)s .nav { position: fixed; z-index: 2000; }
}

/* A todo lo ancho, aunque el tema meta el contenido en un contenedor
   estrecho. Los márgenes negativos compensan lo que el contenedor aparta
   por cada lado.

   El ancho sale de --ancho-real, que pone el guion con la anchura del
   documento SIN la barra de desplazamiento. Con 100vw a secas la página
   se queda unos píxeles más ancha que la ventana y aparece una barra
   horizontal. 100vw queda de reserva por si el guion no llega a correr. */
#%(w)s {
  width: var(--ancho-real, 100vw);
  max-width: var(--ancho-real, 100vw);
  margin-left: calc(50%% - var(--ancho-real, 100vw) / 2);
  margin-right: calc(50%% - var(--ancho-real, 100vw) / 2);
}
""" % {"w": ENVOLTORIO}

        doc = (
            "<!-- ==========================================================\n"
            "     Cristina Falcón Maldonado — para un bloque HTML personalizado\n"
            "     Los estilos van encerrados bajo #cfm-web: no tocan el tema.\n"
            "     Las imágenes y los vídeos se piden a /wp-content/uploads/ del\n"
            "     propio WordPress que sirve esta página: sin dominio, para que\n"
            "     siga funcionando el día que la web cambie de dirección.\n"
            "     ========================================================== -->\n"
            f'<div id="{ENVOLTORIO}">\n'
            f"<script>\n{rescate}\n</script>\n"
            f"<style>\n{css}\n</style>\n{cuerpo}\n"
            f"<script>\n{js}\n</script>\n</div>\n"
        )
    else:
        cabecera = re.search(r"<head>(.*)</head>", html, re.S).group(1)
        cabecera = re.sub(r'\s*<link rel="(?:preload|stylesheet)"[^>]*>', "", cabecera)
        doc = ("<!DOCTYPE html>\n<html lang=\"es\">\n<head>" + cabecera +
               f"\n<style>\n{css}\n</style>\n</head>\n<body>{cuerpo}\n"
               f"<script>\n{js}\n</script>\n</body>\n</html>\n")

    (RAIZ / destino).write_text(doc, encoding="utf-8")
    kb = (RAIZ / destino).stat().st_size // 1024
    print("  %-42s %6d KB" % (destino, kb))


construir(widget=False, destino="dist/cristina-falcon-completa.html")
construir(widget=True,  destino="dist/cristina-falcon-widget.html")
print("\n  Medios enlazados a:", BASE)
