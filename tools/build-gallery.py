#!/usr/bin/env python3
"""Build the website gallery from raw photos.

Usage:
  1. Drop photos (any shape/size; JPG, PNG, WebP) into  gallery-src/<Category>/
       e.g. gallery-src/Events/annual-event.jpg   -> category "Events", caption "Annual event"
     Optional: prefix with numbers to control order: 01-opening.jpg, 02-panel.jpg
  2. Run:   python3 tools/build-gallery.py        (needs:  pip install Pillow)
  3. Commit assets/img/gallery/ and assets/gallery.json, then deploy.

What it does: fixes phone-rotation, strips location/EXIF data, resizes (full 1600px, thumb 640px
on the long edge), saves as optimised JPEG and writes assets/gallery.json. gallery-src/ is
git-ignored and never deployed. Output is rebuilt from scratch each run.
"""
import json, re, shutil, sys
from pathlib import Path
from PIL import Image, ImageOps

ROOT = Path(__file__).resolve().parent.parent
SRC, OUT, MANIFEST = ROOT / 'gallery-src', ROOT / 'assets/img/gallery', ROOT / 'assets/gallery.json'
EXTS = {'.jpg', '.jpeg', '.png', '.webp'}
FULL, THUMB = 1600, 640

def slug(t): return re.sub(r'[^a-z0-9]+', '-', t.lower()).strip('-') or 'photo'
def caption(stem):
    t = re.sub(r'^\d+[-_ ]*', '', stem).replace('-', ' ').replace('_', ' ').strip()
    return t[:1].upper() + t[1:]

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

items = []
for cat_dir in sorted(p for p in SRC.iterdir() if p.is_dir()):
    for f in sorted(cat_dir.iterdir(), key=lambda p: p.name.lower()):
        if f.suffix.lower() not in EXTS: continue
        im = ImageOps.exif_transpose(Image.open(f)).convert('RGB')   # fixes rotation; JPEG save drops EXIF/GPS
        base = f'{slug(cat_dir.name)}/{slug(f.stem)}'
        w_full, h_full = save(im, OUT / f'{base}.jpg', FULL)
        w, h = save(im, OUT / f'{base}-t.jpg', THUMB)
        items.append({'cat': cat_dir.name, 'src': f'assets/img/gallery/{base}.jpg',
                      'thumb': f'assets/img/gallery/{base}-t.jpg', 'w': w, 'h': h, 'cap': caption(f.stem)})
        print(f'  {cat_dir.name}/{f.name}  ->  {w_full}x{h_full}')

MANIFEST.write_text(json.dumps(items, indent=1, ensure_ascii=False) + '\n', encoding='utf-8')
print(f'\n{len(items)} photos written to {MANIFEST.relative_to(ROOT)}')
