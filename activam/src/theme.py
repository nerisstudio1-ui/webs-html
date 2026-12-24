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
VERSION = "1.6.0"
BEHOLD_FEED = "bVCFyndDueKGkxnuijOj"

PAGE_URL = {"es": "/", "ca": "/ca/"}
LEGAL = {lang: [slug for slug, _, _ in pages] for lang, pages in L.PAGES.items()}  # slugs de las páginas legales por idioma
# Frases suavizadas en las preguntas frecuentes (versión 1.2); también se cambian en las páginas ya creadas.
REWORDS = {
    "es": [
        ("es la herramienta más eficaz para eliminar el dolor de espalda crónico", "es una de las herramientas más eficaces para reducir el dolor de espalda crónico"),
        ("de forma 100% segura, devolviéndote la calidad de vida sin riesgos.", "de forma segura y progresiva, para que recuperes calidad de vida."),
        ("que se basa únicamente en masajes y tratamientos pasivos", "que a menudo se centra en masajes y tratamientos pasivos"),
        ("para que el dolor no vuelva a aparecer. Es la única manera de solucionar el problema. ¿Quieres un resultado de verdad?", "para reducir el riesgo de que el dolor vuelva. Es la forma más duradera de abordar el problema."),
        ("eliminar ese dolor de espalda", "aliviar ese dolor de espalda"),
        ("Sí, totalmente. De hecho, el entrenamiento de fuerza adaptado", "En la mayoría de los casos, sí, pero primero valoramos el tuyo. El entrenamiento de fuerza adaptado"),
    ],
    "ca": [
        ("és l'eina més eficaç per eliminar el mal d'esquena crònic", "és una de les eines més eficaces per reduir el mal d'esquena crònic"),
        ("de manera 100% segura, i et tornen la qualitat de vida sense riscos.", "de manera segura i progressiva, perquè recuperis qualitat de vida."),
        ("que es basa únicament en massatges i tractaments passius", "que sovint se centra en massatges i tractaments passius"),
        ("perquè el dolor no torni. És l'única manera de solucionar el problema. Vols un resultat de debò?", "per reduir el risc que el dolor torni. És la manera més duradora d'abordar el problema."),
        ("eliminar aquest mal d'esquena", "alleujar aquest mal d'esquena"),
        ("Sí, totalment. De fet, l'entrenament de força adaptat", "En la majoria de casos, sí, però primer valorem el teu. L'entrenament de força adaptat"),
    ],
}

IMAGES = ["logotipo-burdeos.png", "logo-beige.png", "simbolo-burdeos.png", "hero-wide.jpg", "arco-1.jpg", "arco-2.jpg",
          "svc-entrenamiento.jpg", "svc-rehabilitacion.jpg", "svc-nutricion.jpg", "grupo.jpg", "og.jpg",
          "video-poster.jpg", "equipo-1.jpg", "equipo-2.jpg", "equipo-3.jpg",
          "svc-entrenamiento-2.jpg", "svc-rehabilitacion-2.jpg", "equipo-centro.jpg"]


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


# Equipo (texto de Gus, diciembre de 2026). Las fotos se añaden cuando las tengan.
TEAM = {
    "es": ("El equipo", "Profesionales <em>titulados</em>",
           "Un equipo con distintas especialidades y amplia experiencia en el mundo del entrenamiento y la rehabilitación.",
           [("Fisioterapeutas colegiados", "Graduados en Fisioterapia y colegiados."),
            ("Técnicos superiores en el ROPEC", "Inscritos en el Registro Oficial de Profesionales del Deporte de Cataluña."),
            ("Distintas especialidades", "Cada caso lo lleva el profesional que mejor encaja con lo que necesitas.")]),
    "ca": ("L'equip", "Professionals <em>titulats</em>",
           "Un equip amb diferents especialitats i àmplia experiència en el món de l'entrenament i la rehabilitació.",
           [("Fisioterapeutes col·legiats", "Graduats en Fisioteràpia i col·legiats."),
            ("Tècnics superiors al ROPEC", "Inscrits al Registre Oficial de Professionals de l'Esport de Catalunya."),
            ("Diferents especialitats", "Cada cas el porta el professional que millor encaixa amb el que necessites.")]),
}


TEAM_ALT = {
    "es": ["Entrenadora de Activa'M guiando un ejercicio de fuerza con mancuernas",
           "Entrenador de Activa'M supervisando el trabajo en la sala del centro",
           "Fisioterapeuta de Activa'M corrigiendo un ejercicio de hombro"],
    "ca": ["Entrenadora d'Activa'M guiant un exercici de força amb manuelles",
           "Entrenador d'Activa'M supervisant la feina a la sala del centre",
           "Fisioterapeuta d'Activa'M corregint un exercici d'espatlla"],
}


OLD_SVC_ALT = {'es': ("Entrenador de Activa'M guiando a una clienta en la sala de entrenamiento", 'Fisioterapeuta tratando la espalda de una paciente en camilla'), 'ca': ("Entrenador d'Activa'M guiant una clienta a la sala d'entrenament", "Fisioterapeuta tractant l'esquena d'una pacient a la llitera"), 'en': ("Activa'M trainer guiding a client in the training room", "Physiotherapist treating a patient's back on a treatment table")}
TEAM_PHOTOS = ["equipo-1.jpg", "equipo-centro.jpg", "equipo-3.jpg"]
TEAM_ALT_15 = {"es": "Fisioterapeuta de Activa'M tratando a un paciente en camilla",
               "ca": "Fisioterapeuta d'Activa'M tractant un pacient a la llitera"}


def team_v13(lang):
    """Sección Equipo tal como la puso la versión 1.3 (sin fotos): se sustituye en las páginas ya creadas."""
    kicker, h2, p, rows = TEAM[lang]
    return group([group([
        group([para(kicker, "kicker"), heading(h2), para(p, "lead")]),
        group([ulist([f"<strong>{h}</strong>{x}" for h, x in rows], "feats")]),
    ], "wrap fw-grid")], "team", "section", "equipo" if lang == "es" else "equip")


def team(lang):
    kicker, h2, p, rows = TEAM[lang]
    photos = group([image(f, alt) for f, alt in zip(TEAM_PHOTOS, TEAM_ALT[lang])], "team-photos")
    return group([group([
        group([
            group([para(kicker, "kicker"), heading(h2), para(p, "lead")]),
            group([ulist([f"<strong>{h}</strong>{x}" for h, x in rows], "feats")]),
        ], "fw-grid"),
        photos,
    ], "wrap")], "team", "section", "equipo" if lang == "es" else "equip")


PILATES = "https://www.activampilates.cat/"
INSTA_URL = "https://www.instagram.com/activamsantandreu/"
FB_URL = "https://www.facebook.com/activamsantandreu/"


def head_nav(lang, home=""):
    """Barra de la cabecera. En la página, los enlaces son anclas (#...); en las partes de plantilla
    (páginas legales y 404) van a la portada de su idioma: home = "/" o "/ca/" (el tema los corrige al pintar)."""
    t = B.LANGS[lang]
    wa = B.WA + quote(t["wa_general"])
    langs = " ".join(f"<strong>{o['label']}</strong>" if code == lang else
                     f'<a href="{PAGE_URL[code]}" hreflang="{code}">{o["label"]}</a>' for code, o in B.LANGS.items())
    return group([
        f"<!-- wp:navigation{attrs({'overlayMenu': 'mobile', 'className': 'main-nav', 'layout': {'type': 'flex', 'justifyContent': 'left'}})} -->\n"
        + nav_link(t["nav_about"], home + "#" + t["id_about"])
        + nav_link(t["nav_services"], home + "#" + t["id_services"])
        + nav_link(t["steps_h2"], home + "#" + t["id_how"])
        + nav_link(t["nav_groups"], PILATES, True)
        + nav_link(t["nav_faq"], home + "#" + t["id_faq"])
        + "<!-- /wp:navigation -->\n",
        image("logotipo-burdeos.png", "Activa'M · Entrenament personal &amp; rehabilitació", "logo", home or "#top"),
        group([para(langs, "langs"), buttons(button(t["cta_short"], wa, "solid", True), cls_name="head-cta")], "nav-right"),
    ], "wrap nav")


def foot_grid(lang, home=""):
    t = B.LANGS[lang]
    h = lambda anchor: f'{home}#{t[anchor]}'
    return group([
        group([image("logo-beige.png", "Activa'M", "foot-logo", home or "#top"), para(t["foot_p"])]),
        group([heading(t["nav_services"], 4), ulist([
            f'<a href="{h("id_pt")}">{t["pt_title"]}</a>', f'<a href="{h("id_rehab")}">{t["rh_title"]}</a>',
            f'<a href="{h("id_nutri")}">{t["nu_title"]}</a>',
            f'<a href="{PILATES}" target="_blank" rel="noreferrer noopener">{t["gr_title"]}</a>'])]),
        group([heading("Activa'M", 4), ulist([
            f'<a href="{h("id_about")}">{t["nav_about"]}</a>', f'<a href="{h("id_faq")}">{t["nav_faq"]}</a>',
            f'<a href="{INSTA_URL}" target="_blank" rel="noreferrer noopener">Instagram</a>',
            f'<a href="{FB_URL}" target="_blank" rel="noreferrer noopener">Facebook</a>'])]),
        group([heading(t["nav_contact"], 4),
               para("Carrer de Malats, 22<br>08030 Sant Andreu, Barcelona"), para(t["hours"]),
               para('<a href="https://wa.me/34626660770">WhatsApp +34 626 660 770</a><br>'
                    '<a href="mailto:info@activam.es">info@activam.es</a>')]),
    ], "foot-grid")


def foot_legal(lang):
    """Línea final con los enlaces legales. Los enlaces van a /slug/ y el tema los cambia por la página real
    del idioma que se esté viendo; también añade "Configurar cookies"."""
    t = B.LANGS[lang]
    links = " · ".join(f'<a href="/{slug}/">{label}</a>' for slug, (_, label) in zip(LEGAL[lang], t["legal"]))
    return group([para("© 2026 Activa'M · Sant Andreu, Barcelona"), para(links)], "legal")


# --------------------------------------------------------------------------- la página
def page(lang):
    t = B.LANGS[lang]
    wa = {k: B.WA + quote(t[k]) for k in ("wa_general", "wa_pt", "wa_rh", "wa_nu")}
    em = B.em_last
    pilates, insta_url = PILATES, INSTA_URL
    feats = lambda rows: ulist([f"<strong>{h}</strong>{p}" for h, p in rows], "feats")
    out = []

    # Cabecera
    out.append(group([head_nav(lang)], "site-head", "header", "top"))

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
               buttons(button(t["cta_form"], "#" + t["id_book"], "solid"))]),
    ], "wrap intro-grid")], "intro", "section", t["id_about"]))

    # Servicios
    def svc(anchor, photo, alt, title, short, long_, sub, items, link):
        return group([
            image(photo, alt, "svc-img"),
            heading(em(title), 3),
            para(short, "svc-lead"),
            details(t["lbl_how"], para(long_)),
            details(sub, ulist(items)),
            buttons(button(t["cta_short"], link, "solid", True)),
        ], "svc", "article", anchor)

    out.append(group([group([
        group([heading(t["svc_q"]), para(t["svc_p"])], "split-head"),
        group([
            svc(t["id_pt"], "svc-entrenamiento-2.jpg", t["alt_svc_pt"], t["pt_title"], t["pt_short"], t["pt_long"],
                t["ideal_for"], t["pt_list"], wa["wa_pt"]),
            svc(t["id_rehab"], "svc-rehabilitacion-2.jpg", t["alt_svc_rh"], t["rh_title"], t["rh_short"], t["rh_long"],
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

    # Equipo
    out.append(team(lang))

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
        group([feats(t["fw_cards"]), buttons(button(t["cta_form"], "#" + t["id_book"], "solid"))]),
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
            group([para("@activamsantandreu", "kicker"), heading(t["insta_h2_em"])]),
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
    out.append(group([group([
        group([
            group([heading(t["cta_h2_em"]), para(f"{t['hours']} · Carrer de Malats, 22"),
                   buttons(button(t["cta_long"], wa["wa_general"], "light", True),
                           button(t["directions"], maps, "ghost", True), cls_name="hero-btns")]),
            shortcode(f'[activam_cita idioma="{lang}"]'),
        ], "foot-cta"),
        foot_grid(lang),
        foot_legal(lang),
    ], "wrap")], "site-foot", "footer", t["id_contact"]))

    return "".join(out)


def fragments(lang):
    """Piezas que el tema pinta con PHP (no se editan en el editor): formulario, botón flotante y datos para Google."""
    t = B.LANGS[lang]
    wa = {k: B.WA + quote(t[k]) for k in ("wa_general",)}
    chip = lambda name, val, checked=False: (f'<label><input type="radio" name="{name}" value="{val}"'
                                            + (' checked' if checked else '') + f'><span>{val}</span></label>')
    f_services = "".join(chip("service", x) for x in
                         ([t["pt_title"], t["rh_title"], t["nu_title"], t["gr_title"], t["svc_chip_extra"]]))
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
    return {"form": form.replace("\n", ""), "float": float_.replace("\n", ""), "jsonld": jsonld, "wa": wa["wa_general"]}


def fragments_php():
    out = ["<?php\n// Generado por activam/src/theme.py: textos del formulario, botón flotante y datos para Google.\nreturn array(\n"]
    for lang in B.LANGS:
        out.append(f"\t'{lang}' => array(\n")
        for k, v in fragments(lang).items():
            assert "ACTIVAM_EOT" not in v
            out.append(f"\t\t'{k}' => <<<'ACTIVAM_EOT'\n{v}\nACTIVAM_EOT\n\t\t,\n")
        out.append("\t),\n")
    out.append("\t'legal' => array(\n")
    for lang, pages in L.PAGES.items():
        out.append(f"\t\t'{lang}' => array(\n")
        for slug, title, items in pages:
            body = "".join(heading(x) if k == "h" else para(x) for k, x in items)
            assert "ACTIVAM_EOT" not in body
            out.append(f"\t\t\tarray( 'slug' => '{slug}', 'title' => {php_str(title)}, 'content' => <<<'ACTIVAM_EOT'\n{body}ACTIVAM_EOT\n\t\t\t),\n")
        out.append("\t\t),\n")
    out.append("\t),\n")
    prev = {slug: [h for h in (L.V11_MD5.get(slug), L.V12_MD5.get(slug)) if h] for pages in L.PAGES.values() for slug, _, _ in pages}
    out.append(f"\t'legal_prev' => {php_val(prev)},\n")
    out.append(f"\t'legal_v11_marca' => {php_str(L.V11_COOKIES_MARK)},\n")
    out.append(f"\t'redir' => {php_val(redirects())},\n")
    out.append(f"\t'migrar' => {php_val(migrations())},\n")
    out.append(");\n")
    return "".join(out)


def php_str(v):
    return "'" + v.replace("\\", "\\\\").replace("'", "\\'") + "'"


def php_val(v):
    if isinstance(v, dict):
        return "array( " + ", ".join(f"{php_str(str(k))} => {php_val(x)}" for k, x in v.items()) + " )"
    if isinstance(v, (list, tuple)):
        return "array( " + ", ".join(php_val(x) for x in v) + " )"
    return php_str(v)


def redirects():
    """Direcciones de la web antigua -> ancla de la portada de su idioma (o página legal)."""
    es, ca = B.LANGS["es"], B.LANGS["ca"]
    anchors = {
        "es": {"nosotros": es["id_about"], "quienes-somos": es["id_about"], "sobre-nosotros": es["id_about"],
               "servicios": es["id_services"], "entrenamiento-personal": es["id_pt"], "entrenador-personal": es["id_pt"],
               "rehabilitacion": es["id_rehab"], "fisioterapia": es["id_rehab"], "readaptacion": es["id_rehab"],
               "nutricion": es["id_nutri"], "preguntas-frecuentes": es["id_faq"], "faq": es["id_faq"],
               "contacto": es["id_contact"], "contactar": es["id_contact"], "cita": es["id_book"],
               "pide-cita": es["id_book"], "reservar": es["id_book"], "como-funciona": es["id_how"],
               "opiniones": "", "inicio": "", "home": "", "entrenamiento-en-grupo": PILATES, "entrenamientos-en-grupo": PILATES,
               "entrenamientos-grupales": PILATES, "grupos": PILATES, "pilates": PILATES, "clases-de-pilates": PILATES},
        "ca": {"nosaltres": ca["id_about"], "qui-som": ca["id_about"], "serveis": ca["id_services"],
               "entrenament-personal": ca["id_pt"], "entrenador-personal": ca["id_pt"], "rehabilitacio": ca["id_rehab"],
               "fisioterapia": ca["id_rehab"], "readaptacio": ca["id_rehab"], "nutricio": ca["id_nutri"],
               "preguntes-frequents": ca["id_faq"], "faq": ca["id_faq"], "contacte": ca["id_contact"],
               "contacta": ca["id_contact"], "contactar": ca["id_contact"], "cita": ca["id_book"],
               "demana-cita": ca["id_book"], "com-funciona": ca["id_how"], "opinions": "", "inici": "",
               "entrenament-en-grup": PILATES, "entrenaments-en-grup": PILATES,
               "grups": PILATES, "pilates": PILATES, "classes-de-pilates": PILATES},
    }
    # Páginas legales antiguas -> índice de la página legal (0 aviso, 1 privacidad, 2 cookies)
    legal = {"es": {"aviso-legal": "0", "politica-de-privacidad": "1", "privacy-policy": "1", "privacidad": "1",
                    "politica-de-cookies": "2", "cookies": "2"},
             "ca": {"avis-legal": "0", "politica-de-privacitat": "1", "privacitat": "1", "politica-de-cookies": "2",
                    "politica-de-galetes": "2", "galetes": "2", "cookies": "2"}}
    return {"ancla": anchors, "legal": legal}


def migrations():
    """Cambios de la 1.2 que se aplican solos a las páginas ya creadas (solo donde el texto sigue igual)."""
    out = {}
    for lang in B.LANGS:
        t = B.LANGS[lang]
        pairs = [(details(t["lbl_start"], para(t[k]), True), para(t[k], "svc-lead"))
                 for k in ("pt_short", "rh_short", "nu_short")]
        pairs.append((button(t["cta_long"], "#" + t["id_book"], "solid"), button(t["cta_form"], "#" + t["id_book"], "solid")))
        pairs += REWORDS[lang]
        pairs += [("instagram.com/activamstandreu", "instagram.com/activamsantandreu"),
                  ("@activamstandreu", "@activamsantandreu")]
        method = group([""], "method", "section", t["id_how"]).split("\n")[0] + "\n"
        rows = [list(p) for p in pairs]
        rows.append([team_v13(lang), team(lang)])  # 1.5: fotos del equipo
        # 1.6: fotos nuevas en servicios y equipo
        rows += [["assets/img/svc-entrenamiento.jpg\"", "assets/img/svc-entrenamiento-2.jpg\""],
                 ["assets/img/svc-rehabilitacion.jpg\"", "assets/img/svc-rehabilitacion-2.jpg\""],
                 ["assets/img/equipo-2.jpg\"", "assets/img/equipo-centro.jpg\""]]
        if lang in TEAM_ALT_15:
            rows.append([f'alt="{TEAM_ALT_15[lang]}"', f'alt="{TEAM_ALT[lang][1]}"'])
        rows += [[f'alt="{o}"', f'alt="{t[k]}"'] for o, k in zip(OLD_SVC_ALT[lang], ("alt_svc_pt", "alt_svc_rh"))]
        rows.append([method, team(lang) + method, 'class="wp-block-group team"'])  # 1.3: sección Equipo
        out[lang] = rows
    return out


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
 * Tema Activa'M: estilos, formulario de cita, idiomas, páginas legales, 404 y redirecciones de la web antigua.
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

/* ------------------------------------------------------------------ datos e idiomas */

function activam_piezas() {
	static $piezas = null;
	if ( null === $piezas ) {
		$piezas = require get_theme_file_path( 'inc/piezas.php' );
	}
	return $piezas;
}

function activam_pieza( $clave, $idioma = '' ) {
	$piezas = activam_piezas();
	$idioma = isset( $piezas[ $idioma ][ $clave ] ) ? $idioma : activam_idioma();
	return $piezas[ $idioma ][ $clave ];
}

// Ruta pedida sin la dirección del sitio ni barras: "ca/contacte".
function activam_ruta() {
	$ruta = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( $base && 0 === strpos( $ruta, $base ) ) {
		$ruta = substr( $ruta, strlen( $base ) );
	}
	return trim( rawurldecode( $ruta ), '/' );
}

// ID de la página publicada que lleva el patrón de ese idioma (la busca por el formulario [activam_cita idioma="..."]).
function activam_pagina_idioma( $idioma, $refrescar = false ) {
	static $ids = array();
	if ( $refrescar || ! array_key_exists( $idioma, $ids ) ) {
		global $wpdb;
		$ids[ $idioma ] = (int) $wpdb->get_var( $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s ORDER BY ID DESC LIMIT 1",
			'%' . $wpdb->esc_like( 'activam_cita idioma="' . $idioma . '"' ) . '%'
		) );
	}
	return $ids[ $idioma ];
}

// Dirección de la portada de cada idioma (la página de inicio del sitio sale como "/").
function activam_url_idioma( $idioma ) {
	$id = activam_pagina_idioma( $idioma );
	if ( ! $id ) {
		return home_url( 'ca' === $idioma ? '/ca/' : '/' );
	}
	return (int) get_option( 'page_on_front' ) === $id ? home_url( '/' ) : get_permalink( $id );
}

// Idioma de la portada del sitio.
function activam_idioma_portada() {
	$portada = (int) get_option( 'page_on_front' );
	return $portada && false !== strpos( (string) get_post_field( 'post_content', $portada ), 'idioma="ca"' ) ? 'ca' : 'es';
}

// Si la página actual es una página legal: array( idioma, posición ) — 0 aviso, 1 privacidad, 2 cookies.
function activam_legal_actual() {
	if ( ! is_page() ) {
		return null;
	}
	$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
	foreach ( activam_piezas()['legal'] as $idioma => $paginas ) {
		foreach ( $paginas as $i => $legal ) {
			if ( $legal['slug'] === $slug ) {
				return array( $idioma, $i );
			}
		}
	}
	return null;
}

// Dirección de una página legal en un idioma (si no existe en ese idioma, la de castellano).
function activam_url_legal( $i, $idioma ) {
	$legal = activam_piezas()['legal'];
	foreach ( array_unique( array( $idioma, 'es', 'ca' ) ) as $l ) {
		$slug = $legal[ $l ][ $i ]['slug'] ?? '';
		$page = $slug ? get_page_by_path( $slug ) : null;
		if ( $page && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}
	return activam_url_idioma( $idioma );
}

// Idioma de lo que se está viendo: portada catalana (lleva [activam_cita idioma="ca"]), páginas legales
// catalanas y errores 404 de direcciones /ca/...; el resto, castellano.
function activam_idioma() {
	if ( is_404() ) {
		if ( preg_match( '#^(ca|es)(/|$)#', activam_ruta(), $m ) ) {
			return $m[1];
		}
		return activam_idioma_portada();
	}
	if ( is_page() ) {
		$legal = activam_legal_actual();
		if ( $legal ) {
			return $legal[0];
		}
		if ( false !== strpos( (string) get_post_field( 'post_content', get_queried_object_id() ), 'idioma="ca"' ) ) {
			return 'ca';
		}
	}
	return 'es';
}

add_filter( 'language_attributes', function ( $output ) {
	if ( 'ca' === activam_idioma() ) {
		return preg_replace( '/lang="[^"]*"/', 'lang="ca"', $output );
	}
	return $output;
} );

// hreflang: Google sabe que la portada en castellano y la catalana son la misma página en dos idiomas.
add_action( 'wp_head', function () {
	$id  = get_queried_object_id();
	$ids = array( 'es' => activam_pagina_idioma( 'es' ), 'ca' => activam_pagina_idioma( 'ca' ) );
	if ( ! is_page() || ! $id || ! in_array( $id, $ids, true ) || ! $ids['es'] || ! $ids['ca'] ) {
		return;
	}
	foreach ( array( 'es', 'ca' ) as $l ) {
		echo '<link rel="alternate" hreflang="' . $l . '" href="' . esc_url( activam_url_idioma( $l ) ) . '">' . "\n";
	}
	echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( home_url( '/' ) ) . '">' . "\n";
}, 2 );

// Aviso en el escritorio: WPML sobra con este tema (los idiomas los lleva el tema) y cambia la portada
// según el idioma, de modo que el botón CA acaba en castellano.
add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'activate_plugins' ) || ! defined( 'ICL_SITEPRESS_VERSION' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>Tema Activa\'M:</strong> el plugin <strong>WPML</strong> está activo. '
		. 'Este tema ya gestiona el castellano y el catalán, y WPML cambia la portada según el idioma del navegador, '
		. 'así que el botón CA puede acabar en castellano. Desactiva <em>WPML Multilingual CMS</em> y <em>WPML CMS Nav</em> '
		. 'en Plugins y purga la caché.</p></div>';
} );

/* ------------------------------------------------------------------ enlaces */

// Botones ES / CA: llevan a la otra portada o, en una página legal, a la misma página en el otro idioma.
add_filter( 'render_block_core/paragraph', function ( $html, $block ) {
	if ( false === strpos( $block['attrs']['className'] ?? '', 'langs' ) ) {
		return $html;
	}
	$legal = activam_legal_actual();
	$url   = function ( $l ) use ( $legal ) {
		return esc_url( $legal ? activam_url_legal( $legal[1], $l ) : activam_url_idioma( $l ) );
	};
	return strtr( $html, array( 'href="/ca/"' => 'href="' . $url( 'ca' ) . '"', 'href="/"' => 'href="' . $url( 'es' ) . '"' ) );
}, 10, 2 );

// Enlaces legales del pie: a la página real del idioma que se está viendo, más "Configurar cookies" (CookieYes).
add_filter( 'render_block_core/paragraph', function ( $html ) {
	$legal = activam_piezas()['legal'];
	if ( false === strpos( $html, 'href="/' . $legal['es'][0]['slug'] . '/"' ) && false === strpos( $html, 'href="/' . $legal['ca'][0]['slug'] . '/"' ) ) {
		return $html;
	}
	$idioma = activam_idioma();
	$cambio = array();
	foreach ( $legal as $paginas ) {
		foreach ( $paginas as $i => $p ) {
			$cambio[ 'href="/' . $p['slug'] . '/"' ] = 'href="' . esc_url( activam_url_legal( $i, $idioma ) ) . '"';
		}
	}
	$html = strtr( $html, $cambio );
	if ( false === strpos( $html, 'cky-banner-element' ) ) {
		$texto = 'ca' === $idioma ? 'Configurar galetes' : 'Configurar cookies';
		$html  = preg_replace( '#</p>(\s*)$#', ' · <a href="#" class="cky-banner-element">' . $texto . '</a></p>$1', $html, 1 );
	}
	return $html;
} );

// Cabecera, pie y contenido del 404 (partes de plantilla): versión catalana cuando toca.
add_filter( 'render_block_data', function ( $block ) {
	if ( 'core/template-part' === ( $block['blockName'] ?? '' )
		&& in_array( $block['attrs']['slug'] ?? '', array( 'cabecera', 'pie', 'error-404' ), true )
		&& 'ca' === activam_idioma() ) {
		$block['attrs']['slug'] .= '-ca';
	}
	return $block;
} );

// En las partes de plantilla, "/" y "/ca/" (con o sin #ancla) apuntan a la portada real de cada idioma.
add_filter( 'render_block_core/template-part', function ( $html ) {
	$es = esc_url( activam_url_idioma( 'es' ) );
	$ca = esc_url( activam_url_idioma( 'ca' ) );
	return strtr( $html, array(
		'href="/ca/#' => 'href="' . $ca . '#',
		'href="/ca/"' => 'href="' . $ca . '"',
		'href="/#'    => 'href="' . $es . '#',
		'href="/"'    => 'href="' . $es . '"',
		// Las imágenes de las partes apuntan a la carpeta del tema aunque se renombre o WordPress esté en una subcarpeta.
		'src="/wp-content/themes/activam/assets/img/' => 'src="' . esc_url( get_theme_file_uri( 'assets/img/' ) ),
	) );
} );

// Un botón que dice "WhatsApp" abre siempre WhatsApp (si en el editor apunta a un ancla, se corrige al pintar).
add_filter( 'render_block_core/button', function ( $html ) {
	if ( false === stripos( wp_strip_all_tags( $html ), 'whatsapp' ) || ! preg_match( '#href="\#[^"]*"#', $html ) ) {
		return $html;
	}
	$wa = activam_pieza( 'wa' );
	return preg_replace( '#href="\#[^"]*"#', 'href="' . esc_url( $wa ) . '" target="_blank" rel="noreferrer noopener"', $html, 1 );
} );

/* ------------------------------------------------------------------ web antigua y 404 */

// Direcciones de la web antigua (/contacto/, /ca/contacte/, /nosotros/...): redirección 301 a su apartado.
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$partes  = explode( '/', strtolower( activam_ruta() ) );
	$prefijo = in_array( $partes[0], array( 'es', 'ca' ), true ) ? $partes[0] : '';
	$slug    = end( $partes );
	if ( '' === $slug || $slug === $prefijo ) {
		return;
	}
	$r       = activam_piezas()['redir'];
	$destino = '';
	foreach ( 'ca' === $prefijo ? array( 'ca', 'es' ) : array( 'es', 'ca' ) as $l ) {
		if ( isset( $r['legal'][ $l ][ $slug ] ) ) {
			$destino = activam_url_legal( (int) $r['legal'][ $l ][ $slug ], $l );
			break;
		}
		if ( isset( $r['ancla'][ $l ][ $slug ] ) ) {
			$ancla   = $r['ancla'][ $l ][ $slug ];
			if ( 0 === strpos( $ancla, 'https://' ) ) {
				wp_redirect( $ancla, 301, "Activa'M" ); // web externa (Activa'M Pilates)
				exit;
			}
			$destino = activam_url_idioma( $l ) . ( $ancla ? '#' . $ancla : '' );
			break;
		}
	}
	if ( $destino ) {
		wp_safe_redirect( $destino, 301, "Activa'M" );
		exit;
	}
}, 5 );

/* ------------------------------------------------------------------ puesta en marcha */

/*
 * Una vez por versión del tema, al entrar en el escritorio:
 * - Página en castellano y en catalán con su diseño si no existen (reutiliza la portada y la página "ca"
 *   antiguas; lo que tenían queda en Revisiones).
 * - Portada: si la página de inicio no es ninguna de las dos, pone la de castellano. Si ya es una de ellas, no la toca.
 * - Aplica a las dos páginas los cambios de texto de esta versión, solo donde el texto sigue igual que lo dejó el tema.
 * - Crea las páginas legales que falten (castellano y catalán) y actualiza las que siguen tal como las creó el tema.
 */
add_action( 'admin_init', function () {
	$version = wp_get_theme()->get( 'Version' );
	if ( get_option( 'activam_setup' ) === $version || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	update_option( 'activam_setup', $version );
	$registro = WP_Block_Patterns_Registry::get_instance();
	$piezas   = activam_piezas();

	foreach ( array( 'es', 'ca' ) as $idioma ) {
		if ( activam_pagina_idioma( $idioma, true ) ) {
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
			wp_update_post( wp_slash( array( 'ID' => $destino, 'post_content' => $patron['content'], 'post_status' => 'publish', 'page_template' => '' ) ) );
		} else {
			wp_insert_post( wp_slash( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'es' === $idioma ? 'Inicio' : 'Inici',
				'post_name'    => 'es' === $idioma ? 'inicio' : 'ca',
				'post_content' => $patron['content'],
			) ) );
		}
	}

	$ids     = array( 'es' => activam_pagina_idioma( 'es', true ), 'ca' => activam_pagina_idioma( 'ca', true ) );
	$portada = (int) get_option( 'page_on_front' );
	if ( $ids['es'] && ( 'page' !== get_option( 'show_on_front' ) || ! in_array( $portada, array_values( $ids ), true ) ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['es'] );
	}

	foreach ( $ids as $idioma => $id ) {
		if ( ! $id ) {
			continue;
		}
		$antes   = (string) get_post_field( 'post_content', $id );
		$despues = $antes;
		foreach ( $piezas['migrar'][ $idioma ] as $par ) {
			if ( isset( $par[2] ) && false !== strpos( $despues, $par[2] ) ) {
				continue; // ya aplicado
			}
			$par[1] = preg_replace_callback( '/@@IMG:([\w.-]+)@@/', function ( $m ) {
				return esc_url( get_theme_file_uri( 'assets/img/' . $m[1] ) );
			}, $par[1] );
			$despues = str_replace( $par[0], $par[1], $despues );
		}
		if ( $despues !== $antes ) {
			wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $despues ) ) );
		}
	}

	foreach ( $piezas['legal'] as $idioma => $paginas ) {
		foreach ( $paginas as $legal ) {
			$pagina = get_page_by_path( $legal['slug'] );
			if ( ! $pagina ) {
				wp_insert_post( wp_slash( array(
					'post_type'     => 'page',
					'post_status'   => 'publish',
					'post_title'    => $legal['title'],
					'post_name'     => $legal['slug'],
					'post_content'  => $legal['content'],
					'page_template' => 'legal',
				) ) );
				continue;
			}
			$actual = trim( $pagina->post_content );
			if ( in_array( md5( $actual ), $piezas['legal_prev'][ $legal['slug'] ] ?? array(), true ) || ( 'cookies' === $legal['slug'] && false !== strpos( $actual, $piezas['legal_v11_marca'] ) ) ) {
				wp_update_post( wp_slash( array( 'ID' => $pagina->ID, 'post_content' => $legal['content'] ) ) );
			}
		}
	}
} );

/* ------------------------------------------------------------------ piezas que pinta el tema */

// [activam_cita idioma="es"]: formulario que prepara el mensaje de WhatsApp.
add_shortcode( 'activam_cita', function ( $atts ) {
	$atts = shortcode_atts( array( 'idioma' => '' ), $atts );
	return activam_pieza( 'form', $atts['idioma'] );
} );

// [activam_instagram feed="..."]: últimas publicaciones de Instagram a partir del feed de Behold (el feed-id sale
// del panel de Behold). El tema descarga el feed en el servidor (se renueva cada hora) y pinta las fotos como imágenes
// normales: no depende de ningún script externo, así que ni el aviso de cookies ni la optimización de la caché lo rompen.
function activam_behold_posts( $feed ) {
	$clave = 'activam_behold_' . md5( $feed );
	$posts = get_transient( $clave );
	if ( false !== $posts ) {
		return $posts;
	}
	$posts = array();
	$r     = wp_remote_get( 'https://feeds.behold.so/' . rawurlencode( $feed ), array( 'timeout' => 8 ) );
	if ( ! is_wp_error( $r ) && 200 === wp_remote_retrieve_response_code( $r ) ) {
		$datos = json_decode( wp_remote_retrieve_body( $r ), true );
		foreach ( (array) ( $datos['posts'] ?? array() ) as $p ) {
			$img = $p['sizes']['medium']['mediaUrl'] ?? ( $p['thumbnailUrl'] ?? ( $p['mediaUrl'] ?? '' ) );
			if ( $img && ! empty( $p['permalink'] ) ) {
				$posts[] = array(
					'url'   => $p['permalink'],
					'img'   => $img,
					'texto' => wp_trim_words( wp_strip_all_tags( (string) ( $p['prunedCaption'] ?? '' ) ), 14, '…' ),
					'video' => 'VIDEO' === ( $p['mediaType'] ?? '' ),
				);
			}
		}
	}
	if ( $posts ) {
		set_transient( $clave, $posts, HOUR_IN_SECONDS );
		update_option( $clave . '_ultimo', $posts, false );
	} else {
		// Si Behold no responde, se usa la última copia buena y se reintenta en 10 minutos.
		$posts = get_option( $clave . '_ultimo', array() );
		set_transient( $clave, $posts, 10 * MINUTE_IN_SECONDS );
	}
	return $posts;
}

add_shortcode( 'activam_instagram', function ( $atts ) {
	$atts = shortcode_atts( array( 'feed' => '', 'numero' => 6 ), $atts );
	if ( ! $atts['feed'] ) {
		return '';
	}
	$posts = array_slice( activam_behold_posts( $atts['feed'] ), 0, max( 1, (int) $atts['numero'] ) );
	if ( ! $posts ) {
		return '';
	}
	$html = '<div class="insta-full"><ul class="insta-grid" id="instagram-feed">';
	foreach ( $posts as $p ) {
		$html .= '<li' . ( $p['video'] ? ' class="is-video"' : '' ) . '><a href="' . esc_url( $p['url'] ) . '" target="_blank" rel="noopener">'
			. '<img src="' . esc_url( $p['img'] ) . '" alt="' . esc_attr( $p['texto'] ) . '" width="700" height="700" loading="lazy" decoding="async"></a></li>';
	}
	return $html . '</ul></div>';
} );

// Botón flotante de WhatsApp en todas las páginas.
add_action( 'wp_footer', function () {
	echo activam_pieza( 'float' ) . "\n";
} );

// Datos estructurados para Google (centro, servicios y preguntas frecuentes) en las dos portadas.
add_action( 'wp_head', function () {
	$id = get_queried_object_id();
	if ( is_front_page() || ( is_page() && $id && in_array( $id, array( activam_pagina_idioma( 'es' ), activam_pagina_idioma( 'ca' ) ), true ) ) ) {
		echo '<script type="application/ld+json">' . activam_pieza( 'jsonld' ) . "</script>\n";
	}
} );
"""

JS = r"""// "Configurar cookies": abre el panel de CookieYes. Si CookieYes no está activo, el enlace se oculta.
document.addEventListener('click', function (e) {
  var a = e.target.closest && e.target.closest('.cky-banner-element');
  if (!a) return;
  e.preventDefault();
  if (typeof window.revisitCkyConsent === 'function') { window.revisitCkyConsent(); return; }
  var b = document.querySelector('.cky-btn-revisit, [data-cky-tag="revisit-consent"]');
  if (b) b.click();
});
window.addEventListener('load', function () {
  setTimeout(function () {
    var hay = typeof window.revisitCkyConsent === 'function' || document.querySelector('.cky-consent-container, .cky-btn-revisit-wrapper, .cky-modal');
    if (hay) return;
    document.querySelectorAll('a.cky-banner-element').forEach(function (a) {
      var prev = a.previousSibling;
      if (prev && prev.nodeType === 3) prev.textContent = prev.textContent.replace(/\s*·\s*$/, ' ');
      a.remove();
    });
  }, 2500);
});

// Formulario de cita: compone el mensaje y abre WhatsApp.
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

HEAD_PART = '<!-- wp:template-part {"slug":"cabecera","tagName":"header","className":"site-head"} /-->\n'
FOOT_PART = '<!-- wp:template-part {"slug":"pie","tagName":"footer","className":"site-foot"} /-->\n'

LEGAL_TEMPLATE = HEAD_PART + """
<!-- wp:group {"tagName":"main","className":"legal-page","layout":{"type":"default"}} -->
<main class="wp-block-group legal-page"><!-- wp:group {"className":"wrap legal-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group wrap legal-wrap"><!-- wp:post-title {"level":1} /-->

<!-- wp:post-content {"layout":{"type":"default"}} /--></div>
<!-- /wp:group --></main>
<!-- /wp:group -->

""" + FOOT_PART

NOTFOUND_TEMPLATE = HEAD_PART + """
<!-- wp:template-part {"slug":"error-404","tagName":"main","className":"notfound"} /-->

""" + FOOT_PART

TEXT_404 = {
    "es": ("Error 404", "Esta página <em>no existe</em>",
           "Puede que el enlace sea de la web antigua o que la dirección esté mal escrita. Vuelve al inicio o escríbenos y te ayudamos.",
           "Volver al inicio", "Ver servicios"),
    "ca": ("Error 404", "Aquesta pàgina <em>no existeix</em>",
           "Potser l'enllaç és del web antic o l'adreça està mal escrita. Torna a l'inici o escriu-nos i t'ajudem.",
           "Torna a l'inici", "Mira els serveis"),
}

PARTS = [("cabecera", "Cabecera", "header"), ("pie", "Pie", "footer"), ("error-404", "Contenido del error 404", "uncategorized")]


def part(name, lang):
    t = B.LANGS[lang]
    home = PAGE_URL[lang]
    if name == "cabecera":
        return head_nav(lang, home)
    if name == "pie":
        return group([foot_grid(lang, home), foot_legal(lang)], "wrap")
    kicker, h1, p, back, svc = TEXT_404[lang]
    return group([
        para(kicker, "kicker"), heading(h1, 1), para(p, "lead"),
        buttons(button(back, home, "solid"), button(svc, home + "#" + t["id_services"], "outline"),
                button(t["cta_long"], B.WA + quote(t["wa_general"]), "outline", True)),
    ], "wrap notfound-wrap")


README = """TEMA ACTIVA'M PARA WORDPRESS (versión 1.2)
==========================================

INSTALAR / ACTUALIZAR
1. WordPress > Apariencia > Temas > Añadir nuevo tema > Subir tema > activam.zip.
2. Si ya estaba instalado, elige "Reemplazar el instalado por el subido".
3. Entra una vez en el escritorio (el tema hace la puesta en marcha solo) y borra la caché
   (LiteSpeed Cache > Purgar todo).

LO QUE HACE SOLO EL TEMA
- Página en castellano y en catalán con su diseño (si ya existen, no las vuelve a crear).
- Portada: si la página de inicio ya es una de las dos, la respeta.
- Cambios de la 1.2 en las páginas ya creadas, solo donde el texto sigue como lo dejó el tema
  (frase visible en cada servicio, botones "Solicitar cita", preguntas frecuentes suavizadas).
  Lo anterior queda en Revisiones.
- Páginas legales en castellano (aviso-legal, privacidad, cookies) y catalán (avis-legal,
  privacitat, politica-de-galetes). Las que seguían tal como las creó la 1.1 se actualizan.
- Direcciones de la web antigua (/contacto/, /nosotros/, /ca/contacte/...) redirigen (301) a su apartado.
- Página 404 con menú, idioma y pie.

DATOS LEGALES
Ajustes > Generales > "Titular de la web" y "NIF / CIF": se ponen solos en las páginas legales
de los dos idiomas en lugar de [RAZÓN SOCIAL...] y [NIF/CIF].

EDITAR
- Textos y fotos: en el editor de cada página (clic y escribir; foto > "Reemplazar").
- Foto grande de arriba: bloque "Portada" > "Reemplazar".
- Botones: clic para cambiar texto y enlace; "Estilos" en la barra lateral cambia el color.
- Cabecera, pie y página 404 de las páginas legales: Apariencia > Editor > Patrones > Partes de plantilla
  (una versión en castellano y otra en catalán).
- Formulario de cita e Instagram: bloques "Código corto" ([activam_cita] y [activam_instagram]).
- Vídeo del centro: de momento es una foto. Cuando haya vídeo, añade un bloque "Vídeo" encima,
  ponle la clase adicional video-frame (Avanzado) y borra la foto.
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
        "templateParts": [{"name": n + ("-ca" if lang == "ca" else ""), "area": area,
                           "title": f"{title} ({'catalán' if lang == 'ca' else 'castellano'})"}
                          for n, title, area in PARTS for lang in ("es", "ca")],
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
    (THEME / "templates" / "404.html").write_text(NOTFOUND_TEMPLATE)
    (THEME / "parts").mkdir()
    for n, _, _ in PARTS:
        for lang in ("es", "ca"):
            (THEME / "parts" / f"{n}{'-ca' if lang == 'ca' else ''}.html").write_text(
                re.sub(r"@@IMG:([\w.-]+)@@", r"/wp-content/themes/activam/assets/img/\1", part(n, lang)))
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
