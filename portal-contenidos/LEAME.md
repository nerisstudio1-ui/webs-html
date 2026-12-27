# Portal de contenidos

Un espacio privado donde la clienta revisa, comenta y aprueba cada publicación antes de subirla. PHP 8 con SQLite, sin dependencias.

## Instalarlo
1. Cree una carpeta o un subdominio en el hosting, por ejemplo `address.sudominio.com`, con HTTPS y PHP 8.1 o superior.
2. Suba dentro **todo** el contenido de la carpeta `portal`, incluidos los archivos ocultos `.htaccess` y `.user.ini`.
3. Abra la dirección y entre con la clave del estudio. Si aparece un aviso rojo, el hosting no está protegiendo la carpeta `privado`: no comparta el enlace hasta resolverlo.
4. En Ajustes, ponga los correos para los avisos y, si quiere, cambie las claves.

## Uso
- Una publicación nueva empieza en **Borrador**: la clienta no la ve hasta que se envía a revisión.
- Solo la clienta aprueba. Si el estudio edita algo aprobado, vuelve a revisión.
- El portal no publica en Instagram: se descargan las imágenes, se copia el texto y se marca como programada o publicada.
- Copia de seguridad: descargue la carpeta `privado` de vez en cuando.

`demo.js` solo sirve para la vista previa sin servidor.
