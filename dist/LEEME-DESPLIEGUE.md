# DESPLIEGUE EN CPANEL · toto.juanjui.pe

Paquete listo para publicar **MOTOPART TOTO** en el subdominio `https://toto.juanjui.pe` de un hosting Linux con cPanel.

> **Nuevo despliegue actualizado.** Incluye WordPress 7.2, tema **1.5.2** y plugin **1.5.1**, la base de datos con el catálogo Yamaha de 30 motos y precios en USD, y todos los medios (incluido `1121.mp4` y las imágenes nuevas de los modelos).
>
> **Novedades principales de esta versión:**
> - Un solo botón flotante de WhatsApp; se quitaron los botones de WhatsApp repetidos en las páginas.
> - Tipografía de marca: Estricta (títulos) y Roboto (texto y precios), igual que Yamaha Motor Perú.
> - Catálogo con las 7 categorías de Yamaha (Scooter, Street, Todo Terreno, MT Series, Super Sport, Super Touring, Cross / Enduro) y 30 motos.
> - Precio en dólares (`US$ 7,699`) en catálogo y ficha; no se muestran soles ni TCR.
> - Panel **Motopart Toto → Catálogo Yamaha** para revisar novedades, importar modelos nuevos y aplicar cambios de precio.
> - La sección **«Personalización»** quedó oculta del menú y del Home; se puede reactivar en **Configuración general → Secciones visibles del Home**.
> - **Imágenes de producto sin recortes:** las tarjetas del catálogo, la ficha y la galería muestran la moto completa aunque las fotos de Yamaha tengan proporciones distintas.

## Contenido del paquete

| Archivo | Uso |
| --- | --- |
| `motopart-toto-web.zip` | WordPress 7.2 completo + tema `motopart-toto` 1.5.2 + plugin `motopart-core` 1.5.1 + `wp-config.php` de producción con marcadores (sin medios). |
| `motopart-toto-uploads.zip` | Carpeta `wp-content/uploads` completa con imágenes, PDF y vídeos (incluye las imágenes nuevas del catálogo, ~397 MB). |
| `motopart-toto-database.sql` | Base de datos ya migrada a `https://toto.juanjui.pe` (30 motos, precios USD, ajustes y contenido). |
| `LEEME-DESPLIEGUE.md` | Esta guía. |
| `CHECKSUMS-SHA256.txt` | Huellas SHA-256 para comprobar los archivos. |

---

## Reemplazo de una instalación existente

Si ya hay una versión publicada en `toto.juanjui.pe` y vas a reemplazarla por este paquete:

1. Haz un respaldo completo desde cPanel (**Backup** / **Backup Wizard**) de archivos y base de datos.
2. En **Administrador de archivos**, elimina todo el contenido de la carpeta raíz del subdominio. No borres la carpeta raíz que creó cPanel.
3. En **Bases de datos MySQL**, elimina la base de datos anterior y crea una nueva (con un usuario nuevo o el mismo, con **ALL PRIVILEGES**). También puedes eliminar todas las tablas desde phpMyAdmin.
   - El archivo `motopart-toto-database.sql` contiene `DROP TABLE IF EXISTS` y vuelve a crear las 12 tablas de WordPress.
4. Sigue los pasos de esta guía con los archivos nuevos.
5. No reutilices archivos viejos de plugins, temas o medios que no estén en este paquete.

---

## Antes de empezar

Ten a mano:

- Acceso a cPanel del dominio `juanjui.pe`.
- El nombre del subdominio: `toto.juanjui.pe`.
- La carpeta raíz (document root) que cPanel asigne al subdominio. Ejemplos:
  - `/home/USUARIO/toto.juanjui.pe`
  - `/home/USUARIO/public_html/toto`
- Un usuario y clave de MySQL creados en cPanel.
- Acceso a **SSL/TLS Status** para activar el certificado.

Recomendaciones del hosting:

- PHP 8.2 (mínimo 7.4).
- MySQL 5.7+ o MariaDB 10.3+.
- `mod_rewrite` activo (Apache/LiteSpeed de cPanel lo trae).

---

## Paso 1 · Crear el subdominio

1. En cPanel abre **Dominios** (Domains) → **Crear un dominio** (Create A New Domain) o **Subdominios**.
2. Escribe `toto.juanjui.pe`.
3. Anota la **raíz de documentos** (Document Root).
4. Si el dominio raíz `juanjui.pe` está en otro hosting, configura el registro DNS `A` de `toto` apuntando a la IP del hosting. Espera la propagación.

---

## Paso 2 · Crear la base de datos

1. En cPanel abre **Bases de datos MySQL** (MySQL Databases).
2. Crea una base de datos, por ejemplo `toto`.
   - cPanel le agrega el prefijo de tu usuario: `USUARIO_toto`.
3. Crea un usuario, por ejemplo `toto_user`.
   - cPanel lo guarda como `USUARIO_toto_user`.
4. En **Añadir usuario a la base de datos**, asigna el usuario a la base con **Todos los privilegios** (ALL PRIVILEGES).
5. Anota estos tres datos:
   - Nombre de la base.
   - Usuario.
   - Contraseña.
   - Host: normalmente `localhost`.

---

## Paso 3 · Subir los archivos

1. En cPanel abre **Administrador de archivos** (File Manager).
2. Entra a la carpeta raíz del subdominio (la del Paso 1).
3. Sube `motopart-toto-web.zip` y `motopart-toto-uploads.zip`.
4. Selecciona `motopart-toto-web.zip` → **Extraer** (Extract) en esa misma carpeta.
   - Debe quedar `index.php`, `wp-admin/`, `wp-content/`, `wp-includes/` directamente en la raíz del subdominio.
   - Si la extracción crea una carpeta intermedia, mueve el contenido a la raíz.
5. Selecciona `motopart-toto-uploads.zip` → **Extraer** en la misma raíz.
   - El ZIP ya incluye la ruta `wp-content/uploads/`, así que al extraerlo en la raíz del subdominio los archivos quedan directamente en su sitio.
   - Deben existir `wp-content/uploads/2026/11/` (medios anteriores, incluido `1121.mp4`) y `wp-content/uploads/2026/12/` (imágenes nuevas de las 30 motos).

> Si el hosting limita el tamaño de subida, usa FTP (FileZilla) con los datos de **Cuentas FTP** de cPanel, o sube los ZIP por partes.

---

## Paso 4 · Importar la base de datos

1. En cPanel abre **phpMyAdmin**.
2. Selecciona la base de datos creada en el Paso 2 (no la base `information_schema`).
3. Ve a la pestaña **Importar** (Import).
4. Elige `motopart-toto-database.sql`.
5. Formato: **SQL**. Codificación: **utf-8**.
6. Pulsa **Continuar** / **Importar**.

La base ya tiene:

- El usuario administrador `admtoto` (misma contraseña que en local).
- El sitio apuntando a `https://toto.juanjui.pe`.
- **Catálogo Yamaha:** 30 motos publicadas con las 7 categorías oficiales (Scooter, Street, Todo Terreno, MT Series, Super Sport, Super Touring, Cross / Enduro), especificaciones, características, colores, galería, imagen principal y **precio en USD**.
- Textos, promociones, proyectos, eventos, publicaciones, páginas y la página «Cotiza tu Yamaha».
- Configuración general: WhatsApp, portada, tipografía y visibilidad; **Personalización** desactivada del menú y del Home (reactivable desde Configuración general).
- Enlaces permanentes en `/%postname%/`, reglas de reescritura y versión del plugin 1.5.1.
- Nota: la moto **YZF-R1** no se incluyó porque su ficha en Yamaha devuelve «contenido no disponible». El panel **Catálogo Yamaha** avisará si Yamaha publica nuevos modelos o cambia precios.

> Si phpMyAdmin muestra un error de privilegios, revisa que el usuario tenga **ALL PRIVILEGES** sobre la base.
>
> Si la importación por phpMyAdmin falla por tamaño o tiempo, importa el `.sql` desde la terminal de cPanel o en varios bloques; el archivo pesa ~1.8 MB.

---

## Paso 5 · Configurar `wp-config.php`

1. En **Administrador de archivos**, entra a la raíz del subdominio.
2. Clic derecho en `wp-config.php` → **Editar**.
3. Reemplaza los marcadores:

```php
define( 'DB_NAME', 'USUARIO_toto' );        // Nombre real de la base
define( 'DB_USER', 'USUARIO_toto_user' );   // Usuario real de MySQL
define( 'DB_PASSWORD', 'TU_CLAVE_REAL' );   // Contraseña real
define( 'DB_HOST', 'localhost' );            // Usar el host que indique cPanel
```

4. No cambies estas líneas salvo que el dominio sea distinto:

```php
define( 'WP_HOME',    'https://toto.juanjui.pe' );
define( 'WP_SITEURL', 'https://toto.juanjui.pe' );
```

5. Guarda los cambios.

---

## Paso 6 · Activar SSL y forzar HTTPS

1. En cPanel abre **Estado de SSL/TLS** (SSL/TLS Status).
2. Ejecuta **Run AutoSSL** para `toto.juanjui.pe`.
3. Espera a que el certificado quede activo.
4. En **Dominios**, activa **Force HTTPS Redirect** para el subdominio (si está disponible).

> Abre el sitio solo después de que SSL esté activo, porque `WP_HOME` y `WP_SITEURL` usan `https://`.

---

## Paso 7 · Ajustar PHP

1. En cPanel abre **Select PHP Version** / **MultiPHP Manager**.
2. Asigna **PHP 8.2** al subdominio (o la versión 8.x más alta disponible; mínimo 7.4).
3. En **MultiPHP INI Editor** o **PHP Options**, revisa:

| Directiva | Valor recomendado |
| --- | --- |
| `memory_limit` | `256M` |
| `upload_max_filesize` | `64M` |
| `post_max_size` | `64M` |
| `max_execution_time` | `300` |
| `max_input_vars` | `5000` |

---

## Paso 8 · Verificar el sitio

1. Abre `https://toto.juanjui.pe`.
2. Abre `https://toto.juanjui.pe/wp-admin`.
3. Inicia sesión con el usuario `admtoto` y la contraseña que usabas en local.
   - Si no la recuerdas, usa **¿Olvidaste tu contraseña?** o restablécala desde phpMyAdmin/cPanel.
4. En **Ajustes → Enlaces permanentes**, pulsa **Guardar cambios** una vez. Esto regenera las reglas de reescritura.
5. Si el sitio se ve sin estilos, borra la caché del navegador y revisa que el tema **Motopart Toto** esté activo (versión 1.5.2).
6. Si falta contenido, revisa que el plugin **Motopart Core** esté activo (versión 1.5.1).
7. Entra a **Motopart Toto → Catálogo Yamaha** y comprueba que el panel carga. Pulsa **«Revisar novedades de Yamaha»** solo si quieres comprobar el estado actual; no modifica nada.

---

## Paso 9 · Revisión posterior a la publicación

- Portada: vídeo, póster, logo y textos del hero.
- Tipografía nueva (Estricta para títulos y Roboto para texto) y botón flotante único de WhatsApp abajo a la derecha.
- Menú: **Personalización** no debe aparecer (menú principal, lateral, móvil y pie); la sección «Personaliza tu Yamaha» tampoco debe salir en el Home.
- Catálogo: 7 categorías y 30 motos, con precio en dólares visible en tarjetas y fichas (por ejemplo MT-03 ABS: `US$ 7,699`).
- Ficha de moto: descripción, características, especificaciones, colores con imagen y galería.
- **Motopart Toto → Catálogo Yamaha**: el panel debe abrir y mostrar el botón «Revisar novedades de Yamaha».
- **Motopart Toto → Configuración general**: empresa, contacto, redes, documentos legales y visibilidad de secciones.
- Enlaces del pie de página y redes sociales.
- Formulario/WhatsApp de contacto (según lo configurado).
- Revisión en móvil.

> La entrada «¡Hola, mundo!», la «Página de ejemplo» y la «Política de privacidad» vienen de WordPress. Puedes eliminarlas o editarlas desde **Entradas** y **Páginas** si no las necesitas.

---

## Paso 10 · Seguridad y limpieza

1. Elimina del servidor los ZIP y el archivo `.sql` después de importar:
   - `motopart-toto-web.zip`
   - `motopart-toto-uploads.zip`
   - `motopart-toto-database.sql`
2. No dejes respaldos de la base dentro de `public_html` o de la raíz del subdominio.
3. Permisos recomendados:
   - Carpetas: `755`.
   - Archivos: `644`.
   - `wp-config.php`: `600` o `644` (nunca `777`).
4. Cambia la contraseña del usuario `admtoto` si fue compartida.
5. Configura **respaldos automáticos** en cPanel (Backup / Backup Wizard).
6. Mantén actualizados WordPress, el tema y el plugin.

---

## Solución de problemas

### Error 500 al abrir el sitio

- Revisa los datos de `wp-config.php` (base, usuario, clave).
- Confirma la versión de PHP (7.4 o superior).
- Renombra temporalmente `.htaccess` a `.htaccess.bak` y vuelve a probar. Si el sitio carga, el problema está en una regla del `.htaccess`.

### «Error al establecer una conexión con la base de datos»

- Verifica `DB_HOST` (`localhost` en la mayoría de cPanel).
- Confirma que el usuario esté asignado a la base con **ALL PRIVILEGES**.
- Revisa que el nombre de la base y el usuario incluyan el prefijo de cPanel.

### El sitio carga sin estilos o con enlaces al dominio local

- Confirma que importaste `motopart-toto-database.sql` (ya trae las URLs nuevas).
- En **Ajustes → Enlaces permanentes**, guarda cambios.
- Revisa `WP_HOME` y `WP_SITEURL` en `wp-config.php`.

### Error 404 en páginas internas

- Confirma que `mod_rewrite` esté activo.
- Verifica que `.htaccess` se haya extraído (archivo oculto).
- Guarda de nuevo **Ajustes → Enlaces permanentes**.

### No aparecen las imágenes o el vídeo

- Verifica que `wp-content/uploads/2026/11/` exista y tenga archivos (incluido `1121.mp4`) y que `wp-content/uploads/2026/12/` tenga las imágenes nuevas de las motos.
- Revisa permisos de `wp-content/uploads` (`755` carpetas, `644` archivos).
- El ZIP de medios pesa ~397 MB; si el Administrador de archivos de cPanel no permite extraerlo, súbelo por FTP (FileZilla) y extráelo en la raíz del subdominio respetando la carpeta `wp-content/uploads/`.

### El subdominio no resuelve

- Revisa el registro DNS `A` de `toto` en el proveedor de DNS de `juanjui.pe`.
- La propagación puede tardar hasta 24 horas.

---

## Notas técnicas

- WordPress incluido: 7.2 (probado con PHP 8.2).
- Tema activo: `motopart-toto` 1.5.2.
- Plugin activo: `motopart-core` 1.5.1.
- Prefijo de tablas: `wp_` · 12 tablas.
- El tema de respaldo `twentytwentyfive` se incluye por seguridad.
- Los temas `twentytwentyfour`, `twentytwentythree`, los plugins `akismet`/`hello`/`ipsum` y los archivos de desarrollo (`debug.log`, `readme.html`, `router.php`, `compare.html`) no se incluyeron.
- El paquete no contiene credenciales reales de producción; se completan en el Paso 5 (`wp-config.php` es una plantilla con marcadores). Si ya tienes un `wp-config.php` funcionando en el servidor, guárdalo antes de extraer el ZIP y restáuralo después con los datos actualizados.
- Para el cotizador, recuerda definir `MOTOPART_FACTILIZA_TOKEN` en `wp-config.php` o en **Configuración general → Integraciones y cotizaciones** si aún no está configurado en producción.
