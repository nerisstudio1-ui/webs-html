"""Textos de las páginas legales de Activa'M, en castellano y catalán.

Datos del titular facilitados por Activa'M (diciembre de 2026).
"""

import legal_cliente as C  # textos facilitados por el cliente

TITULAR = {"es": "Activa'M Entrenament per a la Salut, S.L.", "ca": "Activa'M Entrenament per a la Salut, S.L."}
NIF = "B16897860"
DIR, MAIL, TEL = "C/ Malats, 22, local, 08030 Barcelona", "activamsl@gmail.com", "+34 626 660 770"
# Enlace que vuelve a abrir el panel de CookieYes (cualquier elemento con la clase cky-banner-element).
CKY = {"es": '<a href="#" class="cky-banner-element">Configurar cookies</a>',
       "ca": '<a href="#" class="cky-banner-element">Configurar galetes</a>'}

# Hashes del contenido que creó la versión 1.1 del tema: si la página no se ha tocado, se actualiza sola.
V11_MD5 = {"aviso-legal": "77e1d58af864e09a44316d63fbc23c10", "privacidad": "466bbb6dc247454033fa6ae780eb2865",
           "cookies": "1a724c8863f8994588ed32defc5765c0"}
# Hashes del contenido que creó la versión 1.2 (con los datos entre corchetes).
V12_MD5 = {"aviso-legal": "fc69401a4257e33b61a1e95ec64b976c", "privacidad": "f4a4bfaed219c69dc0f1a394866bdbb4",
           "cookies": "c19eed273758ca49b1c2a45dcd1e1b4e", "avis-legal": "7b6aa53736c6e4dc1a9e8ccc87631c3d",
           "privacitat": "bd0d5f661986a85552f9ccc5f75cb6e8", "politica-de-galetes": "230c0b2d5d65cfd1255c7a239ff5ec36"}
# La política de cookies de la 1.1 decía esto (y no era cierto): si sigue ahí, se sustituye.
V11_COOKIES_MARK = "Esta web solo usa cookies técnicas"

ES = "es"
CA = "ca"
PAGES = {
    ES: [
        ("aviso-legal", "Aviso legal", [
            ("h", "Datos del titular"),
            ("p", f"En cumplimiento de la Ley 34/2002, de servicios de la sociedad de la información y de comercio electrónico (LSSI-CE), "
                  f"se informa de que este sitio web es titularidad de <strong>{TITULAR[ES]}</strong>, con CIF {NIF}, "
                  f"que opera con el nombre comercial Activa'M, con domicilio en {DIR}."),
            ("p", f"Correo electrónico: {MAIL} · Teléfono / WhatsApp: {TEL}."),
            ("h", "Objeto"),
            ("p", "Este sitio web informa sobre los servicios de entrenamiento personal, rehabilitación, fisioterapia y nutrición "
                  "que ofrece Activa'M en Sant Andreu (Barcelona) y permite contactar con el centro por WhatsApp."),
            ("h", "Condiciones de uso"),
            ("p", "El acceso a la web es gratuito y atribuye la condición de usuario, que se compromete a hacer un uso adecuado "
                  "de los contenidos conforme a la ley, la buena fe y el orden público."),
            ("p", "La información de la web es orientativa y no sustituye la valoración individual de un profesional sanitario."),
            ("h", "Propiedad intelectual e industrial"),
            ("p", "Los textos, fotografías, logotipos y diseño de esta web pertenecen a Activa'M o a sus legítimos titulares. "
                  "Queda prohibida su reproducción, distribución o modificación sin autorización expresa."),
            ("h", "Enlaces a otros sitios"),
            ("p", "La web puede contener enlaces a sitios de terceros (por ejemplo, WhatsApp, Instagram, Facebook, Google Maps o "
                  "Activa'M Pilates). Activa'M no se responsabiliza de sus contenidos ni de sus políticas."),
            ("h", "Legislación aplicable"),
            ("p", "Estas condiciones se rigen por la legislación española. Para cualquier controversia, las partes se someten a los "
                  "juzgados y tribunales que correspondan conforme a la normativa vigente."),
        ]),
        C.PRIV_ES,
        ("cookies", "Política de cookies", [
            ("h", "Qué son las cookies"),
            ("p", "Son pequeños archivos que una web guarda en tu navegador para funcionar o para recordar información sobre tu visita."),
            ("h", "Cookies necesarias (siempre activas)"),
            ("p", "<strong>cookieyes-consent</strong> (CookieYes): guarda lo que has elegido en el aviso de cookies. Dura 1 año."),
            ("p", "<strong>wp-wpml_current_language</strong> (WordPress / WPML): recuerda el idioma de la web. Dura la sesión."),
            ("p", "Además, WordPress crea cookies de sesión solo cuando un administrador entra en el escritorio."),
            ("h", "Cookies de análisis (solo si las aceptas)"),
            ("p", "<strong>_ga</strong> y <strong>_ga_*</strong> (Google Analytics, de Google Ireland Ltd.): cuentan visitas y "
                  "páginas vistas de forma estadística para saber cómo se usa la web. Duran hasta 2 años. Google puede tratar estos "
                  "datos fuera de la UE, acogido al Marco de Privacidad de Datos UE-EE. UU."),
            ("p", "No usamos cookies de publicidad ni de perfiles."),
            ("h", "Contenido de terceros"),
            ("p", "La galería de Instagram se muestra mediante el servicio Behold: al cargarla, tu navegador descarga las fotos "
                  "desde sus servidores. Los enlaces a WhatsApp, Instagram, Facebook o Google Maps te llevan a servicios de terceros, "
                  "que aplican sus propias cookies y políticas cuando los visitas."),
            ("h", "Cómo cambiar tu elección"),
            ("p", f"Puedes cambiar o retirar tu consentimiento cuando quieras desde {CKY[ES]}, o borrar y bloquear las cookies "
                  "desde la configuración de tu navegador."),
            ("p", "Última actualización: diciembre de 2026."),
        ]),
    ],
    CA: [
        ("avis-legal", "Avís legal", [
            ("h", "Dades del titular"),
            ("p", f"En compliment de la Llei 34/2002, de serveis de la societat de la informació i de comerç electrònic (LSSI-CE), "
                  f"s'informa que aquest lloc web és titularitat de <strong>{TITULAR[CA]}</strong>, amb CIF {NIF}, "
                  f"que opera amb el nom comercial Activa'M, amb domicili a {DIR}."),
            ("p", f"Correu electrònic: {MAIL} · Telèfon / WhatsApp: {TEL}."),
            ("h", "Objecte"),
            ("p", "Aquest lloc web informa sobre els serveis d'entrenament personal, rehabilitació, fisioteràpia i nutrició "
                  "que ofereix Activa'M a Sant Andreu (Barcelona) i permet contactar amb el centre per WhatsApp."),
            ("h", "Condicions d'ús"),
            ("p", "L'accés al web és gratuït i atribueix la condició d'usuari, que es compromet a fer un ús adequat dels "
                  "continguts d'acord amb la llei, la bona fe i l'ordre públic."),
            ("p", "La informació del web és orientativa i no substitueix la valoració individual d'un professional sanitari."),
            ("h", "Propietat intel·lectual i industrial"),
            ("p", "Els textos, fotografies, logotips i disseny d'aquest web pertanyen a Activa'M o als seus titulars legítims. "
                  "Queda prohibida la reproducció, distribució o modificació sense autorització expressa."),
            ("h", "Enllaços a altres llocs"),
            ("p", "El web pot contenir enllaços a llocs de tercers (per exemple, WhatsApp, Instagram, Facebook, Google Maps o "
                  "Activa'M Pilates). Activa'M no es fa responsable dels seus continguts ni de les seves polítiques."),
            ("h", "Legislació aplicable"),
            ("p", "Aquestes condicions es regeixen per la legislació espanyola. Per a qualsevol controvèrsia, les parts se sotmeten "
                  "als jutjats i tribunals que corresponguin d'acord amb la normativa vigent."),
        ]),
        C.PRIV_CA,
        ("politica-de-galetes", "Política de galetes", [
            ("h", "Què són les galetes"),
            ("p", "Són petits fitxers que un web desa al teu navegador per funcionar o per recordar informació sobre la teva visita."),
            ("h", "Galetes necessàries (sempre actives)"),
            ("p", "<strong>cookieyes-consent</strong> (CookieYes): desa el que has triat a l'avís de galetes. Dura 1 any."),
            ("p", "<strong>wp-wpml_current_language</strong> (WordPress / WPML): recorda l'idioma del web. Dura la sessió."),
            ("p", "A més, WordPress crea galetes de sessió només quan un administrador entra a l'escriptori."),
            ("h", "Galetes d'anàlisi (només si les acceptes)"),
            ("p", "<strong>_ga</strong> i <strong>_ga_*</strong> (Google Analytics, de Google Ireland Ltd.): compten visites i "
                  "pàgines vistes de manera estadística per saber com es fa servir el web. Duren fins a 2 anys. Google pot tractar "
                  "aquestes dades fora de la UE, acollit al Marc de Privacitat de Dades UE-EUA."),
            ("p", "No fem servir galetes de publicitat ni de perfils."),
            ("h", "Contingut de tercers"),
            ("p", "La galeria d'Instagram es mostra mitjançant el servei Behold: en carregar-la, el teu navegador baixa les fotos "
                  "des dels seus servidors. Els enllaços a WhatsApp, Instagram, Facebook o Google Maps et porten a serveis de tercers, "
                  "que apliquen les seves pròpies galetes i polítiques quan els visites."),
            ("h", "Com canviar la teva elecció"),
            ("p", f"Pots canviar o retirar el teu consentiment quan vulguis des de {CKY[CA]}, o esborrar i bloquejar les galetes "
                  "des de la configuració del navegador."),
            ("p", "Darrera actualització: desembre de 2026."),
        ]),
    ],
}
