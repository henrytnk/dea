<section class="border-t border-line bg-sand/60">
  <div class="container-site grid gap-6 py-10 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ([
      ['truck', 'Envio para todo o Brasil', 'Frete calculado no carrinho.'],
      ['globe', 'Vendas para exportação', 'Atendimento internacional.'],
      ['scissors', 'Montagem Express', 'Monte a sua casula com bordado e cor.'],
      ['shield', 'Compra segura', 'Pagamento protegido e orçamento sem compromisso.'],
    ] as [$icon, $title, $text])
      <div class="flex items-start gap-4">
        <span class="grid size-11 shrink-0 place-items-center rounded-full bg-white text-gold"><x-icon :name="$icon" /></span>
        <div>
          <p class="text-sm font-semibold">{{ $title }}</p>
          <p class="text-sm text-muted">{{ $text }}</p>
        </div>
      </div>
    @endforeach
  </div>
</section>

<footer class="bg-navy text-white/75">
  <div class="container-site grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr_1.2fr]">
    <div>
      <p class="font-serif text-4xl font-semibold text-white">D<span class="text-gold-soft">&amp;</span>A</p>
      <p class="mt-1 text-[10px] font-semibold uppercase tracking-[0.42em] text-white/50">Paramentos</p>
      <p class="mt-6 max-w-xs text-sm leading-6">Paramentos litúrgicos, alfaias e metais sacros, com coleções próprias e personalização.</p>
      <div class="mt-6 flex gap-2">
        <a href="{{ $contacts['instagram'] }}" target="_blank" rel="noopener" class="grid size-11 place-items-center rounded-full border border-white/15 hover:border-gold-soft hover:text-white" aria-label="Instagram"><x-icon name="instagram" class="size-4" /></a>
        <a href="{{ $contacts['facebook'] }}" target="_blank" rel="noopener" class="grid size-11 place-items-center rounded-full border border-white/15 hover:border-gold-soft hover:text-white" aria-label="Facebook"><x-icon name="facebook" class="size-4" /></a>
      </div>
    </div>

    <div>
      <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Loja</p>
      <ul class="mt-5 space-y-2.5 text-sm">
        @foreach ($departments as $dep)
          <li><a href="{{ $dep['url'] }}" class="hover:text-white">{{ $dep['term']->name }}</a></li>
        @endforeach
        <li><a href="{{ home_url('/personalizacao-casula/') }}" class="hover:text-white">Montagem Express</a></li>
      </ul>
    </div>

    <div>
      <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Institucional</p>
      @if (has_nav_menu('footer_navigation'))
        {!! wp_nav_menu(['theme_location' => 'footer_navigation', 'container' => false, 'menu_class' => 'mt-5 space-y-2.5 text-sm [&_a:hover]:text-white', 'echo' => false, 'depth' => 1]) !!}
      @endif
    </div>

    <div>
      <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold-soft">Nossas Lojas</p>
      <ul class="mt-5 space-y-4 text-sm">
        @foreach ($stores as $store)
          <li>
            <a href="{{ home_url('/'.$store['slug'].'/') }}" class="font-medium text-white hover:text-gold-soft">D&amp;A {{ $store['city'] }}</a>
            @if ($store['note']) <p class="mt-0.5 text-xs text-white/50">{{ $store['note'] }}</p> @endif
            <a href="https://api.whatsapp.com/send?l=pt_BR&phone={{ $store['wa'] }}" target="_blank" rel="noopener" class="mt-1 flex items-center gap-1.5 whitespace-nowrap hover:text-white">
              <x-icon name="whatsapp" class="size-3.5 shrink-0 text-gold-soft" /> {{ $store['phone'] }}
            </a>
          </li>
        @endforeach
      </ul>
    </div>
  </div>
  <div class="border-t border-white/10">
    <div class="container-site flex flex-col gap-2 pb-24 pt-6 text-xs text-white/45 sm:flex-row sm:pb-6 sm:items-center sm:justify-between">
      <p>&copy; {{ date('Y') }} D&amp;A Paramentos. Todos os direitos reservados.</p>
      <p>Preços e disponibilidade sujeitos a alteração.</p>
    </div>
  </div>
</footer>
