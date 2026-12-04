<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'srinivasa services pvt ltd | Security, Housekeeping & Staffing';
$pageDesc  = 'Manpower supply company providing housekeeping, security guards, manned guarding, caretakers, CCTV support, event staff, bouncers and non-IT staffing.';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container">
    <div class="hero-grid">
      <div>
        <span class="eyebrow">Manpower Supply &amp; Facility Partner</span>
        <h1>Trained Manpower.<br><span>Trusted Performance.</span></h1>
        <p>We supply verified, uniformed and supervised manpower for housekeeping, security, facility integration, events and non-IT staffing — deployed fast and managed end to end.</p>
        <div class="hero-actions">
          <a href="contact.php" class="btn btn-primary">Request Manpower</a>
          <a href="services.php" class="btn btn-ghost">Explore Services</a>
        </div>
      </div>
      <div class="hero-card">
        <h3>Why clients choose us</h3>
        <ul class="hero-list">
          <li><?= icon('check') ?><span>Police-verified &amp; background-checked staff</span></li>
          <li><?= icon('check') ?><span>24x7 deployment with shift supervisors</span></li>
          <li><?= icon('check') ?><span>Full statutory &amp; payroll compliance</span></li>
          <li><?= icon('check') ?><span>Replacement guarantee within 24 hours</span></li>
          <li><?= icon('check') ?><span>Single point of contact for all services</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<div class="marquee">
  <div class="marquee-track">
    <?php for ($i = 0; $i < 2; $i++): foreach ($services as $s): ?>
      <span><?= htmlspecialchars($s['title']) ?></span>
    <?php endforeach; endfor; ?>
  </div>
</div>
<!-- 
<section>
  <div class="container">
    <div class="stats">
      <div class="stat reveal"><b data-count="1200" data-suffix="+">0</b><small>Deployed Staff</small></div>
      <div class="stat reveal d1"><b data-count="150" data-suffix="+">0</b><small>Active Clients</small></div>
      <div class="stat reveal d2"><b data-count="12" data-suffix="+">0</b><small>Years Experience</small></div>
      <div class="stat reveal d3"><b data-count="24" data-suffix="/7">0</b><small>Operations Desk</small></div>
    </div>
  </div>
</section> -->

<section class="bg-paper">
  <div class="container">
    <div class="sec-head center reveal">
      <span class="kicker">What we do</span>
      <h2>Complete Manpower Solutions</h2>
      <p>One partner for every people-driven requirement across your premises, projects and events.</p>
    </div>
    <div class="grid-3 service-grid">
      <?php foreach ($services as $i => $s): ?>
        <article class="card service-card reveal d<?= ($i % 3) + 1 ?>">
          <div class="service-image<?= in_array($s['title'], ['System Support & CCTV', 'Events Services', 'Bouncers Providing', 'Non-IT Jobs Providing'], true) ? ' service-image-poster' : '' ?>">
            <img src="<?= htmlspecialchars($s['image']) ?>" alt="<?= htmlspecialchars($s['title']) ?>">
          </div>
          <div class="service-card-body">
            <h3><?= htmlspecialchars($s['title']) ?></h3>
            <p><?= htmlspecialchars($s['desc']) ?></p>
            <ul class="tick">
              <?php foreach ($s['points'] as $p): ?>
                <li><?= icon('check') ?><?= htmlspecialchars($p) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
/* ------------------------------------------------------------------
   Industries data (title, short note, inline SVG icon paths).
   Self-contained so it does not depend on any other file.
------------------------------------------------------------------- */
$industries = [
  ['title' => 'Schools &amp; Colleges',      'note' => 'Campus security, housekeeping &amp; support staff',
   'svg' => '<path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/>'],
  ['title' => 'Hospitals &amp; Clinics',     'note' => 'Hygiene teams, ward attendants &amp; guards',
   'svg' => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M12 8v8M8 12h8"/>'],
  ['title' => 'IT Companies',                'note' => 'Facility, security &amp; desk support',
   'svg' => '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>'],
  ['title' => 'Non-IT Companies',            'note' => 'Skilled &amp; semi-skilled staffing',
   'svg' => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2M2 13h20"/>'],
  ['title' => 'Corporate Offices',           'note' => 'Reception, housekeeping &amp; access control',
   'svg' => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/>'],
  ['title' => 'Malls &amp; Retail',          'note' => 'Crowd control, guards &amp; cleaning crews',
   'svg' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>'],
  ['title' => 'Factories &amp; Warehouses',  'note' => 'Round-the-clock guarding &amp; labour supply',
   'svg' => '<path d="M2 21V9l7 4V9l7 4V3h4v18z"/><path d="M6 17h2M11 17h2M16 17h2"/>'],
  ['title' => 'Residential Communities',     'note' => 'Gate security, caretakers &amp; upkeep',
   'svg' => '<path d="m3 10 9-7 9 7v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/>'],
  ['title' => 'Hotels &amp; Resorts',        'note' => 'Housekeeping, bell staff &amp; security',
   'svg' => '<path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8M2 17h20M6 10V6a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v4"/>'],
  ['title' => 'Event Venues',                'note' => 'Event staff, bouncers &amp; crowd management',
   'svg' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>'],
];
?>

<style>
  /* Industries section – auto-scrolling icon cards (scoped to .industry-section) */
  .industry-section .ind-scroller{
    overflow:hidden;
    margin-top:2rem;
    padding:.6rem 0;
    -webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);
            mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);
  }
  .industry-section .ind-track{
    display:flex;
    gap:1.1rem;
    width:max-content;
    animation:indScrollLeft 40s linear infinite;
  }
  .industry-section .ind-scroller.reverse .ind-track{
    animation-name:indScrollRight;
    animation-duration:46s;
  }
  .industry-section .ind-scroller:hover .ind-track{ animation-play-state:paused; }
  @keyframes indScrollLeft { from{transform:translateX(0)}    to{transform:translateX(-50%)} }
  @keyframes indScrollRight{ from{transform:translateX(-50%)} to{transform:translateX(0)} }

  .industry-section .industry-card{
    flex:0 0 250px;
    display:flex;
    align-items:center;
    gap:.9rem;
    background:#fff;
    border:1px solid rgba(0,0,0,.07);
    border-radius:16px;
    padding:1rem 1.1rem;
    box-shadow:0 4px 14px rgba(15,23,42,.06);
    transition:transform .3s ease, box-shadow .3s ease, border-color .3s ease;
  }
  .industry-section .industry-card:hover{
    transform:translateY(-5px);
    box-shadow:0 14px 28px rgba(15,23,42,.13);
    border-color:var(--primary, #f5a300);
  }
  .industry-section .industry-icon{
    flex:0 0 54px;
    width:54px;height:54px;
    border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    background:rgba(245,163,0,.13);
    color:var(--primary, #f5a300);
    transition:background .3s ease, color .3s ease;
  }
  .industry-section .industry-icon svg{
    width:28px;height:28px;
    fill:none;stroke:currentColor;stroke-width:1.8;
    stroke-linecap:round;stroke-linejoin:round;
  }
  .industry-section .industry-card:hover .industry-icon{
    background:var(--primary, #f5a300);
    color:#fff;
  }
  .industry-section .industry-card h3{
    font-size:.98rem;
    margin:0 0 .2rem;
    line-height:1.25;
  }
  .industry-section .industry-card p{
    font-size:.8rem;
    margin:0;
    opacity:.72;
    line-height:1.4;
  }
  @media (max-width:720px){
    .industry-section .industry-card{ flex-basis:220px; padding:.85rem .9rem; }
    .industry-section .industry-icon{ flex-basis:46px; width:46px;height:46px; }
    .industry-section .industry-icon svg{ width:24px;height:24px; }
  }
  @media (prefers-reduced-motion:reduce){
    .industry-section .ind-track{ animation:none; }
    .industry-section .ind-scroller{ overflow-x:auto; }
  }
</style>

<?php
/* Split industries into two rows that scroll in opposite directions */
$indRows = [array_slice($industries, 0, 5), array_slice($industries, 5)];
?>
<section class="industry-section bg-paper">
  <div class="container">
    <div class="sec-head center reveal">
      <span class="kicker">Industries we serve</span>
      <h2>Manpower For Every Workplace</h2>
      <p>We provide trained teams to organisations across a wide range of industries.</p>
    </div>
  </div>

  <?php foreach ($indRows as $r => $row): ?>
    <div class="ind-scroller<?= $r === 1 ? ' reverse' : '' ?>" aria-label="Industries served">
      <div class="ind-track">
        <?php for ($copy = 0; $copy < 2; $copy++): foreach ($row as $ind): ?>
          <div class="industry-card"<?= $copy > 0 ? ' aria-hidden="true"' : '' ?>>
            <div class="industry-icon">
              <svg viewBox="0 0 24 24" aria-hidden="true"><?= $ind['svg'] ?></svg>
            </div>
            <div>
              <h3><?= $ind['title'] ?></h3>
              <p><?= $ind['note'] ?></p>
            </div>
          </div>
        <?php endforeach; endfor; ?>
      </div>
    </div>
  <?php endforeach; ?>
</section>

<section>
  <div class="container grid-2">
    <div class="visual visual-photo reveal">
      <img src="assets/images/about1.png" alt="srinivasa services pvt ltd team">
      <!-- <div class="vin">
        <b>12+</b>
        <p style="color:rgba(255,255,255,.8)">Years of supplying disciplined manpower across facilities, corporates and events.</p>
      </div> -->
    </div>
    <div class="reveal d2">
      <span class="kicker">About srinivasa services pvt ltd</span>
      <h2>People You Can Count On, Every Single Shift</h2>
      <p class="muted">We recruit, train, verify and supervise our own workforce — so you get consistency instead of turnover. From a single caretaker to a 200-member site team, our operations desk keeps attendance, grooming and SLA compliance under control.</p>
      <div class="badge-row">
        <span class="chip">PSARA Compliant</span>
        <span class="chip">ESI &amp; PF Registered</span>
        <span class="chip">GST Registered</span>
        <span class="chip">Trained &amp; Uniformed</span>
      </div>
      <p style="margin-top:1.4rem"><a href="about.php" class="btn btn-dark">More About Us</a></p>
    </div>
  </div>
</section>

<section class="bg-paper">
  <div class="container">
    <div class="sec-head center reveal">
      <span class="kicker">How it works</span>
      <h2>Deployment In Four Steps</h2>
    </div>
    <div class="steps">
      <div class="step reveal"><h3>Requirement</h3><p>Share headcount, skills, shifts and site conditions with our team.</p></div>
      <div class="step reveal d1"><h3>Screening</h3><p>We shortlist verified candidates and share profiles for approval.</p></div>
      <div class="step reveal d2"><h3>Deployment</h3><p>Staff are trained, uniformed and mobilised to your site on schedule.</p></div>
      <div class="step reveal d3"><h3>Supervision</h3><p>Supervisors, audits and monthly reviews keep service levels high.</p></div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="cta reveal">
      <div>
        <h2>Need Manpower This Week?</h2>
        <p>Tell us your requirement and we will revert with a costed staffing plan within 24 hours.</p>
      </div>
      <a href="contact.php" class="btn btn-primary">Get a Free Quote</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>