{{--
  Template Name: Mapa do site
--}}
@extends('layouts.app')

<?php
  $sitePages = get_pages(['sort_column' => 'menu_order,post_title', 'exclude' => [get_option('page_on_front')]]);
  $topCats = get_terms(['taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'exclude' => [get_option('default_product_cat')]]);
?>

@section('content')
  @while (have_posts())
    <?php the_post(); ?>
    @include('partials.page-hero', ['title' => get_the_title(), 'eyebrow' => 'Institucional', 'lead' => 'Todas as páginas e categorias do site.'])
    <div class="container-site grid gap-12 py-14 md:grid-cols-2 lg:grid-cols-3">
      <div>
        <h2 class="eyebrow">Páginas</h2>
        <ul class="mt-4 space-y-2 text-sm">
          <li><a href="{{ home_url('/') }}" class="text-ink-soft hover:text-gold">Início</a></li>
          @foreach ($sitePages as $p)
            <li><a href="{{ get_permalink($p) }}" class="text-ink-soft hover:text-gold">{{ $p->post_title }}</a></li>
          @endforeach
        </ul>
      </div>
      @foreach ($topCats as $top)
        <?php $subs = get_terms(['taxonomy' => 'product_cat', 'parent' => $top->term_id, 'hide_empty' => true]); ?>
        <div>
          <h2 class="eyebrow"><a href="{{ get_term_link($top) }}" class="hover:text-ink">{{ $top->name }}</a></h2>
          @if ($subs)
            <ul class="mt-4 space-y-2 text-sm">
              @foreach ($subs as $sub)
                <li><a href="{{ get_term_link($sub) }}" class="text-ink-soft hover:text-gold">{{ $sub->name }}</a></li>
              @endforeach
            </ul>
          @endif
        </div>
      @endforeach
    </div>
  @endwhile
@endsection
