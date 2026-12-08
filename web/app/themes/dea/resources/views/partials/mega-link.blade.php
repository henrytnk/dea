<a href="{{ $link['url'] ?? '#' }}" class="group/link -mx-2 flex items-center gap-3.5 rounded-xl px-2 py-2 transition hover:bg-sand">
  <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-sand text-gold ring-1 ring-line transition group-hover/link:bg-ink group-hover/link:text-gold-soft group-hover/link:ring-ink">
    <x-sacred-icon :name="$link['icon']" class="size-6" />
  </span>
  <span class="text-[14px] font-medium text-ink-soft transition group-hover/link:text-ink">{{ $link['title'] }}</span>
</a>
