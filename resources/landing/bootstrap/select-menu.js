// The website's own dropdown list for <select class="cd-select"> / <select class="ini-select">, the same in every browser.
// The <select> stays on the page (value, validation, reset, disabled); a button over it opens the list instead of the browser's.
import './select-menu.css';

const SELECTS = '.cd-select, .ini-select';
let open = null; // { btn, select, menu, active }
let serial = 0;

// options with data-flag (nationalities) show the flag in the list and in the closed field
function flagImage(option) {
  const img = document.createElement('img');
  img.className = 'sel-flag';
  img.alt = '';
  img.src = option.dataset.flag;
  return img;
}

function choices(select) { return [...select.options].filter((o) => !o.hidden && !o.disabled); }

function describe(btn, select) {
  const label = select.closest('.ini-field, .cd-field')?.querySelector('label')?.textContent.trim() || '';
  const option = select.selectedOptions[0];
  btn.replaceChildren(...(option?.dataset.flag ? [flagImage(option)] : []));
  select.classList.toggle('has-flag', !!option?.dataset.flag);
  btn.setAttribute('aria-label', label + ': ' + (option?.textContent.trim() || ''));
  for (const name of ['aria-describedby', 'aria-invalid']) {
    const value = select.getAttribute(name);
    if (value) btn.setAttribute(name, value); else btn.removeAttribute(name);
  }
}

function place() {
  const box = open.select.getBoundingClientRect();
  const below = window.innerHeight - box.bottom - 12;
  const above = box.top - 12;
  const wanted = Math.min(280, open.menu.scrollHeight + 2);
  const up = below < wanted && above > below;
  const height = Math.min(wanted, up ? above : below);
  Object.assign(open.menu.style, {
    left: box.left + 'px', width: box.width + 'px', maxHeight: height + 'px',
    top: (up ? box.top - height - 4 : box.bottom + 4) + 'px',
  });
}

function activate(index) {
  const items = [...open.menu.children];
  if (!items.length) return;
  open.active = Math.max(0, Math.min(items.length - 1, index));
  items.forEach((li, i) => li.classList.toggle('is-active', i === open.active));
  items[open.active].scrollIntoView({ block: 'nearest' });
  open.btn.setAttribute('aria-activedescendant', items[open.active].id);
}

function close() {
  if (!open) return;
  open.btn.setAttribute('aria-expanded', 'false');
  open.btn.removeAttribute('aria-controls');
  open.btn.removeAttribute('aria-activedescendant');
  open.menu.remove();
  open = null;
}

function choose(index) {
  const { btn, select } = open;
  const option = choices(select)[index];
  close();
  if (option && !option.selected) {
    select.value = option.value;
    select.dispatchEvent(new Event('input', { bubbles: true }));
    select.dispatchEvent(new Event('change', { bubbles: true }));
  }
  describe(btn, select);
}

function show(btn, select) {
  close();
  if (select.disabled) return;
  const menu = document.createElement('ul');
  menu.className = 'sel-menu';
  menu.id = 'sel-menu-' + (++serial);
  menu.setAttribute('role', 'listbox');
  const options = choices(select);
  options.forEach((option, i) => {
    const li = document.createElement('li');
    li.id = menu.id + '-' + i;
    li.setAttribute('role', 'option');
    li.setAttribute('aria-selected', String(option.selected));
    if (option.dataset.flag) li.append(flagImage(option));
    li.append(option.textContent.trim());
    li.addEventListener('click', () => choose(i));
    li.addEventListener('pointermove', (e) => { if (e.pointerType === 'mouse' && open && open.active !== i) activate(i); });
    menu.append(li);
  });
  menu.addEventListener('mousedown', (e) => e.preventDefault()); // the focus stays on the button
  document.body.append(menu); // outside the dialog and the scrolling table, so nothing cuts it
  open = { btn, select, menu, active: 0 };
  btn.setAttribute('aria-expanded', 'true');
  btn.setAttribute('aria-controls', menu.id);
  place();
  activate(options.findIndex((o) => o.selected));
}

let typed = '';
let typedTimer;
function typeTo(letter) {
  clearTimeout(typedTimer);
  typed += letter;
  typedTimer = setTimeout(() => { typed = ''; }, 700);
  const found = choices(open.select).findIndex((o) => o.textContent.trim().toLowerCase().startsWith(typed.toLowerCase()));
  if (found >= 0) activate(found);
}

function onKey(e, btn, select) {
  const letter = e.key.length === 1 && e.key !== ' ' && !e.ctrlKey && !e.metaKey && !e.altKey;
  if (!open) {
    if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(e.key) || letter) {
      e.preventDefault();
      show(btn, select);
      if (letter && open) typeTo(e.key);
    }
    return;
  }
  if (e.key === 'Tab') { close(); return; }
  if (e.key === 'ArrowDown') activate(open.active + 1);
  else if (e.key === 'ArrowUp') activate(open.active - 1);
  else if (e.key === 'Home') activate(0);
  else if (e.key === 'End') activate(Infinity);
  else if (e.key === 'Enter' || e.key === ' ') choose(open.active);
  else if (e.key === 'Escape') { e.stopPropagation(); close(); } // only the list closes, not the dialog around it
  else if (letter) typeTo(e.key);
  else return;
  e.preventDefault();
}

export function enhanceSelects(root) {
  root.querySelectorAll(SELECTS).forEach((select) => {
    if (select.parentElement.classList.contains('sel')) return;
    const wrap = document.createElement('div');
    wrap.className = 'sel';
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'sel-btn';
    btn.setAttribute('role', 'combobox');
    btn.setAttribute('aria-haspopup', 'listbox');
    btn.setAttribute('aria-expanded', 'false');
    select.before(wrap);
    wrap.append(select, btn);
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');

    btn.addEventListener('click', () => { if (open?.btn === btn) close(); else show(btn, select); });
    btn.addEventListener('keydown', (e) => onKey(e, btn, select));
    btn.addEventListener('focus', () => describe(btn, select));
    select.addEventListener('change', () => describe(btn, select));
    btn.addEventListener('blur', () => { if (open?.btn === btn) close(); });
    // a click on the label, or a form that moves to its first error, focuses the <select>
    select.addEventListener('focus', () => btn.focus({ preventScroll: true }));
    const sync = () => { btn.disabled = select.disabled; describe(btn, select); };
    new MutationObserver(sync).observe(select, { attributeFilter: ['disabled', 'aria-invalid', 'aria-describedby'] });
    sync();
  });
}

document.addEventListener('pointerdown', (e) => { if (open && !open.menu.contains(e.target) && !open.btn.contains(e.target)) close(); });
document.addEventListener('scroll', (e) => { if (open && e.target !== open.menu) close(); }, true);
window.addEventListener('resize', () => { if (open) place(); });

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => enhanceSelects(document));
else enhanceSelects(document);
