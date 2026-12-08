{{--
  Template Name: Loja física
--}}
@extends('layouts.app')

@section('content')
  @while (have_posts())
    @php(the_post())
    @php($store = collect($stores)->firstWhere('slug', get_post_field('post_name')))
    @include('partials.page-hero', ['title' => get_the_title(), 'eyebrow' => 'Nossas Lojas', 'lead' => $store['note'] ?? null])
    <div class="container-site grid gap-12 py-14 lg:grid-cols-[1.4fr_1fr]">
      <div class="prose-dea">@php(the_content())</div>
      @if ($store)
        <aside class="h-fit rounded-3xl border border-line bg-white p-8">
          <p class="eyebrow">Atendimento</p>
          <p class="mt-3 font-serif text-3xl">{{ $store['phone'] }}</p>
          <a href="https://api.whatsapp.com/send?l=pt_BR&phone={{ $store['wa'] }}" target="_blank" rel="noopener" class="btn-dark mt-6 w-full"><x-icon name="whatsapp" class="size-4" /> Falar no WhatsApp</a>
          <dl class="mt-8 space-y-5 border-t border-line pt-6 text-sm text-ink-soft">
            @if (! empty($store['address']))
              <div><dt class="eyebrow">Endereço</dt><dd class="mt-1.5">{!! $store['address'] !!}</dd></div>
            @endif
            <div><dt class="eyebrow">Horário</dt><dd class="mt-1.5">{!! implode('<br>', $store['hours']) !!}</dd></div>
            <div><dt class="eyebrow">Contato</dt><dd class="mt-1.5">
              <a href="mailto:{{ $store['email'] }}" class="link-underline">{{ $store['email'] }}</a>
              @if (! empty($store['extra']))<br>{{ $store['extra'] }}@endif
            </dd></div>
          </dl>
        </aside>
      @endif
    </div>
  @endwhile
@endsection
