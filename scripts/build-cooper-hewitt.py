#!/usr/bin/env -S uv run --script
# /// script
# requires-python = ">=3.11"
# dependencies = ["fonttools[woff]"]
# ///
"""Builds the Cooper Hewitt web fonts from the OTF files of the official download.

Every cut stays in the repo as reference, including those `CooperHewitt.css` doesn't declare.

Usage: scripts/build-cooper-hewitt.py <directory with the OTF files>
Download: https://www.cooperhewitt.org/wp-content/uploads/fonts/CooperHewitt-OTF-public.zip
"""

import sys
from pathlib import Path

from fontTools.ttLib import TTFont

OUTPUT_DIRECTORY = Path(__file__).parent.parent / "public/assets/fonts/woff2"

# The license reserves the name "Cooper Hewitt" for unmodified files.
RENAMES = {"Cooper Hewitt": "CH Web", "CooperHewitt": "CHWeb"}
# The copyright and trademark notices keep the original name.
FONT_NAME_IDS = {1, 3, 4, 6, 16}


def rename(value: str) -> str:
    for reserved, replacement in RENAMES.items():
        value = value.replace(reserved, replacement)
    return value


sources = sorted(Path(sys.argv[1]).glob("CooperHewitt-*.otf")) if len(sys.argv) > 1 else []
if not sources:
    sys.exit(__doc__)

for source in sources:
    font = TTFont(source)
    head, hhea, os2 = font["head"], font["hhea"], font["OS/2"]

    # The original files give macOS and Windows different line boxes, and
    # capitals sit high in both. The bounds of the glyphs center capitals in a
    # line.
    hhea.ascent = os2.sTypoAscender = os2.usWinAscent = head.yMax
    hhea.descent = os2.sTypoDescender = head.yMin
    os2.usWinDescent = -head.yMin

    for record in font["name"].names:
        if record.nameID in FONT_NAME_IDS:
            record.string = rename(record.toUnicode())
    cff = font["CFF "].cff
    cff.fontNames = [rename(name) for name in cff.fontNames]
    for key in ("FullName", "FamilyName"):
        cff.topDictIndex[0].rawDict[key] = rename(cff.topDictIndex[0].rawDict[key])

    # The signature covers the unmodified file, and browsers kern with `GPOS`.
    del font["DSIG"], font["kern"]

    font.flavor = "woff2"
    font.save(OUTPUT_DIRECTORY / f"{source.stem}.woff2")
    print(f"{source.stem}.woff2")
