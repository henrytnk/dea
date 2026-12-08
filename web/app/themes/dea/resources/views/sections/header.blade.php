@php
  $accountUrl = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/conta/');
  $cartUrl = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/orcamento/');
@endphp

{{-- Utility bar --}}
<div class="bg-navy text-[12px] text-white/80">
  <div class="container-site flex h-10 items-center justify-between gap-4">
    <div class="flex items-center gap-5 overflow-hidden">
      <a href="{{ $contacts['sac']['whatsapp'] }}" target="_blank" rel="noopener" class="hidden items-center gap-1.5 hover:text-white sm:flex">
        <x-icon name="whatsapp" class="size-4 text-gold-soft" />
        <span class="hidden lg:inline">{{ $contacts['sac']['label'] }}:</span> {{ $contacts['sac']['phone'] }} <span class="text-white/50">(SAC)</span>
      </a>
      <a href="{{ $contacts['brasil']['whatsapp'] }}" target="_blank" rel="noopener" class="flex items-center gap-1.5 hover:text-white">
        <x-icon name="whatsapp" class="size-4 text-gold-soft" />
        <span class="hidden lg:inline">{{ $contacts['brasil']['label'] }}:</span> {{ $contacts['brasil']['phone'] }}
      </a>
    </div>
    <div class="flex items-center gap-4">
      <a href="{{ home_url('/vendas-para-exportacao/') }}" class="hidden items-center gap-1.5 hover:text-white md:flex">
        <x-icon name="globe" class="size-4" /> Vendas para Exportação
      </a>
      <a href="{{ $contacts['facebook'] }}" target="_blank" rel="noopener" class="hover:text-white" aria-label="Facebook"><x-icon name="facebook" class="size-4" /></a>
      <a href="{{ $contacts['instagram'] }}" target="_blank" rel="noopener" class="hover:text-white" aria-label="Instagram"><x-icon name="instagram" class="size-4" /></a>
    </div>
  </div>
</div>

<header class="sticky top-0 z-50 border-b border-line bg-ivory/95 backdrop-blur supports-[backdrop-filter]:bg-ivory/85" data-header>
  <div class="container-site flex h-[72px] items-center gap-4 lg:h-20">
    <button type="button" class="-ml-2 grid size-11 place-items-center rounded-full hover:bg-sand lg:hidden" data-drawer-open aria-controls="mobile-menu" aria-expanded="false" aria-label="Abrir menu">
      <x-icon name="menu" class="size-6" />
    </button>

    <a href="{{ home_url('/') }}" class="flex shrink-0 flex-col leading-none" aria-label="{{ $siteName }} – página inicial">
      @if (has_custom_logo())
        {!! wp_get_attachment_image(get_theme_mod('custom_logo'), 'medium', false, ['class' => 'h-10 w-auto lg:h-12']) !!}
      @else
        <span class="font-serif text-[26px] font-semibold tracking-tight lg:text-[30px]">D<span class="text-gold">&amp;</span>A</span>
        <span class="mt-0.5 text-[9px] font-semibold uppercase tracking-[0.42em] text-muted">Paramentos</span>
      @endif
    </a>

    <form role="search" method="get" action="{{ home_url('/') }}" class="relative mx-auto hidden w-full max-w-md md:block">
      <label for="header-search" class="sr-only">Buscar produtos</label>
      <input id="header-search" type="search" name="s" value="{{ get_search_query() }}" placeholder="Buscar casulas, estolas, cálices…"
             class="h-11 w-full rounded-full border border-line-strong bg-white pl-11 pr-4 text-sm outline-none transition focus:border-ink focus:ring-2 focus:ring-gold/30">
      <input type="hidden" name="post_type" value="product">
      <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted" />
    </form>

    <div class="ml-auto flex items-center gap-1 md:ml-0">
      <a href="{{ home_url('/?s=&post_type=product') }}" class="grid size-11 place-items-center rounded-full hover:bg-sand md:hidden" aria-label="Buscar">
        <x-icon name="search" />
      </a>
      <a href="{{ $accountUrl }}" class="grid size-11 place-items-center rounded-full hover:bg-sand" aria-label="Entrar / Cadastrar">
        <x-icon name="user" />
      </a>
      <a href="{{ home_url('/wishlist/') }}" class="hidden size-11 place-items-center rounded-full hover:bg-sand sm:grid" aria-label="Lista de desejos">
        <x-icon name="heart" />
      </a>
      <a href="{{ $cartUrl }}" class="relative grid size-11 place-items-center rounded-full hover:bg-sand" aria-label="Orçamento ({{ $cartCount }} itens)">
        <x-icon name="bag" />
        <span class="dea-cart-count absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-gold px-1 text-[10px] font-bold text-white {{ $cartCount ? '' : 'hidden' }}">{{ $cartCount }}</span>
      </a>
    </div>
  </div>

  {{-- Desktop navigation with mega menus --}}
  @if ($primaryMenu)
    <nav class="hidden border-t border-line lg:block" aria-label="Principal">
      <ul class="container-site flex items-center justify-center gap-1">
        @foreach ($primaryMenu as $item)
          <?php
            $kids = $item['children'];
            $hasGroups = collect($kids)->contains(fn ($c) => ! empty($c['children']));
            $cols = count($kids) > 12 ? 'grid-cols-3' : 'grid-cols-2';
          ?>
          <li class="group static">
            <a href="{{ $item['url'] ?? '#' }}"
               class="relative flex h-12 items-center gap-1 whitespace-nowrap px-2.5 text-[11.5px] font-semibold uppercase tracking-[0.14em] text-ink-soft transition-colors hover:text-ink group-hover:text-ink xl:px-4 xl:text-[12px] {{ $item['active'] ? 'text-ink' : '' }}"
               @if ($kids) aria-haspopup="true" @endif>
              {{ $item['title'] }}
              @if ($kids) <x-icon name="chevron-down" class="size-3.5 text-gold transition duration-200 group-hover:rotate-180" /> @endif
              <span class="absolute inset-x-2.5 bottom-0 h-0.5 origin-center scale-x-0 rounded-full bg-gold-soft transition duration-300 group-hover:scale-x-100 xl:inset-x-4 {{ $item['active'] ? 'scale-x-100' : '' }}"></span>
            </a>

            @if ($kids)
              <div class="invisible absolute inset-x-0 top-full -translate-y-1 border-t border-line bg-white opacity-0 shadow-[0_24px_48px_-24px_rgba(14,23,72,.25)] transition duration-200 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-hover:delay-75">
                <div class="container-site grid gap-12 py-10 {{ $item['featured'] ? 'grid-cols-[1fr_auto]' : '' }}">
                  <div class="min-w-0">
                    <div class="mb-7 flex items-end justify-between gap-6 border-b border-line pb-5">
                      <div>
                        <p class="eyebrow">{{ $item['slug'] === 'nossas-lojas' ? 'Visite-nos' : 'Departamento' }}</p>
                        <p class="mt-1 font-serif text-3xl leading-none text-ink">{{ $item['title'] }}</p>
                      </div>
                      @if ($item['url'])
                        <a href="{{ $item['url'] }}" class="group/all inline-flex items-center gap-2 text-[12px] font-semibold uppercase tracking-[0.14em] text-ink hover:text-gold">
                          Ver tudo <x-icon name="arrow-right" class="size-4 transition group-hover/all:translate-x-1" />
                        </a>
                      @endif
                    </div>

                    @if ($hasGroups)
                      <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1.6fr)] gap-12">
                        @foreach ($kids as $col)
                          <?php $isYears = collect($col['children'])->every(fn ($l) => $l['icon'] === 'calendario'); ?>
                          <div>
                            <p class="mb-4 text-[11px] font-semibold uppercase tracking-[0.2em] text-muted">{{ $col['title'] }}</p>
                            @if ($isYears)
                              <ul class="grid grid-cols-2 gap-2">
                                @foreach ($col['children'] as $link)
                                  <li>
                                    <a href="{{ $link['url'] }}" class="flex items-center gap-2.5 rounded-xl border border-line px-3 py-2.5 text-sm text-ink-soft transition hover:border-gold-soft hover:bg-sand hover:text-ink">
                                      <x-sacred-icon name="calendario" class="size-5 shrink-0 text-gold" />
                                      {{ str_replace('Coleção ', '', $link['title']) }}
                                    </a>
                                  </li>
                                @endforeach
                              </ul>
                            @else
                              <ul class="grid grid-cols-2 gap-x-6 gap-y-1">
                                @foreach ($col['children'] as $link)
                                  <li>@include('partials.mega-link', ['link' => $link])</li>
                                @endforeach
                              </ul>
                            @endif
                          </div>
                        @endforeach
                      </div>
                    @else
                      <ul class="grid {{ $cols }} gap-x-6 gap-y-1">
                        @foreach ($kids as $link)
                          <li>@include('partials.mega-link', ['link' => $link])</li>
                        @endforeach
                      </ul>
                    @endif
                  </div>

                  @if ($item['featured'])
                    <div class="flex gap-5 border-l border-line pl-12">
                      @foreach ($item['featured'] as $card)
                        <a href="{{ $card['url'] }}" class="group/card block w-[190px] xl:w-[220px]">
                          <span class="block aspect-[4/5] overflow-hidden rounded-2xl bg-sand ring-1 ring-line">{!! $card['image'] !!}</span>
                          <span class="mt-4 block text-[10.5px] font-semibold uppercase tracking-[0.2em] text-gold">{{ $card['eyebrow'] }}</span>
                          <span class="mt-1 block font-serif text-lg leading-snug text-ink underline decoration-gold-soft/50 underline-offset-4 transition group-hover/card:decoration-gold">{{ $card['label'] }}</span>
                        </a>
                      @endforeach
                    </div>
                  @endif
                </div>
              </div>
            @endif
          </li>
        @endforeach
      </ul>
    </nav>
  @endif
</header>

{{-- Mobile drawer --}}
<div id="mobile-menu" class="fixed inset-0 z-[60] hidden lg:hidden" data-drawer role="dialog" aria-modal="true" aria-label="Menu">
  <div class="absolute inset-0 bg-ink/40" data-drawer-close></div>
  <div class="absolute inset-y-0 left-0 flex w-[88%] max-w-sm flex-col bg-ivory shadow-2xl">
    <div class="flex h-16 items-center justify-between border-b border-line px-4">
      <span class="font-serif text-2xl font-semibold">D<span class="text-gold">&amp;</span>A</span>
      <button type="button" class="grid size-11 place-items-center rounded-full hover:bg-sand" data-drawer-close aria-label="Fechar menu"><x-icon name="close" class="size-6" /></button>
    </div>
    <form role="search" method="get" action="{{ home_url('/') }}" class="relative px-4 pt-4">
      <label for="drawer-search" class="sr-only">Buscar produtos</label>
      <input id="drawer-search" type="search" name="s" placeholder="Buscar produtos…" class="dea-input pl-11">
      <input type="hidden" name="post_type" value="product">
      <x-icon name="search" class="pointer-events-none absolute left-8 top-[calc(50%+8px)] size-4 -translate-y-1/2 text-muted" />
    </form>
    <nav class="flex-1 overflow-y-auto px-2 py-4" aria-label="Principal (celular)">
      @foreach ($primaryMenu as $item)
        @if ($item['children'])
          <details class="group border-b border-line">
            <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between px-3 text-sm font-semibold uppercase tracking-wider">
              {{ $item['title'] }} <x-icon name="chevron-down" class="size-4 transition group-open:rotate-180" />
            </summary>
            <div class="pb-3">
              @if ($item['url'])<a href="{{ $item['url'] }}" class="flex min-h-11 items-center gap-2 px-2 text-sm font-semibold text-gold">Ver tudo em {{ $item['title'] }} <x-icon name="arrow-right" class="size-4" /></a>@endif
              @foreach ($item['children'] as $col)
                @if ($col['children'])
                  <p class="px-3 pb-1 pt-3 text-[11px] font-semibold uppercase tracking-[0.2em] text-muted">{{ $col['title'] }}</p>
                  <div class="grid grid-cols-2 gap-1 px-1">
                    @foreach ($col['children'] as $link)
                      <a href="{{ $link['url'] }}" class="flex min-h-11 items-center gap-2 rounded-lg px-2 text-sm text-ink-soft active:bg-sand">
                        <x-sacred-icon :name="$link['icon']" class="size-5 shrink-0 text-gold" /> <span class="leading-tight">{{ str_replace('Coleção ', '', $link['title']) }}</span>
                      </a>
                    @endforeach
                  </div>
                @else
                  <a href="{{ $col['url'] }}" class="flex min-h-12 items-center gap-3 rounded-lg px-2 text-sm text-ink-soft active:bg-sand">
                    <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-sand text-gold ring-1 ring-line"><x-sacred-icon :name="$col['icon']" class="size-5" /></span>
                    {{ $col['title'] }}
                  </a>
                @endif
              @endforeach
              @if ($item['featured'])
                <div class="mt-4 grid grid-cols-2 gap-3 px-2">
                  @foreach ($item['featured'] as $card)
                    <a href="{{ $card['url'] }}" class="group/card block">
                      <span class="block aspect-[4/5] overflow-hidden rounded-xl bg-sand ring-1 ring-line">{!! $card['image'] !!}</span>
                      <span class="mt-2 block text-[10px] font-semibold uppercase tracking-[0.18em] text-gold">{{ $card['eyebrow'] }}</span>
                      <span class="block font-serif text-base leading-snug text-ink">{{ $card['label'] }}</span>
                    </a>
                  @endforeach
                </div>
              @endif
            </div>
          </details>
        @else
          <a href="{{ $item['url'] }}" class="flex min-h-12 items-center border-b border-line px-3 text-sm font-semibold uppercase tracking-wider">{{ $item['title'] }}</a>
        @endif
      @endforeach
    </nav>
    <div class="space-y-2 border-t border-line p-4 text-sm">
      <a href="{{ $contacts['brasil']['whatsapp'] }}" class="flex items-center gap-2"><x-icon name="whatsapp" class="size-4 text-gold" /> {{ $contacts['brasil']['phone'] }} · Vendas Brasil</a>
      <a href="{{ $contacts['sac']['whatsapp'] }}" class="flex items-center gap-2"><x-icon name="whatsapp" class="size-4 text-gold" /> {{ $contacts['sac']['phone'] }} · SAC</a>
    </div>
  </div>
</div>
