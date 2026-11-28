# -*- coding: utf-8 -*-
"""Tablero comparativo de paletas dibujado con PIL a partir de los tokens reales del tema."""
import os
from PIL import Image, ImageDraw, ImageFont, ImageEnhance

BASE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.abspath(os.path.join(BASE, "..", ".."))
LOGO = os.path.join(ROOT, "assets-provided", "motopart-toto-logo.jpeg")
BIKE = os.path.join(ROOT, "assets-provided", "fotografias", "2025__yzf_r25.webp")
FONTS = r"C:\Windows\Fonts"

W = 440
PAD = 20
LABEL_H = 62
HEADER_H = 56
HERO_H = 258
SEC_H = 470
S = 2


def f(name, size):
    return ImageFont.truetype(os.path.join(FONTS, name), int(size * S))


def monto(s, w="SemiBold"):
    return f("Montserrat-%s.ttf" % w, s)


BODY = lambda s: f("segoeui.ttf", s)
BODY_B = lambda s: f("segoeuib.ttf", s)


VARIANTS = [
    dict(key="actual", title="ACTUAL", sub="Grafito + rojo (entrega 1)",
         canvas="#0B0C10", panel="#121316", line="#23262D", line2="#323743",
         text="#E3E2E8", muted="#94A3B8", strong="#FFFFFF",
         brand="#E60012", brand_ink="#E60012", accent="#E60012",
         header_bg="#0F1116", hero_bg="#060709", dark=True,
         hero_title="#FFFFFF", hero_sub="#C3CAD6",
         wa_bg="#12351F", wa_border="#2A6B41", wa_text="#4ADE80",
         spec_bg="#0B0C10", spec_text="#FFB4AA"),
    dict(key="a", title="OPCIÓN A · CORPORATIVO CLARO", sub="Blanco + azul del logo + rojo de acento",
         canvas="#FFFFFF", panel="#F5F7FC", line="#E3E7EF", line2="#C9D1E0",
         text="#111521", muted="#59637A", strong="#111521",
         brand="#26348C", brand_ink="#26348C", accent="#E50F17",
         header_bg="#FFFFFF", hero_bg="#FFFFFF", dark=False,
         hero_title="#111521", hero_sub="#3D4658",
         wa_bg="#0B6B3A", wa_border="#0B6B3A", wa_text="#FFFFFF",
         spec_bg="#111521", spec_text="#FFFFFF"),
    dict(key="b", title="OPCIÓN B · AZUL NOCTURNO", sub="Grafito azulado + azul Yamaha",
         canvas="#0A0D17", panel="#111624", line="#222B40", line2="#33405C",
         text="#E5E9F2", muted="#94A3B8", strong="#FFFFFF",
         brand="#2E44B8", brand_ink="#A9B8FF", accent="#E50F17",
         header_bg="#0C1020", hero_bg="#05070D", dark=True,
         hero_title="#FFFFFF", hero_sub="#C3CBDD",
         wa_bg="#12351F", wa_border="#2A6B41", wa_text="#4ADE80",
         spec_bg="#0A0D17", spec_text="#A9B8FF"),
    dict(key="c", title="OPCIÓN C · CLARO CON ROJO", sub="Blanco + rojo actual, azul solo de apoyo",
         canvas="#FFFFFF", panel="#F7F7F9", line="#E5E5EA", line2="#CDCDD6",
         text="#131418", muted="#5B5F6B", strong="#131418",
         brand="#D60F16", brand_ink="#B30C12", accent="#D60F16",
         header_bg="#FFFFFF", hero_bg="#FFFFFF", dark=False,
         hero_title="#131418", hero_sub="#3F4350",
         wa_bg="#0B6B3A", wa_border="#0B6B3A", wa_text="#FFFFFF",
         spec_bg="#131418", spec_text="#FFFFFF"),
]


def hx(c):
    c = c.lstrip("#")
    return tuple(int(c[i:i + 2], 16) for i in (0, 2, 4))


def rr(d, box, radius, fill=None, outline=None, width=1):
    d.rounded_rectangle([int(v) for v in box], radius=int(radius), fill=fill, outline=outline, width=int(width))


def pill(d, box, fill=None, outline=None):
    rr(d, box, (box[3] - box[1]) / 2, fill, outline, S)


def txt(d, xy, s, font, fill, anchor="la"):
    d.text((int(xy[0]), int(xy[1])), s, font=font, fill=fill, anchor=anchor)


def cover(im, w, h):
    r = max(w / im.width, h / im.height)
    im2 = im.resize((max(1, int(im.width * r)), max(1, int(im.height * r))), Image.LANCZOS)
    left = (im2.width - w) // 2
    top = (im2.height - h) // 2
    return im2.crop((left, top, left + w, top + h))


def draw_column(v, x, y):
    canvas, panel, line, line2 = hx(v["canvas"]), hx(v["panel"]), hx(v["line"]), hx(v["line2"])
    textc, muted, strong = hx(v["text"]), hx(v["muted"]), hx(v["strong"])
    brand, brand_ink, accent = hx(v["brand"]), hx(v["brand_ink"]), hx(v["accent"])

    txt(d, (x + PAD * S, y + 8 * S), v["title"], monto(11, "Bold"), (24, 26, 34))
    txt(d, (x + PAD * S, y + 30 * S), v["sub"], BODY(8.6), (110, 115, 128))

    top = y + LABEL_H * S
    total_h = HEADER_H + HERO_H + SEC_H
    rr(d, (x, top, x + W * S, top + total_h * S), 14 * S, fill=canvas, outline=line, width=S)

    # header
    d.rectangle((x, top, x + W * S, top + HEADER_H * S), fill=hx(v["header_bg"]))
    d.line((x, top + HEADER_H * S, x + W * S, top + HEADER_H * S), fill=line, width=S)
    logo = Image.open(LOGO).convert("RGB").resize((30 * S, 30 * S), Image.LANCZOS)
    mask = Image.new("L", (30 * S, 30 * S), 0)
    ImageDraw.Draw(mask).ellipse((0, 0, 30 * S, 30 * S), fill=255)
    img.paste(logo, (int(x + PAD * S), int(top + 13 * S)), mask)
    d.ellipse((x + PAD * S, top + 13 * S, x + (PAD + 30) * S, top + 43 * S), outline=line2, width=S)
    txt(d, (x + (PAD + 38) * S, top + 19 * S), "MOTOPART TOTO", monto(8.6, "ExtraBold"), strong)
    txt(d, (x + (PAD + 38) * S, top + 32 * S), "CONCESIONARIO YAMAHA", monto(5.4, "SemiBold"), muted)

    xr = x + W * S - PAD * S
    d.ellipse((xr - 30 * S, top + 13 * S, xr, top + 43 * S), fill=panel, outline=line2, width=S)
    for i in range(3):
        yy = top + (23 + i * 6) * S
        d.line((xr - 21 * S, yy, xr - 9 * S, yy), fill=textc, width=S)
    wa_w = 68 * S
    wb = (xr - 38 * S - wa_w, top + 19 * S, xr - 38 * S, top + 39 * S)
    pill(d, wb, hx(v["wa_bg"]), hx(v["wa_border"]))
    txt(d, ((wb[0] + wb[2]) / 2, (wb[1] + wb[3]) / 2 - 4 * S), "WHATSAPP", monto(5.6, "Bold"), hx(v["wa_text"]), "mm")

    # hero
    hy = top + HEADER_H * S
    d.rectangle((x, hy, x + W * S, hy + HERO_H * S), fill=hx(v["hero_bg"]))
    ph_x0 = x + int(W * S * 0.40)
    ph_w = x + W * S - ph_x0
    photo = Image.open(BIKE).convert("RGB")
    photo = cover(photo, ph_w, HERO_H * S)
    if v["dark"]:
        photo = ImageEnhance.Brightness(photo).enhance(0.62)
        photo = ImageEnhance.Contrast(photo).enhance(1.06)
    img.paste(photo, (ph_x0, int(hy)))
    # fundido horizontal + inferior
    overlay = Image.new("RGBA", (W * S, HERO_H * S), (0, 0, 0, 0))
    od = ImageDraw.Draw(overlay)
    base = hx(v["hero_bg"])
    for xx in range(W * S):
        p = xx / (W * S)
        a = int(255 * max(0.0, min(1.0, (0.66 - p) / 0.26)))
        od.line((xx, 0, xx, HERO_H * S), fill=base + (a,))
    for yy in range(HERO_H * S):
        p = yy / (HERO_H * S)
        a = int(255 * max(0.0, min(1.0, (p - 0.55) / 0.45)))
        od.line((0, yy, W * S, yy), fill=base + (a,))
    img.paste(Image.alpha_composite(img.crop((int(x), int(hy), int(x + W * S), int(hy + HERO_H * S))).convert("RGBA"), overlay).convert("RGB"), (int(x), int(hy)))

    tx = x + PAD * S
    ty = hy + 22 * S
    eb = (tx, ty, tx + 150 * S, ty + 17 * S)
    pill(d, eb, None, accent)
    d.ellipse((tx + 8 * S, ty + 7 * S, tx + 12 * S, ty + 11 * S), fill=accent)
    txt(d, (tx + 17 * S, ty + 8.4 * S), "YAMAHA · CONCESIONARIO OFICIAL", monto(5.2, "Bold"), accent)

    txt(d, (tx, ty + 33 * S), "EVOLUCIONAMOS", monto(17, "ExtraBold"), hx(v["hero_title"]))
    txt(d, (tx, ty + 52 * S), "CONTIGO.", monto(17, "ExtraBold"), hx(v["hero_title"]))
    txt(d, (tx, ty + 80 * S), "La pasión por Yamaha se vive en", BODY(8.0), hx(v["hero_sub"]))
    txt(d, (tx, ty + 92 * S), "cada recorrido. Motos y accesorios.", BODY(8.0), hx(v["hero_sub"]))

    b1 = (tx, ty + 108 * S, tx + 158 * S, ty + 130 * S)
    pill(d, b1, brand)
    txt(d, ((b1[0] + b1[2]) / 2, (b1[1] + b1[3]) / 2 - 4 * S), "EXPLORAR MOTOCICLETAS", monto(5.6, "Bold"), (255, 255, 255), "mm")
    b2 = (tx, ty + 137 * S, tx + 158 * S, ty + 159 * S)
    pill(d, b2, hx(v["wa_bg"]), hx(v["wa_border"]))
    txt(d, ((b2[0] + b2[2]) / 2, (b2[1] + b2[3]) / 2 - 4 * S), "COTIZAR POR WHATSAPP", monto(5.6, "Bold"), hx(v["wa_text"]), "mm")

    # sección
    sy = hy + HERO_H * S
    d.ellipse((x + PAD * S, sy + 18 * S, x + (PAD + 5) * S, sy + 23 * S), fill=accent)
    txt(d, (x + (PAD + 11) * S, sy + 15 * S), "GAMA YAMAHA", monto(5.8, "Bold"), brand_ink)
    txt(d, (x + PAD * S, sy + 32 * S), "MODELOS DESTACADOS", monto(14.4, "ExtraBold"), strong)

    cx, cy = x + PAD * S, sy + 56 * S
    cw = (W - PAD * 2) * S
    card_h = 300 * S
    rr(d, (cx, cy, cx + cw, cy + card_h), 16 * S, fill=panel, outline=line, width=S)
    ph = 148 * S
    cphoto = cover(Image.open(BIKE).convert("RGB"), int(cw), int(ph))
    mask2 = Image.new("L", (int(cw), int(ph)), 0)
    ImageDraw.Draw(mask2).rounded_rectangle((0, 0, int(cw), int(ph * 2)), radius=16 * S, fill=255)
    img.paste(cphoto, (int(cx), int(cy)), mask2)
    pill(d, (cx + 12 * S, cy + 12 * S, cx + 68 * S, cy + 28 * S), hx(v["spec_bg"]), line)
    txt(d, (cx + 40 * S, cy + 16 * S), "249 CC", monto(5.4, "Bold"), hx(v["spec_text"]))
    pill(d, (cx + cw - 60 * S, cy + ph - 30 * S, cx + cw - 12 * S, cy + ph - 12 * S), accent)
    txt(d, (cx + cw - 36 * S, cy + ph - 25 * S), "SPORT", monto(5.4, "Bold"), (255, 255, 255))

    by = cy + ph + 14 * S
    txt(d, (cx + 14 * S, by), "SUPERSPORT LINE", monto(5.4, "SemiBold"), muted)
    txt(d, (cx + 14 * S, by + 11 * S), "YAMAHA YZF-R25", monto(10.6, "ExtraBold"), strong)
    txt(d, (cx + 14 * S, by + 30 * S), "Pura genética de competición R-World.", BODY(7.4), muted)
    txt(d, (cx + 14 * S, by + 42 * S), "Chasis liviano y agilidad indomable.", BODY(7.4), muted)
    bb1 = (cx + 14 * S, cy + card_h - 34 * S, cx + cw / 2 - 6 * S, cy + card_h - 12 * S)
    pill(d, bb1, panel, hx(v["line2"]))
    txt(d, ((bb1[0] + bb1[2]) / 2, (bb1[1] + bb1[3]) / 2 - 4 * S), "VER MODELO", monto(5.6, "Bold"), textc, "mm")
    bb2 = (cx + cw / 2 + 6 * S, cy + card_h - 34 * S, cx + cw - 14 * S, cy + card_h - 12 * S)
    pill(d, bb2, hx(v["wa_bg"]), hx(v["wa_border"]))
    txt(d, ((bb2[0] + bb2[2]) / 2, (bb2[1] + bb2[3]) / 2 - 4 * S), "CONSULTAR", monto(5.6, "Bold"), hx(v["wa_text"]), "mm")

    # muestras
    swy = sy + 380 * S
    labels = [("Fondo", v["canvas"]), ("Panel", v["panel"]), ("Texto", v["text"]),
              ("Secundario", v["muted"]), ("Principal", v["brand"]), ("Acento", v["accent"])]
    gap = (W - 2 * PAD - 6 * 26) / 5
    for i, (name, color) in enumerate(labels):
        sx = x + PAD * S + i * (26 + gap) * S
        d.ellipse((sx, swy, sx + 24 * S, swy + 24 * S), fill=hx(color), outline=line, width=S)
        txt(d, (sx + 12 * S, swy + 30 * S), color.upper(), monto(5.4, "SemiBold"), muted, "ma")
        txt(d, (sx + 12 * S, swy + 40 * S), name.upper(), monto(4.6, "SemiBold"), muted, "ma")

    txt(d, (x + PAD * S, sy + 440 * S), "Vista aproximada con los componentes y tokens del tema real.",
        BODY(6.2), muted)
    return total_h * S + LABEL_H * S


total_h = 100 + LABEL_H + HEADER_H + HERO_H + SEC_H + 34
img = Image.new("RGB", ((W * 4 + 5 * 26) * S, total_h * S), (246, 247, 250))
d = ImageDraw.Draw(img)

txt(d, (26 * S, 20 * S), "MOTOPART TOTO · OPCIONES DE PALETA", monto(12, "ExtraBold"), (20, 22, 30))
txt(d, (26 * S, 40 * S),
    "El logotipo es 68 % azul #26348C y la web actual no usa ese azul: es la causa más probable del comentario «cambiar colores».",
    BODY(7.8), (95, 100, 114))

for i, v in enumerate(VARIANTS):
    draw_column(v, (26 + i * (W + 26)) * S, 62 * S)

img = img.resize((img.width // S, img.height // S), Image.LANCZOS)
out = os.path.join(BASE, "comparativa-paletas.png")
img.save(out, optimize=True)
print("saved", out, img.size)
