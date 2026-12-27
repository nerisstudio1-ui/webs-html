/* Plan del mes: la presentación que ve la clienta antes de que haya contenido que aprobar. */
{
const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
const FORMATOS = [
  ["post", "Post", "posts", "Una foto con un mensaje corto. Cuida la imagen de la marca."],
  ["carrusel", "Carrusel", "carruseles", "Varias fotos para deslizar. Sirve para enseñar una casa o explicar algo paso a paso."],
  ["reel", "Reel", "reels", "Un vídeo corto. Ayuda a llegar a gente que aún no conoce la marca."],
  ["story", "Story", "stories", "Una imagen que dura 24 horas. Sirve para preguntar y empezar conversaciones."]];
const TEMAS = [
  ["Las casas", "Enseñamos vuestras villas y llegamos a propietarios que quieren vender.", ["Casas", "Casas en privado", "Propietarios"], "tema-casas"],
  ["Consejos", "Respuestas claras para quien quiere comprar en Ibiza.", ["Consejos"], "tema-consejos"],
  ["La isla", "Zonas, temporadas y vida en Ibiza.", ["La isla", "Estilo de vida"], "tema-isla"],
  ["La marca", "Quiénes sois, cómo trabajáis y por qué confiar en vosotros.", ["La firma"], "tema-marca"],
  ["Concierge", "Todo lo que organizáis para que el cliente solo disfrute.", ["Concierge"], "tema-concierge"],
  ["Developers", "El servicio para promotores y constructores.", ["Developers"], "tema-developers"]];
const PASOS = [
  ["Lo preparamos", "Hacemos las imágenes y los vídeos, y escribimos los textos en español y en inglés."],
  ["Lo ves aquí", "Entráis en esta web con vuestra contraseña y veis cada publicación terminada."],
  ["Vosotros decidís", "Pulsáis Aprobar o Pedir cambios. Si pedís cambios, os enseñamos otra versión."],
  ["Lo publicamos", "El día y a la hora del calendario. Vosotros no tenéis que hacer nada."]];
const img = (n, x = "") => `<img src="marca/${n}.jpg" alt="" ${x}>`;
const vid = (n, x = "") => `<video src="marca/${n}.mp4" poster="marca/${n}.jpg" muted loop playsinline autoplay preload="auto" ${x}></video>`;
let limpia = () => {};

window.PLAN = {
  html({ D, mes, esc, MES, DIA, dt, larga, limite }) {
    const nm = MES[+mes.slice(5) - 1], NM = nm[0].toUpperCase() + nm.slice(1), ps = D.piezas.filter(p => p.fecha.startsWith(mes) && p.estado !== "borrador");
    const n = f => ps.filter(p => p.formato === f).length, ini = dt(mes + "-01"), off = (ini.getDay() + 6) % 7, nd = new Date(ini.getFullYear(), ini.getMonth() + 1, 0).getDate();
    const titulo = `<p>${D.nombre ? `El plan de ${esc(D.nombre)} para` : "El plan de"}</p><h1>${NM}</h1>`, graba = ps.filter(p => p.entrega);
    const ok = D.eventos.some(e => e.pieza === "plan-" + mes && e.tipo === "plan_ok"), corta = f => `${dt(f).getDate()} de ${MES[dt(f).getMonth()]}`;
    const hitos = ps.length ? [[limite(ps[0].fecha), "Aprobáis la primera publicación"], [ps[0].fecha, "Empezamos a publicar"], ...graba.map((p, i) => [p.entrega, i ? "Nos enviáis el segundo vídeo" : "Nos enviáis el primer vídeo"]), [ps.at(-1).fecha, "Última publicación del mes"]].sort((a, b) => a[0].localeCompare(b[0])) : [];
    const lista = a => a.length < 2 ? a.join("") : a.slice(0, -1).join(", ") + " y " + a.at(-1), SEM = ["lunes", "martes", "miércoles", "jueves", "viernes", "sábado", "domingo"];
    const dSem = g => SEM.filter((_, i) => ps.some(p => g(p) && (dt(p.fecha).getDay() + 6) % 7 === i)), may = t => t && t[0].toUpperCase() + t.slice(1), st = p => p.formato === "story", nPerfil = ps.filter(p => !st(p)).length;
    const temas = TEMAS.map(t => [...t, ps.filter(p => t[2].includes(p.pilar))]).filter(t => t[4].length);
    let dias = ""; const vacia = i => { for (let k = i - i % 7; k < i - i % 7 + 7; k++) if (ps.some(p => +p.fecha.slice(8) === k - off + 1)) return ""; return "corta"; };
    for (let i = 0; i < Math.ceil((off + nd) / 7) * 7; i++) { const d = i - off + 1, f = mes + "-" + String(d).padStart(2, "0"), x = ps.filter(p => p.fecha === f);
      dias += d < 1 || d > nd ? `<li class="no ${vacia(i)}"></li>` : `<li class="${x.length ? "" : "libre " + vacia(i)}"><span class="nu"><i>${DIA[dt(f).getDay()]} </i>${d}</span>${x.map(p => `<button class="f-${p.formato}" data-p="${esc(p.id)}" style="--i:${ps.indexOf(p)}"><small>${FORMATOS.find(x => x[0] === p.formato)[1]}</small><b>${esc(p.titulo)}</b></button>`).join("")}</li>`; }
    return `
<section class="pl-hero"><div class="fija"><div class="tit">${titulo}</div>
  <div class="arco">${vid("plan-1")}<i></i><div class="tit" aria-hidden="true">${titulo.replace(/h1/g, "strong")}</div><p class="sub">Todo lo que vamos a publicar en Instagram, <br>explicado paso a paso.</p></div>
  <button class="baja" data-baja aria-label="Bajar"><span></span></button></div></section>

<nav class="indice" aria-label="Partes del plan">${[["pl-resumen", "Resumen"], ["pl-formatos", "Qué incluye"], ["pl-temas", "Temas"], ["pl-mes", "Calendario"], ["pl-como", "Cómo trabajamos"], ["pl-ti", "Qué necesitamos"], ["pl-fechas", "Fechas"]].map(([c, t]) => `<button data-sec="${c}">${t}</button>`).join("")}</nav>

<section class="pl-resumen"><h2>Llevamos el Instagram${D.nombre ? ` de <span class="mar">${esc(D.nombre)}</span>` : ""}.<br>Vosotros lo aprobáis todo.</h2>
  <p class="ent2">En ${nm} publicaremos ${ps.length} veces. No sale nada sin vuestro permiso.</p>
  <div class="semana">${[[p => !st(p), "En el perfil", "Posts, carruseles y reels. Se quedan siempre en Instagram.", nPerfil], [st, "En las stories", "Preguntas, encuestas y avisos. Duran 24 horas.", ps.length - nPerfil]].filter(x => x[3]).map(([g, t, d, c]) => `<article><h3>${t}</h3><p class="cuando">${may(lista(dSem(g)))}</p><p>${d}</p><p class="tot">${c} al mes</p></article>`).join("")}</div></section>

<section class="pl-formatos"><h2>Qué incluye este mes</h2><div class="cols4">${FORMATOS.map(([k, t, pl, d]) => `<article class="f-${k}">
  <div class="marco">${{ post: img("plan-post"), carrusel: `<div class="cinta">${img("plan-c1")}${img("plan-c2")}${img("plan-c3")}${img("plan-c1")}</div>`, reel: vid("plan-2"), story: img("plan-story") + '<div class="tramos"><i></i><i></i><i></i></div>' }[k]}</div>
  <h3>${n(k)} ${n(k) === 1 ? t.toLowerCase() : pl}</h3><p>${d}</p></article>`).join("")}</div></section>

<section class="pl-temas" data-pasos="${temas.length}" style="--n:${temas.length}"><div class="fija"><h2>De qué vamos a hablar</h2>
  <div class="tabs">${temas.map((t, i) => `<button data-ir="${i}">${t[0]}</button>`).join("")}</div>
  <div class="escena">${temas.map((t, i) => `<article class="tema"><div class="ft">${img(t[3], i ? 'loading="lazy"' : "")}</div><h3>${t[0]}</h3><p>${t[1]}</p><p class="ej">${t[4].length === 1 ? "1 publicación" : t[4].length + " publicaciones"}. Por ejemplo, «${esc((t[4].find(p => p.pilar === t[2][0] && p.formato !== "story") || t[4][0]).titulo)}».</p></article>`).join("")}</div></div></section>

<section class="pl-mes"><h2>${NM}, día a día</h2><p class="ent2">Al pulsar una publicación se ve la idea.</p>
  <div class="ley" role="group" aria-label="Ver por formato">${FORMATOS.map(([k, , pl]) => `<button class="f-${k}" data-ff="${k}" aria-pressed="false">${pl}</button>`).join("")}</div>
  <div class="ds">${["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"].map(d => `<span>${d}</span>`).join("")}</div><ol class="cal">${dias}</ol></section>

<section class="pl-como" data-pasos="${PASOS.length}"><div class="fija"><h2>Cómo trabajamos</h2>
  <div class="movil" data-paso="0"><div class="pant"><div class="barra-ig"><img src="marca/logo-oscuro.svg" alt=""></div><div class="foto">${img("plan-post")}<span class="sello">Aprobada</span><span class="cor">♥</span></div>
    <div class="lin"><i></i><i></i><i></i></div><p class="es e1">Por aprobar</p><p class="es e2">Publicada</p><div class="bts"><button data-ej="1">Aprobar</button><button data-ej="0">Pedir cambios</button></div></div></div>
  <ol class="ps">${PASOS.map(([t, d], i) => `<li><button data-ir="${i}">${t}</button><p>${d}</p></li>`).join("")}</ol></div></section>

<section class="pl-ti"><h2>Qué necesitamos</h2><div class="arcos">${[
      ["Acceso", "Al Instagram y al Facebook de la marca, para poder publicar."],
      ["Vídeos", "Los originales de las casas, sin comprimir. Se suben en Archivos."],
      ["Permisos", "Qué casas podemos enseñar, si va el precio y su certificado energético."],
      ...(graba.length ? [["El equipo", `${graba.length === 1 ? "Un vídeo" : (graba.length === 2 ? "Dos" : graba.length) + " vídeos"} de alguien del equipo hablando a cámara. Nosotros ponemos el guion.`]] : [])].map(([t, d], i) => `<article style="--i:${i}"><h3>${t}</h3><p>${d}</p></article>`).join("")}</div>
</section>

<section class="pl-fechas"><h2>Las fechas importantes</h2><ol class="hitos">${hitos.map(([f, t]) => `<li><b>${corta(f)}</b><span>${t}</span></li>`).join("")}</ol></section>

<section class="pl-fin"><div class="arco2">${vid("plan-2")}<i></i><div class="cen"><h2>${ok ? "Plan aprobado" : "¿Empezamos?"}</h2>
  <p>${ok ? "Ya estamos preparando las publicaciones. Os avisaremos cuando podáis verlas." : "Si os gusta el plan, decídnoslo. Si cambiaríais algo, también."}</p>
  ${D.rol === "clienta" ? `<div class="bot2">${ok ? "" : '<button class="ll" id="plok">Nos gusta el plan</button>'}<button id="plco">${ok ? "Añadir un comentario" : "Cambiaríamos algo"}</button></div><form id="plf" hidden><label for="plt">Vuestro comentario</label><textarea id="plt" rows="3" required></textarea><button class="ll">Enviar</button></form>` : ""}</div></div></section>
<dialog class="idea" id="idea"></dialog>`;
  },

  enlaza({ D, mes, esc, FOR, larga, pide, avisa, haz, recarga }) {
    limpia(); const R = $("main.v-plan"), quieto = matchMedia("(prefers-reduced-motion:reduce)").matches, hero = $(".pl-hero"), fin = $(".pl-fin"), suelto = matchMedia("(max-width:820px),(max-height:640px)"), secs = $$("[data-pasos]", R);
    const recorre = s => { const r = s.getBoundingClientRect(), h = r.height - innerHeight; return h > 4 ? Math.min(1, Math.max(0, -r.top / h)) : 0; };
    const pon = (s, i) => { if (s._i === i) return; s._i = i; for (const q of [".tema", ".ps li", ".tabs button"]) [...$$(q, s)].forEach((e, k) => e.classList.toggle("on", k === i)); const m = $(".movil", s); if (m) m.dataset.paso = i; };
    let cua = 0; const mide = () => { cua = 0; if (!R.isConnected) return limpia();
      const p = Math.min(1, recorre(hero) / .8); hero.style.setProperty("--p", (p * p * (3 - 2 * p)).toFixed(4));
      const li = [...$$("section", R)].filter(s => s.getBoundingClientRect().top < innerHeight * .5).at(-1); $(".indice", R).classList.toggle("on", !!li && li !== hero && li !== fin); $$("[data-sec]", R).forEach(b => b.toggleAttribute("aria-current", !!li?.classList.contains(b.dataset.sec)));
      const q = fin.getBoundingClientRect(); fin.style.setProperty("--p", Math.min(1, Math.max(0, 1 - q.top / innerHeight)).toFixed(4));
      secs.forEach(s => { if (suelto.matches) { if (s._i == null) pon(s, 0); return; } const n = +s.dataset.pasos; pon(s, Math.min(n - 1, Math.floor(recorre(s) * n))); }); };
    const pide1 = () => { cua ||= requestAnimationFrame(mide); };
    // Con las flechas se pasa de una pantalla a la siguiente, como en una presentación.
    const paradas = () => { const y = scrollY, a = []; for (const s of R.children) { if (s.tagName !== "SECTION") continue; const t = s.getBoundingClientRect().top + y, n = +s.dataset.pasos || 0; if (s === hero) a.push(0, (s.offsetHeight - innerHeight) * .86); else if (n && !suelto.matches) for (let i = 0; i < n; i++) a.push(t + (s.offsetHeight - innerHeight) * (i + .5) / n); else { a.push(t); for (let k = innerHeight * .8; k < s.offsetHeight - innerHeight * .75; k += innerHeight * .8) a.push(t + k); } } return a.map(Math.round); };
    const salta = d => { const a = paradas(), y = Math.round(scrollY), z = d > 0 ? a.find(v => v > y + 12) : a.filter(v => v < y - 12).at(-1); if (z != null) scrollTo({ top: z, behavior: quieto ? "auto" : "smooth" }); };
    const tecla = e => { if (e.target.closest?.("textarea,input") || $("#idea").open || !$("#hoja").hidden) return; const d = { ArrowDown: 1, ArrowRight: 1, PageDown: 1, ArrowUp: -1, ArrowLeft: -1, PageUp: -1 }[e.key]; if (d) { e.preventDefault(); salta(d); } };
    addEventListener("scroll", pide1, { passive: true }); addEventListener("resize", pide1); addEventListener("keydown", tecla);
    const io = new IntersectionObserver(es => es.forEach(e => { if (e.target.tagName === "VIDEO") { if (quieto) e.target.pause(); else e.isIntersecting ? e.target.play().catch(() => {}) : e.target.pause(); } else if (e.isIntersecting) { e.target.classList.add("ve"); io.unobserve(e.target); } }), { threshold: .12 });
    R.classList.add("vivo"); $$(".cal,.arcos,video", R).forEach(e => io.observe(e));
    limpia = () => { removeEventListener("scroll", pide1); removeEventListener("resize", pide1); removeEventListener("keydown", tecla); io.disconnect(); limpia = () => {}; };
    // En pantallas pequeñas nada se queda fijo: el móvil de ejemplo pasa solo por los cuatro pasos hasta que lo tocan.
    let parado = quieto; const como = $(".pl-como", R), reloj = setInterval(() => { if (!R.isConnected) return limpia(); const q = $(".movil", como).getBoundingClientRect(); if (suelto.matches && !parado && q.top < innerHeight * .8 && q.bottom > 0) pon(como, ((como._i || 0) + 1) % PASOS.length); }, 2600);
    const antes = limpia; limpia = () => { clearInterval(reloj); antes(); };
    mide();

    $("[data-baja]", R).onclick = () => salta(1);
    $$("[data-sec]", R).forEach(b => b.onclick = () => scrollTo({ top: $("." + b.dataset.sec, R).getBoundingClientRect().top + scrollY + 2, behavior: quieto ? "auto" : "smooth" }));
    $$("[data-ir]", R).forEach(b => b.onclick = () => { const s = b.closest("section"), n = +s.dataset.pasos; if (suelto.matches) { parado = 1; return pon(s, +b.dataset.ir); } scrollTo({ top: s.getBoundingClientRect().top + scrollY + (s.offsetHeight - innerHeight) * (+b.dataset.ir + .5) / n, behavior: quieto ? "auto" : "smooth" }); });
    $$("[data-ej]", R).forEach(b => b.onclick = () => { const m = b.closest(".movil"); parado = 1; m.classList.toggle("si", b.dataset.ej === "1"); avisa(b.dataset.ej === "1" ? "Así de fácil. Nos llega al momento." : "Nos escribís qué cambiaríais y os enseñamos otra versión."); });
    $$("[data-ff]", R).forEach(b => b.onclick = () => { const v = b.getAttribute("aria-pressed") === "true"; $$("[data-ff]", R).forEach(x => x.setAttribute("aria-pressed", x === b && !v)); $(".cal", R).dataset.solo = v ? "" : b.dataset.ff; });

    const ps = D.piezas.filter(p => p.fecha.startsWith(mes) && p.estado !== "borrador"), dl = $("#idea");
    const abre = i => { const p = ps[i]; dl.className = "idea f-" + p.formato; dl.innerHTML = `<button class="cie" aria-label="Cerrar">Cerrar</button><p class="ff">${FOR[p.formato]}</p><p class="nn">${+p.fecha.slice(8)}</p><p>${esc(larga(p.fecha))}, ${esc(p.hora)}</p><h2>${esc(p.titulo)}</h2><p class="ob">${esc(p.objetivo)}</p>${p.entrega ? `<p class="en">Este vídeo lo graba alguien del equipo. Nos hace falta antes del ${esc(larga(p.entrega))}.</p>` : ""}<div class="nv"><button data-d="-1" ${i ? "" : "disabled"}>Anterior</button><button data-d="1" ${i < ps.length - 1 ? "" : "disabled"}>Siguiente</button></div>`;
      dl.dataset.i = i; if (!dl.open) { dl.tabIndex = -1; dl.showModal(); dl.focus(); } $(".cie", dl).onclick = () => dl.close(); $$("[data-d]", dl).forEach(b => b.onclick = () => abre(i + +b.dataset.d)); };
    $$("[data-p]", R).forEach(b => b.onclick = () => abre(ps.findIndex(p => p.id === b.dataset.p)));
    dl.onclick = e => { if (e.target === dl) dl.close(); }; dl.onkeydown = e => { const d = { ArrowRight: 1, ArrowLeft: -1 }[e.key], i = +dl.dataset.i + d; if (d && ps[i]) abre(i); };

    if ($("#plok")) $("#plok").onclick = e => haz(e.target, async () => { await pide("plan", { mes, que: "aprobar" }); await recarga(); avisa("¡Genial! Nos ponemos con ello."); });
    if ($("#plco")) $("#plco").onclick = () => { $("#plf").hidden = false; $("#plt").focus(); };
    if ($("#plf")) $("#plf").onsubmit = e => { e.preventDefault(); const t = $("#plt").value.trim(); if (t) haz($("#plf button"), async () => { await pide("plan", { mes, que: "comentar", texto: t }); await recarga(); avisa("Recibido. Lo miramos y os decimos."); }); };
  }
};
}
