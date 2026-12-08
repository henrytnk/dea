{{--
  Template Name: Montagem Express
--}}
@extends('layouts.app')

@section('content')
  @include('partials.page-hero', ['title' => 'Montagem Express', 'eyebrow' => 'Personalização de casula', 'lead' => 'Escolha o modelo, o tecido e o bordado. Enviamos o orçamento pelo WhatsApp.'])
  <div class="container-site py-14">
    <ol class="grid gap-4 md:grid-cols-3">
      @foreach ([['Modelo', 'Casula, casula romana ou semigótica, no tamanho PP ao GG.'], ['Tecido e cor', 'Tecidos exclusivos nas cores litúrgicas: branco, pérola, dourado, verde, vermelho, roxo e rosa.'], ['Bordado', 'Medalhões, galões e símbolos bordados conforme a celebração.']] as $n => [$t, $d])
        <li class="rounded-3xl border border-line bg-white p-7">
          <span class="grid size-11 place-items-center rounded-full bg-gold font-serif text-xl text-white">{{ $n + 1 }}</span>
          <h2 class="mt-5 font-serif text-2xl">{{ $t }}</h2>
          <p class="mt-2 text-sm text-ink-soft">{{ $d }}</p>
        </li>
      @endforeach
    </ol>
    <div class="prose-dea mx-auto mt-14 max-w-3xl">@php(the_content())</div>
    <div class="mt-10 text-center">
      <a href="{{ $contacts['brasil']['whatsapp'] }}&text={{ rawurlencode('Olá! Quero montar uma casula personalizada.') }}" target="_blank" rel="noopener" class="btn-gold"><x-icon name="whatsapp" class="size-4" /> Solicitar orçamento</a>
    </div>
  </div>
@endsection
