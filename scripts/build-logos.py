"""Builds the temporary brand logo + dummy client logos as outlined SVG (no font dependency)."""
from fontTools.ttLib import TTFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
import os
F = 'public/assets/fonts/'
fonts = {k: TTFont(F + v) for k, v in {'dark': 'MDNichrome-Dark.woff2', 'bold': 'MDNichrome-Bold.woff2', 'sans': 'NeueMontreal-Medium.woff2'}.items()}
INK, BLUE, NAVY, YEL, WHITE = '#1D1B1C', '#1D4ED8', '#0B2265', '#FFD000', '#FFFFFF'

def text_path(font, text, size, x=0, y=0, track=0):
    gs, cmap = font.getGlyphSet(), font.getBestCmap()
    upm = font['head'].unitsPerEm; s = size / upm
    pen = SVGPathPen(gs); cx = 0
    for ch in text:
        if ch == ' ': cx += font['hmtx']['space'][0] if 'space' in gs else upm * .3; continue
        g = cmap.get(ord(ch))
        if not g: continue
        gs[g].draw(TransformPen(pen, (s, 0, 0, -s, x + cx * s, y)))
        cx += gs[g].width + track * upm
    return pen.getCommands(), cx * s

def svg(w, h, body, label):
    return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w} {h}" role="img" aria-label="{label.replace(chr(38), '&amp;')}">\n{body}\n</svg>\n'

def extruded(d, depth=9, face=WHITE, side=YEL, stroke=INK, sw=3):
    back = f'<path d="{d}" transform="translate({depth} {depth})" fill="{side}" stroke="{stroke}" stroke-width="{sw}" stroke-linejoin="round"/>'
    mid = ''.join(f'<path d="{d}" transform="translate({i} {i})" fill="{side}"/>' for i in range(depth - 1, 0, -1))
    return back + mid + f'<path d="{d}" fill="{face}" stroke="{stroke}" stroke-width="{sw}" stroke-linejoin="round"/>'

# ---- brand logo (stacked, tilted, extruded) -------------------------------
d1, w1 = text_path(fonts['dark'], 'WHIMSI', 78, 20, 88, .01)
d2, w2 = text_path(fonts['dark'], 'SOCIAL', 78, 34, 160, .01)
bubble = f'<path d="M{max(w1,w2)+38} 40 h34 a10 10 0 0 1 10 10 v20 a10 10 0 0 1 -10 10 h-16 l-12 12 v-12 h-6 a10 10 0 0 1 -10 -10 v-20 a10 10 0 0 1 10 -10z" fill="{YEL}" stroke="{INK}" stroke-width="3"/>'
W = int(max(w1, w2) + 110); H = 200
body = f'<g transform="rotate(-6 {W/2} {H/2})">{extruded(d1 + " " + d2)}{bubble}</g>'
open('public/assets/brand/logo-primary.svg', 'w').write(svg(W, H, '  <!-- TEMPORARY development logo. Replace with the approved logo. -->\n  ' + body, 'Whimsi Social'))
open('public/assets/brand/logo-stacked.svg', 'w').write(svg(W, H, '  ' + body, 'Whimsi Social'))
dm, wm = text_path(fonts['dark'], 'WS', 96, 18, 112, .0)
open('public/assets/brand/logo-mark.svg', 'w').write(svg(int(wm + 50), 140, f'  <g transform="rotate(-6 70 70)">{extruded(dm, 7)}</g>', 'Whimsi Social'))
df, wf = text_path(fonts['dark'], 'W', 44, 0, 0)
open('public/assets/brand/favicon.svg', 'w').write(svg(64, 64, f'  <rect width="64" height="64" rx="14" fill="{BLUE}"/><g transform="translate({(64-wf)/2 - 1} 50)">{extruded(df, 3, WHITE, YEL, INK, 2)}</g>', 'Whimsi Social'))

# ---- dummy client logos (fictional brands) --------------------------------
clients = [('NORTHWIND', 'dark', 'circle'), ('Pebble & Co', 'sans', 'dot'), ('LUMEN LABS', 'bold', 'bars'), ('Brightfold', 'sans', 'square'),
           ('KIWI CREW', 'dark', 'leaf'), ('Saltbox', 'sans', 'wave'), ('HALO FIT', 'bold', 'ring'), ('Marigold', 'sans', 'sun')]
marks = {
 'circle': lambda c: f'<circle cx="24" cy="30" r="16" fill="{c}"/>',
 'dot': lambda c: f'<circle cx="24" cy="30" r="9" fill="{c}"/><circle cx="24" cy="30" r="16" fill="none" stroke="{c}" stroke-width="3"/>',
 'bars': lambda c: ''.join(f'<rect x="{10+i*10}" y="{40-h}" width="7" height="{h}" rx="2" fill="{c}"/>' for i, h in enumerate((12, 22, 30))),
 'square': lambda c: f'<rect x="9" y="15" width="30" height="30" rx="6" transform="rotate(12 24 30)" fill="{c}"/>',
 'leaf': lambda c: f'<path d="M10 44 C10 22 26 14 40 14 C40 32 30 44 10 44Z" fill="{c}"/>',
 'wave': lambda c: f'<path d="M8 34 q8 -12 16 0 t16 0" fill="none" stroke="{c}" stroke-width="5" stroke-linecap="round"/>',
 'ring': lambda c: f'<circle cx="24" cy="30" r="14" fill="none" stroke="{c}" stroke-width="7"/>',
 'sun': lambda c: f'<circle cx="24" cy="30" r="9" fill="{c}"/>' + ''.join(f'<rect x="22.5" y="10" width="3" height="7" rx="1.5" fill="{c}" transform="rotate({a} 24 30)"/>' for a in range(0, 360, 45)),
}
os.makedirs('public/assets/images/brands', exist_ok=True); os.makedirs('public/assets/images/testimonials', exist_ok=True)
for i, (name, f, m) in enumerate(clients, 1):
    d, w = text_path(fonts[f], name, 30, 50, 41)
    open(f'public/assets/images/brands/client-{i:02d}.svg', 'w').write(svg(int(w + 62), 60, f'  {marks[m](INK)}<path d="{d}" fill="{INK}"/>', f'{name} (sample client)'))
# testimonial badges: monogram mark on white circle, 120x120
for i, (name, f, m) in enumerate(clients[:6], 1):
    ini = ''.join(p[0] for p in name.replace('&', '').split()[:2]).upper()
    d, w = text_path(fonts['dark'], ini, 46, 0, 0)
    open(f'public/assets/images/testimonials/logo-{i}.svg', 'w').write(svg(120, 120, f'  <circle cx="60" cy="60" r="58" fill="{WHITE}"/><g transform="translate({60 - w/2} 76)"><path d="{d}" fill="{BLUE}"/></g><circle cx="60" cy="60" r="56" fill="none" stroke="{YEL}" stroke-width="4"/>', f'{name} logo'))
print('ok', [c[0] for c in clients])
