<?php
// Expects (optionally) these variables set by the including page:
// $pageTitle, $pageDescription, $currentPage (used to highlight the active nav link)
if (!isset($pageTitle)) $pageTitle = SITE_NAME . ' | ' . SITE_TAGLINE;
if (!isset($pageDescription)) $pageDescription = 'AbdulSomod Digital Concepts builds websites, apps, software and brands designed for measurable business growth.';
if (!isset($currentPage)) $currentPage = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDescription) ?>">
<meta property="og:type" content="website">
<meta name="twitter:card" content="summary_large_image">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>

<nav id="navbar" class="<?= $currentPage !== 'home' ? 'solid' : '' ?>">
  <div class="container nav-inner">
    <a href="<?= asset('index.php') ?>" class="logo"><span class="logo-mark">AS</span> AbdulSomod Digital Concepts</a>
    <div class="nav-links" id="navLinks">
      <a href="<?= asset('index.php') ?>" class="<?= $currentPage==='home'?'active':'' ?>">Home</a>
      <a href="<?= asset('about.php') ?>" class="<?= $currentPage==='about'?'active':'' ?>">About</a>
      <a href="<?= asset('services.php') ?>" class="<?= $currentPage==='services'?'active':'' ?>">Services</a>
      <a href="<?= asset('portfolio.php') ?>" class="<?= $currentPage==='portfolio'?'active':'' ?>">Portfolio</a>
      <a href="<?= asset('blog.php') ?>" class="<?= $currentPage==='blog'?'active':'' ?>">Blog</a>
      <a href="<?= asset('faq.php') ?>" class="<?= $currentPage==='faq'?'active':'' ?>">FAQ</a>
      <a href="<?= asset('contact.php') ?>" class="<?= $currentPage==='contact'?'active':'' ?>">Contact</a>
    </div>
    <div class="nav-right">
      <a href="<?= asset('contact.php') ?>" class="btn btn-primary btn-sm" style="display:none" id="navCta">Get a Quote</a>
      <button class="nav-toggle" id="navToggle" aria-label="Open menu"><i class="fa-solid fa-bars"></i></button>
    </div>
  </div>
</nav>
