// Live search: shows matching categories and products under a search field as you type.
const endpoint = '/wp-json/dea/v1/search';

const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);

// Wrap the typed text in <mark>, ignoring accents and case.
const fold = (s) => s.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
const highlight = (text, q) => {
  const at = fold(text).indexOf(fold(q));
  if (at < 0 || !q) return esc(text);
  return `${esc(text.slice(0, at))}<mark class="bg-transparent font-semibold text-ink">${esc(text.slice(at, at + q.length))}</mark>${esc(text.slice(at + q.length))}`;
};

export default function liveSearch(form, n) {
  const input = form.querySelector('input[name="s"]');
  if (!input) return;

  const id = `dea-live-${n}`;
  const box = document.createElement('div');
  box.id = id;
  box.setAttribute('role', 'listbox');
  box.className = 'dea-live hidden';
  form.append(box);

  input.setAttribute('role', 'combobox');
  input.setAttribute('aria-autocomplete', 'list');
  input.setAttribute('aria-controls', id);
  input.setAttribute('aria-expanded', 'false');
  input.setAttribute('autocomplete', 'off');

  let timer;
  let controller;
  let active = -1;
  const cache = new Map();

  const options = () => [...box.querySelectorAll('[role="option"]')];
  const open = (yes) => {
    box.classList.toggle('hidden', !yes);
    input.setAttribute('aria-expanded', String(yes));
    if (!yes) { active = -1; input.removeAttribute('aria-activedescendant'); }
  };
  const setActive = (i) => {
    const list = options();
    if (!list.length) return;
    active = (i + list.length) % list.length;
    list.forEach((o, k) => o.setAttribute('aria-selected', String(k === active)));
    input.setAttribute('aria-activedescendant', list[active].id);
    list[active].scrollIntoView({ block: 'nearest' });
  };

  const render = (q, data) => {
    const cats = data.categories.map((c, i) => `
      <a role="option" id="${id}-c${i}" href="${esc(c.url)}" class="dea-live-cat">
        <span>${highlight(c.title, q)}</span><span class="text-xs text-muted">${c.count} ${c.count === 1 ? 'produto' : 'produtos'}</span>
      </a>`).join('');
    const prods = data.products.map((p, i) => `
      <a role="option" id="${id}-p${i}" href="${esc(p.url)}" class="dea-live-item">
        <img src="${esc(p.image)}" alt="" width="56" height="56" class="size-14 shrink-0 rounded-xl bg-sand object-contain ring-1 ring-line">
        <span class="min-w-0 flex-1">
          ${p.category ? `<span class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">${esc(p.category)}</span>` : ''}
          <span class="block truncate font-serif text-base text-ink">${highlight(p.title, q)}</span>
        </span>
        ${p.price ? `<span class="shrink-0 text-sm font-semibold text-ink">${esc(p.price)}</span>` : ''}
      </a>`).join('');

    if (!cats && !prods) {
      box.innerHTML = `<p class="px-5 py-6 text-center text-sm text-muted">Nenhum produto encontrado para "${esc(q)}".</p>`;
    } else {
      box.innerHTML = `
        ${cats ? `<p class="dea-live-head">Categorias</p>${cats}` : ''}
        ${prods ? `<p class="dea-live-head">Produtos</p>${prods}` : ''}
        <a role="option" id="${id}-all" href="${esc(data.all)}" class="dea-live-all">Ver todos os ${data.total} resultados →</a>`;
    }
    active = -1;
    open(true);
  };

  const search = async (q) => {
    if (cache.has(q)) { render(q, cache.get(q)); return; }
    controller?.abort();
    controller = new AbortController();
    box.setAttribute('aria-busy', 'true');
    try {
      const res = await fetch(`${endpoint}?q=${encodeURIComponent(q)}`, { signal: controller.signal });
      if (!res.ok) throw new Error(res.status);
      const data = await res.json();
      cache.set(q, data);
      if (input.value.trim() === q) render(q, data);
    } catch (e) {
      if (e.name !== 'AbortError') open(false);
    } finally {
      box.removeAttribute('aria-busy');
    }
  };

  input.addEventListener('input', () => {
    clearTimeout(timer);
    const q = input.value.trim();
    if (q.length < 2) { controller?.abort(); open(false); return; }
    timer = setTimeout(() => search(q), 200);
  });

  input.addEventListener('focus', () => { if (input.value.trim().length >= 2 && box.innerHTML) open(true); });

  input.addEventListener('keydown', (e) => {
    const shown = !box.classList.contains('hidden');
    if (e.key === 'ArrowDown') { e.preventDefault(); if (!shown && box.innerHTML) open(true); setActive(active + 1); }
    else if (e.key === 'ArrowUp' && shown) { e.preventDefault(); setActive(active - 1); }
    else if (e.key === 'Escape' && shown) { e.preventDefault(); e.stopPropagation(); open(false); }
    else if (e.key === 'Enter' && shown && active >= 0) { e.preventDefault(); options()[active].click(); }
  });

  document.addEventListener('pointerdown', (e) => { if (!form.contains(e.target)) open(false); });
  form.addEventListener('focusout', (e) => { if (!form.contains(e.relatedTarget)) open(false); });
}
