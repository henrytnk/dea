{{--
  Template Name: Contato
--}}
@extends('layouts.app')

@section('content')
  @include('partials.page-hero', ['title' => 'Contato', 'eyebrow' => 'Fale conosco', 'lead' => 'Tire dúvidas, peça um orçamento ou fale com a loja mais próxima.'])
  <div class="container-site grid gap-12 py-14 lg:grid-cols-[1fr_1.2fr]">
    <div class="space-y-4">
      @foreach (['sac', 'brasil'] as $key)
        <a href="{{ $contacts[$key]['whatsapp'] }}" target="_blank" rel="noopener" class="flex items-center gap-4 rounded-2xl border border-line bg-white p-5 hover:border-ink">
          <span class="grid size-12 place-items-center rounded-full bg-sand text-gold"><x-icon name="whatsapp" /></span>
          <span><span class="block text-xs uppercase tracking-widest text-muted">{{ $contacts[$key]['label'] }}</span><span class="font-serif text-2xl">{{ $contacts[$key]['phone'] }}</span></span>
        </a>
      @endforeach
      <div class="grid gap-3 pt-4 sm:grid-cols-2">
        @foreach ($stores as $store)
          <a href="{{ home_url('/'.$store['slug'].'/') }}" class="rounded-2xl bg-sand/70 p-4 text-sm hover:bg-sand">
            <span class="block font-semibold">D&amp;A {{ $store['city'] }}</span>
            <span class="text-muted">{{ $store['phone'] }}</span>
          </a>
        @endforeach
      </div>
    </div>
    <div class="rounded-3xl border border-line bg-white p-6 sm:p-10">
      <h2 class="font-serif text-3xl">Envie uma mensagem</h2>
      <div class="dea-cf7 mt-6">
        @php($form = get_posts(['post_type' => 'wpcf7_contact_form', 'title' => 'Contato', 'numberposts' => 1]) ?: get_posts(['post_type' => 'wpcf7_contact_form', 'numberposts' => 1, 'order' => 'ASC']))
        @if ($form)
          {!! do_shortcode('[contact-form-7 id="'.$form[0]->ID.'"]') !!}
        @else
          @php(the_content())
        @endif
      </div>
    </div>
  </div>
@endsection
