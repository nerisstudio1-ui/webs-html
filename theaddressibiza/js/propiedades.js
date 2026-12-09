/* ============================================================
   PROPIEDADES — editar solo esta lista.
   operacion: "venta" | "alquiler"     estado: texto libre (es/en)
   precio:    número en euros (venta) o €/mes|€/semana en "precioTexto". Vacío = "Precio a consultar".
              El precio solo lo ven los miembros registrados.
   fotos:     la primera es la portada; "vertical" es la foto que acompaña a la descripción del dossier.
   mapa:      posición del punto sobre el mapa de Ibiza, en % (x, y).
   offmarket: true = solo visible para miembros.
   ============================================================ */
const PROPIEDADES = [
  {
    id: "talamanca-apartamento",
    ref: "TAI-0001",
    operacion: "alquiler",
    zona: "Talamanca",
    titulo: { es: "Apartamento de lujo en Talamanca", en: "High-End Apartment in Talamanca" },
    tituloDossier: { es: "Apartamento de lujo", en: "High-End Apartment" },
    tipo: { es: "Apartamento de lujo", en: "Luxury apartment" },
    estado: { es: "Obra nueva", en: "Brand new" },
    superficie: 200, terraza: 40, dormitorios: 4, banos: 4,
    precio: null, precioTexto: "",
    descripcion: {
      es: [
        "Apartamento en un residencial de lujo de 54 viviendas distribuidas en 10 bloques.",
        "Vivienda de obra nueva de 4 dormitorios, con un amplio salón-comedor que se abre a una terraza con preciosas vistas.",
        "Con acabados de alta gama y una cuidada selección de mobiliario, es la elección perfecta para quienes buscan espacios abiertos y mucha luz natural."
      ],
      en: [
        "Apartment in a luxury residential complex of 54 homes divided into 10 blocks.",
        "4-bedroom high-end brand-new apartment with a large living-dining room with access to a terrace with beautiful views.",
        "With high-end finishes and the most tasteful furniture selection, this apartment is the perfect choice for those who like open spaces with lots of light coming through the windows."
      ]
    },
    detalles: [
      { t: { es: "Equipamiento", en: "Equipment" }, d: { es: "Suelo radiante, persianas eléctricas, domótica, aire acondicionado y cristales de seguridad.", en: "Underfloor heating, electric blinds, home automation, air conditioning, safety glass." } },
      { t: { es: "Zonas comunes", en: "Communal spaces" }, d: { es: "Amplias zonas comunes (piscina interior y exterior, gimnasio y jardines) y seguridad 24 horas.", en: "Great communal spaces (interior and exterior swimming pool, gym and gardens) plus 24-hour security." } },
      { t: { es: "Parking y trastero", en: "Parking and storage" }, d: { es: "2 plazas de aparcamiento y trastero incluidos en el precio.", en: "2 parking spaces and a storage room included in the price." } },
      { t: { es: "Ubicación", en: "Location" }, d: { es: "A solo 3 minutos a pie de la playa de Talamanca y de la vida diaria de Ibiza.", en: "Just a 3-minute walk from Talamanca beach and the daily life of Ibiza." } }
    ],
    fotos: Array.from({ length: 24 }, (_, i) => `assets/propiedades/talamanca/${String(i + 1).padStart(2, "0")}.jpg`),
    vertical: "assets/propiedades/talamanca/02.jpg",
    mapa: { x: 72, y: 62 },
    destacada: true,
    offmarket: false
  }
];

/* ---------- Textos ---------- */
const ETQ = {
  es: { venta: "En venta", alquiler: "En alquiler", categoria: "Categoría", zona: "Zona", estado: "Estado", superficie: "Superficie construida", terraza: "Terraza",
    dormitorios: "Dormitorios", banos: "Baños", precio: "Precio", consultar: "Precio a consultar", datos: "Datos clave", detalles: "Detalles", descripcion: "La propiedad",
    dossier: "Private Dossier", m2: "m²", ref: "Ref." },
  en: { venta: "For sale", alquiler: "For rent", categoria: "Category", zona: "Area", estado: "Condition", superficie: "Built area", terraza: "Terrace",
    dormitorios: "Bedrooms", banos: "Bathrooms", precio: "Price", consultar: "Price on request", datos: "Key facts", detalles: "Details", descripcion: "The property",
    dossier: "Private Dossier", m2: "sqm", ref: "Ref." }
};

function precioDe(p, idioma = "es") {
  if (p.precioTexto) return p.precioTexto;
  if (p.precio) return Number(p.precio).toLocaleString(idioma === "es" ? "es-ES" : "en-GB") + " €";
  return ETQ[idioma].consultar;
}

function datosClave(p, idioma = "es", conPrecio = false) {
  const e = ETQ[idioma];
  const filas = [
    [e.categoria, p.tipo[idioma]], [e.zona, p.zona], [e.estado, p.estado[idioma]],
    [e.superficie, p.superficie && `${p.superficie} ${e.m2}`], [e.terraza, p.terraza && `${p.terraza} ${e.m2}`],
    [e.dormitorios, p.dormitorios], [e.banos, p.banos]
  ];
  if (conPrecio) filas.push([e.precio, precioDe(p, idioma)]);
  return filas.filter(f => f[1]);
}

function tarjetaPropiedad(p) {
  const a = document.createElement("a");
  a.className = "residencia aparece"; a.href = "propiedad.html?id=" + p.id;
  a.innerHTML = `
    <div class="foto calida"><img src="${p.fotos[0]}" alt="${p.titulo.es}" loading="lazy"><span class="sello">${ETQ.es[p.operacion]}</span></div>
    <div class="pie-tarjeta"><h3>${p.tituloDossier.es}</h3><span class="zona">${p.zona}</span></div>
    <p class="cifras">${[p.dormitorios && p.dormitorios + " dormitorios", p.banos && p.banos + " baños", p.superficie && p.superficie + " m²", p.terraza && "terraza " + p.terraza + " m²"].filter(Boolean).join("<span>·</span>")}</p>`;
  return a;
}

function tarjetaPrivada() {
  const a = document.createElement("a");
  a.className = "residencia privada aparece d1"; a.href = "#"; a.dataset.miembros = "";
  a.innerHTML = `
    <div class="foto"><div><span class="etiqueta" style="color:var(--bronce)">Off-market</span><span class="guion">Colección privada</span><p>Propiedades que no se publican. Disponibles solo para miembros registrados.</p></div></div>
    <div class="pie-tarjeta"><h3><em>solo</em>Members</h3><span class="zona">Solicitar acceso →</span></div>
    <p class="cifras">Ibiza · Madrid</p>`;
  return a;
}

function tarjetaPropietario() {
  const a = document.createElement("a");
  a.className = "residencia aparece d2"; a.href = "contacto.html?asunto=vender";
  a.innerHTML = `
    <div class="foto calida"><img src="assets/fotos/villa-moderna.jpg" alt="" loading="lazy"><span class="sello">Propietarios</span></div>
    <div class="pie-tarjeta"><h3><em>su</em>Propiedad</h3><span class="zona">Valoración →</span></div>
    <p class="cifras">Venta o alquiler, con total discreción</p>`;
  return a;
}

/* ---------- Dossier imprimible (A4 apaisado, formato "Private Dossier") ----------
   ciego = true: sin logotipo, marca ni datos de contacto. */
function construirDossier(p, { idioma = "es", ciego = true, conPrecio = false, fotos = null } = {}) {
  const e = ETQ[idioma];
  const lista = fotos || p.fotos;
  const sub = `${p.zona.toUpperCase()} &nbsp; | &nbsp; ${e[p.operacion].toUpperCase()}`;
  const pie = seccion => `<div class="d-pie"><span>${ciego ? e.dossier : "The Address Ibiza · " + e.dossier}</span><span>${seccion}</span></div>`;
  const marcaHTML = () => { const d = document.createElement("div"); d.appendChild(crearLogo(CONFIG.marca, "apilado")); return d.innerHTML; };
  const contacto = [CONFIG.email, CONFIG.telefono, "theaddressibiza.com"].filter(Boolean).join(" &nbsp; · &nbsp; ");

  let html = "";
  // Portada
  html += `<section class="d-pag d-portada"><img src="${lista[0]}" alt=""><div class="d-banda">
    ${ciego ? "" : `<div class="d-marca">${marcaHTML()}</div>`}
    <h1>${p.tituloDossier[idioma]}</h1><i></i><p>${sub}</p></div></section>`;
  // Descripción + foto vertical
  html += `<section class="d-pag"><div class="d-col"><h2 class="d-tit">${e.descripcion}</h2>
    <div class="d-texto">${p.descripcion[idioma].map(t => `<p>${t}</p>`).join("")}</div>${pie("")}</div>
    <div class="d-mitad"><img src="${p.vertical || lista[1]}" alt=""></div></section>`;
  // Datos clave + mapa
  html += `<section class="d-pag"><div class="d-cab"><h2 class="d-tit">${e.datos}</h2></div>
    <ul class="d-datos">${datosClave(p, idioma, conPrecio).map(([k, v]) => `<li><b>${k}</b><span>${v}</span></li>`).join("")}</ul>
    <div class="d-mapa"><img src="assets/mapa-ibiza.png" alt=""><span style="left:${p.mapa.x}%; top:${p.mapa.y}%"></span></div>${pie(e.datos)}</section>`;
  // Fotos a página completa
  lista.slice(1).filter(f => f !== p.vertical).forEach(f => { html += `<section class="d-pag d-foto"><img src="${f}" alt=""></section>`; });
  // Detalles
  html += `<section class="d-pag"><div class="d-cab"><h2 class="d-tit">${e.detalles}</h2></div>
    <div class="d-bloques">${p.detalles.map(d => `<div><h3>${d.t[idioma]}</h3><p>${d.d[idioma]}</p></div>`).join("")}</div>${pie(e.detalles)}</section>`;
  // Contraportada
  html += `<section class="d-pag d-contra"><div class="d-banda">
    ${ciego ? `<h1>${p.tituloDossier[idioma]}</h1><i></i><p>${sub}</p>` : `<div class="d-marca grande">${marcaHTML()}</div><i></i><p>${contacto}</p><p>Ibiza &nbsp;·&nbsp; Madrid &nbsp;·&nbsp; Spain</p>`}
  </div></section>`;
  return html;
}
