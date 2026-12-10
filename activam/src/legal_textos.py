"""Textos de las páginas legales de Activa'M, en castellano y catalán.

La razón social y el NIF se rellenan en WordPress (Ajustes > Generales > Datos legales de Activa'M):
mientras estén vacíos se ve el texto entre corchetes.
"""

TITULAR = {"es": "[RAZÓN SOCIAL O NOMBRE DEL TITULAR]", "ca": "[RAÓ SOCIAL O NOM DEL TITULAR]"}
NIF = "[NIF/CIF]"
DIR, MAIL, TEL = "Carrer de Malats, 22, 08030 Barcelona", "info@activam.es", "+34 626 660 770"
# Enlace que vuelve a abrir el panel de CookieYes (cualquier elemento con la clase cky-banner-element).
CKY = {"es": '<a href="#" class="cky-banner-element">Configurar cookies</a>',
       "ca": '<a href="#" class="cky-banner-element">Configurar galetes</a>'}

# Hashes del contenido que creó la versión 1.1 del tema: si la página no se ha tocado, se actualiza sola.
V11_MD5 = {"aviso-legal": "77e1d58af864e09a44316d63fbc23c10", "privacidad": "466bbb6dc247454033fa6ae780eb2865",
           "cookies": "1a724c8863f8994588ed32defc5765c0"}
# La política de cookies de la 1.1 decía esto (y no era cierto): si sigue ahí, se sustituye.
V11_COOKIES_MARK = "Esta web solo usa cookies técnicas"

ES = "es"
CA = "ca"
PAGES = {
    ES: [
        ("aviso-legal", "Aviso legal", [
            ("h", "Datos del titular"),
            ("p", f"En cumplimiento de la Ley 34/2002, de servicios de la sociedad de la información y de comercio electrónico (LSSI-CE), "
                  f"se informa de que este sitio web es titularidad de <strong>{TITULAR[ES]}</strong>, con NIF {NIF}, "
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
        ("privacidad", "Política de privacidad", [
            ("h", "Responsable del tratamiento"),
            ("p", f"{TITULAR[ES]} (Activa'M), NIF {NIF}, {DIR}. Contacto: {MAIL} · {TEL}."),
            ("h", "Qué datos tratamos y para qué"),
            ("p", "Esta web no tiene formularios que guarden datos en el servidor. Cuando nos escribes por WhatsApp (también desde el "
                  "formulario de cita, que solo prepara el mensaje), tratamos tu nombre, tu teléfono y lo que nos cuentes para "
                  "responderte, darte cita y prestarte el servicio que solicitas. Te pedimos que no nos envíes datos de salud por "
                  "WhatsApp: los hablamos en persona en la primera visita."),
            ("p", "Si eres cliente, los datos de salud que nos facilites se tratan con la máxima confidencialidad y solo para "
                  "prestarte el servicio de entrenamiento, rehabilitación o nutrición."),
            ("p", "Si aceptas las cookies de análisis, Google Analytics recoge datos de navegación (páginas vistas, dispositivo, "
                  "ubicación aproximada) para elaborar estadísticas de visitas. Más detalles en la Política de cookies."),
            ("h", "Base legal"),
            ("p", "Tu consentimiento al contactarnos o al aceptar las cookies de análisis y, en su caso, la ejecución del servicio "
                  "que contratas. Los datos de salud se tratan con tu consentimiento explícito y para la prestación de asistencia sanitaria."),
            ("h", "Cuánto tiempo los conservamos"),
            ("p", "Mientras dure la relación y, después, durante los plazos que exija la ley (por ejemplo, la historia clínica se "
                  "conserva el tiempo que marca la normativa sanitaria)."),
            ("h", "A quién se comunican"),
            ("p", "No cedemos tus datos a terceros salvo obligación legal. WhatsApp (Meta) trata los mensajes y Google trata los "
                  "datos de Google Analytics como proveedores de esos servicios, según sus propias condiciones. Estos proveedores "
                  "pueden tratar datos fuera del Espacio Económico Europeo con las garantías previstas en el RGPD."),
            ("h", "Tus derechos"),
            ("p", f"Puedes pedir acceso, rectificación, supresión, oposición, limitación y portabilidad escribiendo a {MAIL}. "
                  "Si consideras que no hemos atendido bien tu solicitud, puedes reclamar ante la Agencia Española de Protección "
                  "de Datos (www.aepd.es)."),
        ]),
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
                  f"s'informa que aquest lloc web és titularitat de <strong>{TITULAR[CA]}</strong>, amb NIF {NIF}, "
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
        ("privacitat", "Política de privacitat", [
            ("h", "Responsable del tractament"),
            ("p", f"{TITULAR[CA]} (Activa'M), NIF {NIF}, {DIR}. Contacte: {MAIL} · {TEL}."),
            ("h", "Quines dades tractem i per a què"),
            ("p", "Aquest web no té formularis que desin dades al servidor. Quan ens escrius per WhatsApp (també des del formulari "
                  "de cita, que només prepara el missatge), tractem el teu nom, el teu telèfon i el que ens expliquis per respondre't, "
                  "donar-te cita i prestar-te el servei que demanes. Et demanem que no ens enviïs dades de salut per WhatsApp: "
                  "en parlem en persona a la primera visita."),
            ("p", "Si ets client, les dades de salut que ens facilitis es tracten amb la màxima confidencialitat i només per "
                  "prestar-te el servei d'entrenament, rehabilitació o nutrició."),
            ("p", "Si acceptes les galetes d'anàlisi, Google Analytics recull dades de navegació (pàgines vistes, dispositiu, "
                  "ubicació aproximada) per elaborar estadístiques de visites. Més detalls a la Política de galetes."),
            ("h", "Base legal"),
            ("p", "El teu consentiment en contactar-nos o en acceptar les galetes d'anàlisi i, si escau, l'execució del servei "
                  "que contractes. Les dades de salut es tracten amb el teu consentiment explícit i per a la prestació d'assistència sanitària."),
            ("h", "Quant de temps les conservem"),
            ("p", "Mentre duri la relació i, després, durant els terminis que exigeixi la llei (per exemple, la història clínica "
                  "es conserva el temps que marca la normativa sanitària)."),
            ("h", "A qui es comuniquen"),
            ("p", "No cedim les teves dades a tercers llevat d'obligació legal. WhatsApp (Meta) tracta els missatges i Google tracta "
                  "les dades de Google Analytics com a proveïdors d'aquests serveis, segons les seves pròpies condicions. Aquests "
                  "proveïdors poden tractar dades fora de l'Espai Econòmic Europeu amb les garanties previstes al RGPD."),
            ("h", "Els teus drets"),
            ("p", f"Pots demanar accés, rectificació, supressió, oposició, limitació i portabilitat escrivint a {MAIL}. "
                  "Si consideres que no hem atès bé la teva sol·licitud, pots reclamar davant l'Agència Espanyola de Protecció "
                  "de Dades (www.aepd.es) o l'Autoritat Catalana de Protecció de Dades (apdcat.gencat.cat)."),
        ]),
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
