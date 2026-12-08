@extends('layouts.app')

@php
  $term = is_product_category() ? get_queried_object() : null;
  $isSearch = is_search();
  $title = $isSearch ? 'Resultados para "'.get_search_query().'"' : woocommerce_page_title(false);
  $topLevel = get_terms(['taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'exclude' => [get_option('default_product_cat')]]);
  $children = $term ? get_terms(['taxonomy' => 'product_cat', 'parent' => $term->term_id, 'hide_empty' => true]) : [];
  $siblings = ($term && $term->parent) ? get_terms(['taxonomy' => 'product_cat', 'parent' => $term->parent, 'hide_empty' => true]) : [];
  $chips = $children ?: $siblings;
  $parentTerm = $term && $term->parent ? get_term($term->parent, 'product_cat') : null;
  $orderby = $_GET['orderby'] ?? '';
@endphp

@section('content')
  <section class="border-b border-line bg-sand/50">
    <div class="container-site py-10 lg:py-14">
      <?php woocommerce_breadcrumb(); ?>
      <div class="mt-5 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="max-w-2xl">
          @if ($parentTerm)
            <p class="eyebrow">{{ $parentTerm->name }}</p>
          @endif
          <h1 class="mt-2 font-serif text-4xl leading-tight sm:text-5xl">{{ $title }}</h1>
          @if ($term && $term->description)
            <div class="mt-3 text-ink-soft">{!! wpautop($term->description) !!}</div>
          @endif
        </div>
        <p class="text-sm text-muted">{{ wc_get_loop_prop('total') }} {{ _n('produto', 'produtos', wc_get_loop_prop('total'), 'dea') }}</p>
      </div>

      @if ($chips)
        <div class="-mx-4 mt-8 overflow-x-auto px-4 sm:mx-0 sm:px-0">
          <ul class="flex gap-2 sm:flex-wrap">
            @if ($siblings && $parentTerm)
              <li><a href="{{ get_term_link($parentTerm) }}" class="inline-flex min-h-10 items-center whitespace-nowrap rounded-full border border-line-strong bg-white px-4 text-sm hover:border-ink">Todos</a></li>
            @endif
            @foreach ($chips as $chip)
              <?php $active = $term && $chip->term_id === $term->term_id; ?>
              <li>
                <a href="{{ get_term_link($chip) }}" @if ($active) aria-current="page" @endif
                   class="inline-flex min-h-10 items-center whitespace-nowrap rounded-full border px-4 text-sm transition {{ $active ? 'border-ink bg-ink text-white' : 'border-line-strong bg-white hover:border-ink' }}">
                  {{ $chip->name }}
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      @endif
    </div>
  </section>

  <div class="container-site grid gap-10 py-10 lg:grid-cols-[15rem_1fr] lg:py-14">
    <aside class="hidden lg:block" aria-label="Categorias">
      <div class="sticky top-40 space-y-8">
        @foreach ($topLevel as $top)
          <?php $subs = get_terms(['taxonomy' => 'product_cat', 'parent' => $top->term_id, 'hide_empty' => true]); ?>
          <?php $open = $term && ($term->term_id === $top->term_id || term_is_ancestor_of($top, $term, 'product_cat')); ?>
          <details class="group" @if ($open) open @endif>
            <summary class="flex cursor-pointer list-none items-center justify-between py-1 text-[12px] font-semibold uppercase tracking-[0.16em] {{ $open ? 'text-ink' : 'text-ink-soft' }}">
              <a href="{{ get_term_link($top) }}" class="hover:text-gold">{{ $top->name }}</a>
              @if ($subs) <x-icon name="chevron-down" class="size-4 transition group-open:rotate-180" /> @endif
            </summary>
            @if ($subs)
              <ul class="mt-3 space-y-1.5 border-l border-line pl-4">
                @foreach ($subs as $sub)
                  <li>
                    <a href="{{ get_term_link($sub) }}" class="text-sm {{ $term && $term->term_id === $sub->term_id ? 'font-semibold text-ink' : 'text-muted hover:text-ink' }}">{{ $sub->name }}</a>
                  </li>
                @endforeach
              </ul>
            @endif
          </details>
        @endforeach
      </div>
    </aside>

    <div>
      <?php woocommerce_output_all_notices(); ?>

      @if (woocommerce_product_loop())
        <div class="mb-8 flex items-center justify-between gap-4">
          <p class="text-sm text-muted"><?php woocommerce_result_count(); ?></p>
          <form method="get" class="flex items-center gap-2">
            <label for="orderby" class="hidden text-sm text-muted sm:block">Ordenar por</label>
            <select id="orderby" name="orderby" class="dea-input h-11 w-auto py-0 pr-10 text-sm" onchange="this.form.submit()">
              @foreach ([
                'menu_order' => 'Relevância',
                'date' => 'Mais recentes',
                'popularity' => 'Mais vendidos',
                'price' => 'Menor preço',
                'price-desc' => 'Maior preço',
              ] as $value => $label)
                <option value="{{ $value }}" @selected($orderby === $value)>{{ $label }}</option>
              @endforeach
            </select>
            @foreach ($_GET as $key => $val)
              @if ($key !== 'orderby' && $key !== 'paged' && is_string($val))
                <input type="hidden" name="{{ esc_attr($key) }}" value="{{ esc_attr($val) }}">
              @endif
            @endforeach
          </form>
        </div>

        <?php woocommerce_product_loop_start(); ?>
        @while (have_posts())
          <?php the_post(); ?>
          <?php wc_get_template_part('content', 'product'); ?>
        @endwhile
        <?php woocommerce_product_loop_end(); ?>

        <div class="mt-14"><?php woocommerce_pagination(); ?></div>
      @else
        <div class="rounded-2xl border border-dashed border-line-strong bg-white p-12 text-center">
          <h2 class="font-serif text-2xl">Nenhum produto encontrado</h2>
          <p class="mt-2 text-muted">Tente outra busca ou navegue pelas categorias.</p>
          <a href="{{ wc_get_page_permalink('shop') }}" class="btn-dark mt-6">Ver a loja</a>
        </div>
      @endif
    </div>
  </div>
@endsection
