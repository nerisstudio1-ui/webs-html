#!/usr/bin/env python3
"""Genera el tema de bloques de WordPress «Activa'M» (activam/tema/activam/ y activam/tema/activam.zip).

Todo el contenido de la landing se escribe con bloques nativos de WordPress (grupos, títulos, párrafos,
imágenes, botones, desplegables…), así el cliente puede editar cada texto, foto y botón desde el editor.
Los textos salen de build.py (los mismos que la web estática).

Uso:  python3 activam/src/theme.py
"""
import json
import re
import shutil
import sys
import zipfile
from pathlib import Path
from urllib.parse import quote

SRC = Path(__file__).resolve().parent
sys.path.insert(0, str(SRC))
import build as B  # noqa: E402
import legal_textos as L  # noqa: E402

ROOT = SRC.parent
OUT = ROOT / "tema"
THEME = OUT / "activam"
FONTS = Path(sys.argv[1]) if len(sys.argv) > 1 else None  # carpeta con quicksand-latin-*-normal.woff2
VERSION = "1.1.0"
BEHOLD_FEED = "bVCFyndDueKGkxnuijOj"

PAGE_URL = {"es": "/", "ca": "/ca/"}
LEGAL_SLUGS = ["/aviso-legal/", "/privacidad/", "/cookies/"]
IMAGES = ["logotipo-burdeos.png", "logo-beige.png", "simbolo-burdeos.png", "hero-wide.jpg", "arco-1.jpg", "arco-2.jpg",
          "svc-entrenamiento.jpg", "svc-rehabilitacion.jpg", "svc-nutricion.jpg", "grupo.jpg", "og.jpg",
          "video-poster.jpg"]


# --------------------------------------------------------------------------- helpers de bloques
def attrs(d):
    """Serializa atributos igual que WordPress (escapa -- < > & y comillas dentro de cadenas)."""
    d = {k: v for k, v in d.items() if v not in (None, "", {}, [])}
    if not d:
        return ""
    s = json.dumps(d, ensure_ascii=False, separators=(",", ":"))
    s = s.replace("--", "\\u002d\\u002d").replace("<", "\\u003c").replace(">", "\\u003e").replace("&", "\\u0026")
    s = s.replace('\\"', "\\u0022")
    return " " + s


def img(name):
    return f"@@IMG:{name}@@"  # se sustituye por PHP al escribir el patrón


def php_images(markup):
    return re.sub(r"@@IMG:([\w.-]+)@@", r"<?php echo esc_url( get_theme_file_uri( 'assets/img/\1' ) ); ?>", markup)


def cls(*names):
    return " ".join(n for n in names if n)


def group(inner, cls_name="", tag="div", anchor=""):
    a = {"tagName": tag if tag != "div" else None, "anchor": anchor or None, "className": cls_name or None,
         "layout": {"type": "default"}}
    id_attr = f' id="{anchor}"' if anchor else ""
    return (f"<!-- wp:group{attrs(a)} -->\n<{tag}{id_attr} class=\"{cls('wp-block-group', cls_name)}\">"
            f"{''.join(inner)}</{tag}>\n<!-- /wp:group -->\n")


def heading(text, level=2, cls_name=""):
    a = {"level": level if level != 2 else None, "className": cls_name or None}
    return (f"<!-- wp:heading{attrs(a)} -->\n<h{level} class=\"{cls('wp-block-heading', cls_name)}\">{text}</h{level}>\n"
            f"<!-- /wp:heading -->\n")


def para(text, cls_name=""):
    a = {"className": cls_name or None}
    c = f' class="{cls_name}"' if cls_name else ""
    return f"<!-- wp:paragraph{attrs(a)} -->\n<p{c}>{text}</p>\n<!-- /wp:paragraph -->\n"


def ulist(items, cls_name=""):
    a = {"className": cls_name or None}
    lis = "".join(f"<!-- wp:list-item -->\n<li>{i}</li>\n<!-- /wp:list-item -->\n" for i in items)
    return f"<!-- wp:list{attrs(a)} -->\n<ul class=\"{cls('wp-block-list', cls_name)}\">{lis}</ul>\n<!-- /wp:list -->\n"


def image(name, alt="", cls_name="", href=""):
    a = {"sizeSlug": "full", "linkDestination": "custom" if href else None, "className": cls_name or None}
    tag = f'<img src="{img(name)}" alt="{alt}"/>'
    if href:
        tag = f'<a href="{href}">{tag}</a>'
    return (f"<!-- wp:image{attrs(a)} -->\n<figure class=\"{cls('wp-block-image size-full', cls_name)}\">{tag}</figure>\n"
            f"<!-- /wp:image -->\n")


def button(text, href, style="solid", new_tab=False, cls_name=""):
    c = cls("is-style-" + style if style else "", cls_name)
    a = {"className": c or None}
    extra = ' target="_blank" rel="noreferrer noopener"' if new_tab else ""
    return (f"<!-- wp:button{attrs(a)} -->\n<div class=\"{cls('wp-block-button', c)}\">"
            f"<a class=\"wp-block-button__link wp-element-button\" href=\"{href}\"{extra}>{text}</a></div>\n"
            f"<!-- /wp:button -->\n")


def buttons(*btns, cls_name=""):
    a = {"className": cls_name or None}
    return f"<!-- wp:buttons{attrs(a)} -->\n<div class=\"{cls('wp-block-buttons', cls_name)}\">{''.join(btns)}</div>\n<!-- /wp:buttons -->\n"


def details(summary, inner, open_=False):
    a = {"showContent": True if open_ else None}
    o = " open" if open_ else ""
    return (f"<!-- wp:details{attrs(a)} -->\n<details class=\"wp-block-details\"{o}><summary>{summary}</summary>"
            f"{inner}</details>\n<!-- /wp:details -->\n")


def shortcode(code):
    return f"<!-- wp:shortcode -->\n{code}\n<!-- /wp:shortcode -->\n"


def raw_html(code):
    return f"<!-- wp:html -->\n{code}\n<!-- /wp:html -->\n"


def nav_link(label, url, new_tab=False):
    a = {"label": label, "url": url, "kind": "custom", "opensInNewTab": True if new_tab else None}
    return f"<!-- wp:navigation-link{attrs(a)} /-->\n"


def strip_svg(s):
    return re.sub(r"<svg.*?</svg>", "", s).strip()


# --------------------------------------------------------------------------- la página
def page(lang):
    t = B.LANGS[lang]
    wa = {k: B.WA + quote(t[k]) for k in ("wa_general", "wa_pt", "wa_rh", "wa_nu")}
    em = B.em_last
    langs = " ".join(f"<strong>{o['label']}</strong>" if code == lang else
                     f'<a href="{PAGE_URL[code]}" hreflang="{code}">{o["label"]}</a>' for code, o in B.LANGS.items())
    pilates = "https://www.activampilates.cat/"
    insta_url = "https://www.instagram.com/activamstandreu/"
    feats = lambda rows: ulist([f"<strong>{h}</strong>{p}" for h, p in rows], "feats")
    out = []

    # Cabecera
    out.append(group([
        group([
            f"<!-- wp:navigation{attrs({'overlayMenu': 'mobile', 'className': 'main-nav', 'layout': {'type': 'flex', 'justifyContent': 'left'}})} -->\n"
            + nav_link(t["nav_about"], "#" + t["id_about"])
            + nav_link(t["nav_services"], "#" + t["id_services"])
            + nav_link(t["steps_h2"], "#" + t["id_how"])
            + nav_link(t["nav_groups"], pilates, True)
            + nav_link(t["nav_faq"], "#" + t["id_faq"])
            + "<!-- /wp:navigation -->\n",
            image("logotipo-burdeos.png", "Activa'M · Entrenament personal &amp; rehabilitació", "logo", "#top"),
            group([para(langs, "langs"), buttons(button(t["cta_short"], wa["wa_general"], "solid", True), cls_name="head-cta")],
                  "nav-right"),
        ], "wrap nav"),
    ], "site-head", "header", "top"))

    # Hero (bloque Portada: la foto de fondo se cambia desde el editor)
    hero_inner = group([
        heading(t["hero_h1_em"], 1),
        para(t["hero_p"]),
        para(t["hero_meta"], "kicker"),
        buttons(button(t["cta_long"], wa["wa_general"], "light", True),
                button(t["intro_cta"], "#" + t["id_services"], "ghost"), cls_name="hero-btns"),
    ], "wrap")
    cover_a = {"url": img("hero-wide.jpg"), "dimRatio": 0, "isUserOverlayColor": True, "isDark": True,
               "tagName": "section", "className": "hero", "layout": {"type": "default"}}
    out.append(
        f"<!-- wp:cover{attrs(cover_a)} -->\n<section class=\"wp-block-cover hero\">"
        f"<img class=\"wp-block-cover__image-background\" alt=\"\" src=\"{img('hero-wide.jpg')}\" data-object-fit=\"cover\"/>"
        f"<span aria-hidden=\"true\" class=\"wp-block-cover__background has-background-dim-0 has-background-dim\"></span>"
        f"<div class=\"wp-block-cover__inner-container\">{hero_inner}</div></section>\n<!-- /wp:cover -->\n")

    # Intro / Nosotros
    out.append(group([group([
        group([image("arco-1.jpg", t["alt_hero"]), image("arco-2.jpg", t["alt_intro1"])], "stack"),
        group([para(t["intro_eyebrow"], "kicker"), para(t["intro_lead"], "lead"), feats(t["feats"]),
               buttons(button(t["cta_long"], "#" + t["id_book"], "solid"))]),
    ], "wrap intro-grid")], "intro", "section", t["id_about"]))

    # Servicios
    def svc(anchor, photo, alt, title, short, long_, sub, items, link):
        return group([
            image(photo, alt, "svc-img"),
            heading(em(title), 3),
            details(t["lbl_start"], para(short), True),
            details(t["lbl_how"], para(long_)),
            details(sub, ulist(items)),
            buttons(button(t["cta_short"], link, "solid", True)),
        ], "svc", "article", anchor)

    out.append(group([group([
        group([heading(t["svc_q"]), para(t["svc_p"])], "split-head"),
        group([
            svc(t["id_pt"], "svc-entrenamiento.jpg", t["alt_svc_pt"], t["pt_title"], t["pt_short"], t["pt_long"],
                t["ideal_for"], t["pt_list"], wa["wa_pt"]),
            svc(t["id_rehab"], "svc-rehabilitacion.jpg", t["alt_svc_rh"], t["rh_title"], t["rh_short"], t["rh_long"],
                t["rh_sub"], t["rh_list"], wa["wa_rh"]),
            svc(t["id_nutri"], "svc-nutricion.jpg", t["alt_svc_nu"], t["nu_title"], t["nu_short"], t["nu_long"],
                t["nu_sub"], t["nu_list"], wa["wa_nu"]),
        ], "svc-grid"),
        group([
            image("grupo.jpg", t["gr_title"], "ph", pilates),
            group([para("Activa'M Pilates Training", "kicker"), heading(em(t["gr_title"]), 3), para(t["pilates_p"]),
                   buttons(button(t["gr_more"], pilates, "outline", True))], "body"),
        ], "group-card"),
    ], "wrap")], "services", "section", t["id_services"]))

    # Método
    out.append(group([group([
        group([para(t["steps_h2"], "kicker"), heading(t["method_h2"])], "center-head"),
        group([group([para(f"0{i}", "num"), heading(h, 3), para(p)], "mcard")
               for i, (_, h, p) in enumerate(t["steps"], 1)], "method-grid"),
        buttons(button(t["step1_cta"], "#" + t["id_book"], "solid"), cls_name="center-cta"),
    ], "wrap")], "method", "section", t["id_how"]))

    # Para quién
    out.append(group([group([
        group([para(t["fw_eyebrow"], "kicker"), heading(t["fw_h2_em"]), para(t["fw_p"], "lead"),
               image("og.jpg", t["alt_hero"], "fw-photo")]),
        group([feats(t["fw_cards"]), buttons(button(t["cta_long"], "#" + t["id_book"], "solid"))]),
    ], "wrap fw-grid")], "forwhom", "section"))

    # Vídeo: de momento una foto con el título encima; cuando llegue el vídeo se cambia por un bloque Vídeo
    out.append(group([group([
        f"<!-- wp:image{attrs({'sizeSlug': 'full', 'className': 'video-frame'})} -->\n<figure class=\"wp-block-image size-full video-frame\">"
        f"<img src=\"{img('video-poster.jpg')}\" alt=\"{t['video_h2']}\"/>"
        f"<figcaption class=\"wp-element-caption\">{t['video_h2_em']}</figcaption></figure>\n<!-- /wp:image -->\n",
    ], "wrap")], "video", "section"))

    # Instagram
    out.append(group([
        group([group([
            group([para("@activamstandreu", "kicker"), heading(t["insta_h2_em"])]),
            buttons(button(t["insta_cta"], insta_url, "outline", True), cls_name="insta-btns"),
        ], "split-head")], "wrap"),
        shortcode(f'[activam_instagram feed="{BEHOLD_FEED}"]'),
    ], "insta", "section"))

    # Preguntas frecuentes
    out.append(group([group([
        group([para(t["faq_eyebrow"], "kicker"), heading(t["faq_h2_em"]), para(t["ask_p"]),
               buttons(button("WhatsApp", wa["wa_general"], "solid", True))], "faq-side"),
        group([details(q, para(a), i == 0) for i, (q, a) in enumerate(t["faq"])], "faq-list"),
    ], "wrap faq-grid")], "faq", "section", t["id_faq"]))

    # Pie: llamada final + formulario de cita + datos
    maps = "https://www.google.com/maps/search/?api=1&amp;query=Carrer%20de%20Malats%2022%2C%2008030%20Barcelona"
    legal = " · ".join(f'<a href="{s}">{l}</a>' for s, (_, l) in zip(LEGAL_SLUGS, t["legal"]))
    out.append(group([group([
        group([
            group([heading(t["cta_h2_em"]), para(f"{t['hours']} · Carrer de Malats, 22"),
                   buttons(button(t["cta_long"], wa["wa_general"], "light", True),
                           button(t["directions"], maps, "ghost", True), cls_name="hero-btns")]),
            shortcode(f'[activam_cita idioma="{lang}"]'),
        ], "foot-cta"),
        group([
            group([image("logo-beige.png", "Activa'M", "foot-logo", "#top"), para(t["foot_p"])]),
            group([heading(t["nav_services"], 4), ulist([
                f'<a href="#{t["id_pt"]}">{t["pt_title"]}</a>', f'<a href="#{t["id_rehab"]}">{t["rh_title"]}</a>',
                f'<a href="#{t["id_nutri"]}">{t["nu_title"]}</a>',
                f'<a href="{pilates}" target="_blank" rel="noreferrer noopener">{t["gr_title"]}</a>'])]),
            group([heading("Activa'M", 4), ulist([
                f'<a href="#{t["id_about"]}">{t["nav_about"]}</a>', f'<a href="#{t["id_faq"]}">{t["nav_faq"]}</a>',
                f'<a href="{insta_url}" target="_blank" rel="noreferrer noopener">Instagram</a>',
                '<a href="https://www.facebook.com/activamsantandreu/" target="_blank" rel="noreferrer noopener">Facebook</a>'])]),
            group([heading(t["nav_contact"], 4),
                   para("Carrer de Malats, 22<br>08030 Sant Andreu, Barcelona"), para(t["hours"]),
                   para('<a href="https://wa.me/34626660770">WhatsApp +34 626 660 770</a><br>'
                        '<a href="mailto:info@activam.es">info@activam.es</a>')]),
        ], "foot-grid"),
        group([para("© 2026 Activa'M · Sant Andreu, Barcelona"), para(legal)], "legal"),
    ], "wrap")], "site-foot", "footer", t["id_contact"]))

    return "".join(out)


def fragments(lang):
    """Piezas que el tema pinta con PHP (no se editan en el editor): formulario, botón flotante y datos para Google."""
    t = B.LANGS[lang]
    wa = {k: B.WA + quote(t[k]) for k in ("wa_general",)}
    chip = lambda name, val, checked=False: (f'<label><input type="radio" name="{name}" value="{val}"'
                                            + (' checked' if checked else '') + f'><span>{val}</span></label>')
    f_services = "".join(chip("service", x, i == 0) for i, x in
                         enumerate([t["pt_title"], t["rh_title"], t["nu_title"], t["gr_title"], t["svc_chip_extra"]]))
    f_whens = "".join(chip("when", x, i == 2) for i, x in enumerate(t["whens"]))
    form = (f'<form class="book" id="{t["id_book"]}" data-wa="34626660770" data-tpl="{t["f_tpl"]}" data-any="{t["f_any"]}">\n'
            f'  <h2>{t["book_h2_em"]}</h2>\n  <p>{t["book_p"]}</p>\n'
            f'  <fieldset><legend>{t["f_service"]}</legend><div class="chips">{f_services}</div></fieldset>\n'
            f'  <fieldset><legend>{t["f_when"]}</legend><div class="chips">{f_whens}</div></fieldset>\n'
            f'  <label>{t["f_name"]}<input type="text" name="name" autocomplete="given-name" required placeholder="{t["f_name_ph"]}"></label>\n'
            f'  <label>{t["f_msg"]}<textarea name="msg" rows="2" placeholder="{t["f_msg_ph"]}"></textarea></label>\n'
            f'  <button class="btn-wa" type="submit">{B.ICONS["wa_icon"]} {t["f_submit"]}</button>\n'
            f'  <small>{t["f_note"]}</small>\n</form>')
    float_ = (f'<a class="wa-float" href="{wa["wa_general"]}" target="_blank" rel="noopener" aria-label="{t["cta_wa"]}">'
              f'{B.ICONS["wa_icon"]}<span>{t["float_label"]}</span></a>\n'
              f'<a class="mbar" href="{wa["wa_general"]}" target="_blank" rel="noopener" aria-label="{t["cta_long"]}">'
              f'{B.ICONS["wa_icon"]} {t["cta_short"]}</a>')
    jsonld = json.dumps(json.loads(B.jsonld(t, lang)), ensure_ascii=False)
    # El bloque Código corto pasa la salida por wpautop: sin saltos de línea no añade <p> ni <br>.
    return {"form": form.replace("\n", ""), "float": float_.replace("\n", ""), "jsonld": jsonld}


def fragments_php():
    out = ["<?php\n// Generado por activam/src/theme.py: textos del formulario, botón flotante y datos para Google.\nreturn array(\n"]
    for lang in B.LANGS:
        out.append(f"\t'{lang}' => array(\n")
        for k, v in fragments(lang).items():
            assert "ACTIVAM_EOT" not in v
            out.append(f"\t\t'{k}' => <<<'ACTIVAM_EOT'\n{v}\nACTIVAM_EOT\n\t\t,\n")
        out.append("\t),\n")
    out.append("\t'legal' => array(\n")
    for slug, title, items in L.PAGES:
        body = "".join(heading(x) if k == "h" else para(x) for k, x in items)
        out.append(f"\t\tarray( 'slug' => '{slug}', 'title' => '{title}', 'content' => <<<'ACTIVAM_EOT'\n{body}ACTIVAM_EOT\n\t\t),\n")
    out.append("\t),\n")
    out.append(");\n")
    return "".join(out)


# --------------------------------------------------------------------------- CSS
def theme_css():
    src = (SRC / "template.html").read_text()
    css = src[src.index("<style>") + 7:src.index("</style>")]
    # Variables y reglas comunes que sirven tal cual; las de componentes se reescriben para el marcado de bloques.
    root = css[css.index(":root"):css.index("}", css.index(":root")) + 1]
    return root + "\n" + (SRC / "theme.css").read_text()


# --------------------------------------------------------------------------- archivos del tema
STYLE_HEADER = f"""/*
Theme Name: Activa'M
Theme URI: https://activam.es/
Author: Neris Studio
Description: Tema de bloques a medida para Activa'M (entrenamiento personal, rehabilitación y nutrición en Sant Andreu, Barcelona). Toda la página se edita desde el editor de WordPress.
Version: {VERSION}
Requires at least: 6.6
Tested up to: 7.0
Requires PHP: 7.4
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: activam
*/
"""

FUNCTIONS = r"""<?php
/**
 * Tema Activa'M: estilos, script del formulario de cita y estilos de botón.
 */

add_action( 'after_setup_theme', function () {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
} );

add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'activam', get_stylesheet_uri(), array(), $v );
	wp_enqueue_script( 'activam', get_theme_file_uri( 'assets/js/activam.js' ), array(), $v, array( 'in_footer' => true, 'strategy' => 'defer' ) );
} );

// Estilos de botón que el cliente puede elegir en la barra lateral del editor.
add_action( 'init', function () {
	$styles = array(
		'solid'   => 'Granate',
		'outline' => 'Contorno',
		'light'   => 'Claro (sobre foto o granate)',
		'ghost'   => 'Transparente (sobre foto o granate)',
	);
	foreach ( $styles as $name => $label ) {
		register_block_style( 'core/button', array( 'name' => $name, 'label' => $label ) );
	}
	register_block_pattern_category( 'activam', array( 'label' => "Activa'M" ) );
} );

// Icono del navegador si no se ha elegido uno en Ajustes > Identidad del sitio.
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/png" href="' . esc_url( get_theme_file_uri( 'assets/img/simbolo-burdeos.png' ) ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#49252f">' . "\n";
} );

// Enlaces del pie a las páginas legales: siempre a la página real aunque cambie su dirección.
add_filter( 'render_block_core/paragraph', function ( $html ) {
	if ( false === strpos( $html, 'href="/aviso-legal/"' ) ) {
		return $html;
	}
	foreach ( array( 'aviso-legal', 'privacidad', 'cookies' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			$html = str_replace( 'href="/' . $slug . '/"', 'href="' . esc_url( get_permalink( $page ) ) . '"', $html );
		}
	}
	return $html;
} );

/*
 * Puesta en marcha automática (una vez por versión del tema, al entrar en el escritorio):
 * - Página en castellano y en catalán con su diseño (reutiliza la portada y la página "ca" existentes;
 *   lo que tenían queda guardado en Revisiones).
 * - La página en castellano como portada del sitio.
 * - Páginas Aviso legal, Privacidad y Cookies si no existen.
 */
add_action( 'admin_init', function () {
	$version = wp_get_theme()->get( 'Version' );
	if ( get_option( 'activam_setup' ) === $version || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	update_option( 'activam_setup', $version );
	$registro = WP_Block_Patterns_Registry::get_instance();

	foreach ( array( 'es', 'ca' ) as $idioma ) {
		if ( activam_pagina_idioma( $idioma ) ) {
			continue;
		}
		$patron = $registro->get_registered( 'activam/inicio-' . $idioma );
		if ( ! $patron ) {
			continue;
		}
		$destino = 0;
		if ( 'es' === $idioma ) {
			$portada = (int) get_option( 'page_on_front' );
			if ( 'page' === get_option( 'show_on_front' ) && $portada && false === strpos( (string) get_post_field( 'post_content', $portada ), 'activam_cita' ) ) {
				$destino = $portada;
			}
		} else {
			$antigua = get_page_by_path( 'ca' );
			if ( $antigua && false === strpos( $antigua->post_content, 'activam_cita' ) ) {
				$destino = $antigua->ID;
			}
		}
		if ( $destino ) {
			wp_update_post( array( 'ID' => $destino, 'post_content' => $patron['content'], 'post_status' => 'publish', 'page_template' => '' ) );
		} else {
			wp_insert_post( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'es' === $idioma ? 'Inicio' : 'Inici',
				'post_name'    => 'es' === $idioma ? 'inicio' : 'ca',
				'post_content' => $patron['content'],
			) );
		}
	}

	$es = activam_pagina_idioma( 'es' );
	if ( ! $es ) {
		global $wpdb;
		$es = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE '%activam_cita idioma=\"es\"%' ORDER BY ID DESC LIMIT 1" );
	}
	if ( $es ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $es );
	}

	$piezas = require get_theme_file_path( 'inc/piezas.php' );
	foreach ( $piezas['legal'] as $legal ) {
		if ( ! get_page_by_path( $legal['slug'] ) ) {
			wp_insert_post( array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => $legal['title'],
				'post_name'     => $legal['slug'],
				'post_content'  => $legal['content'],
				'page_template' => 'legal',
			) );
		}
	}
} );

// Idioma de la página actual: la página con slug "ca" (o "inici") es la versión en catalán.
// Idioma de la página actual: es catalán la página que lleva el formulario en catalán
// ([activam_cita idioma="ca"]), tenga el slug que tenga.
function activam_idioma() {
	if ( is_page() ) {
		$contenido = (string) get_post_field( 'post_content', get_queried_object_id() );
		if ( false !== strpos( $contenido, 'idioma="ca"' ) ) {
			return 'ca';
		}
	}
	return 'es';
}

// Dirección de cada versión: castellano = página de inicio; catalán = la página con el patrón en catalán.
function activam_url_idioma( $idioma ) {
	$id = activam_pagina_idioma( $idioma );
	if ( ! $id || (int) get_option( 'page_on_front' ) === $id ) {
		return 'ca' === $idioma && ! $id ? home_url( '/ca/' ) : home_url( '/' );
	}
	return get_permalink( $id );
}

// ID de la página publicada que lleva el patrón de ese idioma (la busca por el formulario [activam_cita idioma="..."]).
function activam_pagina_idioma( $idioma ) {
	static $ids = array();
	if ( ! array_key_exists( $idioma, $ids ) ) {
		global $wpdb;
		$ids[ $idioma ] = (int) $wpdb->get_var( $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s ORDER BY ID DESC LIMIT 1",
			'%' . $wpdb->esc_like( 'activam_cita idioma="' . $idioma . '"' ) . '%'
		) );
	}
	return $ids[ $idioma ];
}

// Los enlaces ES / CA de la cabecera apuntan siempre a la página correcta.
add_filter( 'render_block_core/paragraph', function ( $html, $block ) {
	if ( false === strpos( $block['attrs']['className'] ?? '', 'langs' ) ) {
		return $html;
	}
	$html = str_replace( 'href="/ca/"', 'href="' . esc_url( activam_url_idioma( 'ca' ) ) . '"', $html );
	return str_replace( 'href="/"', 'href="' . esc_url( activam_url_idioma( 'es' ) ) . '"', $html );
}, 10, 2 );

function activam_pieza( $clave, $idioma = '' ) {
	static $piezas = null;
	if ( null === $piezas ) {
		$piezas = require get_theme_file_path( 'inc/piezas.php' );
	}
	$idioma = isset( $piezas[ $idioma ] ) ? $idioma : activam_idioma();
	return $piezas[ $idioma ][ $clave ];
}

// [activam_cita idioma="es"]: formulario que prepara el mensaje de WhatsApp.
add_shortcode( 'activam_cita', function ( $atts ) {
	$atts = shortcode_atts( array( 'idioma' => '' ), $atts );
	return activam_pieza( 'form', $atts['idioma'] );
} );

// [activam_instagram feed="..."]: feed de Instagram de Behold (el feed-id sale del panel de Behold).
add_shortcode( 'activam_instagram', function ( $atts ) {
	$atts = shortcode_atts( array( 'feed' => '' ), $atts );
	if ( ! $atts['feed'] ) {
		return '';
	}
	add_action( 'wp_footer', function () {
		echo '<script type="module" src="https://w.behold.so/widget.js"></script>' . "\n";
	} );
	return '<div class="insta-full"><div class="insta-widget" id="instagram-feed"><behold-widget feed-id="' . esc_attr( $atts['feed'] ) . '"></behold-widget></div></div>';
} );

// Botón flotante de WhatsApp en todas las páginas.
add_action( 'wp_footer', function () {
	echo activam_pieza( 'float' ) . "\n";
} );

// Datos estructurados para Google (centro, servicios y preguntas frecuentes) en las dos portadas.
add_action( 'wp_head', function () {
	if ( is_front_page() || 'ca' === activam_idioma() ) {
		echo '<script type="application/ld+json">' . activam_pieza( 'jsonld' ) . "</script>\n";
	}
} );

// Idioma de la página: la página con la plantilla en catalán (slug "ca") se marca como lang="ca".
add_filter( 'language_attributes', function ( $output ) {
	if ( 'ca' === activam_idioma() ) {
		return preg_replace( '/lang="[^"]*"/', 'lang="ca"', $output );
	}
	return $output;
} );
"""

JS = r"""// Formulario de cita: compone el mensaje y abre WhatsApp.
document.querySelectorAll('form.book').forEach(function (form) {
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var d = new FormData(form);
    var msg = form.dataset.tpl
      .replace('{name}', (d.get('name') || '').trim())
      .replace('{service}', d.get('service') || form.dataset.any)
      .replace('{when}', d.get('when') || form.dataset.any)
      .replace('{msg}', (d.get('msg') || '').trim());
    window.open('https://wa.me/' + form.dataset.wa + '?text=' + encodeURIComponent(msg.trim()), '_blank', 'noopener');
  });
});
"""

CANVAS = """<!-- wp:post-content {"tagName":"main","layout":{"type":"default"}} /-->
"""

LEGAL_TEMPLATE = """<!-- wp:group {"tagName":"header","className":"site-head","layout":{"type":"default"}} -->
<header class="wp-block-group site-head"><!-- wp:group {"className":"wrap nav nav-legal","layout":{"type":"default"}} -->
<div class="wp-block-group wrap nav nav-legal"><!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"logo"} -->
<figure class="wp-block-image size-full logo"><a href="/"><img src="/wp-content/themes/activam/assets/img/logotipo-burdeos.png" alt="Activa'M"/></a></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></header>
<!-- /wp:group -->

<!-- wp:group {"tagName":"main","className":"legal-page","layout":{"type":"default"}} -->
<main class="wp-block-group legal-page"><!-- wp:group {"className":"wrap legal-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group wrap legal-wrap"><!-- wp:post-title {"level":1} /-->

<!-- wp:post-content {"layout":{"type":"default"}} /--></div>
<!-- /wp:group --></main>
<!-- /wp:group -->
"""

README = """TEMA ACTIVA'M PARA WORDPRESS
============================

INSTALAR
1. WordPress > Apariencia > Temas > Añadir nuevo tema > Subir tema.
2. Elige activam.zip, pulsa "Instalar ahora" y luego "Activar".

LO QUE HACE SOLO EL TEMA (la primera vez que entras al escritorio tras subirlo)
- Pone el diseño en castellano en la portada y el catalán en la página "ca" (si ya tenían otro
  contenido, queda guardado en Revisiones de esa página).
- Deja la página en castellano como página de inicio (Ajustes > Lectura).
- Crea las páginas Aviso legal, Política de privacidad y Política de cookies, enlazadas en el pie.
  Son un borrador: completa la razón social y el NIF donde pone [ ... ].
Después borra la caché (LiteSpeed Cache > Purgar todo).

SI ALGO NO CUADRA
- La portada debe ser la página con el diseño en castellano (Ajustes > Lectura).
- Los botones ES / CA encuentran solos cada página, tenga el slug que tenga.
- Los diseños están en el editor: "+" > Patrones > Activa'M.

EDITAR
- Textos: haz clic sobre cualquier texto en el editor de la página y escribe.
- Fotos: haz clic en la foto > "Reemplazar" > sube otra desde la Biblioteca de medios.
- Foto grande de arriba: es un bloque "Portada"; selecciónalo y usa "Reemplazar".
- Botones: clic en el botón para cambiar texto y enlace; en la barra lateral, "Estilos" cambia el color.
- Preguntas frecuentes y servicios: son desplegables; se pueden añadir, borrar o reordenar.
- Vídeo del centro: de momento es una foto con el título "Conoce el centro". Cuando tengáis el vídeo,
  añade un bloque "Vídeo" justo encima, súbelo, ponle la clase adicional video-frame (Avanzado) y borra la foto.
- Formulario de cita e Instagram: son bloques "Código corto" ([activam_cita] y [activam_instagram]).
  El formulario se mueve o se borra como cualquier bloque. Si cambiáis de feed en Behold, cambiad feed="...".
- Menú de arriba: bloque "Navegación"; clic en cada enlace para cambiarlo.

PÁGINAS LEGALES
Se editan como cualquier página (Páginas > Aviso legal, etc.). Usan la plantilla "Página legal".
"""


def theme_json():
    weights = ["400", "500", "600", "700"]
    return {
        "$schema": "https://schemas.wp.org/trunk/theme.json",
        "version": 3,
        "settings": {
            "appearanceTools": True,
            "useRootPaddingAwareAlignments": False,
            "layout": {"contentSize": "1160px", "wideSize": "1400px"},
            "color": {
                "defaultPalette": False, "defaultGradients": False,
                "palette": [
                    {"slug": "granate", "name": "Granate", "color": "#49252f"},
                    {"slug": "beige", "name": "Beige", "color": "#e8d4bb"},
                    {"slug": "topo", "name": "Topo", "color": "#a59584"},
                    {"slug": "fondo", "name": "Fondo", "color": "#ece5da"},
                    {"slug": "fondo-2", "name": "Fondo 2", "color": "#e4dacb"},
                    {"slug": "tarjeta", "name": "Tarjeta", "color": "#fbf8f3"},
                    {"slug": "texto", "name": "Texto", "color": "#2b2326"},
                    {"slug": "texto-suave", "name": "Texto suave", "color": "#6c6058"},
                ],
            },
            "typography": {
                "fluid": False,
                "fontFamilies": [{
                    "slug": "quicksand", "name": "Quicksand",
                    "fontFamily": "\"Gotham Rounded\", \"Quicksand\", \"Varela Round\", system-ui, sans-serif",
                    "fontFace": [{"fontFamily": "Quicksand", "fontWeight": w, "fontStyle": "normal", "fontDisplay": "swap",
                                  "src": [f"file:./assets/fonts/quicksand-latin-{w}-normal.woff2"]} for w in weights],
                }],
            },
        },
        "styles": {
            "color": {"background": "var(--wp--preset--color--fondo)", "text": "var(--wp--preset--color--texto)"},
            "typography": {"fontFamily": "var(--wp--preset--font-family--quicksand)", "fontSize": "15.5px",
                           "fontWeight": "500", "lineHeight": "1.6"},
            "spacing": {"blockGap": "0px", "padding": {"top": "0px", "right": "0px", "bottom": "0px", "left": "0px"}},
        },
        "templateParts": [],
        "customTemplates": [{"name": "legal", "title": "Página legal", "postTypes": ["page"]}],
    }


def pattern_file(lang):
    title = {"es": "Activa'M · Página de inicio (castellano)", "ca": "Activa'M · Pàgina d'inici (català)"}[lang]
    head = (f"<?php\n/**\n * Title: {title}\n * Slug: activam/inicio-{lang}\n * Categories: activam, featured\n"
            f" * Block Types: core/post-content\n * Post Types: page\n * Viewport Width: 1400\n"
            f" * Description: Landing completa de Activa'M en {'castellano' if lang == 'es' else 'catalán'}.\n */\n?>\n")
    return head + php_images(page(lang))


def main():
    if THEME.exists():
        shutil.rmtree(THEME)
    (THEME / "templates").mkdir(parents=True)
    (THEME / "patterns").mkdir()
    (THEME / "assets" / "img").mkdir(parents=True)
    (THEME / "assets" / "js").mkdir()
    (THEME / "assets" / "fonts").mkdir()

    (THEME / "style.css").write_text(STYLE_HEADER + "\n" + theme_css())
    (THEME / "functions.php").write_text(FUNCTIONS)
    (THEME / "inc").mkdir()
    (THEME / "inc" / "piezas.php").write_text(fragments_php())
    (THEME / "theme.json").write_text(json.dumps(theme_json(), ensure_ascii=False, indent="\t") + "\n")
    for name in ("index.html", "page.html", "front-page.html"):
        (THEME / "templates" / name).write_text(CANVAS)
    (THEME / "templates" / "legal.html").write_text(LEGAL_TEMPLATE)
    for lang in B.LANGS:
        (THEME / "patterns" / f"inicio-{lang}.php").write_text(pattern_file(lang))
    (THEME / "assets" / "js" / "activam.js").write_text(JS)
    for name in IMAGES:
        shutil.copy(ROOT / "img" / name, THEME / "assets" / "img" / name)
    fonts = FONTS or (ROOT / "tema" / "fonts")
    for w in ("400", "500", "600", "700"):
        shutil.copy(fonts / f"quicksand-latin-{w}-normal.woff2", THEME / "assets" / "fonts")
    shutil.copy(ROOT / "img" / "og.jpg", THEME / "screenshot.jpg")
    (THEME / "LEEME.txt").write_text(README)
    (OUT / "LEEME.txt").write_text(README)

    zpath = OUT / "activam.zip"
    with zipfile.ZipFile(zpath, "w", zipfile.ZIP_DEFLATED) as z:
        for f in sorted(THEME.rglob("*")):
            if f.is_file():
                z.write(f, Path("activam") / f.relative_to(THEME))
    print("ok", zpath.relative_to(ROOT), f"{zpath.stat().st_size // 1024} KB")


if __name__ == "__main__":
    main()
