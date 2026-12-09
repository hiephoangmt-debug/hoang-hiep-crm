import sys,json
from fontTools.ttLib import TTFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
def load(w,st):
  return [TTFont(f'package/files/montserrat-{s}-{w}-{st}.woff2') for s in ('latin','vietnamese','latin-ext')]
def path(text,fonts,size,x,y,track=0):
  upm=fonts[0]['head'].unitsPerEm; sc=size/upm; out=[]
  for ch in text:
    for f in fonts:
      cm=f.getBestCmap()
      if ord(ch) in cm: break
    else: raise SystemExit('missing '+ch)
    g=cm[ord(ch)]; gs=f.getGlyphSet(); pen=SVGPathPen(gs)
    gs[g].draw(TransformPen(pen,(sc,0,0,-sc,x,y)))
    out.append(pen.getCommands()); x+=gs[g].width*sc+track
  return ' '.join(out),x
