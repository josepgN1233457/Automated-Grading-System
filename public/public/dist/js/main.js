/* ------------------------------------------------------------
   script.js — External JS
   Features:
   - Sticky header on scroll
   - Mobile menu toggle
   - Smooth anchor scrolling (offset for sticky header)
   - Counters animate on enter (IntersectionObserver)
   - Testimonial slider (autoplay, controls, pause on hover)
   - Newsletter email validation and message display
   ------------------------------------------------------------ */

document.addEventListener('DOMContentLoaded', function () {
  /* ---------- Sticky header ---------- */
  const header = document.getElementById('site-header');
  const hero = document.getElementById('home');
  const headerHeight = header.offsetHeight;

  function checkHeader() {
    if (window.scrollY > 80) header.classList.add('scrolled');
    else header.classList.remove('scrolled');
  }
  checkHeader();
  window.addEventListener('scroll', checkHeader);

  /* ---------- Mobile Menu Toggle ---------- */
  const menuToggle = document.getElementById('menu-toggle');
  const mainNav = document.getElementById('main-nav');

  menuToggle.addEventListener('click', function () {
    const expanded = menuToggle.getAttribute('aria-expanded') === 'true' || false;
    menuToggle.setAttribute('aria-expanded', !expanded);
    mainNav.classList.toggle('open');
  });

  /* Close nav on link click (mobile) */
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function () {
      mainNav.classList.remove('open');
      menuToggle.setAttribute('aria-expanded', false);
    });
  });

  /* ---------- Smooth scroll with offset ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href').slice(1);
      if (!targetId) return;
      const targetEl = document.getElementById(targetId);
      if (targetEl) {
        e.preventDefault();
        const rect = targetEl.getBoundingClientRect();
        const offset = window.scrollY + rect.top - (headerHeight + 10);
        window.scrollTo({ top: offset, behavior: 'smooth' });
      }
    });
  });

  /* ---------- Counters (IntersectionObserver) ---------- */
  const counters = document.querySelectorAll('.stat-value');

  const runCounter = (el) => {
    const target = +el.getAttribute('data-target');
    const duration = 1500; // ms
    const start = 0;
    const stepTime = Math.max(Math.floor(duration / target), 12);
    let current = start;
    const timer = setInterval(() => {
      current += Math.ceil(target / (duration / stepTime));
      if (current >= target) {
        el.textContent = target.toLocaleString();
        clearInterval(timer);
      } else {
        el.textContent = current.toLocaleString();
      }
    }, stepTime);
  };

  const counterObserver = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        runCounter(entry.target);
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.6 });

  counters.forEach(c => counterObserver.observe(c));

  /* ---------- Testimonial Slider ---------- */
  const slider = document.getElementById('testimonial-slider');
  const slides = Array.from(slider.children);
  let currentIndex = 0;

  // Set slider width / show single slide (via transform)
  function showSlide(index) {
    const offset = -index * slider.clientWidth;
    slider.style.transform = `translateX(${offset}px)`;
    currentIndex = index;
  }

  // Resize handling to keep transform correct
  window.addEventListener('resize', () => showSlide(currentIndex));

  // Autoplay
  let autoplay = true;
  let autoplayInterval = 4500;
  let autoplayTimer = setInterval(() => {
    if (!autoplay) return;
    const next = (currentIndex + 1) % slides.length;
    showSlide(next);
  }, autoplayInterval);

  // Controls
  const prevBtn = document.getElementById('prev-testimonial');
  const nextBtn = document.getElementById('next-testimonial');
  const pauseBtn = document.getElementById('pause-testimonial');

  prevBtn.addEventListener('click', () => {
    showSlide((currentIndex - 1 + slides.length) % slides.length);
  });

  nextBtn.addEventListener('click', () => {
    showSlide((currentIndex + 1) % slides.length);
  });

  pauseBtn.addEventListener('click', () => {
    autoplay = !autoplay;
    pauseBtn.textContent = autoplay ? '⏯' : '⏸';
  });

  slider.addEventListener('mouseenter', () => { autoplay = false; });
  slider.addEventListener('mouseleave', () => { autoplay = true; });

  // initialize
  showSlide(0);

  /* ---------- Newsletter validation ---------- */
  const newsletterForm = document.getElementById('newsletter-form');
  const emailInput = document.getElementById('email');
  const newsletterMsg = document.getElementById('newsletter-msg');

  function validateEmail(email) {
    // simple email regex
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
  }

  newsletterForm.addEventListener('submit', function (e) {
    e.preventDefault();
    const email = emailInput.value.trim();
    if (!validateEmail(email)) {
      newsletterMsg.style.color = '#d9534f';
      newsletterMsg.textContent = 'Please enter a valid email address.';
      emailInput.focus();
      return;
    }

    // fake subscribe (replace with real AJAX in production)
    newsletterMsg.style.color = '#0a7a4a';
    newsletterMsg.textContent = 'Thanks — you have been subscribed!';
    emailInput.value = '';
    setTimeout(() => newsletterMsg.textContent = '', 4000);
  });

  /* ---------- Optional: improve accessibility focus styles ---------- */
  document.addEventListener('keyup', (e) => {
    if (e.key === 'Tab') document.body.classList.add('show-focus');
  });
});

// ===== Review slider control =====
const slider = document.querySelector('.reviews-slider');
const prev = document.querySelector('.prev-btn');
const next = document.querySelector('.next-btn');

let scrollAmount = 0;
const scrollStep = 350;

next.addEventListener('click', () => {
  slider.scrollBy({ left: scrollStep, behavior: 'smooth' });
});
prev.addEventListener('click', () => {
  slider.scrollBy({ left: -scrollStep, behavior: 'smooth' });
});
