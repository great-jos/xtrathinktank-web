<?php
$title = 'About';
$description = 'Learn about XtraThinkTank Solutions Limited, a Lagos-based business solutions firm built on practical, experienced advice.';
$path = 'about';
$active = 'about';
$headExtra = '<script src="assets/js/image-slot.js" defer></script>';
require __DIR__ . '/inc/head.php';
?>
<style>
  body { margin: 0; text-wrap: pretty; }
  a { color: var(--color-text); }
  a:hover { color: var(--color-accent-700); }
  [data-r]{min-width:0}
  @media (max-width:1120px){
    [data-r="3col"]{grid-template-columns:repeat(2,minmax(0,1fr))!important}
  }
  @media (max-width:900px){
    [data-r="split"],[data-r="form"],[data-r="2col"],[data-r="3col"],[data-r="svc"],[data-r="cap"],[data-r="footer"]{grid-template-columns:minmax(0,1fr)!important}
    [data-r="2col"]>*,[data-r="3col"]>*{border-right:0!important;padding-left:0!important;padding-right:0!important;border-bottom:2px solid var(--color-divider)}
    [data-r="cap"]{gap:8px!important}
    [data-r="svc"]{gap:8px!important}
    [data-r="form"],[data-r="2col"]{gap:24px!important}
  }
</style>
</head>
<?php require __DIR__ . '/inc/header.php'; ?>
<main id="main">

  <section style="padding:clamp(48px,6vw,88px) clamp(24px,5vw,72px) clamp(40px,4vw,64px)">
    <div style="max-width:1360px;margin:0 auto">
      <span style="display:block;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:var(--color-accent-700);margin:0 0 24px">About XtraThinkTank</span>
      <h1 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(36px,5vw,72px);line-height:1.04;letter-spacing:-0.028em;margin:0;margin-left:-0.05em">Who we are.</h1>
      <p style="font-size:18px;line-height:1.6;margin:32px 0 0;color:color-mix(in srgb, var(--color-text) 80%, transparent);max-width:56ch">XtraThinkTank Solutions Ltd is a business solutions and support company committed to helping Small and Medium-sized Enterprises build stronger, more efficient and sustainable businesses.</p>
    </div>
  </section>

  <section style="padding:0 clamp(24px,5vw,72px) clamp(56px,6vw,96px)">
    <div data-r="split" style="max-width:1360px;margin:0 auto;display:grid;grid-template-columns:minmax(0,6fr) minmax(0,6fr);gap:clamp(32px,5vw,88px);border-top:2px solid var(--color-divider);padding-top:40px">
      <div>
        <p style="font-size:16.5px;line-height:1.65;margin:0;color:color-mix(in srgb, var(--color-text) 80%, transparent)">We provide practical, tailored and cost-effective solutions that address the financial, operational, strategic, human capital, compliance and management needs of growing businesses.</p>
        <p style="font-size:16.5px;line-height:1.65;margin:20px 0 0;color:color-mix(in srgb, var(--color-text) 80%, transparent)">Our approach combines Audit &amp; Assurance, Tax &amp; Compliance, Business Advisory &amp; Consulting and People &amp; Human Capital Solutions, to help SMEs make better decisions, manage risks, improve performance and achieve sustainable growth.</p>
      </div>
      <div>
        <p style="font-size:16.5px;line-height:1.65;margin:0;color:color-mix(in srgb, var(--color-text) 80%, transparent)">We understand that every business is different. Our services are designed around the size, nature, structure, objectives and specific challenges of each organisation. Rather than simply providing professional advice, we work alongside our clients to understand their challenges, develop practical solutions and provide the support required to implement them effectively.</p>
        <p style="font-size:16.5px;line-height:1.65;margin:20px 0 0;color:color-mix(in srgb, var(--color-text) 80%, transparent)">Our goal is to become a trusted business partner to SMEs at every stage of the business journey — from start-up and growth to restructuring, expansion and long-term sustainability.</p>
      </div>
    </div>
  </section>

  <section style="padding:0 clamp(24px,5vw,72px) clamp(56px,6vw,96px)">
    <div data-r="2col" style="max-width:1360px;margin:0 auto;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));border-top:2px solid var(--color-divider)">
      <div data-vgrid-cell style="padding:36px 40px 40px 0;border-right:2px solid var(--color-divider)">
        <span style="display:block;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:var(--color-accent-700);margin:0 0 24px">Mission</span>
        <p style="font-family:var(--font-heading);font-weight:800;font-size:clamp(20px,2.2vw,28px);line-height:1.25;letter-spacing:-0.015em;margin:0">To empower businesses with financial compliance, expert guidance, training, and practical solutions for sustainable growth.</p>
      </div>
      <div data-vgrid-cell style="padding:36px 0 40px 40px">
        <span style="display:block;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:var(--color-accent-700);margin:0 0 24px">Vision</span>
        <p style="font-family:var(--font-heading);font-weight:800;font-size:clamp(20px,2.2vw,28px);line-height:1.25;letter-spacing:-0.015em;margin:0">To transform small businesses into globally recognised brands.</p>
      </div>
    </div>
  </section>

  <section style="padding:0 clamp(24px,5vw,72px) clamp(56px,6vw,96px)">
    <div style="max-width:1360px;margin:0 auto">
      <h2 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(28px,3.6vw,50px);line-height:1.06;letter-spacing:-0.024em;margin:0;margin-left:-0.05em;color:var(--color-accent);margin-bottom:36px">Core values.</h2>
      <div data-r="3col" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:2px solid var(--color-divider)">
        <div style="padding:32px 32px 36px 0;border-right:2px solid var(--color-divider)">
          <h3 style="font-family:var(--font-heading);font-weight:800;font-size:22px;letter-spacing:-0.01em;margin:0 0 12px">Customer First</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 78%, transparent)">Our clients, our priority.</p>
        </div>
        <div style="padding:32px 32px 36px;border-right:2px solid var(--color-divider)">
          <h3 style="font-family:var(--font-heading);font-weight:800;font-size:22px;letter-spacing:-0.01em;margin:0 0 12px">Partnership</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 78%, transparent)">Building lasting relationships.</p>
        </div>
        <div style="padding:32px 0 36px 32px">
          <h3 style="font-family:var(--font-heading);font-weight:800;font-size:22px;letter-spacing:-0.01em;margin:0 0 12px">Integrity</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 78%, transparent)">Honesty, fairness and accountability.</p>
        </div>
      </div>
    </div>
  </section>

  <section style="padding:0 clamp(24px,5vw,72px) clamp(56px,6vw,96px)">
    <div style="max-width:1360px;margin:0 auto">
      <div data-r="split" style="display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:clamp(24px,4vw,64px);align-items:end;padding-bottom:36px">
        <h2 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(28px,3.6vw,50px);line-height:1.06;letter-spacing:-0.024em;margin:0;margin-left:-0.05em;color:var(--color-accent)">Our objectives.</h2>
        <p style="font-size:16px;line-height:1.65;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">Nine areas of focus that shape how we work with a business.</p>
      </div>
      <div style="border-top:2px solid var(--color-divider)">
        <div data-r="cap" style="display:grid;grid-template-columns:64px minmax(0,5fr) minmax(0,7fr);gap:clamp(16px,3vw,48px);padding:28px 0;border-bottom:2px solid var(--color-divider)"><span style="font-size:12px;letter-spacing:0.08em;color:color-mix(in srgb, var(--color-text) 50%, transparent)">01</span><h3 style="font-family:var(--font-heading);font-weight:800;font-size:19px;letter-spacing:-0.01em;margin:0">Business Growth &amp; Performance</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">Improve business performance, increase sales and revenue, enhance profitability, manage costs effectively and develop sustainable strategies for long-term growth.</p></div>
        <div data-r="cap" style="display:grid;grid-template-columns:64px minmax(0,5fr) minmax(0,7fr);gap:clamp(16px,3vw,48px);padding:28px 0;border-bottom:2px solid var(--color-divider)"><span style="font-size:12px;letter-spacing:0.08em;color:color-mix(in srgb, var(--color-text) 50%, transparent)">02</span><h3 style="font-family:var(--font-heading);font-weight:800;font-size:19px;letter-spacing:-0.01em;margin:0">Business Solutions &amp; Support</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">Practical financial, strategic, operational, technological and management solutions that address the specific challenges businesses face.</p></div>
        <div data-r="cap" style="display:grid;grid-template-columns:64px minmax(0,5fr) minmax(0,7fr);gap:clamp(16px,3vw,48px);padding:28px 0;border-bottom:2px solid var(--color-divider)"><span style="font-size:12px;letter-spacing:0.08em;color:color-mix(in srgb, var(--color-text) 50%, transparent)">03</span><h3 style="font-family:var(--font-heading);font-weight:800;font-size:19px;letter-spacing:-0.01em;margin:0">Financial Management &amp; Compliance</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">Strengthen financial management, reporting, tax and regulatory compliance, internal controls and overall financial decision-making.</p></div>
        <div data-r="cap" style="display:grid;grid-template-columns:64px minmax(0,5fr) minmax(0,7fr);gap:clamp(16px,3vw,48px);padding:28px 0;border-bottom:2px solid var(--color-divider)"><span style="font-size:12px;letter-spacing:0.08em;color:color-mix(in srgb, var(--color-text) 50%, transparent)">04</span><h3 style="font-family:var(--font-heading);font-weight:800;font-size:19px;letter-spacing:-0.01em;margin:0">Human Capital &amp; Manpower Development</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">Attract, recruit, develop and retain the right talent while strengthening employee performance, leadership capacity and organisational effectiveness.</p></div>
        <div data-r="cap" style="display:grid;grid-template-columns:64px minmax(0,5fr) minmax(0,7fr);gap:clamp(16px,3vw,48px);padding:28px 0;border-bottom:2px solid var(--color-divider)"><span style="font-size:12px;letter-spacing:0.08em;color:color-mix(in srgb, var(--color-text) 50%, transparent)">05</span><h3 style="font-family:var(--font-heading);font-weight:800;font-size:19px;letter-spacing:-0.01em;margin:0">Personal &amp; Professional Development</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">Promote growth among business owners, managers, professionals and employees through relevant training, capacity building, coaching and development programmes.</p></div>
        <div data-r="cap" style="display:grid;grid-template-columns:64px minmax(0,5fr) minmax(0,7fr);gap:clamp(16px,3vw,48px);padding:28px 0;border-bottom:2px solid var(--color-divider)"><span style="font-size:12px;letter-spacing:0.08em;color:color-mix(in srgb, var(--color-text) 50%, transparent)">06</span><h3 style="font-family:var(--font-heading);font-weight:800;font-size:19px;letter-spacing:-0.01em;margin:0">Business Advisory &amp; Consulting</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">Strategic and practical advisory support across business planning, restructuring, risk management, process improvement, investment decisions, technology adoption and expansion.</p></div>
        <div data-r="cap" style="display:grid;grid-template-columns:64px minmax(0,5fr) minmax(0,7fr);gap:clamp(16px,3vw,48px);padding:28px 0;border-bottom:2px solid var(--color-divider)"><span style="font-size:12px;letter-spacing:0.08em;color:color-mix(in srgb, var(--color-text) 50%, transparent)">07</span><h3 style="font-family:var(--font-heading);font-weight:800;font-size:19px;letter-spacing:-0.01em;margin:0">Research &amp; Development</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">Undertake and promote research that generates useful business insights, identifies emerging opportunities and supports informed strategic decisions.</p></div>
        <div data-r="cap" style="display:grid;grid-template-columns:64px minmax(0,5fr) minmax(0,7fr);gap:clamp(16px,3vw,48px);padding:28px 0;border-bottom:2px solid var(--color-divider)"><span style="font-size:12px;letter-spacing:0.08em;color:color-mix(in srgb, var(--color-text) 50%, transparent)">08</span><h3 style="font-family:var(--font-heading);font-weight:800;font-size:19px;letter-spacing:-0.01em;margin:0">Training &amp; Capacity Building</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">Practical programmes that equip entrepreneurs, managers and employees with the knowledge and skills required to improve performance.</p></div>
        <div data-r="cap" style="display:grid;grid-template-columns:64px minmax(0,5fr) minmax(0,7fr);gap:clamp(16px,3vw,48px);padding:28px 0;border-bottom:2px solid var(--color-divider)"><span style="font-size:12px;letter-spacing:0.08em;color:color-mix(in srgb, var(--color-text) 50%, transparent)">09</span><h3 style="font-family:var(--font-heading);font-weight:800;font-size:19px;letter-spacing:-0.01em;margin:0">Sustainable Business Development</h3><p style="font-size:15.5px;line-height:1.6;margin:0;color:color-mix(in srgb, var(--color-text) 75%, transparent)">Establish strong structures, systems, processes and governance frameworks that enable businesses to grow sustainably and remain competitive.</p></div>
      </div>
    </div>
  </section>

</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
