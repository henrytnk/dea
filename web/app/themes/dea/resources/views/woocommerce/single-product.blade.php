@extends('layouts.app')

@section('content')
  @while (have_posts())
    @php
      the_post();
      global $product;
      $product = wc_get_product(get_the_ID());
      $imageIds = array_values(array_filter(array_merge([$product->get_image_id()], $product->get_gallery_image_ids())));
      $related = array_filter(array_map('wc_get_product', wc_get_related_products($product->get_id(), 4)));
      $attrs = collect($product->get_attributes())->filter(fn ($a) => $a->get_visible() && ! $a->get_variation());
      $waText = rawurlencode('Olá! Tenho interesse no produto '.$product->get_name().($product->get_sku() ? ' ('.$product->get_sku().')' : '').': '.$product->get_permalink());
    @endphp

    <div class="container-site pt-6">
      <?php woocommerce_breadcrumb(); ?>
      <?php woocommerce_output_all_notices(); ?>
    </div>

    <div id="product-{{ get_the_ID() }}" <?php wc_product_class('container-site grid gap-10 py-8 lg:grid-cols-[1.15fr_1fr] lg:gap-16 lg:py-12', $product); ?>>
      {{-- Gallery --}}
      <div class="lg:sticky lg:top-36 lg:self-start" data-gallery>
        <div class="relative aspect-square overflow-hidden rounded-3xl bg-white ring-1 ring-line">
          @foreach ($imageIds as $i => $id)
            <div data-gallery-slide class="{{ $i ? 'hidden' : '' }} h-full">
              {!! wp_get_attachment_image($id, 'full', false, ['class' => 'h-full w-full object-contain', 'loading' => $i ? 'lazy' : 'eager', 'alt' => $product->get_name()]) !!}
            </div>
          @endforeach
          @if ($product->is_on_sale())
            <span class="absolute left-4 top-4 rounded-full bg-wine px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-white">Oferta</span>
          @endif
        </div>
        @if (count($imageIds) > 1)
          <div class="mt-4 flex gap-3" role="tablist" aria-label="Fotos do produto">
            @foreach ($imageIds as $i => $id)
              <button type="button" data-gallery-thumb="{{ $i }}" role="tab" aria-selected="{{ $i ? 'false' : 'true' }}" aria-label="Foto {{ $i + 1 }}"
                      class="size-20 overflow-hidden rounded-xl bg-white ring-1 transition {{ $i ? 'ring-line opacity-70 hover:opacity-100' : 'ring-2 ring-ink' }}">
                {!! wp_get_attachment_image($id, 'thumbnail', false, ['class' => 'h-full w-full object-cover', 'alt' => '']) !!}
              </button>
            @endforeach
          </div>
        @endif
      </div>

      {{-- Summary --}}
      <div>
        @php $cats = wc_get_product_category_list($product->get_id(), ' · '); @endphp
        @if ($cats)<p class="eyebrow [&_a:hover]:text-ink">{!! $cats !!}</p>@endif
        <h1 class="mt-3 font-serif text-4xl leading-[1.05] sm:text-5xl">{{ $product->get_name() }}</h1>
        @if ($product->get_sku())
          <p class="mt-3 text-xs uppercase tracking-widest text-muted">Ref. {{ $product->get_sku() }}</p>
        @endif

        @if ($price = $product->get_price_html())
          <p class="price mt-6 text-2xl font-semibold">{!! $price !!}</p>
        @endif

        @if ($short = $product->get_short_description())
          <div class="prose-dea mt-6 border-t border-line pt-6 text-[15px]">{!! apply_filters('woocommerce_short_description', $short) !!}</div>
        @endif

        <div class="dea-buy mt-8">
          <?php woocommerce_template_single_add_to_cart(); ?>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-3">
          <a href="https://api.whatsapp.com/send?l=pt_BR&phone=5511994128100&text={{ $waText }}" target="_blank" rel="noopener" class="btn-ghost flex-1">
            <x-icon name="whatsapp" class="size-4" /> Tirar dúvidas no WhatsApp
          </a>
          @if (shortcode_exists('yith_wcwl_add_to_wishlist'))
            <div class="px-2">{!! do_shortcode('[yith_wcwl_add_to_wishlist]') !!}</div>
          @endif
        </div>

        <ul class="mt-8 grid gap-3 rounded-2xl bg-sand/70 p-5 text-sm sm:grid-cols-2">
          <li class="flex items-center gap-3"><x-icon name="truck" class="size-5 text-gold" /> Envio para todo o Brasil e exterior</li>
          <li class="flex items-center gap-3"><x-icon name="scissors" class="size-5 text-gold" /> Confecção própria</li>
          <li class="flex items-center gap-3"><x-icon name="ruler" class="size-5 text-gold" /> <a href="{{ home_url('/tabela-de-medidas/') }}" class="link-underline">Tabela de medidas</a></li>
          <li class="flex items-center gap-3"><x-icon name="sparkle" class="size-5 text-gold" /> <a href="{{ home_url('/modo-de-lavar/') }}" class="link-underline">Modo de lavar</a></li>
        </ul>

        <div class="mt-8 divide-y divide-line border-y border-line">
          @if (trim(get_the_content()))
            <details class="group" open>
              <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between text-sm font-semibold uppercase tracking-wider">Descrição <x-icon name="chevron-down" class="size-4 transition group-open:rotate-180" /></summary>
              <div class="prose-dea pb-6"><?php the_content(); ?></div>
            </details>
          @endif
          @if ($attrs->isNotEmpty() || $product->has_weight())
            <details class="group">
              <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between text-sm font-semibold uppercase tracking-wider">Informações <x-icon name="chevron-down" class="size-4 transition group-open:rotate-180" /></summary>
              <dl class="grid grid-cols-[8rem_1fr] gap-y-2 pb-6 text-sm">
                @foreach ($attrs as $attr)
                  <dt class="text-muted">{{ wc_attribute_label($attr->get_name()) }}</dt>
                  <dd>{{ $product->get_attribute($attr->get_name()) }}</dd>
                @endforeach
                @if ($product->has_weight())
                  <dt class="text-muted">Peso</dt><dd>{{ wc_format_weight($product->get_weight()) }}</dd>
                @endif
              </dl>
            </details>
          @endif
        </div>
      </div>
    </div>

    @if ($related)
      <section class="border-t border-line bg-white py-16">
        <div class="container-site">
          <div class="mb-10 flex items-end justify-between">
            <h2 class="section-title">Veja também</h2>
          </div>
          <ul class="grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 lg:grid-cols-4">
            @foreach ($related as $item)
              <li>@include('partials.product-card', ['product' => $item])</li>
            @endforeach
          </ul>
        </div>
      </section>
    @endif

    <?php do_action('woocommerce_after_single_product'); ?>
  @endwhile
@endsection
