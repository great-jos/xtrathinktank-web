<?php
$title = 'Contact';
$description = 'Talk to XtraThinkTank Solutions Limited — Ikota Shopping Complex, VGC, Ajah, Lagos. Call, WhatsApp or email.';
$path = 'contact';
$active = 'contact';
$noSticky = true;
require __DIR__ . '/inc/head.php';
?>
<style>
  body { margin: 0; text-wrap: pretty; }
  a { color: var(--color-text); }
  a:hover { color: var(--color-accent-700); }
  [data-r]{min-width:0}
  @media (max-width:900px){
    [data-r="split"],[data-r="form"],[data-r="2col"],[data-r="footer"]{grid-template-columns:minmax(0,1fr)!important}
    [data-r="2col"]>*{border-right:0!important;padding-left:0!important;padding-right:0!important;border-bottom:2px solid var(--color-divider)}
    [data-r="form"],[data-r="2col"]{gap:24px!important}
  }
</style>
</head>
<?php require __DIR__ . '/inc/header.php'; ?>
<main id="main">

  <section style="padding:clamp(48px,6vw,88px) clamp(24px,5vw,72px) clamp(40px,4vw,64px)">
    <div style="max-width:1360px;margin:0 auto">
      <span style="display:block;font-size:13px;letter-spacing:0.08em;text-transform:uppercase;color:var(--color-accent-700);margin:0 0 24px">Contact</span>
      <h1 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(36px,5vw,72px);line-height:1.04;letter-spacing:-0.028em;margin:0;margin-left:-0.05em">Let's talk about your business.</h1>
      <p style="font-size:18px;line-height:1.6;margin:32px 0 0;color:color-mix(in srgb, var(--color-text) 80%, transparent);max-width:56ch">Tell us where the business is and what is getting in the way. We will tell you what we would do about it.</p>
    </div>
  </section>

  <section style="padding:0 clamp(24px,5vw,72px) clamp(64px,7vw,104px)">
    <div data-r="split" style="max-width:1360px;margin:0 auto;display:grid;grid-template-columns:minmax(0,6fr) minmax(0,6fr);gap:clamp(32px,5vw,88px);border-top:2px solid var(--color-divider);padding-top:40px">
      <div>
        <div data-r="2col" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:32px">
          <div><h3 style="font-size:12px;letter-spacing:0.08em;text-transform:uppercase;margin:0 0 12px;color:var(--color-accent-700)">Corporate Office</h3><p style="font-size:15.5px;line-height:1.6;margin:0">Suite 14-16, Road 5 Ikota Shopping Complex, VGC, Ajah, Lagos.</p></div>
          <div><h3 style="font-size:12px;letter-spacing:0.08em;text-transform:uppercase;margin:0 0 12px;color:var(--color-accent-700)">Branch Office</h3><p style="font-size:15.5px;line-height:1.6;margin:0">5, Oladunni Street, Meiran Ojokoro, Alimosho, Lagos.</p></div>
          <div><h3 style="font-size:12px;letter-spacing:0.08em;text-transform:uppercase;margin:0 0 12px;color:var(--color-accent-700)">Phone — Call / WhatsApp</h3><p style="font-size:15.5px;line-height:1.6;margin:0"><a href="tel:+2348145803637" style="color:inherit;text-decoration:none">+234 814 580 3637</a></p></div>
          <div><h3 style="font-size:12px;letter-spacing:0.08em;text-transform:uppercase;margin:0 0 12px;color:var(--color-accent-700)">Email</h3><p style="font-size:15.5px;line-height:1.6;margin:0;word-break:break-word"><a href="mailto:xtrathinktanksolutionsltd@gmail.com" style="color:inherit;text-decoration:none">xtrathinktanksolutionsltd@gmail.com</a><br><a href="mailto:xtrathinktanksolution@gmail.com" style="color:inherit;text-decoration:none">xtrathinktanksolution@gmail.com</a></p></div>
        </div>
      </div>
      <form data-xtt-form data-r="form" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px;align-content:start">
        <div aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="field"><label for="ip-name">Name</label><input class="input" id="ip-name" name="name" type="text" required maxlength="120" style="min-height:44px"></div>
        <div class="field"><label for="ip-company">Company</label><input class="input" id="ip-company" name="company" type="text" style="min-height:44px"></div>
        <div class="field"><label for="ip-email">Email</label><input class="input" id="ip-email" name="email" type="email" required maxlength="200" style="min-height:44px"></div>
        <div class="field"><label for="ip-phone">Phone</label><input class="input" id="ip-phone" name="phone" type="tel" style="min-height:44px"></div>
        <div class="field" style="grid-column:1/-1"><label for="ip-topic">What can we help you with?</label>
          <select class="input" id="ip-topic" name="topic" style="min-height:44px">
            <option>Audit &amp; Assurance</option><option>Taxation &amp; Compliance</option><option>Business Advisory &amp; Consulting</option><option>People &amp; Human Capital</option><option>Something else</option>
          </select>
        </div>
        <div class="field" style="grid-column:1/-1"><label for="ip-msg">Tell us about your business</label><textarea class="input" id="ip-msg" name="message" rows="5" required maxlength="4000" style="min-height:120px"></textarea></div>
        <div style="grid-column:1/-1"><button type="submit" class="btn btn-primary" style="padding:14px 22px;font-size:15px;color:var(--color-bg)">Start the Conversation →</button></div>
        <p data-xtt-formnote style="grid-column:1/-1;margin:0;font-size:13px;color:var(--color-accent-700);display:none" role="status">Thanks — we'll be in touch. Call or WhatsApp +234 814 580 3637 in the meantime.</p>
      </form>
    </div>
  </section>

</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var form = document.querySelector('[data-xtt-form]');
  if (form) form.addEventListener('submit', function (e) {
    e.preventDefault();
    var note = form.querySelector('[data-xtt-formnote]');
    var btn = form.querySelector('button[type="submit"]');
    var okText = note.getAttribute('data-ok') || note.textContent;
    note.setAttribute('data-ok', okText);
    var show = function (msg, bad) { note.textContent = msg; note.style.color = bad ? '#b3261e' : ''; note.style.display = 'block'; };
    var data = { type: 'contact' };
    new FormData(form).forEach(function (v, k) { data[k] = v; });
    btn.disabled = true;
    fetch('api/submit.php', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify(data) })
      .then(function (r) { return r.json().then(function (j) { return { ok: r.ok && j.ok, j: j }; }); })
      .then(function (res) {
        if (res.ok) { form.reset(); show(okText, false); }
        else { show((res.j && res.j.error ? res.j.error + ' ' : '') + 'Please try again, or call / WhatsApp +234 814 580 3637.', true); }
      })
      .catch(function () { show('Something went wrong. Please try again, or call / WhatsApp +234 814 580 3637.', true); })
      .then(function () { btn.disabled = false; });
  });
});
</script>
<?php require __DIR__ . '/inc/footer.php'; ?>
