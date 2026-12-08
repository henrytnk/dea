@extends('layouts.app')

@section('content')
  @include('partials.page-header')

  @if (! have_posts())
    <x-alert type="warning">
      {!! __('A página que você procura não existe ou mudou de endereço.', 'dea') !!}
    </x-alert>

    {!! get_search_form(false) !!}
  @endif
@endsection
