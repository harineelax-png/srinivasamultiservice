<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Our Company | ' . $site['name'];
$pageDesc  = 'Learn about ' . $site['name'] . ', meet our management team, and find our contact information and office location.';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Who we are</span>
    <h1>Our Company</h1>
    <p class="crumb"><a href="index.php">Home</a> / Our Company</p>
  </div>
</section>

<section>
  <div class="container grid-2">
    <div class="reveal">
      <span class="kicker">About our company</span>
      <h2>Reliable People. Accountable Service.</h2>
      <p class="muted"><?= htmlspecialchars($site['name']) ?> provides trained manpower for housekeeping, security, facility support, events and non-IT staffing. We focus on verified candidates, clear supervision and dependable day-to-day service.</p>
      <p class="muted" style="margin-top:1rem">Our teams support corporate offices, hospitals, malls, residential communities, factories and event venues. We work with clients to understand their staffing needs and coordinate suitable personnel for each site.</p>
      <div class="badge-row">
        <span class="chip">Trained &amp; verified teams</span>
        <span class="chip">On-site supervision</span>
        <span class="chip">Multiple service teams</span>
      </div>
    </div>
    <div class="visual visual-photo company-photo reveal d2">
      <img src="assets/images/company.jpg" alt="<?= htmlspecialchars($site['name']) ?> company">
    </div>
  </div>
</section>

<section class="bg-paper">
  <div class="container">
    <div class="sec-head center reveal">
      <span class="kicker">Our leadership</span>
      <h2>Our Management</h2>
      <p>Meet the people leading our business operations and company.</p>
    </div>
    <div class="management-grid">
      <?php foreach ($site['contacts'] as $contact): ?>
        <article class="card manager-card reveal">
          <div class="manager-photo">
            <img src="<?= htmlspecialchars($contact['image']) ?>" alt="<?= htmlspecialchars($contact['name']) ?>">
          </div>
          <div class="manager-info">
            <h3><?= htmlspecialchars($contact['name']) ?></h3>
            <p><?= htmlspecialchars($contact['role']) ?></p>
            <a href="tel:<?= preg_replace('/\s+/', '', $contact['phone']) ?>">Call <?= htmlspecialchars($contact['phone']) ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section>
  <div class="container grid-2">
    <div class="card company-contact reveal">
      <div>
        <span class="kicker">Get in touch</span>
        <h3>Contact Information</h3>
      </div>
      <ul class="company-contact-list">
        <li><?= icon('pin') ?><span><?= htmlspecialchars($site['address']) ?></span></li>
        <li><?= icon('phone') ?><a href="tel:<?= preg_replace('/\s+/', '', $site['phone']) ?>"><?= htmlspecialchars($site['phone']) ?></a></li>
        <li><?= icon('mail') ?><a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a></li>
        <li><?= icon('clock') ?><span><?= htmlspecialchars($site['hours']) ?></span></li>
      </ul>
      <p><a class="btn btn-primary" href="contact.php">Contact Us</a></p>
    </div>
    <div class="map-wrap reveal d2">
      <iframe title="Office location map" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
        src="https://www.google.com/maps?q=<?= rawurlencode($site['address']) ?>&amp;output=embed"></iframe>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
