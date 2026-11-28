# Cotizador con validación de DNI/RUC (Ola 1)

Formulario de 3 pasos que captura consultas dentro del sitio, valida el documento con Factiliza y guarda el lead en WordPress.

## Qué hace

1. **Paso 1:** modelo de interés y distrito.
2. **Paso 2:** tipo y número de documento, nombre o razón social, correo y celular. Al pulsar **Consultar**, el sitio pide los datos a Factiliza y completa el nombre y el distrito.
3. **Paso 3:** urgencia de compra, financiamiento, horario de contacto y consentimiento.

Al enviar:

- Se guarda una **consulta** en WordPress (menú *Consultas*), con estado `nuevo`.
- Se envía un correo al equipo con todos los datos.
- Se muestra una confirmación con un botón de WhatsApp que incluye el mensaje ya redactado.

Dónde aparece:

- En cada ficha de motocicleta, como sección `#cotizar`.
- En la página **/cotiza/** (creada automáticamente por el plugin).
- Donde se use el shortcode `[motopart_cotizador]` o `[motopart_cotizador modelo="18"]`.

## Configuración

### 1. Token de Factiliza

**Recomendado:** constante en `wp-config.php` del servidor:

```php
define( 'MOTOPART_FACTILIZA_TOKEN', 'tu-token-aqui' );
```

Alternativa: **Motopart Toto → Configuración general → Integraciones y cotizaciones → Token de Factiliza**. El campo se guarda en la base de datos y nunca se muestra completo; si se deja vacío al guardar, se conserva el valor anterior.

> Si el token está definido en `wp-config.php`, el campo del administrador aparece deshabilitado y ese valor tiene prioridad.

### 2. Correo de aviso

En la misma sección: **Correo que recibe las cotizaciones**. Si queda vacío se usa el correo de contacto y, si tampoco existe, el del administrador del sitio.

### 3. Enlaces legales

En **Documentos legales** configura la URL de la Política de privacidad. El formulario la enlaza en el consentimiento.

### 4. Caché de objetos

Con un plugin de caché de objetos (Redis/Memcached) los límites y la caché de documentos funcionan mejor. Sin él, WordPress usa la tabla de opciones y también funciona.

## Cómo está protegido

| Riesgo | Control |
| --- | --- |
| El token se filtra al navegador | El token **solo** se usa en el servidor. El frontend llama a `POST /wp-json/motopart/v1/documento`, que actúa de proxy. En el HTML no aparece. |
| Terceros usan la API a través del sitio | Nonce por formulario, comprobación de `Origin`/`Referer`, **12 consultas cada 10 minutos por IP**, **300 consultas por día** en total (`motopart_factiliza_daily_limit`) y caché de 12 h por documento. |
| Enumeración de documentos | Los límites anteriores + validación previa (DNI de 8 dígitos, RUC con dígito verificador SUNAT) para no gastar consultas. |
| Spam en el formulario | Campo trampa oculto, sello de tiempo (mínimo 4 s, máximo 3 h), validación en servidor, nonce y **6 envíos por hora por IP**. |
| Inyección / XSS | `sanitize_*` al entrar, `esc_*` al salir, correo en texto plano con datos saneados. |
| Datos personales | Se guarda solo lo necesario. La IP se almacena como hash HMAC, no en claro. El tipo de contenido `consulta` no es público ni indexable. |
| Correo malicioso | Asunto y cuerpo saneados; sin cabeceras controladas por el usuario. |

### Filtros para ajustar el comportamiento

```php
// Cambiar el límite diario de consultas a Factiliza.
add_filter( 'motopart_factiliza_daily_limit', fn() => 500 );

// Detrás de Cloudflare u otro proxy, leer la IP real.
add_filter( 'motopart_client_ip', function () {
	return $_SERVER['HTTP_CF_CONNECTING_IP'] ?? '';
} );

// Agregar destinatarios de las cotizaciones.
add_filter( 'motopart_lead_destinatarios', function ( $correos ) {
	$correos[] = 'ventas@motoparttoto.pe';
	return $correos;
} );

// Integrar con un CRM o WhatsApp Business API.
add_action( 'motopart_lead_creado', function ( $post_id, $datos ) {
	// Enviar a tu CRM.
}, 10, 2 );
```

## Pruebas

Con el sitio en local (`http://motopart.local`):

```bash
# 1. Consulta de DNI (reemplaza NONCE por el de la página)
curl -X POST http://motopart.local/wp-json/motopart/v1/documento \
  -H 'Content-Type: application/json' \
  -d '{"tipo":"dni","numero":"27427864","nonce":"NONCE"}'

# 2. Nonce inválido -> 403
# 3. Origen externo -> 403
curl -X POST http://motopart.local/wp-json/motopart/v1/documento \
  -H 'Origin: https://ejemplo.com' \
  -H 'Content-Type: application/json' \
  -d '{"tipo":"dni","numero":"27427864","nonce":"NONCE"}'
```

Comprobaciones hechas en la implementación:

- `php -l` sin errores en los 62 archivos PHP.
- `node --check` sin errores en `cotizador.js`.
- Consulta real de DNI y RUC contra Factiliza, mapeo correcto y sin campos de más.
- Caché: la segunda consulta del mismo documento no genera tráfico.
- Documento inexistente: error controlado y cacheado (no reintenta).
- Límite por IP: la consulta 13 en 10 minutos devuelve 429.
- Cuota diaria agotada: devuelve 429 con mensaje claro.
- Envío de cotización: 200, lead guardado con todos sus metadatos.
- Nonce inválido: 403. Origen externo: 403. Honeypot: 400.
- El token no aparece en el HTML público.

## Pendiente antes de publicar

1. **Rotar el token** que se compartió por chat.
2. Definir el correo de cotizaciones real y probar el envío en el hosting (SMTP).
3. Publicar la Política de privacidad y enlazarla.
4. Crear la página `/cotiza/` en producción (el plugin la crea al activarse; si el sitio ya estaba activo, se crea al actualizar la versión del plugin o manualmente con la plantilla «Cotización»).
5. Revisar el flujo en un celular real.
6. Si aparece spam, agregar Turnstile/hCaptcha al paso 3 (la infraestructura de validación ya está).
