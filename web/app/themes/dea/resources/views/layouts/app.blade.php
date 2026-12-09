<!doctype html>
<html @php(language_attributes()) class="no-js">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.remove('no-js')</script>
    @php(do_action('get_header'))
    @php(wp_head())

    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>

  <body @php(body_class('min-h-screen flex flex-col'))>
    @php(wp_body_open())

    <a class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-ink focus:px-5 focus:py-3 focus:text-white" href="#main">
      Pular para o conteúdo
    </a>

    @include('sections.header')

    <main id="main" class="flex-1">
      @yield('content')
    </main>

    @include('sections.footer')

    <a href="{{ $contacts['brasil']['whatsapp'] }}" target="_blank" rel="noopener"
       class="dea-wa-float fixed bottom-5 right-5 z-40 grid size-14 place-items-center rounded-full bg-[#1f8f4e] text-white shadow-lg shadow-black/20 transition hover:scale-105"
       aria-label="Falar no WhatsApp">
      <x-icon name="whatsapp" class="size-7" />
    </a>

    @php(do_action('get_footer'))
    @php(wp_footer())
  </body>
</html>
