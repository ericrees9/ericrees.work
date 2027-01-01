"""Trim the theme's fonts to the characters and weights the page uses.

Overwrites besley.woff2 and schibsted-grotesk.woff2, and writes
besley-stretch-name.woff2, the small copy of the name font that
app/Front/Assets.php prints inside the page. To add characters later, start
from the full Latin fonts, because this can't bring back what it removed.
Needs fonttools and brotli. Usage: python3 tools/trim-fonts.py
"""
import io
from pathlib import Path
from fontTools import subset
from fontTools.ttLib import TTFont
from fontTools.varLib import instancer

FONTS = Path(__file__).resolve().parent.parent / 'fonts'
TEXT = ''.join(map(chr, range(0x20, 0x7f))) + '\u00a0©®°·×–—‘’“”•…€™éèñüöáíóúç'
NAME = 'Eric Rees'  # Keep in step with NAME_LETTERS in app/Front/Assets.php.

def trim(src, out, text, features, weights=None):
    font = TTFont(FONTS / src)
    if weights:
        if 'STAT' in font: del font['STAT']
        font = instancer.instantiateVariableFont(font, {'wght': weights}, overlap=False)
    font.flavor = None
    buffer = io.BytesIO(); font.save(buffer); buffer.seek(0)
    font = TTFont(buffer, lazy=False)
    options = subset.Options(); options.layout_features = features; options.name_IDs = [1, 2]
    subsetter = subset.Subsetter(options); subsetter.populate(text=text); subsetter.subset(font)
    font.flavor = 'woff2'; font.save(FONTS / out)
    print(out, (FONTS / out).stat().st_size)

trim('besley-stretch.woff2', 'besley-stretch-name.woff2', NAME, ['kern'])
trim('besley.woff2', 'besley.woff2', TEXT, ['kern', 'liga', 'mark'], (600, 700))
trim('schibsted-grotesk.woff2', 'schibsted-grotesk.woff2', TEXT, ['kern', 'liga', 'locl', 'tnum'])
