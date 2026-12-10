/* Static demo helpers: stand in for the parts that need the WordPress server. */
(function () {
  var WA = 'https://api.whatsapp.com/send?l=pt_BR&phone=5511994128100';
  var nativeFetch = window.fetch.bind(window);
  var indexPromise;

  function loadIndex() {
    return indexPromise || (indexPromise = nativeFetch('/demo-assets/search-index.json').then(function (r) { return r.json(); }));
  }
  function norm(s) {
    return String(s || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
  }
  function search(q, data) {
    var words = norm(q).split(/\s+/).filter(Boolean);
    var whole = norm(q).trim();
    return {
      products: data.products.filter(function (p) {
        var hay = norm(p.t + ' ' + p.k);
        return words.length && words.every(function (w) { return hay.indexOf(w) > -1; });
      }),
      categories: data.categories.filter(function (c) { return whole && norm(c.t).indexOf(whole) > -1; })
    };
  }
  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; });
  }

  // Live search in the header: answer from the search index instead of the server.
  window.fetch = function (input, init) {
    var url = typeof input === 'string' ? input : (input && input.url) || '';
    if (url.indexOf('/wp-json/dea/v1/search') > -1) {
      var q = new URL(url, location.href).searchParams.get('q') || '';
      return loadIndex().then(function (data) {
        var r = search(q, data);
        var body = {
          products: r.products.slice(0, 6).map(function (p) { return { title: p.t, url: p.u, image: p.i, category: p.c, price: p.p }; }),
          categories: r.categories.slice(0, 3).map(function (c) { return { title: c.t, url: c.u, count: c.n }; }),
          total: r.products.length,
          all: '/busca/?s=' + encodeURIComponent(q)
        };
        return new Response(JSON.stringify(body), { headers: { 'Content-Type': 'application/json' } });
      });
    }
    if (url.indexOf('/wp-json/') > -1) {
      // Other server calls (wishlist and so on): answer like the real site does for visitors.
      return Promise.resolve(new Response(JSON.stringify({ code: 'rest_forbidden', message: 'Demo', data: { status: 401 } }), { status: 401, headers: { 'Content-Type': 'application/json' } }));
    }
    return nativeFetch(input, init);
  };

  // Short note for actions that only work on the final site.
  var timer;
  function note(text) {
    var box = document.getElementById('dea-demo-note');
    if (!box) {
      box = document.createElement('div');
      box.id = 'dea-demo-note';
      box.setAttribute('role', 'status');
      document.body.appendChild(box);
    }
    box.innerHTML = '<button type="button" class="dea-demo-close" aria-label="Fechar">&times;</button>' +
      '<p class="dea-demo-title">Versão de demonstração</p>' +
      '<p>' + esc(text) + '</p>' +
      '<a href="' + WA + '" target="_blank" rel="noopener">Falar com a equipe no WhatsApp</a>';
    box.querySelector('.dea-demo-close').onclick = function () { box.classList.remove('is-open'); };
    requestAnimationFrame(function () { box.classList.add('is-open'); });
    clearTimeout(timer);
    timer = setTimeout(function () { box.classList.remove('is-open'); }, 8000);
  }
  function messageFor(form) {
    if (form.matches('form.cart')) return 'No site final, o produto vai para o seu orçamento e você segue para a finalização.';
    if (form.matches('.wpcf7-form, [action*="admin-post"]')) return 'No site final, este formulário é enviado para a equipe D&A, que responde com o orçamento.';
    if (form.matches('.woocommerce-ordering') || form.querySelector('select[name="orderby"]')) return 'No site final, você pode ordenar os produtos por preço, novidade e popularidade.';
    return 'Esta ação funciona no site final.';
  }

  window.addEventListener('submit', function (e) {
    var form = e.target;
    var s = form.querySelector('input[name="s"]');
    e.preventDefault();
    e.stopImmediatePropagation();
    if (s) {
      location.href = '/busca/?s=' + encodeURIComponent(s.value.trim());
      return;
    }
    var prod = form.querySelector('input[name="title-prod"]');
    if (prod && !form.matches('.wpcf7-form') && /orcamento-produto-personalizado/.test(form.getAttribute('action') || '')) {
      location.href = new URL(form.action).pathname + '?title-prod=' + encodeURIComponent(prod.value);
      return;
    }
    note(messageFor(form));
  }, true);

  // Sorting needs the server: keep the current order and explain.
  window.addEventListener('change', function (e) {
    if (!e.target.matches || !e.target.matches('select[name="orderby"]')) return;
    e.stopImmediatePropagation();
    e.target.value = e.target.querySelector('option[selected]') ? e.target.querySelector('option[selected]').value : e.target.options[0].value;
    note(messageFor(e.target.form || document.createElement('form')));
  }, true);

  window.addEventListener('click', function (e) {
    var el = e.target.closest && e.target.closest('.dea-wish a, .dea-wish button, .yith-wcwl-add-to-wishlist a, a.add_to_cart_button, a[href*="add-to-cart="]');
    if (!el) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    note(el.closest('.dea-wish, .yith-wcwl-add-to-wishlist') ? 'No site final, o produto é salvo na sua lista de desejos.' : messageFor(document.createElement('form')));
  }, true);

  document.addEventListener('DOMContentLoaded', function () {
    var params = new URLSearchParams(location.search);

    // Custom quote page: fill in the product sent from the product page.
    var prod = params.get('title-prod');
    if (prod) document.querySelectorAll('input[name="title-prod"]').forEach(function (i) { i.value = prod; });

    // Search results page, built from the search index.
    if (location.pathname.replace(/\/+$/, '') !== '/busca') return;
    var q = (params.get('s') || '').trim();
    document.querySelectorAll('input[name="s"]').forEach(function (i) { i.value = q; });
    var h1 = document.querySelector('main h1');
    var grid = document.querySelector('main ul.grid');
    document.querySelectorAll('.woocommerce-pagination, .woocommerce-ordering').forEach(function (el) { el.remove(); });
    document.querySelectorAll('select[name="orderby"]').forEach(function (el) { (el.closest('form') || el).remove(); });
    // The page was copied from a search for "casula": swap in the real search words.
    var walker = document.createTreeWalker(document.querySelector('nav[aria-label="Breadcrumb"]') || document.createElement('nav'), NodeFilter.SHOW_TEXT);
    while (walker.nextNode()) walker.currentNode.nodeValue = walker.currentNode.nodeValue.replace(/casula/g, q);
    var chip = Array.prototype.find.call(document.querySelectorAll('main span.font-semibold'), function (el) {
      return /^\d+$/.test(el.textContent.trim()) && /produtos?/.test(el.parentNode.textContent);
    });
    if (h1) h1.textContent = q ? 'Resultados para "' + q + '"' : 'Buscar produtos';
    document.title = (q ? 'Resultados para "' + q + '"' : 'Buscar produtos') + ' – D&A Paramentos';
    // WooCommerce restores the original count text a moment after load; keep it away from that.
    var count = document.querySelector('.woocommerce-result-count');
    if (count) { count.classList.remove('woocommerce-result-count'); count.classList.add('dea-result-count'); count.removeAttribute('role'); }
    if (!grid) return;
    grid.innerHTML = '';
    loadIndex().then(function (data) {
      var list = q ? search(q, data).products : [];
      if (count) count.textContent = q ? (list.length === 1 ? '1 resultado' : list.length + ' resultados') : '';
      if (chip) {
        chip.textContent = list.length;
        chip.nextSibling && chip.nextSibling.nodeType === 3 && (chip.nextSibling.nodeValue = chip.nextSibling.nodeValue.replace(/produtos?/, list.length === 1 ? 'produto' : 'produtos'));
      }
      if (!list.length) {
        grid.outerHTML = '<p class="py-10 text-ink-soft">' + (q ? 'Nenhum produto encontrado para "' + esc(q) + '". Tente outra palavra, como casula, estola ou cálice.' : 'Digite o que procura na busca acima.') + '</p>';
        return;
      }
      grid.innerHTML = list.map(function (p) {
        return '<li class="list-none"><article class="group relative flex flex-col">' +
          '<a href="' + esc(p.u) + '" class="relative block aspect-square overflow-hidden rounded-2xl bg-white ring-1 ring-line">' +
          '<img src="' + esc(p.f) + '" class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.03]" alt="' + esc(p.t) + '" loading="lazy" decoding="async"></a>' +
          '<div class="mt-4 flex flex-1 flex-col">' +
          (p.c ? '<p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-muted">' + esc(p.c) + '</p>' : '') +
          '<h3 class="mt-1 font-serif text-xl leading-snug"><a href="' + esc(p.u) + '" class="after:absolute after:inset-0 hover:text-gold">' + esc(p.t) + '</a></h3>' +
          (p.p ? '<p class="price mt-auto pt-2 text-[15px] font-semibold text-ink">' + esc(p.p) + '</p>' : '') +
          '</div></article></li>';
      }).join('');
    });
  });
})();
