// Montagem Express: layered vestment builder.
import { ICONS, fabricSwatch, medallionIcon, symbolIcon } from './montagem-icons';
const ORDER = ['model', 'fabric', 'orphrey', 'placement', 'medallion', 'front', 'back'];
const REQUIRED = ['model', 'fabric', 'orphrey', 'placement'];
const STORE = 'dea-montagem';

export default function montagem(root) {
  const { base, options } = JSON.parse(root.querySelector('[data-montagem-data]').textContent);
  const url = (p) => (p ? base + p : '');

  let state = {};
  try { state = JSON.parse(localStorage.getItem(STORE)) || {}; } catch (e) { state = {}; }

  // Options available for a step given the current state, as [{label, options}] groups.
  const groupsFor = (key) => {
    switch (key) {
      case 'model': return [{ options: options.model }];
      case 'fabric': return state.model ? [{ options: options.fabric[state.model] || [] }] : [];
      case 'orphrey': return state.model ? options.orphrey[state.model] || [] : [];
      case 'placement': return state.orphrey ? [{ options: options.placement[state.orphrey] || [] }] : [];
      case 'medallion': return [...options.medallion.groups, { label: 'Sem medalhão', options: [options.medallion.none] }];
      case 'front': return [{ options: options.front }];
      case 'back': return [{ options: options.back }];
    }
    return [];
  };
  const find = (key, id) => groupsFor(key).flatMap((g) => g.options).find((o) => o.id === id);
  const chosen = (key) => (state[key] ? find(key, state[key]) : null);

  // A step is open for choosing once every earlier required step is done.
  const unlocked = (key) => {
    const i = ORDER.indexOf(key);
    if (i <= 4) return ORDER.slice(0, i).every((k) => state[k]);
    return !!state.medallion;
  };
  const ready = () => REQUIRED.every((k) => state[k]);

  const save = () => { try { localStorage.setItem(STORE, JSON.stringify(state)); } catch (e) { /* private mode */ } };

  // Drop choices that no longer fit (e.g. a new model has other fabrics).
  const prune = () => {
    ORDER.forEach((k) => { if (state[k] && (!unlocked(k) || !find(k, state[k]))) delete state[k]; });
  };

  const layers = () => {
    const list = [];
    const fabric = chosen('fabric');
    list.push((fabric || chosen('model'))?.src);
    list.push((chosen('placement') || chosen('orphrey'))?.src);
    ['medallion', 'front', 'back'].forEach((k) => list.push(chosen(k)?.src));
    return list.filter(Boolean);
  };

  const renderLayers = () => {
    const bare = state.model && !state.fabric;
    const html = layers().map((src, i) => `<img src="${url(src)}" alt="" class="absolute inset-0 h-full w-full object-contain${bare && !i ? ' dea-bare' : ''}" style="z-index:${i + 1}" ${i ? 'loading="lazy"' : ''}>`).join('');
    root.ownerDocument.querySelectorAll('[data-layers]').forEach((el) => { el.innerHTML = html; });
    root.querySelector('[data-empty]').hidden = !!state.model;
    root.querySelector('[data-layers-main]').setAttribute('role', 'img');
    root.querySelector('[data-layers-main]').setAttribute('aria-label', summaryText() || 'Pré-visualização vazia');
  };

  const titles = { model: 'Modelo', fabric: 'Tecido', orphrey: 'Galão', placement: 'Posição', medallion: 'Medalhão', front: 'Frente', back: 'Costas' };
  const summaryText = () => ORDER.filter((k) => chosen(k)).map((k) => `${titles[k]}: ${chosen(k).label}`).join(' · ');

  const renderSummary = () => {
    const done = ORDER.filter((k) => chosen(k));
    root.querySelector('[data-summary]').innerHTML = done.length
      ? done.map((k) => `<div><dt class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted">${titles[k]}</dt><dd class="mt-0.5 font-medium text-ink">${chosen(k).label}</dd></div>`).join('')
      : '<p class="col-span-full text-center text-muted">Nenhuma escolha ainda.</p>';

    const formList = document.querySelector('[data-form-summary]');
    if (formList) {
      formList.innerHTML = done.length
        ? done.map((k) => `<li><span class="text-muted">${titles[k]}:</span> <span class="font-medium text-ink">${chosen(k).label}</span></li>`).join('')
        : '<li class="text-muted">Nenhuma escolha ainda.</li>';
    }

    const count = done.length;
    root.querySelectorAll('[data-progress]').forEach((el) => { el.style.width = `${(count / ORDER.length) * 100}%`; });
    root.querySelectorAll('[data-progress-count]').forEach((el) => { el.textContent = count; });
    root.querySelectorAll('[data-progress-text]').forEach((el) => { el.textContent = `${count}/${ORDER.length}`; });
    const mini = root.querySelector('[data-mini-label]');
    if (mini) mini.textContent = count ? done.map((k) => chosen(k).label).join(' · ') : 'Escolha um modelo';

    root.querySelector('[data-reset]').disabled = !count;
    const toForm = root.querySelector('[data-to-form]');
    toForm.setAttribute('aria-disabled', ready() ? 'false' : 'true');

    // Form wiring.
    document.querySelectorAll('[data-choice-input]').forEach((input) => { input.value = state[input.dataset.choiceInput] || ''; });
    const submit = document.querySelector('[data-submit]');
    if (submit) submit.disabled = !ready();
    const warn = document.querySelector('[data-form-warning]');
    if (warn) warn.classList.toggle('hidden', ready());
    const wa = document.querySelector('[data-wa-link]');
    if (wa) {
      const href = wa.getAttribute('href').split('&text=')[0];
      const text = `Olá! Quero um orçamento da Montagem Express.${count ? `\n${done.map((k) => `${titles[k]}: ${chosen(k).label}`).join('\n')}` : ''}`;
      wa.setAttribute('href', `${href}&text=${encodeURIComponent(text)}`);
    }
  };

  const tile = (key, o) => {
    const on = state[key] === o.id;
    const drawn = o.thumb && (ICONS[o.thumb] || fabricSwatch(o.thumb) || medallionIcon(o.thumb) || symbolIcon(o.thumb));
    const ribbon = key === 'orphrey' && o.thumb
      ? `<span class="dea-tile-icon grid place-items-center"><span class="dea-ribbon" style="background-image:url('${url(o.thumb)}')"></span></span>`
      : null;
    const thumb = ribbon || (drawn
      ? `<span class="dea-tile-icon">${drawn}</span>`
      : o.thumb
      ? `<img src="${url(o.thumb)}" alt="" loading="lazy" class="h-full w-full object-contain">`
      : '<span class="grid h-full place-items-center text-muted"><svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="m6.5 17.5 11-11"/></svg></span>');
    return `<button type="button" class="dea-tile group" data-choose="${key}" data-id="${o.id}" aria-pressed="${on}" title="${o.label}">
      <span class="dea-tile-img">${thumb}<span class="dea-tile-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg></span></span>
      <span class="dea-tile-label">${o.short || o.label}</span>
    </button>`;
  };

  const renderSteps = () => {
    ORDER.forEach((key) => {
      const li = root.querySelector(`[data-step="${key}"]`);
      const body = li.querySelector('[data-step-body]');
      const open = unlocked(key);
      li.toggleAttribute('data-locked', !open);
      li.toggleAttribute('data-done', !!state[key]);
      li.querySelector('[data-step-toggle]').disabled = !open;
      const value = chosen(key);
      li.querySelector('[data-step-value]').textContent = value ? value.label : (open ? li.querySelector('[data-step-value]').dataset.hint : 'Conclua a etapa anterior');
      const groups = open ? groupsFor(key) : [];
      const cols = key === 'model' ? 'max-w-sm grid-cols-2' : (key === 'placement' ? 'grid-cols-3' : (['medallion', 'fabric'].includes(key) ? 'grid-cols-3 sm:grid-cols-6' : key === 'orphrey' ? 'grid-cols-3 sm:grid-cols-5' : 'grid-cols-3 sm:grid-cols-4 xl:grid-cols-5'));
      body.innerHTML = groups.map((g) => `${g.label && groups.length > 1 ? `<p class="mb-3 mt-5 text-[11px] font-semibold uppercase tracking-[0.18em] text-muted first:mt-0">${g.label}</p>` : ''}<div class="grid ${cols} gap-3">${g.options.map((o) => tile(key, o)).join('')}</div>`).join('');
    });
  };

  const openStep = (key, scroll) => {
    ORDER.forEach((k) => {
      const li = root.querySelector(`[data-step="${k}"]`);
      const show = k === key;
      li.querySelector('[data-step-body]').hidden = !show;
      li.querySelector('[data-step-toggle]').setAttribute('aria-expanded', show);
      li.toggleAttribute('data-open', show);
    });
    if (scroll) {
      const li = root.querySelector(`[data-step="${key}"]`);
      const top = li.getBoundingClientRect().top + window.scrollY - (window.innerWidth < 1024 ? 170 : 160);
      window.scrollTo({ top, behavior: 'smooth' });
    }
  };

  const render = () => { prune(); save(); renderSteps(); renderLayers(); renderSummary(); };

  root.querySelectorAll('[data-step-value]').forEach((el) => { el.dataset.hint = el.textContent; });

  root.addEventListener('click', (e) => {
    const choose = e.target.closest('[data-choose]');
    if (choose) {
      const key = choose.dataset.choose;
      state[key] = choose.dataset.id;
      // Later choices that depend on this one start over.
      if (key === 'model') ['fabric', 'orphrey', 'placement'].forEach((k) => delete state[k]);
      if (key === 'orphrey') delete state.placement;
      render();
      const next = ORDER[ORDER.indexOf(key) + 1];
      if (next && unlocked(next) && !state[next]) openStep(next, true);
      else openStep(key, false);
      return;
    }
    const toggle = e.target.closest('[data-step-toggle]');
    if (toggle && !toggle.disabled) {
      const key = toggle.closest('[data-step]').dataset.step;
      const isOpen = toggle.getAttribute('aria-expanded') === 'true';
      if (isOpen) {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.closest('[data-step]').querySelector('[data-step-body]').hidden = true;
        toggle.closest('[data-step]').removeAttribute('data-open');
      } else openStep(key, false);
      return;
    }
    if (e.target.closest('[data-reset]')) {
      state = {};
      render();
      openStep('model', true);
    }
    const toForm = e.target.closest('[data-to-form]');
    if (toForm && toForm.getAttribute('aria-disabled') === 'true') e.preventDefault();
  });

  // Simple input masks.
  const masks = {
    cpf: (v) => v.slice(0, 11).replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2'),
    cep: (v) => v.slice(0, 8).replace(/(\d{5})(\d)/, '$1-$2'),
    tel: (v) => v.slice(0, 11).replace(/^(\d{2})(\d)/, '($1) $2').replace(/(\d)(\d{4})$/, '$1-$2'),
  };
  document.querySelectorAll('[data-mask]').forEach((input) => {
    input.addEventListener('input', () => { input.value = masks[input.dataset.mask](input.value.replace(/\D/g, '')); });
  });

  // Clear saved choices after a successful send.
  if (new URLSearchParams(location.search).get('montagem') === 'enviado') state = {};

  render();
  const first = ORDER.find((k) => unlocked(k) && !state[k]) || 'model';
  openStep(first, false);
}
