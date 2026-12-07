#!/usr/bin/env python3
"""Build the website gallery from raw photos.

Usage:
  1. Drop photos (any shape/size; JPG, PNG, WebP) into  gallery-src/<Section>/
     named  order_name_caption.jpg  ("-" is a space; order and caption are optional), e.g.
       gallery-src/Events/01_Panel-discussion_Experts-share-insights.jpg
  2. Run:   python3 tools/build-gallery.py        (needs:  pip install Pillow)
  3. Upload assets/img/gallery/ to the server (it is git-ignored).

gallery.php reads the folders directly. This script only prepares the photos: it fixes
phone rotation, strips location/EXIF data and resizes (full 1600px, thumbs/ 640px on the
long edge). Output is rebuilt from scratch each run.
"""
import re, shutil, sys
from pathlib import Path
from PIL import Image, ImageOps

ROOT = Path(__file__).resolve().parent.parent
SRC, OUT = ROOT / 'gallery-src', ROOT / 'assets/img/gallery'
EXTS = {'.jpg', '.jpeg', '.png', '.webp'}
FULL, THUMB = 1600, 640

def safe(t): return re.sub(r'[^A-Za-z0-9_]+', '-', t).strip('-_') or 'photo'

def save(im, path, long_edge):
    im = im.copy(); im.thumbnail((long_edge, long_edge), Image.LANCZOS)
    path.parent.mkdir(parents=True, exist_ok=True)
    im.save(path, 'JPEG', quality=82, optimize=True, progressive=True)
    return im.size

if not SRC.is_dir():
    sys.exit(f'Create {SRC} and put photos in category folders, e.g. gallery-src/Events/photo.jpg')

if OUT.exists():
    for p in OUT.iterdir():
        shutil.rmtree(p) if p.is_dir() else (p.unlink() if p.name != '.gitkeep' else None)
OUT.mkdir(parents=True, exist_ok=True)

count = 0
for cat_dir in sorted(p for p in SRC.iterdir() if p.is_dir()):
    for f in sorted(cat_dir.iterdir(), key=lambda p: p.name.lower()):
        if f.suffix.lower() not in EXTS: continue
        im = ImageOps.exif_transpose(Image.open(f)).convert('RGB')   # fixes rotation; JPEG save drops EXIF/GPS
        section, name = safe(cat_dir.name), f'{safe(f.stem)}.jpg'
        w, h = save(im, OUT / section / name, FULL)
        save(im, OUT / section / 'thumbs' / name, THUMB)
        count += 1
        print(f'  {section}/{name}  ->  {w}x{h}')

print(f'\n{count} photos written to {OUT.relative_to(ROOT)}')
