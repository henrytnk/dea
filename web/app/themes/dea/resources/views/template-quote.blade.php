{{--
  Template Name: Orçamento personalizado
--}}
@extends('layouts.app')

@section('content')
  @include('partials.page-hero', ['title' => 'Orçamento Personalização', 'eyebrow' => 'Orçamento', 'lead' => 'Por favor, preencha os campos abaixo.'])
  <div class="container-site grid gap-12 py-14 lg:grid-cols-[1fr_1.6fr]">
    <div>
      <div class="rounded-2xl bg-sand/70 p-5 text-sm leading-relaxed text-ink-soft">
        @php(the_content())
      </div>
    </div>
    <div class="rounded-3xl border border-line bg-white p-6 sm:p-10">
      <h2 class="font-serif text-3xl">Solicitar orçamento</h2>
      <div class="dea-cf7 mt-6">
        @php($form = get_posts(['post_type' => 'wpcf7_contact_form', 'title' => 'Orçamento Produto Personalizado', 'numberposts' => 1]))
        @if ($form)
          {!! do_shortcode('[contact-form-7 id="'.$form[0]->ID.'"]') !!}
        @endif
      </div>
    </div>
  </div>
@endsection
