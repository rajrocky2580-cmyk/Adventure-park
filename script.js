// Scroll-triggered fade-in for sections
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if(entry.isIntersecting){
      entry.target.classList.add('show');
      if(entry.target.classList.contains('testimonial-card')){
        entry.target.classList.add('show');
      }
    }
  });
}, { threshold: 0.15 });

document.querySelectorAll('section, .testimonial-card').forEach(el => observer.observe(el));

// Smooth scroll for nav links
const navLinks = document.querySelectorAll('nav a[href^="#"]');
navLinks.forEach(link => {
  link.addEventListener('click', function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if(target) {
      window.scrollTo({
        top: target.offsetTop - 80,
        behavior: 'smooth'
      });
    }
  });
});

// Set slow motion for background video
const bgVideo = document.getElementById('bgVideo');
if (bgVideo) {
  bgVideo.playbackRate = 0.5;
}

// Staggered grid animation for attractions, testimonials, gallery
function staggerIn(selector, delayStart = 0) {
  const items = document.querySelectorAll(selector);
  items.forEach((item, i) => {
    setTimeout(() => {
      item.style.opacity = 1;
      item.style.transform = 'translateY(0)';
    }, delayStart + i * 180);
  });
}
window.addEventListener('DOMContentLoaded', () => {
  staggerIn('.attractions-grid .attraction-card', 800);
  staggerIn('.testimonials-grid .testimonial-card', 1200);
  staggerIn('.gallery-grid img', 1600);
});

// Footer fade-in on scroll
const footer = document.querySelector('footer');
if (footer) {
  const footerObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        footer.classList.add('show');
      }
    });
  }, { threshold: 0.2 });
  footerObs.observe(footer);
}

// Floating shapes background
function createFloatingShape() {
  const shape = document.createElement('div');
  shape.className = 'floating-shape';
  const size = Math.random() * 60 + 40;
  shape.style.width = `${size}px`;
  shape.style.height = `${size}px`;
  shape.style.left = `${Math.random() * 100}vw`;
  shape.style.top = `${Math.random() * 100}vh`;
  shape.style.background = `radial-gradient(circle at 30% 30%, #8f94fb 60%, #4e54c8 100%)`;
  shape.style.animationDuration = `${10 + Math.random() * 8}s`;
  document.body.appendChild(shape);
  setTimeout(() => shape.remove(), 20000);
}
for (let i = 0; i < 8; i++) {
  setTimeout(createFloatingShape, i * 1200);
}
setInterval(createFloatingShape, 6000);

// Blog and Contact section fade-in on scroll
const blogSection = document.querySelector('.blog');
const contactSection = document.querySelector('.contact');
const blogImages = document.querySelectorAll('.blog-images img');

function sectionFadeIn(section) {
  if (!section) return;
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        section.classList.add('show');
      }
    });
  }, { threshold: 0.15 });
  obs.observe(section);
}
sectionFadeIn(blogSection);
sectionFadeIn(contactSection);

// Blog images staggered fade-in
if (blogImages.length) {
  const blogImgObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        blogImages.forEach((img, i) => {
          setTimeout(() => img.classList.add('show'), i * 200);
        });
        blogImgObs.disconnect();
      }
    });
  }, { threshold: 0.2 });
  blogImgObs.observe(blogImages[0]);
}

// Fade in featured activities and cards on scroll
const featuredSection = document.querySelector('.featured-activities');
const activityCards = document.querySelectorAll('.activity-card');
if (featuredSection) {
  const featObs = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        featuredSection.classList.add('show');
        activityCards.forEach((card, i) => {
          setTimeout(() => card.classList.add('show'), i * 200);
        });
        featObs.disconnect();
      }
    });
  }, { threshold: 0.2 });
  featObs.observe(featuredSection);
}

// Book Now page form animation and logic
const bookNowForm = document.getElementById('bookNowForm');
const formSuccess = document.getElementById('formSuccess');
if (bookNowForm && formSuccess) {
  // Animate form in
  setTimeout(() => bookNowForm.classList.add('show'), 200);
  // Animate fields on focus
  bookNowForm.querySelectorAll('input').forEach(input => {
    input.addEventListener('focus', () => {
      input.style.boxShadow = '0 0 0 3px #4e54c888';
    });
    input.addEventListener('blur', () => {
      input.style.boxShadow = '';
    });
  });
  // On submit, show success animation
  bookNowForm.onsubmit = function(e) {
    e.preventDefault();
    formSuccess.classList.add('show');
    bookNowForm.querySelectorAll('input, button').forEach(el => el.style.visibility = 'hidden');
    setTimeout(() => {
      formSuccess.classList.remove('show');
      bookNowForm.querySelectorAll('input').forEach(el => { el.value = ''; el.style.visibility = 'visible'; });
      bookNowForm.querySelector('button').style.visibility = 'visible';
    }, 2500);
  };
}

// Attraction Video Modal Logic
const attractionData = [
  { title: 'Zipline', video: 'videos/zipline.mp4' },
  { title: 'Wave Pool', video: 'videos/wavepool.mp4' },
  { title: 'Roller Coaster', video: 'videos/rollercoaster.mp4' },
  { title: 'Chairoplane', video: 'videos/chairoplane.mp4' },
  // Add more rides here as needed
];

const attractionCards = document.querySelectorAll('.attraction-card');
const modal = document.getElementById('attractionVideoModal');
const modalVideo = document.getElementById('attractionVideo');
const modalTitle = document.getElementById('attractionTitle');
const closeModalBtn = document.getElementById('closeAttractionModal');
const prevBtn = document.getElementById('prevAttraction');
const nextBtn = document.getElementById('nextAttraction');
const dotsContainer = document.getElementById('attractionDots');
let currentAttraction = 0;

// Optional: Background music for luxury effect
let bgMusic = null;
if (!bgMusic) {
  bgMusic = document.createElement('audio');
  bgMusic.src = 'videos/luxury-bg-music.mp3'; // Place your music file here
  bgMusic.loop = true;
  bgMusic.volume = 0.3;
  document.body.appendChild(bgMusic);
}

function renderAttractionDots() {
  if (!dotsContainer) return;
  dotsContainer.innerHTML = '';
  attractionData.forEach((_, idx) => {
    const dot = document.createElement('div');
    dot.className = 'attraction-modal-dot' + (idx === currentAttraction ? ' active' : '');
    dot.addEventListener('click', () => openAttractionModal(idx));
    dotsContainer.appendChild(dot);
  });
}

function openAttractionModal(idx) {
  currentAttraction = idx;
  const data = attractionData[idx];
  modalVideo.src = data.video;
  modalVideo.playbackRate = 0.5;
  modalTitle.textContent = data.title;
  modal.classList.add('show');
  modalVideo.play();
  renderAttractionDots();
  // Fade in
  modalVideo.style.opacity = 0;
  setTimeout(() => { modalVideo.style.transition = 'opacity 0.5s'; modalVideo.style.opacity = 1; }, 10);
  // Play background music
  if (bgMusic) bgMusic.play();
}

modalVideo.addEventListener('ended', () => {
  showNextAttraction();
});

// Keyboard navigation for left/right arrows
if (modal) {
  document.addEventListener('keydown', (e) => {
    if (modal.classList.contains('show')) {
      if (e.key === 'ArrowLeft') showPrevAttraction();
      if (e.key === 'ArrowRight') showNextAttraction();
    }
  });
}

function closeAttractionModal() {
  modal.classList.remove('show');
  modalVideo.pause();
  modalVideo.src = '';
  if (dotsContainer) dotsContainer.innerHTML = '';
  // Fade out
  modalVideo.style.opacity = 0;
  // Pause background music
  if (bgMusic) bgMusic.pause();
}

function showPrevAttraction() {
  currentAttraction = (currentAttraction - 1 + attractionData.length) % attractionData.length;
  openAttractionModal(currentAttraction);
}

function showNextAttraction() {
  currentAttraction = (currentAttraction + 1) % attractionData.length;
  openAttractionModal(currentAttraction);
}

if (attractionCards.length && modal && modalVideo) {
  attractionCards.forEach((card, idx) => {
    card.style.cursor = 'pointer';
    card.addEventListener('click', () => openAttractionModal(idx));
  });
  closeModalBtn.addEventListener('click', closeAttractionModal);
  prevBtn.addEventListener('click', showPrevAttraction);
  nextBtn.addEventListener('click', showNextAttraction);
  // Close modal on overlay click
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeAttractionModal();
  });
  // ESC key closes modal
  document.addEventListener('keydown', (e) => {
    if (modal.classList.contains('show') && e.key === 'Escape') closeAttractionModal();
  });
}

// HERO DOTS & CAROUSEL FUNCTIONALITY
const heroDots = Array.from(document.querySelectorAll('.luxury-dot'));
const heroCarousel = document.getElementById('heroCarousel');
const heroSlides = heroCarousel ? Array.from(heroCarousel.querySelectorAll('.hero-slide')) : [];
let currentHeroSlide = 0;
function showHeroSlide(idx) {
  if (!heroSlides.length) return;
  heroSlides.forEach((slide, i) => {
    slide.style.display = i === idx ? 'flex' : 'none';
    slide.setAttribute('aria-hidden', i === idx ? 'false' : 'true');
  });
  heroDots.forEach((dot, i) => {
    dot.classList.toggle('active', i === idx);
    dot.setAttribute('aria-selected', i === idx ? 'true' : 'false');
    dot.tabIndex = 0;
  });
  currentHeroSlide = idx;
}
if (heroDots.length && heroSlides.length) {
  heroDots.forEach((dot, i) => {
    dot.addEventListener('click', () => showHeroSlide(i));
    dot.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') { showHeroSlide(i); }
      if (e.key === 'ArrowLeft') showHeroSlide((i-1+heroSlides.length)%heroSlides.length);
      if (e.key === 'ArrowRight') showHeroSlide((i+1)%heroSlides.length);
    });
  });
  showHeroSlide(0);
}

// DISCOVER ATTRACTIONS BUTTON FUNCTIONALITY
const discoverBtn = document.getElementById('discoverAttractionsBtn');
const attractionsSection = document.getElementById('attractions');
if (discoverBtn && attractionsSection) {
  discoverBtn.addEventListener('click', () => {
    attractionsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
}

// MENU ICON & NAV DRAWER FUNCTIONALITY
const menuIcon = document.querySelector('.luxury-menu-icon');
const navDrawer = document.getElementById('luxuryNavDrawer');
const closeNavDrawerBtn = document.getElementById('closeNavDrawer');
function openNavDrawer() {
  navDrawer.setAttribute('aria-hidden', 'false');
  navDrawer.style.display = 'flex';
  closeNavDrawerBtn.focus();
  document.body.style.overflow = 'hidden';
}
function closeNavDrawer() {
  navDrawer.setAttribute('aria-hidden', 'true');
  navDrawer.style.display = '';
  menuIcon.focus();
  document.body.style.overflow = '';
}
if (menuIcon && navDrawer && closeNavDrawerBtn) {
  menuIcon.addEventListener('click', openNavDrawer);
  menuIcon.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') openNavDrawer(); });
  closeNavDrawerBtn.addEventListener('click', closeNavDrawer);
  closeNavDrawerBtn.addEventListener('keydown', e => { if (e.key === 'Escape') closeNavDrawer(); });
  navDrawer.addEventListener('keydown', e => { if (e.key === 'Escape') closeNavDrawer(); });
  navDrawer.addEventListener('click', e => { if (e.target === navDrawer) closeNavDrawer(); });
} 