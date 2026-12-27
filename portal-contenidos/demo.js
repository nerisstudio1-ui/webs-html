/* Vista previa sin servidor: mismas reglas básicas que api.php, solo en memoria.
   Con window.SOLO_PLAN enseña únicamente el plan (contenido.json lleva solo las ideas), sin barra de prueba. */
{
const PL = window.SOLO_PLAN;
let rol = "clienta", datos, eventos = [], material = [], n = 0; const vivos = {}, ya = () => Math.floor(Date.now() / 1000);
const lee = Promise.all(["contenido.json", ...(PL ? [] : ["fotos.json"])].map(f => fetch(f).then(r => r.json()))).then(([d, fotos = {}]) => {
  for (const [r, b] of Object.entries(fotos)) vivos[r] = URL.createObjectURL(new Blob([Uint8Array.from(atob(b), c => c.charCodeAt(0))], { type: "image/jpeg" }));
  datos = d.map(p => ({ ...p, estado: PL ? "plan" : "revision", version: 1 })); });
const ev = (pieza, tipo, texto, version) => eventos.push({ id: ++n, pieza, rol, tipo, texto, version, cuando: ya() });
window.PORTAL_DEMO = {
  async pide(a, d = {}) {
    await lee; const p = datos.find(x => x.id === d.id), f = t => { throw Error(t); };
    if (a === "datos") return structuredClone({ rol, nombre: PL?.nombre || "", piezas: datos.filter(x => rol === "estudio" || x.estado !== "borrador").sort((x, y) => x.fecha.localeCompare(y.fecha)), eventos, material, ajustes: {} });
    if (a === "plan") { if (PL) f("Esto es una muestra. En tu portal nos llegará al momento."); ev("plan-" + d.mes, d.que === "aprobar" ? "plan_ok" : "mensaje", d.texto, 1); return { ok: 1 }; }
    if (a === "decidir") { p.estado = d.que === "aprobar" ? "aprobado" : "cambios"; ev(p.id, p.estado, d.texto, p.version); }
    else if (a === "comentar") ev(p.id, "mensaje", d.texto, p.version);
    else if (a === "estado") { p.estado = d.estado; ev(p.id, d.estado, "", p.version); }
    else if (a === "guardar") { const g = d.pieza; g.titulo || f("Falta el título."); const v = datos.findIndex(x => x.id === g.id);
      if (v < 0) { g.id = "nueva-" + ++n; datos.push({ ...g, estado: "borrador", version: 1 }); } else { const e = datos[v].estado; datos[v] = { ...g, version: g.version + 1, estado: ["borrador", "publicado"].includes(e) ? e : "revision" }; if (e !== "borrador") ev(g.id, "version", "", g.version + 1); } return { id: g.id }; }
    else if (a === "borrar") datos = datos.filter(x => x !== p); else if (a === "quitar") material = material.filter(m => m.id !== d.id);
    else if (a === "salir" || a === "ajustes") f("En la vista previa esta opción no está activa.");
    return { ok: 1 };
  },
  async sube(f, d, avance) { if (PL) throw Error("Esto es una muestra. Los archivos se suben en tu portal."); const ruta = "demo-" + ++n + "." + f.name.split(".").pop().toLowerCase(); vivos[ruta] = URL.createObjectURL(f); avance(1); if (!d.para) material.unshift({ id: n, nombre: f.name, ruta, tam: f.size, carpeta: d.carpeta, rol, cuando: ya() }); return { ruta }; },
  url: r => vivos[r] || "media/" + r.replace("2027-01/", "")
};
const b = document.createElement("div"); b.className = "demo"; if (!PL) document.body.prepend(b);
const pinta = () => { b.innerHTML = `<span>Vista previa: lo que pruebes aquí no se guarda.</span><span>Ver como <button data-r="clienta" aria-pressed="${rol === "clienta"}">Clienta</button> <button data-r="estudio" aria-pressed="${rol === "estudio"}">Estudio</button></span>`;
  b.querySelectorAll("button").forEach(x => x.onclick = () => { rol = x.dataset.r; pinta(); PORTAL_CARGA(); }); };
pinta();
}
