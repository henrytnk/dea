import.meta.glob(['../images/**', '../fonts/**']);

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

// Product gallery thumbnails
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
  const slides = gallery.querySelectorAll('[data-gallery-slide]');
  const thumbs = gallery.querySelectorAll('[data-gallery-thumb]');
  thumbs.forEach((thumb) => thumb.addEventListener('click', () => {
    const i = Number(thumb.dataset.galleryThumb);
    slides.forEach((s, n) => s.classList.toggle('hidden', n !== i));
    thumbs.forEach((t, n) => {
      t.setAttribute('aria-selected', String(n === i));
      t.classList.toggle('ring-2', n === i);
      t.classList.toggle('ring-ink', n === i);
      t.classList.toggle('opacity-70', n !== i);
    });
  }));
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
