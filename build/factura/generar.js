// Escribe la factura en PDF a partir de datos.json.
//   node build/factura/generar.js            -> dist/factura-dominio.pdf
//   node build/factura/generar.js borrador   -> además marca «BORRADOR» al fondo
//
// El diseño es el de las facturas que Neris Studio ya emite: azul #111B82,
// amarillo #FBC729, la marca arriba a la derecha y la caja de pago abajo a la
// izquierda. La marca (marca.png) y los colores salen de una de esas facturas.
//
// Las cuentas las hace el guion y no la mano. En la factura 0085 el subtotal
// y el IVA estaban mal tecleados —cuadraba solo el total—, y es justo el tipo
// de cosa que no debería depender de que nadie sume bien a las ocho de la
// tarde. Si queda algún dato por rellenar, sale marcado en el PDF y se avisa
// por consola, para que no se mande a medias.
const { chromium } = require('playwright');
const fs = require('fs'), path = require('path');

const RAIZ = path.resolve(__dirname, '../..');
const D = JSON.parse(fs.readFileSync(path.join(__dirname, 'datos.json'), 'utf8'));
const BORRADOR = process.argv[2] === 'borrador';
const MARCA = 'data:image/png;base64,' +
  fs.readFileSync(path.join(__dirname, 'marca.png')).toString('base64');

const FALTA = 'RELLENAR';
const pendientes = [];
const esc = (s) => String(s).replace(/[&<>]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;' }[c]));
const v = (valor, donde) => {
  if (valor === FALTA) { pendientes.push(donde); return `<span class="falta">${FALTA}</span>`; }
  return esc(valor);
};
const eur = (n) => n.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '€';

// --- cuentas ---------------------------------------------------------------
let base = 0, completo = true;
for (const l of D.lineas) {
  if (l.base === FALTA) completo = false; else base += Number(l.base);
}
const cuotaIva  = base * D.iva / 100;
const retencion = base * D.irpf / 100;
const total     = base + cuotaIva - retencion;
const imp = (n) => completo ? eur(n) : '<span class="falta">—</span>';

const filas = D.lineas.map(l => `
      <tr>
        <td>${l.concepto.map((t, i) =>
            `<div class="${i ? 'sub' : 'princ'}">${esc(t)}</div>`).join('')}</td>
        <td class="precio">${l.base === FALTA
            ? v(l.base, 'el importe (lo que cargó el banco en euros)')
            : eur(Number(l.base))}</td>
      </tr>`).join('');

const html = `<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Factura</title>
<style>
  @page { size: A4; margin: 18mm 16mm; }
  * { box-sizing: border-box; margin: 0; }
  :root { --azul: #111B82; --amarillo: #FBC729; }
  body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; font-size: 10pt;
         line-height: 1.45; color: #111; -webkit-print-color-adjust: exact; }

  .alto { display: flex; justify-content: space-between; align-items: flex-start; gap: 20pt; }
  .rotulo { font-size: 34pt; font-weight: 700; letter-spacing: .14em; color: var(--azul);
            line-height: 1; }
  .emisor { text-align: right; font-size: 9pt; color: #111; }
  .emisor img { width: 34pt; height: 34pt; margin-bottom: 7pt; }
  .num { color: var(--azul); font-weight: 700; margin-top: 14pt; }
  .fecha { color: var(--azul); font-size: 9pt; }

  .cliente { margin-top: 10pt; max-width: 78mm; color: var(--azul); font-size: 10pt; }
  .cliente b { color: #111; }

  table { width: 100%; border-collapse: collapse; margin-top: 34pt; }
  th { font-size: 9pt; font-weight: 700; color: var(--azul); text-align: right;
       padding-bottom: 5pt; border-bottom: 1.2px solid var(--amarillo); }
  th.c { text-align: left; border-bottom: 1.2px solid var(--amarillo); }
  td { padding: 11pt 0; border-bottom: 1.2px solid var(--amarillo); vertical-align: middle; }
  td.precio { text-align: right; color: var(--azul); white-space: nowrap;
              border-left: 1.2px solid var(--amarillo); padding-left: 14pt; width: 34mm; }
  .princ { } .sub { font-size: 8.5pt; color: #4a4a4a; margin-top: 1pt; }

  .totales { width: 86mm; margin: 26pt 0 0 auto; font-size: 10pt; }
  .totales .fila { display: flex; border-bottom: 1.2px solid var(--amarillo); }
  .totales .fila > span { padding: 7pt 10pt; }
  .totales .et { flex: 1; color: var(--azul); font-weight: 700; }
  .totales .im { width: 36mm; text-align: center; border-left: 1.2px solid var(--amarillo);
                 color: var(--azul); }
  .totales .iva .et { font-weight: 400; text-align: center; }
  .totales .tot { background: var(--amarillo); border: 0; font-weight: 700; }
  .totales .tot .et, .totales .tot .im { color: var(--azul); border-left-color: rgba(17,27,130,.25); }

  .pago { margin-top: 42pt; display: flex; align-items: flex-start; gap: 16pt; }
  .pago .caja { background: var(--azul); color: #fff; font-style: italic; font-weight: 600;
                padding: 7pt 14pt; font-size: 10pt; white-space: nowrap; }
  .pago .cuenta { padding-top: 7pt; font-size: 9.5pt; }
  .pago .cuenta b { color: var(--azul); }
  .pago .forma { margin-top: 20pt; font-size: 9pt; color: #333; }

  .falta { background: #ffe0e0; color: #b3001b; font-weight: 700; padding: 0 4pt;
           border-radius: 2pt; letter-spacing: .04em; }
  .marca-borrador { position: fixed; top: 44%; left: 0; right: 0; text-align: center;
                    font-size: 74pt; letter-spacing: .22em; color: rgba(17,27,130,.07);
                    font-weight: 700; transform: rotate(-16deg); }
</style></head><body>
${BORRADOR ? '<div class="marca-borrador">BORRADOR</div>' : ''}

<div class="alto">
  <div>
    <div class="rotulo">FACTURA</div>
    <div class="cliente">
      <b>Cliente:</b><br>
      ${esc(D.cliente.nombre)}<br>
      ${esc(D.cliente.nif)}<br>
      ${D.cliente.direccion.map(esc).join('<br>')}
    </div>
  </div>
  <div class="emisor">
    <img src="${MARCA}" alt="">
    <div>${esc(D.emisor.nombre)}</div>
    <div>${esc(D.emisor.nif)}</div>
    <div>${D.emisor.direccion.map(esc).join('<br>')}</div>
    <div class="num">FACTURA ${v(D.numero, 'el número de factura (el siguiente de la serie)')}</div>
    <div class="fecha">Fecha: ${esc(D.fecha)}</div>
  </div>
</div>

<table>
  <thead><tr><th class="c"></th><th>Precio</th></tr></thead>
  <tbody>${filas}
  </tbody>
</table>

<div class="totales">
  <div class="fila"><span class="et">SUBTOTAL</span><span class="im">${imp(base)}</span></div>
  <div class="fila iva"><span class="et">IVA ${D.iva}%</span><span class="im">${imp(cuotaIva)}</span></div>
  ${D.irpf ? `<div class="fila iva"><span class="et">RETENCIÓN IRPF ${D.irpf}%</span><span class="im">−${imp(retencion)}</span></div>` : ''}
  <div class="fila tot"><span class="et">TOTAL</span><span class="im">${imp(total)}</span></div>
</div>

<div class="pago">
  <div>
    <div class="caja">Datos de pago:</div>
    <div class="forma">${esc(D.formaPago)}</div>
  </div>
  <div class="cuenta"><b>Número de cuenta:</b> ${esc(D.cuenta)}</div>
</div>

</body></html>`;

(async () => {
  const salida = path.join(RAIZ, 'dist',
    BORRADOR ? 'factura-dominio-BORRADOR.pdf' : 'factura-dominio.pdf');
  fs.mkdirSync(path.join(RAIZ, 'dist'), { recursive: true });
  const b = await chromium.launch({ executablePath: '/opt/pw-browsers/chromium' });
  const p = await b.newPage();
  await p.setContent(html, { waitUntil: 'load' });
  await p.pdf({ path: salida, format: 'A4', printBackground: true });
  await b.close();

  console.log('  ' + path.relative(RAIZ, salida));
  if (pendientes.length) {
    console.log('\n  SIN RELLENAR (sale marcado en el PDF):');
    pendientes.forEach(x => console.log('    · ' + x));
    console.log('\n  Se edita build/factura/datos.json y se vuelve a ejecutar.');
  } else {
    console.log('\n  Completa.  Subtotal %s · IVA %s · Total %s', eur(base), eur(cuotaIva), eur(total));
  }
})();
