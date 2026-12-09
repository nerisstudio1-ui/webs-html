// Escribe la factura en PDF a partir de datos.json.
//   node build/factura/generar.js            -> dist/factura-dominio.pdf
//   node build/factura/generar.js borrador   -> además marca «BORRADOR» al fondo
//
// Los importes se calculan aquí y no a mano: una factura con las cuentas mal
// hay que rehacerla. Si algún dato sigue en RELLENAR, sale marcado en rojo y
// se imprime el aviso por consola, para que no se mande así sin querer.
const { chromium } = require('playwright');
const fs = require('fs'), path = require('path');

const RAIZ = path.resolve(__dirname, '../..');
const D = JSON.parse(fs.readFileSync(path.join(__dirname, 'datos.json'), 'utf8'));
const BORRADOR = process.argv[2] === 'borrador';

const FALTA = 'RELLENAR';
const pendientes = [];
const v = (valor, donde) => {
  if (valor === FALTA) { pendientes.push(donde); return `<span class="falta">${FALTA}</span>`; }
  return escapar(valor);
};
const escapar = (s) => String(s).replace(/[&<>]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;' }[c]));
const eur = (n) => n.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';

// --- cuentas ---------------------------------------------------------------
let base = 0, basesConocidas = true;
for (const l of D.lineas) {
  if (l.base === FALTA) basesConocidas = false;
  else base += Number(l.base);
}
const cuotaIva  = base * D.iva / 100;
const retencion = base * D.irpf / 100;
const total     = base + cuotaIva - retencion;
const imp = (n) => basesConocidas ? eur(n) : `<span class="falta">—</span>`;

const filas = D.lineas.map(l => `
      <tr>
        <td>
          <div class="concepto">${escapar(l.concepto)}</div>
          <div class="detalle">${escapar(l.detalle)}</div>
        </td>
        <td class="num">${l.base === FALTA ? v(l.base, 'el importe de «' + l.concepto + '»') : eur(Number(l.base))}</td>
      </tr>`).join('');

const html = `<!doctype html><html lang="es"><head><meta charset="utf-8">
<title>Factura</title>
<style>
  @page { size: A4; margin: 20mm 18mm; }
  * { box-sizing: border-box; margin: 0; }
  body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; font-size: 10pt;
         line-height: 1.55; color: #1b1c1e; -webkit-print-color-adjust: exact; }
  .cabecera { display: flex; justify-content: space-between; align-items: flex-start;
              border-bottom: 2px solid #1b1c1e; padding-bottom: 12pt; margin-bottom: 20pt; }
  .emisor-nombre { font-size: 16pt; font-weight: 600; letter-spacing: -.01em; }
  .emisor-datos { font-size: 8.5pt; color: #55585c; margin-top: 3pt; }
  .titulo { text-align: right; }
  .titulo h1 { font-size: 20pt; font-weight: 300; letter-spacing: .14em;
               text-transform: uppercase; }
  .titulo dl { font-size: 9pt; margin-top: 6pt; }
  .titulo dl div { display: flex; gap: 10pt; justify-content: flex-end; }
  .titulo dt { color: #55585c; }
  .titulo dd { font-weight: 600; min-width: 95pt; text-align: left; }

  .partes { display: flex; gap: 24pt; margin-bottom: 22pt; }
  .parte { flex: 1; }
  .parte h2 { font-size: 7.5pt; letter-spacing: .16em; text-transform: uppercase;
              color: #55585c; font-weight: 600; margin-bottom: 5pt; }
  .parte .nombre { font-weight: 600; }
  .parte p { font-size: 9pt; color: #33363a; }

  table { width: 100%; border-collapse: collapse; }
  th { font-size: 7.5pt; letter-spacing: .16em; text-transform: uppercase; color: #55585c;
       text-align: left; border-bottom: 1px solid #1b1c1e; padding-bottom: 5pt; }
  th.num, td.num { text-align: right; white-space: nowrap; }
  td { padding: 10pt 0; border-bottom: 1px solid #e3e4e6; vertical-align: top; }
  .concepto { font-weight: 600; }
  .detalle { font-size: 8.5pt; color: #55585c; margin-top: 2pt; max-width: 118mm; }

  .totales { margin-top: 14pt; margin-left: auto; width: 74mm; font-size: 9.5pt; }
  .totales div { display: flex; justify-content: space-between; padding: 3pt 0; }
  .totales .total { border-top: 1.5px solid #1b1c1e; margin-top: 5pt; padding-top: 7pt;
                    font-size: 12pt; font-weight: 600; }

  .pie { margin-top: 26pt; padding-top: 10pt; border-top: 1px solid #e3e4e6;
         font-size: 8.5pt; color: #55585c; }
  .pie h3 { font-size: 7.5pt; letter-spacing: .16em; text-transform: uppercase;
            color: #55585c; margin-bottom: 3pt; }
  .pie .bloque + .bloque { margin-top: 10pt; }

  .falta { background: #ffe4e4; color: #b3001b; font-weight: 700; padding: 0 3pt;
           border-radius: 2pt; letter-spacing: .04em; }
  .marca-borrador { position: fixed; top: 46%; left: 0; right: 0; text-align: center;
                    font-size: 76pt; letter-spacing: .22em; color: rgba(27,28,30,.07);
                    font-weight: 700; transform: rotate(-16deg); }
</style></head><body>
${BORRADOR ? '<div class="marca-borrador">BORRADOR</div>' : ''}

<div class="cabecera">
  <div>
    <div class="emisor-nombre">${escapar(D.emisor.nombre)}</div>
    <div class="emisor-datos">${escapar(D.emisor.email)} · ${escapar(D.emisor.telefono)}</div>
  </div>
  <div class="titulo">
    <h1>Factura</h1>
    <dl>
      <div><dt>Número</dt><dd>${v(D.numero, 'el número de factura')}</dd></div>
      <div><dt>Fecha</dt><dd>${escapar(D.fecha)}</dd></div>
    </dl>
  </div>
</div>

<div class="partes">
  <div class="parte">
    <h2>Emisor</h2>
    <p class="nombre">${escapar(D.emisor.nombre)}</p>
    <p>NIF ${v(D.emisor.nif, 'el NIF de Neris Studio')}</p>
    <p>${escapar(D.emisor.direccion)}</p>
  </div>
  <div class="parte">
    <h2>Cliente</h2>
    <p class="nombre">${escapar(D.cliente.nombre)}</p>
    <p>NIF ${escapar(D.cliente.nif)}</p>
    <p>${escapar(D.cliente.direccion)}</p>
  </div>
</div>

<table>
  <thead><tr><th>Concepto</th><th class="num">Base imponible</th></tr></thead>
  <tbody>${filas}
  </tbody>
</table>

<div class="totales">
  <div><span>Base imponible</span><span>${imp(base)}</span></div>
  <div><span>IVA ${D.iva} %</span><span>${imp(cuotaIva)}</span></div>
  ${D.irpf ? `<div><span>Retención IRPF ${D.irpf} %</span><span>−${imp(retencion)}</span></div>` : ''}
  <div class="total"><span>Total</span><span>${imp(total)}</span></div>
</div>

<div class="pie">
  <div class="bloque">
    <h3>Forma de pago</h3>
    ${v(D.pago, 'la forma de pago (cuenta o Bizum)')}
  </div>
  <div class="bloque">${escapar(D.nota)}</div>
</div>

</body></html>`;

(async () => {
  const salida = path.join(RAIZ, 'dist', BORRADOR ? 'factura-dominio-BORRADOR.pdf' : 'factura-dominio.pdf');
  fs.mkdirSync(path.join(RAIZ, 'dist'), { recursive: true });
  const b = await chromium.launch({ executablePath: '/opt/pw-browsers/chromium' });
  const p = await b.newPage();
  await p.setContent(html, { waitUntil: 'load' });
  await p.pdf({ path: salida, format: 'A4', printBackground: true });
  await b.close();

  console.log('  ' + path.relative(RAIZ, salida));
  if (pendientes.length) {
    console.log('\n  SIN RELLENAR (sale marcado en rojo en el PDF):');
    pendientes.forEach(p => console.log('    · ' + p));
    console.log('\n  Se edita build/factura/datos.json y se vuelve a ejecutar.');
  } else {
    console.log('\n  Completa. Base %s · IVA %s · Total %s', eur(base), eur(cuotaIva), eur(total));
  }
})();
