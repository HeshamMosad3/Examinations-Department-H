// لوحة المنسق: mobile side menu drawer, mobile user popover, accordion rows, filter auto-submit, coming-soon notices
import './coordinator-dashboard.css';

document.addEventListener('DOMContentLoaded', () => {
  // ---------- Mobile Drawer (Figma 4489:22589) ----------
  const drawer = document.getElementById('cd-drawer');
  const backdrop = document.getElementById('cd-drawer-backdrop');
  const openBtn = document.getElementById('cd-drawer-open');

  const setDrawerOpen = (open) => {
    if (!drawer || !backdrop || !openBtn) return;
    openBtn.setAttribute('aria-expanded', String(open));
    drawer.setAttribute('aria-hidden', String(!open));
    document.body.classList.toggle('is-drawer-open', open);

    if (open) {
      backdrop.hidden = false;
      requestAnimationFrame(() => {
        backdrop.classList.add('is-open');
        drawer.classList.add('is-open');
      });
    } else {
      backdrop.classList.remove('is-open');
      drawer.classList.remove('is-open');
      window.setTimeout(() => {
        if (!drawer.classList.contains('is-open')) {
          backdrop.hidden = true;
        }
      }, 240);
    }
  };

  openBtn?.addEventListener('click', () => {
    const isOpen = drawer?.classList.contains('is-open');
    setDrawerOpen(!isOpen);
  });

  backdrop?.addEventListener('click', () => setDrawerOpen(false));

  // ---------- Mobile User Popover ----------
  const userBtn = document.getElementById('cd-mobile-user-btn');
  const userPop = document.getElementById('cd-mobile-user-pop');

  const setUserPop = (open) => {
    if (!userBtn || !userPop) return;
    userBtn.setAttribute('aria-expanded', String(open));
    userPop.hidden = !open;
  };

  userBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    setUserPop(userPop?.hidden ?? false);
  });

  document.addEventListener('click', (e) => {
    if (userPop && !userPop.hidden && !userPop.contains(e.target) && e.target !== userBtn) {
      setUserPop(false);
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      setDrawerOpen(false);
      setUserPop(false);
    }
  });

  // ---------- Mobile Table Accordions ----------
  document.querySelectorAll('[data-accordion-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const row = btn.closest('[data-accordion-row]');
      const panel = row?.querySelector('[data-accordion-panel]');
      if (!row || !panel) return;

      const nextOpen = btn.getAttribute('aria-expanded') !== 'true';
      btn.setAttribute('aria-expanded', String(nextOpen));
      row.classList.toggle('is-open', nextOpen);
      panel.hidden = !nextOpen;
    });
  });

  // ---------- Status Filter Auto-Submit ----------
  document.querySelectorAll('[data-auto-submit] select').forEach((select) => {
    select.addEventListener('change', () => {
      select.closest('form')?.submit();
    });
  });

  // ---------- Upcoming Sections Toast ----------
  const toast = document.getElementById('cd-toast');
  let toastTimer = null;

  const showToast = (msg) => {
    if (!toast) return;
    toast.textContent = msg;
    toast.hidden = false;
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
      toast.hidden = true;
    }, 2800);
  };

  document.querySelectorAll('[data-coming-soon]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const label = link.getAttribute('data-coming-soon') || '';
      const href = link.getAttribute('href') || '';
      if (href.startsWith('#') || href.includes('#latest-courses')) {
        e.preventDefault();
        setDrawerOpen(false);
        showToast(`صفحة «${label}» قيد الإعداد وستُتاح قريبًا`);
      }
    });
  });
});
