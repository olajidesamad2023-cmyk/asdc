document.addEventListener('DOMContentLoaded', function () {

  /* Navbar scroll state */
  const navbar = document.getElementById('navbar');
  const navCta = document.getElementById('navCta');
  const backTop = document.getElementById('backTop');
  window.addEventListener('scroll', function () {
    if (window.scrollY > 60) {
      navbar.classList.add('scrolled');
      if (navCta) navCta.style.display = 'inline-flex';
    } else {
      navbar.classList.remove('scrolled');
      if (navCta) navCta.style.display = 'none';
    }
    if (backTop) backTop.classList.toggle('show', window.scrollY > 500);
  });

  /* Mobile nav toggle */
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => navLinks.classList.toggle('open'));
    navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', () => navLinks.classList.remove('open')));
  }

  /* Back to top */
  if (backTop) backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* Animated counters */
  const counters = document.querySelectorAll('.cnt');
  if (counters.length) {
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const target = +el.getAttribute('data-count');
          let cur = 0;
          const step = Math.max(1, Math.ceil(target / 60));
          const timer = setInterval(() => {
            cur += step;
            if (cur >= target) { cur = target; clearInterval(timer); }
            el.textContent = cur;
          }, 25);
          counterObserver.unobserve(el);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(c => counterObserver.observe(c));
  }

  /* FAQ accordion */
  document.querySelectorAll('.faq-item').forEach(item => {
    const q = item.querySelector('.faq-q');
    if (!q) return;
    q.addEventListener('click', () => {
      const wasOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(fi => fi.classList.remove('open'));
      if (!wasOpen) item.classList.add('open');
    });
  });

  /* Testimonial slider */
  const slides = document.querySelectorAll('.testi-slide');
  const dots = document.querySelectorAll('.testi-dots button');
  if (slides.length && dots.length) {
    let curSlide = 0;
    function showSlide(i) {
      slides.forEach(s => s.classList.remove('active'));
      dots.forEach(d => d.classList.remove('active'));
      slides[i].classList.add('active');
      dots[i].classList.add('active');
      curSlide = i;
    }
    dots.forEach(d => d.addEventListener('click', () => showSlide(+d.getAttribute('data-i'))));
    setInterval(() => showSlide((curSlide + 1) % slides.length), 6000);
  }

  /* Portfolio filter (client-side, works on the portfolio page grid) */
  const filterBtns = document.querySelectorAll('.filter-btn');
  const pfCards = document.querySelectorAll('.pf-card');
  if (filterBtns.length && pfCards.length) {
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const filter = btn.getAttribute('data-filter');
        pfCards.forEach(card => {
          const show = filter === 'all' || card.getAttribute('data-category') === filter;
          card.style.display = show ? '' : 'none';
        });
      });
    });
  }

});
