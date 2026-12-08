<?php
  $latest = wc_get_products(['limit' => 4, 'status' => 'publish', 'orderby' => 'date', 'order' => 'DESC']);
?>
<div class="dea-cart-empty">
  <div class="mx-auto max-w-xl rounded-3xl border border-line bg-sand/60 px-6 py-14 text-center sm:px-12">
    <span class="mx-auto grid size-16 place-items-center rounded-full bg-white text-gold ring-1 ring-line">
      <x-icon name="bag" class="size-7" />
    </span>
    <h2 class="mt-6 font-serif text-3xl text-ink sm:text-4xl">Seu orçamento está vazio</h2>
    <p class="mx-auto mt-3 max-w-md text-ink-soft">Escolha os paramentos e itens que deseja e adicione ao orçamento. Nossa equipe confirma valores, prazos e personalização.</p>
    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
      <a href="{{ wc_get_page_permalink('shop') }}" class="btn-dark">Ver produtos</a>
      <a href="https://api.whatsapp.com/send?l=pt_BR&phone=5511994128100" target="_blank" rel="noopener" class="btn-ghost"><x-icon name="whatsapp" class="size-4" /> Falar no WhatsApp</a>
    </div>
  </div>

  @if ($latest)
    <div class="mt-20">
      <div class="mb-8 flex items-end justify-between gap-4">
        <div>
          <p class="eyebrow">Novidades</p>
          <h2 class="section-title mt-2">Novidades na loja</h2>
        </div>
        <a href="{{ wc_get_page_permalink('shop') }}" class="link-underline hidden text-sm font-medium text-ink sm:inline">Ver todos os produtos</a>
      </div>
      <ul class="grid grid-cols-2 gap-x-5 gap-y-10 lg:grid-cols-4">
        @foreach ($latest as $product)
          <li>@include('partials.product-card', ['product' => $product])</li>
        @endforeach
      </ul>
    </div>
  @endif
</div>
