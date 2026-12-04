<?php
require_once __DIR__ . '/config.php';
$current = basename($_SERVER['PHP_SELF']);
$pageTitle = isset($pageTitle) ? $pageTitle : $site['name'];
$pageDesc  = isset($pageDesc) ? $pageDesc : $site['tagline'];
$nav = [
  'index.php'    => 'Home',
  'about.php'    => 'About',
  'company.php'  => 'Our Company',
  'services.php' => 'Services',
  'contact.php'  => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0a1020">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="<?= htmlspecialchars($site['short']) ?>">
<link rel="manifest" href="manifest.webmanifest">
<link rel="icon" type="image/png" sizes="512x512" href="assets/images/favicon.png?v=2">
<link rel="apple-touch-icon" sizes="512x512" href="assets/images/favicon.png?v=2">
<title><?= htmlspecialchars($pageTitle) ?></title>
<meta name="description" content="<?= htmlspecialchars($pageDesc) ?>">
<meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
<meta property="og:description" content="<?= htmlspecialchars($pageDesc) ?>">
<meta property="og:type" content="website">
<meta name="twitter:card" content="summary_large_image">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/preloader.php'; ?>

<div class="scroll-progress" id="scrollProgress"></div>

<header class="site-header" id="siteHeader">
  <div class="topbar">
    <div class="container topbar-in">
      <span><?= icon('phone') ?><?= htmlspecialchars($site['phone']) ?></span>
      <span><?= icon('mail') ?><?= htmlspecialchars($site['email']) ?></span>
      <span class="hide-sm"><?= icon('clock') ?><?= htmlspecialchars($site['hours']) ?></span>
    </div>
  </div>
  <div class="container nav-in">
    <a class="brand" href="index.php">
      <span class="brand-mark"><img src="assets/images/header_footer_logo.png" alt="<?= htmlspecialchars($site['name']) ?> logo"></span>
    </a>
    <nav class="nav" id="mainNav">
      <?php foreach ($nav as $file => $label): ?>
        <a href="<?= $file ?>" class="<?= $current === $file ? 'active' : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
      <a href="contact.php" class="btn btn-primary nav-cta">Get a Quote</a>
    </nav>
    <button class="burger" id="burger" type="button" aria-label="Open menu" aria-controls="mainNav" aria-expanded="false"><span></span><span></span><span></span></button>
  </div>
</header>
<main>
