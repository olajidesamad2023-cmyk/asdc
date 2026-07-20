<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Terms of Service | ' . SITE_NAME;
$currentPage = '';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= asset('index.php') ?>">Home</a><i class="fa-solid fa-chevron-right"></i>Terms of Service</div>
    <h1>Terms of Service</h1>
    <p>The terms that apply when you engage AbdulSomod Digital Concepts for a project.</p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:760px;">
    <p style="color:var(--ink);">This is placeholder terms-of-service content. Replace this section with your own reviewed terms covering project scope, payment terms, revisions, intellectual property ownership and cancellation policy.</p>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
