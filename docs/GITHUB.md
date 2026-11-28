# Control de versiones

El proyecto usa Git. El repositorio local ya está inicializado en la rama `main`.

## Crear el repositorio en GitHub

1. Entra a <https://github.com/new>.
2. Nombre sugerido: `motopart-toto`.
3. Visibilidad: **privado** (el repositorio incluye el logotipo y material del cliente).
4. No marques «Add a README», «Add .gitignore» ni licencia: ya existen.
5. Copia la URL del repositorio y ejecuta en la raíz del proyecto:

```bash
git remote add origin https://github.com/TU_USUARIO/motopart-toto.git
git push -u origin main
```

Si usas SSH:

```bash
git remote add origin git@github.com:TU_USUARIO/motopart-toto.git
git push -u origin main
```

## Qué se versiona y qué no

Se versiona:

- `wp-content/themes/motopart-toto/` y `wp-content/plugins/motopart-core/` (el código del proyecto).
- `docs/`, `assets-provided/` (recursos del cliente), `references/DESIGN.md`, `.gitignore`, `README.md`.

No se versiona (ver `.gitignore`):

- `/local/` — la instalación completa de WordPress y el `wp-config.php` local.
- `/dist/*.zip` y `/dist/*.sql` — paquetes de despliegue y volcado de base de datos.
- `/references/*.mhtml` — capturas completas de sitios de referencia (~9 MB).
- `.env`, `*.pem`, `*.key` — cualquier secreto.

## Secretos

El token de Factiliza **nunca** se guarda en el repositorio. Vive en una de estas dos opciones:

1. **Recomendado:** constante en `wp-config.php` del servidor:

```php
define( 'MOTOPART_FACTILIZA_TOKEN', 'tu-token-aqui' );
```

2. Alternativa: campo «Token de Factiliza» en **Motopart Toto → Configuración general → Integraciones**. Se guarda en la base de datos y no se muestra completo en pantalla.

> El token que se compartió por chat debe rotarse en el panel de Factiliza antes de publicar. Un token filtrado permite consumir la suscripción de terceros.

## Flujo de trabajo sugerido

```bash
git checkout -b feature/cotizador
# trabajar
git add .
git commit -m "feat(cotizador): formulario de 3 pasos con consulta DNI/RUC"
git push -u origin feature/cotizador
```

Abrir un pull request, revisar y fusionar a `main`. Para publicar, crear un tag:

```bash
git tag -a v1.2.0 -m "Cotizador con Factiliza"
git push origin v1.2.0
```

## Etiquetas de versión

El plugin declara su versión en `motopart-core.php` (`MOTOPART_CORE_VERSION`). Al cerrar una ola de trabajo:

1. Subir la versión del plugin y del tema (`style.css`).
2. Actualizar `README.md` si cambia el alcance.
3. Crear el tag correspondiente.
