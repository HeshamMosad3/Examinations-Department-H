// Testimonials slider (home page, Figma 4195:15505 desktop / 4195:14211 mobile).
// Phones/tablets: one centred card, the side cards smaller; one dot per card.
// Desktop: 3 cards in view, the arrows move one card at a time; one dot per position.
// All positions use offsetLeft/scrollLeft (the element's own CSS pixels), so they stay right while the section is
// scaled with CSS zoom inside the home column.
export function initTestimonialsSlider() {
  function run() {
    const slider = document.getElementById('testimonials-slider');
    if (!slider) return;

    const cards = Array.from(slider.querySelectorAll('.testimonial-card'));
    const dotsContainer = document.getElementById('testi-dots');
    const btnNext = document.getElementById('testi-next');
    const btnPrev = document.getElementById('testi-prev');
    if (cards.length === 0) return;

    const DESKTOP_VIEW = 3;
    const SIDE_SCALE = 198 / 224;   // Figma mobile: side cards 198px wide next to the 224px centre card
    const mobileStart = Math.min(cards.length - 1, parseInt(slider.dataset.mobileStart || '1', 10) || 0);

    const isDesktop = () => window.innerWidth >= 1024;
    const positions = () => (isDesktop() ? Math.max(1, cards.length - DESKTOP_VIEW + 1) : cards.length);

    let activeIndex = 0;
    let isDragging = false;
    let isTouching = false;
    let startX = 0;
    let startScroll = 0;

    // ---- geometry (RTL: scrollLeft is 0 at the start/right and negative towards the left) ----
    const cardCenter = (card) => card.offsetLeft + card.offsetWidth / 2;
    const viewCenter = () => slider.scrollLeft + slider.clientWidth / 2;

    function renderDots() {
      if (!dotsContainer) return;
      dotsContainer.innerHTML = '';
      for (let i = 0; i < positions(); i++) {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'testi-dot';
        dot.setAttribute('role', 'tab');
        dot.setAttribute('aria-label', `الانتقال إلى الرأي ${i + 1}`);
        dot.addEventListener('click', () => goTo(i));
        dotsContainer.appendChild(dot);
      }
    }

    function updateActiveState(index) {
      activeIndex = index;
      if (dotsContainer) {
        Array.from(dotsContainer.children).forEach((dot, i) => {
          dot.classList.toggle('is-active', i === index);
          dot.setAttribute('aria-selected', i === index ? 'true' : 'false');
        });
      }
      if (btnPrev) btnPrev.disabled = index <= 0;
      if (btnNext) btnNext.disabled = index >= positions() - 1;
    }

    function adjustSliderPadding() {
      if (isDesktop()) {
        slider.style.paddingLeft = '';
        slider.style.paddingRight = '';
        cards.forEach((card) => { card.style.width = ''; });
        return;
      }
      // Figma mobile: the centre card is 224 of the 264px column (85%), so the side cards peek in at both edges
      const width = Math.round(Math.min(slider.clientWidth * 0.85, 420));
      cards.forEach((card) => { card.style.width = `${width}px`; });
      const pad = (slider.clientWidth - width) / 2;
      slider.style.paddingLeft = `${pad}px`;
      slider.style.paddingRight = `${pad}px`;
    }

    function goTo(index, smooth = true) {
      index = Math.max(0, Math.min(positions() - 1, index));
      const card = cards[index];
      let left;
      if (isDesktop()) {
        // align the card's right edge with the slider's right edge
        left = card.offsetLeft + card.offsetWidth - slider.clientWidth;
      } else {
        left = cardCenter(card) - slider.clientWidth / 2;
      }
      // 'instant', not 'auto': the slider has scroll-behavior: smooth, which 'auto' would follow
      slider.scrollTo({ left, behavior: smooth ? 'smooth' : 'instant' });
      updateActiveState(index);
      updateCardTransforms();
    }

    function updateCardTransforms() {
      if (isDesktop()) {
        cards.forEach((card) => { card.style.transform = ''; card.style.zIndex = ''; card.style.transition = ''; });
        return;
      }
      const center = viewCenter();
      let closest = 0;
      let minDist = Infinity;
      cards.forEach((card, i) => {
        const dist = Math.abs(cardCenter(card) - center);
        if (dist < minDist) { minDist = dist; closest = i; }
        const ratio = Math.min(dist / (card.offsetWidth || 300), 1);
        const scale = 1 - Math.sin((ratio * Math.PI) / 2) * (1 - SIDE_SCALE);
        card.style.transform = `scale(${scale})`;
        // shrink towards the centre card, so the side cards keep peeking in at the edges (Figma)
        card.style.transformOrigin = cardCenter(card) < center ? 'right center' : 'left center';
        card.style.zIndex = dist < card.offsetWidth / 2 ? '10' : '1';
        card.style.transition = (isTouching || isDragging) ? 'none' : 'transform 0.25s cubic-bezier(0.25, 1, 0.5, 1)';
      });
      updateActiveState(closest);
    }

    function syncDesktopIndex() {
      // nearest position to the current scroll (a swipe on a touch laptop, for example)
      let best = 0;
      let bestDiff = Infinity;
      for (let i = 0; i < positions(); i++) {
        const left = cards[i].offsetLeft + cards[i].offsetWidth - slider.clientWidth;
        const diff = Math.abs(left - slider.scrollLeft);
        if (diff < bestDiff) { bestDiff = diff; best = i; }
      }
      updateActiveState(best);
    }

    let ticking = false;
    slider.addEventListener('scroll', () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => {
        ticking = false;
        if (isDesktop()) syncDesktopIndex(); else updateCardTransforms();
      });
    }, { passive: true });

    slider.addEventListener('touchstart', () => { isTouching = true; }, { passive: true });
    slider.addEventListener('touchend', () => { isTouching = false; setTimeout(updateCardTransforms, 120); }, { passive: true });

    // mouse drag on phones/tablets layouts (desktop browsers resized small)
    slider.addEventListener('mousedown', (e) => {
      if (isDesktop()) return;
      isDragging = true;
      startX = e.pageX;
      startScroll = slider.scrollLeft;
      slider.classList.remove('scroll-smooth', 'snap-x');
    });
    window.addEventListener('mouseup', () => {
      if (!isDragging) return;
      isDragging = false;
      slider.classList.add('scroll-smooth', 'snap-x');
      goTo(activeIndex);
    });
    slider.addEventListener('mousemove', (e) => {
      if (!isDragging) return;
      e.preventDefault();
      slider.scrollLeft = startScroll - (e.pageX - startX) * 1.2;
    });

    cards.forEach((card, i) => {
      card.addEventListener('click', () => {
        if (!isDesktop() && i !== activeIndex) goTo(i);
      });
    });

    if (btnNext) btnNext.addEventListener('click', () => goTo(activeIndex + 1));
    if (btnPrev) btnPrev.addEventListener('click', () => goTo(activeIndex - 1));

    let lastDesktop = null;
    const init = () => {
      const desktop = isDesktop();
      adjustSliderPadding();
      if (desktop !== lastDesktop) {
        renderDots();
        lastDesktop = desktop;
        goTo(desktop ? 0 : mobileStart, false);
      } else {
        goTo(activeIndex, false);
      }
    };

    init();
    window.addEventListener('resize', init);
    // the column zoom is applied after the first layout; re-centre once it has settled
    setTimeout(() => { adjustSliderPadding(); goTo(activeIndex, false); }, 150);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', run);
  } else {
    run();
  }
}
