@php
  /** @var \WC_Product $product */
  $terms = get_the_terms($product->get_id(), 'product_cat') ?: [];
  $label = collect($terms)->first(fn ($t) => $t->parent !== 0) ?? ($terms[0] ?? null);
  $second = \App\dea_product_secondary_image($product);
@endphp
<article class="group relative flex flex-col reveal">
  <a href="{{ $product->get_permalink() }}" class="relative block aspect-square overflow-hidden rounded-2xl bg-white ring-1 ring-line">
    {!! $product->get_image('woocommerce_thumbnail', ['class' => 'h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.03]', 'loading' => 'lazy']) !!}
    {!! $second !!}
    @if ($product->is_on_sale())
      <span class="absolute left-3 top-3 rounded-full bg-wine px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-white">Oferta</span>
    @endif
  </a>
  <div class="mt-4 flex flex-1 flex-col">
    @if ($label)
      <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-muted">{{ $label->name }}</p>
    @endif
    <h3 class="mt-1 font-serif text-xl leading-snug">
      <a href="{{ $product->get_permalink() }}" class="after:absolute after:inset-0 hover:text-gold">{{ $product->get_name() }}</a>
    </h3>
    @if ($price = $product->get_price_html())
      <p class="price mt-auto pt-2 text-[15px] font-semibold text-ink">{!! $price !!}</p>
    @endif
  </div>
</article>
