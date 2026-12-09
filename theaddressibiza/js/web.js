/* ============================================================
   THE ADDRESS IBIZA — código común de la web
   CONFIG: datos que hay que completar antes de publicar.
   ============================================================ */
const CONFIG = {
  marca: "a",                 // Identidad: "a" Signature (su logo) · "b" Private Office · "c" Piedra & Mar  (prueba con ?marca=b)
  email: "",                  // Correo de contacto, p. ej. "info@theaddressibiza.com"  (PENDIENTE)
  telefono: "",               // p. ej. "+34 600 000 000"  (PENDIENTE)
  whatsapp: "",               // solo números con prefijo, p. ej. "34600000000"  (PENDIENTE)
  instagram: "theaddressibiza",
  linkedin: "",
  // Dirección que recibe los formularios (registro de miembros y contacto). Puede ser Formspree, Web3Forms,
  // un formulario de HubSpot, un script PHP en IONOS… Mientras esté vacía, los datos se guardan solo en el navegador.
  formularios: ""
};

(function () {
  const q = new URLSearchParams(location.search);
  const marcaParam = q.get("marca");
  if (["a", "b", "c"].includes(marcaParam)) { try { localStorage.setItem("tai-marca", marcaParam); } catch (e) {} }
  let marca = CONFIG.marca;
  try { marca = localStorage.getItem("tai-marca") || marca; } catch (e) {}
  CONFIG.marca = marca;
  if (window.cargarEstilosLogo) cargarEstilosLogo();
  const f = document.createElement("link");
  f.rel = "stylesheet";
  f.href = "https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&family=Jost:wght@300;400;500&family=Herr+Von+Muellerhoff&display=swap";
  document.head.appendChild(f);
})();

/* [archivo, nombre, número en guion, foto del menú] */
const PAGINAS = [
  ["index.html", "Inicio", "i", "assets/portada.jpg"],
  ["propiedades.html", "Listings", "ii", "assets/propiedades/talamanca/01.jpg"],
  ["developers.html", "Developers", "iii", "assets/fotos/planos.jpg"],
  ["proyectos.html", "Projects", "iv", "assets/fotos/proyecto-aereo.jpg"],
  ["private-office.html", "Private Office", "v", "assets/fotos/salon-historico.jpg"],
  ["concierge.html", "Concierge", "vi", "assets/fotos/puerto-barcos.jpg"],
  ["members.html", "Members", "vii", "assets/fotos/resort-noche.jpg"],
  ["nosotros.html", "The Firm", "viii", "assets/fotos/interior-mar.jpg"],
  ["journal.html", "Journal", "ix", "assets/fotos/restaurante.jpg"],
  ["contacto.html", "Contacto", "x", "assets/salon-terraza.jpg"]
];

function logoMarca(tipo) { return window.crearLogo ? crearLogo(CONFIG.marca, tipo) : Object.assign(document.createElement("span"), { textContent: "THE ADDRESS IBIZA" }); }
const paginaActual = () => location.pathname.split("/").pop() || "index.html";
const limitar = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
const suavizar = t => 1 - Math.pow(1 - t, 3);
const esMovil = () => matchMedia("(max-width: 900px)").matches;
let lenis = null;
/* Bloquea el scroll de la página (menú, ventana de miembros) */
function bloquear(si) { document.body.style.overflow = si ? "hidden" : ""; if (lenis) si ? lenis.stop() : lenis.start(); }

/* Desplazamiento suave con inercia (Lenis), solo con ratón o trackpad */
function activarSuave() {
  if (matchMedia("(prefers-reduced-motion: reduce)").matches || matchMedia("(pointer: coarse)").matches) return;
  const s = document.createElement("script");
  s.src = "js/lenis.min.js";
  s.onload = () => {
    if (!window.Lenis) return;
    document.documentElement.style.scrollBehavior = "auto";
    lenis = new Lenis({ lerp: .085, wheelMultiplier: .95, anchors: { offset: -60 } });
    const bucle = t => { lenis.raf(t); requestAnimationFrame(bucle); };
    requestAnimationFrame(bucle);
  };
  document.head.appendChild(s);
}

/* ---------- Cabecera y menú a pantalla completa ---------- */
function pintarCabecera() {
  const cab = document.createElement("header");
  cab.className = "cabecera";
  cab.innerHTML = `
    <div class="contenedor">
      <button class="cab-menu" type="button" aria-label="Abrir menú" aria-expanded="false"><i></i><b>Menú</b></button>
      <a class="cab-logo" href="index.html" aria-label="The Address Ibiza, inicio"></a>
      <div class="cab-derecha">
        <a href="#" class="solo-escritorio" data-miembros data-sesion>${miembro() ? "Members ✓" : "Members"}</a>
        <a href="contacto.html" class="marco-btn"><span>Contactar</span></a>
      </div>
    </div>`;
  cab.querySelector(".cab-logo").appendChild(logoMarca("horiz"));
  document.body.prepend(cab);

  const menu = document.createElement("nav");
  menu.className = "menu-total"; menu.setAttribute("aria-label", "Principal"); menu.setAttribute("aria-hidden", "true");
  menu.innerHTML = `
    <button class="cerrar-menu" type="button"><span style="font-size:22px;line-height:1">×</span> Cerrar</button>
    <div class="izq">
      <ol>${PAGINAS.map(([h, t, n], i) => `<li><a href="${h}" data-i="${i}" style="transition-delay:${.05 + i * .04}s"${h === paginaActual() ? ' aria-current="page"' : ""}><em>${n}</em>${t}</a></li>`).join("")}</ol>
      <div class="pie-menu">
        <div><b>Oficinas</b>Ibiza · Madrid · Spain</div>
        <div><b>Contacto</b>${CONFIG.email ? `<a href="mailto:${CONFIG.email}">${CONFIG.email}</a>` : `<a href="contacto.html">Escríbanos</a>`}</div>
        <div><b>Síganos</b><a href="https://instagram.com/${CONFIG.instagram}" rel="noopener">Instagram</a></div>
      </div>
    </div>
    <div class="der">${PAGINAS.map(([, , , f], i) => `<img src="${f}" alt="" loading="lazy" data-i="${i}">`).join("")}</div>`;
  document.body.appendChild(menu);

  const boton = cab.querySelector(".cab-menu");
  const fotos = menu.querySelectorAll(".der img");
  const verFoto = i => fotos.forEach(f => f.classList.toggle("activa", f.dataset.i == i));
  const abrir = si => {
    menu.classList.toggle("abierto", si); menu.setAttribute("aria-hidden", !si);
    boton.setAttribute("aria-expanded", si); bloquear(si);
    if (si) verFoto(Math.max(0, PAGINAS.findIndex(p => p[0] === paginaActual())));
  };
  boton.addEventListener("click", () => abrir(true));
  menu.querySelector(".cerrar-menu").addEventListener("click", () => abrir(false));
  menu.querySelectorAll("li a").forEach(a => a.addEventListener("mouseenter", () => verFoto(a.dataset.i)));
  addEventListener("keydown", e => { if (e.key === "Escape") abrir(false); });

  // Color de la cabecera según lo que tenga debajo; se oculta al bajar y aparece al subir.
  let ultimo = scrollY;
  const tono = () => {
    const hits = document.elementsFromPoint(innerWidth / 2, 20);
    for (const h of hits) {
      if (h.closest(".cabecera, .menu-total, .carga")) continue;
      let el = h;
      while (el && el !== document.documentElement) {
        if (el.dataset && el.dataset.tono) return el.dataset.tono === "claro";
        if (el.tagName === "IMG" || el.tagName === "VIDEO") return false;
        const c = getComputedStyle(el).backgroundColor.match(/[\d.]+/g);
        if (c && (c[3] === undefined || +c[3] > .5)) return (c[0] * .3 + c[1] * .59 + c[2] * .11) > 140;
        el = el.parentElement;
      }
      return true;
    }
    return true;
  };
  // El color se calcula como mucho cada 120 ms (y al parar), no en cada fotograma.
  let ultTono = 0, finTono = 0;
  const calcTono = () => { ultTono = performance.now(); cab.classList.toggle("sobre-claro", tono()); };
  const alDesplazar = () => {
    const y = scrollY;
    if (performance.now() - ultTono > 120) calcTono();
    clearTimeout(finTono); finTono = setTimeout(calcTono, 140);
    cab.classList.toggle("oculta", y > ultimo && y > innerHeight * .9 && !menu.classList.contains("abierto"));
    ultimo = y;
  };
  let pendCab = false;
  addEventListener("scroll", () => { if (!pendCab) { pendCab = true; requestAnimationFrame(() => { pendCab = false; alDesplazar(); }); } }, { passive: true });
  addEventListener("load", alDesplazar); alDesplazar();
}

/* ---------- Pie ---------- */
function pintarPie() {
  const pie = document.createElement("footer");
  pie.className = "pie";
  const contacto = [
    CONFIG.email && `<li><a href="mailto:${CONFIG.email}">${CONFIG.email}</a></li>`,
    CONFIG.telefono && `<li><a href="tel:${CONFIG.telefono.replace(/\s/g, "")}">${CONFIG.telefono}</a></li>`,
    CONFIG.whatsapp && `<li><a href="https://wa.me/${CONFIG.whatsapp}">WhatsApp</a></li>`,
    `<li><a href="contacto.html">Formulario</a></li>`,
    CONFIG.instagram && `<li><a href="https://instagram.com/${CONFIG.instagram}" rel="noopener">Instagram</a></li>`,
    CONFIG.linkedin && `<li><a href="${CONFIG.linkedin}" rel="noopener">LinkedIn</a></li>`
  ].filter(Boolean).join("");
  pie.innerHTML = `
    <div class="contenedor">
      <div class="pie-rejilla">
        <div>
          <h2>Empiece una <span class="guion">conversación</span></h2>
          <p style="color:var(--gris-claro);font-size:14px;max-width:36ch;margin:24px 0 30px">Cada encargo empieza con una conversación tranquila y confidencial. Cuéntenos qué busca y le responderemos personalmente.</p>
          <a class="boton" href="contacto.html">Contactar</a>
        </div>
        <div><h4>Explorar</h4><ul>${PAGINAS.slice(1, 6).map(([h, t]) => `<li><a href="${h}">${t}</a></li>`).join("")}</ul></div>
        <div><h4>La firma</h4><ul>${PAGINAS.slice(6).map(([h, t]) => `<li><a href="${h}">${t}</a></li>`).join("")}</ul></div>
        <div class="datos-pie"><h4>Contacto</h4><ul>${contacto}</ul><p style="margin-top:18px">Ibiza · Madrid · Spain</p></div>
      </div>
      <p class="gigante" aria-hidden="true">The Address</p>
      <div class="pie-legal"><span>© ${new Date().getFullYear()} The Address Ibiza · Private Real Estate &amp; Investment Advisory</span><span><a href="contacto.html#privacidad">Privacidad</a> &nbsp;·&nbsp; <a href="contacto.html#aviso">Aviso legal</a></span></div>
    </div>`;
  document.body.appendChild(pie);
}

/* ---------- Pantalla de carga (solo la primera vez por sesión) ---------- */
function pantallaCarga() {
  if (document.body.dataset.carga === undefined) return;
  try { if (sessionStorage.getItem("tai-cargado")) return; sessionStorage.setItem("tai-cargado", "1"); } catch (e) {}
  const c = document.createElement("div");
  c.className = "carga"; c.appendChild(logoMarca("apilado"));
  document.body.appendChild(c);
  requestAnimationFrame(() => requestAnimationFrame(() => c.classList.add("ver")));
  const fuera = () => { c.classList.add("fuera"); setTimeout(() => c.remove(), 1500); };
  const t0 = Date.now();
  addEventListener("load", () => setTimeout(fuera, Math.max(0, 1500 - (Date.now() - t0))));
  setTimeout(fuera, 4000);
}

/* ---------- Miembros (registro y acceso) ---------- */
function miembro() { try { return JSON.parse(localStorage.getItem("tai-miembro") || "null"); } catch (e) { return null; } }

async function enviarDatos(tipo, datos) {
  const registro = { tipo, fecha: new Date().toISOString(), pagina: location.href, ...datos };
  try { const l = JSON.parse(localStorage.getItem("tai-envios") || "[]"); l.push(registro); localStorage.setItem("tai-envios", JSON.stringify(l)); } catch (e) {}
  if (!CONFIG.formularios) return true;
  try {
    const r = await fetch(CONFIG.formularios, { method: "POST", headers: { "Content-Type": "application/json", Accept: "application/json" }, body: JSON.stringify(registro) });
    return r.ok;
  } catch (e) { return false; }
}

const CAMPOS_REGISTRO = `
  <div><label for="m-nombre">Nombre</label><input id="m-nombre" name="nombre" required autocomplete="given-name"></div>
  <div><label for="m-apellidos">Apellidos</label><input id="m-apellidos" name="apellidos" required autocomplete="family-name"></div>
  <div><label for="m-email">Correo</label><input id="m-email" name="email" type="email" required autocomplete="email"></div>
  <div><label for="m-tel">Teléfono</label><input id="m-tel" name="telefono" type="tel" autocomplete="tel"></div>
  <div><label for="m-perfil">Perfil</label>
    <select id="m-perfil" name="perfil" required>
      <option value="">Seleccione…</option>
      <option>Comprador privado</option><option>Inversor</option><option>Family office</option>
      <option>Promotor / constructor</option><option>Propietario que vende o alquila</option>
      <option>Agente / colaborador</option><option>Arquitecto / despacho profesional</option>
    </select></div>
  <div><label for="m-interes">Interés</label>
    <select id="m-interes" name="interes">
      <option>Compra</option><option>Alquiler</option><option>Inversión</option><option>Financiación de proyectos</option><option>Concierge</option>
    </select></div>
  <label class="casilla ancho"><input type="checkbox" required name="privacidad"> Acepto que The Address Ibiza trate mis datos para atender mi solicitud y enviarme información de propiedades y servicios. Puedo darme de baja en cualquier momento.</label>`;

function activarRegistro(f, alTerminar) {
  f.addEventListener("submit", async e => {
    e.preventDefault();
    const datos = Object.fromEntries(new FormData(f));
    f.querySelector(".aviso").textContent = "Enviando…";
    await enviarDatos("registro", datos);
    try { localStorage.setItem("tai-miembro", JSON.stringify({ nombre: datos.nombre, email: datos.email, perfil: datos.perfil })); } catch (er) {}
    f.querySelector(".aviso").textContent = "Gracias, " + datos.nombre + ". Ya tiene acceso a la zona privada.";
    setTimeout(alTerminar || (() => location.reload()), 1200);
  });
}

function pintarVentanaMiembros() {
  const velo = document.createElement("div");
  velo.className = "velo"; velo.setAttribute("role", "dialog"); velo.setAttribute("aria-modal", "true"); velo.setAttribute("aria-labelledby", "titulo-miembros");
  velo.innerHTML = `
    <div class="ventana">
      <div class="lado-foto"><img src="assets/fotos/resort-noche.jpg" alt=""><div>
        <p class="guion" style="font-size:46px;color:var(--crema)">Members</p>
        <ul><li>Precios y dossiers completos</li><li>Propiedades off-market</li><li>Proyectos en desarrollo</li><li>Fichas ciegas para compartir</li></ul></div></div>
      <div class="cuerpo">
        <button class="cerrar" type="button" aria-label="Cerrar">×</button>
        <p class="etiqueta" style="color:var(--bronce)">The Address · Members</p>
        <h2 class="titulo" id="titulo-miembros">Acceso privado</h2>
        <p class="entradilla" style="font-size:14.5px">Regístrese para ver precios, propiedades off-market, proyectos en desarrollo y descargar los dossiers completos.</p>
        <div class="pestanas" role="tablist">
          <button type="button" role="tab" aria-selected="true" data-pestana="registro">Registro</button>
          <button type="button" role="tab" aria-selected="false" data-pestana="acceso">Ya soy miembro</button>
        </div>
        <form class="form" data-form="registro">${CAMPOS_REGISTRO}
          <div class="ancho"><button class="boton tinta" type="submit">Solicitar acceso</button></div>
          <p class="aviso ancho" aria-live="polite"></p>
        </form>
        <form class="form" data-form="acceso" hidden>
          <div class="ancho"><label for="a-email">Correo con el que se registró</label><input id="a-email" name="email" type="email" required autocomplete="email"></div>
          <div class="ancho"><button class="boton tinta" type="submit">Entrar</button></div>
          <p class="aviso ancho" aria-live="polite"></p>
        </form>
      </div>
    </div>`;
  document.body.appendChild(velo);

  const cerrar = () => { velo.classList.remove("abierto"); bloquear(false); };
  velo.querySelector(".cerrar").addEventListener("click", cerrar);
  velo.addEventListener("click", e => { if (e.target === velo) cerrar(); });
  addEventListener("keydown", e => { if (e.key === "Escape") cerrar(); });
  velo.querySelectorAll("[data-pestana]").forEach(b => b.addEventListener("click", () => {
    velo.querySelectorAll("[data-pestana]").forEach(x => x.setAttribute("aria-selected", x === b));
    velo.querySelectorAll("[data-form]").forEach(f => f.hidden = f.dataset.form !== b.dataset.pestana);
  }));
  activarRegistro(velo.querySelector('[data-form="registro"]'), () => { cerrar(); location.reload(); });
  velo.querySelector('[data-form="acceso"]').addEventListener("submit", async e => {
    e.preventDefault();
    const email = new FormData(e.target).get("email");
    // Prototipo: sin servidor, el acceso se recuerda en este navegador. Con el CRM conectado se validará el correo.
    try { localStorage.setItem("tai-miembro", JSON.stringify({ email })); } catch (er) {}
    await enviarDatos("acceso", { email });
    e.target.querySelector(".aviso").textContent = "Bienvenido de nuevo.";
    setTimeout(() => { cerrar(); location.reload(); }, 800);
  });

  document.addEventListener("click", e => {
    const a = e.target.closest("[data-miembros]");
    if (!a) return;
    e.preventDefault();
    if (miembro() && a.hasAttribute("data-sesion")) {
      if (confirm("Ha iniciado sesión como miembro. ¿Quiere cerrar la sesión?")) { localStorage.removeItem("tai-miembro"); location.reload(); }
      return;
    }
    if (miembro()) { location.href = "members.html"; return; }
    document.querySelector(".menu-total.abierto .cerrar-menu")?.click();
    velo.classList.add("abierto"); bloquear(true);
    velo.querySelector("input").focus();
  });
}

/* ---------- Formulario de contacto ---------- */
function activarContacto() {
  const f = document.querySelector('[data-form="contacto"]');
  if (!f) return;
  const asunto = new URLSearchParams(location.search).get("asunto");
  if (asunto && f.asunto) { const o = [...f.asunto.options].find(o => o.value === asunto); if (o) o.selected = true; }
  f.addEventListener("submit", async e => {
    e.preventDefault();
    const datos = Object.fromEntries(new FormData(f)), aviso = f.querySelector(".aviso");
    aviso.textContent = "Enviando…";
    const ok = await enviarDatos("contacto", datos);
    if (!CONFIG.formularios && CONFIG.email) {
      location.href = `mailto:${CONFIG.email}?subject=${encodeURIComponent("Consulta web — " + (datos.asunto || ""))}&body=${encodeURIComponent(`${datos.mensaje}\n\n${datos.nombre}\n${datos.email}\n${datos.telefono || ""}`)}`;
    }
    aviso.textContent = ok ? "Gracias. Le responderemos personalmente en menos de 24 horas." : "No se ha podido enviar. Escríbanos directamente por correo.";
    if (ok) f.reset();
  });
  const fm = document.querySelector('[data-form="registro-pagina"]');
  if (fm) { fm.insertAdjacentHTML("afterbegin", CAMPOS_REGISTRO); }
}

/* ---------- Aparición suave y contadores ---------- */
function activarAparicion() {
  const els = document.querySelectorAll(".aparece, .linea-revela, [data-cuenta]");
  const ver = el => {
    el.classList.add("visible");
    if (el.dataset.cuenta) {
      const fin = +el.dataset.cuenta, t0 = performance.now();
      const paso = t => { const k = limitar((t - t0) / 1600); el.textContent = Math.round(fin * suavizar(k)); if (k < 1) requestAnimationFrame(paso); };
      requestAnimationFrame(paso);
    }
  };
  if (!("IntersectionObserver" in window)) { els.forEach(ver); return; }
  const io = new IntersectionObserver(es => es.forEach(en => { if (en.isIntersecting) { ver(en.target); io.unobserve(en.target); } }), { rootMargin: "0px 0px -8% 0px" });
  els.forEach(el => io.observe(el));
}

/* ---------- Portada: diapositivas ---------- */
function activarPortada() {
  document.querySelectorAll(".portada").forEach(p => {
    const d = p.querySelectorAll(".diapo"), n = p.querySelector(".cuenta-diapos");
    if (d.length < 2) { d[0]?.classList.add("activa"); return; }
    let i = 0;
    const mostrar = () => { d.forEach((x, j) => x.classList.toggle("activa", j === i)); if (n) n.textContent = `0${i + 1} — 0${d.length}`; };
    mostrar();
    setInterval(() => { i = (i + 1) % d.length; mostrar(); }, 6500);
  });
}

/* ---------- Escenas que dependen del scroll ---------- */
const ESCENAS = {
  manifiesto(p, el) {
    const s = el._palabras || (el._palabras = el.querySelectorAll(".frase span"));
    const n = Math.floor(limitar(p * 1.3) * s.length);
    s.forEach((w, i) => w.classList.toggle("on", i < n));
  },
  cartas(p, el) {
    const cartas = el.querySelectorAll(".carta");
    if (esMovil()) return;
    const mazo = el.querySelector(".mazo"), w = cartas[0].offsetWidth, mitad = (cartas.length - 1) / 2;
    const paso = Math.min(w + 22, (mazo.offsetWidth - w) / (cartas.length - 1));
    const t = suavizar(limitar(p / .32));
    cartas.forEach((c, i) => {
      const k = i - mitad;
      c.style.transform = `translateX(calc(-50% + ${k * paso * t}px)) translateY(${(1 - t) * Math.abs(k) * 14}px) rotate(${(1 - t) * k * 6}deg)`;
      c.style.zIndex = 10 - Math.abs(Math.round(k));
      c.classList.toggle("girada", p > .38 + i * .1);
    });
  },
  arco(p, el) {
    if (esMovil()) return;
    const v = el.querySelector(".ventana-arco"), t = suavizar(limitar(p / .72));
    const W = innerWidth, H = innerHeight;
    const w0 = Math.min(360, W * .3), h0 = H * .64, top0 = H * .3;
    const w = w0 + (W - w0) * t, h = h0 + (H - h0) * t, top = top0 * (1 - t);
    const lado = (W - w) / 2, abajo = H - top - h, r = (w / 2) * (1 - t);
    v.style.clipPath = `inset(${top.toFixed(1)}px ${lado.toFixed(1)}px ${abajo.toFixed(1)}px ${lado.toFixed(1)}px round ${r.toFixed(1)}px ${r.toFixed(1)}px 0 0)`;
    v.firstElementChild.style.transform = `scale(${(1.18 - .18 * t).toFixed(4)})`;
    const tit = el.querySelector(".titulo-arco"); if (tit) tit.style.opacity = 1 - limitar(p * 3);
    el.classList.toggle("final", p > .74);
  },
  dia(p, el) {
    const m = el.querySelectorAll(".momento"), n = m.length;
    if (esMovil()) { m.forEach(x => x.classList.add("activo")); return; }
    const i = Math.min(n - 1, Math.floor(p * n));
    m.forEach((x, j) => x.classList.toggle("activo", j === i));
    el.querySelector(".fijo").dataset.tono = m[i].dataset.tono || "";
    const r = el.querySelector(".reloj"); if (!r) return;
    const t = limitar(p), W = r.offsetWidth, H = r.offsetHeight;
    const x = t * W, y = (1 - t) * (1 - t) * H + 2 * (1 - t) * t * (-H * 0.9) + t * t * H;
    r.querySelector(".sol").style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0) translate(-50%, -50%)`;
    r.querySelector(".recorrido").style.strokeDashoffset = 1 - t;
    r.querySelectorAll(".horas span").forEach((s, j) => s.classList.toggle("on", j === i));
  },
  lista(p, el) {
    // Lista que se ilumina elemento a elemento (privilegios, compromisos…)
    const items = el.querySelectorAll("[data-paso]"), n = Math.max(...[...items].map(x => +x.dataset.paso)) + 1;
    const i = Math.min(n - 1, Math.floor(limitar(p) * n));
    if (esMovil()) return;
    items.forEach(x => x.classList.toggle("on", +x.dataset.paso === i));
    const d = el.querySelector(".desc"), li = el.querySelector(`li[data-paso="${i}"]`);
    if (d && li) d.textContent = li.dataset.desc || "";
  }
};

function activarEscenas() {
  const escenas = [...document.querySelectorAll("[data-escena]")];
  escenas.forEach(el => {
    el.querySelectorAll(".frase").forEach(f => { f.innerHTML = f.textContent.trim().split(/\s+/).map(w => `<span>${w}</span>`).join(" "); });
  });
  const paralajes = [...document.querySelectorAll("[data-paralaje]")];
  const actualizar = () => {
    const vh = innerHeight;
    escenas.forEach(el => {
      const r = el.getBoundingClientRect();
      if (r.bottom < -vh || r.top > vh * 2) return;
      const p = limitar(-r.top / Math.max(1, r.height - vh));
      el.style.setProperty("--p", p.toFixed(4));
      ESCENAS[el.dataset.escena]?.(p, el);
    });
    if (!esMovil()) paralajes.forEach(el => {
      const r = el.getBoundingClientRect();
      if (r.bottom < -200 || r.top > vh + 200) return;
      const centro = (r.top + r.height / 2 - vh / 2) / vh;
      el.style.transform = `translate3d(0, ${(-centro * parseFloat(el.dataset.paralaje) * 100).toFixed(2)}px, 0)`;
    });
  };
  let pend = false;
  const pedir = () => { if (!pend) { pend = true; requestAnimationFrame(() => { pend = false; actualizar(); }); } };
  addEventListener("scroll", pedir, { passive: true });
  addEventListener("resize", pedir);
  actualizar();
}

/* ---------- Carruseles ---------- */
function activarCarruseles() {
  document.querySelectorAll("[data-carrusel]").forEach(c => {
    const pista = document.getElementById(c.dataset.carrusel);
    if (!pista) return;
    const mover = s => pista.scrollBy({ left: s * pista.firstElementChild.offsetWidth * 1.05, behavior: "smooth" });
    c.querySelector("[data-ant]")?.addEventListener("click", () => mover(-1));
    c.querySelector("[data-sig]")?.addEventListener("click", () => mover(1));
  });
}

document.addEventListener("DOMContentLoaded", () => {
  if (document.body.dataset.sinMarco === undefined) { pintarCabecera(); pintarPie(); pintarVentanaMiembros(); pantallaCarga(); }
  activarContacto();
  activarAparicion();
  activarPortada();
  activarEscenas();
  activarCarruseles();
  activarSuave();
});
