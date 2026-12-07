<?php
$title = 'Insights';
$description = 'Guides, articles and business insights from the XtraThinkTank team for Nigerian SMEs.';
$path = 'insights';
$active = 'insights';
$headExtra = '<script src="assets/js/image-slot.js" defer></script>';
require __DIR__ . '/inc/head.php';
?>
<style>
  body { margin: 0; text-wrap: pretty; }
  a { color: var(--color-text); }
  a:hover { color: var(--color-accent-700); }
  [data-r]{min-width:0}
  [data-slotgrid]>*{border-right:2px solid var(--color-divider);padding-left:24px}
  [data-slotgrid]>*:nth-child(3n+1){padding-left:0}
  [data-slotgrid]>*:nth-child(3n){border-right:0}
  @media (max-width:1120px){
    [data-slotgrid]>*{padding-left:24px}
    [data-slotgrid]>*:nth-child(3n+1){padding-left:24px}
    [data-slotgrid]>*:nth-child(3n){border-right:2px solid var(--color-divider)}
    [data-slotgrid]>*:nth-child(2n+1){padding-left:0}
    [data-slotgrid]>*:nth-child(2n){border-right:0}
  }
  @media (max-width:900px){
    [data-slotgrid]>*{border-right:0!important;padding-left:0!important}
    [data-r="split"],[data-r="form"],[data-r="2col"],[data-r="3col"],[data-r="footer"]{grid-template-columns:minmax(0,1fr)!important}
    [data-r="2col"]>*{border-right:0!important;padding-left:0!important;padding-right:0!important;border-bottom:2px solid var(--color-divider)}
  }
</style>
</head>
<?php require __DIR__ . '/inc/header.php'; ?>
<main id="main">

  <section style="padding:clamp(48px,6vw,88px) clamp(24px,5vw,72px) clamp(40px,4vw,64px)">
    <div style="max-width:1360px;margin:0 auto">
      <span style="display:block;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:var(--color-accent-700);margin:0 0 24px">Knowledge Hub</span>
      <h1 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(36px,5vw,72px);line-height:1.04;letter-spacing:-0.028em;margin:0;margin-left:-0.05em">Ideas for people building <span style="color:#9B2D30">businesses that matter.</span></h1>
      <p style="font-size:18px;line-height:1.6;margin:32px 0 0;color:color-mix(in srgb, var(--color-text) 80%, transparent);max-width:56ch">Practical knowledge shared through a book, a monthly session and an annual conference.</p>
    </div>
  </section>

  <section style="padding:0 clamp(24px,5vw,72px) clamp(56px,6vw,96px)">
    <div style="max-width:1360px;margin:0 auto;border-top:2px solid var(--color-divider);padding-top:40px">
      <div data-r="2col" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:clamp(32px,5vw,64px)">
        <div data-r="split" style="display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:clamp(20px,3vw,32px);align-items:center">
          <figure style="margin:0"><image-slot id="xtt-ip-guide" shape="rect" fit="contain" src="assets/img/sme-guide-cutout.png" placeholder="The Complete SME Guide" style="width:100%;aspect-ratio:2/3"></image-slot></figure>
          <div>
            <span class="tag tag-outline" style="margin-bottom:20px">Publication · Vol. 1</span>
            <h2 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(24px,2.6vw,36px);line-height:1.1;letter-spacing:-0.02em;margin:16px 0 0">The Complete SME Guide</h2>
            <p style="font-size:15.5px;line-height:1.6;margin:16px 0 0;color:color-mix(in srgb, var(--color-text) 80%, transparent)">Written by Oke Oladimeji as a practical reference for entrepreneurs and business owners building stronger, more sustainable businesses.</p>
            <a class="btn btn-ghost" href="contact" style="text-decoration:none;padding-left:0;margin-top:20px">Enquire about the guide →</a>
          </div>
        </div>
        <div data-r="split" style="display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:clamp(20px,3vw,32px);align-items:center">
          <figure style="margin:0"><image-slot id="xtt-ip-guide-2" shape="rect" fit="contain" src="assets/img/sme-guide-2-cutout.png" placeholder="The Complete SME Guide Vol. 2" style="width:100%;aspect-ratio:2/3"></image-slot></figure>
          <div>
            <span class="tag tag-outline" style="margin-bottom:20px">Publication · Vol. 2</span>
            <h2 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(24px,2.6vw,36px);line-height:1.1;letter-spacing:-0.02em;margin:16px 0 0">The Complete SME Guide Vol. 2</h2>
            <p style="font-size:15.5px;line-height:1.6;margin:16px 0 0;color:color-mix(in srgb, var(--color-text) 80%, transparent)">The follow-up from Oke Oladimeji, including the Tax Reform Act and 92 questions to answer before starting a business.</p>
            <a class="btn btn-ghost" href="contact" style="text-decoration:none;padding-left:0;margin-top:20px">Enquire about the guide →</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section style="padding:0 clamp(24px,5vw,72px) clamp(56px,6vw,96px)">
    <div style="max-width:1360px;margin:0 auto">
      <h2 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(28px,3.6vw,50px);line-height:1.06;letter-spacing:-0.024em;margin:0;margin-left:-0.05em;margin-bottom:36px">Where we share it.</h2>
      <div data-r="2col" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));border-top:2px solid var(--color-divider)">
        <div style="padding:32px 40px 40px 0;border-right:2px solid var(--color-divider)">
          <span style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:var(--color-accent-700);margin-bottom:16px">Monthly · Instagram Live</span>
          <h3 style="font-family:var(--font-heading);font-weight:800;font-size:22px;letter-spacing:-0.01em;margin:0 0 12px">SME Hangout</h3>
          <p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 78%, transparent)">A monthly platform hosted by Oke Oladimeji for sharing practical knowledge with entrepreneurs and business owners.</p>
        </div>
        <div style="padding:32px 0 40px 40px">
          <span style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:var(--color-accent-700);margin-bottom:16px">Annual event</span>
          <h3 style="font-family:var(--font-heading);font-weight:800;font-size:22px;letter-spacing:-0.01em;margin:0 0 12px">Business Financial Conference</h3>
          <p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 78%, transparent)">Convened by Oke Oladimeji as a flagship annual gathering for business owners and managers.</p>
        </div>
      </div>
    </div>
  </section>

<?php /* Article slots hidden until there is content. To restore, delete this line and the closing line below.
  <section style="padding:0 clamp(24px,5vw,72px) clamp(56px,6vw,96px)">
    <div style="max-width:1360px;margin:0 auto">
      <div data-r="3col" data-slotgrid style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:2px solid var(--color-divider);background:color-mix(in srgb, var(--color-text) 3%, transparent)">
        <div data-slotcell style="padding-top:28px;padding-right:24px;padding-bottom:32px;border-bottom:2px solid var(--color-divider)"><span style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:color-mix(in srgb, var(--color-text) 50%, transparent);margin-bottom:14px">Business Insights</span><p style="font-family:var(--font-heading);font-weight:800;font-size:18px;margin:0 0 8px;color:color-mix(in srgb, var(--color-text) 40%, transparent)">Slot available</p><p style="font-size:14.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 45%, transparent)">Reserved for articles as they are published.</p></div>
        <div data-slotcell style="padding-top:28px;padding-right:24px;padding-bottom:32px;border-bottom:2px solid var(--color-divider)"><span style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:color-mix(in srgb, var(--color-text) 50%, transparent);margin-bottom:14px">Tax &amp; Compliance</span><p style="font-family:var(--font-heading);font-weight:800;font-size:18px;margin:0 0 8px;color:color-mix(in srgb, var(--color-text) 40%, transparent)">Slot available</p><p style="font-size:14.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 45%, transparent)">Reserved for articles as they are published.</p></div>
        <div data-slotcell style="padding-top:28px;padding-right:24px;padding-bottom:32px;border-bottom:2px solid var(--color-divider)"><span style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:color-mix(in srgb, var(--color-text) 50%, transparent);margin-bottom:14px">Finance</span><p style="font-family:var(--font-heading);font-weight:800;font-size:18px;margin:0 0 8px;color:color-mix(in srgb, var(--color-text) 40%, transparent)">Slot available</p><p style="font-size:14.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 45%, transparent)">Reserved for articles as they are published.</p></div>
        <div data-slotcell style="padding-top:28px;padding-right:24px;padding-bottom:32px;border-bottom:2px solid var(--color-divider)"><span style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:color-mix(in srgb, var(--color-text) 50%, transparent);margin-bottom:14px">Strategy</span><p style="font-family:var(--font-heading);font-weight:800;font-size:18px;margin:0 0 8px;color:color-mix(in srgb, var(--color-text) 40%, transparent)">Slot available</p><p style="font-size:14.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 45%, transparent)">Reserved for articles as they are published.</p></div>
        <div data-slotcell style="padding-top:28px;padding-right:24px;padding-bottom:32px;border-bottom:2px solid var(--color-divider)"><span style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:color-mix(in srgb, var(--color-text) 50%, transparent);margin-bottom:14px">Human Capital</span><p style="font-family:var(--font-heading);font-weight:800;font-size:18px;margin:0 0 8px;color:color-mix(in srgb, var(--color-text) 40%, transparent)">Slot available</p><p style="font-size:14.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 45%, transparent)">Reserved for articles as they are published.</p></div>
        <div data-slotcell style="padding-top:28px;padding-right:24px;padding-bottom:32px;border-bottom:2px solid var(--color-divider)"><span style="display:block;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:color-mix(in srgb, var(--color-text) 50%, transparent);margin-bottom:14px">Research &amp; Reports</span><p style="font-family:var(--font-heading);font-weight:800;font-size:18px;margin:0 0 8px;color:color-mix(in srgb, var(--color-text) 40%, transparent)">Slot available</p><p style="font-size:14.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 45%, transparent)">Reserved for articles as they are published.</p></div>
      </div>
    </div>
  </section>
*/ ?>

</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
