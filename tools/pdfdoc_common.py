"""Mise en page commune des documents PDF de marque IVOIREPEDIA.

Le module fournit le gabarit A4 (couverture, en-tête, pied de page), les
styles de texte et les blocs réutilisables (tableaux, encadrés, chiffres
clés, graphiques). Il est consommé par `build_pdf_documents.py`, qui porte le
contenu des trois documents.

Les couleurs et la police viennent de l'application Flutter
(`app/lib/src/theme.dart`) : le PDF parle la même langue visuelle que le site.
"""

from __future__ import annotations

import copy
import os
import tempfile
from pathlib import Path

from PIL import Image as PILImage
from reportlab.lib.colors import HexColor
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import ParagraphStyle
from reportlab.lib.units import mm
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.pdfgen import canvas as pdfcanvas
from reportlab.platypus import (
    BaseDocTemplate,
    Flowable,
    Frame,
    KeepTogether,
    NextPageTemplate,
    PageBreak,
    PageTemplate,
    Paragraph,
    Spacer,
    Table,
    TableStyle,
)
from reportlab.platypus.tableofcontents import TableOfContents

ROOT = Path(__file__).resolve().parent.parent
FONTS = ROOT / "app" / "assets" / "fonts"
IMAGES = ROOT / "app" / "assets" / "images"

# Palette de l'application (theme.dart, display_settings.dart).
INK = HexColor("#16211B")
MUTED = HexColor("#5B6459")
FAINT = HexColor("#828A7E")
LINE = HexColor("#D9D3C5")
LINE_SOFT = HexColor("#EAE5D9")
CANVAS = HexColor("#F7F4ED")
IVORY = HexColor("#FDFBF6")
SAND = HexColor("#F3EDE0")
SUBTLE = HexColor("#F5F1E8")
PAPER = HexColor("#FFFFFF")
GREEN = HexColor("#0E7B45")
GREEN_DEEP = HexColor("#0A5C34")
ORANGE = HexColor("#F07C00")
ORANGE_DEEP = HexColor("#C35F00")
GOLD = HexColor("#E7B34A")
TERRACOTTA = HexColor("#B4552C")
HIGHLIGHT = HexColor("#FFF3E0")
NIGHT = HexColor("#171D16")
NIGHT_INK = HexColor("#EDE9DC")

PAGE_W, PAGE_H = A4
MARGIN_L = 48
MARGIN_R = 48
MARGIN_T = 66
MARGIN_B = 58
CONTENT_W = PAGE_W - MARGIN_L - MARGIN_R

FONT = "Inter"
FONT_SEMI = "Inter-SemiBold"
FONT_BOLD = "Inter-Bold"

TMPDIR = Path(tempfile.mkdtemp(prefix="ivoirepedia-pdf-"))


# --------------------------------------------------------------------------
# Polices et images
# --------------------------------------------------------------------------


def register_fonts() -> None:
    pdfmetrics.registerFont(TTFont(FONT, str(FONTS / "Inter-400.ttf")))
    pdfmetrics.registerFont(TTFont(FONT_SEMI, str(FONTS / "Inter-600.ttf")))
    pdfmetrics.registerFont(TTFont(FONT_BOLD, str(FONTS / "Inter-700.ttf")))
    pdfmetrics.registerFontFamily(
        FONT, normal=FONT, bold=FONT_BOLD, italic=FONT, boldItalic=FONT_BOLD
    )


def png(name: str) -> str:
    """Convertit un WebP de l'application en PNG lisible par ReportLab."""
    target = TMPDIR / f"{Path(name).stem}.png"
    if not target.exists():
        image = PILImage.open(IMAGES / name).convert("RGBA")
        image.save(target, "PNG")
    return str(target)


def image_size(path: str) -> tuple[int, int]:
    with PILImage.open(path) as image:
        return image.size


def sized(path: str, *, height: float | None = None, width: float | None = None):
    iw, ih = image_size(path)
    if height is not None:
        return height * iw / ih, height
    assert width is not None
    return width, width * ih / iw


# --------------------------------------------------------------------------
# Couleurs : contraste WCAG
# --------------------------------------------------------------------------


def _luminance(color: HexColor) -> float:
    def channel(value: float) -> float:
        return value / 12.92 if value <= 0.03928 else ((value + 0.055) / 1.055) ** 2.4

    return (
        0.2126 * channel(color.red)
        + 0.7152 * channel(color.green)
        + 0.0722 * channel(color.blue)
    )


def contrast(first: HexColor, second: HexColor) -> float:
    a, b = _luminance(first), _luminance(second)
    high, low = max(a, b), min(a, b)
    return (high + 0.05) / (low + 0.05)


def ratio(value: float) -> str:
    return f"{value:.1f}".replace(".", ",") + " : 1"


def hex_of(color: HexColor) -> str:
    return "#%02X%02X%02X" % (
        round(color.red * 255),
        round(color.green * 255),
        round(color.blue * 255),
    )


def rgb_of(color: HexColor) -> str:
    return "%d, %d, %d" % (
        round(color.red * 255),
        round(color.green * 255),
        round(color.blue * 255),
    )


# --------------------------------------------------------------------------
# Styles
# --------------------------------------------------------------------------

STYLES: dict[str, ParagraphStyle] = {}


def build_styles() -> dict[str, ParagraphStyle]:
    STYLES.clear()
    STYLES.update(
        {
            "body": ParagraphStyle(
                "body",
                fontName=FONT,
                fontSize=9.6,
                leading=15.2,
                textColor=INK,
                spaceAfter=7,
                alignment=4,  # justifié
            ),
            "body_left": ParagraphStyle(
                "body_left",
                fontName=FONT,
                fontSize=9.6,
                leading=15.2,
                textColor=INK,
                spaceAfter=7,
            ),
            "lead": ParagraphStyle(
                "lead",
                fontName=FONT,
                fontSize=11,
                leading=17.6,
                textColor=INK,
                spaceAfter=10,
            ),
            "small": ParagraphStyle(
                "small",
                fontName=FONT,
                fontSize=8.2,
                leading=12.4,
                textColor=MUTED,
                spaceAfter=5,
            ),
            "caption": ParagraphStyle(
                "caption",
                fontName=FONT,
                fontSize=7.6,
                leading=11,
                textColor=MUTED,
                spaceBefore=3,
                spaceAfter=10,
            ),
            "h1": ParagraphStyle(
                "h1",
                fontName=FONT_BOLD,
                fontSize=19,
                leading=24,
                textColor=GREEN_DEEP,
                spaceBefore=16,
                spaceAfter=10,
                keepWithNext=1,
            ),
            "h2": ParagraphStyle(
                "h2",
                fontName=FONT_BOLD,
                fontSize=12,
                leading=16,
                textColor=INK,
                spaceBefore=13,
                spaceAfter=6,
                keepWithNext=1,
            ),
            "h3": ParagraphStyle(
                "h3",
                fontName=FONT_SEMI,
                fontSize=10,
                leading=14,
                textColor=INK,
                spaceBefore=9,
                spaceAfter=4,
            ),
            "kicker": ParagraphStyle(
                "kicker",
                fontName=FONT_BOLD,
                fontSize=7.4,
                leading=10,
                textColor=ORANGE_DEEP,
                spaceBefore=6,
                spaceAfter=3,
            ),
            "cell": ParagraphStyle(
                "cell",
                fontName=FONT,
                fontSize=8,
                leading=11.4,
                textColor=INK,
            ),
            "cell_small": ParagraphStyle(
                "cell_small",
                fontName=FONT,
                fontSize=7.3,
                leading=10.2,
                textColor=INK,
            ),
            "cell_head": ParagraphStyle(
                "cell_head",
                fontName=FONT_BOLD,
                fontSize=7.6,
                leading=10.4,
                textColor=INK,
            ),
            "cell_muted": ParagraphStyle(
                "cell_muted",
                fontName=FONT,
                fontSize=8,
                leading=11.4,
                textColor=MUTED,
            ),
            "toc0": ParagraphStyle(
                "toc0",
                fontName=FONT_SEMI,
                fontSize=9.6,
                leading=20,
                textColor=INK,
                leftIndent=0,
            ),
            "toc1": ParagraphStyle(
                "toc1",
                fontName=FONT,
                fontSize=8.8,
                leading=15,
                textColor=MUTED,
                leftIndent=16,
            ),
            "mono": ParagraphStyle(
                "mono",
                fontName="Courier",
                fontSize=7.4,
                leading=10.6,
                textColor=INK,
            ),
            "quote": ParagraphStyle(
                "quote",
                fontName=FONT,
                fontSize=10.4,
                leading=16.4,
                textColor=TERRACOTTA,
                leftIndent=12,
                spaceBefore=6,
                spaceAfter=10,
            ),
        }
    )
    return STYLES


def st(name: str) -> ParagraphStyle:
    return STYLES[name]


# --------------------------------------------------------------------------
# Éléments de contenu
# --------------------------------------------------------------------------


class Heading(Paragraph):
    def __init__(self, text: str, level: int = 0):
        self.level = level
        self._text = text
        super().__init__(text, st("h1" if level == 0 else "h2"))


def h1(text: str) -> Heading:
    return Heading(text, 0)


def h2(text: str) -> Heading:
    return Heading(text, 1)


def p(text: str, style: str = "body") -> Paragraph:
    return Paragraph(text, st(style))


def kicker(text: str) -> Paragraph:
    return Paragraph(text.upper(), st("kicker"))


def bullets(items: list[str], style: str = "body_left", glyph: str = "—") -> list[Paragraph]:
    out = []
    for item in items:
        out.append(
            Paragraph(
                f'<font color="#C35F00">{glyph}</font>&nbsp;&nbsp;{item}',
                st(style),
            )
        )
    if out:
        out[-1] = Paragraph(
            f'<font color="#C35F00">{glyph}</font>&nbsp;&nbsp;{items[-1]}',
            ParagraphStyle(
                "last", parent=st(style), spaceAfter=9
            ),
        )
    return out


def numbered(items: list[str]) -> list[Paragraph]:
    out = []
    for index, item in enumerate(items, start=1):
        out.append(
            Paragraph(
                f'<font color="#0E7B45"><b>{index}.</b></font>&nbsp;&nbsp;{item}',
                st("body_left"),
            )
        )
    if out:
        out[-1] = Paragraph(
            f'<font color="#0E7B45"><b>{len(items)}.</b></font>&nbsp;&nbsp;{items[-1]}',
            ParagraphStyle("lastnum", parent=st("body_left"), spaceAfter=9),
        )
    return out


def cell(text: str, style: str = "cell") -> Paragraph:
    return Paragraph(text, st(style))


def table(
    header: list[str],
    rows: list[list[str]],
    widths: list[float],
    *,
    style: str = "cell",
    head_style: str = "cell_head",
    stripe: bool = True,
    align_top: bool = True,
) -> Table:
    data = [[cell(text, head_style) for text in header]]
    for row in rows:
        data.append([cell(text, style) if text is not None else "" for text in row])

    commands: list[tuple] = [
        ("BACKGROUND", (0, 0), (-1, 0), SAND),
        ("TEXTCOLOR", (0, 0), (-1, 0), INK),
        ("VALIGN", (0, 0), (-1, -1), "TOP" if align_top else "MIDDLE"),
        ("TOPPADDING", (0, 0), (-1, 0), 6),
        ("BOTTOMPADDING", (0, 0), (-1, 0), 6),
        ("TOPPADDING", (0, 1), (-1, -1), 5),
        ("BOTTOMPADDING", (0, 1), (-1, -1), 5),
        ("LEFTPADDING", (0, 0), (-1, -1), 6),
        ("RIGHTPADDING", (0, 0), (-1, -1), 6),
        ("LINEBELOW", (0, 0), (-1, 0), 0.6, LINE),
        ("LINEBELOW", (0, 1), (-1, -1), 0.35, LINE_SOFT),
        ("BOX", (0, 0), (-1, -1), 0.5, LINE_SOFT),
    ]
    if stripe:
        for index in range(1, len(data)):
            if index % 2 == 0:
                commands.append(("BACKGROUND", (0, index), (-1, index), IVORY))
    result = Table(data, colWidths=widths, repeatRows=1, hAlign="LEFT")
    result.setStyle(TableStyle(commands))
    return result


def state_table(
    header: list[str],
    rows: list[list[str]],
    widths: list[float],
    *,
    status_col: int = 3,
    style: str = "cell",
) -> Table:
    """Tableau dont la colonne d'état est colorée (livré / partiel / prévu)."""
    colors = {
        "Livré": "#0E7B45",
        "À mesurer": "#5B6459",
        "Partiel": "#C35F00",
        "Prévu": "#5B6459",
        "Hors MVP": "#828A7E",
        "En service": "#0E7B45",
        "Vérifié": "#0E7B45",
    }
    painted = []
    for row in rows:
        painted.append(
            [
                f'<font color="{colors[row[status_col]]}">{value}</font>'
                if index == status_col and row[status_col] in colors
                else value
                for index, value in enumerate(row)
            ]
        )
    return table(header, painted, widths, style=style)


def callout(title: str, text: str, *, tint: HexColor = HIGHLIGHT, bar: HexColor = ORANGE) -> Table:
    inner = [
        Paragraph(title.upper(), ParagraphStyle(
            "calloutTitle",
            fontName=FONT_BOLD,
            fontSize=7.4,
            leading=10,
            textColor=ORANGE_DEEP,
        )),
        Spacer(1, 3),
        Paragraph(text, ParagraphStyle(
            "calloutBody",
            fontName=FONT,
            fontSize=9,
            leading=14,
            textColor=INK,
        )),
    ]
    box = Table([[inner]], colWidths=[CONTENT_W])
    box.setStyle(
        TableStyle(
            [
                ("BACKGROUND", (0, 0), (-1, -1), tint),
                ("LINEBEFORE", (0, 0), (0, -1), 2.6, bar),
                ("LEFTPADDING", (0, 0), (-1, -1), 11),
                ("RIGHTPADDING", (0, 0), (-1, -1), 11),
                ("TOPPADDING", (0, 0), (-1, -1), 9),
                ("BOTTOMPADDING", (0, 0), (-1, -1), 9),
            ]
        )
    )
    return box


def figures(items: list[tuple[str, str]], columns: int = 4) -> Table:
    cells = []
    for value, label in items:
        cells.append(
            [
                Paragraph(value, ParagraphStyle(
                    "figValue", fontName=FONT_BOLD, fontSize=19, leading=22, textColor=GREEN_DEEP
                )),
                Spacer(1, 2),
                Paragraph(label, ParagraphStyle(
                    "figLabel", fontName=FONT, fontSize=7.6, leading=10.4, textColor=MUTED
                )),
            ]
        )
    width = CONTENT_W / columns
    grid = Table([cells], colWidths=[width] * len(cells))
    grid.setStyle(
        TableStyle(
            [
                ("BACKGROUND", (0, 0), (-1, -1), SAND),
                ("VALIGN", (0, 0), (-1, -1), "TOP"),
                ("LEFTPADDING", (0, 0), (-1, -1), 10),
                ("RIGHTPADDING", (0, 0), (-1, -1), 8),
                ("TOPPADDING", (0, 0), (-1, -1), 11),
                ("BOTTOMPADDING", (0, 0), (-1, -1), 11),
                ("LINEAFTER", (0, 0), (-2, -1), 0.5, IVORY),
            ]
        )
    )
    return grid


def kv(rows: list[tuple[str, str]], label_width: float = 118) -> Table:
    data = [
        [
            Paragraph(label, ParagraphStyle(
                "kvLabel", fontName=FONT_SEMI, fontSize=8, leading=11.4, textColor=MUTED
            )),
            Paragraph(value, st("cell")),
        ]
        for label, value in rows
    ]
    grid = Table(data, colWidths=[label_width, CONTENT_W - label_width], hAlign="LEFT")
    grid.setStyle(
        TableStyle(
            [
                ("VALIGN", (0, 0), (-1, -1), "TOP"),
                ("LEFTPADDING", (0, 0), (-1, -1), 0),
                ("RIGHTPADDING", (0, 0), (-1, -1), 8),
                ("TOPPADDING", (0, 0), (-1, -1), 4),
                ("BOTTOMPADDING", (0, 0), (-1, -1), 4),
                ("LINEBELOW", (0, 0), (-1, -2), 0.35, LINE_SOFT),
            ]
        )
    )
    return grid


def weave_rule(width: float = 140, height: float = 3) -> Table:
    third = width / 3
    grid = Table(
        [[""] * 3],
        colWidths=[third] * 3,
        rowHeights=[height],
        hAlign="LEFT",
    )
    grid.setStyle(
        TableStyle(
            [
                ("BACKGROUND", (0, 0), (0, 0), ORANGE),
                ("BACKGROUND", (1, 0), (1, 0), GOLD),
                ("BACKGROUND", (2, 0), (2, 0), GREEN),
                ("LEFTPADDING", (0, 0), (-1, -1), 0),
                ("RIGHTPADDING", (0, 0), (-1, -1), 0),
                ("TOPPADDING", (0, 0), (-1, -1), 0),
                ("BOTTOMPADDING", (0, 0), (-1, -1), 0),
            ]
        )
    )
    return grid


def spacer(height: float = 8) -> Spacer:
    return Spacer(1, height)


def code_block(lines: list[str], *, width: float = CONTENT_W) -> Table:
    """Bloc de code ou de JSON, sur fond sable, sans retour à la ligne forcé."""
    rows = []
    for line in lines:
        text = (
            line.replace("&", "&amp;")
            .replace("<", "&lt;")
            .replace(">", "&gt;")
            .replace("  ", "&nbsp;&nbsp;")
            or "&nbsp;"
        )
        rows.append([Paragraph(text, st("mono"))])
    box = Table(rows, colWidths=[width], hAlign="LEFT")
    box.setStyle(
        TableStyle(
            [
                ("BACKGROUND", (0, 0), (-1, -1), SAND),
                ("BOX", (0, 0), (-1, -1), 0.5, LINE_SOFT),
                ("LEFTPADDING", (0, 0), (-1, -1), 9),
                ("RIGHTPADDING", (0, 0), (-1, -1), 9),
                ("TOPPADDING", (0, 0), (-1, -1), 1),
                ("BOTTOMPADDING", (0, 0), (-1, -1), 1),
            ]
        )
    )
    return box


def toc() -> TableOfContents:
    entries = TableOfContents()
    entries.levelStyles = [st("toc0"), st("toc1")]
    entries.dotsMinLevel = 0
    return entries


class StaticToc(Flowable):
    """Table des matières calculée hors du document.

    ReportLab note le numéro de page au moment où il dessine le titre ; quand
    une passe déplace un titre, la table peut annoncer une page fausse sans
    que la convergence le détecte. On mesure donc les pages dans le PDF déjà
    produit, puis on redessine la table avec ces valeurs.
    """

    def __init__(self, entries: list[tuple[str, int]], width: float = CONTENT_W):
        super().__init__()
        self.entries = entries
        self.width = width
        # Une table longue se resserre au lieu de déborder sur une seconde
        # page, ce qui décalerait tous les numéros mesurés.
        self.row = 21 if len(entries) <= 30 else max(13.0, 620 / len(entries))
        self.height = 12 + len(entries) * self.row

    def wrap(self, availWidth, availHeight):
        return self.width, self.height

    def draw(self):
        c = self.canv
        y = self.height - 16
        for text, page in self.entries:
            label = text
            c.setFillColor(INK)
            c.setFont(FONT_SEMI, 9.6)
            c.drawString(0, y, label)
            label_width = pdfmetrics.stringWidth(label, FONT_SEMI, 9.6)
            page_text = str(page)
            c.setFont(FONT, 9.6)
            page_width = pdfmetrics.stringWidth(page_text, FONT, 9.6)
            c.setFillColor(MUTED)
            c.drawRightString(self.width, y, page_text)

            start = label_width + 8
            end = self.width - page_width - 8
            if end > start:
                c.setStrokeColor(LINE)
                c.setLineWidth(0.6)
                c.setDash(0.8, 3.2)
                c.line(start, y + 3, end, y + 3)
                c.setDash()
            y -= self.row


# --------------------------------------------------------------------------
# Flowables dessinés
# --------------------------------------------------------------------------


class Bars(Flowable):
    """Petit histogramme horizontal, sans dépendance graphique externe."""

    def __init__(
        self,
        rows: list[tuple[str, float, str]],
        *,
        width: float = CONTENT_W,
        bar_height: float = 13,
        gap: float = 9,
        label_width: float = 210,
        color: HexColor = GREEN,
    ):
        super().__init__()
        self.rows = rows
        self.width = width
        self.bar_height = bar_height
        self.gap = gap
        self.label_width = label_width
        self.color = color
        self.height = len(rows) * (bar_height + gap) + 4

    def wrap(self, availWidth, availHeight):
        return self.width, self.height

    def draw(self):
        canvas = self.canv
        maximum = max(value for _, value, _ in self.rows) or 1
        track = self.width - self.label_width - 66
        y = self.height - self.bar_height
        for label, value, caption in self.rows:
            canvas.setFillColor(INK)
            canvas.setFont(FONT, 8.2)
            canvas.drawRightString(self.label_width - 10, y + 3, label)
            canvas.setFillColor(SAND)
            canvas.roundRect(self.label_width, y, track, self.bar_height, 3, stroke=0, fill=1)
            canvas.setFillColor(self.color)
            canvas.roundRect(
                self.label_width,
                y,
                max(4, track * value / maximum),
                self.bar_height,
                3,
                stroke=0,
                fill=1,
            )
            canvas.setFillColor(MUTED)
            canvas.setFont(FONT_SEMI, 8)
            canvas.drawString(self.label_width + track + 8, y + 3, caption)
            y -= self.bar_height + self.gap


class Architecture(Flowable):
    """Schéma en couches : interfaces, serveur, données, services tiers."""

    def __init__(self, width: float = CONTENT_W):
        super().__init__()
        self.width = width
        self.height = 320

    def wrap(self, availWidth, availHeight):
        return self.width, self.height

    def _box(self, x, y, w, h, fill, stroke, radius=6):
        c = self.canv
        c.setFillColor(fill)
        c.setStrokeColor(stroke)
        c.setLineWidth(0.8)
        c.roundRect(x, y, w, h, radius, stroke=1, fill=1)

    def _label(self, x, y, text, *, size=8, font=FONT, color=INK):
        self.canv.setFillColor(color)
        self.canv.setFont(font, size)
        self.canv.drawString(x, y, text)

    def _arrow(self, x1, y1, x2, y2):
        c = self.canv
        c.setStrokeColor(FAINT)
        c.setFillColor(FAINT)
        c.setLineWidth(0.9)
        c.line(x1, y1, x2, y2)
        # pointe simple, horizontale ou verticale
        if abs(x2 - x1) >= abs(y2 - y1):
            direction = 1 if x2 > x1 else -1
            c.setFont(FONT, 6)
            c.line(x2, y2, x2 - 5 * direction, y2 + 2.6)
            c.line(x2, y2, x2 - 5 * direction, y2 - 2.6)
        else:
            direction = 1 if y2 > y1 else -1
            c.line(x2, y2, x2 - 2.6, y2 - 5 * direction)
            c.line(x2, y2, x2 + 2.6, y2 - 5 * direction)

    def draw(self):
        c = self.canv
        w = self.width

        # Bandeau interfaces
        self._box(0, 236, w, 74, SAND, LINE)
        self._label(12, 288, "INTERFACES", size=7.2, font=FONT_BOLD, color=ORANGE_DEEP)
        self._box(12, 246, 216, 36, PAPER, GREEN)
        self._label(22, 266, "Site web Flutter", size=9, font=FONT_SEMI, color=GREEN_DEEP)
        self._label(22, 253, "interface unique, bureau et mobile", size=7.2, color=MUTED)
        self._box(w - 228, 246, 216, 36, PAPER, GREEN)
        self._label(w - 218, 266, "Application Android", size=9, font=FONT_SEMI, color=GREEN_DEEP)
        self._label(w - 218, 253, "même code Dart, jeton propre", size=7.2, color=MUTED)

        # Serveur
        self._box(0, 96, w, 118, PAPER, LINE)
        self._label(12, 194, "SERVEUR ALWAYSDATA — HTTPS, BROTLI, EN-TÊTES DE SÉCURITÉ", size=7.2, font=FONT_BOLD, color=ORANGE_DEEP)
        self._box(12, 106, w - 24, 76, IVORY, GREEN_DEEP)
        self._label(22, 168, "Laravel 13.44.1  ·  PHP 8.3+", size=9, font=FONT_SEMI, color=GREEN_DEEP)
        self._label(22, 152, "routes/web.php  ·  /admin et pages pré-rendues", size=7.6)
        self._label(22, 139, "routes/api.php  ·  /api/v1 — 28 points d'entrée", size=7.6)
        self._label(22, 126, "App\\Services  ·  règles métier et workflow", size=7.6)
        self._label(22, 113, "Eloquent  ·  modèles, relations, transactions", size=7.6)

        # Données
        self._box(0, 34, 200, 50, SAND, LINE)
        self._label(12, 70, "DONNÉES", size=7.2, font=FONT_BOLD, color=ORANGE_DEEP)
        self._label(12, 56, "MariaDB (Alwaysdata)", size=8.6, font=FONT_SEMI)
        self._label(12, 43, "21 tables applicatives", size=7.2, color=MUTED)

        # Services
        self._box(214, 34, w - 214, 50, SAND, LINE)
        self._label(226, 70, "SERVICES EXTERNES", size=7.2, font=FONT_BOLD, color=ORANGE_DEEP)
        self._label(226, 56, "Mailjet (SMTP)   ·   stockage compatible S3", size=8.4, font=FONT_SEMI)
        self._label(226, 43, "courriels transactionnels  ·  copie hors-site", size=7.2, color=MUTED)

        # Flèches
        self._arrow(w / 2, 236, w / 2, 216)
        self._label(w / 2 + 5, 224, "JSON /api/v1, jeton porteur", size=7, color=MUTED)
        self._arrow(100, 96, 100, 86)
        self._arrow(300, 96, 300, 86)

        # Bandeau de bas de schéma
        c.setFillColor(GREEN_DEEP)
        c.rect(0, 0, w, 18, stroke=0, fill=1)
        c.setFillColor(IVORY)
        c.setFont(FONT_SEMI, 7.4)
        c.drawString(10, 6, "GitHub Actions : tests backend, tests Flutter, formatage, analyse, build web")


class Swatches(Flowable):
    """Grille de pastilles de couleur avec nom, code et usage."""

    def __init__(self, rows: list[tuple[str, HexColor, str]], columns: int = 3, width: float = CONTENT_W):
        super().__init__()
        self.rows = rows
        self.columns = columns
        self.width = width
        self.cell_w = width / columns
        self.cell_h = 54
        self.height = ((len(rows) + columns - 1) // columns) * (self.cell_h + 8) + 4

    def wrap(self, availWidth, availHeight):
        return self.width, self.height

    def draw(self):
        c = self.canv
        for index, (name, color, usage) in enumerate(self.rows):
            column = index % self.columns
            line = index // self.columns
            x = column * self.cell_w
            y = self.height - (line + 1) * (self.cell_h + 8)
            c.setFillColor(color)
            c.setStrokeColor(LINE_SOFT)
            c.setLineWidth(0.5)
            c.roundRect(x, y + 20, 46, 30, 3, stroke=1, fill=1)
            c.setFillColor(INK)
            c.setFont(FONT_SEMI, 8)
            c.drawString(x + 54, y + 42, name)
            c.setFont(FONT, 7.2)
            c.setFillColor(MUTED)
            c.drawString(x + 54, y + 32, hex_of(color))
            c.drawString(x + 54, y + 23, usage)


def color_chip(name: str, color: HexColor, usage: str = "") -> Table:
    label = Paragraph(
        f'<b>{name}</b><br/><font color="#5B6459" size="7">{hex_of(color)}</font>'
        + (f'<br/><font color="#5B6459" size="7">{usage}</font>' if usage else ""),
        ParagraphStyle("chip", fontName=FONT, fontSize=8, leading=10.6, textColor=INK),
    )
    grid = Table([["", label]], colWidths=[30, CONTENT_W / 3 - 34], rowHeights=[30])
    grid.setStyle(
        TableStyle(
            [
                ("BACKGROUND", (0, 0), (0, 0), color),
                ("LINEAFTER", (0, 0), (0, 0), 0.5, LINE),
                ("VALIGN", (0, 0), (-1, -1), "MIDDLE"),
                ("LEFTPADDING", (0, 0), (0, 0), 0),
                ("RIGHTPADDING", (0, 0), (0, 0), 0),
                ("TOPPADDING", (0, 0), (-1, -1), 0),
                ("BOTTOMPADDING", (0, 0), (-1, -1), 0),
                ("LEFTPADDING", (1, 0), (1, 0), 8),
            ]
        )
    )
    return grid


def logo_clearspace(path: str, height: float = 64) -> Flowable:
    class Space(Flowable):
        def wrap(self, availWidth, availHeight):
            self.w = min(availWidth, CONTENT_W)
            self.h = height * 2.9
            return self.w, self.h

        def draw(self):
            c = self.canv
            w, h = self.w, self.h
            margin = height * 0.25
            iw, ih = sized(path, height=height)
            box_w = iw + 2 * margin
            box_h = ih + 2 * margin
            left = (w - box_w) / 2
            base = 3 * margin

            # Zone minimale : le cadre pointillé s'écarte d'une marge x du
            # cadre du logo, lui-même à x de l'image.
            c.setStrokeColor(LINE)
            c.setDash(2, 2)
            c.setLineWidth(0.7)
            c.rect(
                left - margin,
                base - margin,
                box_w + 2 * margin,
                box_h + 2 * margin,
            )
            c.setDash()
            c.setStrokeColor(LINE_SOFT)
            c.rect(left, base, box_w, box_h, stroke=1, fill=0)
            c.drawImage(path, left + margin, base + margin, iw, ih, mask="auto")

            c.setFillColor(FAINT)
            c.setFont(FONT, 6.6)
            c.drawString(2, h - 9, "zone de respiration minimale")
            c.drawCentredString(left - margin / 2, base + box_h / 2 - 2, "x")
            c.drawCentredString(left + box_w + margin / 2, base + box_h / 2 - 2, "x")
            c.drawCentredString(left + box_w / 2, base - margin / 2 - 2, "x")

    return Space()


def logo_misuse(path: str) -> Flowable:
    class Misuse(Flowable):
        def wrap(self, availWidth, availHeight):
            self.w = CONTENT_W
            self.h = 96
            return self.w, self.h

        def draw(self):
            c = self.canv
            gut = 8
            cell_w = (self.w - 2 * gut) / 3
            demos = ["Sur un aplat saturé", "Étiré", "Trop petit"]
            for index in range(3):
                x = index * (cell_w + gut)
                c.setFillColor(ORANGE if index == 0 else IVORY)
                c.setStrokeColor(LINE_SOFT)
                c.rect(x, 20, cell_w, 66, stroke=1, fill=1)
                if index == 0:
                    iw, ih = sized(path, height=34)
                    c.drawImage(path, x + (cell_w - iw) / 2, 36, iw, ih, mask="auto")
                elif index == 1:
                    iw, ih = sized(path, width=cell_w - 18)
                    c.drawImage(path, x + 9, 52 - ih / 4, iw, ih * 0.45, mask="auto")
                else:
                    iw, ih = sized(path, height=12)
                    c.drawImage(path, x + (cell_w - iw) / 2, 47, iw, ih, mask="auto")
                c.setStrokeColor(HexColor("#C0392B"))
                c.setLineWidth(1.2)
                c.line(x + 6, 24, x + cell_w - 6, 82)
                c.setFillColor(MUTED)
                c.setFont(FONT, 7)
                c.drawString(x, 6, demos[index])

    return Misuse()


# --------------------------------------------------------------------------
# Gabarit
# --------------------------------------------------------------------------


def kente_strip(c: pdfcanvas.Canvas, x: float, y: float, width: float, height: float) -> None:
    blocks = [
        (14, ORANGE),
        (4, INK),
        (22, GREEN),
        (5, GOLD),
        (10, ORANGE),
        (18, GOLD),
        (5, INK),
        (14, GREEN),
        (6, IVORY),
    ]
    unit = sum(block[0] for block in blocks)
    scale = height / 6
    drawn = 0.0
    while drawn < width:
        for block_width, color in blocks:
            w = block_width * scale
            if drawn + w > width:
                w = width - drawn
            if w <= 0:
                return
            c.setFillColor(color)
            c.rect(x + drawn, y, w + 0.3, height, stroke=0, fill=1)
            drawn += w

    # Trame fine, comme le pagne.
    c.setStrokeColor(INK)
    c.setLineWidth(0.25)
    c.setStrokeAlpha(0.10)
    step = max(4.0, height * 0.8)
    position = x
    while position < x + width:
        c.line(position, y, position, y + height)
        position += step
    c.setStrokeAlpha(1)


def draw_text_block(
    c: pdfcanvas.Canvas,
    text: str,
    font: str,
    size: float,
    leading: float,
    center: float,
    y: float,
    color: HexColor,
    max_width: float,
    align: str = "center",
) -> float:
    words = text.split()
    lines: list[str] = []
    current = ""
    for word in words:
        trial = f"{current} {word}".strip()
        if pdfmetrics.stringWidth(trial, font, size) <= max_width or not current:
            current = trial
        else:
            lines.append(current)
            current = word
    if current:
        lines.append(current)

    c.setFillColor(color)
    c.setFont(font, size)
    for line in lines:
        if align == "center":
            c.drawCentredString(center, y, line)
        else:
            c.drawString(center, y, line)
        y -= leading
    return y


class Document(BaseDocTemplate):
    def __init__(self, filename: str, config: dict, **extra):
        super().__init__(
            filename,
            pagesize=A4,
            leftMargin=MARGIN_L,
            rightMargin=MARGIN_R,
            topMargin=MARGIN_T,
            bottomMargin=MARGIN_B,
            title=config["title"],
            author="IVOIREPEDIA",
            subject=config["subtitle"],
            creator="IVOIREPEDIA — générateur de documents",
            **extra,
        )
        self.config = config
        self._seq = 0

        cover = PageTemplate(
            id="cover",
            frames=[Frame(0, 0, PAGE_W, PAGE_H, id="coverframe", showBoundary=0)],
            onPage=self._cover,
        )
        body = PageTemplate(
            id="body",
            frames=[
                Frame(
                    MARGIN_L,
                    MARGIN_B,
                    CONTENT_W,
                    PAGE_H - MARGIN_T - MARGIN_B,
                    id="frame",
                    leftPadding=0,
                    rightPadding=0,
                    topPadding=0,
                    bottomPadding=0,
                )
            ],
            onPage=self._decorate,
        )
        self.addPageTemplates([cover, body])

    # -- couverture --------------------------------------------------------
    def _cover(self, c: pdfcanvas.Canvas, _template) -> None:
        cfg = self.config
        c.setFillColor(IVORY)
        c.rect(0, 0, PAGE_W, PAGE_H, stroke=0, fill=1)

        kente_strip(c, 0, PAGE_H - 16, PAGE_W, 10)
        kente_strip(c, 0, 0, PAGE_W, 6)

        emblem = png("marque.webp")
        iw, ih = sized(emblem, height=104)
        c.drawImage(emblem, (PAGE_W - iw) / 2, PAGE_H - 190, iw, ih, mask="auto")

        c.setFillColor(FAINT)
        c.setFont(FONT_SEMI, 7)
        c.drawCentredString(PAGE_W / 2, PAGE_H - 214, cfg["ref"] + "  ·  " + cfg["date"])

        c.setFillColor(ORANGE_DEEP)
        c.setFont(FONT_BOLD, 8.2)
        c.drawCentredString(PAGE_W / 2, PAGE_H - 300, cfg["kicker"])

        y = PAGE_H - 356
        y = draw_text_block(
            c,
            cfg["title"],
            FONT_BOLD,
            33,
            40,
            PAGE_W / 2,
            y,
            GREEN_DEEP,
            PAGE_W - 150,
        )

        # Filet tissé sous le titre
        rule_y = y - 6
        third = 44
        for index, color in enumerate((ORANGE, GOLD, GREEN)):
            c.setFillColor(color)
            c.rect(PAGE_W / 2 - 1.5 * third + index * third, rule_y, third, 3, stroke=0, fill=1)

        y = draw_text_block(
            c,
            cfg["subtitle"],
            FONT,
            12.4,
            19,
            PAGE_W / 2,
            rule_y - 34,
            MUTED,
            PAGE_W - 190,
        )

        # Bloc d'identification
        box_w = 330
        box_h = 96
        box_x = (PAGE_W - box_w) / 2
        box_y = 132
        c.setFillColor(SAND)
        c.roundRect(box_x, box_y, box_w, box_h, 8, stroke=0, fill=1)
        label_y = box_y + box_h - 24
        for label, value in cfg["meta"]:
            c.setFillColor(FAINT)
            c.setFont(FONT_SEMI, 6.8)
            c.drawString(box_x + 18, label_y, label.upper())
            c.setFillColor(INK)
            c.setFont(FONT, 8.2)
            c.drawRightString(box_x + box_w - 18, label_y, value)
            label_y -= 24

        c.setFillColor(MUTED)
        c.setFont(FONT, 7.2)
        c.drawCentredString(PAGE_W / 2, 108, cfg["tagline"])


    # -- pages intérieures -------------------------------------------------
    def _decorate(self, c: pdfcanvas.Canvas, _template) -> None:
        cfg = self.config
        c.setFillColor(CANVAS)
        c.rect(0, 0, PAGE_W, PAGE_H, stroke=0, fill=1)

        # En-tête
        c.setFillColor(GREEN_DEEP)
        c.setFont(FONT_BOLD, 7)
        c.drawString(MARGIN_L, PAGE_H - 40, "IVOIREPEDIA")
        c.setFillColor(FAINT)
        c.setFont(FONT, 7)
        c.drawRightString(PAGE_W - MARGIN_R, PAGE_H - 40, f'{cfg["ref"]}  ·  {cfg["short"]}')
        c.setStrokeColor(LINE)
        c.setLineWidth(0.5)
        c.line(MARGIN_L, PAGE_H - 50, PAGE_W - MARGIN_R, PAGE_H - 50)

        # Pied de page
        c.setStrokeColor(LINE_SOFT)
        c.line(MARGIN_L, 42, PAGE_W - MARGIN_R, 42)
        c.setFillColor(FAINT)
        c.setFont(FONT, 6.8)
        c.drawString(MARGIN_L, 30, cfg["tagline"])
        c.setFillColor(MUTED)
        c.setFont(FONT_SEMI, 7)
        c.drawRightString(PAGE_W - MARGIN_R, 30, f"Page {c.getPageNumber()}")

    # -- table des matières ------------------------------------------------
    def beforeDocument(self) -> None:
        # Chaque passe de multiBuild repart de zéro : sans cela, les clés de
        # signets changent à chaque passe et la table des matières ne converge
        # jamais.
        self._seq = 0

    def afterFlowable(self, flowable) -> None:
        if isinstance(flowable, Heading):
            level = flowable.level
            text = flowable.getPlainText()
            key = f"h{level}-{self._seq}"
            self._seq += 1
            self.canv.bookmarkPage(key)
            self.canv.addOutlineEntry(text, key, level=level, closed=False)
            # Seuls les titres de premier niveau entrent dans la table des
            # matières : une table trop longue déborde, change la pagination
            # et empêche la convergence du multiBuild.
            if level == 0:
                self.notify("TOCEntry", (level, text, self.page, key))


def cover_story() -> list:
    """La couverture est peinte par le gabarit ; il ne reste qu'à tourner."""
    return [NextPageTemplate("body"), PageBreak()]


def heading_pages(path: Path, story: list) -> list[tuple[str, int]]:
    """Page réelle de chaque titre de niveau 1, mesurée dans un PDF produit."""
    import pymupdf

    entries: list[tuple[str, int]] = []
    with pymupdf.open(path) as pdf:
        for flowable in story:
            if not isinstance(flowable, Heading) or flowable.level != 0:
                continue
            text = flowable.getPlainText()
            page = 0
            for index, page_object in enumerate(pdf):
                found = False
                for block in page_object.get_text("dict")["blocks"]:
                    for line in block.get("lines", []):
                        for span in line.get("spans", []):
                            if span["size"] >= 17 and span["text"].strip() == text:
                                found = True
                                break
                        if found:
                            break
                    if found:
                        break
                if found:
                    page = index + 1
                    break
            entries.append((text, page))
    return entries


def render_document(doc: "BaseDocTemplate", cfg: dict, story: list, target: Path) -> None:
    """Deux passes : plan de mesure sur une copie, puis document définitif."""
    mesure = TMPDIR / f"{target.stem}-mesure.pdf"
    try:
        # La passe de mesure remplace la table par un bloc court : la table
        # définitive tient sur une page, et la mesure doit voir la même
        # pagination qu'elle, sinon tous les numéros sont décalés.
        measure_story = copy.deepcopy(story)
        for index, flowable in enumerate(measure_story):
            if isinstance(flowable, TableOfContents):
                measure_story[index] = Spacer(1, 100)
                break
        Document(str(mesure), cfg).multiBuild(measure_story)
        entries = heading_pages(mesure, story)
    except Exception:
        doc.multiBuild(story)
        return

    for index, flowable in enumerate(story):
        if isinstance(flowable, TableOfContents):
            story[index] = StaticToc(entries)
            break

    Document(str(target), cfg).multiBuild(story)
