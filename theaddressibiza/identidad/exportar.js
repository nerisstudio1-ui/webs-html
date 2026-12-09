// Genera los PNG del kit de logos para las tres propuestas.
// Uso (desde la carpeta identidad/):  node exportar.js
const { chromium } = require("playwright");
const fs = require("fs");
const path = require("path");

const PIEZAS = ["avatar", "avatar-claro", "monograma", "logo-claro", "logo-oscuro", "logo-blanco",
  "horizontal-claro", "horizontal-oscuro", "firma", "banner-linkedin", "portada-facebook"];
const TRANSPARENTES = new Set(["logo-claro", "logo-oscuro", "logo-blanco", "horizontal-claro", "horizontal-oscuro", "firma"]);

(async () => {
  const b = await chromium.launch();
  const p = await b.newPage({ viewport: { width: 3000, height: 1600 } });
  for (const op of ["a", "b", "c"]) {
    const dir = path.join(__dirname, "kit", op);
    fs.mkdirSync(dir, { recursive: true });
    for (const pieza of PIEZAS) {
      await p.goto("file://" + path.join(__dirname, "piezas.html") + `?op=${op}&pieza=${pieza}`, { waitUntil: "networkidle" });
      await p.waitForSelector("body[data-listo]");
      const el = await p.$("#lienzo");
      await el.screenshot({ path: path.join(dir, pieza + ".png"), omitBackground: TRANSPARENTES.has(pieza) });
    }
    console.log("kit/" + op + " listo");
  }
  await b.close();
})();
