<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Contact Us | srinivasa services pvt ltd';
$pageDesc  = 'Contact srinivasa services pvt ltd for housekeeping, security guards, CCTV support, event manpower, bouncers and non-IT staffing requirements.';

$errors = [];
$sent = false;
$old = ['name' => '', 'email' => '', 'phone' => '', 'service' => '', 'message' => ''];

// ---- WhatsApp settings (country code 91 + number) ----
$waNumber = '917995385592';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $v) {
        $old[$k] = isset($_POST[$k]) ? trim((string) $_POST[$k]) : '';
    }
    if ($old['name'] === '')  { $errors[] = 'Please enter your name.'; }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) { $errors[] = 'Please enter a valid email address.'; }
    if ($old['phone'] !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $old['phone'])) { $errors[] = 'Please enter a valid phone number.'; }
    if ($old['message'] === '') { $errors[] = 'Please describe your requirement.'; }
    if (!empty($_POST['website'])) { $errors[] = 'Spam detected.'; } // honeypot

    if (!$errors) {
        // ---- Save enquiry to a local log file (unchanged) ----
        $line = sprintf(
            "[%s] %s | %s | %s | %s | %s\n",
            date('Y-m-d H:i:s'), $old['name'], $old['email'], $old['phone'], $old['service'],
            str_replace(["\r", "\n"], ' ', $old['message'])
        );
        @file_put_contents(__DIR__ . '/enquiries.log', $line, FILE_APPEND | LOCK_EX);

        // ---- Send enquiry to WhatsApp ----
        $waText = "*New Enquiry - srinivasa services pvt ltd*\n\n"
            . "*Name:* " . $old['name'] . "\n"
            . "*Email:* " . $old['email'] . "\n"
            . "*Phone:* " . ($old['phone'] !== '' ? $old['phone'] : '-') . "\n"
            . "*Service:* " . ($old['service'] !== '' ? $old['service'] : '-') . "\n"
            . "*Requirement:* " . $old['message'];
        $waLink = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waText);

        // Redirect straight to WhatsApp with the message ready to send
        header('Location: ' . $waLink);
        exit;
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Get in touch</span>
    <h1>Contact Us</h1>
    <p class="crumb"><a href="index.php">Home</a> / Contact</p>
  </div>
</section>

<section>
  <div class="container">
    <div class="contact-grid">
      <div class="form reveal">
        <h2 style="font-size:1.8rem;margin-bottom:.4rem">Request a Quote</h2>
        <p class="muted" style="margin-bottom:1.4rem">Fill in your requirement and our team will respond within one working day.</p>

        <?php if ($sent): ?>
          <div class="alert ok">Thank you! Your enquiry has been received. We will contact you shortly.</div>
        <?php endif; ?>
        <?php if ($errors): ?>
          <div class="alert err"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
        <?php endif; ?>

        <form id="contactForm" method="post" action="contact.php" novalidate>
          <div class="two">
            <div class="field">
              <label for="name">Full Name *</label>
              <input type="text" id="name" name="name" value="<?= htmlspecialchars($old['name']) ?>" placeholder="Your name">
            </div>
            <div class="field">
              <label for="phone">Phone</label>
              <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($old['phone']) ?>" placeholder="+91 ...">
            </div>
          </div>
          <div class="field">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>" placeholder="you@company.com">
          </div>
          <div class="field">
            <label for="service">Service Required</label>
            <select id="service" name="service">
              <option value="">Select a service</option>
              <?php foreach ($services as $s): ?>
                <option value="<?= htmlspecialchars($s['title']) ?>" <?= $old['service'] === $s['title'] ? 'selected' : '' ?>><?= htmlspecialchars($s['title']) ?></option>
              <?php endforeach; ?>
              <option value="Other" <?= $old['service'] === 'Other' ? 'selected' : '' ?>>Other</option>
            </select>
          </div>
          <div class="field">
            <label for="message">Your Requirement *</label>
            <textarea id="message" name="message" placeholder="Headcount, shifts, location, start date..."><?= htmlspecialchars($old['message']) ?></textarea>
          </div>
          <div style="position:absolute;left:-9999px" aria-hidden="true">
            <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
          </div>
          <button type="submit" class="btn btn-primary">Send Enquiry</button>
        </form>
      </div>

      <div class="reveal d2">
        <div class="info-card">
          <h3>Contact Information</h3>
          <ul style="margin-top:1rem">
            <li><?= icon('pin') ?><span><?= htmlspecialchars($site['address']) ?></span></li>
            <li><?= icon('phone') ?><a href="tel:<?= preg_replace('/\s+/', '', $site['phone']) ?>"><?= htmlspecialchars($site['phone']) ?></a></li>
            <li><?= icon('mail') ?><a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a></li>
            <li><?= icon('clock') ?><span><?= htmlspecialchars($site['hours']) ?></span></li>
          </ul>
          <div class="contact-people">
            <?php foreach ($site['contacts'] as $contact): ?>
              <div class="contact-person">
                <strong><?= htmlspecialchars($contact['name']) ?></strong>
                <span><?= htmlspecialchars($contact['role']) ?></span>
                <a href="tel:<?= preg_replace('/\s+/', '', $contact['phone']) ?>">Cell: <?= htmlspecialchars($contact['phone']) ?></a>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="map-wrap">
          <iframe title="Office location map" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps?q=Hyderabad,Telangana&output=embed"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bg-paper">
  <div class="container">
    <div class="cta reveal">
      <div><h2>Urgent Manpower Requirement?</h2><p>Call our operations desk directly — we mobilise standby teams the same day.</p></div>
      <a href="tel:<?= preg_replace('/\s+/', '', $site['phone']) ?>" class="btn btn-primary">Call <?= htmlspecialchars($site['phone']) ?></a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>