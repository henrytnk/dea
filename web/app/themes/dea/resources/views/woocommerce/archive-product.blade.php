@extends('layouts.app')

<?php
  $term = is_product_category() ? get_queried_object() : null;
  $isSearch = is_search();
  $title = $isSearch ? 'Resultados para "'.get_search_query().'"' : woocommerce_page_title(false);
  $exclude = [get_option('default_product_cat')];
  $mainSlugs = ['colecoes', 'paramentos', 'outros-produtos', 'metais'];
  $topLevel = get_terms(['taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'exclude' => $exclude]);
  $deptTerms = collect($topLevel)->filter(fn ($t) => in_array($t->slug, $mainSlugs, true))->sortBy(fn ($t) => array_search($t->slug, $mainSlugs))->values();
  $themes = collect($topLevel)->reject(fn ($t) => in_array($t->slug, $mainSlugs, true))->values();
  $children = $term ? get_terms(['taxonomy' => 'product_cat', 'parent' => $term->term_id, 'hide_empty' => true]) : [];
  $siblings = ($term && $term->parent) ? get_terms(['taxonomy' => 'product_cat', 'parent' => $term->parent, 'hide_empty' => true]) : [];
  $tiles = $children ?: $siblings;
  $parentTerm = $term && $term->parent ? get_term($term->parent, 'product_cat') : null;
  $ancestors = $term ? get_ancestors($term->term_id, 'product_cat') : [];
  $root = $term ? ($ancestors ? get_term(end($ancestors), 'product_cat') : $term) : null;
  $orderby = $_GET['orderby'] ?? 'menu_order';
  $total = (int) wc_get_loop_prop('total');
  $paged = max(1, (int) get_query_var('paged'));

  $intros = [
    'paramentos' => 'Casulas, dalmáticas, estolas, alvas e demais vestes litúrgicas, com confecção própria e opções de personalização.',
    'metais' => 'Cálices, ostensórios, castiçais, turíbulos e outros metais sacros para a celebração.',
    'outros-produtos' => 'Alfaias, toalhas de altar, véus, estandartes e demais itens para o altar e a celebração.',
    'colecoes' => 'Coleções exclusivas D&A, organizadas por ano e por tema.',
  ];
  $intro = $term && $term->description ? wpautop($term->description) : ($term ? '<p>'.esc_html($intros[$term->slug] ?? 'Peças selecionadas de '.$term->name.', com atendimento da nossa equipe para orçamento e personalização.').'</p>' : '');

  $heroProducts = $term ? \App\dea_products_in($term->slug, 3) : [];
  $isVestment = $root && in_array($root->slug, ['paramentos', 'colecoes'], true) || ($term && in_array($term->slug, ['advento', 'ano-vocacional', 'casulas-conchas', 'casulas-sao-jose'], true));
  $sortOptions = ['menu_order' => 'Relevância', 'date' => 'Mais recentes', 'popularity' => 'Mais vendidos', 'price' => 'Menor preço', 'price-desc' => 'Maior preço'];
?>

@section('content')
  {{-- Hero --}}
  <section class="relative overflow-hidden border-b border-line bg-sand/60">
    <div class="container-site grid items-center gap-10 py-10 lg:grid-cols-[1.1fr_1fr] lg:py-14">
      <div>
        <?php woocommerce_breadcrumb(); ?>
        <p class="eyebrow mt-8 inline-flex items-center gap-2">
          <span class="h-px w-6 bg-gold-soft"></span>{{ $isSearch ? 'Busca' : ($parentTerm->name ?? 'Departamento') }}
        </p>
        <h1 class="mt-3 font-serif text-[2.75rem] leading-[1.02] text-ink sm:text-6xl">{{ $title }}</h1>
        @if ($intro)
          <div class="mt-5 max-w-xl text-[15.5px] leading-relaxed text-ink-soft">{!! $intro !!}</div>
        @endif
        <div class="mt-7 flex flex-wrap items-center gap-3 text-sm">
          <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-ink ring-1 ring-line">
            <span class="font-semibold">{{ $total }}</span> {{ _n('produto', 'produtos', $total, 'dea') }}
          </span>
          @if ($isVestment)
            <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-ink-soft ring-1 ring-line"><x-icon name="scissors" class="size-4 text-gold" /> Confecção própria</span>
          @endif
          <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-ink-soft ring-1 ring-line"><x-icon name="truck" class="size-4 text-gold" /> Envio para todo o Brasil</span>
        </div>
      </div>

      @if (count($heroProducts) >= 2)
        <div class="relative hidden h-[340px] lg:block" aria-hidden="true">
          @foreach (array_slice($heroProducts, 0, 3) as $i => $hp)
            <?php $pos = ['left-0 top-6 h-[300px] w-[44%] -rotate-3', 'left-[30%] top-0 z-10 h-[340px] w-[44%]', 'right-0 top-8 h-[290px] w-[40%] rotate-3'][$i]; ?>
            <div class="absolute {{ $pos }} overflow-hidden rounded-[24px] bg-white p-3 shadow-[0_24px_48px_-28px_rgba(14,23,72,.45)] ring-1 ring-line">
              {!! $hp->get_image('woocommerce_thumbnail', ['class' => 'h-full w-full object-contain', 'alt' => '', 'loading' => 'eager']) !!}
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  {{-- Sub-category tiles --}}
  @if ($tiles)
    <section class="border-b border-line bg-white">
      <div class="container-site py-6">
        <ul class="-mx-4 flex snap-x gap-3 overflow-x-auto scroll-px-4 px-4 pb-1 sm:mx-0 sm:grid sm:grid-cols-[repeat(auto-fill,minmax(7.5rem,1fr))] sm:overflow-visible sm:px-0">
          @if ($siblings && $parentTerm)
            <li class="snap-start">
              <a href="{{ get_term_link($parentTerm) }}" class="group flex h-full min-w-[7.5rem] flex-col items-center gap-2 rounded-2xl border border-line px-4 py-4 text-center transition hover:border-gold-soft hover:bg-sand">
                <span class="grid size-12 place-items-center rounded-full bg-sand text-gold ring-1 ring-line"><x-sacred-icon name="diversos" class="size-6" /></span>
                <span class="text-[13px] font-medium text-ink-soft group-hover:text-ink">Ver todos</span>
              </a>
            </li>
          @endif
          @foreach ($tiles as $tile)
            <?php $active = $term && $tile->term_id === $term->term_id; ?>
            <li class="snap-start">
              <a href="{{ get_term_link($tile) }}" @if ($active) aria-current="page" @endif
                 class="group flex h-full min-w-[7.5rem] flex-col items-center gap-2 rounded-2xl border px-4 py-4 text-center transition {{ $active ? 'border-ink bg-ink text-white' : 'border-line hover:border-gold-soft hover:bg-sand' }}">
                <span class="grid size-12 place-items-center rounded-full ring-1 transition {{ $active ? 'bg-white/10 text-gold-soft ring-white/20' : 'bg-sand text-gold ring-line group-hover:bg-white' }}">
                  <x-sacred-icon :name="\App\dea_icon_for($tile->slug)" class="size-6" />
                </span>
                <span class="text-[13px] font-medium leading-tight {{ $active ? 'text-white' : 'text-ink-soft group-hover:text-ink' }}">{{ $tile->name }}</span>
                <span class="text-[11px] {{ $active ? 'text-white/60' : 'text-muted' }}">{{ $tile->count }}</span>
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif

  <div class="container-site grid gap-10 py-10 lg:grid-cols-[16rem_1fr] lg:gap-12 lg:py-14">
    {{-- Sidebar --}}
    <aside class="hidden lg:block" aria-label="Categorias">
      <div class="sticky top-36 space-y-8">
        @foreach (['Departamentos' => $deptTerms, 'Temas litúrgicos' => $themes] as $heading => $group)
          @if ($group->isNotEmpty())
            <div>
              <p class="mb-3 text-[11px] font-semibold uppercase tracking-[0.2em] text-muted">{{ $heading }}</p>
              <ul class="space-y-0.5">
                @foreach ($group as $top)
                  <?php
                    $isOpen = $term && ($term->term_id === $top->term_id || term_is_ancestor_of($top, $term, 'product_cat'));
                    $subs = $isOpen ? get_terms(['taxonomy' => 'product_cat', 'parent' => $top->term_id, 'hide_empty' => true]) : [];
                  ?>
                  <li>
                    <a href="{{ get_term_link($top) }}" class="group flex items-center gap-3 rounded-xl px-2 py-2 transition {{ $isOpen ? 'bg-sand text-ink' : 'text-ink-soft hover:bg-sand hover:text-ink' }}">
                      <x-sacred-icon :name="\App\dea_icon_for($top->slug)" class="size-5 shrink-0 text-gold" />
                      <span class="flex-1 text-sm font-medium">{{ $top->name }}</span>
                      <span class="text-xs text-muted">{{ $top->count }}</span>
                    </a>
                    @if ($subs)
                      <ul class="mb-2 ml-[1.15rem] mt-1 space-y-0.5 border-l border-line pl-4">
                        @foreach ($subs as $sub)
                          <?php $current = $term && $term->term_id === $sub->term_id; ?>
                          <li>
                            <a href="{{ get_term_link($sub) }}" @if ($current) aria-current="page" @endif
                               class="flex items-center justify-between gap-2 py-1.5 text-[13.5px] transition {{ $current ? 'font-semibold text-ink' : 'text-muted hover:text-ink' }}">
                              <span class="flex items-center gap-2">@if ($current)<span class="size-1.5 rounded-full bg-gold"></span>@endif{{ $sub->name }}</span>
                              <span class="text-[11px] text-muted/80">{{ $sub->count }}</span>
                            </a>
                          </li>
                        @endforeach
                      </ul>
                    @endif
                  </li>
                @endforeach
              </ul>
            </div>
          @endif
        @endforeach

        <div class="rounded-2xl bg-navy p-5 text-white">
          <x-sacred-icon name="agulha" class="size-7 text-gold-soft" />
          <p class="mt-3 font-serif text-xl leading-snug text-white">Não encontrou o que procura?</p>
          <p class="mt-1.5 text-sm text-white/70">Nossa equipe ajuda a escolher ou personalizar a peça.</p>
          <a href="https://api.whatsapp.com/send?l=pt_BR&phone=5511994128100" target="_blank" rel="noopener" class="btn-gold mt-4 w-full"><x-icon name="whatsapp" class="size-4" /> WhatsApp</a>
        </div>
      </div>
    </aside>

    {{-- Products --}}
    <div class="min-w-0">
      <?php woocommerce_output_all_notices(); ?>

      @if (woocommerce_product_loop())
        <div class="mb-8 flex flex-wrap items-center justify-between gap-3 border-b border-line pb-5">
          <div class="flex items-center gap-3">
            <details class="group relative lg:hidden">
              <summary class="btn-ghost h-11 cursor-pointer list-none px-4 normal-case tracking-normal"><x-icon name="filter" class="size-4" /> Categorias</summary>
              <div class="absolute left-0 top-full z-30 mt-2 max-h-[60vh] w-72 overflow-y-auto rounded-2xl border border-line bg-white p-3 shadow-xl">
                @foreach ($deptTerms->merge($themes) as $top)
                  <a href="{{ get_term_link($top) }}" class="flex min-h-11 items-center gap-3 rounded-lg px-2 text-sm text-ink-soft hover:bg-sand">
                    <x-sacred-icon :name="\App\dea_icon_for($top->slug)" class="size-5 text-gold" /> {{ $top->name }} <span class="ml-auto text-xs text-muted">{{ $top->count }}</span>
                  </a>
                @endforeach
              </div>
            </details>
            <p class="hidden text-sm text-muted sm:block"><?php woocommerce_result_count(); ?></p>
          </div>
          <form method="get" class="relative">
            <label for="orderby" class="sr-only">Ordenar por</label>
            <select id="orderby" name="orderby" onchange="this.form.submit()"
                    class="h-11 cursor-pointer appearance-none rounded-full border border-line-strong bg-white pl-5 pr-11 text-sm text-ink outline-none transition hover:border-ink focus:border-ink focus:ring-2 focus:ring-gold/30">
              @foreach ($sortOptions as $value => $label)
                <option value="{{ $value }}" @selected($orderby === $value)>Ordenar: {{ $label }}</option>
              @endforeach
            </select>
            <x-icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 size-4 -translate-y-1/2 text-muted" />
            @foreach ($_GET as $key => $val)
              @if ($key !== 'orderby' && $key !== 'paged' && is_string($val))
                <input type="hidden" name="{{ esc_attr($key) }}" value="{{ esc_attr($val) }}">
              @endif
            @endforeach
          </form>
        </div>

        <?php woocommerce_product_loop_start(); $n = 0; ?>
        @while (have_posts())
          <?php the_post(); $n++; ?>
          <?php wc_get_template_part('content', 'product'); ?>
          @if ($n === 6 && $paged === 1 && $total > 8 && ! $isSearch)
            <li class="col-span-2 sm:col-span-2 lg:col-span-2">
              <a href="{{ $isVestment ? home_url('/personalizacao-casula/') : 'https://api.whatsapp.com/send?l=pt_BR&phone=5511994128100' }}" @unless ($isVestment) target="_blank" rel="noopener" @endunless
                 class="group relative flex h-full min-h-[22rem] flex-col justify-end overflow-hidden rounded-2xl bg-navy p-7 text-white sm:p-9">
                <x-sacred-icon :name="$isVestment ? 'casula' : 'calice'" class="pointer-events-none absolute -right-8 -top-8 size-64 text-white/[0.05] transition duration-700 group-hover:scale-105" />
                <p class="relative text-[11px] font-semibold uppercase tracking-[0.22em] text-gold-soft">{{ $isVestment ? 'Montagem Express' : 'Atendimento personalizado' }}</p>
                <p class="relative mt-3 max-w-sm font-serif text-3xl leading-tight text-white">{{ $isVestment ? 'Monte a sua casula do seu jeito.' : 'Precisa de ajuda para escolher?' }}</p>
                <p class="relative mt-2 max-w-sm text-sm text-white/70">{{ $isVestment ? 'Escolha o modelo, o tecido, a cor litúrgica e o bordado.' : 'Fale com nossa equipe e receba um orçamento sem compromisso.' }}</p>
                <span class="relative mt-6 inline-flex items-center gap-2 text-[12px] font-semibold uppercase tracking-[0.16em] text-gold-soft">
                  {{ $isVestment ? 'Começar agora' : 'Falar no WhatsApp' }} <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" />
                </span>
              </a>
            </li>
          @endif
        @endwhile
        <?php woocommerce_product_loop_end(); ?>

        <div class="mt-14"><?php woocommerce_pagination(); ?></div>
      @else
        <div class="rounded-3xl border border-dashed border-line-strong bg-white p-12 text-center">
          <span class="mx-auto grid size-16 place-items-center rounded-full bg-sand text-gold ring-1 ring-line"><x-icon name="search" class="size-6" /></span>
          <h2 class="mt-5 font-serif text-3xl">Nenhum produto encontrado</h2>
          <p class="mt-2 text-muted">Tente outra busca ou navegue pelos departamentos.</p>
          <a href="{{ wc_get_page_permalink('shop') }}" class="btn-dark mt-6">Ver a loja</a>
        </div>
      @endif
    </div>
  </div>
@endsection
