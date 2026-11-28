# FASE 2 · CONSULTAS Y COTIZACIONES

> **Estado:** especificación técnica. No implementado en la Etapa 1.
>
> La Etapa 1 deja preparada la arquitectura para incorporar este módulo sin reconstruir el sitio.

---

## 1. Objetivo

Incorporar un sistema de solicitudes comerciales para:

- Consultas particulares sobre motocicletas, disponibilidad, accesorios, personalización y servicio técnico.
- Cotizaciones institucionales con datos de la entidad, cantidades, equipamiento y documentos adjuntos.
- Seguimiento interno por parte del equipo comercial.
- Notificaciones al equipo y respuesta al solicitante.

No incluye pagos en línea, carrito ni checkout.

---

## 2. Principios de diseño

1. **Seguridad primero:** validación, nonces, capacidades, antispam y protección de datos.
2. **Sin dependencias frágiles:** no depender de feeds o servicios que puedan desaparecer.
3. **Trazabilidad:** cada solicitud tendrá código, estado, historial y responsable.
4. **Administración simple:** pantallas claras en español para el equipo comercial.
5. **Escalabilidad:** posibilidad de añadir CRM, WhatsApp Business o correo corporativo.
6. **Privacidad:** consentimiento explícito y retención controlada.

---

## 3. Alcance funcional

### 3.1 Consultas particulares

Formulario con:

- Tipo de consulta:
  - Motocicleta.
  - Disponibilidad.
  - Accesorios.
  - Personalización.
  - Servicio técnico.
- Modelo relacionado, si corresponde.
- Nombre.
- Teléfono / WhatsApp.
- Correo.
- Mensaje.
- Consentimiento de privacidad.
- Campo antispam.

Flujo:

```text
Solicitud → Validación → Registro → Notificación → Atención → Cierre
```

### 3.2 Cotizaciones institucionales

Formulario con:

- Institución o empresa.
- RUC, opcional.
- Nombre del responsable.
- Cargo.
- Correo.
- Teléfono.
- Cantidad de motocicletas.
- Tipo de motocicleta o cilindrada.
- Equipamiento requerido.
- Descripción del requerimiento.
- Adjuntar TDR o documentos PDF.
- Consentimiento de privacidad.
- Campo antispam.

Validaciones:

- Correo válido.
- Teléfono válido.
- Cantidad mayor que cero.
- Archivo PDF con tamaño máximo configurable.
- Verificación de MIME real, no solo extensión.
- Límite de archivos por solicitud.

### 3.3 Administración comercial

Pantalla de solicitudes con:

- Código de seguimiento interno.
- Fecha de recepción.
- Categoría.
- Solicitante.
- Institución.
- Responsable comercial.
- Estado.
- Observaciones.
- Archivos adjuntos.
- Historial de cambios.
- Exportación CSV.

Estados:

```text
Recibida
En revisión
Pendiente de información
Cotización enviada
Cerrada
```

Transiciones sugeridas:

```text
Recibida → En revisión
En revisión → Pendiente de información | Cotización enviada
Pendiente de información → En revisión
Cotización enviada → Cerrada | En revisión
Cerrada → (solo lectura)
```

---

## 4. Arquitectura propuesta

### 4.1 Modelo de datos

Se recomienda una **tabla propia** para solicitudes y otra para historial, porque:

- El volumen de consultas puede crecer.
- Se requieren filtros, exportación y estados.
- Los datos personales deben separarse del contenido público.
- Se facilita una futura integración con CRM.

```sql
wp_motopart_requests
  id                BIGINT UNSIGNED AUTO_INCREMENT
  code              VARCHAR(32) UNIQUE
  type              VARCHAR(32)      -- consulta | cotizacion
  category          VARCHAR(64)      -- motocicleta | disponibilidad | accesorios | personalizacion | servicio | institucional
  status            VARCHAR(32)      -- recibida | revision | pendiente | enviada | cerrada
  name              VARCHAR(190)
  company           VARCHAR(190)
  role              VARCHAR(120)
  email             VARCHAR(190)
  phone             VARCHAR(60)
  model_id          BIGINT UNSIGNED
  quantity          INT UNSIGNED
  displacement      VARCHAR(60)
  equipment         TEXT
  message           LONGTEXT
  consent           TINYINT(1)
  source_url        VARCHAR(255)
  assigned_user_id  BIGINT UNSIGNED
  created_at        DATETIME
  updated_at        DATETIME
```

```sql
wp_motopart_request_meta
  id          BIGINT UNSIGNED AUTO_INCREMENT
  request_id  BIGINT UNSIGNED
  meta_key    VARCHAR(190)
  meta_value  LONGTEXT
```

```sql
wp_motopart_request_history
  id          BIGINT UNSIGNED AUTO_INCREMENT
  request_id  BIGINT UNSIGNED
  user_id     BIGINT UNSIGNED
  action      VARCHAR(64)
  from_status VARCHAR(32)
  to_status   VARCHAR(32)
  note        TEXT
  created_at  DATETIME
```

```sql
wp_motopart_request_files
  id          BIGINT UNSIGNED AUTO_INCREMENT
  request_id  BIGINT UNSIGNED
  attachment_id BIGINT UNSIGNED
  filename    VARCHAR(255)
  mime        VARCHAR(120)
  size        BIGINT UNSIGNED
  created_at  DATETIME
```

Los archivos se almacenan en `wp-content/uploads/motopart-private/` con protección mediante `.htaccess` o reglas del servidor, y se referencian por ID de adjunto privado. No deben quedar accesibles por URL directa.

### 4.2 Alternativa con CPT

También es posible usar un CPT privado `solicitud` con metadatos y `wp_postmeta`. Es más rápido de implementar, pero menos eficiente para grandes volúmenes y exportaciones. La tabla propia se recomienda para producción.

### 4.3 Componentes

```text
motopart-core/
  includes/
    requests/
      class-request-repository.php
      class-request-service.php
      class-request-validator.php
      class-request-notifier.php
      class-request-exporter.php
      class-request-rest-controller.php
      class-request-admin.php
  templates/requests/
    form-consulta.php
    form-cotizacion.php
    admin-list.php
    admin-detail.php
```

---

## 5. Formularios frontend

### 5.1 Comportamiento

- Formularios progresivos y accesibles.
- Validación en cliente y servidor.
- Mensajes de error claros.
- Estado de carga y confirmación.
- Código de seguimiento visible al finalizar.
- Sin recargar la página: envío mediante REST o `admin-post.php`.
- Honeypot y tiempo mínimo de completado.
- Opción de reCAPTCHA v3 o Turnstile si el cliente lo aprueba.
- Doble envío bloqueado por token.

### 5.2 Endpoint REST propuesto

```text
POST /wp-json/motopart/v1/requests
```

Cabeceras:

```text
X-WP-Nonce: <nonce>
Content-Type: application/json | multipart/form-data
```

Respuesta:

```json
{
  "success": true,
  "code": "MT-2026-000123",
  "message": "Solicitud recibida."
}
```

Errores:

```json
{
  "success": false,
  "code": "validation_error",
  "errors": {
    "email": "Ingresa un correo válido."
  }
}
```

### 5.3 Permisos

- Endpoint público con nonce de formulario.
- Sin acceso a listados públicos.
- Capacidad `manage_motopart_requests` para administración.
- Los archivos solo se sirven mediante un endpoint autenticado.

---

## 6. Administración

### 6.1 Menú

```text
Motopart Toto
  ├── Configuración general
  ├── Solicitudes
  │     ├── Todas
  │     ├── Consultas
  │     ├── Cotizaciones
  │     └── Exportar
  └── Responsables
```

### 6.2 Listado

Columnas:

- Código.
- Fecha.
- Tipo.
- Categoría.
- Solicitante.
- Institución.
- Estado.
- Responsable.
- Acciones.

Filtros:

- Estado.
- Tipo.
- Categoría.
- Fecha.
- Responsable.

Acciones:

- Ver detalle.
- Asignar responsable.
- Cambiar estado.
- Añadir observación.
- Descargar adjuntos.
- Exportar selección.

### 6.3 Detalle

- Datos del solicitante.
- Datos de la institución.
- Requerimiento.
- Archivos adjuntos.
- Historial de estados y observaciones.
- Selector de estado y responsable.
- Notas internas.
- Botones de contacto: correo y WhatsApp.

### 6.4 Exportación

- CSV UTF-8.
- Filtros aplicados.
- Campos configurables.
- Protección contra exportaciones no autorizadas.
- Registro de auditoría de la exportación.

---

## 7. Notificaciones e integraciones

### 7.1 Correo corporativo

- Aviso al equipo comercial con resumen y enlace al detalle.
- Confirmación automática al solicitante con código de seguimiento.
- Plantillas editables en español.
- Configuración SMTP mediante `wp_mail` o plugin existente.
- Registro de envíos y errores.

### 7.2 WhatsApp Business

Opciones:

1. Enlace `wa.me` con mensaje contextual, sin API.
2. WhatsApp Cloud API para notificaciones y seguimiento.
3. Integración con proveedor externo aprobado por el cliente.

La Etapa 1 ya genera enlaces contextuales a WhatsApp desde fichas y CTAs.

### 7.3 CRM

Puntos de integración:

- Webhook al crear o actualizar una solicitud.
- Envío de código, estado y datos de contacto.
- Mapeo de estados.
- Reintentos y registro de fallos.
- Sin bloquear la respuesta al usuario si el CRM falla.

---

## 8. Seguridad y privacidad

### 8.1 Medidas obligatorias

- Nonces y validación de origen.
- Sanitización y validación de todos los campos.
- Escapado de salida.
- Rate limiting por IP y por correo.
- Honeypot, tiempo mínimo y antispam.
- Validación de MIME real de archivos.
- Renombrado de archivos.
- Almacenamiento privado de adjuntos.
- Límite de peso y cantidad de archivos.
- Registro de actividad.
- Consentimiento explícito de privacidad.
- Política de retención y eliminación.
- Acceso restringido a datos personales.
- Exportaciones auditadas.

### 8.2 Datos personales

- Finalidad: atención comercial y seguimiento de solicitudes.
- Base: consentimiento del solicitante.
- Retención sugerida: 24 meses, configurable.
- Derecho de acceso, rectificación y eliminación.
- Responsable de datos: MOTOPART TOTO S.A.C.
- Enlace a la política de privacidad en cada formulario.

### 8.3 Archivos

- Solo PDF, JPG y PNG según configuración.
- Verificar `finfo_file` y extensión.
- Rechazar archivos ejecutables o comprimidos.
- Límite recomendado: 10 MB por archivo.
- Máximo recomendado: 3 archivos por solicitud.
- Análisis antimalware si el hosting lo permite.

---

## 9. Flujo completo

```text
Visitante
  ├── Completa formulario
  ├── Acepta privacidad
  └── Envía
        ↓
Validación servidor
  ├── Antispam
  ├── Campos
  └── Archivos
        ↓
Registro en base de datos
  ├── Código de seguimiento
  ├── Estado Recibida
  └── Historial inicial
        ↓
Notificaciones
  ├── Correo al equipo
  ├── Confirmación al solicitante
  └── Evento para CRM/WhatsApp
        ↓
Atención comercial
  ├── Asignación
  ├── Cambios de estado
  ├── Observaciones
  └── Archivos
        ↓
Cierre
  └── Registro final
```

---

## 10. Pantallas de la Etapa 2

1. Formulario de consulta.
2. Formulario de cotización institucional.
3. Confirmación con código de seguimiento.
4. Listado de solicitudes.
5. Detalle de solicitud.
6. Historial.
7. Exportación.
8. Configuración de formularios.
9. Configuración de notificaciones.
10. Gestión de responsables.

---

## 11. Etapas de implementación

### Fase 2A · Formularios y registro

- Tablas y repositorios.
- Endpoint REST.
- Formularios frontend.
- Validación, antispam y consentimiento.
- Registro de solicitudes.
- Confirmación y código.

### Fase 2B · Administración

- Menú de solicitudes.
- Listado, filtros y detalle.
- Estados, responsables y notas.
- Historial.
- Exportación CSV.

### Fase 2C · Notificaciones

- Correo al equipo y al solicitante.
- Plantillas.
- Registro de envíos.
- WhatsApp contextual.

### Fase 2D · Integraciones

- Webhook CRM.
- WhatsApp Business.
- Analítica y auditoría.
- Pruebas de carga y seguridad.

### Fase 2E · Endurecimiento

- Revisión de seguridad.
- Pruebas de penetración básicas.
- Política de retención.
- Documentación de operación.
- Capacitación del equipo.

---

## 12. Criterios de aceptación de la Etapa 2

1. Una consulta particular se registra y genera código.
2. Una cotización institucional admite PDF y datos completos.
3. El equipo puede ver, filtrar y actualizar solicitudes.
4. Los estados e historial son trazables.
5. Se envían notificaciones y confirmaciones.
6. Los archivos no son públicos.
7. Se aplican antispam, validación y consentimiento.
8. Se puede exportar sin exponer datos innecesarios.
9. La integración con correo/WhatsApp/CRM es opcional y no bloqueante.
10. La documentación operativa está actualizada.

---

## 13. Preparación ya existente en la Etapa 1

- Arquitectura de plugin separada del tema.
- Capacidades de administración.
- Configuración centralizada de contacto y WhatsApp.
- Enlaces contextuales a WhatsApp desde motocicletas, promociones y proyectos.
- Sistema visual de formularios y estados.
- Documentación de despliegue y administración.

La Etapa 2 puede añadirse como un módulo dentro de `motopart-core` sin modificar las plantillas principales del sitio.
