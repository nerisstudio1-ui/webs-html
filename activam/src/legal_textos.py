"""Textos de las páginas legales de Activa'M (borrador: completar razón social y NIF del titular)."""

TITULAR = "[RAZÓN SOCIAL O NOMBRE DEL TITULAR]"
NIF = "[NIF/CIF]"
DATOS = ("Carrer de Malats, 22, 08030 Barcelona", "info@activam.es", "+34 626 660 770")

PAGES = [
    ("aviso-legal", "Aviso legal", [
        ("h", "Datos del titular"),
        ("p", f"En cumplimiento de la Ley 34/2002, de servicios de la sociedad de la información y de comercio electrónico (LSSI-CE), "
              f"se informa de que este sitio web es titularidad de <strong>{TITULAR}</strong>, con NIF {NIF}, "
              f"que opera con el nombre comercial Activa'M, con domicilio en {DATOS[0]}."),
        ("p", f"Correo electrónico: {DATOS[1]} · Teléfono / WhatsApp: {DATOS[2]}."),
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
        ("p", "La web puede contener enlaces a sitios de terceros (por ejemplo, WhatsApp, Instagram, Google Maps o Activa'M Pilates). "
              "Activa'M no se responsabiliza de sus contenidos ni de sus políticas."),
        ("h", "Legislación aplicable"),
        ("p", "Estas condiciones se rigen por la legislación española. Para cualquier controversia, las partes se someten a los "
              "juzgados y tribunales que correspondan conforme a la normativa vigente."),
    ]),
    ("privacidad", "Política de privacidad", [
        ("h", "Responsable del tratamiento"),
        ("p", f"{TITULAR} (Activa'M), NIF {NIF}, {DATOS[0]}. Contacto: {DATOS[1]} · {DATOS[2]}."),
        ("h", "Qué datos tratamos y para qué"),
        ("p", "Esta web no tiene formularios que guarden datos en el servidor. Cuando nos escribes por WhatsApp (también desde el "
              "formulario de cita, que solo prepara el mensaje), tratamos tu nombre, tu teléfono y la información que nos cuentes "
              "para responderte, darte cita y prestarte el servicio que solicitas."),
        ("p", "Si eres cliente, los datos de salud que nos facilites se tratan con la máxima confidencialidad y solo para "
              "prestarte el servicio de entrenamiento, rehabilitación o nutrición."),
        ("h", "Base legal"),
        ("p", "Tu consentimiento al contactarnos y, en su caso, la ejecución del servicio que contratas. Los datos de salud se "
              "tratan con tu consentimiento explícito y para la prestación de asistencia sanitaria."),
        ("h", "Cuánto tiempo los conservamos"),
        ("p", "Mientras dure la relación y, después, durante los plazos que exija la ley (por ejemplo, la historia clínica se "
              "conserva el tiempo que marca la normativa sanitaria)."),
        ("h", "A quién se comunican"),
        ("p", "No cedemos tus datos a terceros salvo obligación legal. WhatsApp (Meta) trata los mensajes según sus propias "
              "condiciones como proveedor del servicio de mensajería."),
        ("h", "Tus derechos"),
        ("p", f"Puedes pedir acceso, rectificación, supresión, oposición, limitación y portabilidad escribiendo a {DATOS[1]}. "
              "Si consideras que no hemos atendido bien tu solicitud, puedes reclamar ante la Agencia Española de Protección "
              "de Datos (www.aepd.es)."),
    ]),
    ("cookies", "Política de cookies", [
        ("h", "Qué son las cookies"),
        ("p", "Son pequeños archivos que una web guarda en tu navegador para funcionar o para recordar información sobre tu visita."),
        ("h", "Cookies que usa esta web"),
        ("p", "Esta web solo usa cookies técnicas, necesarias para su funcionamiento (por ejemplo, las que crea WordPress cuando "
              "un administrador inicia sesión). No usamos cookies de análisis ni de publicidad."),
        ("p", "El apartado de Instagram muestra nuestras publicaciones a través del servicio Behold, y los enlaces a WhatsApp, "
              "Instagram o Google Maps te llevan a servicios de terceros, que pueden usar sus propias cookies según sus políticas."),
        ("h", "Cómo desactivarlas"),
        ("p", "Puedes borrar o bloquear las cookies desde la configuración de tu navegador. Si bloqueas las técnicas, puede que "
              "alguna parte de la web no funcione correctamente."),
        ("h", "Cambios"),
        ("p", "Si en el futuro añadimos cookies de análisis o publicidad, actualizaremos esta política y te pediremos el "
              "consentimiento antes de usarlas."),
    ]),
]
