{{--
  Template Name: Montagem Express
--}}
@extends('layouts.app')

<?php
  $builder = \App\dea_montagem_data();
  $status = sanitize_key($_GET['montagem'] ?? '');
  $steps = [
    ['key' => 'model', 'title' => 'Modelo', 'hint' => 'Casula ou dalmática'],
    ['key' => 'fabric', 'title' => 'Tecido e cor', 'hint' => 'Cor litúrgica do tecido'],
    ['key' => 'orphrey', 'title' => 'Galão', 'hint' => 'Faixa bordada central'],
    ['key' => 'placement', 'title' => 'Posição do galão', 'hint' => 'Como o galão é aplicado'],
    ['key' => 'medallion', 'title' => 'Medalhão', 'hint' => 'Formato e cor do medalhão'],
    ['key' => 'front', 'title' => 'Símbolo na frente', 'hint' => 'Bordado no medalhão', 'optional' => true],
    ['key' => 'back', 'title' => 'Símbolo nas costas', 'hint' => 'Bordado nas costas', 'optional' => true],
  ];
?>

@section('content')
  {{-- Hero --}}
  <section class="relative overflow-hidden bg-navy text-white">
    <svg class="pointer-events-none absolute inset-0 h-full w-full text-gold-soft/[0.07]" aria-hidden="true">
      <defs><pattern id="dea-cross-m" width="56" height="56" patternUnits="userSpaceOnUse"><path d="M28 18v20M20 26h16" stroke="currentColor" stroke-width="1.2" fill="none"/></pattern></defs>
      <rect width="100%" height="100%" fill="url(#dea-cross-m)"/>
    </svg>
    <div class="container-site relative grid gap-10 py-14 lg:grid-cols-[1.1fr_1fr] lg:items-end lg:py-20">
      <div>
        <p class="inline-flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.28em] text-gold-soft"><span class="h-px w-8 bg-gold-soft"></span> Personalização</p>
        <h1 class="mt-5 font-serif text-5xl leading-[1] text-white sm:text-6xl lg:text-7xl">Montagem <em class="font-medium text-gold-soft">Express</em></h1>
        <p class="mt-6 max-w-lg text-[17px] leading-8 text-white/70">Monte a sua casula ou dalmática peça por peça: tecido, galão, medalhão e símbolos bordados. Veja o resultado na hora e envie para orçamento.</p>
      </div>
      <ol class="grid grid-cols-3 gap-2 sm:gap-3">
        @foreach ([['casula', 'Escolha', 'modelo e tecido'], ['agulha', 'Personalize', 'galão e bordados'], ['estrela', 'Receba', 'o orçamento']] as $n => [$icon, $a, $b])
          <li class="relative rounded-2xl bg-[#0d1a63] shadow-[0_18px_40px_-24px_rgba(0,0,0,.8)] ring-1 ring-gold-soft/25 px-3 py-4 sm:p-5">
            <span class="absolute right-4 top-4 font-sans text-xs font-semibold tabular-nums text-gold-soft sm:right-5 sm:top-5">0{{ $n + 1 }}</span>
            <span class="grid size-11 place-items-center rounded-full bg-gold-soft text-navy sm:size-12"><x-sacred-icon :name="$icon" class="size-6" /></span>
            <p class="mt-4 text-sm font-semibold text-white sm:text-base">{{ $a }}</p>
            <p class="mt-0.5 text-sm leading-snug text-white/85">{{ $b }}</p>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- Builder --}}
  <section class="bg-sand/60 py-12 lg:py-16" data-montagem>
    <script type="application/json" data-montagem-data>{!! wp_json_encode($builder) !!}</script>

    {{-- Mobile: compact sticky preview --}}
    <div class="sticky top-[4.5rem] z-30 -mt-12 mb-8 border-b border-line bg-white/95 backdrop-blur lg:hidden" data-mini>
      <div class="container-site flex items-center gap-4 py-3">
        <div class="relative size-16 shrink-0 overflow-hidden rounded-xl bg-sand ring-1 ring-line" data-layers></div>
        <div class="min-w-0 flex-1">
          <p class="truncate text-sm font-medium text-ink" data-mini-label>Escolha um modelo</p>
          <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-line"><div class="h-full w-0 rounded-full bg-gold-soft transition-all duration-500" data-progress></div></div>
        </div>
        <span class="text-xs font-semibold text-muted" data-progress-text>0/7</span>
      </div>
    </div>

    <div class="container-site grid gap-8 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)] lg:gap-12">
      {{-- Preview --}}
      <div class="lg:sticky lg:top-36 lg:self-start">
        <div class="relative overflow-hidden rounded-[32px] bg-white p-4 shadow-[0_40px_80px_-50px_rgba(14,23,72,.45)] ring-1 ring-line sm:p-8">
          <div class="flex items-center justify-between gap-4">
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-gold">Pré-visualização</p>
            <button type="button" class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-medium text-muted transition hover:bg-sand hover:text-ink disabled:opacity-40" data-reset disabled>
              <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
              Recomeçar
            </button>
          </div>
          <div class="relative mx-auto mt-2 aspect-square w-full max-w-[520px]">
            <div class="absolute inset-[8%] rounded-full bg-[radial-gradient(circle,rgba(204,167,93,.14),transparent_70%)]"></div>
            <div class="absolute inset-0" data-layers data-layers-main></div>
            <div class="absolute inset-0 grid place-items-center text-center" data-empty>
              <div>
                <span class="mx-auto grid size-20 place-items-center rounded-full bg-sand text-gold ring-1 ring-line"><x-sacred-icon name="casula" class="size-10" /></span>
                <p class="mt-5 font-serif text-2xl text-ink">Comece pelo modelo</p>
                <p class="mt-1 text-sm text-muted">A sua peça aparece aqui a cada escolha.</p>
              </div>
            </div>
          </div>
          <dl class="mt-4 grid grid-cols-2 gap-x-6 gap-y-3 border-t border-line pt-6 text-sm sm:grid-cols-3" data-summary></dl>
        </div>
        <p class="mt-4 text-center text-xs text-muted">Imagem ilustrativa. Cores e bordados podem variar levemente na peça final.</p>
      </div>

      {{-- Steps --}}
      <div>
        <div class="flex items-end justify-between gap-4">
          <div>
            <p class="eyebrow">Passo a passo</p>
            <h2 class="section-title mt-2">Monte a sua peça</h2>
          </div>
          <p class="hidden text-sm text-muted lg:block"><span class="font-semibold text-ink" data-progress-count>0</span> de 7 etapas</p>
        </div>
        <div class="mt-4 hidden h-1.5 overflow-hidden rounded-full bg-line lg:block"><div class="h-full w-0 rounded-full bg-gold-soft transition-all duration-500" data-progress></div></div>

        <ol class="mt-8 space-y-3" data-steps>
          @foreach ($steps as $i => $step)
            <li class="dea-step overflow-hidden rounded-3xl border border-line bg-white transition" data-step="{{ $step['key'] }}" @if ($i > 0) data-locked @endif>
              <button type="button" class="flex w-full items-center gap-4 px-5 py-4 text-left sm:px-6" data-step-toggle aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="dea-step-{{ $step['key'] }}">
                <span class="dea-step-num">{{ $i + 1 }}</span>
                <span class="min-w-0 flex-1">
                  <span class="flex flex-wrap items-center gap-x-2 gap-y-1 font-serif text-xl text-ink"><span class="whitespace-nowrap">{{ $step['title'] }}</span> @if (! empty($step['optional']))<span class="rounded-full bg-sand px-2 py-0.5 font-sans text-[10px] font-semibold uppercase tracking-[0.14em] text-muted">Opcional</span>@endif</span>
                  <span class="block truncate text-sm text-muted" data-step-value>{{ $step['hint'] }}</span>
                </span>
                <svg class="dea-step-chevron size-5 shrink-0 text-muted transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
              </button>
              <div id="dea-step-{{ $step['key'] }}" class="dea-step-body border-t border-line px-5 pb-6 pt-5 sm:px-6" data-step-body @if ($i > 0) hidden @endif></div>
            </li>
          @endforeach
        </ol>

        <div class="mt-6 rounded-3xl bg-navy p-6 text-white sm:p-7">
          <p class="font-serif text-2xl text-white">Pronto para o orçamento?</p>
          <p class="mt-1 text-sm text-white/65">Complete até o medalhão e envie a sua personalização. Respondemos com valores e prazos.</p>
          <a href="#orcamento-montagem" class="btn-gold mt-5 w-full justify-center aria-disabled:pointer-events-none aria-disabled:bg-white/10! aria-disabled:text-white/75! aria-disabled:shadow-none! aria-disabled:ring-1 aria-disabled:ring-white/25" data-to-form aria-disabled="true">Finalizar personalização</a>
        </div>
      </div>
    </div>
  </section>

  {{-- Quote form --}}
  <section id="orcamento-montagem" class="scroll-mt-32 py-16 lg:py-24">
    <div class="container-site grid gap-10 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)] lg:gap-16">
      <div>
        <p class="eyebrow">Enviar orçamento</p>
        <h2 class="section-title mt-3">Receba o orçamento da sua peça</h2>
        <p class="mt-4 max-w-md text-ink-soft">Nossa equipe analisa a personalização e retorna com valores, prazo de confecção e frete para a sua região.</p>
        <div class="mt-8 flex items-center gap-5 rounded-3xl border border-line bg-white p-4">
          <div class="relative size-28 shrink-0 overflow-hidden rounded-2xl bg-sand" data-layers></div>
          <ul class="min-w-0 space-y-1 text-sm text-ink-soft" data-form-summary><li class="text-muted">Nenhuma escolha ainda.</li></ul>
        </div>
        <a href="{{ $contacts['brasil']['whatsapp'] }}" target="_blank" rel="noopener" class="mt-5 inline-flex items-center gap-2 text-sm font-medium text-ink hover:text-gold" data-wa-link><x-icon name="whatsapp" class="size-4 text-[#1f8f4e]" /> Prefere conversar? Envie pelo WhatsApp</a>
      </div>

      <div class="rounded-[32px] border border-line bg-white p-6 sm:p-10">
        @if ($status === 'enviado')
          <div class="mb-8 flex gap-3 rounded-2xl bg-[#eef7f1] p-4 text-sm text-[#1d5b37]" role="status"><x-icon name="check" class="size-5 shrink-0" /> <span><strong>Personalização enviada!</strong> Em breve entraremos em contato com o seu orçamento.</span></div>
        @elseif ($status)
          <div class="mb-8 rounded-2xl bg-[#fbeef0] p-4 text-sm text-wine" role="alert">
            {{ ['campos' => 'Confira os campos: nome, CPF, e-mail, CEP e telefone são obrigatórios.', 'incompleto' => 'Complete a personalização (até a posição do galão) antes de enviar.'][$status] ?? 'Não foi possível enviar agora. Tente novamente ou fale pelo WhatsApp.' }}
          </div>
        @endif

        <form method="post" action="{{ admin_url('admin-post.php') }}" class="grid gap-5 sm:grid-cols-2" data-montagem-form>
          <input type="hidden" name="action" value="dea_montagem">
          <?php wp_nonce_field('dea_montagem', '_dea_montagem'); ?>
          @foreach (['model', 'fabric', 'orphrey', 'placement', 'medallion', 'front', 'back'] as $key)
            <input type="hidden" name="escolha[{{ $key }}]" value="" data-choice-input="{{ $key }}">
          @endforeach
          <div class="hidden" aria-hidden="true"><label>Site <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

          <label class="sm:col-span-2"><span class="dea-label">Nome completo *</span><input class="dea-input mt-1.5" name="nome" required autocomplete="name"></label>
          <label><span class="dea-label">CPF *</span><input class="dea-input mt-1.5" name="cpf" required inputmode="numeric" placeholder="000.000.000-00" data-mask="cpf"></label>
          <label><span class="dea-label">CEP *</span><input class="dea-input mt-1.5" name="cep" required inputmode="numeric" placeholder="00000-000" autocomplete="postal-code" data-mask="cep"></label>
          <label><span class="dea-label">E-mail *</span><input class="dea-input mt-1.5" type="email" name="email" required autocomplete="email"></label>
          <label><span class="dea-label">Telefone / WhatsApp *</span><input class="dea-input mt-1.5" name="telefone" required inputmode="tel" placeholder="(00) 00000-0000" autocomplete="tel" data-mask="tel"></label>
          <label class="sm:col-span-2"><span class="dea-label">Mensagem</span><textarea class="dea-input mt-1.5 min-h-28" name="mensagem" placeholder="Tamanho, quantidade, data da celebração ou outros detalhes."></textarea></label>

          <div class="sm:col-span-2">
            <p class="mb-4 hidden rounded-2xl bg-sand p-4 text-sm text-ink-soft" data-form-warning>Complete a personalização até a posição do galão para enviar.</p>
            <button type="submit" class="btn-gold w-full justify-center disabled:opacity-45" data-submit disabled>Enviar personalização</button>
            <p class="mt-3 text-center text-xs text-muted">Seus dados são usados apenas para este orçamento.</p>
          </div>
        </form>
      </div>
    </div>
  </section>
@endsection
