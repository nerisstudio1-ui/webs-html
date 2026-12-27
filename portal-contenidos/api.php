<?php
/* Portal de contenidos · Neris Studio. Una sola API: ?m=ruta sirve archivos; POST {a: accion} hace lo demás. */
declare(strict_types=1);
error_reporting(E_ALL); ini_set('display_errors', '0');
const PRIV = __DIR__ . '/privado';
const MEDIA = PRIV . '/media';
const TIPOS = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif', 'heic' => 'image/heic',
  'mp4' => 'video/mp4', 'mov' => 'video/quicktime', 'webm' => 'video/webm', 'mp3' => 'audio/mpeg', 'm4a' => 'audio/mp4', 'wav' => 'audio/wav',
  'pdf' => 'application/pdf', 'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'txt' => 'text/plain'];
const MAXIMO = 600 * 1024 * 1024;
const ESTADOS = ['borrador', 'plan', 'revision', 'cambios', 'aprobado', 'programado', 'publicado'];

function fin(array $d, int $c = 200): never { http_response_code($c); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); echo json_encode($d, JSON_UNESCAPED_UNICODE); exit; }
function falla(string $t, int $c = 400): never { fin(['error' => $t], $c); }
set_exception_handler(function (Throwable $e) { error_log((string)$e); falla('No se ha podido completar. Prueba otra vez en un momento.', 500); });

function bd(): PDO {
  static $b = null; if ($b) return $b;
  $b = new PDO('sqlite:' . PRIV . '/datos.sqlite', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
  $b->exec('PRAGMA busy_timeout=6000');
  $b->exec('CREATE TABLE IF NOT EXISTS piezas(id TEXT PRIMARY KEY, fecha TEXT, estado TEXT, version INTEGER, json TEXT);
    CREATE TABLE IF NOT EXISTS eventos(id INTEGER PRIMARY KEY, pieza TEXT, rol TEXT, tipo TEXT, texto TEXT, version INTEGER, cuando INTEGER);
    CREATE TABLE IF NOT EXISTS material(id INTEGER PRIMARY KEY, nombre TEXT, ruta TEXT, tam INTEGER, carpeta TEXT, rol TEXT, cuando INTEGER);
    CREATE TABLE IF NOT EXISTS ajustes(k TEXT PRIMARY KEY, v TEXT);
    CREATE TABLE IF NOT EXISTS intentos(ip TEXT, cuando INTEGER);');
  $b->beginTransaction();
  if (!$b->query("SELECT 1 FROM ajustes WHERE k='sembrado'")->fetch()) {
    $b->prepare("INSERT OR IGNORE INTO ajustes VALUES('sembrado',?)")->execute([(string)time()]);
    $ini = PRIV . '/inicial.json';
    if (is_file($ini)) foreach (json_decode(file_get_contents($ini), true) as $p) {
      $id = $p['id']; $e = $p['estado'] ?? 'plan'; unset($p['id'], $p['estado']);
      $b->prepare('INSERT OR IGNORE INTO piezas VALUES(?,?,?,1,?)')->execute([$id, $p['fecha'], $e, json_encode($p, JSON_UNESCAPED_UNICODE)]);
    }
  }
  $b->commit(); return $b;
}
function q(string $s, array $p = []): PDOStatement { $x = bd()->prepare($s); $x->execute($p); return $x; }
function ajuste(string $k): string { $r = q('SELECT v FROM ajustes WHERE k=?', [$k])->fetch(); if ($r) return $r['v']; $c = require __DIR__ . '/config.php'; return (string)($c[$k] ?? ''); }
function pon(string $k, string $v): void { q('INSERT INTO ajustes VALUES(?,?) ON CONFLICT(k) DO UPDATE SET v=excluded.v', [$k, $v]); }
function evento(string $p, string $rol, string $tipo, string $t, int $v): void { q('INSERT INTO eventos(pieza,rol,tipo,texto,version,cuando) VALUES(?,?,?,?,?,?)', [$p, $rol, $tipo, $t, $v, time()]); }
function pieza(string $id): array { $r = q('SELECT * FROM piezas WHERE id=?', [$id])->fetch(); if (!$r) falla('Esa publicación ya no existe.', 404); return $r; }
function aviso(string $a, string $asunto, string $t): void {
  $c = ajuste($a === 'estudio' ? 'correo_estudio' : 'correo_clienta'); if (!filter_var($c, FILTER_VALIDATE_EMAIL)) return;
  $h = preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
  @mail($c, '=?UTF-8?B?' . base64_encode($asunto) . '?=', $t, "From: portal@$h\r\nContent-Type: text/plain; charset=UTF-8");
}
// Lo que la clienta ve de una publicación que solo está en el plan: la idea, nunca el contenido.
function idea(array $p): array { return array_intersect_key($p, array_flip(['id', 'estado', 'version', 'fecha', 'hora', 'formato', 'pilar', 'titulo', 'objetivo', 'entrega'])); }
function reservado(string $ruta): bool { $o = false; foreach (q('SELECT estado,json FROM piezas') as $p) if (in_array($ruta, json_decode($p['json'], true)['medios'] ?? [], true)) { if (!in_array($p['estado'], ['borrador', 'plan'], true)) return false; $o = true; } return $o; }
function txt(mixed $v, int $max = 6000): string { return is_string($v) ? mb_substr(trim($v), 0, $max) : ''; }

/* ---------- Sesión ---------- */
if (!is_dir(PRIV . '/sesiones')) mkdir(PRIV . '/sesiones', 0700, true);
$dias = 30 * 86400; ini_set('session.gc_maxlifetime', (string)$dias); ini_set('session.use_strict_mode', '1'); session_save_path(PRIV . '/sesiones'); session_name('portal_tai');
session_set_cookie_params(['lifetime' => $dias, 'path' => rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/', 'httponly' => true, 'samesite' => 'Strict',
  'secure' => ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https']);
session_start();
$rol = $_SESSION['rol'] ?? null;
if ($rol && ($_SESSION['sello'] ?? '') !== sha1(ajuste('clave_' . $rol))) { $_SESSION = []; $rol = null; }   // cambiar la clave cierra las sesiones

/* ---------- Archivos ---------- */
if (isset($_GET['m'])) {
  if (!$rol) { http_response_code(403); exit; }
  session_write_close();
  $r = (string)$_GET['m']; $f = realpath(MEDIA . '/' . $r);
  if ($f && $rol !== 'estudio' && reservado(substr($f, strlen(realpath(MEDIA)) + 1))) { http_response_code(404); exit; }
  if (!$f || !str_starts_with($f, realpath(MEDIA) . '/') || !is_file($f)) { http_response_code(404); exit; }
  $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION)); $tipo = TIPOS[$ext] ?? 'application/octet-stream';
  if (isset($_GET['mini']) && in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
    $m = PRIV . '/mini/' . sha1($r) . '.jpg';
    if (!is_file($m) && ($d = @getimagesize($f)) && $d[0] * $d[1] < 40e6 && ($o = @imagecreatefromstring(file_get_contents($f)))) {
      if (!is_dir(dirname($m))) mkdir(dirname($m), 0700, true);
      $w = min(480, $d[0]); imagejpeg(imagescale($o, $w), $m, 80);
    }
    if (is_file($m)) { $f = $m; $tipo = 'image/jpeg'; }
  }
  $n = filesize($f); $a = 0; $z = $n - 1;
  header("Content-Type: $tipo"); header('Accept-Ranges: bytes'); header('Cache-Control: private, max-age=86400'); header('X-Content-Type-Options: nosniff');
  if (isset($_GET['bajar']) || !preg_match('#^(image|video|audio)/|pdf$#', $tipo)) header('Content-Disposition: attachment; filename*=UTF-8\'\'' . rawurlencode(txt($_GET['bajar'] ?? '', 120) ?: basename($f)));
  if (preg_match('/^bytes=(\d*)-(\d*)$/', $_SERVER['HTTP_RANGE'] ?? '', $x) && ($x[1] !== '' || $x[2] !== '')) {
    if ($x[1] === '') $a = max(0, $n - (int)$x[2]); else { $a = (int)$x[1]; if ($x[2] !== '') $z = min($z, (int)$x[2]); }
    if ($a > $z) { http_response_code(416); header("Content-Range: bytes */$n"); exit; }
    http_response_code(206); header("Content-Range: bytes $a-$z/$n");
  }
  header('Content-Length: ' . ($z - $a + 1)); while (ob_get_level()) ob_end_clean(); set_time_limit(0);
  $h = fopen($f, 'rb'); fseek($h, $a); $q = $z - $a + 1;
  while ($q > 0 && !feof($h) && !connection_aborted()) { $s = fread($h, min(262144, $q)); echo $s; flush(); $q -= strlen($s); }
  exit;
}

/* ---------- Acciones ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_PORTAL'] ?? '') !== '1') falla('Petición no válida.', 405);
$d = isset($_FILES['trozo']) ? $_POST : (json_decode(file_get_contents('php://input'), true) ?: []);
$a = (string)($d['a'] ?? '');

if ($a === 'entrar') {
  $ip = $_SERVER['REMOTE_ADDR'] ?? ''; q('DELETE FROM intentos WHERE cuando<?', [time() - 900]);
  if ((int)q('SELECT COUNT(*) n FROM intentos WHERE ip=?', [$ip])->fetch()['n'] >= 8) falla('Demasiados intentos. Espera quince minutos.', 429);
  $c = is_string($d['clave'] ?? null) ? $d['clave'] : '';
  foreach (['clienta', 'estudio'] as $r) if (password_verify($c, ajuste('clave_' . $r))) {
    session_regenerate_id(true); $_SESSION = ['rol' => $r, 'sello' => sha1(ajuste('clave_' . $r))]; q('DELETE FROM intentos WHERE ip=?', [$ip]); fin(['rol' => $r]);
  }
  q('INSERT INTO intentos VALUES(?,?)', [$ip, time()]); falla('La contraseña no es correcta.', 401);
}
if (!$rol) falla('Sesión cerrada.', 401);
$est = $rol === 'estudio';
$soloEstudio = function () use ($est) { if (!$est) falla('Solo el estudio puede hacer esto.', 403); };

switch ($a) {
  case 'salir': $_SESSION = []; session_destroy(); fin(['ok' => 1]);

  case 'datos':
    $ps = []; foreach (q('SELECT * FROM piezas ' . ($est ? '' : "WHERE estado<>'borrador' ") . 'ORDER BY fecha,id') as $r) $ps[] = ['id' => $r['id'], 'estado' => $r['estado'], 'version' => (int)$r['version']] + json_decode($r['json'], true);
    if (!$est) $ps = array_map(fn($p) => $p['estado'] === 'plan' ? idea($p) : $p, $ps);
    $ids = array_flip(array_column($ps, 'id'));
    $ev = array_values(array_filter(q('SELECT * FROM eventos ORDER BY id')->fetchAll(), fn($e) => isset($ids[$e['pieza']]) || str_starts_with($e['pieza'], 'plan-')));
    $aj = $est ? ['correo_estudio' => ajuste('correo_estudio'), 'correo_clienta' => ajuste('correo_clienta')] : null;
    fin(['rol' => $rol, 'nombre' => ajuste('nombre'), 'piezas' => $ps, 'eventos' => $ev, 'material' => q('SELECT * FROM material ORDER BY id DESC')->fetchAll(), 'ajustes' => $aj]);

  case 'plan':   // respuesta de la clienta al plan del mes
    if ($est) falla('La respuesta al plan es solo de la clienta.', 403);
    $m = (string)($d['mes'] ?? ''); if (!preg_match('/^\d{4}-\d\d$/', $m) || !q("SELECT 1 FROM piezas WHERE estado<>'borrador' AND fecha LIKE ?", [$m . '%'])->fetch()) falla('Ese plan ya no existe.', 404);
    $ok = ($d['que'] ?? '') === 'aprobar'; $t = txt($d['texto'] ?? ''); if (!$ok && $t === '') falla('Escribe tu comentario.');
    evento('plan-' . $m, $rol, $ok ? 'plan_ok' : 'mensaje', $t, 1); aviso('estudio', $ok ? 'Ha aprobado el plan del mes' : 'Comentario sobre el plan del mes', $ok ? "Ha aprobado el plan de $m." : $t); fin(['ok' => 1]);

  case 'decidir':
    if ($est) falla('La aprobación es solo de la clienta.', 403);
    $ok = ($d['que'] ?? '') === 'aprobar'; $t = txt($d['texto'] ?? '');
    if (!$ok && $t === '') falla('Escribe qué quieres cambiar.');
    bd()->exec('BEGIN IMMEDIATE'); $p = pieza((string)$d['id']);
    if ((int)$p['version'] !== (int)($d['version'] ?? 0)) { bd()->exec('ROLLBACK'); falla('El estudio acaba de actualizar esta publicación. Mira la versión nueva.', 409); }
    if (!in_array($p['estado'], $ok ? ['revision', 'cambios'] : ['revision', 'cambios', 'aprobado'], true)) { bd()->exec('ROLLBACK'); falla('Esta publicación ya no admite cambios desde aquí. Escríbenos un mensaje.', 409); }
    q('UPDATE piezas SET estado=? WHERE id=?', [$ok ? 'aprobado' : 'cambios', $p['id']]); evento($p['id'], $rol, $ok ? 'aprobado' : 'cambios', $t, (int)$p['version']); bd()->exec('COMMIT');
    $ti = json_decode($p['json'], true)['titulo'];
    aviso('estudio', ($ok ? 'Aprobada: ' : 'Pide cambios: ') . $ti, ($ok ? "Ha aprobado «{$ti}»." : "Cambios en «{$ti}»:\n\n$t")); fin(['ok' => 1]);

  case 'comentar':
    $p = pieza((string)$d['id']); $t = txt($d['texto'] ?? ''); if ($t === '') falla('Escribe el mensaje.');
    if (!$est && $p['estado'] === 'borrador') falla('Esa publicación ya no existe.', 404);
    evento($p['id'], $rol, 'mensaje', $t, (int)$p['version']); aviso($est ? 'clienta' : 'estudio', 'Mensaje en «' . json_decode($p['json'], true)['titulo'] . '»', $t); fin(['ok' => 1]);

  case 'guardar': $soloEstudio();
    $n = $d['pieza'] ?? []; $j = [];
    foreach (['fecha', 'hora', 'formato', 'pilar', 'titulo', 'objetivo', 'nota', 'es', 'en', 'tags', 'alt', 'sticker', 'audio', 'entrega'] as $k) $j[$k] = txt($n[$k] ?? '');
    if ($j['titulo'] === '') falla('Falta el título.');
    if (!preg_match('/^\d{4}-\d\d-\d\d$/', $j['fecha']) || !strtotime($j['fecha'])) falla('La fecha no es válida.');
    if (!preg_match('/^(\d{4}-\d\d-\d\d)?$/', $j['entrega'])) falla('La fecha límite no es válida.');
    if (!in_array($j['formato'], ['post', 'carrusel', 'reel', 'story'], true)) falla('Elige un formato.');
    $j['medios'] = array_slice(array_values(array_filter(array_map(fn($m) => txt($m, 200), (array)($n['medios'] ?? [])), fn($m) => $m !== '' && !str_contains($m, '..') && is_file(MEDIA . '/' . $m))), 0, 20);
    $g = $n['guion'] ?? null; if (is_array($g) && !empty($g['escenas'])) $j['guion'] = ['duracion' => txt($g['duracion'] ?? '', 60), 'rodaje' => txt($g['rodaje'] ?? ''),
      'escenas' => array_map(fn($e) => array_map(fn($i) => txt($e[$i] ?? '', 1500), [0, 1, 2, 3]), array_slice((array)$g['escenas'], 0, 40))];
    $id = txt($n['id'] ?? '', 80);
    if ($id === '') { $id = 'p' . date('ymd') . '-' . bin2hex(random_bytes(3)); q('INSERT INTO piezas VALUES(?,?,?,1,?)', [$id, $j['fecha'], 'borrador', json_encode($j, JSON_UNESCAPED_UNICODE)]); fin(['id' => $id]); }
    bd()->exec('BEGIN IMMEDIATE'); $p = pieza($id);
    if ((int)$p['version'] !== (int)($n['version'] ?? 0)) { bd()->exec('ROLLBACK'); falla('Alguien la ha editado mientras tanto. Recarga para ver la última versión.', 409); }
    // Tocar algo ya aprobado obliga a aprobarlo otra vez.
    $e = in_array($p['estado'], ['borrador', 'plan', 'publicado'], true) ? $p['estado'] : 'revision';
    q('UPDATE piezas SET fecha=?,estado=?,version=version+1,json=? WHERE id=?', [$j['fecha'], $e, json_encode($j, JSON_UNESCAPED_UNICODE), $id]);
    if (!in_array($e, ['borrador', 'plan'], true)) evento($id, $rol, 'version', '', (int)$p['version'] + 1); bd()->exec('COMMIT'); fin(['id' => $id]);

  case 'estado': $soloEstudio();
    $e = (string)($d['estado'] ?? ''); $de = ['revision' => ['borrador', 'plan'], 'plan' => ['borrador'], 'borrador' => ['plan', 'revision', 'cambios'], 'programado' => ['aprobado'], 'aprobado' => ['programado'], 'publicado' => ['aprobado', 'programado']];
    bd()->exec('BEGIN IMMEDIATE'); $p = pieza((string)$d['id']);
    if (!in_array($p['estado'], $de[$e] ?? [], true)) { bd()->exec('ROLLBACK'); falla('Antes de programarla o publicarla tiene que estar aprobada.', 409); }
    q('UPDATE piezas SET estado=? WHERE id=?', [$e, $p['id']]); if ($e !== 'plan' && $e !== 'borrador') evento($p['id'], $rol, $e, '', (int)$p['version']); bd()->exec('COMMIT'); fin(['ok' => 1]);

  case 'borrar': $soloEstudio(); $p = pieza((string)$d['id']); if ($p['estado'] !== 'borrador') falla('Solo se pueden borrar los borradores.', 409);
    q('DELETE FROM piezas WHERE id=?', [$p['id']]); q('DELETE FROM eventos WHERE pieza=?', [$p['id']]); fin(['ok' => 1]);

  case 'trozo':
    $s = (string)($d['subida'] ?? ''); $i = (int)($d['i'] ?? -1); $total = (int)($d['total'] ?? 0); $nom = txt($d['nombre'] ?? '', 160); $ext = strtolower(pathinfo($nom, PATHINFO_EXTENSION));
    if (!preg_match('/^[a-f0-9]{16,40}$/', $s) || $i < 0 || $total < 1 || $i >= $total) falla('Subida no válida.');
    if (!isset(TIPOS[$ext])) falla('Ese tipo de archivo no se admite. Puedes subir fotos, vídeos, audios, PDF y Word.');
    if ($_FILES['trozo']['error'] !== UPLOAD_ERR_OK) falla('El archivo se ha cortado. Prueba otra vez.');
    if (!is_dir(PRIV . '/tmp')) mkdir(PRIV . '/tmp', 0700, true);
    foreach (glob(PRIV . '/tmp/*') as $v) if (filemtime($v) < time() - 86400) unlink($v);
    $t = PRIV . '/tmp/' . hash('sha256', session_id() . $s); $ya = (int)($_SESSION['sub'][$s] ?? 0);
    if ($i !== $ya) falla('El archivo se ha cortado. Prueba otra vez.', 409);
    if ((is_file($t) ? filesize($t) : 0) + $_FILES['trozo']['size'] > MAXIMO) { @unlink($t); falla('El archivo supera los 600 MB. Envíalo en partes más cortas.'); }
    if (file_put_contents($t, file_get_contents($_FILES['trozo']['tmp_name']), $i ? FILE_APPEND : 0) === false) falla('No queda espacio para guardar el archivo.', 507);
    $_SESSION['sub'][$s] = $i + 1; if ($i + 1 < $total) fin(['sigue' => $i + 1]);
    unset($_SESSION['sub'][$s]); $dir = date('Y-m'); if (!is_dir(MEDIA . "/$dir")) mkdir(MEDIA . "/$dir", 0700, true);
    $ruta = "$dir/" . bin2hex(random_bytes(10)) . ".$ext"; rename($t, MEDIA . "/$ruta");
    if ($est && ($d['para'] ?? '') === 'pieza') fin(['ruta' => $ruta]);
    q('INSERT INTO material(nombre,ruta,tam,carpeta,rol,cuando) VALUES(?,?,?,?,?,?)', [$nom, $ruta, filesize(MEDIA . "/$ruta"), txt($d['carpeta'] ?? '', 60) ?: 'Otros', $rol, time()]); fin(['ruta' => $ruta]);

  case 'quitar': $m = q('SELECT * FROM material WHERE id=?', [(int)($d['id'] ?? 0)])->fetch(); if (!$m) falla('Ese archivo ya no existe.', 404);
    if (!$est && $m['rol'] !== $rol) falla('Solo puedes quitar los archivos que has subido tú.', 403);
    foreach (q('SELECT json FROM piezas') as $p) if (in_array($m['ruta'], json_decode($p['json'], true)['medios'] ?? [], true)) falla('Ese archivo se está usando en una publicación.', 409);
    q('DELETE FROM material WHERE id=?', [$m['id']]); @unlink(MEDIA . '/' . $m['ruta']); fin(['ok' => 1]);

  case 'ajustes': $soloEstudio();
    foreach (['correo_estudio', 'correo_clienta'] as $k) { $v = txt($d[$k] ?? '', 200); if ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) falla('Revisa los correos.'); pon($k, $v); }
    foreach (['clienta', 'estudio'] as $r) { $v = (string)($d['clave_' . $r] ?? ''); if ($v === '') continue; if (strlen($v) < 10) falla('La contraseña debe tener al menos diez caracteres.');
      pon('clave_' . $r, password_hash($v, PASSWORD_DEFAULT)); if ($r === $rol) $_SESSION['sello'] = sha1(ajuste('clave_' . $r)); }
    fin(['ok' => 1]);
}
falla('Acción desconocida.');
