<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'FAQs | ' . SITE_NAME;
$pageDescription = 'Answers to common questions about working with AbdulSomod Digital Concepts.';
$currentPage = 'faq';

$faqs = [
    ['q' => 'What services does ' . SITE_NAME . ' offer?', 'a' => 'We offer website development, web and mobile app development, UI/UX design, graphic design, branding, software development, database design, digital marketing, SEO, content creation, IT consulting and technical support.'],
    ['q' => 'How long does it take to build a website?', 'a' => 'A standard business website typically takes 2–4 weeks, while more complex web applications or e-commerce stores can take 6–10 weeks depending on scope.'],
    ['q' => 'Do you work with small businesses and startups?', 'a' => 'Yes. We work with organizations of every size — from individual entrepreneurs and startups to schools, NGOs, churches and large companies.'],
    ['q' => 'What is the cost of a website?', 'a' => 'Pricing depends on features, complexity and timeline. Share your requirements through our contact form and we will send a custom quote.'],
    ['q' => 'Do you offer mobile app development?', 'a' => 'Yes, we build native Android and iOS apps as well as hybrid applications for businesses that need a mobile presence.'],
    ['q' => 'Can you redesign our existing website?', 'a' => 'Absolutely. We regularly modernize outdated websites, improving design, speed, SEO and mobile responsiveness.'],
    ['q' => 'Will my website be mobile-friendly?', 'a' => 'Every project we deliver is fully responsive and tested across phones, tablets and desktops before launch.'],
    ['q' => 'Do you provide ongoing support after launch?', 'a' => 'Yes. We offer maintenance packages covering updates, bug fixes, security monitoring and technical support.'],
    ['q' => 'Can you help with branding and logo design?', 'a' => 'Yes, our branding service covers logo design, brand strategy, visual identity and complete brand guidelines.'],
    ['q' => 'Do you handle SEO and digital marketing?', 'a' => 'We provide on-page and technical SEO, keyword optimization, social media marketing and lead-generation campaigns.'],
    ['q' => 'How do I request a quote?', 'a' => 'Fill out the contact form and select "Request Quote", or reach us directly via WhatsApp, phone or email.'],
    ['q' => 'What technologies do you use?', 'a' => 'Our stack includes HTML5, CSS3, JavaScript, Tailwind CSS or Bootstrap, PHP and MySQL, chosen based on each project\'s needs.'],
    ['q' => 'Can you build a custom management system for my business?', 'a' => 'Yes, we design custom business systems including inventory, booking, school management and healthcare systems.'],
    ['q' => 'Do you sign a contract before starting a project?', 'a' => 'Yes, every project begins with a clear agreement outlining scope, timeline, pricing and deliverables.'],
    ['q' => 'How can I contact ' . SITE_NAME . '?', 'a' => 'You can reach us via WhatsApp, phone, email or the contact form on this page — whichever is most convenient for you.'],
];

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= asset('index.php') ?>">Home</a><i class="fa-solid fa-chevron-right"></i>FAQ</div>
    <h1>Frequently Asked Questions</h1>
    <p>Answers to the questions we hear most from clients before starting a project.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="faq-list">
      <?php foreach ($faqs as $f): ?>
      <div class="faq-item">
        <button class="faq-q"><?= e($f['q']) ?><i class="fa-solid fa-plus"></i></button>
        <div class="faq-a"><p><?= e($f['a']) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:50px;">
      <p style="margin-bottom:20px;">Still have a question?</p>
      <a href="<?= asset('contact.php') ?>" class="btn btn-primary">Talk to Our Experts <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
