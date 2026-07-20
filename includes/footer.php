<footer>
  <div class="container">
    <div class="footer-grid">
      <div>
        <a href="<?= asset('index.php') ?>" class="logo" style="margin-bottom:16px;"><span class="logo-mark">AS</span> AbdulSomod Digital Concepts</a>
        <p>Innovative digital solutions for modern businesses — websites, apps, software, branding and marketing that grow real companies.</p>
        <div class="social-row">
          <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#"><i class="fa-brands fa-instagram"></i></a>
          <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
        </div>
      </div>
      <div>
        <h4>Quick Links</h4>
        <ul class="footer-links">
          <li><a href="<?= asset('about.php') ?>">About Us</a></li>
          <li><a href="<?= asset('services.php') ?>">Services</a></li>
          <li><a href="<?= asset('portfolio.php') ?>">Portfolio</a></li>
          <li><a href="<?= asset('faq.php') ?>">FAQs</a></li>
          <li><a href="<?= asset('contact.php') ?>">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4>Services</h4>
        <ul class="footer-links">
          <li><a href="<?= asset('services.php') ?>">Website Development</a></li>
          <li><a href="<?= asset('services.php') ?>">Mobile Apps</a></li>
          <li><a href="<?= asset('services.php') ?>">Branding</a></li>
          <li><a href="<?= asset('services.php') ?>">Digital Marketing</a></li>
          <li><a href="<?= asset('services.php') ?>">SEO</a></li>
        </ul>
      </div>
      <div>
        <h4>Newsletter</h4>
        <p>Get digital growth tips in your inbox, monthly.</p>
        <form action="<?= asset('subscribe.php') ?>" method="post">
          <div class="newsletter-row">
            <input type="email" name="email" placeholder="Your email" required>
            <button type="submit"><i class="fa-solid fa-arrow-right"></i></button>
          </div>
        </form>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> AbdulSomod Digital Concepts. All rights reserved.</span>
      <span><a href="<?= asset('privacy.php') ?>">Privacy Policy</a><a href="<?= asset('terms.php') ?>">Terms of Service</a></span>
    </div>
  </div>
</footer>

<a href="https://wa.me/+2349133670742" target="_blank" class="whatsapp-float" aria-label="Chat on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
<button class="back-top" id="backTop" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>

<script src="<?= asset('assets/js/main.js') ?>"></script>
</body>
</html>
