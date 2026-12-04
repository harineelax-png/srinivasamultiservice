<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'About Us | srinivasa services pvt ltd';
$pageDesc  = 'srinivasa services pvt ltd is a manpower supply company delivering trained housekeeping, security, facility and staffing teams with full statutory compliance.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Who we are</span>
    <h1>About srinivasa services pvt ltd</h1>
    <p class="crumb"><a href="index.php">Home</a> / About</p>
  </div>
</section>

<section>
  <div class="container grid-2">
    <div class="reveal">
      <span class="kicker">Our story</span>
      <h2>A Manpower Partner Built On Discipline</h2>
      <p class="muted">srinivasa services pvt ltd started with a simple observation: most staffing failures are not skill failures, they are supervision failures. So we built a company around training, verification and daily oversight.</p>
      <p class="muted" style="margin-top:1rem">Today we deploy housekeeping teams, security guards, caretakers, event crews, bouncers and non-IT staff across corporate offices, hospitals, malls, gated communities, factories and warehouses — with one accountable point of contact for every contract.</p>
      <div class="badge-row">
        <span class="chip">Own training academy</span>
        <span class="chip">Background verification</span>
        <span class="chip">Attendance &amp; payroll systems</span>
        <span class="chip">24x7 control room</span>
      </div>
    </div>
    <div class="visual visual-photo reveal d2">
      <img src="assets/images/about2.png" alt="srinivasa services pvt ltd team">
      <!-- <div class="vin"><b>1200+</b><p style="color:rgba(255,255,255,.8)">Personnel deployed and supervised across client sites.</p></div> -->
    </div>
  </div>
</section>

<section class="bg-paper">
  <div class="container">
    <div class="grid-3">
      <div class="card reveal">
        <div class="ico"><?= icon('star') ?></div>
        <h3>Our Mission</h3>
        <p>To make quality manpower dependable — by hiring right, training thoroughly and supervising relentlessly on every shift.</p>
      </div>
      <div class="card reveal d1">
        <div class="ico"><?= icon('shield') ?></div>
        <h3>Our Vision</h3>
        <p>To be the most trusted integrated manpower and facility services partner in the region for safety-critical environments.</p>
      </div>
      <div class="card reveal d2">
        <div class="ico"><?= icon('badge') ?></div>
        <h3>Our Values</h3>
        <p>Integrity, punctuality, grooming, transparency in billing and zero tolerance for compliance shortcuts.</p>
      </div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="sec-head center reveal">
      <span class="kicker">Why us</span>
      <h2>Strengths That Show Up On Site</h2>
    </div>
    <div class="grid-3">
      <div class="card reveal"><div class="ico"><?= icon('user') ?></div><h3>Verified Workforce</h3><p>Every candidate passes ID, address and reference verification before deployment.</p></div>
      <div class="card reveal d1"><div class="ico"><?= icon('layers') ?></div><h3>Integrated Delivery</h3><p>Housekeeping, security, technical and event manpower under a single contract.</p></div>
      <div class="card reveal d2"><div class="ico"><?= icon('clock') ?></div><h3>Fast Mobilisation</h3><p>Standby pool enables replacements and bulk deployment at short notice.</p></div>
      <div class="card reveal d3"><div class="ico"><?= icon('briefcase') ?></div><h3>Compliance First</h3><p>PF, ESI, minimum wages, insurance and statutory records maintained and auditable.</p></div>
      <div class="card reveal d4"><div class="ico"><?= icon('cctv') ?></div><h3>Tech Enabled</h3><p>Digital attendance, patrol logs, CCTV monitoring and monthly performance reports.</p></div>
      <div class="card reveal d5"><div class="ico"><?= icon('check') ?></div><h3>SLA Accountability</h3><p>Defined service levels with escalation matrix and monthly review meetings.</p></div>
    </div>
  </div>
</section>

<section class="bg-paper">
  <div class="container">
    <div class="sec-head center reveal">
      <span class="kicker">FAQ</span>
      <h2>Frequently Asked Questions</h2>
    </div>
    <div class="reveal">
      <div class="acc"><button type="button">How quickly can you deploy staff? <i>+</i></button><div class="body"><p>Standard requirements are deployed within 48-72 hours. Emergency or event manpower can often be mobilised the same day from our standby pool.</p></div></div>
      <div class="acc"><button type="button">Are your guards licensed and verified? <i>+</i></button><div class="body"><p>Yes. All security personnel are trained as per PSARA norms with police verification, ID proofs and reference checks on record.</p></div></div>
      <div class="acc"><button type="button">Do you handle statutory compliance? <i>+</i></button><div class="body"><p>We manage PF, ESI, minimum wages, bonus, leave records and insurance, and provide compliance documents with every monthly invoice.</p></div></div>
      <div class="acc"><button type="button">Can I hire for a short-term event only? <i>+</i></button><div class="body"><p>Absolutely. We provide daily, weekly and event-based manpower including ushers, housekeeping crews and bouncers.</p></div></div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="cta reveal">
      <div><h2>Let's Staff Your Site Properly</h2><p>Talk to our operations team about headcount, shifts and budget.</p></div>
      <a href="contact.php" class="btn btn-primary">Contact Us</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
