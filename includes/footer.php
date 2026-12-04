</main>

<footer class="site-footer">
  <div class="container footer-grid">
    <div class="reveal">
      <a class="brand footer-brand" href="index.php">
        <span class="brand-mark"><img src="assets/images/header_footer_logo.png" alt="<?= htmlspecialchars($site['name']) ?> logo"></span>
      </a>
      <p class="muted"><?= htmlspecialchars($site['tagline']) ?> We supply verified, trained and supervised manpower across facility, security and event operations.</p>
    </div>
    <div class="reveal">
      <h4>Quick Links</h4>
      <ul class="flist">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="company.php">Our Company</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>
    <div class="reveal">
      <h4>Our Services</h4>
      <ul class="flist">
        <?php foreach (array_slice($services, 0, 6) as $s): ?>
          <li><a href="services.php"><?= htmlspecialchars($s['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="reveal">
      <h4>Reach Us</h4>
      <ul class="flist contact-list">
        <li><?= icon('pin') ?><span><?= htmlspecialchars($site['address']) ?></span></li>
        <li><?= icon('phone') ?><a href="tel:<?= preg_replace('/\s+/', '', $site['phone']) ?>"><?= htmlspecialchars($site['phone']) ?></a></li>
        <li><?= icon('mail') ?><a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a></li>
        <li><?= icon('clock') ?><span><?= htmlspecialchars($site['hours']) ?></span></li>
      </ul>
    </div>
  </div>
  <div class="container footer-bottom">
    <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($site['name']) ?>. All rights reserved.</p>
    <p>Designed for facility, security &amp; staffing excellence.</p>
  </div>
</footer>

<a class="fab-call" href="tel:<?= preg_replace('/\s+/', '', $site['phone']) ?>" aria-label="Call now"><?= icon('phone') ?><span>Call Now</span></a>

<a href="#" class="to-top" id="toTop" aria-label="Back to top">↑</a>

<!-- Mobile app-style bottom tab bar -->
<nav class="tabbar" id="tabBar" aria-label="Mobile navigation">
  <a href="index.php" class="<?= $current === 'index.php' ? 'active' : '' ?>"><?= icon('layers') ?><span>Home</span></a>
  <a href="about.php" class="<?= $current === 'about.php' ? 'active' : '' ?>"><?= icon('user') ?><span>About</span></a>
  <a href="company.php" class="<?= $current === 'company.php' ? 'active' : '' ?>"><?= icon('briefcase') ?><span>Company</span></a>
  <a href="services.php" class="<?= $current === 'services.php' ? 'active' : '' ?>"><?= icon('shield') ?><span>Services</span></a>
  <a href="contact.php" class="<?= $current === 'contact.php' ? 'active' : '' ?>"><?= icon('mail') ?><span>Contact</span></a>
</nav>

<script src="assets/js/main.js"></script>
</body>
</html>
