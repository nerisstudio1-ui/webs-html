/* ============================================================
   JOURNAL — artículos. Para añadir uno, copie un bloque y cambie el id.
   Textos de carácter general: no sustituyen al asesoramiento legal o fiscal.
   ============================================================ */
const ARTICULOS = [
  {
    id: "off-market",
    categoria: "Mercado",
    titulo: "Off-market: por qué las mejores propiedades no se anuncian",
    resumen: "Muchos propietarios prefieren vender sin portales ni carteles. Qué significa y cómo acceder a esas oportunidades.",
    foto: "assets/fotos/villa-moderna.jpg",
    lectura: "4 min",
    cuerpo: [
      ["p", "En el segmento alto del mercado, una parte de las operaciones nunca llega a publicarse. No aparecen en portales, no tienen cartel en la puerta y apenas se habla de ellas. Es lo que se conoce como venta off-market."],
      ["h", "Por qué un propietario elige no anunciar"],
      ["p", "Las razones suelen ser personales: privacidad, no querer exponer la vivienda ni su precio, evitar visitas de curiosos o simplemente tantear el mercado sin comprometerse. En otros casos se trata de inversores o family offices que prefieren negociar en silencio."],
      ["p", "Para el propietario, la venta discreta protege el valor del activo: una propiedad que pasa meses expuesta en internet pierde atractivo, aunque nada haya cambiado en ella."],
      ["h", "Qué supone para el comprador"],
      ["p", "Acceder a este tipo de propiedades requiere una relación de confianza con quien las representa. El comprador necesita presentarse, explicar qué busca y demostrar que su interés es serio. A cambio, obtiene acceso a una oferta que otros no ven y una negociación más tranquila."],
      ["q", "La discreción no es un adorno: es una forma de proteger a las dos partes."],
      ["h", "Cómo trabajamos"],
      ["p", "En The Address Ibiza presentamos la colección off-market únicamente a miembros registrados y, en cada caso, con la autorización expresa del propietario. Las fichas se comparten sin datos que permitan identificar la vivienda hasta que ambas partes dan el siguiente paso."]
    ]
  },
  {
    id: "comprar-en-ibiza",
    categoria: "Guía",
    titulo: "Comprar en Ibiza: lo que conviene saber antes de empezar",
    resumen: "Documentación, comprobaciones previas y tiempos. Un repaso general para llegar a la firma sin sorpresas.",
    foto: "assets/terraza-comedor.jpg",
    lectura: "6 min",
    cuerpo: [
      ["p", "Comprar una vivienda en Ibiza es, para muchos clientes, una decisión tanto emocional como patrimonial. Conviene empezar con una idea clara de los pasos y de las comprobaciones que hay que hacer antes de comprometerse."],
      ["h", "Antes de buscar"],
      ["p", "Si el comprador no es residente en España, necesitará un NIE (número de identificación de extranjero) y, normalmente, una cuenta bancaria en España. Definir desde el principio el uso de la vivienda —residencia, segunda residencia, alquiler o inversión— ayuda a filtrar zonas y tipologías."],
      ["h", "Comprobaciones previas"],
      ["p", "Antes de firmar cualquier documento de reserva es recomendable revisar la nota simple del Registro de la Propiedad, la situación urbanística de la vivienda y de sus ampliaciones, las licencias, las cargas y los recibos pendientes. En suelo rústico, la revisión urbanística merece una atención especial."],
      ["p", "Si la intención es alquilar la vivienda a turistas, hay que comprobar con detalle la normativa vigente: en Ibiza el alquiler turístico está muy regulado y no todas las viviendas pueden obtener una licencia."],
      ["q", "Una buena compra empieza con buenas preguntas, mucho antes de la notaría."],
      ["h", "Costes y firma"],
      ["p", "Además del precio, hay que prever impuestos, notaría, registro y honorarios profesionales. Los impuestos dependen de si la vivienda es nueva o de segunda mano, y de la situación de cada comprador, por lo que conviene que un asesor fiscal los calcule caso por caso."],
      ["p", "Nuestro trabajo es coordinar a todas las partes —abogados, arquitectos, notaría, banca— para que el cliente tenga un único interlocutor durante todo el proceso."]
    ]
  },
  {
    id: "llegar-a-la-isla",
    categoria: "Concierge",
    titulo: "Una temporada en la isla: cómo preparar la llegada",
    resumen: "Barco, coche, mesa, chef. Lo que conviene reservar con antelación para disfrutar del verano sin llamadas.",
    foto: "assets/fotos/puerto-barcos.jpg",
    lectura: "3 min",
    cuerpo: [
      ["p", "En temporada alta, Ibiza recompensa a quien llega con todo organizado. Las mejores embarcaciones, los coches y las mesas de los sitios más solicitados se reservan con semanas de antelación."],
      ["h", "Lo que conviene cerrar antes de llegar"],
      ["p", "Los traslados desde el aeropuerto o el puerto, el vehículo para la estancia y, si se desea, un chófer. Si la idea es salir a navegar, elegir la embarcación y el patrón con tiempo marca la diferencia."],
      ["p", "Para cenas en casa o celebraciones, un chef privado permite disfrutar de la villa sin renunciar a la alta cocina. Y para quienes no quieren interrumpir su rutina, entrenadores personales, yoga, masajes o peluquería a domicilio."],
      ["q", "La mejor estancia es la que no se nota que alguien está organizando."],
      ["h", "Una sola persona de contacto"],
      ["p", "El Tailor-Made Concierge de The Address Ibiza, coordinado por Roy y María Lupotto, reúne todos esos servicios en un único interlocutor, con la discreción y la profesionalidad de más de veinte años en el sector."]
    ]
  },
  {
    id: "desarrollar-un-proyecto",
    categoria: "Developers",
    titulo: "Desarrollar un proyecto: de la parcela a la entrega",
    resumen: "Financiación, equipo técnico y administración. Las piezas que deben encajar para que una promoción salga adelante.",
    foto: "assets/fotos/planos.jpg",
    lectura: "5 min",
    cuerpo: [
      ["p", "Una promoción inmobiliaria es un ejercicio de coordinación. Suelo, financiación, proyecto técnico, licencias, construcción y comercialización tienen que avanzar en el orden correcto y con las personas adecuadas."],
      ["h", "La financiación, desde el principio"],
      ["p", "Contar con la financiación definida antes de comprometer el suelo da seguridad a todo el proyecto. Nuestra área de Developers trabaja con un banco privado que financia exclusivamente a promotores, constructores y empresas."],
      ["h", "Un equipo para cada fase"],
      ["p", "Arquitectos y aparejadores, ingenieros, interioristas, abogados y notarías, y la relación con los ayuntamientos y organismos públicos. Coordinarlos desde una sola dirección evita retrasos y decisiones contradictorias."],
      ["q", "Un buen proyecto no depende de una pieza brillante, sino de que todas encajen."],
      ["h", "Del plano a la venta"],
      ["p", "Cuando el proyecto lo permite, presentamos las unidades a nuestra base de compradores e inversores antes de su lanzamiento, a través del área privada para miembros."]
    ]
  }
];

function tarjetaArticulo(a, i) {
  const el = document.createElement("a");
  el.className = "articulo-card aparece" + (i ? " d" + Math.min(3, i) : "");
  el.href = "articulo.html?id=" + a.id;
  el.innerHTML = `
    <div class="foto calida"><img src="${a.foto}" alt="" loading="lazy"></div>
    <div class="cab-art"><span class="etiqueta" style="color:var(--bronce)">${a.categoria} · ${a.lectura}</span><span class="num">${["i", "ii", "iii", "iv", "v", "vi"][i] || i + 1}</span></div>
    <h3 style="margin-top:16px">${a.titulo}</h3>
    <p>${a.resumen}</p>`;
  return el;
}
