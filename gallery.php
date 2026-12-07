<?php
/* The gallery is whatever is in assets/img/gallery/ - no list file to maintain.
     folder = section        BSS-Training/            -> "BSS Training"
     file   = order_name_caption.jpg   (order and caption optional; "-" is a space)
   A same-named file in <folder>/thumbs/ is used for the grid when present. */
function gallery_text($s) { return ucfirst(trim(str_replace('-', ' ', $s))); }
function gallery_url($parts) { return 'assets/img/gallery/' . implode('/', array_map('rawurlencode', $parts)); }

$items = [];
$root = __DIR__ . '/assets/img/gallery';
$sections = array_filter(glob($root . '/*', GLOB_ONLYDIR) ?: [], 'is_dir');
natcasesort($sections);
foreach ($sections as $dir) {
  $section = basename($dir);
  $files = preg_grep('/^[^.].*\.(jpe?g|png|webp)$/i', scandir($dir) ?: []);
  natcasesort($files);
  foreach ($files as $file) {
    $parts = explode('_', pathinfo($file, PATHINFO_FILENAME));
    if (count($parts) > 1 && ctype_digit($parts[0])) array_shift($parts);
    $name = gallery_text(array_shift($parts));
    $thumb = is_file("$dir/thumbs/$file") ? [$section, 'thumbs', $file] : [$section, $file];
    $size = @getimagesize($root . '/' . implode('/', $thumb));
    $items[] = [
      'cat' => gallery_text($section), 'name' => $name, 'cap' => gallery_text(implode(' ', $parts)),
      'src' => gallery_url([$section, $file]), 'thumb' => gallery_url($thumb),
      'w' => $size[0] ?? 0, 'h' => $size[1] ?? 0,
    ];
  }
}

$title = 'Gallery';
$description = 'Photos from XtraThinkTank training sessions, workshops, events and team activities.';
$path = 'gallery';
$active = 'gallery';
require __DIR__ . '/inc/head.php';
?>
<style>
  body { margin: 0; text-wrap: pretty; }
  a { color: var(--color-text); }
  a:hover { color: var(--color-accent-700); }
  [data-r]{min-width:0}
  @media (max-width:900px){
    [data-r="split"],[data-r="form"],[data-r="2col"],[data-r="3col"],[data-r="svc"],[data-r="cap"],[data-r="footer"]{grid-template-columns:minmax(0,1fr)!important}
    [data-r="2col"]>*,[data-r="3col"]>*{border-right:0!important;padding-left:0!important;padding-right:0!important;border-bottom:2px solid var(--color-divider)}
    [data-r="cap"]{gap:8px!important}
  }

  .g-filters{display:flex;flex-wrap:wrap;gap:10px;margin:0 0 32px}
  .g-filters button{cursor:pointer;font:inherit;font-size:14px;min-height:44px;padding:10px 18px;border:2px solid var(--color-divider);background:transparent;color:var(--color-text);border-radius:999px}
  .g-filters button:hover{border-color:var(--color-accent-700)}
  .g-filters button[aria-pressed="true"]{background:var(--color-text);color:var(--color-bg);border-color:var(--color-text)}
  /* Masonry: photos keep their own shape (portrait, landscape, square) */
  .g-grid{columns:3 260px;column-gap:20px}
  .g-card{margin:0 0 22px;break-inside:avoid;min-width:0}
  .g-item{display:block;width:100%;padding:0;border:0;overflow:hidden;background:color-mix(in srgb,var(--color-text) 8%,transparent);cursor:zoom-in}
  .g-item img{width:100%;height:auto;display:block;transition:transform .4s ease}
  .g-item:hover img,.g-item:focus-visible img{transform:scale(1.04)}
  .g-item:focus-visible{outline:3px solid var(--color-accent-700);outline-offset:3px}
  .g-ph{aspect-ratio:4/3;display:flex;align-items:center;justify-content:center;text-align:center;cursor:default;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:color-mix(in srgb,var(--color-text) 50%,transparent);border:2px dashed var(--color-divider);background:transparent}
  .g-card figcaption{font-size:14.5px;line-height:1.5;margin-top:10px;color:color-mix(in srgb,var(--color-text) 75%,transparent)}
  .g-card figcaption b{display:block;font-size:11.5px;letter-spacing:.08em;text-transform:uppercase;font-weight:600;color:var(--color-accent-700);margin-bottom:2px}
  .g-card figcaption strong{display:block;font-weight:600;color:var(--color-text)}
  .g-card figcaption span{display:block}
  #g-lb{border:0;padding:0;background:transparent;max-width:100vw;max-height:100vh;width:100vw;height:100vh;height:100dvh;color:#fff}
  #g-lb::backdrop{background:rgba(12,11,10,.94)}
  .lb-wrap{height:100%;display:grid;grid-template-rows:minmax(0,1fr) auto;padding:clamp(12px,3vw,40px);gap:14px}
  .lb-stage{min-height:0;display:flex;align-items:center;justify-content:center;touch-action:pan-y}
  .lb-stage img{max-width:100%;max-height:100%;object-fit:contain;user-select:none;-webkit-user-drag:none}
  .lb-bar{display:flex;align-items:center;justify-content:space-between;gap:16px;font-size:15px}
  .lb-btn{cursor:pointer;font:inherit;color:#fff;background:rgba(255,255,255,.14);border:0;border-radius:999px;min-height:44px;padding:10px 18px}
  .lb-btn:hover,.lb-btn:focus-visible{background:rgba(255,255,255,.28)}
  .lb-nav{display:flex;gap:10px}
  @media (max-width:700px){
    .g-grid{columns:2;column-gap:10px}
    .g-card{margin-bottom:14px}
    .g-card figcaption{font-size:13px}
    .g-filters{flex-wrap:nowrap;overflow-x:auto;margin-right:calc(-1 * clamp(24px,5vw,72px));padding-right:clamp(24px,5vw,72px);padding-bottom:6px;scrollbar-width:none}
    .g-filters::-webkit-scrollbar{display:none}
    .g-filters button{flex:0 0 auto;white-space:nowrap}
    .lb-bar{flex-direction:column;align-items:stretch;gap:12px;text-align:center}
    .lb-nav{justify-content:center}
    .lb-nav .lb-btn{flex:1}
  }
  @media (prefers-reduced-motion:reduce){.g-item img{transition:none}}
</style>
</head>
<?php require __DIR__ . '/inc/header.php'; ?>
<main id="main">

  <section style="padding:clamp(48px,6vw,88px) clamp(24px,5vw,72px) clamp(32px,4vw,56px)">
    <div style="max-width:1360px;margin:0 auto">
      <span style="display:block;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:var(--color-accent-700);margin:0 0 24px">Gallery</span>
      <h1 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(36px,5vw,72px);line-height:1.04;letter-spacing:-0.028em;margin:0;margin-left:-0.05em">Moments from our work.</h1>
      <p style="font-size:18px;line-height:1.6;margin:32px 0 0;color:color-mix(in srgb, var(--color-text) 80%, transparent);max-width:56ch">Training sessions, workshops, events and the people behind XtraThinkTank.</p>
    </div>
  </section>

  <section style="padding:0 clamp(24px,5vw,72px) clamp(64px,7vw,104px)">
    <div style="max-width:1360px;margin:0 auto;border-top:2px solid var(--color-divider);padding-top:40px">
      <div class="g-filters" id="g-filters" role="group" aria-label="Filter photos by category"></div>
      <div class="g-grid" id="g-grid" aria-live="polite"></div>
      <noscript><p style="font-size:16px;color:color-mix(in srgb, var(--color-text) 80%, transparent)">Please enable JavaScript to view the gallery.</p></noscript>
    </div>
  </section>

  <dialog id="g-lb" aria-label="Photo viewer">
    <div class="lb-wrap">
      <div class="lb-stage"><img id="lb-img" alt=""></div>
      <div class="lb-bar">
        <span><span id="lb-cap"></span> <span id="lb-count" style="opacity:.7"></span></span>
        <span class="lb-nav">
          <button class="lb-btn" id="lb-prev" type="button" aria-label="Previous photo">← Prev</button>
          <button class="lb-btn" id="lb-next" type="button" aria-label="Next photo">Next →</button>
          <button class="lb-btn" id="lb-close" type="button">Close</button>
        </span>
      </div>
    </div>
  </dialog>

  <section style="padding:0 clamp(24px,5vw,72px) clamp(64px,7vw,104px)">
    <div data-r="split" style="max-width:1360px;margin:0 auto;display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:clamp(24px,4vw,64px);align-items:end;border-top:2px solid var(--color-divider);padding-top:40px">
      <div>
        <h2 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(28px,3.6vw,50px);line-height:1.06;letter-spacing:-0.024em;margin:0;margin-left:-0.05em">Want to be part of the next one?</h2>
        <p style="font-size:16.5px;line-height:1.65;margin:20px 0 0;max-width:48ch;color:color-mix(in srgb, var(--color-text) 78%, transparent)">Join a BSS Incubation Hub cohort or talk to us about your business.</p>
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:14px"><a class="btn btn-primary" href="bss" style="text-decoration:none;color:var(--color-bg);padding:14px 22px;font-size:15px">BSS Incubation Hub →</a><a class="btn btn-secondary" href="contact" style="text-decoration:none;padding:14px 22px;font-size:15px">Contact Us</a></div>
    </div>
  </section>

</main>
<script>
/* Photos are listed by the PHP at the top of this file. Until there are
   photos, placeholder tiles are shown. */
(function () {
  var PLACEHOLDERS = [
    { cat: 'BSS Training', cap: 'Classroom session' }, { cat: 'BSS Training', cap: 'Facilitator-led module' },
    { cat: 'Workshops', cap: 'Business workshop' },    { cat: 'Workshops', cap: 'Tax and compliance workshop' },
    { cat: 'Events', cap: 'Annual event' },             { cat: 'Events', cap: 'Instagram Live session' },
    { cat: 'Team', cap: 'The XtraThinkTank team' },     { cat: 'Team', cap: 'At the office' }
  ];
  var ITEMS = [], current = 'All', shown = [], idx = 0, opener = null;
  var grid = document.getElementById('g-grid'), bar = document.getElementById('g-filters');
  var lb = document.getElementById('g-lb'), lbImg = document.getElementById('lb-img');
  var lbCap = document.getElementById('lb-cap'), lbCount = document.getElementById('lb-count');

  function el(tag, cls, text) { var e = document.createElement(tag); if (cls) e.className = cls; if (text) e.textContent = text; return e; }

  function buildFilters() {
    bar.textContent = '';
    var cats = ['All'];
    ITEMS.forEach(function (i) { if (cats.indexOf(i.cat) < 0) cats.push(i.cat); });
    if (cats.length < 3) { bar.style.display = 'none'; return; }
    cats.forEach(function (c) {
      var b = el('button', '', c); b.type = 'button';
      b.setAttribute('aria-pressed', c === 'All' ? 'true' : 'false');
      b.addEventListener('click', function () {
        current = c;
        bar.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
        render();
      });
      bar.appendChild(b);
    });
  }

  function render() {
    grid.textContent = '';
    var list = ITEMS.filter(function (i) { return current === 'All' || i.cat === current; });
    shown = list.filter(function (i) { return i.src; });
    list.forEach(function (i) {
      var fig = el('figure', 'g-card'), box;
      if (i.src) {
        box = el('button', 'g-item'); box.type = 'button';
        box.setAttribute('aria-label', 'View photo: ' + (i.name || i.cat));
        var img = new Image(); img.src = i.thumb || i.src; img.alt = i.name || i.cat; img.loading = 'lazy'; img.decoding = 'async';
        if (i.w && i.h) { img.width = i.w; img.height = i.h; }
        box.appendChild(img);
        box.addEventListener('click', function () { open(shown.indexOf(i), box); });
      } else {
        box = el('div', 'g-item g-ph', 'Photo coming soon');
      }
      fig.appendChild(box);
      var fc = el('figcaption'); fc.appendChild(el('b', '', i.cat)); if (i.name) fc.appendChild(el('strong', '', i.name)); if (i.cap) fc.appendChild(el('span', '', i.cap));
      fig.appendChild(fc); grid.appendChild(fig);
    });
  }

  function show(n) {
    idx = (n + shown.length) % shown.length;
    var i = shown[idx];
    lbImg.src = i.src; lbImg.alt = i.name || i.cat;
    lbCap.textContent = [i.name, i.cap].filter(Boolean).join(' — ') || i.cat; lbCount.textContent = '(' + (idx + 1) + ' / ' + shown.length + ')';
    var many = shown.length > 1;
    document.getElementById('lb-prev').style.display = document.getElementById('lb-next').style.display = many ? '' : 'none';
  }
  function open(n, from) { opener = from; show(n); lb.showModal(); }
  document.getElementById('lb-close').addEventListener('click', function () { lb.close(); });
  document.getElementById('lb-prev').addEventListener('click', function () { show(idx - 1); });
  document.getElementById('lb-next').addEventListener('click', function () { show(idx + 1); });
  lb.addEventListener('click', function (e) { if (e.target === lb) lb.close(); });
  lb.addEventListener('close', function () { if (opener) opener.focus(); });
  lb.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') show(idx - 1);
    if (e.key === 'ArrowRight') show(idx + 1);
  });
  // Swipe left/right on phones
  var tx = null;
  lb.addEventListener('touchstart', function (e) { tx = e.touches[0].clientX; }, { passive: true });
  lb.addEventListener('touchend', function (e) {
    if (tx === null || shown.length < 2) return;
    var dx = e.changedTouches[0].clientX - tx; tx = null;
    if (Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1));
  });

  var PHOTOS = <?= json_encode($items, JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
  ITEMS = PHOTOS.length ? PHOTOS : PLACEHOLDERS;
  buildFilters(); render();
})();
</script>
<?php require __DIR__ . '/inc/footer.php'; ?>
