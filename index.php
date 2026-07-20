<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = SITE_NAME . ' | ' . SITE_TAGLINE;
$pageDescription = 'AbdulSomod Digital Concepts helps businesses establish a strong digital presence through custom websites, mobile apps, branding, software and digital marketing.';
$currentPage = 'home';

$services = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 6")->fetchAll();
$portfolioItems = $pdo->query("SELECT * FROM portfolio WHERE is_featured = 1 ORDER BY sort_order ASC LIMIT 6")->fetchAll();
$testimonials = $pdo->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();
$posts = $pdo->query("SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY created_at DESC LIMIT 3")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero" id="home">
  <div class="container hero-grid">
    <div>
      <div class="hero-eyebrow"><i class="fa-solid fa-bolt"></i> Digital Agency for Growing Businesses</div>
      <h1>Build Powerful Digital <span>Experiences</span> That Grow Your Business</h1>
      <p class="lead"><?= e(SITE_NAME) ?> helps businesses establish a strong digital presence through custom websites, mobile applications, branding, software solutions, and digital marketing strategies designed for measurable results.</p>
      <div class="hero-cta">
        <a href="<?= asset('contact.php') ?>" class="btn btn-primary"><i class="fa-solid fa-calendar-check"></i> Request a Free Consultation</a>
        <a href="<?= asset('services.php') ?>" class="btn btn-outline">View Our Services</a>
      </div>
      <div class="hero-trust">
        <div><div class="num"><span class="cnt" data-count="230">0</span>+</div><div class="lbl">Projects Delivered</div></div>
        <div><div class="num"><span class="cnt" data-count="98">0</span>%</div><div class="lbl">Client Satisfaction</div></div>
        <div><div class="num"><span class="cnt" data-count="60">0</span>+</div><div class="lbl">Businesses Served</div></div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="browser-card">
        <div class="browser-bar"><span></span><span></span><span></span></div>
        <div class="browser-body">
          <div class="build-block b1"></div>
          <div class="build-block b2"></div>
          <div class="build-block b3"></div>
          <div class="build-block grid-row"><div class="cell"></div><div class="cell"></div><div class="cell"></div></div>
        </div>
      </div>
      <div class="float-card float-1"><div class="ic"><i class="fa-solid fa-chart-line"></i></div><div><div class="t">Growth Rate</div><div class="v">+142%</div></div></div>
      <div class="float-card float-2"><div class="ic"><i class="fa-solid fa-mobile-screen"></i></div><div><div class="t">Live App</div><div class="v">Deployed</div></div></div>
      <div class="float-card float-3"><div class="ic"><i class="fa-solid fa-shield-halved"></i></div><div><div class="t">Uptime</div><div class="v">99.9%</div></div></div>
    </div>
  </div>
</section>

<!-- STATS STRIP -->
<div class="stats-strip">
  <div class="container stats-grid">
    <div class="stat-item"><div class="num"><span class="cnt" data-count="230">0</span>+</div><div class="lbl">Projects Completed</div></div>
    <div class="stat-item"><div class="num"><span class="cnt" data-count="60">0</span>+</div><div class="lbl">Happy Clients</div></div>
    <div class="stat-item"><div class="num"><span class="cnt" data-count="9">0</span></div><div class="lbl">Years Combined Experience</div></div>
    <div class="stat-item"><div class="num"><span class="cnt" data-count="24">0</span>/7</div><div class="lbl">Support Availability</div></div>
  </div>
</div>

<!-- ABOUT SUMMARY -->
<section class="section" id="about">
  <div class="container">
    <div class="about-grid">
      <div>
        <div class="about-card-main">
          <h3>Who We Are</h3>
          <p><?= e(SITE_NAME) ?> is a full-service digital agency built for businesses that refuse to blend in. We combine strategy, design and engineering to turn ideas into digital products that customers trust.</p>
        </div>
      </div>
      <div>
        <div class="eyebrow"><i class="fa-solid fa-building-columns"></i> About Us</div>
        <h2 style="font-size:clamp(26px,3.6vw,36px);margin-bottom:16px;">What We Do, and Why Clients Trust Us</h2>
        <p style="font-size:16px;">We design and build websites, mobile apps, business software and brand identities — then back them with marketing and support that keeps them performing.</p>
        <a href="<?= asset('about.php') ?>" class="btn btn-ghost btn-sm" style="margin-top:22px;">Learn More About Us <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES -->
<section class="section" id="services" style="background:var(--panel);">
  <div class="container">
    <div class="section-head center">
      <div class="eyebrow" style="margin-left:auto;margin-right:auto;"><i class="fa-solid fa-layer-group"></i> What We Offer</div>
      <h2>End-to-End Digital Services Under One Roof</h2>
      <p>From your first line of code to your next marketing campaign, we cover the full digital journey.</p>
    </div>
    <div class="services-grid">
      <?php foreach ($services as $s): ?>
      <div class="service-card">
        <div class="ic"><i class="<?= e($s['icon']) ?>"></i></div>
        <h3><?= e($s['title']) ?></h3>
        <p><?= e($s['short_desc']) ?></p>
        <ul><?php foreach (array_slice(tags_to_array($s['tags']), 0, 4) as $tag): ?><li><?= e($tag) ?></li><?php endforeach; ?></ul>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;">
      <a href="<?= asset('services.php') ?>" class="btn btn-ghost">View All Services <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- PORTFOLIO PREVIEW -->
<section class="section" id="portfolio">
  <div class="container">
    <div class="section-head center">
      <div class="eyebrow" style="margin-left:auto;margin-right:auto;"><i class="fa-solid fa-briefcase"></i> Our Work</div>
      <h2>Recent Projects &amp; Case Studies</h2>
      <p>A selection of the work behind our clients' growth.</p>
    </div>
    <div class="portfolio-grid">
      <?php foreach ($portfolioItems as $p): ?>
      <div class="pf-card">
        <div class="pf-thumb" style="background:var(--royal-blue);"><span><?= e($p['category']) ?></span><i class="fa-solid fa-diagram-project"></i></div>
        <div class="pf-body">
          <h4><?= e($p['title']) ?></h4>
          <p><?= e($p['short_desc']) ?></p>
          <a class="more" href="<?= asset('portfolio-details.php?slug=' . urlencode($p['slug'])) ?>">View Case Study <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;">
      <a href="<?= asset('portfolio.php') ?>" class="btn btn-ghost">View Full Portfolio <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="section" style="background:var(--panel);">
  <div class="container">
    <div class="section-head center">
      <div class="eyebrow" style="margin-left:auto;margin-right:auto;"><i class="fa-solid fa-star"></i> Why Choose Us</div>
      <h2>Reasons Businesses Choose <?= e(SITE_NAME) ?></h2>
    </div>
    <div class="why-grid">
      <div class="why-card"><i class="fa-solid fa-user-tie"></i><h4>Experienced Professionals</h4></div>
      <div class="why-card"><i class="fa-solid fa-tags"></i><h4>Affordable Pricing</h4></div>
      <div class="why-card"><i class="fa-solid fa-gauge-high"></i><h4>Fast Delivery</h4></div>
      <div class="why-card"><i class="fa-solid fa-microchip"></i><h4>Latest Technologies</h4></div>
      <div class="why-card"><i class="fa-solid fa-life-ring"></i><h4>Reliable Support</h4></div>
      <div class="why-card"><i class="fa-solid fa-lock"></i><h4>Secure Solutions</h4></div>
      <div class="why-card"><i class="fa-solid fa-face-smile"></i><h4>Customer Satisfaction</h4></div>
      <div class="why-card"><i class="fa-solid fa-lightbulb"></i><h4>Creative Designs</h4></div>
      <div class="why-card"><i class="fa-solid fa-cubes-stacked"></i><h4>Scalable Systems</h4></div>
      <div class="why-card"><i class="fa-solid fa-chart-simple"></i><h4>Results-Driven Approach</h4></div>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section class="section" id="process">
  <div class="container">
    <div class="section-head center">
      <div class="eyebrow" style="margin-left:auto;margin-right:auto;"><i class="fa-solid fa-route"></i> How We Work</div>
      <h2>Our 7-Step Delivery Process</h2>
      <p>A clear, ordered path from first conversation to ongoing support.</p>
    </div>
    <div class="process-track">
      <div class="process-line"></div>
      <div class="process-grid">
        <div class="process-step"><div class="process-num">1</div><h4>Consultation</h4><p>Understand your goals</p></div>
        <div class="process-step"><div class="process-num">2</div><h4>Planning</h4><p>Map the roadmap</p></div>
        <div class="process-step"><div class="process-num">3</div><h4>Design</h4><p>Craft the experience</p></div>
        <div class="process-step"><div class="process-num">4</div><h4>Development</h4><p>Build it right</p></div>
        <div class="process-step"><div class="process-num">5</div><h4>Testing</h4><p>Verify every detail</p></div>
        <div class="process-step"><div class="process-num">6</div><h4>Deployment</h4><p>Launch with confidence</p></div>
        <div class="process-step"><div class="process-num">7</div><h4>Support</h4><p>Stay reliable, always</p></div>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<?php if ($testimonials): ?>
<section class="section" id="testimonials" style="background:var(--panel);">
  <div class="container">
    <div class="section-head center">
      <div class="eyebrow" style="margin-left:auto;margin-right:auto;"><i class="fa-solid fa-comment-dots"></i> Testimonials</div>
      <h2>What Our Clients Say</h2>
    </div>
    <div class="testi-wrap">
      <?php foreach ($testimonials as $i => $t): ?>
      <div class="testi-slide <?= $i === 0 ? 'active' : '' ?>">
        <i class="fa-solid fa-quote-left quote"></i>
        <p class="msg"><?= e($t['message']) ?></p>
        <div class="testi-person">
          <div class="avatar"><?= e(strtoupper(substr($t['client_name'],0,1) . (strpos($t['client_name'],' ') ? substr($t['client_name'], strpos($t['client_name'],' ')+1,1) : ''))) ?></div>
          <div><div class="name"><?= e($t['client_name']) ?></div><div class="role"><?= e($t['client_role']) ?></div></div>
        </div>
      </div>
      <?php endforeach; ?>
      <div class="testi-dots">
        <?php foreach ($testimonials as $i => $t): ?>
          <button class="<?= $i===0?'active':'' ?>" data-i="<?= $i ?>"></button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- BLOG PREVIEW -->
<?php if ($posts): ?>
<section class="section" id="blog">
  <div class="container">
    <div class="section-head center">
      <div class="eyebrow" style="margin-left:auto;margin-right:auto;"><i class="fa-solid fa-newspaper"></i> From the Blog</div>
      <h2>Insights on Digital Growth</h2>
    </div>
    <div class="blog-grid">
      <?php foreach ($posts as $post): ?>
      <div class="blog-card">
        <div class="blog-thumb"><i class="fa-solid fa-file-lines"></i></div>
        <div class="blog-body">
          <div class="blog-date"><?= e(format_date($post['created_at'])) ?></div>
          <h4><?= e($post['title']) ?></h4>
          <p><?= e($post['excerpt']) ?></p>
          <a class="more" href="<?= asset('blog-single.php?slug=' . urlencode($post['slug'])) ?>">Read Article <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="section" style="padding-top:0;">
  <div class="container">
    <div class="cta-band">
      <h2>Ready to Grow Your Business Online?</h2>
      <p>Let's build your next digital solution together — from strategy to launch and beyond.</p>
      <div class="hero-cta">
        <a href="<?= asset('contact.php') ?>" class="btn btn-primary"><i class="fa-solid fa-rocket"></i> Start Your Digital Transformation</a>
        <a href="https://wa.me/<?= e(SITE_WHATSAPP) ?>" target="_blank" class="btn btn-outline"><i class="fa-brands fa-whatsapp"></i> Talk to Our Experts</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
