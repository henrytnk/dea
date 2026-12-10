<?php
  $active = $active ?? 0;
  $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
  $steps = [['Orçamento', wc_get_cart_url()], ['Dados e entrega', null], ['Confirmação', null]];
  $title = $title ?? 'Orçamento';
  $lead = $lead ?? ($count
    ? $count.($count === 1 ? ' item selecionado' : ' itens selecionados').'. Revise as peças e siga para os dados de entrega.'
    : 'Escolha os paramentos e itens que deseja para montar o seu orçamento.');
?>
<section class="relative overflow-hidden border-b border-line bg-sand/60">
  <div class="container-site flex flex-col gap-8 py-10 lg:flex-row lg:items-end lg:justify-between lg:py-14">
    <div>
      <p class="inline-flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.24em] text-gold">
        <span class="h-px w-8 bg-gold"></span> Seu pedido
      </p>
      <h1 class="mt-4 font-serif text-5xl leading-none text-ink sm:text-6xl">{{ $title }}</h1>
      <p class="mt-4 max-w-xl text-ink-soft">{{ $lead }}</p>
    </div>

    @if ($count)
      <ol class="flex items-center gap-2 text-xs font-medium sm:gap-3 sm:text-sm" aria-label="Etapas do pedido">
        @foreach ($steps as $i => [$step, $url])
          <?php $done = $i < $active; $current = $i === $active; ?>
          <li class="flex items-center gap-2 sm:gap-3" @if ($current) aria-current="step" @endif>
            @if ($done && $url)<a href="{{ $url }}" class="flex items-center gap-2 sm:gap-3 hover:text-gold">@endif
            <span class="grid size-8 shrink-0 place-items-center rounded-full font-sans text-sm font-semibold tabular-nums lining-nums {{ $current ? 'bg-ink text-white' : ($done ? 'bg-gold-soft text-navy' : 'border border-line-strong bg-white text-ink-soft') }}">
              @if ($done)<x-icon name="check" class="size-4" />@else{{ $i + 1 }}@endif
            </span>
            <span class="whitespace-nowrap {{ $current ? 'text-ink' : ($done ? 'hidden text-ink-soft sm:inline' : 'hidden text-muted sm:inline') }}">{{ $step }}</span>
            @if ($done && $url)</a>@endif
          </li>
          @if (! $loop->last)<li aria-hidden="true" class="h-px w-5 sm:w-10 {{ $done ? 'bg-gold-soft' : 'bg-line-strong' }}"></li>@endif
        @endforeach
      </ol>
    @endif
  </div>
</section>
