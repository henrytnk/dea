// Montagem Express: layered vestment builder.
import { ICONS, fabricSwatch, medallionIcon, symbolIcon } from './montagem-icons';
const ORDER = ['model', 'fabric', 'orphrey', 'placement', 'medallion', 'front', 'back'];
const REQUIRED = ['model', 'fabric', 'orphrey', 'placement'];
const STORE = 'dea-montagem';

export default function montagem(root) {
  const { base, uploads, options } = JSON.parse(root.querySelector('[data-montagem-data]').textContent);
  const url = (p) => (p ? base + p : '');
  const upl = (p, size = '') => (p ? uploads + (size ? p.replace(/(\.\w+)$/, `-${size}$1`) : p) : '');

  let state = {};
  try { state = JSON.parse(localStorage.getItem(STORE)) || {}; } catch (e) { state = {}; }

  // Options available for a step given the current state, as [{label, options}] groups.
  const groupsFor = (key) => {
    switch (key) {
      case 'model': return [{ options: options.model }];
      case 'fabric': return state.model ? options.fabric.groups : [];
      case 'orphrey': return state.model ? options.orphrey[state.model] || [] : [];
      case 'placement': {
        if (!state.orphrey) return [];
        // Store galões reuse the placements of the model's base galão.
        const own = options.placement[state.orphrey];
        return [{ options: own || options.placement[options.orphreyBase[state.model]] || [] }];
      }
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

  // Each layer is either a photo layer ({src}) or a fabric drawn from its swatch ({swatch, shade}).
  const layers = () => {
    const list = [];
    const fabric = chosen('fabric');
    if (fabric) {
      const own = fabric.layers?.[state.model];
      list.push(own ? { src: own } : { swatch: fabric.swatch, shade: options.fabric.shade[state.model] });
    } else if (chosen('model')) list.push({ src: chosen('model').src, bare: true });
    const orphrey = chosen('orphrey');
    if (orphrey?.photo) {
      const mask = (chosen('placement') || groupsFor('placement')[0]?.options[0])?.src;
      list.push({ galao: orphrey, mask });
    } else list.push({ src: (chosen('placement') || orphrey)?.src });
    // Store cut-outs sit where the builder's own medallion and symbols go (x, y, w, h as parts of the canvas).
    const spot = { medallion: [0.513, 0.24, 0.13, 0.168], front: [0.514, 0.226, 0.1, 0.1], back: [0.876, 0.234, 0.12, 0.112] };
    ['medallion', 'front', 'back'].forEach((k) => {
      const o = chosen(k);
      if (!o || o.none) return;
      // The back symbol sits on a small card that always carries the "Símbolo costas" label.
      if (k === 'back') list.push({ backCard: true });
      if (o.photo) list.push({ cut: o, at: spot[k], ring: k === 'medallion' });
      else list.push({ src: o.src, clipTop: k === 'back' ? 0.172 : 0 });
    });
    return list.filter((l) => l.src || l.swatch || l.galao || l.cut || l.backCard);
  };

  // Draw a fabric onto the garment: swatch texture multiplied over the light fabric's shading.
  const images = {};
  const loadImage = (src) => (images[src] ||= new Promise((resolve, reject) => {
    const img = new Image();
    img.onload = () => resolve(img);
    img.onerror = reject;
    img.src = src;
  }));
  const paintFabric = async (canvas) => {
    try {
      const [shade, swatch] = await Promise.all([loadImage(canvas.dataset.shade), loadImage(canvas.dataset.swatch)]);
      const ctx = canvas.getContext('2d');
      const size = canvas.width;
      ctx.clearRect(0, 0, size, size);
      ctx.drawImage(shade, 0, 0, size, size);
      ctx.globalCompositeOperation = 'multiply';
      // Mirror the swatch into a 2x2 tile so its edges meet without seams.
      const w = swatch.naturalWidth;
      const h = swatch.naturalHeight;
      const tile = document.createElement('canvas');
      tile.width = w * 2;
      tile.height = h * 2;
      const t = tile.getContext('2d');
      [[1, 1, 0, 0], [-1, 1, -2 * w, 0], [1, -1, 0, -2 * h], [-1, -1, -2 * w, -2 * h]].forEach(([sx, sy, dx, dy]) => {
        t.setTransform(sx, 0, 0, sy, 0, 0);
        t.drawImage(swatch, dx, dy);
      });
      const pattern = ctx.createPattern(tile, 'repeat');
      const scale = (size * 0.3) / w;
      if (pattern.setTransform) pattern.setTransform(new DOMMatrix().scale(scale));
      ctx.fillStyle = pattern;
      ctx.fillRect(0, 0, size, size);
      ctx.globalCompositeOperation = 'destination-in';
      ctx.drawImage(shade, 0, 0, size, size);
      ctx.globalCompositeOperation = 'source-over';
    } catch (e) { /* image failed: leave the layer empty */ }
  };

  // Draw a store galão: its photo cut-out repeated down the band shape of the chosen placement.
  const paintGalao = async (canvas) => {
    try {
      const [mask, photo] = await Promise.all([loadImage(canvas.dataset.mask), loadImage(canvas.dataset.photo)]);
      const [x, y, w, h] = canvas.dataset.crop.split(',').map(Number);
      const size = canvas.width;
      const bw = Math.round(size * 0.062);
      const bh = Math.round(bw * (h / w));
      // Tile: the cut-out plus its mirror below, so repeats meet without seams.
      const tile = document.createElement('canvas');
      tile.width = bw;
      tile.height = bh * 2;
      const t = tile.getContext('2d');
      const sx = x * photo.naturalWidth;
      const sy = y * photo.naturalHeight;
      const sw = w * photo.naturalWidth;
      const sh = h * photo.naturalHeight;
      t.drawImage(photo, sx, sy, sw, sh, 0, 0, bw, bh);
      t.setTransform(1, 0, 0, -1, 0, bh * 2);
      t.drawImage(photo, sx, sy, sw, sh, 0, 0, bw, bh);
      const ctx = canvas.getContext('2d');
      ctx.clearRect(0, 0, size, size);
      ctx.drawImage(mask, 0, 0, size, size);
      ctx.globalCompositeOperation = 'source-in';
      const pattern = ctx.createPattern(tile, 'repeat');
      if (pattern.setTransform) pattern.setTransform(new DOMMatrix().translate(Math.round(size * 0.512 - bw / 2), 0));
      ctx.fillStyle = pattern;
      ctx.fillRect(0, 0, size, size);
      ctx.globalCompositeOperation = 'source-over';
    } catch (e) { /* image failed: leave the layer empty */ }
  };

  // Draw a store medallion or symbol: the photo cut-out in an oval at its spot.
  const paintCut = async (canvas) => {
    try {
      const photo = await loadImage(canvas.dataset.photo);
      const [x, y, w, h] = canvas.dataset.crop.split(',').map(Number);
      const [cx, cy, bw, bh] = canvas.dataset.at.split(',').map(Number);
      const size = canvas.width;
      const sw = w * photo.naturalWidth;
      const sh = h * photo.naturalHeight;
      const k = Math.min((bw * size) / sw, (bh * size) / sh);
      const dw = sw * k;
      const dh = sh * k;
      const ctx = canvas.getContext('2d');
      ctx.clearRect(0, 0, size, size);
      ctx.save();
      ctx.beginPath();
      ctx.ellipse(cx * size, cy * size, dw / 2, dh / 2, 0, 0, Math.PI * 2);
      ctx.shadowColor = 'rgba(14,23,72,.35)';
      ctx.shadowBlur = size * 0.008;
      ctx.fillStyle = '#fff';
      ctx.fill();
      ctx.shadowColor = 'transparent';
      ctx.clip();
      ctx.drawImage(photo, x * photo.naturalWidth, y * photo.naturalHeight, sw, sh, cx * size - dw / 2, cy * size - dh / 2, dw, dh);
      ctx.restore();
      if (canvas.dataset.ring) {
        ctx.beginPath();
        ctx.ellipse(cx * size, cy * size, dw / 2, dh / 2, 0, 0, Math.PI * 2);
        ctx.lineWidth = size * 0.004;
        ctx.strokeStyle = '#b8953f';
        ctx.stroke();
      }
    } catch (e) { /* image failed: leave the layer empty */ }
  };

  // A preview with some choices swapped in (used by the placement tiles).
  const layersWith = (patch) => {
    const saved = state;
    state = { ...state, ...patch };
    try { return layers(); } finally { state = saved; }
  };
  const paintAll = (el) => [
    ...[...el.querySelectorAll('[data-fabric-canvas]')].map(paintFabric),
    ...[...el.querySelectorAll('[data-galao-canvas]')].map(paintGalao),
    ...[...el.querySelectorAll('[data-cut-canvas]')].map(paintCut),
    ...[...el.querySelectorAll('img')].map((img) => img.decode().catch(() => {})),
  ];

  // Build the new preview off-screen and swap it in only once it is fully drawn,
  // so the garment never blinks out while a new fabric or galão loads.
  let layerToken = 0;
  const renderLayers = () => {
    const html = layersHtml(layers());
    const token = ++layerToken;
    root.ownerDocument.querySelectorAll('[data-layers]').forEach(async (el) => {
      const next = document.createElement('div');
      next.innerHTML = html;
      // Show the loading state only if drawing takes a moment, so quick swaps don't flicker.
      const busy = el.children.length ? setTimeout(() => el.setAttribute('aria-busy', 'true'), 150) : null;
      await Promise.all(paintAll(next));
      clearTimeout(busy);
      if (token !== layerToken) return;
      el.replaceChildren(...next.childNodes);
      el.removeAttribute('aria-busy');
    });
    root.querySelector('[data-empty]').hidden = !!state.model;
    root.querySelector('[data-layers-main]').setAttribute('role', 'img');
    root.querySelector('[data-layers-main]').setAttribute('aria-label', summaryText() || 'Pré-visualização vazia');
  };

  const layersHtml = (list) => list.map((l, i) => (l.backCard
      ? `<span class="dea-back-card" style="z-index:${i + 1}" aria-hidden="true"><span>Símbolo<br>costas</span></span>`
      : l.cut
      ? `<canvas width="1000" height="1000" data-cut-canvas data-photo="${upl(encodeURI(l.cut.photo))}" data-crop="${l.cut.crop.join(',')}" data-at="${l.at.join(',')}"${l.ring ? ' data-ring="1"' : ''} class="absolute inset-0 h-full w-full" style="z-index:${i + 1}"></canvas>`
      : l.galao
      ? `<canvas width="1000" height="1000" data-galao-canvas data-mask="${url(l.mask)}" data-photo="${upl(encodeURI(l.galao.photo))}" data-crop="${l.galao.crop.join(',')}" class="absolute inset-0 h-full w-full" style="z-index:${i + 1}"></canvas>`
      : l.swatch
      ? `<canvas width="1000" height="1000" data-fabric-canvas data-shade="${url(l.shade)}" data-swatch="${upl(l.swatch)}" class="absolute inset-0 h-full w-full" style="z-index:${i + 1}"></canvas>`
      : `<img src="${url(l.src)}" alt="" class="absolute inset-0 h-full w-full object-contain${l.bare ? ' dea-bare' : ''}" style="z-index:${i + 1}${l.clipTop ? `;clip-path:inset(${l.clipTop * 100}% 0 0 0)` : ''}">`)).join('');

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
    // Some store photos have no 300x300 copy: fall back to the full photo.
    const swatch = o.swatch ? `<img src="${upl(o.swatch, '300x300')}" onerror="this.onerror=null;this.src='${upl(o.swatch)}'" alt="" loading="lazy" class="h-full w-full rounded-xl object-cover">` : null;
    const drawn = o.thumb && (ICONS[o.thumb] || fabricSwatch(o.thumb) || medallionIcon(o.thumb) || symbolIcon(o.thumb));
    const cut = (o.photo && o.crop) ? (() => {
      const [x, y, w, h] = o.crop;
      const pos = `width:${(100 / w).toFixed(2)}%;height:${(100 / h).toFixed(2)}%;left:${(-x / w * 100).toFixed(2)}%;top:${(-y / h * 100).toFixed(2)}%`;
      if (key !== 'orphrey') {
        const box = w >= h ? `width:82%;aspect-ratio:${w}/${h}` : `height:82%;aspect-ratio:${w}/${h}`;
        return `<span class="dea-tile-icon grid place-items-center"><span class="dea-cut" style="${box}"><img src="${upl(encodeURI(o.photo))}" alt="" loading="lazy" decoding="async" style="${pos}"></span></span>`;
      }
      return `<span class="dea-tile-icon grid place-items-center"><span class="dea-ribbon dea-ribbon--photo"><img src="${upl(encodeURI(o.photo))}" alt="" loading="lazy" decoding="async" style="width:${(100 / w).toFixed(2)}%;height:${(100 / h).toFixed(2)}%;left:${(-x / w * 100).toFixed(2)}%;top:${(-y / h * 100).toFixed(2)}%"></span></span>`;
    })() : null;
    const band = o.band && o.src ? (() => {
      const [x, y, w, h] = o.band;
      return `<span class="dea-tile-icon grid place-items-center"><span class="dea-ribbon dea-ribbon--photo"><img src="${url(o.src)}" alt="" loading="lazy" decoding="async" style="width:${(100 / w).toFixed(2)}%;height:${(100 / h).toFixed(2)}%;left:${(-x / w * 100).toFixed(2)}%;top:${(-y / h * 100).toFixed(2)}%"></span></span>`;
    })() : null;
    const ribbon = cut || band || (key === 'orphrey' && o.thumb
      ? `<span class="dea-tile-icon grid place-items-center"><span class="dea-ribbon" style="background-image:url('${url(o.thumb)}')"></span></span>`
      : null);
    // Builder pieces show a cut of the very picture drawn on the garment.
    const layerCut = o.box && o.src ? (() => {
      const [x, y, w, h] = o.box;
      const box = w >= h ? `width:100%;max-height:100%;aspect-ratio:${w}/${h}` : `height:100%;max-width:100%;aspect-ratio:${w}/${h}`;
      return `<span class="dea-tile-icon grid place-items-center !p-[6%]"><span class="relative block overflow-hidden" style="${box}"><img src="${url(o.src)}" alt="" loading="lazy" class="absolute max-w-none" style="width:${(100 / w).toFixed(2)}%;height:${(100 / h).toFixed(2)}%;left:${(-x / w * 100).toFixed(2)}%;top:${(-y / h * 100).toFixed(2)}%"></span></span>`;
    })() : null;
    const whole = key === 'model' ? `<span class="dea-tile-icon relative"><img src="${url(o.src)}" alt="" loading="lazy" class="h-full w-full object-contain dea-bare-tile"></span>`
      : key === 'placement' ? `<span class="dea-tile-icon relative"><span class="relative block h-full w-full" data-mini-placement="${o.id}"></span></span>`
      : null;
    const thumb = swatch || ribbon || layerCut || whole || (drawn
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
      // Long lists become one sideways-swipe row per group on phones (see .dea-swipe).
      const swipe = ['fabric', 'orphrey', 'medallion'].includes(key) ? ' dea-swipe' : '';
      body.innerHTML = groups.map((g) => `${g.label && groups.length > 1 ? `<p class="mb-3 mt-5 flex items-baseline justify-between gap-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-muted first:mt-0"><span>${g.label}</span>${swipe && g.options.length > 3 ? `<span class="shrink-0 font-medium normal-case tracking-normal sm:hidden">${g.options.length} opções ›</span>` : ''}</p>` : ''}<div class="grid ${cols} gap-3${swipe}">${g.options.map((o) => tile(key, o)).join('')}</div>`).join('');
      // Keep the chosen tile in view inside its swipe row.
      body.querySelectorAll('.dea-swipe [aria-pressed="true"]').forEach((t) => {
        const row = t.parentElement;
        row.scrollLeft = t.offsetLeft - row.offsetLeft - (row.clientWidth - t.offsetWidth) / 2;
      });
      // Placement tiles: the garment as it is now, with that placement.
      body.querySelectorAll('[data-mini-placement]').forEach((el) => {
        el.innerHTML = layersHtml(layersWith({ placement: el.dataset.miniPlacement, medallion: null, front: null, back: null }));
        paintAll(el);
      });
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
