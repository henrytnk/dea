@php($eyebrow = $eyebrow ?? null)
@php($lead = $lead ?? null)
<section class="border-b border-line bg-sand/50">
  <div class="container-site py-12 lg:py-16">
    @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
    <h1 class="mt-2 font-serif text-4xl leading-tight sm:text-5xl">{!! $title !!}</h1>
    @if ($lead)<p class="mt-4 max-w-2xl text-ink-soft">{{ $lead }}</p>@endif
  </div>
</section>
