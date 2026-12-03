<?php
$title = 'Services';
$description = 'Audit & assurance, taxation & compliance, business advisory and people & human capital — one business partner across four disciplines.';
$path = 'services';
$active = 'services';
$headExtra = '<script src="assets/js/image-slot.js" defer></script>';
require __DIR__ . '/inc/head.php';
?>
<style>
  body { margin: 0; text-wrap: pretty; }
  a { color: var(--color-text); }
  a:hover { color: var(--color-accent-700); }
  [data-r]{min-width:0}
  @media (max-width:900px){
    [data-r="split"],[data-r="form"],[data-r="2col"],[data-r="3col"],[data-r="svc"],[data-r="cap"],[data-r="footer"]{grid-template-columns:minmax(0,1fr)!important}
    [data-r="svc"]{gap:8px!important}
    [data-r="form"],[data-r="2col"]{gap:24px!important}
  }
</style>
</head>
<?php require __DIR__ . '/inc/header.php'; ?>
<main id="main">

  <section style="padding:clamp(48px,6vw,88px) clamp(24px,5vw,72px) clamp(40px,4vw,64px)">
    <div style="max-width:1360px;margin:0 auto">
      <span style="display:block;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:var(--color-accent-700);margin:0 0 24px">Services</span>
      <h1 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(36px,5vw,72px);line-height:1.04;letter-spacing:-0.028em;margin:0;margin-left:-0.05em">Four disciplines. <span style="color:#9B2D30">One business partner.</span></h1>
      <p style="font-size:18px;line-height:1.6;margin:32px 0 0;color:color-mix(in srgb, var(--color-text) 80%, transparent);max-width:56ch">One business partner across audit, tax, advisory and people — so the solution doesn't stop at the edge of a service.</p>
    </div>
  </section>

  <section style="padding:0 clamp(24px,5vw,72px) clamp(56px,6vw,96px)">
    <div style="max-width:1360px;margin:0 auto">
      <a href="audit" data-r="svc" style="text-decoration:none;color:inherit;border-top:2px solid var(--color-divider);display:grid;grid-template-columns:120px minmax(0,1fr);gap:clamp(20px,4vw,64px);padding:36px 20px 36px 0;transition:background .3s ease,padding .3s ease" style-hover="background:color-mix(in srgb, var(--color-text) 5%, transparent);padding-left:20px">
        <span style="font-family:var(--font-heading);font-weight:800;font-size:15px;letter-spacing:0.04em;color:var(--color-accent-700)">01</span>
        <div data-r="split" style="display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:clamp(20px,4vw,64px);align-items:start">
          <div>
            <h3 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(24px,2.6vw,36px);line-height:1.1;letter-spacing:-0.02em;margin:0">Audit &amp; Assurance</h3>
            <p style="font-size:17px;line-height:1.5;margin:12px 0 0;color:color-mix(in srgb, var(--color-text) 85%, transparent)">Know the true health of your business.</p>
          </div>
          <div>
            <p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">We help businesses understand the strength, reliability and effectiveness of their financial systems and controls while identifying gaps and providing practical recommendations.</p>
            <span class="btn btn-ghost" style="padding-left:0;margin-top:14px">Explore →</span>
          </div>
        </div>
      </a>
      <a href="tax" data-r="svc" style="text-decoration:none;color:inherit;border-top:2px solid var(--color-divider);display:grid;grid-template-columns:120px minmax(0,1fr);gap:clamp(20px,4vw,64px);padding:36px 20px 36px 0;transition:background .3s ease,padding .3s ease" style-hover="background:color-mix(in srgb, var(--color-text) 5%, transparent);padding-left:20px">
        <span style="font-family:var(--font-heading);font-weight:800;font-size:15px;letter-spacing:0.04em;color:var(--color-accent-700)">02</span>
        <div data-r="split" style="display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:clamp(20px,4vw,64px);align-items:start">
          <div>
            <h3 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(24px,2.6vw,36px);line-height:1.1;letter-spacing:-0.02em;margin:0">Taxation &amp; Compliance</h3>
            <p style="font-size:17px;line-height:1.5;margin:12px 0 0;color:color-mix(in srgb, var(--color-text) 85%, transparent)">Stay compliant. Reduce risk. Make smarter decisions.</p>
          </div>
          <div>
            <p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">We help businesses understand their tax obligations, manage compliance requirements, identify risks and take advantage of legitimate tax planning opportunities.</p>
            <span class="btn btn-ghost" style="padding-left:0;margin-top:14px">Explore →</span>
          </div>
        </div>
      </a>
      <a href="advisory" data-r="svc" style="text-decoration:none;color:inherit;border-top:2px solid var(--color-divider);display:grid;grid-template-columns:120px minmax(0,1fr);gap:clamp(20px,4vw,64px);padding:36px 20px 36px 0;transition:background .3s ease,padding .3s ease" style-hover="background:color-mix(in srgb, var(--color-text) 5%, transparent);padding-left:20px">
        <span style="font-family:var(--font-heading);font-weight:800;font-size:15px;letter-spacing:0.04em;color:var(--color-accent-700)">03</span>
        <div data-r="split" style="display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:clamp(20px,4vw,64px);align-items:start">
          <div>
            <h3 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(24px,2.6vw,36px);line-height:1.1;letter-spacing:-0.02em;margin:0">Business Advisory &amp; Consulting</h3>
            <p style="font-size:17px;line-height:1.5;margin:12px 0 0;color:color-mix(in srgb, var(--color-text) 85%, transparent)">Turn complex business problems into practical solutions.</p>
          </div>
          <div>
            <p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">We work with business owners and management teams to improve performance, strengthen operations, manage risks and develop strategies for sustainable growth.</p>
            <span class="btn btn-ghost" style="padding-left:0;margin-top:14px">Explore →</span>
          </div>
        </div>
      </a>
      <a href="people" data-r="svc" style="text-decoration:none;color:inherit;border-top:2px solid var(--color-divider);border-bottom:2px solid var(--color-divider);display:grid;grid-template-columns:120px minmax(0,1fr);gap:clamp(20px,4vw,64px);padding:36px 20px 36px 0;transition:background .3s ease,padding .3s ease" style-hover="background:color-mix(in srgb, var(--color-text) 5%, transparent);padding-left:20px">
        <span style="font-family:var(--font-heading);font-weight:800;font-size:15px;letter-spacing:0.04em;color:var(--color-accent-700)">04</span>
        <div data-r="split" style="display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:clamp(20px,4vw,64px);align-items:start">
          <div>
            <h3 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(24px,2.6vw,36px);line-height:1.1;letter-spacing:-0.02em;margin:0">People &amp; Human Capital</h3>
            <p style="font-size:17px;line-height:1.5;margin:12px 0 0;color:color-mix(in srgb, var(--color-text) 85%, transparent)">Build the people your business needs to grow.</p>
          </div>
          <div>
            <p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">We help organisations attract, develop and retain the right talent while creating systems that improve employee performance and organisational effectiveness.</p>
            <span class="btn btn-ghost" style="padding-left:0;margin-top:14px">Explore →</span>
          </div>
        </div>
      </a>
    </div>
  </section>

  <section style="padding:0 clamp(24px,5vw,72px) clamp(64px,7vw,104px)">
    <div data-r="split" style="max-width:1360px;margin:0 auto;display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:clamp(24px,4vw,64px);align-items:end;border-top:2px solid var(--color-divider);padding-top:40px">
      <div>
        <h2 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(28px,3.6vw,50px);line-height:1.06;letter-spacing:-0.024em;margin:0;margin-left:-0.05em">Not sure where to start?</h2>
        <p style="font-size:16.5px;line-height:1.65;margin:20px 0 0;max-width:48ch;color:color-mix(in srgb, var(--color-text) 78%, transparent)">Describe the problem in plain terms. We will tell you which of the four it belongs to — often it is more than one.</p>
      </div>
      <div><a class="btn btn-primary" href="https://wa.me/2348145803637?text=Hi%2C%20I%27d%20like%20to%20talk%20about%20your%20services." target="_blank" rel="noopener" style="text-decoration:none;color:var(--color-bg);padding:14px 22px;font-size:15px">Start the Conversation →</a></div>
    </div>
  </section>

</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
