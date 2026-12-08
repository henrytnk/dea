@extends('layouts.app')

@php
  $wc = function_exists('wc_get_products');
  $newCollection = $wc ? get_term_by('slug', 'colecao-2026-2027', 'product_cat') : null;
  $newest = $wc ? \App\dea_products_in('colecao-2026-2027', 8) : [];
  $metais = $wc ? \App\dea_products_in('metais', 4) : [];
  $heroProducts = $wc ? \App\dea_products_in('casulas', 3) : [];
  $paramentos = collect(['casulas', 'casulas-romanas', 'casula-semigotica', 'estolas', 'dalmaticas', 'mitras', 'capas', 'alvas'])
    ->map(fn ($s) => get_term_by('slug', $s, 'product_cat'))->filter();
  $deptCopy = [
    'colecoes' => 'Coleções anuais, Mariana, Jubileu, Barcelona-Gaudí e personalizados.',
    'paramentos' => 'Casulas, estolas, dalmáticas, capas, alvas, mitras e mais.',
    'outros-produtos' => 'Alfaias, palas, cíngulos, estandartes e toalhas de altar.',
    'metais' => 'Cálices, cibórios, ostensórios, castiçais e sacrários.',
  ];
@endphp

@section('content')
  {{-- Hero --}}
  <section class="relative overflow-hidden bg-sand/60">
    <div class="container-site grid items-center gap-10 py-14 lg:grid-cols-[1fr_1.05fr] lg:py-20">
      <div class="max-w-xl">
        <p class="eyebrow">Coleção 2026–2027</p>
        <h1 class="mt-4 font-serif text-5xl leading-[1.02] sm:text-6xl lg:text-7xl">
          Paramentos feitos para a <em class="font-medium text-gold">liturgia</em>.
        </h1>
        <p class="mt-6 max-w-md text-[17px] leading-8 text-ink-soft">
          Casulas, estolas, alfaias e metais sacros com confecção própria, tecidos exclusivos e envio para todo o Brasil e exterior.
        </p>
        <div class="mt-9 flex flex-wrap gap-3">
          @if ($newCollection)
            <a href="{{ get_term_link($newCollection) }}" class="btn-dark">Ver a nova coleção <x-icon name="arrow-right" class="size-4" /></a>
          @endif
          <a href="{{ home_url('/personalizacao-casula/') }}" class="btn-ghost">Montagem Express</a>
        </div>
        <dl class="mt-12 grid max-w-md grid-cols-3 gap-6 border-t border-line-strong/60 pt-6">
          <div><dd class="font-serif text-3xl">4 lojas</dd><dt class="mt-1 text-xs text-muted">SP, RJ, BH e Brasília</dt></div>
          <div><dd class="font-serif text-3xl">Própria</dd><dt class="mt-1 text-xs text-muted">Confecção e bordado</dt></div>
          <div><dd class="font-serif text-3xl">Mundo</dd><dt class="mt-1 text-xs text-muted">Envio Brasil e exterior</dt></div>
        </dl>
      </div>

      <div class="grid grid-cols-5 grid-rows-6 gap-3 sm:gap-4 lg:h-[560px]">
        @foreach ($heroProducts as $i => $hp)
          <a href="{{ $hp->get_permalink() }}"
             class="group relative overflow-hidden rounded-3xl bg-white ring-1 ring-line {{ ['col-span-3 row-span-6 aspect-[3/4] lg:aspect-auto', 'col-span-2 row-span-3 aspect-square lg:aspect-auto', 'col-span-2 row-span-3 aspect-square lg:aspect-auto'][$i] }}">
            {!! $hp->get_image($i ? 'woocommerce_thumbnail' : 'full', ['class' => 'h-full w-full object-cover transition duration-700 group-hover:scale-[1.03]', 'loading' => $i ? 'lazy' : 'eager']) !!}
            <span class="absolute inset-x-3 bottom-3 rounded-full bg-white/90 px-4 py-2 text-xs font-medium backdrop-blur transition group-hover:bg-white">{{ $hp->get_name() }}</span>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Store notice (from the current site) --}}
  <section class="bg-wine text-white">
    <div class="container-site flex flex-col items-start justify-between gap-3 py-4 text-sm sm:flex-row sm:items-center">
      <p class="flex items-center gap-2"><x-icon name="map-pin" class="size-4 text-gold-soft" /> <strong class="font-semibold">Loja São Paulo em novo endereço:</strong> Rua Herval, 602 – Belenzinho · Estacionamento ao lado, 1 hora grátis.</p>
      <a href="{{ home_url('/da-sao-paulo-2/') }}" class="link-underline decoration-white/40 hover:decoration-white">Venha nos visitar</a>
    </div>
  </section>

  {{-- Departments --}}
  <section class="container-site py-20">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
      <div>
        <p class="eyebrow">Navegue pela loja</p>
        <h2 class="section-title mt-3">Encontre o que sua paróquia precisa</h2>
      </div>
      <a href="{{ wc_get_page_permalink('shop') }}" class="link-underline text-sm font-medium">Ver todos os produtos</a>
    </div>
    <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      @foreach ($departments as $dep)
        <a href="{{ $dep['url'] }}" class="group relative flex aspect-[4/5] flex-col justify-end overflow-hidden rounded-3xl bg-ink reveal">
          <div class="absolute inset-0 opacity-90 transition duration-700 group-hover:scale-105 group-hover:opacity-100">
            {!! \App\dea_term_image($dep['term'], 'woocommerce_thumbnail') !!}
          </div>
          <div class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/30 to-transparent"></div>
          <div class="relative p-6 text-white">
            <h3 class="font-serif text-3xl text-white">{{ $dep['term']->slug === 'outros-produtos' ? 'Mais Produtos' : $dep['term']->name }}</h3>
            <p class="mt-2 text-sm text-white/75">{{ $deptCopy[$dep['term']->slug] ?? '' }}</p>
            <span class="mt-5 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-gold-soft">Explorar <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" /></span>
          </div>
        </a>
      @endforeach
    </div>
  </section>

  {{-- New collection --}}
  @if ($newest)
    <section class="border-y border-line bg-white py-20">
      <div class="container-site">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
          <div>
            <p class="eyebrow">Lançamentos</p>
            <h2 class="section-title mt-3">Coleção 2026–2027</h2>
          </div>
          @if ($newCollection)
            <a href="{{ get_term_link($newCollection) }}" class="btn-ghost">Ver coleção completa</a>
          @endif
        </div>
        <ul class="mt-10 grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 lg:grid-cols-4">
          @foreach ($newest as $product)
            <li>@include('partials.product-card', ['product' => $product])</li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif

  {{-- Vestments quick links --}}
  <section class="container-site py-20">
    <p class="eyebrow">Paramentos</p>
    <h2 class="section-title mt-3">Por tipo de peça</h2>
    <ul class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-8">
      @foreach ($paramentos as $term)
        <li>
          <a href="{{ get_term_link($term) }}" class="group block text-center">
            <span class="block aspect-square overflow-hidden rounded-full bg-white ring-1 ring-line transition group-hover:ring-2 group-hover:ring-gold">
              {!! \App\dea_term_image($term, 'woocommerce_thumbnail', ['class' => 'h-full w-full object-cover transition duration-500 group-hover:scale-105']) !!}
            </span>
            <span class="mt-3 block text-sm font-medium group-hover:text-gold">{{ $term->name }}</span>
          </a>
        </li>
      @endforeach
    </ul>
  </section>

  {{-- Montagem Express --}}
  <section class="container-site pb-20">
    <div class="relative overflow-hidden rounded-[2rem] bg-ink px-6 py-14 text-white sm:px-12 lg:px-16 lg:py-20">
      <svg class="pointer-events-none absolute -right-20 -top-20 size-[28rem] text-white/[0.04]" viewBox="0 0 100 100" aria-hidden="true"><path fill="currentColor" d="M44 0h12v34h34v12H56v54H44V46H10V34h34z"/></svg>
      <div class="relative grid items-center gap-10 lg:grid-cols-[1.2fr_1fr]">
        <div>
          <p class="eyebrow text-gold-soft">Montagem Express</p>
          <h2 class="mt-3 font-serif text-4xl leading-tight text-white sm:text-5xl">Monte a sua casula do seu jeito.</h2>
          <p class="mt-5 max-w-lg text-white/70">Escolha o modelo, o tecido, a cor litúrgica e o bordado. Nossa equipe confirma os detalhes e envia o orçamento.</p>
          <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ home_url('/personalizacao-casula/') }}" class="btn-gold">Começar a montar</a>
            <a href="{{ home_url('/orcamento-produto-personalizado/') }}" class="btn border border-white/25 text-white hover:bg-white hover:text-ink">Orçamento personalizado</a>
          </div>
        </div>
        <ol class="grid gap-4 sm:grid-cols-3 lg:grid-cols-1">
          @foreach (['Modelo e tamanho', 'Tecido e cor litúrgica', 'Bordado e acabamento'] as $n => $step)
            <li class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.04] p-4">
              <span class="grid size-10 shrink-0 place-items-center rounded-full bg-gold font-serif text-lg">{{ $n + 1 }}</span>
              <span class="text-sm font-medium">{{ $step }}</span>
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

  {{-- Stores --}}
  <section class="container-site py-20">
    <div class="text-center">
      <p class="eyebrow">Atendimento</p>
      <h2 class="section-title mt-3">Nossas lojas</h2>
      <p class="mx-auto mt-4 max-w-lg text-ink-soft">Fale com a loja mais próxima pelo WhatsApp ou visite-nos.</p>
    </div>
    <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      @foreach ($stores as $store)
        <div class="flex flex-col rounded-3xl border border-line bg-white p-6">
          <x-icon name="map-pin" class="size-6 text-gold" />
          <h3 class="mt-4 font-serif text-2xl">D&amp;A {{ $store['city'] }}</h3>
          <p class="mt-1 min-h-6 text-sm text-muted">{{ $store['note'] }}</p>
          <div class="mt-6 flex flex-wrap gap-2">
            <a href="https://api.whatsapp.com/send?l=pt_BR&phone={{ $store['wa'] }}" target="_blank" rel="noopener" class="btn-dark px-4 py-2 text-[11px]"><x-icon name="whatsapp" class="size-4" /> {{ $store['phone'] }}</a>
            <a href="{{ home_url('/'.$store['slug'].'/') }}" class="btn px-4 py-2 text-[11px] text-ink-soft hover:text-ink">Detalhes</a>
          </div>
        </div>
      @endforeach
    </div>
  </section>
@endsection
