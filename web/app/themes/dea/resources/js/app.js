import.meta.glob(['../images/**', '../fonts/**']);
import montagem from './montagem';
import liveSearch from './live-search';

document.querySelectorAll('[data-montagem]').forEach((el) => montagem(el));
document.querySelectorAll('form[role="search"]').forEach((form, n) => liveSearch(form, n));

// Mobile drawer
const drawer = document.querySelector('[data-drawer]');
const openBtn = document.querySelector('[data-drawer-open]');
const setDrawer = (open) => {
  if (!drawer) return;
  drawer.classList.toggle('hidden', !open);
  document.documentElement.classList.toggle('overflow-hidden', open);
  openBtn?.setAttribute('aria-expanded', String(open));
  if (open) drawer.querySelector('[data-drawer-close]:not(div)')?.focus();
  else openBtn?.focus();
};
openBtn?.addEventListener('click', () => setDrawer(true));
drawer?.querySelectorAll('[data-drawer-close]').forEach((el) => el.addEventListener('click', () => setDrawer(false)));
document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && drawer && !drawer.classList.contains('hidden')) setDrawer(false); });

// Product gallery: thumbnails, arrows, counter
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
  const slides = [...gallery.querySelectorAll('[data-gallery-slide]')];
  const thumbs = [...gallery.querySelectorAll('[data-gallery-thumb]')];
  const current = gallery.querySelector('[data-gallery-current]');
  let index = 0;
  const show = (i) => {
    index = (i + slides.length) % slides.length;
    slides.forEach((s, n) => { s.classList.toggle('hidden', n !== index); s.classList.toggle('block', n === index); });
    thumbs.forEach((t, n) => t.setAttribute('aria-selected', String(n === index)));
    thumbs[index]?.scrollIntoView({ block: 'nearest', inline: 'nearest' });
    if (current) current.textContent = String(index + 1);
  };
  thumbs.forEach((t) => t.addEventListener('click', () => show(Number(t.dataset.galleryThumb))));
  gallery.querySelector('[data-gallery-prev]')?.addEventListener('click', () => show(index - 1));
  gallery.querySelector('[data-gallery-next]')?.addEventListener('click', () => show(index + 1));
});

// Product options as buttons (keeps the real select in sync for WooCommerce)
const buy = document.querySelector('.dea-buy');
if (buy) {
  const $ = window.jQuery;
  buy.querySelectorAll('table.variations select').forEach((select) => {
    const label = buy.querySelector(`label[for="${select.id}"]`);
    const chosen = document.createElement('span');
    chosen.className = 'dea-chosen';
    label?.append(chosen);
    const group = document.createElement('div');
    group.className = 'dea-swatches';
    group.setAttribute('role', 'group');
    group.setAttribute('aria-label', label?.textContent.trim() || 'Opções');
    select.classList.add('dea-hidden');
    select.setAttribute('tabindex', '-1');
    select.after(group);

    const render = () => {
      group.replaceChildren(...[...select.options].filter((o) => o.value).map((o) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'dea-swatch';
        b.textContent = o.textContent;
        b.disabled = o.disabled;
        b.setAttribute('aria-pressed', String(select.value === o.value));
        b.addEventListener('click', () => {
          select.value = select.value === o.value ? '' : o.value;
          $ ? $(select).trigger('change') : select.dispatchEvent(new Event('change', { bubbles: true }));
        });
        return b;
      }));
      chosen.textContent = select.value ? select.selectedOptions[0]?.textContent : '';
    };
    render();
    select.addEventListener('change', render);
    if ($) $(select).closest('form').on('woocommerce_update_variation_values reset_data found_variation', () => setTimeout(render));
  });

  // Hint under a disabled button
  const button = buy.querySelector('.single_add_to_cart_button');
  if (button && buy.querySelector('table.variations')) {
    const hint = document.createElement('p');
    hint.className = 'dea-hint';
    hint.textContent = 'Escolha as opções acima para adicionar ao orçamento.';
    button.closest('.woocommerce-variation-add-to-cart')?.after(hint);
    const sync = () => { hint.hidden = !button.classList.contains('disabled'); };
    new MutationObserver(sync).observe(button, { attributes: true, attributeFilter: ['class'] });
    sync();
  }

  // Quantity stepper
  buy.querySelectorAll('.quantity').forEach((q) => {
    const input = q.querySelector('input.qty');
    if (!input || input.type === 'hidden') return;
    const make = (dir, text) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'dea-qty-btn';
      b.setAttribute('aria-label', dir > 0 ? 'Aumentar quantidade' : 'Diminuir quantidade');
      b.innerHTML = `<svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">${text}</svg>`;
      b.addEventListener('click', () => {
        const min = Number(input.min) || 1;
        const max = Number(input.max) || Infinity;
        input.value = String(Math.min(max, Math.max(min, (Number(input.value) || min) + dir)));
        input.dispatchEvent(new Event('change', { bubbles: true }));
      });
      return b;
    };
    q.prepend(make(-1, '<path d="M5 12h14"/>'));
    q.append(make(1, '<path d="M12 5v14M5 12h14"/>'));
  });

  // Mobile buy bar shows once the buy box scrolls out of view
  const bar = document.querySelector('[data-buybar]');
  if (bar && 'IntersectionObserver' in window) {
    new IntersectionObserver(([e]) => {
      const show = !e.isIntersecting && e.boundingClientRect.top < 0;
      bar.classList.toggle('translate-y-full', !show);
      document.documentElement.classList.toggle('has-buybar', show);
    }).observe(buy);
    // Bar button scrolls back to the buy box (works even when the URL already has #comprar)
    bar.querySelector('a[href="#comprar"]')?.addEventListener('click', (e) => {
      e.preventDefault();
      buy.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
    });
  }
}

// Simple scroll carousels
document.querySelectorAll('[data-carousel]').forEach((c) => {
  const track = c.querySelector('[data-carousel-track]');
  if (!track) return;
  const step = () => (track.firstElementChild?.getBoundingClientRect().width || 300) + 20;
  c.querySelector('[data-carousel-prev]')?.addEventListener('click', () => track.scrollBy({ left: -step() }));
  c.querySelector('[data-carousel-next]')?.addEventListener('click', () => track.scrollBy({ left: step() }));
});

// Gentle reveal on scroll
const items = document.querySelectorAll('.reveal');
if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const io = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
  }), { rootMargin: '0px 0px -8% 0px' });
  items.forEach((el) => io.observe(el));
} else {
  items.forEach((el) => el.classList.add('is-in'));
}
