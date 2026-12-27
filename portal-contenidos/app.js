/* Portal de contenidos · interfaz. Los datos llegan de api.php (o de demo.js en la vista previa). */
{
const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
const esc = t => String(t ?? "").replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
const API = window.PORTAL_DEMO || {
  async pide(a, d = {}) {
    let r; try { r = await fetch("api.php", { method: "POST", headers: { "Content-Type": "application/json", "X-Portal": "1" }, body: JSON.stringify({ a, ...d }) }); }
    catch { throw Error("No hay conexión. Revisa tu internet y prueba otra vez."); }
    const j = await r.json().catch(() => ({ error: "Algo ha fallado. Prueba otra vez en un momento." }));
    if (!r.ok) { const e = Error(j.error || "No se ha podido completar."); e.codigo = r.status; throw e; } return j;
  },
  async sube(f, d, avance) {
    const T = 1.5 * 1024 * 1024, total = Math.max(1, Math.ceil(f.size / T)), subida = [...crypto.getRandomValues(new Uint8Array(12))].map(b => b.toString(16).padStart(2, "0")).join(""); let j;
    for (let i = 0; i < total; i++) {
      const b = new FormData(); Object.entries({ a: "trozo", subida, i, total, nombre: f.name, ...d }).forEach(([k, v]) => b.append(k, v)); b.append("trozo", f.slice(i * T, (i + 1) * T), "t");
      const r = await fetch("api.php", { method: "POST", headers: { "X-Portal": "1" }, body: b }); j = await r.json().catch(() => ({})); if (!r.ok) throw Error(j.error || "No se ha podido subir."); avance((i + 1) / total);
    } return j;
  },
  url: (r, o = "") => "api.php?m=" + encodeURIComponent(r) + (o === "mini" ? "&mini" : o ? "&bajar=" + encodeURIComponent(o) : "")
};
const EST = { borrador: "Borrador", plan: "En el plan", revision: "Por aprobar", cambios: "Cambios pedidos", aprobado: "Aprobada", programado: "Programada", publicado: "Publicada" };
const FOR = { post: "Post", carrusel: "Carrusel", reel: "Reel", story: "Story" };
const CARP = ["Propiedades", "Vídeos y rodajes", "Marca", "Otros"];
const MES = "enero febrero marzo abril mayo junio julio agosto septiembre octubre noviembre diciembre".split(" "), DIA = "domingo lunes martes miércoles jueves viernes sábado".split(" ");
let D = null, mes = null, filtro = "todo", idioma = "es", editando = null, carpeta = "Todo", foco = null;
const dt = f => { const [a, m, d] = f.split("-").map(Number); return new Date(a, m - 1, d); };
const iso = d => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
const larga = f => { const d = dt(f); return `${DIA[d.getDay()]} ${d.getDate()} de ${MES[d.getMonth()]}`; };
const limite = f => { const d = dt(f); d.setDate(d.getDate() - 2); return iso(d); };
const cuando = s => { const d = new Date(s * 1000); return `${d.getDate()} ${MES[d.getMonth()].slice(0, 3)}, ${String(d.getHours()).padStart(2, "0")}:${String(d.getMinutes()).padStart(2, "0")}`; };
const video = r => /\.(mp4|mov|webm)$/i.test(r), imagen = r => /\.(jpe?g|png|webp|gif)$/i.test(r);
const pend = p => p.estado === "revision" || p.estado === "cambios";
const graba = p => !!p.guion?.rodaje && !(p.medios || []).some(video);
const espera = p => D.rol === "estudio" ? p.estado === "cambios" : p.estado === "revision";
const delMes = () => D.piezas.filter(p => p.fecha.startsWith(mes));
const portada = p => (p.medios || []).find(imagen);
const mini = p => portada(p) ? `<img src="${esc(API.url(portada(p), "mini"))}" alt="" loading="lazy">` : `<span class="sinfoto">${esc(FOR[p.formato])}</span>`;
const chip = e => `<span class="est ${e}">${EST[e]}</span>`;
let av; const avisa = t => { const a = $("#aviso"); a.textContent = t; a.classList.add("ve"); clearTimeout(av); av = setTimeout(() => a.classList.remove("ve"), 4200); };
const haz = async (b, f) => { if (b) b.disabled = true; try { return await f(); } catch (e) { avisa(e.message); if (e.codigo === 401 && D) { D = null; entrada(); } else if (e.codigo === 409) await carga(); } finally { if (b) b.disabled = false; } };

/* ---------- Entrada ---------- */
function entrada() {
  $("#hoja").hidden = true; document.body.classList.remove("fija");
  $("#app").innerHTML = `<main class="entrada"><div class="lado"><img src="marca/logo-oscuro.svg" alt="The Address Ibiza" class="logo">
    <form id="fe"><h1>El Instagram de The Address Ibiza</h1><p class="ent">Aquí se ven y se aprueban todas las publicaciones.</p><label for="clave">Contraseña</label><input id="clave" type="password" autocomplete="current-password" required>
    <button class="b lleno">Entrar</button><p class="err" id="ee" role="alert"></p></form><p class="pie">Preparado por Neris Studio</p></div><video class="ph" src="marca/plan-1.mp4" poster="marca/portada.jpg" autoplay muted loop playsinline></video></main>`;
  $("#fe").onsubmit = async e => { e.preventDefault(); const b = $("#fe button"); b.disabled = true; $("#ee").textContent = "";
    try { await API.pide("entrar", { clave: $("#clave").value }); await carga(); vigila(); } catch (x) { $("#ee").textContent = x.message; b.disabled = false; } };
}
async function carga() {
  D = await API.pide("datos");
  if (!mes) { const h = iso(new Date()).slice(0, 7), ms = [...new Set(D.piezas.map(p => p.fecha.slice(0, 7)))].sort(); mes = ms.find(m => m >= h) || ms.at(-1) || h; }
  pinta();
}

/* ---------- Marco ---------- */
// Mientras no haya contenido enviado, la clienta ve el plan, el apartado de aprobar (vacío y explicado) y los archivos.
const hayPlan = () => delMes().some(p => p.estado !== "borrador"), hayContenido = () => D.rol === "estudio" || D.piezas.some(p => !["plan", "borrador"].includes(p.estado));
const VIS = () => [...(hayPlan() ? [["plan", "Plan"]] : []), ["inicio", D.rol === "estudio" ? "Inicio" : "Aprobar"], ...(hayContenido() ? [["calendario", "Calendario"], ["perfil", "Instagram"]] : []), ["material", "Archivos"], ...(D.rol === "estudio" ? [["ajustes", "Ajustes"]] : [])];
function pinta() {
  if (!D) return; const h = location.hash.slice(1) || defecto();
  if (h.startsWith("p-")) { if (!$("#app main.v")) vista(defecto()); return hoja(D.piezas.find(p => p.id === h.slice(2)) || (h === "p-nueva" && D.rol === "estudio" ? { id: "", formato: "post", fecha: mes + "-01", hora: "19:00", medios: [], estado: "borrador" } : null)); }
  cierraHoja(); vista(VIS().some(v => v[0] === h) ? h : defecto());
}
const defecto = () => D.rol === "estudio" ? "inicio" : hayPlan() && !D.piezas.some(espera) ? "plan" : "inicio";
let actual = "inicio";
function vista(v) {
  actual = v; const y = $("#app").dataset.v === v ? scrollY : 0;
  $("#app").innerHTML = `<header class="cab"><a href="#${defecto()}" class="lg"><img src="marca/logo-oscuro.svg" alt="The Address Ibiza"></a><nav>${VIS().map(([k, t]) => `<a href="#${k}" ${k === v ? 'aria-current="page"' : ""}>${t}</a>`).join("")}</nav><button id="salir" class="enl" ${window.SOLO_PLAN ? "hidden" : ""}>Salir</button></header>
    <main class="v v-${v}">${({ plan: () => PLAN.html(ctx()), inicio, calendario, perfil, material, ajustes })[v]()}</main>`;
  $("#app").dataset.v = v; scrollTo(0, y);
  $("#salir").onclick = e => haz(e.target, async () => { await API.pide("salir"); D = null; location.hash = ""; entrada(); });
  $$("[data-mes]").forEach(b => b.onclick = () => { const d = dt(mes + "-01"); d.setMonth(d.getMonth() + +b.dataset.mes); mes = iso(d).slice(0, 7); vista(v); });
  $$("[data-f]").forEach(b => b.onclick = () => { filtro = b.dataset.f; vista(v); });
  if (v === "plan") PLAN.enlaza(ctx()); if (v === "inicio" && D.rol !== "estudio") enlazaEjemplo(); if (v === "material") enlazaMaterial(); if (v === "ajustes") enlazaAjustes();
}
const ctx = () => ({ D, mes, esc, MES, DIA, FOR, dt, larga, limite, avisa, haz, pide: API.pide.bind(API), recarga: carga });
const nomMes = () => MES[+mes.slice(5) - 1];
const cabMes = t => `<div class="cabmes"><h1><small>${esc(t)}</small>${nomMes()[0].toUpperCase() + nomMes().slice(1)} ${mes.slice(0, 4)}</h1><div class="pasa"><button data-mes="-1" aria-label="Mes anterior">←</button><button data-mes="1" aria-label="Mes siguiente">→</button></div></div>`;

/* ---------- Aprobar (la clienta) ---------- */
const listas = () => { const ps = delMes(), l = [["Por aprobar", "Las que esperan vuestra respuesta.", p => p.estado === "revision"], ["Con cambios", "Las que estamos corrigiendo.", p => p.estado === "cambios"], ["Aprobadas", "Las que ya tienen vuestro sí.", p => ["aprobado", "programado", "publicado"].includes(p.estado)]];
  return `<section class="ap ap-listas"><h2>Las publicaciones de ${nomMes()}</h2><div class="tres">${l.map(([t, d, f]) => { const x = ps.filter(f); return `<article><h3>${t} <b>${x.length}</b></h3><p>${d}</p>${x.length ? `<ul>${x.map(p => `<li><a href="#p-${esc(p.id)}">${mini(p)}<b>${esc(p.titulo)}</b><span>${FOR[p.formato]}, ${esc(larga(p.fecha))}</span></a></li>`).join("")}</ul>` : `<div class="hueco">Vacío por ahora</div>`}</article>`; }).join("")}</div></section>`; };
const explica = () => `<section class="ap ap-como"><h2>Cómo se aprueba</h2><p class="ent">Este es un ejemplo. Los botones se pueden probar.</p>
  <div class="ejemplo" id="ejemplo"><img src="marca/plan-post.jpg" alt="Ejemplo de publicación: una casa con piscina al anochecer"><div>
    <ol><li><b>Mirad la imagen o el vídeo</b><span>Se ve igual que se verá en Instagram.</span></li><li><b>Leed el texto</b><span>Aparece debajo, en español y en inglés.</span></li><li><b>Elegid un botón</b><span>Aprobar o Pedir cambios.</span></li></ol>
    <div class="bot"><button class="b lleno" data-ej="si">Aprobar</button><button class="b borde" data-ej="no">Pedir cambios</button></div><p class="res" role="status">La respuesta nos llega al momento.</p></div></div></section>`;
const dudas = () => `<section class="ap ap-dudas"><h2>Por si surge la duda</h2><dl><div><dt>¿Y si no contestamos a tiempo?</dt><dd>Esperamos. Sin aprobar, no se publica nada.</dd></div><div><dt>¿Podemos cambiar de idea?</dt><dd>Sí. Una publicación aprobada admite cambios hasta que la programamos.</dd></div><div><dt>¿Quién puede aprobar?</dt><dd>Cualquier persona del equipo que tenga la contraseña.</dd></div></dl></section>`;
function aprobarVacio() {
  const p = delMes().find(p => p.estado === "plan");
  return `<section class="ap ap-cab"><h1>Aquí aprobaréis cada publicación</h1><p>Cuando una publicación esté lista, aparecerá en esta página. La veréis terminada y decidiréis si sale o si hay que cambiar algo.</p><p class="aviso">Todavía no hay ninguna.${p ? ` La primera es «${esc(p.titulo)}» y hay que aprobarla antes del ${esc(larga(limite(p.fecha)))}.` : ""}</p></section>${explica()}${listas()}${dudas()}`;
}
const enlazaEjemplo = () => $$("#ejemplo [data-ej]").forEach(b => b.onclick = () => { const si = b.dataset.ej === "si"; $("#ejemplo").dataset.r = b.dataset.ej; $("#ejemplo .res").innerHTML = si ? "<b>Aprobada.</b> La publicamos el día y a la hora previstos." : "<b>Se abre un cuadro para escribir.</b> Contáis qué cambiaríais y la versión nueva aparece aquí."; });

/* ---------- Inicio ---------- */
function inicio() {
  if (!hayContenido()) return aprobarVacio();
  const ps = delMes().filter(p => p.estado !== "borrador" && p.estado !== "plan"), enPlan = delMes().filter(p => p.estado === "plan").length, ok = ps.filter(p => !pend(p)).length, cola = ps.filter(espera), n = cola.length, est = D.rol === "estudio";
  const prox = cola[0], pct = ps.length ? ok / ps.length * 100 : 0;
  const tit = !ps.length ? est && enPlan ? `${enPlan} publicaciones listas para enviar` : "Estamos preparando este mes" : est ? (n ? n === 1 ? "Hay cambios en 1 publicación" : `Hay cambios en ${n} publicaciones` : ok === ps.length ? "Todo aprobado" : "Falta la aprobación de la clienta") : n ? (n === 1 ? "Queda 1 publicación por aprobar" : `Quedan ${n} publicaciones por aprobar`) : ps.some(p => p.estado === "cambios") ? "Estamos haciendo los cambios" : "Todo aprobado";
  const conf = ps.filter(p => p.nota && p.estado !== "publicado" && (pend(p) || graba(p))), act = D.eventos.slice(-6).reverse();
  return `<section class="heroe"><img src="marca/inicio.jpg" alt=""><div>
      <h1><small>${nomMes()[0].toUpperCase() + nomMes().slice(1)} ${mes.slice(0, 4)}</small>${tit}</h1>
      <div class="barra" role="img" aria-label="${ok} de ${ps.length} aprobadas"><i style="width:${pct}%"></i></div>
      <p>${est && enPlan ? `La clienta ve el plan, pero no el contenido de ${enPlan === 1 ? "1 publicación" : enPlan + " publicaciones"}. Ábrelas y pulsa «Enviar a la clienta» cuando quieras. ` : ""}${ps.length ? `${ok} de ${ps.length} aprobadas.` : ""}${prox && !est ? ` Hay que aprobar la primera antes del ${esc(larga(limite(prox.fecha)))}.` : ""}</p>${est || !n ? "" : `<ol class="como"><li>Abrid la publicación</li><li>Mirad la imagen y leed el texto</li><li>Elegid Aprobar o Pedir cambios</li></ol>`}
      ${prox ? `<a class="b claro" href="#p-${esc(prox.id)}">${est ? "Ver los cambios" : ok ? "Seguir" : "Empezar"}</a>` : `<a class="b claro" href="#calendario">Ver el calendario</a>`}
      ${est ? `<a class="b fino" href="#p-nueva">Nueva publicación</a>` : ""}</div></section>
    ${est ? "" : listas()}<section class="resumen" ${est ? "" : "hidden"}>${Object.entries(FOR).map(([k, t]) => { const x = (ps.length ? ps : delMes().filter(p => p.estado === "plan")).filter(p => p.formato === k).length; return `<div><b>${x}</b><span>${x === 1 ? t.toLowerCase() : { post: "posts", carrusel: "carruseles", reel: "reels", story: "stories" }[k]}</span></div>`; }).join("")}</section>
    <div class="dos"><section><h2>${est ? "Pendiente de la clienta" : "Qué necesitamos"}</h2>${conf.length ? `<ul class="lineas">${conf.map(p => `<li><a href="#p-${esc(p.id)}"><b>${esc(p.titulo)}</b><span>${esc(p.nota)}</span><em>${graba(p) ? "Enviadnos los vídeos antes de terminar el" : "Decidnos algo antes del"} ${esc(larga(p.entrega || limite(p.fecha)))}</em></a></li>`).join("")}</ul>` : `<p class="nada">Ahora mismo, nada.</p>`}</section>
    <section><h2>Últimas novedades</h2>${act.length ? `<ul class="lineas">${act.map(e => { const p = D.piezas.find(p => p.id === e.pieza); return `<li><a href="#${p ? "p-" + esc(e.pieza) : "plan"}"><b>${esc(p?.titulo || "El plan del mes")}</b><span>${esc(frase(e))}${e.texto ? `: ${esc(e.texto.slice(0, 140))}` : ""}</span><em>${cuando(e.cuando)}</em></a></li>`; }).join("")}</ul>` : `<p class="nada">Aquí aparecerá lo que se aprueba, los cambios y los mensajes.</p>`}</section></div>${est ? "" : explica() + dudas()}`;
}
const quien = r => r === "estudio" ? "Neris Studio" : "The Address Ibiza";
const frase = e => quien(e.rol) + " " + ({ aprobado: e.rol === "estudio" ? "ha quitado la programación" : "ha aprobado la publicación", cambios: "pide cambios", mensaje: "escribe", plan_ok: "ha aprobado el plan", version: "ha subido una versión nueva", programado: "la ha programado", publicado: "la ha publicado", revision: "la ha enviado para aprobar", borrador: "la ha pasado a borrador" }[e.tipo] || "");

/* ---------- Calendario ---------- */
const filtros = () => `<div class="filtros" role="group" aria-label="Filtrar">${[["todo", "Todo"], ["pendiente", "Por aprobar"], ...Object.entries(FOR)].map(([k, t]) => `<button data-f="${k}" aria-pressed="${filtro === k}">${t}</button>`).join("")}</div>`;
const pasa = p => filtro === "todo" || (filtro === "pendiente" ? pend(p) : p.formato === filtro);
function calendario() {
  const ps = delMes().filter(pasa), ini = dt(mes + "-01"), off = (ini.getDay() + 6) % 7, nd = new Date(ini.getFullYear(), ini.getMonth() + 1, 0).getDate(), hoy = iso(new Date()), c = [];
  for (let i = 0; i < Math.ceil((off + nd) / 7) * 7; i++) { const d = i - off + 1; if (d < 1 || d > nd) { c.push('<div class="dia fuera"></div>'); continue; }
    const f = mes + "-" + String(d).padStart(2, "0"), x = ps.filter(p => p.fecha === f);
    c.push(`<div class="dia ${x.length ? "" : "vacio"} ${f === hoy ? "hoy" : ""}"><span class="num"><i>${DIA[dt(f).getDay()]} </i>${d}</span>${x.map(p => `<a class="ficha" href="#p-${esc(p.id)}">${mini(p)}<div><b>${esc(p.titulo)}</b><span>${FOR[p.formato]}, ${esc(p.hora)}</span>${chip(p.estado)}</div></a>`).join("")}</div>`); }
  return cabMes("Calendario") + filtros() + `<div class="sem">${["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"].map(d => `<span>${d}</span>`).join("")}</div><div class="mesg">${c.join("")}</div>${ps.length ? "" : '<p class="nada">No hay publicaciones con este filtro.</p>'}`;
}
function perfil() {
  const ps = delMes().filter(p => p.formato !== "story" && (D.rol === "estudio" || p.estado !== "plan")).reverse(), st = delMes().filter(p => p.formato === "story" && (D.rol === "estudio" || p.estado !== "plan"));
  return cabMes("Así se verá el Instagram") + `<p class="ent">La publicación más nueva es la primera, arriba a la izquierda.</p>
    <div class="reja">${ps.map(p => `<a href="#p-${esc(p.id)}" aria-label="${esc(p.titulo)}">${mini(p)}${chip(p.estado)}</a>`).join("")}</div>${st.length ? `<h2>Stories</h2><div class="tira">${st.map(p => `<a href="#p-${esc(p.id)}">${mini(p)}<span>${dt(p.fecha).getDate()} ${nomMes().slice(0, 3)}</span></a>`).join("")}</div>` : ""}`;
}

/* ---------- Ficha ---------- */
function cierraHoja() { const h = $("#hoja"); if (h.hidden) return; h.hidden = true; h.innerHTML = ""; editando = null; document.body.classList.remove("fija"); foco?.isConnected && foco.focus(); }
const cerrar = () => { const v = actual; history.replaceState(null, "", "#" + v); editando = null; pinta(); };
function hoja(p) {
  if (!p) { location.hash = "inicio"; return; }
  const h = $("#hoja"), nueva = !p.id, est = D.rol === "estudio"; if (h.hidden) foco = document.activeElement;
  if (nueva && !editando) editando = structuredClone(p);
  const lista = D.piezas.filter(x => x.fecha.startsWith(p.fecha.slice(0, 7))), i = lista.findIndex(x => x.id === p.id), an = lista[i - 1], si = lista[i + 1];
  h.hidden = false; document.body.classList.add("fija"); h.dataset.id = p.id;
  h.innerHTML = `<div class="ficha-g" role="dialog" aria-modal="true" aria-label="${esc(p.titulo || "Nueva publicación")}">
    <div class="tope"><button id="cerrar" class="enl">← Volver</button>${nueva ? "" : `<span>${i + 1} de ${lista.length}</span><div class="pasa">${an ? `<a href="#p-${esc(an.id)}" aria-label="Anterior">←</a>` : ""}${si ? `<a href="#p-${esc(si.id)}" aria-label="Siguiente">→</a>` : ""}</div>`}</div>
    ${editando ? editor(editando) : lectura(p, est)}</div>`;
  h.scrollTop = 0; $("#cerrar").onclick = cerrar; $("#cerrar").focus({ preventScroll: true });
  editando ? enlazaEditor(p) : enlazaLectura(p, est);
}
function lectura(p, est) {
  const m = p.medios || [], ev = D.eventos.filter(e => e.pieza === p.id), txt = p[idioma] || p.es, g = p.guion;
  return `<div class="cuerpo ${m.length ? "" : "sola"}"><div class="visor ${p.formato}"><div class="carr" id="carr" tabindex="0" aria-label="Imágenes">${m.length ? m.map((r, i) => video(r) ? `<video src="${esc(API.url(r))}" ${m.find(imagen) ? `poster="${esc(API.url(m.find(imagen)))}"` : ""} controls playsinline preload="metadata"></video>` : `<img src="${esc(API.url(r))}" alt="${esc(p.alt || "")}" ${i ? 'loading="lazy"' : ""}>`).join("") : '<p class="nada">Todavía sin imagen.</p>'}</div>
      ${m.length > 1 ? `<div class="mand"><button id="ma" aria-label="Imagen anterior">←</button><span id="mc">1 de ${m.length}</span><button id="ms" aria-label="Imagen siguiente">→</button></div>` : ""}
      ${est && m.length ? `<p class="bajas">Descargar: ${m.map((r, i) => `<a href="${esc(API.url(r, p.id + "-" + (i + 1) + "." + r.split(".").pop()))}" download>${video(r) ? "vídeo" : i + 1}</a>`).join(" ")}</p>` : ""}</div>
    <div class="datos"><p class="meta">${chip(p.estado)}<span>${FOR[p.formato]}</span><span>${esc(larga(p.fecha))}, ${esc(p.hora)}</span></p><h1>${esc(p.titulo)}</h1>
      ${p.objetivo ? `<p class="obj"><b>Para qué sirve:</b> ${esc(p.objetivo)}</p>` : ""}${p.nota ? `<div class="nota"><b>${est ? "Lo que le pedimos a la clienta" : "Qué necesitamos"}</b><p>${esc(p.nota)}</p></div>` : ""}
      ${txt ? `<section><div class="fila"><h2>Texto que acompaña</h2>${p.en ? `<div class="filtros mini"><button data-i="es" aria-pressed="${idioma === "es"}">Español</button><button data-i="en" aria-pressed="${idioma === "en"}">Inglés</button></div>` : ""}<button class="enl" id="copiar">Copiar</button></div><p class="copy">${esc(txt)}</p>${p.tags ? `<p class="tags">${esc(p.tags)}</p>` : ""}</section>` : ""}
      ${p.sticker ? `<section><h2>Qué añadimos a la story</h2><p>${esc(p.sticker)}</p></section>` : ""}
      ${g?.escenas?.length ? `<section><h2>${g.rodaje ? "Guion para grabar" : "Qué se ve en el vídeo"}${g.duracion ? ` (${esc(g.duracion)})` : ""}</h2>${g.rodaje ? `<p class="rod"><b>Cómo grabarlo:</b> ${esc(g.rodaje)}</p>` : ""}<ol class="guion">${g.escenas.map(e => `<li><span>${esc(e[0])}</span><div>${e[2] ? `<p class="voz"><b>Di:</b> «${esc(e[2])}»</p>` : ""}<p><b>Se ve:</b> ${esc(e[1])}</p>${e[3] ? `<p><b>Texto en pantalla:</b> ${esc(e[3])}</p>` : ""}</div></li>`).join("")}</ol></section>` : ""}
      ${p.audio ? `<section><h2>Sonido</h2><p>${esc(p.audio)}</p></section>` : ""}${est && p.alt ? `<section><h2>Texto alternativo</h2><p>${esc(p.alt)}</p></section>` : ""}
      <section><h2>Mensajes</h2>${ev.length ? `<ul class="conv">${ev.map(e => `<li class="${e.rol === D.rol ? "yo" : ""}"><b>${esc(frase(e))}</b>${e.texto ? `<p>${esc(e.texto)}</p>` : ""}<em>${cuando(e.cuando)}</em></li>`).join("")}</ul>` : ""}
        <form id="fm"><label for="msg">Mensaje</label><textarea id="msg" rows="2" placeholder="${est ? "Escribe a la clienta" : "Escribid aquí una duda o una idea"}"></textarea><button class="b borde">Enviar</button></form></section></div></div>
    <div class="acc">${est ? accEstudio(p) : accClienta(p)}</div>`;
}
const accClienta = p => p.estado === "revision" || p.estado === "cambios" ? `<div class="pide" id="pide" hidden><label for="qc">¿Qué queréis cambiar?</label><textarea id="qc" rows="3"></textarea><div><button class="b lleno" id="env">Enviar cambios</button><button class="enl" id="cc">Cancelar</button></div></div><div class="bot"><button class="b lleno" id="ok">${p.estado === "cambios" ? "Aprobar como está" : "Aprobar"}</button><button class="b borde" id="cam">Pedir cambios</button></div>`
  : p.estado === "aprobado" ? `<div class="pide" id="pide" hidden><label for="qc">¿Qué queréis cambiar?</label><textarea id="qc" rows="3"></textarea><div><button class="b lleno" id="env">Enviar cambios</button><button class="enl" id="cc">Cancelar</button></div></div><div class="bot"><p>Aprobada. No hay que hacer nada más.</p><button class="enl" id="cam">Pedir cambios</button></div>` : `<div class="bot"><p>${p.estado === "plan" ? "La estamos preparando. Os avisaremos cuando podáis verla." : p.estado === "publicado" ? "Ya está publicada." : "Aprobada y programada."}</p></div>`;
const accEstudio = p => `<div class="bot"><button class="b borde" id="edi">Editar</button>${{ plan: '<button class="b lleno" data-e="revision">Enviar a la clienta</button><button class="enl" data-e="borrador">Quitar del plan</button>', borrador: '<button class="b lleno" data-e="revision">Enviar a la clienta</button><button class="b borde" data-e="plan">Poner en el plan</button><button class="enl" id="bor">Borrar</button>', revision: "<p>Esperando a la clienta</p>", cambios: "<p>Edítala para enviar la versión nueva</p>", aprobado: '<button class="b lleno" data-e="programado">Marcar programada</button>', programado: '<button class="b lleno" data-e="publicado">Marcar publicada</button><button class="enl" data-e="aprobado">Desprogramar</button>', publicado: "" }[p.estado]}</div>`;
function enlazaLectura(p, est) {
  const c = $("#carr"), n = c.children.length, pos = () => Math.round(c.scrollLeft / c.clientWidth), ve = k => c.scrollTo({ left: k * c.clientWidth, behavior: "smooth" });
  if ($("#ma")) { $("#ma").onclick = () => ve(pos() - 1); $("#ms").onclick = () => ve(pos() + 1); c.onscroll = () => { $("#mc").textContent = `${pos() + 1} de ${n}`; }; }
  $$("[data-i]").forEach(b => b.onclick = () => { idioma = b.dataset.i; const h = $("#hoja"), y = h.scrollTop; hoja(p); h.scrollTop = y; });
  if ($("#copiar")) $("#copiar").onclick = () => navigator.clipboard.writeText((p[idioma] || p.es) + (p.tags ? "\n\n" + p.tags : "")).then(() => avisa("Texto copiado"), () => avisa("No se ha podido copiar"));
  $("#fm").onsubmit = e => { e.preventDefault(); const t = $("#msg").value.trim(); if (t) haz($("#fm button"), async () => { await API.pide("comentar", { id: p.id, texto: t }); await carga(); avisa("Mensaje enviado"); }); };
  const manda = (b, que, texto) => haz(b, async () => { await API.pide("decidir", { id: p.id, que, texto, version: p.version }); D = await API.pide("datos");
    const s = D.piezas.find(x => x.estado === "revision" && x.fecha >= p.fecha && x.id !== p.id) || D.piezas.find(x => x.estado === "revision"); avisa(que === "aprobar" ? (s ? "Aprobada. Esta es la siguiente." : "Aprobada. ¡Ya está todo!") : "Cambios enviados. La versión nueva aparecerá aquí.");
    history.replaceState(null, "", s ? "#p-" + s.id : "#inicio"); vista(actual); pinta(); });
  if ($("#ok")) $("#ok").onclick = e => manda(e.target, "aprobar", "");
  if ($("#cam")) { $("#cam").onclick = () => { $("#pide").hidden = false; $("#qc").focus(); }; $("#cc").onclick = () => { $("#pide").hidden = true; }; $("#env").onclick = e => { const t = $("#qc").value.trim(); t ? manda(e.target, "cambios", t) : ($("#qc").focus(), avisa("Escribid qué queréis cambiar.")); }; }
  $$("[data-e]").forEach(b => b.onclick = () => haz(b, async () => { await API.pide("estado", { id: p.id, estado: b.dataset.e }); await carga(); avisa("Actualizada"); }));
  if ($("#edi")) $("#edi").onclick = () => { editando = structuredClone(p); hoja(p); };
  if ($("#bor")) $("#bor").onclick = e => { if (e.target.dataset.s) haz(e.target, async () => { await API.pide("borrar", { id: p.id }); location.hash = "calendario"; await carga(); }); else { e.target.dataset.s = 1; e.target.textContent = "Pulsa otra vez para borrar"; } };
}

/* ---------- Editor (estudio) ---------- */
const campo = (k, t, v, o = "") => `<label for="e-${k}">${t}</label>` + (o === "area" ? `<textarea id="e-${k}" rows="${{ es: 12, en: 12, esc: 7 }[k] || 3}">${esc(v)}</textarea>` : `<input id="e-${k}" value="${esc(v)}" type="${o || "text"}">`);
function editor(p) {
  const g = p.guion || {};
  return `<form id="fed" class="editor"><h1>${p.id ? "Editar" : "Nueva publicación"}</h1>${p.id && ["aprobado", "programado"].includes(p.estado) ? '<p class="nota">Ya estaba aprobada. Al guardar, la clienta tendrá que aprobarla otra vez.</p>' : ""}
    ${campo("titulo", "Título", p.titulo)}<div class="cols"><div>${campo("fecha", "Fecha", p.fecha, "date")}</div><div>${campo("hora", "Hora", p.hora, "time")}</div><div><label for="e-formato">Formato</label><select id="e-formato">${Object.entries(FOR).map(([k, t]) => `<option value="${k}" ${p.formato === k ? "selected" : ""}>${t}</option>`).join("")}</select></div><div>${campo("pilar", "Tema", p.pilar)}</div></div>
    <label for="e-sube">Imágenes y vídeos, en orden</label><div class="med" id="med">${(p.medios || []).map((r, i) => `<div>${imagen(r) ? `<img src="${esc(API.url(r, "mini"))}" alt="">` : `<span class="sinfoto">Vídeo</span>`}<p><button type="button" data-iz="${i}" aria-label="Mover antes">←</button><button type="button" data-qu="${i}">Quitar</button></p></div>`).join("")}</div><input type="file" id="e-sube" multiple accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime"><p class="av" id="avs"></p>
    ${campo("objetivo", "Objetivo", p.objetivo, "area")}${campo("nota", "Lo que necesitamos de la clienta", p.nota, "area")}${campo("entrega", "Fecha límite para recibirlo (opcional)", p.entrega, "date")}<div class="cols dosc"><div>${campo("es", "Texto en español", p.es, "area")}</div><div>${campo("en", "Texto en inglés", p.en, "area")}</div></div>
    ${campo("tags", "Etiquetas", p.tags)}${campo("sticker", "Interacción (stories)", p.sticker, "area")}${campo("audio", "Sonido", p.audio)}${campo("alt", "Texto alternativo", p.alt)}
    ${campo("dur", "Duración del guion", g.duracion)}${campo("rod", "Cómo grabarlo", g.rodaje, "area")}${campo("esc", "Escenas: una por línea, con tiempo | plano | voz | texto en pantalla", (g.escenas || []).map(e => e.join(" | ")).join("\n"), "area")}
    <div class="bot"><button class="b lleno">Guardar</button><button type="button" class="enl" id="canc">Cancelar</button></div></form>`;
}
function lee() { const v = k => $("#e-" + k).value.trim(); for (const k of ["titulo", "fecha", "hora", "formato", "pilar", "objetivo", "nota", "es", "en", "tags", "sticker", "audio", "alt", "entrega"]) editando[k] = v(k);
  const e = v("esc").split("\n").filter(l => l.trim()).map(l => { const x = l.split("|").map(s => s.trim()); return [0, 1, 2, 3].map(i => x[i] || ""); }); editando.guion = e.length ? { duracion: v("dur"), rodaje: v("rod"), escenas: e } : null; }
function enlazaEditor(p) {
  const re = () => { const h = $("#hoja"), y = h.scrollTop; hoja(p); h.scrollTop = y; }, me = editando.medios ||= [];
  $$("[data-qu]").forEach(b => b.onclick = () => { lee(); me.splice(+b.dataset.qu, 1); re(); });
  $$("[data-iz]").forEach(b => b.onclick = () => { const i = +b.dataset.iz; if (i) { lee(); [me[i - 1], me[i]] = [me[i], me[i - 1]]; re(); } });
  $("#e-sube").onchange = e => haz(e.target, async () => { const fs = [...e.target.files]; for (const [i, f] of fs.entries()) me.push((await API.sube(f, { para: "pieza" }, a => { $("#avs").textContent = `Subiendo ${i + 1} de ${fs.length}: ${Math.round(a * 100)} %`; })).ruta); lee(); re(); });
  $("#canc").onclick = () => { editando = null; p.id ? hoja(p) : cerrar(); };
  $("#fed").onsubmit = e => { e.preventDefault(); lee(); haz($("#fed .lleno"), async () => { const r = await API.pide("guardar", { pieza: editando }); editando = null; history.replaceState(null, "", "#p-" + r.id); await carga(); avisa(p.id && !["borrador", "plan"].includes(p.estado) ? "Guardada y enviada a la clienta" : p.estado === "plan" ? "Guardada. La clienta aún no la ve." : "Guardada como borrador"); }); };
}

/* ---------- Material ---------- */
function material() {
  const ms = D.material.filter(m => carpeta === "Todo" || m.carpeta === carpeta), tam = b => b > 1e6 ? (b / 1e6).toFixed(1).replace(".", ",") + " MB" : Math.max(1, Math.round(b / 1e3)) + " KB";
  return `<h1>Archivos</h1><p class="ent">${D.rol === "estudio" ? "Lo que sube la clienta y lo que compartimos con ella." : "Aquí se suben los vídeos que grabéis, fotos de casas nuevas o cualquier documento. También desde el móvil."}</p>
    <div class="sube" id="zona"><label for="mc2">Guardar en</label><select id="mc2">${CARP.map(c => `<option ${c === carpeta ? "selected" : ""}>${c}</option>`).join("")}</select><label class="b lleno" for="ma2">Elegir archivos</label><input type="file" id="ma2" multiple class="oculto"><p id="mav">Máximo 600 MB por archivo.</p></div>
    <div class="filtros">${["Todo", ...CARP].map(c => `<button data-c="${c}" aria-pressed="${c === carpeta}">${c}</button>`).join("")}</div>
    ${ms.length ? `<ul class="mat">${ms.map(m => `<li>${imagen(m.ruta) ? `<img src="${esc(API.url(m.ruta, "mini"))}" alt="" loading="lazy">` : `<span class="sinfoto">${esc(m.ruta.split(".").pop().toUpperCase())}</span>`}<b>${esc(m.nombre)}</b><span>${esc(quien(m.rol))}, ${cuando(m.cuando)}, ${tam(m.tam)}</span><p><a href="${esc(API.url(m.ruta, m.nombre))}" download>Descargar</a>${D.rol === "estudio" || m.rol === D.rol ? `<button class="enl" data-q="${+m.id}">Quitar</button>` : ""}</p></li>`).join("")}</ul>` : '<p class="nada">Aún no hay archivos en esta carpeta.</p>'}`;
}
function enlazaMaterial() {
  const sube = fs => haz($("#ma2"), async () => { fs = [...fs]; const c = $("#mc2").value; for (const [i, f] of fs.entries()) await API.sube(f, { carpeta: c }, a => { $("#mav").textContent = `Subiendo ${i + 1} de ${fs.length}: ${Math.round(a * 100)} %. No cierres esta página.`; }); D = await API.pide("datos"); vista("material"); avisa(fs.length === 1 ? "Archivo subido" : `${fs.length} archivos subidos`); });
  $("#ma2").onchange = e => e.target.files.length && sube(e.target.files); const z = $("#zona");
  z.ondragover = e => { e.preventDefault(); z.classList.add("en"); }; z.ondragleave = () => z.classList.remove("en"); z.ondrop = e => { e.preventDefault(); z.classList.remove("en"); if (e.dataTransfer.files.length) sube(e.dataTransfer.files); };
  $$("[data-c]").forEach(b => b.onclick = () => { carpeta = b.dataset.c; vista("material"); });
  $$("[data-q]").forEach(b => b.onclick = () => { if (!b.dataset.s) { b.dataset.s = 1; b.textContent = "¿Seguro?"; return; } haz(b, async () => { await API.pide("quitar", { id: +b.dataset.q }); D = await API.pide("datos"); vista("material"); }); });
}
function ajustes() { const a = D.ajustes || {}; return `<h1>Ajustes</h1><form id="faj" class="editor">${`<h2>Avisos por correo</h2>` + campo("ce", "Correo del estudio: aprobaciones, cambios y mensajes", a.correo_estudio, "email") + campo("cc", "Correo de la clienta: mensajes del estudio", a.correo_clienta, "email") + `<h2>Contraseñas</h2>` + campo("k1", "Contraseña nueva para la clienta (vacío: no cambia)", "", "text") + campo("k2", "Contraseña nueva para el estudio (vacío: no cambia)", "", "text")}<div class="bot"><button class="b lleno">Guardar ajustes</button></div></form>`; }
function enlazaAjustes() { $("#faj").onsubmit = e => { e.preventDefault(); const v = k => $("#e-" + k).value.trim(); haz($("#faj button"), async () => { await API.pide("ajustes", { correo_estudio: v("ce"), correo_clienta: v("cc"), clave_clienta: v("k1"), clave_estudio: v("k2") }); await carga(); avisa("Ajustes guardados"); }); }; }

addEventListener("hashchange", () => { editando = null; pinta(); });
addEventListener("keydown", e => { if (e.key === "Escape" && !$("#hoja").hidden && !editando) cerrar(); });
window.PORTAL_CARGA = () => { cierraHoja(); return carga(); };
const vigila = async () => { if (window.PORTAL_DEMO || D?.rol !== "estudio") return; const r = await fetch("privado/inicial.json", { method: "HEAD" }).catch(() => null); if (r?.ok) document.body.insertAdjacentHTML("afterbegin", '<p class="alarma">La carpeta «privado» se puede leer desde fuera. No compartas el portal hasta que el hosting la bloquee (archivo .htaccess).</p>'); };
carga().then(vigila).catch(e => { entrada(); if (e.codigo !== 401) avisa(e.message); });
}
