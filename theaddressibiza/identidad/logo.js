/* Logos de THE ADDRESS IBIZA — las tres propuestas se dibujan con texto + tipografías web,
   así se pueden exportar a cualquier tamaño (ver piezas.html y exportar.js). */
const OPCIONES = {
  a: {
    nombre: "A · Signature",
    lema: "Tu logo, depurado",
    oscuro: "#5a1418", claro: "#efe3da", acento: "#b08d6e",
    fondoAvatar: "#5a1418", tintaAvatar: "#efe3da",
    tipos: "Italiana · Herr Von Muellerhoff · Montserrat",
    colores: [["Granate", "#5a1418"], ["Crema", "#efe3da"], ["Arena", "#b08d6e"], ["Blanco roto", "#f8f4ef"]]
  },
  b: {
    nombre: "B · Private Office",
    lema: "Sobria, institucional",
    oscuro: "#72182b", claro: "#f6f2eb", acento: "#d3c6b8",
    fondoAvatar: "#72182b", tintaAvatar: "#f6f2eb",
    tipos: "Italiana · Montserrat",
    colores: [["Burdeos dossier", "#72182b"], ["Crema", "#f6f2eb"], ["Piedra", "#d3c6b8"], ["Gris cálido", "#5f5a55"]]
  },
  c: {
    nombre: "C · Piedra & Mar",
    lema: "Mediterránea, atemporal",
    oscuro: "#1f2b33", claro: "#ebe5da", acento: "#a8916f",
    fondoAvatar: "#1f2b33", tintaAvatar: "#ebe5da",
    tipos: "Cormorant Garamond · Montserrat",
    colores: [["Azul noche", "#1f2b33"], ["Piedra", "#ebe5da"], ["Arena", "#a8916f"], ["Cal", "#f7f4ee"]]
  }
};

const FUENTES_LOGO = "https://fonts.googleapis.com/css2?family=Italiana&family=Herr+Von+Muellerhoff&family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300&family=Montserrat:wght@300;400;500&display=swap";

const CSS_LOGO = `
.lg { display: inline-flex; flex-direction: column; align-items: center; line-height: 1; color: inherit; white-space: nowrap; }
.lg span { display: block; }
/* A · Signature */
.lg-a .the  { font-family: "Italiana", serif; font-size: .34em; letter-spacing: .42em; margin-right: -.42em; margin-bottom: .28em; }
.lg-a .addr { font-family: "Italiana", serif; font-size: 1em; letter-spacing: .015em; }
.lg-a .ibz  { font-family: "Herr Von Muellerhoff", cursive; font-size: 1.05em; margin-top: -.08em; margin-left: .62em; }
.lg-a.horiz { flex-direction: row; align-items: baseline; gap: .26em; }
.lg-a.horiz .the { font-size: .62em; letter-spacing: .14em; margin: 0; }
.lg-a.horiz .addr { font-size: .62em; letter-spacing: .14em; }
.lg-a.horiz .ibz { font-size: .72em; margin: 0 0 0 .08em; }
/* B · Private Office */
.lg-b .addr { font-family: "Italiana", serif; font-size: 1em; letter-spacing: .16em; margin-right: -.16em; }
.lg-b .regla { width: 2.6em; height: max(1px, .018em); background: currentColor; opacity: .55; margin: .42em 0 .36em; }
.lg-b .ibz  { font-family: "Montserrat", sans-serif; font-weight: 300; font-size: .22em; letter-spacing: .72em; margin-right: -.72em; }
.lg-b.apilado .addr { line-height: 1.04; text-align: center; }
.lg-b.horiz { flex-direction: row; align-items: center; gap: .5em; }
.lg-b.horiz .addr { font-size: .62em; }
.lg-b.horiz .regla { width: max(1px, .018em); height: .7em; margin: 0; }
.lg-b.horiz .ibz { font-size: .2em; }
/* C · Piedra & Mar */
.lg-c .addr { font-family: "Cormorant Garamond", serif; font-weight: 300; font-size: 1em; letter-spacing: .2em; margin-right: -.2em; }
.lg-c .sub  { display: flex !important; align-items: center; gap: .9em; font-family: "Montserrat", sans-serif; font-weight: 400; font-size: .17em; letter-spacing: .55em; margin-top: 1.5em; }
.lg-c .sub i { display: block; width: 3.4em; height: max(1px, .1em); background: currentColor; opacity: .5; }
.lg-c .sub b { font-weight: 400; margin-right: -.55em; }
.lg-c.horiz .addr { font-size: .62em; }
.lg-c.dos .addr { line-height: 1.12; text-align: center; }
.lg-c.horiz { flex-direction: row; align-items: center; gap: .55em; }
.lg-c.horiz .sub { margin: 0; font-size: .15em; }
.lg-c.horiz .sub i:first-child { display: none; }
/* Monogramas (avatar pequeño, favicon, sello) */
.mono { display: inline-flex; align-items: center; justify-content: center; width: 1em; height: 1em; border-radius: 50%; border: max(1px, .012em) solid currentColor; }
.mono span { line-height: 1; }
.mono-a span { font-family: "Italiana", serif; font-size: .56em; transform: translateY(.03em); }
.mono-b span { font-family: "Montserrat", sans-serif; font-weight: 300; font-size: .34em; letter-spacing: .14em; margin-right: -.14em; }
.mono-c span { font-family: "Cormorant Garamond", serif; font-style: italic; font-weight: 300; font-size: .6em; }
`;

/* tipo: "apilado" (principal), "horiz" (cabeceras, firma) o "mono" (monograma) */
function crearLogo(op, tipo = "apilado") {
  const d = document.createElement("div");
  if (tipo === "mono") {
    d.className = "mono mono-" + op;
    d.innerHTML = op === "a" ? "<span>A</span>" : op === "b" ? "<span>TA</span>" : "<span>A</span>";
    return d;
  }
  d.className = "lg lg-" + op + " " + tipo;
  if (op === "a") d.innerHTML = '<span class="the">THE</span><span class="addr">ADDRESS</span><span class="ibz">Ibiza</span>';
  if (op === "b") d.innerHTML = tipo === "horiz"
    ? '<span class="addr">THE ADDRESS</span><span class="regla"></span><span class="ibz">IBIZA</span>'
    : '<span class="addr">THE<br>ADDRESS</span><span class="regla"></span><span class="ibz">IBIZA</span>';
  if (op === "c" && tipo === "dos") d.innerHTML = '<span class="addr">THE<br>ADDRESS</span><span class="sub"><i></i><b>IBIZA</b><i></i></span>';
  else if (op === "c") d.innerHTML = tipo === "horiz"
    ? '<span class="addr">THE ADDRESS</span><span class="sub"><i></i><b>IBIZA</b></span>'
    : '<span class="addr">THE ADDRESS</span><span class="sub"><i></i><b>IBIZA</b><i></i></span>';
  return d;
}

function cargarEstilosLogo() {
  if (!document.querySelector("link[data-fuentes-logo]")) {
    const l = document.createElement("link"); l.rel = "stylesheet"; l.href = FUENTES_LOGO; l.dataset.fuentesLogo = ""; document.head.appendChild(l);
  }
  const s = document.createElement("style"); s.textContent = CSS_LOGO; document.head.appendChild(s);
}
