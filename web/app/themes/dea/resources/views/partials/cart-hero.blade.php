<?php
  $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
  $steps = ['Orçamento', 'Dados e entrega', 'Confirmação'];
?>
<section class="relative overflow-hidden border-b border-line bg-sand/60">
  <div class="container-site flex flex-col gap-8 py-10 lg:flex-row lg:items-end lg:justify-between lg:py-14">
    <div>
      <p class="inline-flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">
        <span class="h-px w-8 bg-gold"></span> Seu pedido
      </p>
      <h1 class="mt-4 font-serif text-5xl leading-none text-ink sm:text-6xl">Orçamento</h1>
      <p class="mt-4 text-ink-soft">
        @if ($count)
          {{ $count }} {{ $count === 1 ? 'item selecionado' : 'itens selecionados' }}. Revise as peças e siga para os dados de entrega.
        @else
          Escolha os paramentos e itens que deseja para montar o seu orçamento.
        @endif
      </p>
    </div>

    @if ($count)
      <ol class="flex items-center gap-2 text-xs font-medium sm:gap-3 sm:text-sm" aria-label="Etapas do pedido">
        @foreach ($steps as $i => $step)
          <li class="flex items-center gap-2 sm:gap-3" @if ($i === 0) aria-current="step" @endif>
            <span class="grid size-8 shrink-0 place-items-center rounded-full font-serif text-base {{ $i === 0 ? 'bg-ink text-gold-soft' : 'border border-line-strong bg-white text-muted' }}">{{ $i + 1 }}</span>
            <span class="{{ $i === 0 ? 'text-ink' : 'hidden text-muted sm:inline' }}">{{ $step }}</span>
          </li>
          @if (! $loop->last)<li aria-hidden="true" class="h-px w-5 bg-line-strong sm:w-10"></li>@endif
        @endforeach
      </ol>
    @endif
  </div>
</section>
