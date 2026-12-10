@extends('layouts.app')

<?php
  $wc = function_exists('wc_get_products');
  $uploads = 'https://www.deaparamentos.com.br/wp-content/uploads/';
  $newCollection = $wc ? get_term_by('slug', 'colecao-2026-2027', 'product_cat') : null;
  $newest = $wc ? \App\dea_products_in('colecao-2026-2027', 10) : [];
  $metais = $wc ? \App\dea_products_in('metais', 4) : [];
  $heroProducts = $wc ? \App\dea_products_in('casulas', 3) : [];
  $types = collect(['casulas', 'casulas-romanas', 'casula-semigotica', 'dalmaticas', 'estolas', 'capas', 'alvas', 'mitras'])
    ->map(fn ($s) => get_term_by('slug', $s, 'product_cat'))->filter()->values();
  $deptCopy = [
    'colecoes' => 'Coleções anuais, Mariana, Jubileu, Barcelona-Gaudí e personalizados.',
    'paramentos' => 'Casulas, estolas, dalmáticas, capas, alvas, mitras e mais.',
    'outros-produtos' => 'Alfaias, palas, cíngulos, estandartes e toalhas de altar.',
    'metais' => 'Cálices, cibórios, ostensórios, castiçais e sacrários.',
  ];
  $deptOrder = ['paramentos', 'colecoes', 'metais', 'outros-produtos'];
  $depts = collect($departments)->sortBy(fn ($d) => array_search($d['term']->slug, $deptOrder))->values();
  $colors = [
    ['name' => 'Verde', 'season' => 'Tempo Comum', 'q' => 'verde', 'hex' => '#1f5e3b'],
    ['name' => 'Roxo', 'season' => 'Advento e Quaresma', 'q' => 'rox', 'hex' => '#4b2a6b'],
    ['name' => 'Branco', 'season' => 'Natal, Páscoa e festas', 'q' => 'branc', 'hex' => '#f4efe3'],
    ['name' => 'Vermelho', 'season' => 'Pentecostes e mártires', 'q' => 'vermelh', 'hex' => '#8a1c2b'],
  ];
  $quotes = [
    ['A Ordenação foi belíssima e muito abençoada. Recebi uma chuva de elogios pela beleza dos paramentos.', 'Pe. Daniel Cruz Melo', 'Santarém / PA'],
    ['Venho parabenizar pela excelência dos paramentos. A D&A faz jus à reputação que tem no mercado sacro.', 'Pe. Francismário de Araújo Soares', 'Feira de Santana / BA'],
    ['Fiquei muito feliz tanto com a casula como com a alva, tudo perfeito como sempre, e de alta qualidade.', 'Pe. Rivadávio', 'Recife / PE'],
  ];
  $storePhotos = [
    'da-sao-paulo-2' => $uploads.'2017/10/nossa-lojas-SP.jpg',
    'dea-rio-de-janeiro' => $uploads.'2017/10/nossa-lojas-RJ.jpg',
    'dea-brasilia' => $uploads.'2017/10/Nossa-lojas-DF.jpg',
  ];
?>

@section('content')
  {{-- Hero --}}
  <section class="relative overflow-hidden bg-navy text-white">
    <svg class="pointer-events-none absolute inset-0 h-full w-full text-gold-soft/[0.07]" aria-hidden="true">
      <defs><pattern id="dea-cross" width="56" height="56" patternUnits="userSpaceOnUse"><path d="M28 18v20M20 26h16" stroke="currentColor" stroke-width="1.2" fill="none"/></pattern></defs>
      <rect width="100%" height="100%" fill="url(#dea-cross)"/>
    </svg>
    <div class="pointer-events-none absolute -left-40 top-1/2 size-[36rem] -translate-y-1/2 rounded-full bg-gold-soft/10 blur-3xl"></div>

    <div class="container-site relative grid items-center gap-12 py-16 lg:grid-cols-[1fr_1.1fr] lg:py-24">
      <div class="max-w-xl">
        <p class="inline-flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.28em] text-gold-soft">
          <span class="h-px w-8 bg-gold-soft"></span> Coleção 2026–2027
        </p>
        <h1 class="mt-6 font-serif text-[3.2rem] leading-[0.98] text-white sm:text-7xl lg:text-[5.25rem]">
          A beleza da liturgia em <em class="font-medium text-gold-soft">cada detalhe</em>.
        </h1>
        <p class="mt-7 max-w-md text-[17px] leading-8 text-white/70">
          Casulas, estolas, alfaias e metais sacros com confecção própria, tecidos exclusivos e envio para todo o Brasil e exterior.
        </p>
        <div class="mt-10 flex flex-wrap gap-3">
          @if ($newCollection)
            <a href="{{ get_term_link($newCollection) }}" class="btn-gold">Ver a nova coleção <x-icon name="arrow-right" class="size-4" /></a>
          @endif
          <a href="{{ home_url('/personalizacao-casula/') }}" class="btn border border-white/25 text-white hover:border-white hover:bg-white hover:text-ink">Montagem Express</a>
        </div>
      </div>

      @if (count($heroProducts) >= 3)
        <div class="relative mx-auto grid w-full max-w-2xl grid-cols-[1fr_1.4fr_1fr] items-center gap-3 sm:gap-4">
          @foreach ([$heroProducts[1], $heroProducts[0], $heroProducts[2]] as $i => $hp)
            <a href="{{ $hp->get_permalink() }}"
               class="group relative block overflow-hidden rounded-[22px] bg-white p-2 shadow-[0_30px_60px_-30px_rgba(0,0,0,.6)] ring-1 ring-white/10 transition duration-500 hover:-translate-y-1 {{ $i === 1 ? 'aspect-[3/4.4]' : 'aspect-[3/4] opacity-95' }}">
              {!! $hp->get_image($i === 1 ? 'full' : 'woocommerce_thumbnail', ['class' => 'h-full w-full rounded-[16px] object-contain transition duration-700 group-hover:scale-[1.03]', 'loading' => 'eager', 'alt' => $hp->get_name()]) !!}
              <span class="absolute inset-x-2 bottom-2 rounded-b-[16px] bg-gradient-to-t from-white via-white/95 to-white/0 px-3 pb-3 pt-8 text-center">
                <span class="block truncate font-serif text-[15px] text-ink">{{ $hp->get_name() }}</span>
              </span>
            </a>
          @endforeach
        </div>
      @endif
    </div>

    <div class="relative border-t border-white/10">
      <ul class="container-site grid grid-cols-2 gap-y-5 py-6 text-sm text-white/75 lg:grid-cols-4">
        <li class="flex items-center gap-3"><x-icon name="scissors" class="size-5 shrink-0 text-gold-soft" /> Confecção e bordado próprios</li>
        <li class="flex items-center gap-3"><x-icon name="map-pin" class="size-5 shrink-0 text-gold-soft" /> Lojas em SP, RJ e Brasília</li>
        <li class="flex items-center gap-3"><x-icon name="truck" class="size-5 shrink-0 text-gold-soft" /> Envio para o Brasil e exterior</li>
        <li class="flex items-center gap-3"><x-icon name="sparkle" class="size-5 shrink-0 text-gold-soft" /> Peças personalizadas</li>
      </ul>
    </div>
  </section>

  {{-- Store notice --}}
  <section class="border-b border-line bg-sand/70">
    <div class="container-site flex flex-col items-start justify-between gap-2 py-3.5 text-sm text-ink-soft sm:flex-row sm:items-center">
      <p class="flex items-start gap-2"><x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-gold" /> <span><strong class="font-semibold text-ink">Loja São Paulo em novo endereço:</strong> Rua Herval, 602 – Belenzinho · estacionamento ao lado, 1 hora grátis.</span></p>
      <a href="{{ home_url('/da-sao-paulo-2/') }}" class="link-underline shrink-0 font-medium text-ink">Venha nos visitar</a>
    </div>
  </section>

  {{-- Shop by type --}}
  @if ($types->isNotEmpty())
    <section class="container-site pt-20">
      <div class="text-center">
        <p class="eyebrow">Paramentos</p>
        <h2 class="section-title mt-3">Escolha por tipo de peça</h2>
      </div>
      <ul class="-mx-4 mt-10 flex snap-x gap-3 overflow-x-auto scroll-px-4 px-4 pb-2 sm:mx-0 sm:grid sm:grid-cols-4 sm:overflow-visible sm:px-0 lg:grid-cols-8">
        @foreach ($types as $type)
          <li class="flex snap-start">
            <a href="{{ get_term_link($type) }}" class="group flex h-full w-full min-w-[8.5rem] flex-col items-center gap-3 rounded-3xl border border-line bg-white px-3 py-6 text-center transition duration-300 hover:-translate-y-1 hover:border-gold-soft hover:shadow-[0_20px_40px_-28px_rgba(14,23,72,.45)]">
              <span class="grid size-16 place-items-center rounded-full bg-sand text-gold ring-1 ring-line transition duration-300 group-hover:bg-navy group-hover:text-gold-soft group-hover:ring-navy">
                <x-sacred-icon :name="\App\dea_icon_for($type->slug)" class="size-8" />
              </span>
              <span class="text-sm font-medium text-ink">{{ $type->name }}</span>
            </a>
          </li>
        @endforeach
      </ul>
    </section>
  @endif

  {{-- Departments --}}
  @if ($depts->count() === 4)
    <section class="container-site py-20">
      <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
          <p class="eyebrow">Navegue pela loja</p>
          <h2 class="section-title mt-3">Encontre o que sua paróquia precisa</h2>
        </div>
        <a href="{{ wc_get_page_permalink('shop') }}" class="link-underline text-sm font-medium text-ink">Ver todos os produtos</a>
      </div>
      <div class="mt-10 grid gap-4 lg:h-[620px] lg:grid-cols-4 lg:grid-rows-2">
        @foreach ($depts as $i => $dep)
          <?php $span = ['lg:col-span-2 lg:row-span-2', 'lg:col-span-2', 'lg:col-span-1', 'lg:col-span-1'][$i]; ?>
          <a href="{{ $dep['url'] }}" class="group relative flex min-h-[18rem] flex-col justify-end overflow-hidden rounded-[28px] bg-white ring-1 ring-line reveal {{ $span }}">
            <div class="absolute inset-0 transition duration-700 group-hover:scale-105">
              {!! \App\dea_term_image($dep['term'], $i === 0 ? 'full' : 'woocommerce_thumbnail', ['class' => 'h-full w-full object-cover']) !!}
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-navy/95 via-navy/45 to-navy/0"></div>
            <div class="relative p-7 text-white {{ $i === 0 ? 'lg:p-10' : '' }}">
              <x-sacred-icon :name="\App\dea_icon_for($dep['term']->slug)" class="size-8 text-gold-soft" />
              <h3 class="mt-3 font-serif text-white {{ $i === 0 ? 'text-4xl lg:text-5xl' : 'text-3xl' }}">{{ $dep['term']->slug === 'outros-produtos' ? 'Mais Produtos' : $dep['term']->name }}</h3>
              <p class="mt-2 max-w-sm text-sm text-white/75">{{ $deptCopy[$dep['term']->slug] ?? '' }}</p>
              <span class="mt-5 inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.2em] text-gold-soft">Explorar <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" /></span>
            </div>
          </a>
        @endforeach
      </div>
    </section>
  @endif

  {{-- New collection carousel --}}
  @if ($newest)
    <section class="border-y border-line bg-white py-20" data-carousel>
      <div class="container-site">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
          <div class="max-w-xl">
            <p class="eyebrow">Lançamentos</p>
            <h2 class="section-title mt-3">Coleção 2026–2027</h2>
            <p class="mt-3 text-ink-soft">As peças mais recentes do nosso ateliê, com bordados e tecidos exclusivos.</p>
          </div>
          <div class="flex items-center gap-3">
            <button type="button" data-carousel-prev class="grid size-12 place-items-center rounded-full border border-line-strong text-ink transition hover:border-ink hover:bg-ink hover:text-white" aria-label="Anterior"><x-icon name="chevron-left" /></button>
            <button type="button" data-carousel-next class="grid size-12 place-items-center rounded-full border border-line-strong text-ink transition hover:border-ink hover:bg-ink hover:text-white" aria-label="Próximo"><x-icon name="chevron-right" /></button>
            @if ($newCollection)
              <a href="{{ get_term_link($newCollection) }}" class="btn-dark ml-2 hidden sm:inline-flex">Ver coleção</a>
            @endif
          </div>
        </div>
      </div>
      <div class="container-site mt-10">
        <ul data-carousel-track class="-mx-4 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth scroll-px-4 px-4 pb-4 [scrollbar-width:none] sm:mx-0 sm:px-0 [&::-webkit-scrollbar]:hidden">
          @foreach ($newest as $product)
            <li class="w-[70%] shrink-0 snap-start sm:w-[calc((100%-2.5rem)/3)] lg:w-[calc((100%-3.75rem)/4)]">@include('partials.product-card', ['product' => $product])</li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif

  {{-- Liturgical colors --}}
  <section class="container-site py-20">
    <div class="grid gap-10 lg:grid-cols-[1fr_2fr] lg:items-center">
      <div>
        <p class="eyebrow">Ano litúrgico</p>
        <h2 class="section-title mt-3">Paramentos para cada tempo</h2>
        <p class="mt-4 max-w-md text-ink-soft">Encontre peças na cor litúrgica de cada celebração, do Tempo Comum às grandes solenidades.</p>
      </div>
      <ul class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        @foreach ($colors as $color)
          <li>
            <a href="{{ home_url('/?s='.$color['q'].'&post_type=product') }}" class="group block overflow-hidden rounded-3xl border border-line bg-white transition duration-300 hover:-translate-y-1 hover:shadow-[0_20px_40px_-28px_rgba(14,23,72,.45)]">
              <span class="relative block h-32" style="background: {{ $color['hex'] }}">
                <x-sacred-icon name="casula" class="absolute bottom-3 right-3 size-12 {{ $color['name'] === 'Branco' ? 'text-gold/40' : 'text-white/25' }}" />
              </span>
              <span class="block p-4">
                <span class="block font-serif text-xl text-ink">{{ $color['name'] }}</span>
                <span class="mt-0.5 block text-xs text-muted">{{ $color['season'] }}</span>
              </span>
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- Montagem Express --}}
  <section class="container-site pb-20">
    <div class="relative overflow-hidden rounded-[32px] bg-navy text-white">
      <svg class="pointer-events-none absolute inset-0 h-full w-full text-gold-soft/[0.06]" aria-hidden="true"><rect width="100%" height="100%" fill="url(#dea-cross)"/></svg>
      <div class="relative grid items-center gap-10 px-7 py-14 sm:px-12 lg:grid-cols-[1.15fr_1fr] lg:px-16 lg:py-20">
        <div>
          <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Montagem Express</p>
          <h2 class="mt-3 font-serif text-4xl leading-tight text-white sm:text-5xl">Monte a sua casula do seu jeito.</h2>
          <p class="mt-5 max-w-lg text-white/70">Escolha o modelo, o tecido, a cor litúrgica e o bordado. Nossa equipe confirma os detalhes e envia o orçamento.</p>
          <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ home_url('/personalizacao-casula/') }}" class="btn-gold">Começar a montar</a>
            <a href="{{ home_url('/orcamento-produto-personalizado/') }}" class="btn border border-white/25 text-white hover:bg-white hover:text-ink">Orçamento personalizado</a>
          </div>
        </div>
        <ol class="relative grid gap-3">
          @foreach ([['Modelo e tamanho', 'casula'], ['Tecido e cor litúrgica', 'alfaia'], ['Bordado e acabamento', 'agulha']] as $n => [$step, $icon])
            <li class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.04] p-4 backdrop-blur">
              <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-gold-soft/15 text-gold-soft ring-1 ring-gold-soft/30"><x-sacred-icon :name="$icon" class="size-6" /></span>
              <span>
                <span class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-gold-soft">Passo {{ $n + 1 }}</span>
                <span class="block text-[15px] font-medium text-white">{{ $step }}</span>
              </span>
            </li>
          @endforeach
        </ol>
      </div>
    </div>
  </section>

  {{-- Metais --}}
  @if ($metais)
    <section class="border-t border-line bg-white py-20">
      <div class="container-site">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
          <div>
            <p class="eyebrow">Metais sacros</p>
            <h2 class="section-title mt-3">Cálices, cibórios e mais</h2>
          </div>
          <a href="{{ home_url('/categoria-produto/metais/') }}" class="btn-ghost">Ver metais</a>
        </div>
        <ul class="mt-10 grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 lg:grid-cols-4">
          @foreach ($metais as $product)
            <li>@include('partials.product-card', ['product' => $product])</li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif

  {{-- Testimonials --}}
  <section class="border-t border-line bg-sand/60 py-20">
    <div class="container-site">
      <div class="text-center">
        <p class="eyebrow">Depoimentos</p>
        <h2 class="section-title mt-3">A confiança de quem celebra</h2>
      </div>
      <ul class="mt-12 grid gap-5 lg:grid-cols-3">
        @foreach ($quotes as [$text, $name, $place])
          <li class="flex flex-col rounded-3xl border border-line bg-white p-8">
            <svg class="size-8 text-gold-soft" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M13 9c-4.4 1.2-7 4.6-7 9.4V24h7v-7H9.6c.3-2.6 1.8-4.4 4.4-5.2L13 9Zm13 0c-4.4 1.2-7 4.6-7 9.4V24h7v-7h-3.4c.3-2.6 1.8-4.4 4.4-5.2L26 9Z"/></svg>
            <p class="mt-5 flex-1 font-serif text-xl leading-relaxed text-ink">{{ $text }}</p>
            <p class="mt-6 border-t border-line pt-5 text-sm"><strong class="block font-semibold text-ink">{{ $name }}</strong><span class="text-muted">{{ $place }}</span></p>
          </li>
        @endforeach
      </ul>
      <div class="mt-10 text-center">
        <a href="{{ home_url('/depoimentos/') }}" class="link-underline text-sm font-medium text-ink">Ler todos os depoimentos</a>
      </div>
    </div>
  </section>

  {{-- Stores --}}
  <section class="container-site py-20">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
      <div>
        <p class="eyebrow">Atendimento</p>
        <h2 class="section-title mt-3">Nossas lojas</h2>
      </div>
      <p class="max-w-sm text-ink-soft">Visite uma de nossas lojas ou fale com a equipe mais próxima pelo WhatsApp.</p>
    </div>
    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      @foreach ($stores as $store)
        <article class="group flex flex-col overflow-hidden rounded-3xl border border-line bg-white">
          <a href="{{ home_url('/'.$store['slug'].'/') }}" class="relative block aspect-[4/3] overflow-hidden bg-navy">
            @if (! empty($storePhotos[$store['slug']]))
              <img src="{{ $storePhotos[$store['slug']] }}" alt="Loja D&A {{ $store['city'] }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
            @else
              <span class="grid h-full place-items-center text-gold-soft"><x-sacred-icon name="online" class="size-14" /></span>
            @endif
            @if ($store['note'])
              <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold text-ink backdrop-blur">{{ $store['note'] }}</span>
            @endif
          </a>
          <div class="flex flex-1 flex-col p-6">
            <h3 class="font-serif text-2xl text-ink">D&amp;A {{ $store['city'] }}</h3>
            <p class="mt-1 text-sm text-muted">{{ $store['hours'][0] ?? '' }}</p>
            <div class="mt-auto flex items-center justify-between gap-2 pt-6">
              <a href="https://api.whatsapp.com/send?l=pt_BR&phone={{ $store['wa'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-sm font-medium text-ink hover:text-gold"><x-icon name="whatsapp" class="size-4 text-[#1f8f4e]" /> {{ $store['phone'] }}</a>
              <a href="{{ home_url('/'.$store['slug'].'/') }}" class="grid size-10 place-items-center rounded-full border border-line text-ink transition hover:border-ink hover:bg-ink hover:text-white" aria-label="Detalhes da loja {{ $store['city'] }}"><x-icon name="arrow-right" class="size-4" /></a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </section>
@endsection
