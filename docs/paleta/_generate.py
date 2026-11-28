# -*- coding: utf-8 -*-
"""Genera las vistas previas de paleta usando el CSS real del tema."""
import os

BASE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.abspath(os.path.join(BASE, "..", ".."))
CSS = "../../wp-content/themes/motopart-toto/assets/css/main.css"
LOGO = "../../assets-provided/motopart-toto-logo.jpeg"
BIKE = "../../assets-provided/fotografias/2025__yzf_r25.webp"

VARIANTS = {
    "actual": {
        "title": "Actual",
        "sub": "Grafito + rojo (entrega 1)",
        "css": "",
    },
    "opcion-a": {
        "title": "Opción A · Corporativo claro",
        "sub": "Blanco + azul del logo + rojo de acento",
        "css": """
:root{
  --canvas:#ffffff; --panel:#f5f7fc; --panel-soft:#edf0f7; --panel-elevated:#ffffff;
  --line:#e3e7ef; --line-strong:#c9d1e0;
  --text:#111521; --muted:#59637a; --white:#ffffff;
  --red:#e50f17; --red-hover:#c90d14; --red-soft:rgba(229,15,23,.08);
  --brand:#26348c; --brand-hover:#1b2a77; --brand-soft:rgba(38,52,140,.22);
  --brand-ink:#26348c; --accent:#e50f17;
  --text-strong:#111521;
  --header-bg:rgba(255,255,255,.86);
  --hero-bg:#eef1f8; --hero-scrim:linear-gradient(180deg,rgba(255,255,255,.10) 0%,rgba(255,255,255,.55) 55%,#ffffff 96%);
  --hero-title:#111521; --hero-sub:#3d4658;
  --spec-bg:rgba(255,255,255,.9); --spec-color:#26348c;
  --card-shadow:rgba(17,21,33,.12);
  --wa-bg:#0b6b3a; --wa-border:#0b6b3a; --wa-text:#ffffff;
  --hero-fit:contain; --hero-filter:saturate(1.02);
  --hero-align:right center;
}
""",
    },
    "opcion-b": {
        "title": "Opción B · Azul nocturno",
        "sub": "Grafito azulado + azul Yamaha",
        "css": """
:root{
  --canvas:#0a0d17; --panel:#111624; --panel-soft:#0c101b; --panel-elevated:#182034;
  --line:#222b40; --line-strong:#33405c;
  --text:#e5e9f2; --muted:#94a3b8; --white:#ffffff;
  --red:#e50f17; --red-hover:#ff2a33; --red-soft:rgba(229,15,23,.14);
  --brand:#2e44b8; --brand-hover:#3b53d6; --brand-soft:rgba(46,68,184,.30);
  --brand-ink:#a9b8ff; --accent:#e50f17;
  --text-strong:#ffffff;
  --header-bg:rgba(10,13,23,.82);
  --hero-bg:#05070d; --hero-scrim:linear-gradient(180deg,rgba(10,13,23,.15) 0%,rgba(10,13,23,.45) 45%,rgba(10,13,23,.97) 100%);
  --hero-title:#ffffff; --hero-sub:#c3cbdd;
  --spec-bg:rgba(10,13,23,.8); --spec-color:#a9b8ff;
  --card-shadow:rgba(0,0,0,.5);
  --wa-bg:rgba(37,211,102,.12); --wa-border:rgba(37,211,102,.34); --wa-text:#4ade80;
  --hero-fit:cover; --hero-filter:brightness(.72) contrast(1.05) saturate(.95);
  --hero-align:center;
}
""",
    },
    "opcion-c": {
        "title": "Opción C · Claro con rojo",
        "sub": "Blanco + rojo actual, azul solo de apoyo",
        "css": """
:root{
  --canvas:#ffffff; --panel:#f7f7f9; --panel-soft:#efeff3; --panel-elevated:#ffffff;
  --line:#e5e5ea; --line-strong:#cdcdd6;
  --text:#131418; --muted:#5b5f6b; --white:#ffffff;
  --red:#d60f16; --red-hover:#b30c12; --red-soft:rgba(214,15,22,.10);
  --brand:#d60f16; --brand-hover:#b30c12; --brand-soft:rgba(214,15,22,.20);
  --brand-ink:#b30c12; --accent:#d60f16;
  --text-strong:#131418;
  --header-bg:rgba(255,255,255,.86);
  --hero-bg:#f2f2f5; --hero-scrim:linear-gradient(180deg,rgba(255,255,255,.10) 0%,rgba(255,255,255,.55) 55%,#ffffff 96%);
  --hero-title:#131418; --hero-sub:#3f4350;
  --spec-bg:rgba(255,255,255,.9); --spec-color:#b30c12;
  --card-shadow:rgba(19,20,24,.12);
  --wa-bg:#0b6b3a; --wa-border:#0b6b3a; --wa-text:#ffffff;
  --hero-fit:contain; --hero-filter:saturate(1.02);
  --hero-align:right center;
}
""",
    },
}

OVERRIDES = """
/* Capa de mapeo semantico sobre el CSS real del tema */
h1,h2,h3,h4,h5,h6,.brand__name,.hero__title{color:var(--text-strong)}
.btn--primary{background:var(--brand);box-shadow:0 10px 28px var(--brand-soft)}
.btn--primary:hover{background:var(--brand-hover);color:#fff}
.btn--wa{background:var(--wa-bg);border-color:var(--wa-border);color:var(--wa-text)}
.btn--wa:hover{background:var(--wa-bg);border-color:var(--wa-border);color:var(--wa-text);filter:brightness(1.12)}
.eyebrow{color:var(--brand-ink)}
.eyebrow__dot{background:var(--accent)}
.site-header{background:var(--header-bg)}
.bike-card__tag{background:var(--accent);color:#fff}
.bike-card__spec{background:var(--spec-bg);color:var(--spec-color)}
.bike-card__title a:hover{color:var(--brand-ink)}
.link-arrow:hover{color:var(--brand-ink)}
.bike-card:hover{box-shadow:0 22px 45px var(--card-shadow)}
.hero__media{background:var(--hero-bg)}
.hero__poster{object-fit:var(--hero-fit);object-position:var(--hero-align);filter:var(--hero-filter)}
.hero__scrim{background:var(--hero-scrim)}
.hero__title{color:var(--hero-title)}
.hero__subtitle{color:var(--hero-sub)}
.hero__eyebrow{color:var(--brand-ink);border-color:color-mix(in srgb,var(--brand-ink) 35%,transparent);background:color-mix(in srgb,var(--brand-ink) 10%,transparent)}
.hero__pulse{background:var(--accent);box-shadow:0 0 0 0 color-mix(in srgb,var(--accent) 55%,transparent)}
.hero__content{margin-top:-3.5rem}
"""

TEMPLATE = """<!doctype html>
<html lang="es" data-variant="{key}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MOTOPART TOTO · paleta {title}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{css}">
<style>{variant_css}{overrides}</style>
</head>
<body>
<header class="site-header">
  <div class="container header__inner">
    <a class="brand" href="#">
      <img class="brand__logo" src="{logo}" alt="Motopart Toto" width="48" height="48">
      <span class="brand__text"><span class="brand__name">MOTOPART TOTO</span><span class="brand__tag">Concesionario Yamaha</span></span>
    </a>
    <nav class="primary-nav" aria-label="Menu principal"><ul class="menu">
      <li><a href="#">Motocicletas</a></li><li><a href="#">Repuestos</a></li><li><a href="#">Servicio tecnico</a></li><li><a href="#">Nosotros</a></li><li><a href="#">Contacto</a></li>
    </ul></nav>
    <div class="header__actions">
      <a class="btn btn--wa btn--sm header__wa" href="#"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5Z"/></svg><span>WhatsApp</span></a>
      <button class="nav-toggle" type="button" aria-label="Abrir menu"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
    </div>
  </div>
</header>

<main>
<section class="hero">
  <div class="hero__media">
    <img class="hero__poster" src="{bike}" alt="Yamaha YZF-R25">
    <span class="hero__scrim"></span>
  </div>
  <div class="container hero__content">
    <div class="hero__copy">
      <p class="hero__eyebrow"><span class="hero__pulse"></span>Yamaha · Concesionario oficial</p>
      <h1 class="hero__title">Evolucionamos contigo.</h1>
      <p class="hero__subtitle">La pasion por Yamaha se vive en cada recorrido. Descubre motocicletas, accesorios y soluciones para cada camino.</p>
      <div class="hero__actions">
        <a class="btn btn--primary" href="#">Explorar motocicletas <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a class="btn btn--wa" href="#"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5Z"/></svg>Cotizar por WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div class="section-head__text">
        <p class="eyebrow"><span class="eyebrow__dot"></span>Gama Yamaha</p>
        <h2 class="section-title">Modelos destacados</h2>
        <p class="section-intro">Conoce la gama disponible y solicita asesoria personalizada.</p>
      </div>
      <a class="link-arrow" href="#">Ver catalogo <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
    <div class="bike-grid">
      <article class="bike-card">
        <a class="bike-card__media" href="#">
          <img src="{bike}" alt="Yamaha YZF-R25" width="720" height="460" loading="lazy">
          <span class="bike-card__spec">249 cc</span>
          <span class="bike-card__tag">Sport</span>
        </a>
        <div class="bike-card__body">
          <div class="bike-card__head"><p class="bike-card__kicker">Supersport</p><h3 class="bike-card__title"><a href="#">Yamaha YZF-R25</a></h3></div>
          <p class="bike-card__desc">Pura genetica de competicion R-World. Chasis liviano y agilidad indomable.</p>
          <div class="bike-card__actions">
            <a class="btn btn--ghost btn--sm" href="#">Ver modelo</a>
            <a class="btn btn--wa btn--sm" href="#"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5Z"/></svg><span>Consultar</span></a>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<section class="section section--panel">
  <div class="container">
    <div class="section-head">
      <div class="section-head__text">
        <p class="eyebrow"><span class="eyebrow__dot"></span>Promociones</p>
        <h2 class="section-title">Promociones vigentes</h2>
        <p class="section-intro">Campanas y beneficios disponibles por tiempo limitado.</p>
      </div>
    </div>
    <div class="actions"><a class="btn btn--primary" href="#">Consultar promociones</a></div>
  </div>
</section>
</main>
</body>
</html>
"""

for key, v in VARIANTS.items():
    html = TEMPLATE.format(
        key=key,
        title=v["title"],
        sub=v["sub"],
        css=CSS,
        logo=LOGO,
        bike=BIKE,
        variant_css=v["css"],
        overrides=OVERRIDES,
    )
    path = os.path.join(BASE, f"{key}.html")
    with open(path, "w", encoding="utf-8") as f:
        f.write(html)
    print("wrote", path)
