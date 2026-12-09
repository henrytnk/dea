@extends('layouts.app')

@section('content')
  @while (have_posts())
    @php(the_post())
    @php($isWoo = function_exists('is_cart') && (is_cart() || is_checkout() || is_account_page()))
    @php($isWide = in_array(get_post_field('post_name'), ['galeria-clientes-da', 'depoimentos'], true))
    @if (function_exists('is_cart') && is_cart())
      @include('partials.cart-hero')
    @else
      @include('partials.page-hero', ['title' => get_the_title()])
    @endif
    <div class="container-site py-12 lg:py-16">
      <div class="{{ $isWoo ? '' : ($isWide ? 'prose-dea' : 'prose-dea mx-auto max-w-3xl') }}">
        @php(the_content())
      </div>
    </div>
  @endwhile
@endsection
