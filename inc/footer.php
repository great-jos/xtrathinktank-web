<?php
/* Footer, sticky mobile CTA, shared menu script, closing tags.
   Page may set:  $noSticky = true  (e.g. contact page)
                  $ownMenuJs = true (page's own script already handles the menu) */
require_once __DIR__ . '/site.php';
$noSticky  = $noSticky ?? false;
$ownMenuJs = $ownMenuJs ?? false;
$fl = 'style="color:inherit;text-decoration:none" style-hover="color:var(--color-accent-700)"';
$fh = 'font-size:12px;letter-spacing:0.08em;text-transform:uppercase;margin:0 0 16px;color:color-mix(in srgb, var(--color-text) 55%, transparent)';
?>
<footer style="border-top:2px solid var(--color-divider);padding:clamp(48px,5vw,80px) clamp(24px,5vw,72px) 32px">
  <div style="max-width:1360px;margin:0 auto">
    <div data-r="footer" style="display:grid;grid-template-columns:minmax(0,4fr) repeat(3,minmax(0,2fr));gap:clamp(24px,4vw,64px)">
      <div><span style="font-family:var(--font-heading);font-weight:800;font-size:19px;letter-spacing:-0.02em;display:flex;align-items:center;gap:12px;margin-bottom:16px"><img src="assets/img/brand-icon.png" alt="" style="width:26px;height:26px;display:block"><?= XTT_SITE_NAME ?></span><p style="font-size:15.5px;line-height:1.6;margin:0;max-width:34ch;color:color-mix(in srgb, var(--color-text) 75%, transparent)">Practical business solutions for sustainable growth.</p></div>
      <div><h3 style="<?= $fh ?>">Explore</h3><div style="display:flex;flex-direction:column;gap:10px;font-size:15px">
<?php foreach (XTT_NAV as $i): if ($i['key'] === 'home') continue; ?>
        <a href="<?= $i['href'] ?>" <?= $fl ?>><?= $i['label'] ?></a>
<?php endforeach; ?>
      </div></div>
      <div><h3 style="<?= $fh ?>">Services</h3><div style="display:flex;flex-direction:column;gap:10px;font-size:15px">
<?php foreach (XTT_SERVICES as $s): ?>
        <a href="<?= $s['href'] ?>" <?= $fl ?>><?= $s['label'] ?></a>
<?php endforeach; ?>
      </div></div>
      <div><h3 style="<?= $fh ?>">Connect</h3><div style="display:flex;flex-direction:column;gap:10px;font-size:15px">
        <a href="tel:<?= XTT_PHONE_TEL ?>" <?= $fl ?>><?= XTT_PHONE_TEXT ?></a>
        <a href="https://wa.me/<?= ltrim(XTT_PHONE_TEL, '+') ?>" <?= $fl ?>>WhatsApp</a>
        <a href="mailto:<?= XTT_EMAIL ?>" style="color:inherit;text-decoration:none;word-break:break-word" style-hover="color:var(--color-accent-700)">Email us</a>
        <span style="color:color-mix(in srgb, var(--color-text) 50%, transparent)">Social — coming soon</span>
      </div></div>
    </div>
    <div style="border-top:2px solid var(--color-divider);margin-top:48px;padding-top:24px;display:flex;flex-wrap:wrap;gap:24px;justify-content:space-between;font-size:13px;color:color-mix(in srgb, var(--color-text) 65%, transparent)">
      <span>© <?= date('Y') ?> XtraThinkTank Solutions Ltd. Registered with the Corporate Affairs Commission, Nigeria.</span>
      <span style="display:flex;gap:24px;flex-wrap:wrap"><a href="contact" <?= $fl ?>>Privacy Policy</a><a href="contact" <?= $fl ?>>Terms</a><a href="contact" <?= $fl ?>>Cookie Policy</a></span>
    </div>
  </div>
</footer>
<?php if (!$noSticky): ?>
<a data-xtt-stickycta href="contact" class="btn btn-primary" style="display:none;position:fixed;left:16px;right:16px;bottom:16px;z-index:60;padding:16px;font-size:16px;justify-content:flex-start;text-decoration:none;color:var(--color-bg);box-shadow:var(--shadow-lg)">Talk to Us →</a>
<?php endif; ?>
</div>
<?php if (!$ownMenuJs): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var narrow = function () { return window.innerWidth < 900; };
  var cta = document.querySelector('[data-xtt-stickycta]');
  var navlinks = document.querySelector('[data-xtt-navlinks]');
  var navcta = document.querySelector('[data-xtt-navcta]');
  var menuBtn = document.querySelector('[data-xtt-menubtn]');
  var menu = document.querySelector('[data-xtt-menu]');
  var setMenu = function (open) {
    if (!menu || !menuBtn) return;
    menu.style.display = open ? 'block' : 'none';
    menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    menuBtn.textContent = open ? 'Close' : 'Menu';
  };
  if (menuBtn) menuBtn.addEventListener('click', function () { setMenu(menuBtn.getAttribute('aria-expanded') !== 'true'); });
  if (menu) menu.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
  var applyResponsive = function () {
    var n = narrow();
    if (cta) cta.style.display = n ? 'inline-flex' : 'none';
    if (navlinks) navlinks.style.display = n ? 'none' : 'flex';
    if (navcta) navcta.style.display = n ? 'none' : 'inline-flex';
    if (menuBtn) menuBtn.style.display = n ? 'inline-flex' : 'none';
    if (!n) setMenu(false);
  };
  applyResponsive();
  window.addEventListener('resize', applyResponsive);
});
</script>
<?php endif; ?>
</body>
</html>
