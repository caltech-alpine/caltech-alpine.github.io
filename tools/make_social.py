#!/usr/bin/env python3
"""
=============================================================================
 make_social.py — build the link-preview image.
=============================================================================

     python tools/make_social.py     ->  assets/images/social-default.png

 This is the picture Slack, iMessage and Twitter show when somebody pastes a
 link to the site. Without one they show a grey box, which is a poor first
 impression given how much of this club's sharing happens in Slack.

 It is a FALLBACK. Drop a real photograph at assets/images/social.jpg — 1200
 by 630, people visible — and the site uses that instead automatically. This
 exists so the site is never bare while you find one.

 Requires: pillow, svglib, reportlab, rlPyCairo, cairosvg (only to run the
 script; the output PNG is committed, so nobody else needs them).
=============================================================================
"""

import io
import os
import sys

from PIL import Image, ImageDraw, ImageFont

HERE = os.path.dirname(os.path.abspath(__file__))
ROOT = os.path.dirname(HERE)
IMAGES = os.path.join(ROOT, "assets", "images")
OUT = os.path.join(IMAGES, "social-default.png")

sys.path.insert(0, HERE)
import palette                                          # noqa: E402

W, H = 1200, 630

# NO COLOUR LITERALS. Every one of these is read from assets/css/style.css by
# tools/palette.py, because all four were hand-typed here and three had drifted:
#
#   ALPENGLOW  was (192, 82, 45) against --alpenglow's (190, 81, 45). Found
#              2026-08-27, as a visible seam beside a mark drawn from the real
#              value.
#   PAPER      was (236, 231, 221) against --on-dark's (237, 232, 222). One
#              point off on all three channels.
#   MUTED      was (150, 156, 150) against --on-dark-mute's (163, 168, 164),
#              which is not a near-miss but a different, darker grey.
#
# This image is the first thing most people see of the site, in a Slack unfurl
# beside nothing that would give the drift away. Ask for the token.
INK = palette.rgb("ink")
PAPER = palette.rgb("on-dark")               # body text on a dark field
MUTED = palette.rgb("on-dark-mute")          # the eyebrow and the URL
ALPENGLOW = palette.rgb("alpenglow")         # the accent rule and the tagline


def mark_layer(size):
    """The club mark, rasterised from assets/images/favicon.svg.

    THE WORDLESS MARK, not logo.svg. This panel sets "CALTECH" and "ALPINE
    CLUB" as type on the left; logo.svg has both words drawn into it, so using
    it here would print the club's name twice on one image. It is also a wide
    lockup and this slot is a square.


    Imported here rather than at module scope: cairosvg is the one dependency
    this script has that is awkward to install, and the rest of the image is
    still worth generating without it.
    """
    # favicon-ON-DARK, because this panel is ink. favicon.svg paints its
    # mountain ink and flips it only under a prefers-color-scheme media query,
    # which cairosvg never fires, so until 2026-12-16 the mountain was ink on
    # ink and the preview showed a bare orange arc.
    svg = os.path.join(IMAGES, "favicon-on-dark.svg")
    if not os.path.exists(svg):
        return None
    try:
        import cairosvg
    except ImportError:
        print("  note: cairosvg missing, so the mark is omitted")
        return None
    png = cairosvg.svg2png(url=svg, output_width=size, output_height=size)
    return Image.open(io.BytesIO(png)).convert("RGBA")


def font(size, bold=False):
    """A real font if this machine has one, otherwise Pillow's built-in."""
    candidates = [
        r"C:\Windows\Fonts\arialbd.ttf" if bold else r"C:\Windows\Fonts\arial.ttf",
        "/System/Library/Fonts/Helvetica.ttc",
        "/usr/share/fonts/truetype/dejavu/DejaVuSans%s.ttf" % ("-Bold" if bold else ""),
    ]
    for path in candidates:
        if os.path.exists(path):
            try:
                return ImageFont.truetype(path, size)
            except Exception:
                pass
    return ImageFont.load_default()


def topo_layer():
    """The Mt Wilson contour map, rendered and tinted for use as texture."""
    svg = os.path.join(IMAGES, "mt-wilson-topo.svg")
    if not os.path.exists(svg):
        return None
    try:
        from svglib.svglib import svg2rlg
        from reportlab.graphics import renderPM
    except ImportError:
        print("  (svglib not installed — skipping the contour texture)")
        return None

    # The map draws with currentColor, which rasterises to black — invisible
    # against a dark background. Force the strokes white and render on black,
    # so the luminance of the result IS the mask: bright where a contour is.
    tmp_svg = os.path.join(HERE, "_topo_white.svg")
    with open(svg, encoding="utf-8") as fh:
        markup = fh.read().replace("currentColor", "#ffffff")
    with open(tmp_svg, "w", encoding="utf-8") as fh:
        fh.write(markup)

    drawing = svg2rlg(tmp_svg)
    scale = (W * 1.15) / drawing.width
    drawing.scale(scale, scale)
    drawing.width *= scale
    drawing.height *= scale

    tmp = os.path.join(HERE, "_topo_tmp.png")
    renderPM.drawToFile(drawing, tmp, fmt="PNG", bg=0x000000)
    layer = Image.open(tmp).convert("L")
    os.remove(tmp)
    os.remove(tmp_svg)
    return layer


def main():
    img = Image.new("RGB", (W, H), INK)

    texture = topo_layer()
    if texture is not None:
        texture = texture.resize((int(W * 1.15), int(texture.height * (W * 1.15) / texture.width)))
        mask = Image.eval(texture, lambda v: int(v * 0.16))     # ~16% strength
        white = Image.new("RGB", texture.size, (255, 255, 255))
        img.paste(white, (-int(W * 0.07), -int(texture.height * 0.18)), mask)

    d = ImageDraw.Draw(img)

    # CENTRED, AND EVERYTHING THAT MATTERS INSIDE THE MIDDLE SQUARE (2026-12-16).
    # Google Search shows this image as a SQUARE thumbnail cut from the
    # centre, and the old left-aligned layout came out as "LPINE CLUB" beside
    # half an arc. Slack and iMessage still show the full 1200x630, where a
    # centred card reads fine. The mark, the eyebrow and the name all sit in
    # x = 285..915, the square Google keeps; the assert measures it.
    def centre(text, y, f, fill):
        w = d.textlength(text, font=f)
        d.text(((W - w) / 2.0, y), text, font=f, fill=fill)
        return w

    mark = mark_layer(210)
    if mark is not None:
        # The C's centre is 18 units right of the frame's (cx 274 of 512), so
        # the frame is nudged left by that much to centre the C, not the box.
        img.paste(mark, ((W - 210) // 2 - 7, 56), mark)

    centre("C A L T E C H", 300, font(28, True), MUTED)
    name_w = centre("ALPINE CLUB", 340, font(86, True), (255, 255, 255))
    assert name_w <= 610, "name %d px overflows the square crop" % name_w

    # The site's identity line, the same sentence the homepage h1 carries.
    centre("Trips, shared gear, and people to go with.", 462, font(34), ALPENGLOW)
    centre("Hiking · backpacking · climbing · skiing", 515, font(27), PAPER)
    centre("alpine.caltech.edu", 568, font(24), MUTED)

    img.save(OUT, "PNG", optimize=True)
    print("  wrote %s (%.0f KB, %dx%d)"
          % (os.path.relpath(OUT, ROOT), os.path.getsize(OUT) / 1024.0, W, H))


if __name__ == "__main__":
    main()
