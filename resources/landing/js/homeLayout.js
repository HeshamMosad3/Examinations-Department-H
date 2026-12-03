// Home page: below desktop the sections column is narrower than the screen (the free-courses panel sits
// beside it). Each section keeps the layout it has at full width and is scaled to fit with CSS zoom:
// zoom = column width ÷ (viewport width − 32px), the width the sections are laid out at without the panel.
// Phones (< 640px): Figma 4195:12995 draws the sections natively in the 264px column (hero title 16px where the
// full-width layout has 19px), so they are laid out at MOBILE_W = 264 × 19 / 16 ≈ 312px and scaled to the column.
const MOBILE_W = 312;
export function initHomeLayout() {
  const col = document.querySelector('[data-home-col]');
  if (!col) return;
  const desktop = window.matchMedia('(min-width: 1024px)');
  const layout = col.parentElement;

  const update = () => {
    if (desktop.matches) {
      layout.style.removeProperty('--home-col-zoom');
      return;
    }
    const styles = getComputedStyle(layout);
    const panel = parseFloat(styles.getPropertyValue('--fc-w')) || 96;
    const gap = parseFloat(styles.columnGap) || 0;
    const full = layout.clientWidth;               // viewport − 32px
    const column = full - panel - gap;
    const zoom = Math.min(1, column / (window.innerWidth < 640 ? MOBILE_W : full));
    layout.style.setProperty('--home-col-zoom', zoom.toFixed(4));   // inherited by .home-col and .home-rest
  };

  update();
  new ResizeObserver(update).observe(layout);
}

// "دورتنا المجانية" panel: sticky, and when it is taller than the screen it travels with the page —
// scrolling down it moves up until its bottom is in view, scrolling up it moves down until its top is.
export function initFreeCoursesPanel() {
  const panel = document.getElementById('free-courses');
  if (!panel) return;
  const layout = panel.closest('.home-layout');
  const MARGIN = 16;
  let stickTop = 0;   // --fc-top: below the sticky header
  let height = 0;
  let top = null;
  let lastY = window.scrollY;

  const position = () => {
    const y = window.scrollY;
    const minTop = window.innerHeight - height - MARGIN;
    if (minTop >= stickTop) {
      top = stickTop;                                  // fits on screen: plain sticky
    } else {
      if (top === null) top = stickTop;
      top = Math.min(stickTop, Math.max(minTop, top - (y - lastY)));
    }
    lastY = y;
    panel.style.top = `${top}px`;
  };
  const measure = () => {
    stickTop = parseFloat(getComputedStyle(layout).getPropertyValue('--fc-top')) || 0;
    height = panel.offsetHeight;
    position();
  };

  measure();
  window.addEventListener('scroll', position, { passive: true });
  window.addEventListener('resize', measure);
  new ResizeObserver(measure).observe(panel);
}
