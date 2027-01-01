"""Add a height axis (HGHT) to Besley ExtraBold.

HGHT is how many font units taller than normal the capitals are. Each glyph
stretches only inside its flex zones, so serifs, bars and stem widths keep
their weight, the way condensed wood type does.
Usage: stretch.py besley-latin-wght-normal.woff2 out.woff2
"""
import copy, string, sys
from fontTools.ttLib import TTFont
from fontTools.varLib import instancer, build
from fontTools.designspaceLib import DesignSpaceDocument, AxisDescriptor, SourceDescriptor
from fontTools import subset

CAP, XH, MAX = 1500, 1040, 14000
FLEX = {  # hand-tuned zones, lower edge to upper edge
    'E': [(240, 660), (860, 1260)], 'R': [(265, 630), (870, 1262)],
    'r': [(195, 590)], 'i': [(195, 845)],
    'c': [(180, 530)], 'e': [(150, 440), (680, 905)], 's': [(150, 390), (671, 905)],
}
DESC = set('gjpqy')

def zones(ch):
    if ch in FLEX: return FLEX[ch]
    return [(240, 1260)] if ch.isupper() or ch in 'bdfhklt' else [(190, 850)]

def main(src, out):
    f = instancer.instantiateVariableFont(TTFont(src), {'wght': 800})
    o = subset.Options(); o.layout_features = ['kern']; o.name_IDs = ['*']
    s = subset.Subsetter(o); s.populate(text=string.ascii_letters + " .-'’"); s.subset(f)
    f.flavor = None
    for n in list(f['name'].names):
        if n.nameID in (1, 3, 4, 6, 16): f['name'].setName('BesleyStretch' if n.nameID == 6 else 'Besley Stretch', n.nameID, n.platformID, n.platEncID, n.langID)
    if 'STAT' in f: del f['STAT']
    tall = copy.deepcopy(f)
    glyf, cmap = tall['glyf'], tall.getBestCmap()
    done = set()
    for code, name in cmap.items():
        ch = chr(code); g = glyf[name]
        if not ch.isalpha() or name in done or g.isComposite() or not g.numberOfContours: continue
        done.add(name)
        z = zones(ch); total = sum(b - a for a, b in z)
        grow = MAX if ch.isupper() or ch in 'bdfhklt' else MAX * XH / CAP
        def m(y):
            return round(y + grow * sum(min(max(y - a, 0), b - a) for a, b in z) / total)
        c = g.coordinates
        for i in range(len(c)): c[i] = (c[i][0], m(c[i][1]))
        g.recalcBounds(glyf)
    f.save('/tmp/m0.ttf'); tall.save('/tmp/m1.ttf')
    ds = DesignSpaceDocument()
    ds.addAxis(AxisDescriptor(name='Height', tag='HGHT', minimum=0, default=0, maximum=MAX))
    for i in (0, 1): ds.addSource(SourceDescriptor(path=f'/tmp/m{i}.ttf', location={'Height': i * MAX}, familyName='Besley Stretch', styleName=f'm{i}'))
    vf, *_ = build(ds)
    vf.flavor = 'woff2'; vf.save(out)

main(*sys.argv[1:])
