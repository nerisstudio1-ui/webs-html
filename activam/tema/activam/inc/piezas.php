<?php
// Generado por activam/src/theme.py: textos del formulario, botón flotante y datos para Google.
return array(
	'es' => array(
		'form' => <<<'ACTIVAM_EOT'
<form class="book" id="cita" data-wa="34626660770" data-tpl="Hola Activa'M, soy {name}. Me interesa: {service}. Me va mejor: {when}. {msg}" data-any="sin preferencia">  <h2>Solicita tu cita <em>por WhatsApp</em></h2>  <p>Elige qué necesitas y te abrimos WhatsApp con el mensaje listo. Allí te confirmamos el día y la hora.</p>  <fieldset><legend>¿Qué necesitas?</legend><div class="chips"><label><input type="radio" name="service" value="Entrenamiento personal"><span>Entrenamiento personal</span></label><label><input type="radio" name="service" value="Rehabilitación"><span>Rehabilitación</span></label><label><input type="radio" name="service" value="Nutrición"><span>Nutrición</span></label><label><input type="radio" name="service" value="Entrenamientos en grupo"><span>Entrenamientos en grupo</span></label><label><input type="radio" name="service" value="Aún no lo sé"><span>Aún no lo sé</span></label></div></fieldset>  <fieldset><legend>¿Cuándo te va mejor?</legend><div class="chips"><label><input type="radio" name="when" value="Mañana (7–14 h)"><span>Mañana (7–14 h)</span></label><label><input type="radio" name="when" value="Tarde (14–22 h)"><span>Tarde (14–22 h)</span></label><label><input type="radio" name="when" value="Indiferente" checked><span>Indiferente</span></label></div></fieldset>  <label>Tu nombre<input type="text" name="name" autocomplete="given-name" required placeholder="Nombre"></label>  <label>Cuéntanos algo más (opcional)<textarea name="msg" rows="2" placeholder="Ej.: es mi primera visita, prefiero los martes…"></textarea></label>  <button class="btn-wa" type="submit"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-1 1.2-.4.2-.7.1a8 8 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4s-1 1-1 2.5 1.1 2.9 1.2 3.1 2.1 3.2 5.1 4.5c1.9.8 2.6.9 3.6.7.6-.1 1.8-.7 2-1.4s.3-1.3.2-1.4-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z"/></svg> Enviar por WhatsApp</button>  <small>Atendemos de 7 a 22 h, siempre con cita previa. Los detalles de salud, mejor en persona en la primera visita.</small></form>
ACTIVAM_EOT
		,
		'float' => <<<'ACTIVAM_EOT'
<a class="wa-float" href="https://wa.me/34626660770?text=Hola%20Activa%27M%2C%20me%20gustar%C3%ADa%20pedir%20cita" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-1 1.2-.4.2-.7.1a8 8 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4s-1 1-1 2.5 1.1 2.9 1.2 3.1 2.1 3.2 5.1 4.5c1.9.8 2.6.9 3.6.7.6-.1 1.8-.7 2-1.4s.3-1.3.2-1.4-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z"/></svg><span>¿Hablamos?</span></a><a class="mbar" href="https://wa.me/34626660770?text=Hola%20Activa%27M%2C%20me%20gustar%C3%ADa%20pedir%20cita" target="_blank" rel="noopener" aria-label="Pide tu cita por WhatsApp"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-1 1.2-.4.2-.7.1a8 8 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4s-1 1-1 2.5 1.1 2.9 1.2 3.1 2.1 3.2 5.1 4.5c1.9.8 2.6.9 3.6.7.6-.1 1.8-.7 2-1.4s.3-1.3.2-1.4-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z"/></svg> Pide cita</a>
ACTIVAM_EOT
		,
		'jsonld' => <<<'ACTIVAM_EOT'
{"@context": "https://schema.org", "@graph": [{"@type": ["HealthClub", "MedicalBusiness"], "@id": "https://activam.es/#centro", "name": "Activa'M", "alternateName": "Activa'M Sant Andreu", "description": "Centro de entrenamiento personal, rehabilitación, fisioterapia y nutrición en Sant Andreu, Barcelona. Fisios especializados en ejercicio y entrenadores en readaptación desde 2013. Cita previa por WhatsApp, de 7 a 22 h.", "url": "https://activam.es/", "image": "https://activam.es/img/og.jpg", "logo": "https://activam.es/img/logo-burdeos.png", "telephone": "+34626660770", "email": "info@activam.es", "foundingDate": "2013", "priceRange": "40-60 €", "address": {"@type": "PostalAddress", "streetAddress": "Carrer de Malats, 22", "addressLocality": "Barcelona", "addressRegion": "Barcelona", "postalCode": "08030", "addressCountry": "ES"}, "areaServed": ["Sant Andreu", "Barcelona"], "knowsLanguage": ["es", "ca"], "openingHoursSpecification": [{"@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"], "opens": "07:00", "closes": "22:00"}], "sameAs": ["https://www.facebook.com/activamsantandreu/", "https://x.com/ActivamStAndreu", "https://www.activampilates.cat/"], "hasOfferCatalog": {"@type": "OfferCatalog", "name": "Nuestros servicios", "itemListElement": [{"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Entrenamiento personal", "description": "Un plan individualizado según tus objetivos, tu nivel y tu salud, y un entrenador a tu lado en cada sesión."}}, {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Rehabilitación y readaptación de lesiones", "description": "¿Lesión o dolor? Te recuperas a través del trabajo muscular, con fisios especializados en ejercicio y entrenadores en readaptación."}}, {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Nutrición", "description": "Planes de alimentación personalizados: nutrición deportiva, educación nutricional, pérdida de peso y masa muscular."}}, {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Entrenamientos en grupo", "description": "Pilates, tonificación y fuerza en grupos reducidos en nuestro centro Activa'M Pilates."}}]}}, {"@type": "WebPage", "url": "https://activam.es/", "name": "Activa'M · Entrenamiento personal y rehabilitación en Sant Andreu (Barcelona)", "inLanguage": "es", "about": {"@id": "https://activam.es/#centro"}}, {"@type": "FAQPage", "inLanguage": "es", "mainEntity": [{"@type": "Question", "name": "No sé si necesito un fisioterapeuta o un entrenador, ¿cómo me puede ayudar Activa'M?", "acceptedAnswer": {"@type": "Answer", "text": "No te preocupes por saber qué especialista necesitas, para eso estamos nosotros. En Activa'M funcionamos como un equipo multidisciplinar. Cuéntanos qué te ocurre (ya sea un dolor de espalda, una lesión de rodilla o simplemente que quieres empezar a cuidarte) y nosotros nos encargamos de evaluar tu caso y derivarte al especialista que mejor te pueda ayudar, combinando la fisioterapia y el entrenamiento de fuerza según lo que tu cuerpo necesite. ¡Escríbenos por WhatsApp y lo valoramos juntos!"}}, {"@type": "Question", "name": "Tengo dolor de espalda o una hernia, ¿puedo hacer entrenamiento de fuerza?", "acceptedAnswer": {"@type": "Answer", "text": "En la mayoría de los casos, sí, pero primero valoramos el tuyo. El entrenamiento de fuerza adaptado es una de las herramientas más eficaces para reducir el dolor de espalda crónico y proteger la columna si tienes una hernia discal, protrusión o lumbago. En Activa'M no te daremos una tabla genérica: nuestros fisioterapeutas y entrenadores especializados diseñan ejercicios específicos para reforzar la musculatura del core y la espalda de forma segura y progresiva, para que recuperes calidad de vida."}}, {"@type": "Question", "name": "¿En qué se diferencia vuestra rehabilitación de la fisioterapia convencional?", "acceptedAnswer": {"@type": "Answer", "text": "A diferencia de la fisioterapia tradicional, que a menudo se centra en masajes y tratamientos pasivos en camilla, en Activa'M nos enfocamos en la readaptación de lesiones a través del ejercicio terapéutico y la activación muscular. Si sufres dolores recurrentes de rodilla, hombro o espalda, no solo aliviamos el síntoma: corregimos la causa reforzando los músculos debilitados para reducir el riesgo de que el dolor vuelva. Es la forma más duradera de abordar el problema."}}, {"@type": "Question", "name": "¿Necesito estar en forma para empezar a entrenar en Activa'M?", "acceptedAnswer": {"@type": "Answer", "text": "No, en absoluto. Nuestro centro está pensado precisamente para personas que necesitan mejorar su salud desde cualquier punto de partida. Tanto si tienes 30 años y quieres empezar a cuidarte, como si pasas de los 50 o 60 años y tu médico te ha recomendado reforzar la musculatura para proteger tus articulaciones, adaptamos la intensidad, las cargas y los movimientos a tus capacidades actuales."}}, {"@type": "Question", "name": "¿Tenéis clases de Pilates y entrenamientos en grupo en Sant Andreu?", "acceptedAnswer": {"@type": "Answer", "text": "Sí. En Activa'M ofrecemos clases de Pilates, gimnasia hipopresiva y tonificación muscular en Sant Andreu. Creemos tanto en ello que tenemos un centro específico a muy pocos metros. Para garantizar tu seguridad y una supervisión técnica impecable, todas las clases se realizan en grupos reducidos. Son la opción ideal si buscas combinar el trabajo de fuerza con la mejora de la flexibilidad y la movilidad. Si quieres echarle un vistazo, aquí lo tienes: activampilates.cat."}}, {"@type": "Question", "name": "¿Dónde está ubicado el centro de Activa'M y cuál es el horario?", "acceptedAnswer": {"@type": "Answer", "text": "Nuestro centro de entrenamiento personal y fisioterapia está en el Carrer de Malats, 22, en el barrio de Sant Andreu (Barcelona). Para que puedas compatibilizarlo fácilmente con tu vida laboral y familiar, abrimos de lunes a viernes en un amplio horario de 7:00 a 22:00 h."}}, {"@type": "Question", "name": "¿Cuánto cuesta una sesión de entrenamiento personal o fisioterapia en Activa'M?", "acceptedAnswer": {"@type": "Answer", "text": "Depende. Tenemos precios de 40 a 60 euros la sesión, pero depende solo de ti y de lo que necesites. En Activa'M no queremos venderte nada más de lo necesario. Nuestro objetivo no es acumular bonos, sino ayudarte a reforzar tu musculatura, aliviar ese dolor de espalda o recuperarte de tu lesión de la forma más eficiente posible. Explícanos qué necesitas y cuál es tu caso, y miramos juntos la mejor manera de ayudarte con un plan a tu medida."}}]}]}
ACTIVAM_EOT
		,
		'wa' => <<<'ACTIVAM_EOT'
https://wa.me/34626660770?text=Hola%20Activa%27M%2C%20me%20gustar%C3%ADa%20pedir%20cita
ACTIVAM_EOT
		,
	),
	'ca' => array(
		'form' => <<<'ACTIVAM_EOT'
<form class="book" id="cita" data-wa="34626660770" data-tpl="Hola Activa'M, soc {name}. M'interessa: {service}. Em va millor: {when}. {msg}" data-any="sense preferència">  <h2>Sol·licita una cita <em>per WhatsApp</em></h2>  <p>Tria què necessites i t'obrim WhatsApp amb el missatge a punt. Allà et confirmem el dia i l'hora.</p>  <fieldset><legend>Què necessites?</legend><div class="chips"><label><input type="radio" name="service" value="Entrenament personal"><span>Entrenament personal</span></label><label><input type="radio" name="service" value="Rehabilitació"><span>Rehabilitació</span></label><label><input type="radio" name="service" value="Nutrició"><span>Nutrició</span></label><label><input type="radio" name="service" value="Entrenaments en grup"><span>Entrenaments en grup</span></label><label><input type="radio" name="service" value="Encara no ho sé"><span>Encara no ho sé</span></label></div></fieldset>  <fieldset><legend>Quan et va millor?</legend><div class="chips"><label><input type="radio" name="when" value="Matí (7–14 h)"><span>Matí (7–14 h)</span></label><label><input type="radio" name="when" value="Tarda (14–22 h)"><span>Tarda (14–22 h)</span></label><label><input type="radio" name="when" value="Indiferent" checked><span>Indiferent</span></label></div></fieldset>  <label>El teu nom<input type="text" name="name" autocomplete="given-name" required placeholder="Nom"></label>  <label>Explica'ns alguna cosa més (opcional)<textarea name="msg" rows="2" placeholder="Ex.: és la primera visita, prefereixo els dimarts…"></textarea></label>  <button class="btn-wa" type="submit"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-1 1.2-.4.2-.7.1a8 8 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4s-1 1-1 2.5 1.1 2.9 1.2 3.1 2.1 3.2 5.1 4.5c1.9.8 2.6.9 3.6.7.6-.1 1.8-.7 2-1.4s.3-1.3.2-1.4-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z"/></svg> Enviar per WhatsApp</button>  <small>Atenem de 7 a 22 h, sempre amb cita prèvia. Els detalls de salut, millor en persona a la primera visita.</small></form>
ACTIVAM_EOT
		,
		'float' => <<<'ACTIVAM_EOT'
<a class="wa-float" href="https://wa.me/34626660770?text=Hola%20Activa%27M%2C%20m%27agradaria%20demanar%20cita" target="_blank" rel="noopener" aria-label="Escriu-nos per WhatsApp"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-1 1.2-.4.2-.7.1a8 8 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4s-1 1-1 2.5 1.1 2.9 1.2 3.1 2.1 3.2 5.1 4.5c1.9.8 2.6.9 3.6.7.6-.1 1.8-.7 2-1.4s.3-1.3.2-1.4-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z"/></svg><span>En parlem?</span></a><a class="mbar" href="https://wa.me/34626660770?text=Hola%20Activa%27M%2C%20m%27agradaria%20demanar%20cita" target="_blank" rel="noopener" aria-label="Demana cita per WhatsApp"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-1 1.2-.4.2-.7.1a8 8 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4s-1 1-1 2.5 1.1 2.9 1.2 3.1 2.1 3.2 5.1 4.5c1.9.8 2.6.9 3.6.7.6-.1 1.8-.7 2-1.4s.3-1.3.2-1.4-.3-.2-.6-.3zM12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z"/></svg> Demana cita</a>
ACTIVAM_EOT
		,
		'jsonld' => <<<'ACTIVAM_EOT'
{"@context": "https://schema.org", "@graph": [{"@type": ["HealthClub", "MedicalBusiness"], "@id": "https://activam.es/#centro", "name": "Activa'M", "alternateName": "Activa'M Sant Andreu", "description": "Centre d'entrenament personal, rehabilitació, fisioteràpia i nutrició a Sant Andreu, Barcelona. Fisios especialitzats en exercici i entrenadors en readaptació des del 2013. Cita prèvia per WhatsApp, de 7 a 22 h.", "url": "https://activam.es/ca/", "image": "https://activam.es/img/og.jpg", "logo": "https://activam.es/img/logo-burdeos.png", "telephone": "+34626660770", "email": "info@activam.es", "foundingDate": "2013", "priceRange": "40-60 €", "address": {"@type": "PostalAddress", "streetAddress": "Carrer de Malats, 22", "addressLocality": "Barcelona", "addressRegion": "Barcelona", "postalCode": "08030", "addressCountry": "ES"}, "areaServed": ["Sant Andreu", "Barcelona"], "knowsLanguage": ["es", "ca"], "openingHoursSpecification": [{"@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"], "opens": "07:00", "closes": "22:00"}], "sameAs": ["https://www.facebook.com/activamsantandreu/", "https://x.com/ActivamStAndreu", "https://www.activampilates.cat/"], "hasOfferCatalog": {"@type": "OfferCatalog", "name": "Els nostres serveis", "itemListElement": [{"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Entrenament personal", "description": "Un pla individualitzat segons els teus objectius, el teu nivell i la teva salut, i un entrenador al teu costat a cada sessió."}}, {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Rehabilitació i readaptació de lesions", "description": "Lesió o dolor? Et recuperes a través del treball muscular, amb fisios especialitzats en exercici i entrenadors en readaptació."}}, {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Nutrició", "description": "Plans d'alimentació personalitzats: nutrició esportiva, educació nutricional, pèrdua de pes i massa muscular."}}, {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Entrenaments en grup", "description": "Pilates, tonificació i força en grups reduïts al nostre centre Activa'M Pilates."}}]}}, {"@type": "WebPage", "url": "https://activam.es/ca/", "name": "Activa'M · Entrenament personal i rehabilitació a Sant Andreu (Barcelona)", "inLanguage": "ca", "about": {"@id": "https://activam.es/#centro"}}, {"@type": "FAQPage", "inLanguage": "ca", "mainEntity": [{"@type": "Question", "name": "No sé si necessito un fisioterapeuta o un entrenador, com em pot ajudar Activa'M?", "acceptedAnswer": {"@type": "Answer", "text": "No et preocupis per saber quin especialista necessites, per això hi som nosaltres. A Activa'M funcionem com un equip multidisciplinari. Explica'ns què et passa (ja sigui un mal d'esquena, una lesió de genoll o simplement que vols començar a cuidar-te) i nosaltres ens encarreguem d'avaluar el teu cas i derivar-te a l'especialista que millor et pugui ajudar, combinant la fisioteràpia i l'entrenament de força segons el que el teu cos necessiti. Escriu-nos per WhatsApp i ho valorem junts!"}}, {"@type": "Question", "name": "Tinc mal d'esquena o una hèrnia, puc fer entrenament de força?", "acceptedAnswer": {"@type": "Answer", "text": "En la majoria de casos, sí, però primer valorem el teu. L'entrenament de força adaptat és una de les eines més eficaces per reduir el mal d'esquena crònic i protegir la columna si tens una hèrnia discal, protrusió o lumbàlgia. A Activa'M no et donarem una taula genèrica: els nostres fisioterapeutes i entrenadors especialitzats dissenyen exercicis específics per reforçar la musculatura del core i l'esquena de manera segura i progressiva, perquè recuperis qualitat de vida."}}, {"@type": "Question", "name": "En què es diferencia la vostra rehabilitació de la fisioteràpia convencional?", "acceptedAnswer": {"@type": "Answer", "text": "A diferència de la fisioteràpia tradicional, que sovint se centra en massatges i tractaments passius a la llitera, a Activa'M ens centrem en la readaptació de lesions a través de l'exercici terapèutic i l'activació muscular. Si pateixes dolors recurrents de genoll, espatlla o esquena, no només alleugem el símptoma: corregim la causa reforçant els músculs debilitats per reduir el risc que el dolor torni. És la manera més duradora d'abordar el problema."}}, {"@type": "Question", "name": "Cal estar en forma per començar a entrenar a Activa'M?", "acceptedAnswer": {"@type": "Answer", "text": "No, en absolut. El nostre centre està pensat precisament per a persones que necessiten millorar la seva salut des de qualsevol punt de partida. Tant si tens 30 anys i vols començar a cuidar-te, com si passes dels 50 o 60 anys i el teu metge t'ha recomanat reforçar la musculatura per protegir les articulacions, adaptem la intensitat, les càrregues i els moviments a les teves capacitats actuals."}}, {"@type": "Question", "name": "Teniu classes de Pilates i entrenaments en grup a Sant Andreu?", "acceptedAnswer": {"@type": "Answer", "text": "Sí. A Activa'M oferim classes de Pilates, gimnàstica hipopressiva i tonificació muscular a Sant Andreu. Hi creiem tant que tenim un centre específic a molt pocs metres. Per garantir la teva seguretat i una supervisió tècnica impecable, totes les classes es fan en grups reduïts. Són l'opció ideal si busques combinar el treball de força amb la millora de la flexibilitat i la mobilitat. Si vols fer-hi un cop d'ull, aquí el tens: activampilates.cat."}}, {"@type": "Question", "name": "On és el centre d'Activa'M i quin és l'horari?", "acceptedAnswer": {"@type": "Answer", "text": "El nostre centre d'entrenament personal i fisioteràpia és al carrer de Malats, 22, al barri de Sant Andreu (Barcelona). Perquè ho puguis compaginar fàcilment amb la vida laboral i familiar, obrim de dilluns a divendres en un ampli horari de 7:00 a 22:00 h."}}, {"@type": "Question", "name": "Quant costa una sessió d'entrenament personal o fisioteràpia a Activa'M?", "acceptedAnswer": {"@type": "Answer", "text": "Depèn. Tenim preus de 40 a 60 euros la sessió, però depèn només de tu i del que necessitis. A Activa'M no et volem vendre res més del necessari. El nostre objectiu no és acumular bons, sinó ajudar-te a reforçar la musculatura, alleujar aquest mal d'esquena o recuperar-te de la lesió de la manera més eficient possible. Explica'ns què necessites i quin és el teu cas, i mirem junts la millor manera d'ajudar-te amb un pla a mida."}}]}]}
ACTIVAM_EOT
		,
		'wa' => <<<'ACTIVAM_EOT'
https://wa.me/34626660770?text=Hola%20Activa%27M%2C%20m%27agradaria%20demanar%20cita
ACTIVAM_EOT
		,
	),
	'legal' => array(
		'es' => array(
			array( 'slug' => 'aviso-legal', 'title' => 'Aviso legal', 'content' => <<<'ACTIVAM_EOT'
<!-- wp:heading -->
<h2 class="wp-block-heading">Datos del titular</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>En cumplimiento de la Ley 34/2002, de servicios de la sociedad de la información y de comercio electrónico (LSSI-CE), se informa de que este sitio web es titularidad de <strong>Activa'M Entrenament per a la Salut, S.L.</strong>, con CIF B16897860, que opera con el nombre comercial Activa'M, con domicilio en C/ Malats, 22, local, 08030 Barcelona.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Correo electrónico: activamsl@gmail.com · Teléfono / WhatsApp: +34 626 660 770.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Objeto</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Este sitio web informa sobre los servicios de entrenamiento personal, rehabilitación, fisioterapia y nutrición que ofrece Activa'M en Sant Andreu (Barcelona) y permite contactar con el centro por WhatsApp.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Condiciones de uso</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>El acceso a la web es gratuito y atribuye la condición de usuario, que se compromete a hacer un uso adecuado de los contenidos conforme a la ley, la buena fe y el orden público.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>La información de la web es orientativa y no sustituye la valoración individual de un profesional sanitario.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Propiedad intelectual e industrial</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Los textos, fotografías, logotipos y diseño de esta web pertenecen a Activa'M o a sus legítimos titulares. Queda prohibida su reproducción, distribución o modificación sin autorización expresa.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Enlaces a otros sitios</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>La web puede contener enlaces a sitios de terceros (por ejemplo, WhatsApp, Instagram, Facebook, Google Maps o Activa'M Pilates). Activa'M no se responsabiliza de sus contenidos ni de sus políticas.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Legislación aplicable</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Estas condiciones se rigen por la legislación española. Para cualquier controversia, las partes se someten a los juzgados y tribunales que correspondan conforme a la normativa vigente.</p>
<!-- /wp:paragraph -->
ACTIVAM_EOT
			),
			array( 'slug' => 'privacidad', 'title' => 'Política de privacidad', 'content' => <<<'ACTIVAM_EOT'
<!-- wp:paragraph -->
<p>Según lo establecido en el RGPD (Reglamento (UE) 2016/679), les proporcionamos la Información Detallada de Protección de Datos que se expone a continuación:</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Responsable</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Razón Social: Activa’M Entrenament per a la Salut, S.L.<br>C.I.F.: B16897860.<br>Dirección: C/ Malats, 22, Local, 08030 - Barcelona.<br>Correo Electrónico: activamsl@gmail.com.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Finalidad</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Le informamos que los Datos de Carácter Personal recogidos, serán incorporados a un Fichero bajo nuestra responsabilidad, con la finalidad de gestionar el envío de la información que nos soliciten y facilitar a los interesados ofertas de productos y servicios de su interés. Los datos proporcionados se conservarán mientras se mantenga la relación comercial, durante los años necesarios para cumplir con las obligaciones legales o se solicite su supresión por el interesado.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Legitimación</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Los Datos de Carácter Personal obtenidos en esta Página Web, así como la oferta de productos y servicios ofrecidos, está basada en el consentimiento que se le solicita al interesado.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>El interesado tendrá derecho a retirar su consentimiento en cualquier momento. La retirada del consentimiento no afectará a la licitud del tratamiento basada en el consentimiento previo a su retirada.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Destinatarios</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>No se cederán datos a terceros, salvo obligación legal.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Derechos</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Usted como interesado directo, tiene derecho a obtener confirmación sobre si en Activa’M Entrenament per a la Salut, S.L. estamos tratando datos personales que le conciernen, o no. Usted tiene derecho a acceder a sus datos personales, así como a solicitar la rectificación de los datos inexactos o, en su caso, solicitar su supresión cuando, entre otros motivos, los datos ya no sean necesarios para los fines que fueron recogidos.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>En determinadas circunstancias, usted podrá solicitar la limitación del tratamiento de sus datos, en cuyo caso únicamente los conservaremos para el ejercicio o la defensa de reclamaciones.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>En determinadas circunstancias y por motivos relacionados con su situación particular, usted podrá oponerse al tratamiento de sus datos. Activa’M Entrenament per a la Salut, S.L. dejará de tratar los datos, salvo por motivos legítimos imperiosos, o el ejercicio o la defensa de posibles reclamaciones.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>En determinadas circunstancias, usted tendrá derecho a recibir los datos personales que le incumban y que nos haya facilitado, y transmitirlos o solicitar que se los proporcionemos a un tercero sin objeción por nuestra parte (derecho a la portabilidad de datos).</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>En determinadas circunstancias, le informamos que tendrá derecho a no ser objeto de una decisión basada únicamente en el tratamiento automatizado, incluida la elaboración de perfiles, que produzca efectos jurídicos sobre usted o le afecte significativamente de modo similar.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Por otra parte le informamos que si considera que se ha cometido una infracción respecto al tratamiento de sus datos personales, tiene derecho a presentar una reclamación ante la Autoridad de Control, la Agencia Española de Protección de Datos, C/ Jorge Juan, 6, 28001 – Madrid.</p>
<!-- /wp:paragraph -->
ACTIVAM_EOT
			),
			array( 'slug' => 'cookies', 'title' => 'Política de cookies', 'content' => <<<'ACTIVAM_EOT'
<!-- wp:heading -->
<h2 class="wp-block-heading">Qué son las cookies</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Son pequeños archivos que una web guarda en tu navegador para funcionar o para recordar información sobre tu visita.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Cookies necesarias (siempre activas)</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><strong>cookieyes-consent</strong> (CookieYes): guarda lo que has elegido en el aviso de cookies. Dura 1 año.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Además, WordPress crea cookies de sesión solo cuando un administrador entra en el escritorio.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Cookies de análisis (solo si las aceptas)</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><strong>_ga</strong> y <strong>_ga_*</strong> (Google Analytics, de Google Ireland Ltd.): cuentan visitas y páginas vistas de forma estadística para saber cómo se usa la web. Duran hasta 2 años. Google puede tratar estos datos fuera de la UE, acogido al Marco de Privacidad de Datos UE-EE. UU.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>No usamos cookies de publicidad ni de perfiles.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Contenido de terceros</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>La galería de Instagram se muestra mediante el servicio Behold: al cargarla, tu navegador descarga las fotos desde sus servidores. Los enlaces a WhatsApp, Instagram, Facebook o Google Maps te llevan a servicios de terceros, que aplican sus propias cookies y políticas cuando los visitas.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Cómo cambiar tu elección</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Puedes cambiar o retirar tu consentimiento cuando quieras desde <a href="#" class="cky-banner-element">Configurar cookies</a>, o borrar y bloquear las cookies desde la configuración de tu navegador.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Última actualización: diciembre de 2026.</p>
<!-- /wp:paragraph -->
ACTIVAM_EOT
			),
		),
		'ca' => array(
			array( 'slug' => 'avis-legal', 'title' => 'Avís legal', 'content' => <<<'ACTIVAM_EOT'
<!-- wp:heading -->
<h2 class="wp-block-heading">Dades del titular</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>En compliment de la Llei 34/2002, de serveis de la societat de la informació i de comerç electrònic (LSSI-CE), s'informa que aquest lloc web és titularitat de <strong>Activa'M Entrenament per a la Salut, S.L.</strong>, amb CIF B16897860, que opera amb el nom comercial Activa'M, amb domicili a C/ Malats, 22, local, 08030 Barcelona.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Correu electrònic: activamsl@gmail.com · Telèfon / WhatsApp: +34 626 660 770.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Objecte</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Aquest lloc web informa sobre els serveis d'entrenament personal, rehabilitació, fisioteràpia i nutrició que ofereix Activa'M a Sant Andreu (Barcelona) i permet contactar amb el centre per WhatsApp.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Condicions d'ús</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>L'accés al web és gratuït i atribueix la condició d'usuari, que es compromet a fer un ús adequat dels continguts d'acord amb la llei, la bona fe i l'ordre públic.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>La informació del web és orientativa i no substitueix la valoració individual d'un professional sanitari.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Propietat intel·lectual i industrial</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Els textos, fotografies, logotips i disseny d'aquest web pertanyen a Activa'M o als seus titulars legítims. Queda prohibida la reproducció, distribució o modificació sense autorització expressa.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Enllaços a altres llocs</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>El web pot contenir enllaços a llocs de tercers (per exemple, WhatsApp, Instagram, Facebook, Google Maps o Activa'M Pilates). Activa'M no es fa responsable dels seus continguts ni de les seves polítiques.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Legislació aplicable</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Aquestes condicions es regeixen per la legislació espanyola. Per a qualsevol controvèrsia, les parts se sotmeten als jutjats i tribunals que corresponguin d'acord amb la normativa vigent.</p>
<!-- /wp:paragraph -->
ACTIVAM_EOT
			),
			array( 'slug' => 'privacitat', 'title' => 'Política de privadesa', 'content' => <<<'ACTIVAM_EOT'
<!-- wp:paragraph -->
<p>Segons el que estableix el RGPD (Reglament (UE) 2016/679), els proporcionem la informació detallada de Protecció de Dades que s'exposa a continuació:</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Responsable</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Raó Social: Activa’M Entrenament per a la Salut, S.L.<br>C.I.F.: B16897860.<br>Adreça: C/ Malats, 22, Local, 08030 - Barcelona.<br>Correu Electrònic: activamsl@gmail.com.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Finalitat</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>L'informem que les dades de caràcter personal recollides, seran incorporades a un fitxer sota la nostra responsabilitat, amb la finalitat de gestionar l'enviament de la informació que ens sol·licitin i facilitar als interessats ofertes de serveis del seu interès. Les dades proporcionades es conservaran mentre es mantingui la relació comercial, durant els anys necessaris per complir amb les obligacions legals o fins que l’interessat sol·liciti la seva supressió.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Legitimació</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Les Dades de caràcter personal obtingudes en aquesta pàgina web, així com l'oferta de productes i serveis oferts, està basada en el consentiment que se li sol·licita a l'interessat.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>L'interessat tindrà dret a retirar el seu consentiment en qualsevol moment. La retirada del consentiment no afectarà la licitud del tractament basada en el consentiment previ a la seva retirada.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Destinataris</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>No se cediran dades a tercers, excepte obligació legal.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Drets</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Vostè com a interessat directe, té dret a obtenir confirmació sobre si a Activa’M Entrenament per a la Salut, S.L. estem tractant dades personals que el concerneixen, o no. Vostè té dret a accedir a les seves dades personals, així com a sol·licitar la rectificació de les dades inexactes o, si s’escau, a sol·licitar la seva supressió quan, entre d'altres motius, les dades ja no siguin necessàries per als fins que van ser recollides. En determinades circumstàncies, vostè podrà sol·licitar la limitació del tractament de les seves dades, en aquest cas únicament les conservarem per a l'exercici o la defensa de reclamacions.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>En determinades circumstàncies i per motius relacionats amb la seva situació particular, vostè podrà oposar-se al tractament de les seves dades. Activa’M Entrenament per a la Salut, S.L. deixarà de tractar les dades, excepte per motius legítims imperiosos, o l'exercici o la defensa de possibles reclamacions.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>En determinades circumstàncies, vostè tindrà dret a rebre les dades personals que li incumbeixin i que ens hagi facilitat, i trametre-les o sol·licitar que les proporcionem a un tercer sense objecció per la nostra part (dret a la portabilitat de dades).</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>En determinades circumstàncies, l'informem que té dret a no ser objecte d’una decisió basada únicament en el tractament automatitzat, inclosa l'elaboració de perfils, que produeixi efectes jurídics sobre vostè o l’afecti significativament de manera similar.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>D'altra banda l’informem que si considera que s'ha comès una infracció respecte al tractament de les seves dades personals, té dret a presentar una reclamació davant l'Autoritat de Control, l'Agència Espanyola de Protecció de Dades, C / Jorge Juan, 6, 28001 - Madrid.</p>
<!-- /wp:paragraph -->
ACTIVAM_EOT
			),
			array( 'slug' => 'politica-de-galetes', 'title' => 'Política de galetes', 'content' => <<<'ACTIVAM_EOT'
<!-- wp:heading -->
<h2 class="wp-block-heading">Què són les galetes</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Són petits fitxers que un web desa al teu navegador per funcionar o per recordar informació sobre la teva visita.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Galetes necessàries (sempre actives)</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><strong>cookieyes-consent</strong> (CookieYes): desa el que has triat a l'avís de galetes. Dura 1 any.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>A més, WordPress crea galetes de sessió només quan un administrador entra a l'escriptori.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Galetes d'anàlisi (només si les acceptes)</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><strong>_ga</strong> i <strong>_ga_*</strong> (Google Analytics, de Google Ireland Ltd.): compten visites i pàgines vistes de manera estadística per saber com es fa servir el web. Duren fins a 2 anys. Google pot tractar aquestes dades fora de la UE, acollit al Marc de Privacitat de Dades UE-EUA.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>No fem servir galetes de publicitat ni de perfils.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Contingut de tercers</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>La galeria d'Instagram es mostra mitjançant el servei Behold: en carregar-la, el teu navegador baixa les fotos des dels seus servidors. Els enllaços a WhatsApp, Instagram, Facebook o Google Maps et porten a serveis de tercers, que apliquen les seves pròpies galetes i polítiques quan els visites.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Com canviar la teva elecció</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Pots canviar o retirar el teu consentiment quan vulguis des de <a href="#" class="cky-banner-element">Configurar galetes</a>, o esborrar i bloquejar les galetes des de la configuració del navegador.</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>Darrera actualització: desembre de 2026.</p>
<!-- /wp:paragraph -->
ACTIVAM_EOT
			),
		),
	),
	'legal_prev' => array( 'aviso-legal' => array( '77e1d58af864e09a44316d63fbc23c10', 'fc69401a4257e33b61a1e95ec64b976c' ), 'privacidad' => array( '466bbb6dc247454033fa6ae780eb2865', 'f4a4bfaed219c69dc0f1a394866bdbb4' ), 'cookies' => array( '1a724c8863f8994588ed32defc5765c0', 'c19eed273758ca49b1c2a45dcd1e1b4e' ), 'avis-legal' => array( '7b6aa53736c6e4dc1a9e8ccc87631c3d' ), 'privacitat' => array( 'bd0d5f661986a85552f9ccc5f75cb6e8' ), 'politica-de-galetes' => array( '230c0b2d5d65cfd1255c7a239ff5ec36' ) ),
	'legal_v11_marca' => 'Esta web solo usa cookies técnicas',
	'redir' => array( 'ancla' => array( 'es' => array( 'nosotros' => 'nosotros', 'quienes-somos' => 'nosotros', 'sobre-nosotros' => 'nosotros', 'servicios' => 'servicios', 'entrenamiento-personal' => 'entrenamiento-personal', 'entrenador-personal' => 'entrenamiento-personal', 'rehabilitacion' => 'rehabilitacion', 'fisioterapia' => 'rehabilitacion', 'readaptacion' => 'rehabilitacion', 'nutricion' => 'nutricion', 'preguntas-frecuentes' => 'preguntas', 'faq' => 'preguntas', 'contacto' => 'contacto', 'contactar' => 'contacto', 'cita' => 'cita', 'pide-cita' => 'cita', 'reservar' => 'cita', 'como-funciona' => 'como-funciona', 'opiniones' => '', 'inicio' => '', 'home' => '', 'entrenamiento-en-grupo' => 'https://www.activampilates.cat/', 'entrenamientos-en-grupo' => 'https://www.activampilates.cat/', 'entrenamientos-grupales' => 'https://www.activampilates.cat/', 'grupos' => 'https://www.activampilates.cat/', 'pilates' => 'https://www.activampilates.cat/', 'clases-de-pilates' => 'https://www.activampilates.cat/' ), 'ca' => array( 'nosaltres' => 'nosaltres', 'qui-som' => 'nosaltres', 'serveis' => 'serveis', 'entrenament-personal' => 'entrenament-personal', 'entrenador-personal' => 'entrenament-personal', 'rehabilitacio' => 'rehabilitacio', 'fisioterapia' => 'rehabilitacio', 'readaptacio' => 'rehabilitacio', 'nutricio' => 'nutricio', 'preguntes-frequents' => 'preguntes', 'faq' => 'preguntes', 'contacte' => 'contacte', 'contacta' => 'contacte', 'contactar' => 'contacte', 'cita' => 'cita', 'demana-cita' => 'cita', 'com-funciona' => 'com-funciona', 'opinions' => '', 'inici' => '', 'entrenament-en-grup' => 'https://www.activampilates.cat/', 'entrenaments-en-grup' => 'https://www.activampilates.cat/', 'grups' => 'https://www.activampilates.cat/', 'pilates' => 'https://www.activampilates.cat/', 'classes-de-pilates' => 'https://www.activampilates.cat/' ) ), 'legal' => array( 'es' => array( 'aviso-legal' => '0', 'politica-de-privacidad' => '1', 'privacy-policy' => '1', 'privacidad' => '1', 'politica-de-cookies' => '2', 'cookies' => '2' ), 'ca' => array( 'avis-legal' => '0', 'politica-de-privacitat' => '1', 'privacitat' => '1', 'politica-de-cookies' => '2', 'politica-de-galetes' => '2', 'galetes' => '2', 'cookies' => '2' ) ) ),
	'migrar' => array( 'es' => array( array( '<!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary>Para empezar</summary><!-- wp:paragraph -->
<p>Un plan individualizado según tus objetivos, tu nivel y tu salud, y un entrenador a tu lado en cada sesión.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
', '<!-- wp:paragraph {"className":"svc-lead"} -->
<p class="svc-lead">Un plan individualizado según tus objetivos, tu nivel y tu salud, y un entrenador a tu lado en cada sesión.</p>
<!-- /wp:paragraph -->
' ), array( '<!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary>Para empezar</summary><!-- wp:paragraph -->
<p>¿Lesión o dolor? Te recuperas a través del trabajo muscular, con fisios especializados en ejercicio y entrenadores en readaptación.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
', '<!-- wp:paragraph {"className":"svc-lead"} -->
<p class="svc-lead">¿Lesión o dolor? Te recuperas a través del trabajo muscular, con fisios especializados en ejercicio y entrenadores en readaptación.</p>
<!-- /wp:paragraph -->
' ), array( '<!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary>Para empezar</summary><!-- wp:paragraph -->
<p>Planes de alimentación personalizados: nutrición deportiva, educación nutricional, pérdida de peso y masa muscular.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
', '<!-- wp:paragraph {"className":"svc-lead"} -->
<p class="svc-lead">Planes de alimentación personalizados: nutrición deportiva, educación nutricional, pérdida de peso y masa muscular.</p>
<!-- /wp:paragraph -->
' ), array( '<!-- wp:button {"className":"is-style-solid"} -->
<div class="wp-block-button is-style-solid"><a class="wp-block-button__link wp-element-button" href="#cita">Pide tu cita por WhatsApp</a></div>
<!-- /wp:button -->
', '<!-- wp:button {"className":"is-style-solid"} -->
<div class="wp-block-button is-style-solid"><a class="wp-block-button__link wp-element-button" href="#cita">Solicitar cita</a></div>
<!-- /wp:button -->
' ), array( 'es la herramienta más eficaz para eliminar el dolor de espalda crónico', 'es una de las herramientas más eficaces para reducir el dolor de espalda crónico' ), array( 'de forma 100% segura, devolviéndote la calidad de vida sin riesgos.', 'de forma segura y progresiva, para que recuperes calidad de vida.' ), array( 'que se basa únicamente en masajes y tratamientos pasivos', 'que a menudo se centra en masajes y tratamientos pasivos' ), array( 'para que el dolor no vuelva a aparecer. Es la única manera de solucionar el problema. ¿Quieres un resultado de verdad?', 'para reducir el riesgo de que el dolor vuelva. Es la forma más duradera de abordar el problema.' ), array( 'eliminar ese dolor de espalda', 'aliviar ese dolor de espalda' ), array( 'Sí, totalmente. De hecho, el entrenamiento de fuerza adaptado', 'En la mayoría de los casos, sí, pero primero valoramos el tuyo. El entrenamiento de fuerza adaptado' ), array( 'instagram.com/activamstandreu', 'instagram.com/activamsantandreu' ), array( '@activamstandreu', '@activamsantandreu' ), array( '<!-- wp:group {"tagName":"section","anchor":"equipo","className":"team","layout":{"type":"default"}} -->
<section id="equipo" class="wp-block-group team"><!-- wp:group {"className":"wrap fw-grid","layout":{"type":"default"}} -->
<div class="wp-block-group wrap fw-grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"kicker"} -->
<p class="kicker">El equipo</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Profesionales <em>titulados</em></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"lead"} -->
<p class="lead">Un equipo con distintas especialidades y amplia experiencia en el mundo del entrenamiento y la rehabilitación.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:list {"className":"feats"} -->
<ul class="wp-block-list feats"><!-- wp:list-item -->
<li><strong>Fisioterapeutas colegiados</strong>Graduados en Fisioterapia y colegiados.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Técnicos superiores en el ROPEC</strong>Inscritos en el Registro Oficial de Profesionales del Deporte de Cataluña.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Distintas especialidades</strong>Cada caso lo lleva el profesional que mejor encaja con lo que necesitas.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
', '<!-- wp:group {"tagName":"section","anchor":"equipo","className":"team","layout":{"type":"default"}} -->
<section id="equipo" class="wp-block-group team"><!-- wp:group {"className":"wrap","layout":{"type":"default"}} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"fw-grid","layout":{"type":"default"}} -->
<div class="wp-block-group fw-grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"kicker"} -->
<p class="kicker">El equipo</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Profesionales <em>titulados</em></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"lead"} -->
<p class="lead">Un equipo con distintas especialidades y amplia experiencia en el mundo del entrenamiento y la rehabilitación.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:list {"className":"feats"} -->
<ul class="wp-block-list feats"><!-- wp:list-item -->
<li><strong>Fisioterapeutas colegiados</strong>Graduados en Fisioterapia y colegiados.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Técnicos superiores en el ROPEC</strong>Inscritos en el Registro Oficial de Profesionales del Deporte de Cataluña.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Distintas especialidades</strong>Cada caso lo lleva el profesional que mejor encaja con lo que necesitas.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"team-photos","layout":{"type":"default"}} -->
<div class="wp-block-group team-photos"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-1.jpg@@" alt="Entrenadora de Activa\'M guiando un ejercicio de fuerza con mancuernas"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-centro.jpg@@" alt="Entrenador de Activa\'M supervisando el trabajo en la sala del centro"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-3.jpg@@" alt="Fisioterapeuta de Activa\'M corrigiendo un ejercicio de hombro"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
' ), array( 'assets/img/svc-entrenamiento.jpg"', 'assets/img/svc-entrenamiento-2.jpg"' ), array( 'assets/img/svc-rehabilitacion.jpg"', 'assets/img/svc-rehabilitacion-2.jpg"' ), array( 'assets/img/equipo-2.jpg"', 'assets/img/equipo-centro.jpg"' ), array( 'alt="Fisioterapeuta de Activa\'M tratando a un paciente en camilla"', 'alt="Entrenador de Activa\'M supervisando el trabajo en la sala del centro"' ), array( 'alt="Entrenador de Activa\'M guiando a una clienta en la sala de entrenamiento"', 'alt="Entrenadora de Activa\'M ayudando a una clienta con un ejercicio en TRX"' ), array( 'alt="Fisioterapeuta tratando la espalda de una paciente en camilla"', 'alt="Fisioterapeuta de Activa\'M tratando a un paciente en la camilla"' ), array( '<!-- wp:group {"tagName":"section","anchor":"como-funciona","className":"method","layout":{"type":"default"}} -->
', '<!-- wp:group {"tagName":"section","anchor":"equipo","className":"team","layout":{"type":"default"}} -->
<section id="equipo" class="wp-block-group team"><!-- wp:group {"className":"wrap","layout":{"type":"default"}} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"fw-grid","layout":{"type":"default"}} -->
<div class="wp-block-group fw-grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"kicker"} -->
<p class="kicker">El equipo</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Profesionales <em>titulados</em></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"lead"} -->
<p class="lead">Un equipo con distintas especialidades y amplia experiencia en el mundo del entrenamiento y la rehabilitación.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:list {"className":"feats"} -->
<ul class="wp-block-list feats"><!-- wp:list-item -->
<li><strong>Fisioterapeutas colegiados</strong>Graduados en Fisioterapia y colegiados.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Técnicos superiores en el ROPEC</strong>Inscritos en el Registro Oficial de Profesionales del Deporte de Cataluña.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Distintas especialidades</strong>Cada caso lo lleva el profesional que mejor encaja con lo que necesitas.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"team-photos","layout":{"type":"default"}} -->
<div class="wp-block-group team-photos"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-1.jpg@@" alt="Entrenadora de Activa\'M guiando un ejercicio de fuerza con mancuernas"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-centro.jpg@@" alt="Entrenador de Activa\'M supervisando el trabajo en la sala del centro"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-3.jpg@@" alt="Fisioterapeuta de Activa\'M corrigiendo un ejercicio de hombro"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","anchor":"como-funciona","className":"method","layout":{"type":"default"}} -->
', 'class="wp-block-group team"' ) ), 'ca' => array( array( '<!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary>Per començar</summary><!-- wp:paragraph -->
<p>Un pla individualitzat segons els teus objectius, el teu nivell i la teva salut, i un entrenador al teu costat a cada sessió.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
', '<!-- wp:paragraph {"className":"svc-lead"} -->
<p class="svc-lead">Un pla individualitzat segons els teus objectius, el teu nivell i la teva salut, i un entrenador al teu costat a cada sessió.</p>
<!-- /wp:paragraph -->
' ), array( '<!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary>Per començar</summary><!-- wp:paragraph -->
<p>Lesió o dolor? Et recuperes a través del treball muscular, amb fisios especialitzats en exercici i entrenadors en readaptació.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
', '<!-- wp:paragraph {"className":"svc-lead"} -->
<p class="svc-lead">Lesió o dolor? Et recuperes a través del treball muscular, amb fisios especialitzats en exercici i entrenadors en readaptació.</p>
<!-- /wp:paragraph -->
' ), array( '<!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary>Per començar</summary><!-- wp:paragraph -->
<p>Plans d\'alimentació personalitzats: nutrició esportiva, educació nutricional, pèrdua de pes i massa muscular.</p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
', '<!-- wp:paragraph {"className":"svc-lead"} -->
<p class="svc-lead">Plans d\'alimentació personalitzats: nutrició esportiva, educació nutricional, pèrdua de pes i massa muscular.</p>
<!-- /wp:paragraph -->
' ), array( '<!-- wp:button {"className":"is-style-solid"} -->
<div class="wp-block-button is-style-solid"><a class="wp-block-button__link wp-element-button" href="#cita">Demana cita per WhatsApp</a></div>
<!-- /wp:button -->
', '<!-- wp:button {"className":"is-style-solid"} -->
<div class="wp-block-button is-style-solid"><a class="wp-block-button__link wp-element-button" href="#cita">Sol·licitar cita</a></div>
<!-- /wp:button -->
' ), array( 'és l\'eina més eficaç per eliminar el mal d\'esquena crònic', 'és una de les eines més eficaces per reduir el mal d\'esquena crònic' ), array( 'de manera 100% segura, i et tornen la qualitat de vida sense riscos.', 'de manera segura i progressiva, perquè recuperis qualitat de vida.' ), array( 'que es basa únicament en massatges i tractaments passius', 'que sovint se centra en massatges i tractaments passius' ), array( 'perquè el dolor no torni. És l\'única manera de solucionar el problema. Vols un resultat de debò?', 'per reduir el risc que el dolor torni. És la manera més duradora d\'abordar el problema.' ), array( 'eliminar aquest mal d\'esquena', 'alleujar aquest mal d\'esquena' ), array( 'Sí, totalment. De fet, l\'entrenament de força adaptat', 'En la majoria de casos, sí, però primer valorem el teu. L\'entrenament de força adaptat' ), array( 'instagram.com/activamstandreu', 'instagram.com/activamsantandreu' ), array( '@activamstandreu', '@activamsantandreu' ), array( '<!-- wp:group {"tagName":"section","anchor":"equip","className":"team","layout":{"type":"default"}} -->
<section id="equip" class="wp-block-group team"><!-- wp:group {"className":"wrap fw-grid","layout":{"type":"default"}} -->
<div class="wp-block-group wrap fw-grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"kicker"} -->
<p class="kicker">L\'equip</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Professionals <em>titulats</em></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"lead"} -->
<p class="lead">Un equip amb diferents especialitats i àmplia experiència en el món de l\'entrenament i la rehabilitació.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:list {"className":"feats"} -->
<ul class="wp-block-list feats"><!-- wp:list-item -->
<li><strong>Fisioterapeutes col·legiats</strong>Graduats en Fisioteràpia i col·legiats.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Tècnics superiors al ROPEC</strong>Inscrits al Registre Oficial de Professionals de l\'Esport de Catalunya.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Diferents especialitats</strong>Cada cas el porta el professional que millor encaixa amb el que necessites.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
', '<!-- wp:group {"tagName":"section","anchor":"equip","className":"team","layout":{"type":"default"}} -->
<section id="equip" class="wp-block-group team"><!-- wp:group {"className":"wrap","layout":{"type":"default"}} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"fw-grid","layout":{"type":"default"}} -->
<div class="wp-block-group fw-grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"kicker"} -->
<p class="kicker">L\'equip</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Professionals <em>titulats</em></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"lead"} -->
<p class="lead">Un equip amb diferents especialitats i àmplia experiència en el món de l\'entrenament i la rehabilitació.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:list {"className":"feats"} -->
<ul class="wp-block-list feats"><!-- wp:list-item -->
<li><strong>Fisioterapeutes col·legiats</strong>Graduats en Fisioteràpia i col·legiats.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Tècnics superiors al ROPEC</strong>Inscrits al Registre Oficial de Professionals de l\'Esport de Catalunya.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Diferents especialitats</strong>Cada cas el porta el professional que millor encaixa amb el que necessites.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"team-photos","layout":{"type":"default"}} -->
<div class="wp-block-group team-photos"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-1.jpg@@" alt="Entrenadora d\'Activa\'M guiant un exercici de força amb manuelles"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-centro.jpg@@" alt="Entrenador d\'Activa\'M supervisant la feina a la sala del centre"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-3.jpg@@" alt="Fisioterapeuta d\'Activa\'M corregint un exercici d\'espatlla"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
' ), array( 'assets/img/svc-entrenamiento.jpg"', 'assets/img/svc-entrenamiento-2.jpg"' ), array( 'assets/img/svc-rehabilitacion.jpg"', 'assets/img/svc-rehabilitacion-2.jpg"' ), array( 'assets/img/equipo-2.jpg"', 'assets/img/equipo-centro.jpg"' ), array( 'alt="Fisioterapeuta d\'Activa\'M tractant un pacient a la llitera"', 'alt="Entrenador d\'Activa\'M supervisant la feina a la sala del centre"' ), array( 'alt="Entrenador d\'Activa\'M guiant una clienta a la sala d\'entrenament"', 'alt="Entrenadora d\'Activa\'M ajudant una clienta amb un exercici de TRX"' ), array( 'alt="Fisioterapeuta tractant l\'esquena d\'una pacient a la llitera"', 'alt="Fisioterapeuta d\'Activa\'M tractant un pacient a la llitera"' ), array( '<!-- wp:group {"tagName":"section","anchor":"com-funciona","className":"method","layout":{"type":"default"}} -->
', '<!-- wp:group {"tagName":"section","anchor":"equip","className":"team","layout":{"type":"default"}} -->
<section id="equip" class="wp-block-group team"><!-- wp:group {"className":"wrap","layout":{"type":"default"}} -->
<div class="wp-block-group wrap"><!-- wp:group {"className":"fw-grid","layout":{"type":"default"}} -->
<div class="wp-block-group fw-grid"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"kicker"} -->
<p class="kicker">L\'equip</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Professionals <em>titulats</em></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"lead"} -->
<p class="lead">Un equip amb diferents especialitats i àmplia experiència en el món de l\'entrenament i la rehabilitació.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:list {"className":"feats"} -->
<ul class="wp-block-list feats"><!-- wp:list-item -->
<li><strong>Fisioterapeutes col·legiats</strong>Graduats en Fisioteràpia i col·legiats.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Tècnics superiors al ROPEC</strong>Inscrits al Registre Oficial de Professionals de l\'Esport de Catalunya.</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>Diferents especialitats</strong>Cada cas el porta el professional que millor encaixa amb el que necessites.</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"team-photos","layout":{"type":"default"}} -->
<div class="wp-block-group team-photos"><!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-1.jpg@@" alt="Entrenadora d\'Activa\'M guiant un exercici de força amb manuelles"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-centro.jpg@@" alt="Entrenador d\'Activa\'M supervisant la feina a la sala del centre"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="@@IMG:equipo-3.jpg@@" alt="Fisioterapeuta d\'Activa\'M corregint un exercici d\'espatlla"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","anchor":"com-funciona","className":"method","layout":{"type":"default"}} -->
', 'class="wp-block-group team"' ) ) ),
);
