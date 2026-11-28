# GUÍA DE ADMINISTRACIÓN

Esta guía está pensada para el personal de MOTOPART TOTO que actualizará el sitio sin conocimientos de programación.

---

## 1. Antes de empezar

- Ingresa con un usuario **Editor** o **Administrador**.
- Los editores pueden publicar y actualizar contenido.
- La configuración general está en **Motopart Toto → Configuración general**.
- Los medios se cargan en **Medios → Añadir nuevo**.

### Regla principal

No publiques precios, estadísticas, certificaciones, clientes, cantidades de entregas ni características que no hayan sido confirmadas por la empresa.

---

## 2. Configuración general

### Empresa

Completa:

- Nombre de la empresa.
- Descritivo corto.
- Concepto institucional.
- Presentación de la empresa.

La presentación aparece en el Home y en la página Nosotros.

### Datos de contacto

Completa:

- Teléfono principal y secundario.
- WhatsApp con código de país, por ejemplo `51987654321`.
- Correo.
- Dirección.
- Horario.
- Enlace de ubicación.

Estos datos se muestran en header, footer, Home, Contacto, Servicio técnico y fichas de motocicletas. Se editan en un solo lugar.

### Redes sociales

Completa las URL de Facebook, Instagram, TikTok y YouTube. Solo se muestran las que tengan enlace.

### Documentos legales

Agrega los enlaces de:

- Política de privacidad.
- Términos y condiciones.
- Libro de Reclamaciones.

No uses enlaces de ejemplo en producción.

### Portada audiovisual

1. Sube el vídeo MP4 a **Medios**.
2. Selecciónalo en **Vídeo principal**.
3. Opcionalmente sube una versión para móvil.
4. Sube una imagen de portada (poster).
5. Edita el título, texto y botones.

Recomendaciones:

- Vídeo horizontal 16:9.
- Sin audio automático.
- Peso moderado para carga rápida.
- Poster con la motocicleta visible.

### Secciones del Home

Marca o desmarca cada sección. Los textos de títulos e introducciones se editan en el grupo **Títulos e introducciones del Home**.

---

## 3. Motocicletas

Menú: **Motocicletas → Añadir nueva**.

Completa:

1. Nombre del modelo.
2. Imagen principal horizontal.
3. Segmento.
4. Cilindrada.
5. Descripción corta.
6. Descripción completa en el editor.
7. Características destacadas, una por línea.
8. Especificaciones técnicas con formato:

   ```text
   Cilindrada | 249 cc
   Potencia | 35.5 HP
   Transmisión | 6 velocidades
   ```

9. Galería de fotografías.
10. Ficha técnica PDF, si existe.
11. Marca **Modelo destacado** para el Home.
12. Orden de presentación.

No inventes precios ni disponibilidad.

---

## 4. Promociones

Menú: **Promociones → Añadir nueva**.

Completa:

- Imagen de campaña.
- Descripción y beneficios.
- Condiciones.
- Fecha de inicio y fin.
- Estado **Activa**.
- Motocicleta relacionada, si corresponde.
- Orden.

Una promoción deja de mostrarse como activa automáticamente al vencer. No cambies la fecha para ocultar una campaña: cambia el estado a **Inactiva**.

---

## 5. Proyectos

Menú: **Proyectos → Añadir nuevo**.

Completa:

- Nombre del proyecto.
- Categoría: Personalización o Institucional.
- Modelo relacionado.
- Galería.
- Descripción.
- Equipamiento instalado, uno por línea.
- Fecha.
- Cliente o institución, solo con autorización para publicarlo.

Los proyectos de personalización se muestran en el Home y en la página Personalización. Los institucionales, en Soluciones institucionales.

---

## 6. Eventos

Menú: **Eventos → Añadir nuevo**.

Completa:

- Imagen.
- Descripción.
- Fecha.
- Ubicación.
- Enlace de inscripción o información.
- Estado: Próximo o Finalizado.
- Galería.

Los próximos aparecen en el Home y en Experiencias. Los finalizados se mueven al archivo de experiencias.

---

## 7. Publicaciones sociales

Menú: **Publicaciones sociales → Añadir nueva**.

Completa:

- Plataforma.
- Captura o imagen propia.
- Título y texto breve.
- Fecha.
- Enlace a la publicación original.
- Destacada, si corresponde.

No inventes métricas, reproducciones, likes ni comentarios. Se recomienda subir una imagen propia para no depender de un feed externo.

---

## 8. Menús y páginas

- Las páginas principales se crean automáticamente al activar el plugin.
- Para cambiar el menú: **Apariencia → Menús**.
- Crea un menú y asígnalo a **Menú principal**.
- Si no hay menú asignado, el tema muestra un menú de respaldo.
- Puedes crear un menú para **Pie de página** y otro para **Legal**.

---

## 9. Imágenes recomendadas

- Imagen principal de moto: horizontal 16:10, mínimo 1200 px de ancho.
- Imagen de campaña: horizontal 16:10.
- Galería: 4:3 o 16:10, mínimo 900 px.
- Logo: cuadrado, fondo limpio.
- Poster de vídeo: 16:9, mínimo 1920 px.

Formatos recomendados: WebP o JPEG optimizado. Evita imágenes de más de 500 KB.

---

## 10. Buenas prácticas

- Usa títulos cortos y claros.
- Completa siempre el texto alternativo de las imágenes.
- Revisa el sitio en móvil después de publicar.
- No borres medios que estén en uso.
- Guarda los cambios antes de salir.
- Si algo no aparece, verifica que el contenido esté publicado y que la sección esté activa.
- Las secciones vacías muestran un aviso solo a editores; los visitantes no ven datos ficticios.

---

## 11. Solución de problemas

### El vídeo no aparece

- Verifica que esté subido a Medios.
- Selecciónalo nuevamente en **Configuración → Portada audiovisual**.
- Revisa que el archivo sea MP4 compatible con el navegador.

### Una promoción no aparece

- Debe estar **Activa**.
- La fecha actual debe estar entre inicio y fin.
- Debe estar publicada.

### No aparecen los datos de contacto

- Completa los campos en **Configuración → Datos de contacto**.
- Guarda la configuración.

### El catálogo está vacío

- Publica motocicletas.
- Asígnalas a un segmento.
- Verifica que la sección esté activa.

### No puedo entrar a la configuración

- El usuario debe tener la capacidad `manage_motopart`.
- Se asigna a administradores y editores al activar el plugin.
