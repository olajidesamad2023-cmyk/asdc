<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About Us | ' . SITE_NAME;
$pageDescription = 'Learn who AbdulSomod Digital Concepts is, our mission, vision, and why businesses trust us with their digital growth.';
$currentPage = 'about';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= asset('index.php') ?>">Home</a><i class="fa-solid fa-chevron-right"></i>About</div>
    <h1>About AbdulSomod Digital Concepts</h1>
    <p>The story, mission and values behind the team building your next digital solution.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="about-grid">
      <div>
        <div class="about-card-main">
          <h3>Who We Are</h3>
          <p><?= e(SITE_NAME) ?> is a full-service digital agency built for businesses that refuse to blend in. We combine strategy, design and engineering to turn ideas into digital products that customers trust and competitors notice. Our team has worked with schools, NGOs, churches, startups and established companies — each with a different problem, and each solved with the same care.</p>
          <div class="mission-vision">
            <div class="mv-card"><i class="fa-solid fa-bullseye"></i><h4>Our Mission</h4><p>To equip businesses of every size with reliable, well-engineered digital tools that drive real growth.</p></div>
            <div class="mv-card"><i class="fa-solid fa-eye"></i><h4>Our Vision</h4><p>To become the most trusted digital partner for organizations across Africa and beyond.</p></div>
          </div>
        </div>
      </div>
      <div>
        <div class="eyebrow"><i class="fa-solid fa-building-columns"></i> Our Story</div>
        <h2 style="font-size:clamp(26px,3.6vw,36px);margin-bottom:16px;">What We Do, and Why Clients Trust Us</h2>
        <p style="font-size:16px;">We design and build websites, mobile apps, business software and brand identities — then back them with marketing and support that keeps them performing. Every engagement starts with your goals, not a template, and every deliverable is built to last well past launch day.</p>
        <div class="value-pill"><div class="ic"><i class="fa-solid fa-medal"></i></div><div><h4>Proven Expertise</h4><p>A multidisciplinary team of designers, developers and strategists who ship production-grade work.</p></div></div>
        <div class="value-pill"><div class="ic"><i class="fa-solid fa-handshake"></i></div><div><h4>Transparent Partnership</h4><p>Clear timelines, honest pricing and direct access to the people building your project.</p></div></div>
        <div class="value-pill"><div class="ic"><i class="fa-solid fa-gears"></i></div><div><h4>Built to Last</h4><p>Scalable architecture and clean code so your digital investment grows with your business.</p></div></div>
      </div>
    </div>
  </div>
</section>

<section class="section" style="background:var(--panel);padding-top:0;">
  <div class="container">
    <div class="section-head center">
      <div class="eyebrow" style="margin-left:auto;margin-right:auto;"><i class="fa-solid fa-heart"></i> Core Values</div>
      <h2>What Guides Every Project We Take On</h2>
    </div>
    <div class="why-grid">
      <div class="why-card"><i class="fa-solid fa-scale-balanced"></i><h4>Integrity</h4></div>
      <div class="why-card"><i class="fa-solid fa-magnifying-glass"></i><h4>Attention to Detail</h4></div>
      <div class="why-card"><i class="fa-solid fa-people-group"></i><h4>Collaboration</h4></div>
      <div class="why-card"><i class="fa-solid fa-arrow-trend-up"></i><h4>Continuous Improvement</h4></div>
      <div class="why-card"><i class="fa-solid fa-shield-heart"></i><h4>Client-First Thinking</h4></div>
    </div>
  </div>
</section>

<section class="section" style="padding-top:0;">
  <div class="container">
    <div class="cta-band">
      <h2>Let's Build Your Next Digital Solution</h2>
      <p>Tell us where your business is headed — we'll help you get there faster.</p>
      <div class="hero-cta">
        <a href="<?= asset('contact.php') ?>" class="btn btn-primary"><i class="fa-solid fa-calendar-check"></i> Book a Free Consultation Today</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
