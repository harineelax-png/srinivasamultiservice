<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Our Services | Housekeeping, Security, CCTV & Staffing';
$pageDesc  = 'Housekeeping, security guards, caretakers, manned guarding, housekeeping integration, system support & CCTV, events services, bouncers and non-IT staffing.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">What we deliver</span>
    <h1>Our Services</h1>
    <p class="crumb"><a href="index.php">Home</a> / Services</p>
  </div>
</section>

<section>
  <div class="container">
    <div class="sec-head center reveal">
      <span class="kicker">Service portfolio</span>
      <h2>Nine Specialised Manpower Verticals</h2>
      <p>Each vertical runs with its own training module, supervisor structure and quality checklist.</p>
    </div>
    <div class="grid-3 service-grid">
      <?php foreach ($services as $i => $s): ?>
        <article class="card service-card reveal d<?= ($i % 3) + 1 ?>" id="svc-<?= $i + 1 ?>">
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

<section class="bg-paper">
  <div class="container">
    <div class="sec-head center reveal">
      <span class="kicker">Industries served</span>
      <h2>Where Our Teams Work</h2>
    </div>
    <div class="reveal center">
      <div class="badge-row" style="justify-content:center">
        <?php foreach (['Corporate Offices','Hospitals & Clinics','Malls & Retail','Gated Communities','Factories & Warehouses','Hotels & Resorts','Educational Campuses','Banks & ATMs','Event Venues','Clubs & Pubs'] as $ind): ?>
          <span class="chip"><?= $ind ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section>
  <div class="container grid-2">
    <div class="reveal">
      <span class="kicker">Engagement models</span>
      <h2>Hire The Way That Suits You</h2>
      <p class="muted">Choose full outsourcing, hybrid supervision or pure recruitment — commercials are transparent with no hidden deductions.</p>
      <ul class="tick" style="margin-top:1.2rem">
        <li><?= icon('check') ?>Monthly contract staffing with supervisors</li>
        <li><?= icon('check') ?>Daily / event-based deployment</li>
        <li><?= icon('check') ?>Permanent placement for non-IT roles</li>
        <li><?= icon('check') ?>Integrated facility management package</li>
      </ul>
    </div>
    <div class="visual visual-photo reveal d2"><img src="assets/images/about3.png" alt="srinivasa services pvt ltd engagement models"></div>
  </div>
</section>

<section class="bg-paper">
  <div class="container">
    <div class="cta reveal">
      <div><h2>Build Your Staffing Plan</h2><p>Send us your service list and headcount — we'll price it in a day.</p></div>
      <a href="contact.php" class="btn btn-primary">Request a Quote</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
