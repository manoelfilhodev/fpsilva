const menuToggle = document.querySelector('[data-menu-toggle]');
if (menuToggle) {
  menuToggle.addEventListener('click', () => {
    const open = document.body.classList.toggle('menu-open');
    menuToggle.setAttribute('aria-expanded', String(open));
  });
}

const heroSlider = document.querySelector('[data-hero-slider]');
if (heroSlider) {
  const slides = Array.from(heroSlider.querySelectorAll('.hero-slide'));
  const dots = Array.from(heroSlider.querySelectorAll('[data-hero-dot]'));
  const prev = heroSlider.querySelector('[data-hero-prev]');
  const next = heroSlider.querySelector('[data-hero-next]');
  let current = 0;

  const showSlide = (index) => {
    current = (index + slides.length) % slides.length;
    slides.forEach((slide, slideIndex) => slide.classList.toggle('active', slideIndex === current));
    dots.forEach((dot, dotIndex) => dot.classList.toggle('active', dotIndex === current));
  };

  dots.forEach((dot) => {
    dot.addEventListener('click', () => showSlide(Number(dot.dataset.heroDot)));
  });

  if (prev) {
    prev.addEventListener('click', () => showSlide(current - 1));
  }

  if (next) {
    next.addEventListener('click', () => showSlide(current + 1));
  }

  if (slides.length > 1) {
    setInterval(() => showSlide(current + 1), 6500);
  }
}
