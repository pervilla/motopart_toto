# MOTOPART TOTO · Sitio web WordPress

Tema y plugin personalizados para el sitio institucional y comercial de **MOTOPART TOTO S.A.C.**

La Etapa 1 incluye portada audiovisual, catálogo de motocicletas, personalización, soluciones institucionales, promociones, repuestos, servicio técnico, experiencias, redes sociales, nosotros y contacto. Todo el contenido es administrable desde WordPress.

La Ola 1 agrega el **cotizador con validación de DNI/RUC** (Factiliza), el registro de consultas en WordPress y el aviso por correo. Ver `docs/COTIZADOR.md`.

La Etapa 2 (consultas y cotizaciones) está documentada en `docs/FASE-2-CONSULTAS-Y-COTIZACIONES.md` y **no se implementa todavía**.

## Requisitos

- WordPress 6.2 o superior.
- PHP 7.4 o superior (probado con PHP 8.2).
- MySQL / MariaDB compatible con WordPress.
- Permisos de escritura en `wp-content`.
- No se requieren plugins de pago.

## Instalación

1. Copia las carpetas del proyecto en una instalación de WordPress:

   ```text
   wp-content/
     themes/motopart-toto/
     plugins/motopart-core/
   ```

2. Activa el plugin **Motopart Core**.
   - Crea los tipos de contenido, taxonomías, campos y la configuración general.
   - Crea las páginas principales y los términos iniciales de segmentos y proyectos.
3. Activa el tema **Motopart Toto**.
4. Ve a **Ajustes → Enlaces permanentes** y guarda con la estructura `/%postname%/`.
5. Abre **Motopart Toto → Configuración general** y completa:
   - Empresa.
   - Datos de contacto.
   - Redes sociales.
   - Documentos legales.
   - Portada audiovisual.
   - Secciones visibles y textos del Home.
6. Sube el vídeo y las imágenes a la **Biblioteca de Medios** y selecciónalos en la configuración de la portada.
7. Crea el menú principal en **Apariencia → Menús** y asígnalo a la ubicación **Menú principal**.
   - Si no se asigna ningún menú, el tema muestra un menú institucional de respaldo.
8. Configura el cotizador (ver `docs/COTIZADOR.md`):
   - Define `MOTOPART_FACTILIZA_TOKEN` en `wp-config.php` o pega el token en **Motopart Toto → Configuración general → Integraciones y cotizaciones**.
   - Indica el correo que recibe las cotizaciones.
   - Publica la Política de privacidad y enlázala en **Documentos legales**.
9. Elige la paleta del sitio en **Motopart Toto → Configuración general → Apariencia**.
   - Opciones disponibles: actual (grafito y rojo), A (corporativo claro), B (azul nocturno) y C (claro con rojo).
   - Para comparar sin cambiar la configuración, abre cualquier página con `?paleta=a`, `?paleta=b` o `?paleta=c`.
   - Capturas de referencia en `docs/paleta/`.
10. Publica el contenido:
   - Motocicletas, con imagen principal, segmento y especificaciones.
   - Promociones con fechas de vigencia.
   - Proyectos con categoría (personalización o institucional).
   - Eventos y publicaciones sociales.
11. Revisa el sitio en escritorio y móvil, y envía una cotización de prueba.

## Recursos proporcionados

En `assets-provided/` se encuentran los recursos entregados por el cliente:

- `motopart-toto-logo.jpeg`: logotipo oficial. Ya está copiado en el tema como imagen de respaldo.
- `hero-yzf-r25.mp4`: vídeo principal. Debe subirse desde la Biblioteca de Medios y seleccionarse en la configuración.
- `fotografias/2025__yzf_r25.webp`: fotografía de la YZF-R25. Se usa como poster de respaldo del hero.

En `references/` están los materiales de diseño y referencias visuales. No se usan como recursos de producción.

## Estructura

```text
docs/                                  Documentación del proyecto
assets-provided/                       Recursos entregados por el cliente
references/                            Material de referencia de diseño
wp-content/
  plugins/motopart-core/               Funcionalidades de negocio
  themes/motopart-toto/                Tema visual
```

## Documentación

- `docs/CATALOGO-YAMAHA.md`: sincronización del catálogo de motos y precios en USD desde Yamaha Motor Perú.
- `docs/COTIZADOR.md`: configuración, seguridad y pruebas del cotizador con Factiliza.
- `docs/GITHUB.md`: control de versiones y secretos.
- `docs/ANALISIS-PRIMER-AVANCE-Y-FEEDBACK.md`: lectura del feedback del cliente («falta autonomía», «cambiar colores»), benchmark Yamaha Perú, brechas, plan y guion de reunión.
- `docs/BENCHMARK-SITIOS-REFERENCIA-Y-MEJORAS.md`: análisis de sitios de referencia (Yamaha PE, Yamaha Corporation, SomosMoto, MotoQuad, Kasei) y 12 mejoras priorizadas.
- `docs/paleta/`: comparativa visual de paletas y guía de implementación de la opción recomendada.
- `docs/ANEXO-AUDITORIA-TECNICA.md`: auditoría técnica completa con evidencia y checklist.
- `docs/PLAN-IMPLEMENTACION.md`: auditoría, alcance y plan ejecutado.
- `docs/ARQUITECTURA.md`: arquitectura técnica.
- `docs/ADMINISTRACION.md`: guía para el personal.
- `docs/CONTENIDOS-PENDIENTES.md`: información y recursos que debe confirmar el cliente.
- `docs/FASE-2-CONSULTAS-Y-COTIZACIONES.md`: especificación de la segunda etapa.

## Instalación local con XAMPP

La carpeta `local/` contiene una instalación preparada de WordPress que usa el tema y el plugin mediante enlaces de directorio. Consulta `local/INSTALACION-LOCAL.md`.

---

## Notas importantes

- No se publican precios, estadísticas, certificaciones, clientes ni cantidades que no hayan sido confirmados.
- Si falta un recurso, el sitio muestra un espacio provisional visible solo para editores autenticados.
- El plugin conserva los datos aunque se cambie el tema en el futuro.
- No se implementaron carrito, pagos ni checkout.
- El formulario de cotizaciones pertenece a la Etapa 2 y no se simula en esta entrega.
