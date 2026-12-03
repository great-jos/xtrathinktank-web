<?php
/* Top of <body>: page wrapper, skip link, nav bar, mobile menu. Opens <main>.
   Page sets $active to one of the XTT_NAV keys (or leaves it unset). */
require_once __DIR__ . '/site.php';
$active = $active ?? '';
$linkActive = 'style="color:var(--color-accent-700);text-decoration:underline;text-underline-offset:6px"';
$mobileStyle = 'display:block;padding:18px clamp(24px,5vw,72px);font-family:var(--font-heading);font-weight:800;font-size:19px;color:inherit;text-decoration:none;border-top:2px solid var(--color-divider)';
?>
<body>
<div style="background:var(--color-bg);color:var(--color-text);font-family:var(--font-body);overflow-x:clip">
<a href="#main" style="position:absolute;left:-9999px;top:0;background:var(--color-accent);color:var(--color-bg);padding:12px 16px;z-index:100" style-focus="left:0">Skip to content</a>
<nav class="nav" style="position:sticky;top:0;z-index:50;background:var(--color-bg);padding-left:clamp(24px,5vw,72px);padding-right:clamp(24px,5vw,72px);gap:32px">
  <a class="nav-brand" href="/" style="margin-right:auto;display:flex;align-items:center;text-decoration:none"><img src="assets/img/brand-logo.png" alt="<?= XTT_SITE_NAME ?>" style="height:30px;width:auto;display:block"></a>
  <div style="display:flex;align-items:center;gap:28px" data-xtt-navlinks>
<?php foreach (XTT_NAV as $i): ?>
    <a href="<?= $i['href'] ?>"<?= $i['key'] === $active ? ' ' . $linkActive : '' ?>><?= $i['label'] ?></a>
<?php endforeach; ?>
  </div>
  <a data-xtt-navcta class="btn btn-primary" href="contact" style="text-decoration:none;color:var(--color-bg)">Let's Talk →</a>
  <button type="button" data-xtt-menubtn class="btn btn-secondary" aria-expanded="false" aria-controls="ip-menu" style="padding:10px 16px;font-size:14px">Menu</button>
</nav>
<div id="ip-menu" data-xtt-menu style="display:none;position:sticky;top:0;z-index:49;background:var(--color-bg);border-bottom:2px solid var(--color-divider)">
<?php foreach (XTT_NAV as $i): ?>
  <a href="<?= $i['href'] ?>" style="<?= $mobileStyle ?>" style-hover="color:var(--color-accent)"><?= $i['label'] ?></a>
<?php endforeach; ?>
  <div style="padding:20px clamp(24px,5vw,72px) 24px;border-top:2px solid var(--color-divider)"><a class="btn btn-primary" href="contact" style="text-decoration:none;color:var(--color-bg);width:100%;justify-content:flex-start;padding:16px">Let's Talk →</a></div>
</div>
