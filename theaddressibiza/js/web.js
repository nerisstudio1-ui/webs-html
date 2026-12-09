/* ============================================================
   THE ADDRESS IBIZA — código común de la web
   CONFIG: datos que hay que completar antes de publicar.
   ============================================================ */
const CONFIG = {
  marca: "b",                 // Propuesta de identidad: "a" Signature · "b" Private Office · "c" Piedra & Mar  (prueba con ?marca=a)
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

  // Colores de la marca elegida
  if (window.OPCIONES && OPCIONES[marca]) {
    const r = document.documentElement.style;
    r.setProperty("--oscuro", OPCIONES[marca].oscuro);
    r.setProperty("--claro", OPCIONES[marca].claro);
  }
  if (window.cargarEstilosLogo) cargarEstilosLogo();
})();

const PAGINAS = [
  ["propiedades.html", "Listings"],
  ["developers.html", "Developers"],
  ["proyectos.html", "Projects"],
  ["concierge.html", "Concierge"],
  ["index.html#equipo", "Equipo"],
  ["index.html#contacto", "Contacto"]
];

function logoMarca(tipo) { return window.crearLogo ? crearLogo(CONFIG.marca, tipo) : Object.assign(document.createElement("span"), { textContent: "THE ADDRESS IBIZA" }); }

function pintarCabecera() {
  const actual = location.pathname.split("/").pop() || "index.html";
  const cab = document.createElement("header");
  cab.className = "cabecera" + (document.body.dataset.cabecera === "foto" ? " sobre-foto" : "");
  cab.innerHTML = `
    <div class="contenedor">
      <a class="cab-logo" href="index.html" aria-label="The Address Ibiza, inicio"></a>
      <button class="boton-menu" type="button" aria-label="Abrir menú" aria-expanded="false"><span></span><span></span></button>
      <nav class="menu" aria-label="Principal">
        ${PAGINAS.map(([h, t]) => `<a href="${h}"${h === actual ? ' aria-current="page"' : ""}>${t}</a>`).join("")}
        <a href="#" class="acceso" data-miembros>${miembro() ? "Members ✓" : "Members"}</a>
      </nav>
    </div>`;
  cab.querySelector(".cab-logo").appendChild(logoMarca("horiz"));
  document.body.prepend(cab);

  const boton = cab.querySelector(".boton-menu"), menu = cab.querySelector(".menu");
  boton.addEventListener("click", () => {
    const abierto = menu.classList.toggle("abierto");
    cab.classList.toggle("menu-abierto", abierto);
    boton.setAttribute("aria-expanded", abierto);
  });
  menu.addEventListener("click", e => { if (e.target.closest("a")) { menu.classList.remove("abierto"); cab.classList.remove("menu-abierto"); } });

  const sobreFoto = document.body.dataset.cabecera === "foto";
  const alDesplazar = () => {
    const abajo = scrollY > 40;
    cab.classList.toggle("con-borde", abajo);
    if (sobreFoto) cab.classList.toggle("sobre-foto", !abajo);
  };
  addEventListener("scroll", alDesplazar, { passive: true }); alDesplazar();
}

function pintarPie() {
  const pie = document.createElement("footer");
  pie.className = "pie";
  const contacto = [
    CONFIG.email && `<li><a href="mailto:${CONFIG.email}">${CONFIG.email}</a></li>`,
    CONFIG.telefono && `<li><a href="tel:${CONFIG.telefono.replace(/\s/g, "")}">${CONFIG.telefono}</a></li>`,
    CONFIG.whatsapp && `<li><a href="https://wa.me/${CONFIG.whatsapp}">WhatsApp</a></li>`,
    `<li><a href="index.html#contacto">Formulario de contacto</a></li>`
  ].filter(Boolean).join("");
  pie.innerHTML = `
    <div class="contenedor">
      <div class="pie-rejilla">
        <div><div class="pie-logo"></div><p style="margin-top:22px; opacity:.7; font-size:14px; max-width:34ch;">Private Real Estate &amp; Investment Advisory. Ibiza · Madrid · Spain.</p></div>
        <div><h4>Áreas</h4><ul>${PAGINAS.slice(0, 4).map(([h, t]) => `<li><a href="${h}">${t}</a></li>`).join("")}<li><a href="#" data-miembros>Members</a></li></ul></div>
        <div><h4>Contacto</h4><ul>${contacto}</ul></div>
        <div><h4>Síguenos</h4><ul>
          ${CONFIG.instagram ? `<li><a href="https://instagram.com/${CONFIG.instagram}" rel="noopener">Instagram</a></li>` : ""}
          ${CONFIG.linkedin ? `<li><a href="${CONFIG.linkedin}" rel="noopener">LinkedIn</a></li>` : ""}
        </ul></div>
      </div>
      <div class="pie-legal"><span>© ${new Date().getFullYear()} The Address Ibiza</span><span>Ibiza · Madrid · Spain</span></div>
    </div>`;
  pie.querySelector(".pie-logo").appendChild(logoMarca("apilado"));
  document.body.appendChild(pie);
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

function pintarVentanaMiembros() {
  const velo = document.createElement("div");
  velo.className = "velo"; velo.setAttribute("role", "dialog"); velo.setAttribute("aria-modal", "true"); velo.setAttribute("aria-labelledby", "titulo-miembros");
  velo.innerHTML = `
    <div class="ventana">
      <button class="cerrar" type="button" aria-label="Cerrar">×</button>
      <p class="etiqueta">The Address · Members</p>
      <h2 class="titulo" id="titulo-miembros">Acceso privado</h2>
      <p class="entradilla">Regístrate para ver precios, propiedades off-market, proyectos en desarrollo y descargar los dossiers completos.</p>
      <div class="pestanas" role="tablist">
        <button type="button" role="tab" aria-selected="true" data-pestana="registro">Registro</button>
        <button type="button" role="tab" aria-selected="false" data-pestana="acceso">Ya soy miembro</button>
      </div>
      <form class="form" data-form="registro">
        <div><label for="m-nombre">Nombre</label><input id="m-nombre" name="nombre" required autocomplete="given-name"></div>
        <div><label for="m-apellidos">Apellidos</label><input id="m-apellidos" name="apellidos" required autocomplete="family-name"></div>
        <div><label for="m-email">Correo</label><input id="m-email" name="email" type="email" required autocomplete="email"></div>
        <div><label for="m-tel">Teléfono</label><input id="m-tel" name="telefono" type="tel" autocomplete="tel"></div>
        <div><label for="m-perfil">Perfil</label>
          <select id="m-perfil" name="perfil" required>
            <option value="">Selecciona…</option>
            <option>Comprador privado</option><option>Inversor</option><option>Family office</option>
            <option>Promotor / constructor</option><option>Propietario que vende o alquila</option>
            <option>Agente / colaborador</option><option>Arquitecto / despacho profesional</option>
          </select></div>
        <div><label for="m-interes">Interés</label>
          <select id="m-interes" name="interes">
            <option>Compra</option><option>Alquiler</option><option>Inversión</option><option>Financiación de proyectos</option><option>Concierge</option>
          </select></div>
        <label class="casilla ancho"><input type="checkbox" required name="privacidad"> Acepto que The Address Ibiza trate mis datos para atender mi solicitud y enviarme información de propiedades y servicios. Puedo darme de baja en cualquier momento.</label>
        <div class="ancho"><button class="boton" type="submit">Solicitar acceso</button></div>
        <p class="aviso ancho" aria-live="polite"></p>
      </form>
      <form class="form" data-form="acceso" hidden>
        <div class="ancho"><label for="a-email">Correo con el que te registraste</label><input id="a-email" name="email" type="email" required autocomplete="email"></div>
        <div class="ancho"><button class="boton" type="submit">Entrar</button></div>
        <p class="aviso ancho" aria-live="polite"></p>
      </form>
    </div>`;
  document.body.appendChild(velo);

  const cerrar = () => { velo.classList.remove("abierto"); document.body.style.overflow = ""; };
  velo.querySelector(".cerrar").addEventListener("click", cerrar);
  velo.addEventListener("click", e => { if (e.target === velo) cerrar(); });
  addEventListener("keydown", e => { if (e.key === "Escape") cerrar(); });
  velo.querySelectorAll("[data-pestana]").forEach(b => b.addEventListener("click", () => {
    velo.querySelectorAll("[data-pestana]").forEach(x => x.setAttribute("aria-selected", x === b));
    velo.querySelectorAll("[data-form]").forEach(f => f.hidden = f.dataset.form !== b.dataset.pestana);
  }));

  velo.querySelector('[data-form="registro"]').addEventListener("submit", async e => {
    e.preventDefault();
    const f = e.target, datos = Object.fromEntries(new FormData(f));
    f.querySelector(".aviso").textContent = "Enviando…";
    await enviarDatos("registro", datos);
    localStorage.setItem("tai-miembro", JSON.stringify({ nombre: datos.nombre, email: datos.email, perfil: datos.perfil }));
    f.querySelector(".aviso").textContent = "Gracias, " + datos.nombre + ". Ya tienes acceso a la zona privada.";
    setTimeout(() => { cerrar(); location.reload(); }, 1200);
  });
  velo.querySelector('[data-form="acceso"]').addEventListener("submit", async e => {
    e.preventDefault();
    const email = new FormData(e.target).get("email");
    // Prototipo: sin servidor, el acceso se recuerda en este navegador. Con el CRM conectado se validará el correo.
    localStorage.setItem("tai-miembro", JSON.stringify({ email }));
    await enviarDatos("acceso", { email });
    e.target.querySelector(".aviso").textContent = "Bienvenido de nuevo.";
    setTimeout(() => { cerrar(); location.reload(); }, 800);
  });

  document.addEventListener("click", e => {
    const a = e.target.closest("[data-miembros]");
    if (!a) return;
    e.preventDefault();
    if (miembro() && a.classList.contains("acceso")) {
      if (confirm("Has iniciado sesión como miembro. ¿Quieres cerrar la sesión?")) { localStorage.removeItem("tai-miembro"); location.reload(); }
      return;
    }
    velo.classList.add("abierto"); document.body.style.overflow = "hidden";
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
    aviso.textContent = ok ? "Gracias. Te responderemos personalmente en menos de 24 horas." : "No se ha podido enviar. Escríbenos directamente por correo.";
    if (ok) f.reset();
  });
}

/* ---------- Aparición suave al desplazar ---------- */
function activarAparicion() {
  const els = document.querySelectorAll(".aparece");
  if (!("IntersectionObserver" in window)) { els.forEach(el => el.classList.add("visible")); return; }
  const io = new IntersectionObserver(es => es.forEach(en => { if (en.isIntersecting) { en.target.classList.add("visible"); io.unobserve(en.target); } }), { rootMargin: "0px 0px -8% 0px" });
  els.forEach(el => io.observe(el));
}

document.addEventListener("DOMContentLoaded", () => {
  if (document.body.dataset.sinMarco === undefined) { pintarCabecera(); pintarPie(); pintarVentanaMiembros(); }
  activarContacto();
  activarAparicion();
});
