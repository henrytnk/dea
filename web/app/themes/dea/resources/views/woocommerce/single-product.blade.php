@extends('layouts.app')

@section('content')
  @while (have_posts())
    <?php
      the_post();
      global $product;
      $product = wc_get_product(get_the_ID());
      $imageIds = array_values(array_filter(array_merge([$product->get_image_id()], $product->get_gallery_image_ids())));
      $related = array_filter(array_map('wc_get_product', wc_get_related_products($product->get_id(), 4)));
      $attrs = collect($product->get_attributes())->filter(fn ($a) => $a->get_visible() && ! $a->get_variation());
      $waText = rawurlencode('Olá! Tenho interesse no produto '.$product->get_name().($product->get_sku() ? ' ('.$product->get_sku().')' : '').': '.$product->get_permalink());
      $waUrl = 'https://api.whatsapp.com/send?l=pt_BR&phone=5511994128100&text='.$waText;
      $terms = get_the_terms($product->get_id(), 'product_cat') ?: [];
      $mainCat = collect($terms)->first(fn ($t) => $t->parent !== 0) ?? ($terms[0] ?? null);
      $isVestment = collect($terms)->contains(fn ($t) => $t->slug === 'paramentos' || term_is_ancestor_of(get_term_by('slug', 'paramentos', 'product_cat'), $t, 'product_cat'));
      $priceHtml = $product->get_price_html();
    ?>

    <div class="border-b border-line bg-sand/50">
      <div class="container-site py-4">
        <?php woocommerce_breadcrumb(); ?>
      </div>
    </div>
    <div class="container-site"><?php woocommerce_output_all_notices(); ?></div>

    <div id="product-{{ get_the_ID() }}" <?php wc_product_class('container-site grid gap-10 py-10 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)] lg:gap-16 lg:py-14 xl:gap-20', $product); ?>>

      {{-- Gallery --}}
      <div class="lg:sticky lg:top-36 lg:self-start" data-gallery>
        <div class="flex flex-col-reverse gap-4 lg:flex-row">
          @if (count($imageIds) > 1)
            <div class="flex gap-3 overflow-x-auto lg:max-h-[640px] lg:w-20 lg:flex-col lg:overflow-y-auto" role="tablist" aria-label="Fotos do produto">
              @foreach ($imageIds as $i => $id)
                <button type="button" data-gallery-thumb="{{ $i }}" role="tab" aria-selected="{{ $i ? 'false' : 'true' }}" aria-label="Ver foto {{ $i + 1 }}"
                        class="dea-thumb size-20 shrink-0 overflow-hidden rounded-xl bg-white ring-1 ring-line transition">
                  {!! wp_get_attachment_image($id, 'thumbnail', false, ['class' => 'h-full w-full object-cover', 'alt' => '']) !!}
                </button>
              @endforeach
            </div>
          @endif

          <div class="relative flex-1 overflow-hidden rounded-[28px] bg-white ring-1 ring-line">
            <div class="aspect-[4/5] sm:aspect-square lg:aspect-[4/5]">
              @foreach ($imageIds as $i => $id)
                <a href="{{ wp_get_attachment_url($id) }}" target="_blank" rel="noopener" data-gallery-slide class="{{ $i ? 'hidden' : 'block' }} h-full cursor-zoom-in p-6 sm:p-10" aria-label="Abrir foto ampliada">
                  {!! wp_get_attachment_image($id, 'full', false, ['class' => 'h-full w-full object-contain', 'loading' => $i ? 'lazy' : 'eager', 'alt' => $product->get_name()]) !!}
                </a>
              @endforeach
            </div>

            <div class="pointer-events-none absolute inset-x-5 top-5 flex items-start justify-between">
              <div class="flex flex-col gap-2">
                @if ($product->is_on_sale())
                  <span class="rounded-full bg-wine px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-white">Oferta</span>
                @endif
                @if ($isVestment)
                  <span class="rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-ink ring-1 ring-line backdrop-blur">Confecção própria</span>
                @endif
              </div>
            </div>

            @if (count($imageIds) > 1)
              <div class="absolute inset-x-5 bottom-5 flex items-center justify-between">
                <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-medium text-ink-soft ring-1 ring-line backdrop-blur"><span data-gallery-current>1</span> / {{ count($imageIds) }}</span>
                <div class="flex gap-2">
                  <button type="button" data-gallery-prev class="grid size-11 place-items-center rounded-full bg-white text-ink shadow-md ring-1 ring-line transition hover:bg-ink hover:text-white" aria-label="Foto anterior"><x-icon name="chevron-left" /></button>
                  <button type="button" data-gallery-next class="grid size-11 place-items-center rounded-full bg-white text-ink shadow-md ring-1 ring-line transition hover:bg-ink hover:text-white" aria-label="Próxima foto"><x-icon name="chevron-right" /></button>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>

      {{-- Summary --}}
      <div class="min-w-0">
        @if ($mainCat)
          <a href="{{ get_term_link($mainCat) }}" class="eyebrow inline-flex items-center gap-2 hover:text-ink">
            <span class="h-px w-6 bg-gold-soft"></span>{{ $mainCat->name }}
          </a>
        @endif
        <h1 class="mt-4 font-serif text-[2.6rem] leading-[1.02] text-ink sm:text-[3.4rem]">{{ $product->get_name() }}</h1>

        <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-muted">
          @if ($product->get_sku())
            <span class="uppercase tracking-[0.18em]">Ref. {{ $product->get_sku() }}</span>
          @endif
          @if ($product->is_in_stock())
            <span class="inline-flex items-center gap-1.5"><span class="size-1.5 rounded-full bg-success"></span> Disponível para encomenda</span>
          @endif
        </div>

        @if ($priceHtml)
          <div class="mt-8 flex flex-wrap items-end gap-x-4 gap-y-1">
            <p class="price font-serif text-[2.4rem] leading-none text-ink">{!! $priceHtml !!}</p>
            <p class="pb-1 text-sm text-muted">Desconto à vista e parcelamento no orçamento</p>
          </div>
        @else
          <p class="mt-8 font-serif text-2xl text-ink">Preço sob consulta</p>
        @endif

        @if ($short = $product->get_short_description())
          <div class="dea-short mt-8 rounded-2xl border-l-2 border-gold-soft bg-sand/70 px-5 py-4 text-[14.5px] leading-relaxed text-ink-soft">
            {!! apply_filters('woocommerce_short_description', $short) !!}
          </div>
        @endif

        <div id="comprar" class="dea-buy mt-8 rounded-3xl border border-line bg-white p-6 shadow-[0_24px_48px_-32px_rgba(14,23,72,.35)] sm:p-7">
          <?php woocommerce_template_single_add_to_cart(); ?>

          {{-- Custom quote, same as the live site: sends the product name to the quote form --}}
          @if ($quotePage = get_page_by_path('orcamento-produto-personalizado'))
            <form action="{{ get_permalink($quotePage) }}" method="post" class="mt-4">
              <input type="hidden" name="title-prod" value="{{ $product->get_name() }}">
              <button type="submit" class="btn-ghost w-full border-ink text-ink hover:bg-ink hover:text-white">Solicitar orçamento</button>
            </form>
          @endif

          <div class="mt-3 grid grid-cols-[1fr_auto] gap-3">
            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-ghost w-full normal-case tracking-normal">
              <x-icon name="whatsapp" class="size-5 text-[#1f8f4e]" /> <span class="sm:hidden">Dúvidas? WhatsApp</span><span class="hidden sm:inline">Tirar dúvidas no WhatsApp</span>
            </a>
            @if (shortcode_exists('yith_wcwl_add_to_wishlist'))
              <div class="dea-wish">{!! do_shortcode('[yith_wcwl_add_to_wishlist]') !!}</div>
            @endif
          </div>
        </div>

        <ul class="mt-6 grid grid-cols-3 divide-x divide-line rounded-2xl border border-line text-center text-[12px] leading-snug text-ink-soft">
          <li class="flex flex-col items-center gap-2 px-3 py-4"><x-icon name="scissors" class="size-5 text-gold" /> Confecção própria</li>
          <li class="flex flex-col items-center gap-2 px-3 py-4"><x-icon name="truck" class="size-5 text-gold" /> Envio para todo o Brasil e exterior</li>
          <li class="flex flex-col items-center gap-2 px-3 py-4"><x-icon name="shield" class="size-5 text-gold" /> Orçamento sem compromisso</li>
        </ul>

        <div class="mt-8 divide-y divide-line border-y border-line">
          @if (trim(get_the_content()))
            <details class="group" open>
              <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between font-serif text-xl text-ink">Descrição <x-icon name="plus" class="size-5 text-gold transition group-open:rotate-45" /></summary>
              <div class="prose-dea pb-6 text-[15px]"><?php the_content(); ?></div>
            </details>
          @endif

          @if ($attrs->isNotEmpty() || $product->has_weight() || $product->has_dimensions())
            <details class="group">
              <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between font-serif text-xl text-ink">Detalhes do produto <x-icon name="plus" class="size-5 text-gold transition group-open:rotate-45" /></summary>
              <dl class="mb-6 divide-y divide-line rounded-xl border border-line text-sm">
                @foreach ($attrs as $attr)
                  <div class="grid grid-cols-[9rem_1fr] gap-4 px-4 py-3"><dt class="text-muted">{{ wc_attribute_label($attr->get_name()) }}</dt><dd class="text-ink">{{ $product->get_attribute($attr->get_name()) }}</dd></div>
                @endforeach
                @if ($product->has_weight())
                  <div class="grid grid-cols-[9rem_1fr] gap-4 px-4 py-3"><dt class="text-muted">Peso</dt><dd class="text-ink">{{ wc_format_weight($product->get_weight()) }}</dd></div>
                @endif
                @if ($product->has_dimensions())
                  <div class="grid grid-cols-[9rem_1fr] gap-4 px-4 py-3"><dt class="text-muted">Dimensões</dt><dd class="text-ink">{{ wc_format_dimensions($product->get_dimensions(false)) }}</dd></div>
                @endif
              </dl>
            </details>
          @endif

          <details class="group">
            <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between font-serif text-xl text-ink">Prazo e envio <x-icon name="plus" class="size-5 text-gold transition group-open:rotate-45" /></summary>
            <div class="prose-dea pb-6 text-[15px]">
              <p>Nossas peças são feitas sob medida. Quando o produto não é personalizado, o prazo de confecção varia entre 7 e 20 dias, conforme a peça. O prazo exato é informado no orçamento.</p>
              <p>O envio é feito por Sedex ou PAC, à sua escolha, ou por transportadora para grandes quantidades.</p>
            </div>
          </details>

          @if ($isVestment)
            <details class="group">
              <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between font-serif text-xl text-ink">Medidas e cuidados <x-icon name="plus" class="size-5 text-gold transition group-open:rotate-45" /></summary>
              <div class="grid gap-3 pb-6 sm:grid-cols-2">
                <a href="{{ home_url('/tabela-de-medidas/') }}" class="flex items-center gap-3 rounded-xl border border-line p-4 text-sm text-ink transition hover:border-gold-soft hover:bg-sand">
                  <x-icon name="ruler" class="size-5 text-gold" /> Tabela de medidas <x-icon name="arrow-right" class="ml-auto size-4 text-muted" />
                </a>
                <a href="{{ home_url('/modo-de-lavar/') }}" class="flex items-center gap-3 rounded-xl border border-line p-4 text-sm text-ink transition hover:border-gold-soft hover:bg-sand">
                  <x-sacred-icon name="lavar" class="size-5 text-gold" /> Modo de lavar <x-icon name="arrow-right" class="ml-auto size-4 text-muted" />
                </a>
              </div>
            </details>
          @endif
        </div>
      </div>
    </div>

    {{-- Personalization band --}}
    @if ($isVestment)
      <section class="container-site pb-16">
        <div class="relative overflow-hidden rounded-[28px] bg-navy px-8 py-12 text-white sm:px-12 lg:flex lg:items-center lg:justify-between lg:gap-12">
          <x-sacred-icon name="casula" class="pointer-events-none absolute -right-10 -top-10 size-72 text-white/[0.04]" />
          <div class="relative max-w-2xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Personalização</p>
            <h2 class="mt-3 font-serif text-3xl leading-tight text-white sm:text-4xl">Quer este modelo com outro tecido, cor ou bordado?</h2>
            <p class="mt-3 text-white/70">Desenvolvemos bordados e adaptações para a sua paróquia, ordenação ou data festiva.</p>
          </div>
          <div class="relative mt-8 flex flex-col gap-3 sm:flex-row lg:mt-0 lg:shrink-0">
            <a href="{{ home_url('/personalizacao-casula/') }}" class="btn-gold">Montagem Express</a>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn border border-white/25 text-white hover:bg-white hover:text-ink"><x-icon name="whatsapp" class="size-4" /> Falar com a equipe</a>
          </div>
        </div>
      </section>
    @endif

    @if ($related)
      <section class="border-t border-line py-16 lg:py-20">
        <div class="container-site">
          <div class="mb-10 flex items-end justify-between gap-4">
            <div>
              <p class="eyebrow">Veja também</p>
              <h2 class="section-title mt-2">Você também pode gostar</h2>
            </div>
            @if ($mainCat)
              <a href="{{ get_term_link($mainCat) }}" class="link-underline hidden text-sm font-medium text-ink sm:inline">Ver mais em {{ $mainCat->name }}</a>
            @endif
          </div>
          <ul class="grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 lg:grid-cols-4">
            @foreach ($related as $item)
              <li>@include('partials.product-card', ['product' => $item])</li>
            @endforeach
          </ul>
        </div>
      </section>
    @endif

    {{-- Mobile buy bar --}}
    <div data-buybar class="fixed inset-x-0 bottom-0 z-40 translate-y-full border-t border-line bg-white/95 px-4 py-3 shadow-[0_-12px_24px_-16px_rgba(14,23,72,.3)] backdrop-blur transition duration-300 lg:hidden">
      <div class="flex items-center gap-3">
        <div class="min-w-0 flex-1">
          <p class="truncate text-xs text-muted">{{ $product->get_name() }}</p>
          @if ($priceHtml)<p class="price truncate text-base font-semibold text-ink">{!! $priceHtml !!}</p>@endif
        </div>
        <a href="#comprar" class="btn-dark shrink-0 px-5">Comprar</a>
      </div>
    </div>

    <?php do_action('woocommerce_after_single_product'); ?>
  @endwhile
@endsection
