<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Contact Us | ' . SITE_NAME;
$pageDescription = 'Reach AbdulSomod Digital Concepts by phone, email, WhatsApp or the contact form to request a free consultation or a custom quote.';
$currentPage = 'contact';

$success = false;
$errors = [];
$old = ['full_name' => '', 'email' => '', 'phone' => '', 'company' => '', 'service' => '', 'budget' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['full_name'] = trim($_POST['full_name'] ?? '');
    $old['email']     = trim($_POST['email'] ?? '');
    $old['phone']     = trim($_POST['phone'] ?? '');
    $old['company']   = trim($_POST['company'] ?? '');
    $old['service']   = trim($_POST['service'] ?? '');
    $old['budget']    = trim($_POST['budget'] ?? '');
    $old['message']   = trim($_POST['message'] ?? '');
    $requestType      = in_array($_POST['request_type'] ?? '', ['message', 'quote', 'consultation']) ? $_POST['request_type'] : 'message';

    if ($old['full_name'] === '') $errors[] = 'Please enter your full name.';
    if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($old['message'] === '') $errors[] = 'Please tell us a little about your project.';

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO leads (full_name, email, phone, company, service_interested, budget, message, request_type) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $old['full_name'], $old['email'], $old['phone'], $old['company'],
            $old['service'], $old['budget'], $old['message'], $requestType,
        ]);
        $success = true;
        $old = array_fill_keys(array_keys($old), '');
    }
}

$services = $pdo->query("SELECT title FROM services WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?= asset('index.php') ?>">Home</a><i class="fa-solid fa-chevron-right"></i>Contact</div>
    <h1>Let's Build Your Next Digital Solution</h1>
    <p>Tell us about your project and we'll get back to you within one business day.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-wrap">
      <div class="contact-grid">
        <div class="contact-info">
          <div class="eyebrow" style="background:rgba(255,255,255,.1);color:#BFD8F5;">Get In Touch</div>
          <h2>We'd Love to Hear About Your Project</h2>
          <p>Reach us however is easiest for you — we respond quickly on every channel.</p>
          <div class="contact-line"><div class="ic"><i class="fa-solid fa-phone"></i></div><div><b>Call Us</b><span><?= e(SITE_PHONE) ?></span></div></div>
          <div class="contact-line"><div class="ic"><i class="fa-brands fa-whatsapp"></i></div><div><b>WhatsApp</b><a href="https://wa.me/+<?= e(SITE_WHATSAPP) ?>" target="_blank" style="color:#9FB6D8;"><span>Chat with us instantly</span></a></div></div>
          <div class="contact-line"><div class="ic"><i class="fa-solid fa-envelope"></i></div><div><b>Email</b><span><?= e(SITE_EMAIL) ?></span></div></div>
          <div class="contact-line"><div class="ic"><i class="fa-solid fa-location-dot"></i></div><div><b>Office</b><span><?= e(SITE_ADDRESS) ?></span></div></div>
          <div class="hours-box">
            <div><span>Mon – Fri</span><span>8:00 AM – 6:00 PM</span></div>
            <div><span>Saturday</span><span>9:00 AM – 3:00 PM</span></div>
            <div><span>Sunday</span><span>Closed</span></div>
          </div>
          <div class="map-placeholder"><i class="fa-solid fa-map-location-dot"></i> Google Maps placeholder — add your embed code here</div>
        </div>
        <div class="form-card">
          <?php if ($success): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Thank you! Your message has been received. We'll be in touch within one business day.</div>
          <?php endif; ?>
          <?php if ($errors): ?>
            <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e(implode(' ', $errors)) ?></div>
          <?php endif; ?>
          <form method="post" action="<?= asset('contact.php') ?>">
            <div class="form-row">
              <div class="field"><label>Full Name</label><input type="text" name="full_name" required value="<?= e($old['full_name']) ?>" placeholder="John Doe"></div>
              <div class="field"><label>Email Address</label><input type="email" name="email" required value="<?= e($old['email']) ?>" placeholder="john@company.com"></div>
            </div>
            <div class="form-row">
              <div class="field"><label>Phone Number</label><input type="tel" name="phone" value="<?= e($old['phone']) ?>" placeholder="+234 800 000 0000"></div>
              <div class="field"><label>Company / Organization</label><input type="text" name="company" value="<?= e($old['company']) ?>" placeholder="Optional"></div>
            </div>
            <div class="form-row">
              <div class="field">
                <label>Service Interested In</label>
                <select name="service"> n
                  <option value="">Select a service</option>
                  <?php foreach ($services as $s): ?>
                    <option value="<?= e($s['title']) ?>" <?= $old['service'] === $s['title'] ? 'selected' : '' ?>><?= e($s['title']) ?></option>
                  <?php endforeach; ?>
                  <option value="Other" <?= $old['service'] === 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
              </div>
              <div class="field">
                <label>Estimated Budget</label>
                <select name="budget">
                  <option value="Under $500">Under $500</option>
                  <option value="$500 - $2,000">$500 – $2,000</option>
                  <option value="$2,000 - $5,000">$2,000 – $5,000</option>
                  <option value="$5,000+">$5,000+</option>
                  <option value="Not Sure Yet">Not Sure Yet</option>
                </select>
              </div>
            </div>
            <div class="field"><label>Project Details</label><textarea name="message" required placeholder="Tell us about your project..."><?= e($old['message']) ?></textarea></div>
            <div class="form-actions">
              <button type="submit" name="request_type" value="message" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
              <button type="submit" name="request_type" value="quote" class="btn btn-ghost"><i class="fa-solid fa-file-invoice-dollar"></i> Request Quote</button>
              <button type="submit" name="request_type" value="consultation" class="btn btn-ghost"><i class="fa-solid fa-calendar-days"></i> Schedule Consultation</button>
            </div>
            <p class="form-note">By submitting, you agree to be contacted about your enquiry. We never share your details with third parties.</p>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
