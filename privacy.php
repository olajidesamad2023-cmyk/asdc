<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Privacy Policy | ' . SITE_NAME;
$currentPage = '';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= asset('index.php') ?>">Home</a><i class="fa-solid fa-chevron-right"></i>Privacy Policy</div>
    <h1>Privacy Policy</h1>
    <p>How we collect, use and protect your information.</p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:760px;">
    <p style="color:var(--ink);margin-bottom:18px;">This is placeholder privacy policy content. Replace this section with your own legally reviewed policy covering what data you collect through the contact form and newsletter signup, how it is stored, and how visitors can request its removal.</p>
    <p style="color:var(--ink);">Data collected through this site (contact form submissions and newsletter emails) is stored in the site's own database and is not sold or shared with third parties.</p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
