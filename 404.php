<?php
$title = 'Page not found';
$noindex = true;
http_response_code(404);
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
</style>
</head>
<?php require __DIR__ . '/inc/header.php'; ?>
<main id="main">
  <section style="padding:clamp(64px,9vw,140px) clamp(24px,5vw,72px) clamp(72px,9vw,140px)">
    <div style="max-width:1360px;margin:0 auto">
      <span style="display:block;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:var(--color-accent-700);margin:0 0 24px">Error 404</span>
      <h1 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(36px,5vw,72px);line-height:1.04;letter-spacing:-0.028em;margin:0;margin-left:-0.05em">This page can't be found.</h1>
      <p style="font-size:18px;line-height:1.6;margin:32px 0 0;color:color-mix(in srgb, var(--color-text) 80%, transparent);max-width:56ch">The page may have moved or the address may be mistyped. Head back home, browse our services, or talk to us directly.</p>
      <div style="display:flex;flex-wrap:wrap;gap:16px;margin-top:40px">
        <a class="btn btn-primary" href="/" style="text-decoration:none;color:var(--color-bg);padding:14px 22px;font-size:15px">Back to Home →</a>
        <a class="btn btn-secondary" href="services" style="text-decoration:none;padding:14px 22px;font-size:15px">View Services</a>
        <a class="btn btn-secondary" href="contact" style="text-decoration:none;padding:14px 22px;font-size:15px">Contact Us</a>
      </div>
    </div>
  </section>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
