@props(['system'])

<article
  data-system-card
  data-category-slug="{{ $system->category?->slug ?? 'general' }}"
  data-status="{{ $system->status }}"
  data-search-text="{{ mb_strtolower($system->title . ' ' . $system->description . ' ' . ($system->category?->name ?? '') . ' ' . implode(' ', $system->tags ?? [])) }}"
  class="glass-card min-w-0 flex flex-col justify-between rounded-2xl p-5 sm:p-6 hover:border-emerald-500/40 transition-all"
>
  <div>
    @if ($system->cover_image_url)
      <div class="mb-4 overflow-hidden rounded-xl border border-slate-800 bg-slate-900/80 aspect-video">
        <img
          src="{{ $system->cover_image_url }}"
          alt="{{ $system->title }}"
          class="h-full w-full object-cover"
          loading="lazy"
        />
      </div>
    @endif

    <div class="flex items-center justify-between gap-2">
      <span class="text-xs font-medium text-cyan-300">{{ $system->category?->name ?? 'Sistema' }}</span>
      <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $system->status_badge_classes }}">
        {{ $system->status }}
      </span>
    </div>

    <h3 class="mt-3 text-lg font-bold text-white leading-snug">
      <a href="{{ route('systems.show', $system->slug) }}" class="hover:text-emerald-300 transition-colors">
        {{ $system->title }}
      </a>
    </h3>
    <p class="mt-2 text-sm text-slate-400 leading-relaxed">{{ $system->description }}</p>

    @if (!empty($system->tags))
      <div class="mt-4 flex flex-wrap gap-1.5">
        @foreach (array_slice($system->tags, 0, 5) as $tag)
          <span class="rounded-md bg-slate-800/90 px-2 py-0.5 text-[11px] font-medium text-slate-300">{{ $tag }}</span>
        @endforeach
      </div>
    @endif
  </div>

  <div class="mt-6 flex items-center justify-between border-t border-slate-800/80 pt-4">
    <button
      type="button"
      data-open-system-detail
      data-system-id="{{ $system->id }}"
      data-title="{{ $system->title }}"
      data-category="{{ $system->category?->name ?? 'Sistema' }}"
      data-category-id="{{ $system->category_id }}"
      data-status="{{ $system->status }}"
      data-description="{{ $system->description }}"
      data-tags='@json($system->tags ?? [])'
      data-tags-csv="{{ implode(', ', $system->tags ?? []) }}"
      data-demo-url="{{ $system->demo_url ?? '' }}"
      data-repo-url="{{ $system->repository_url ?? '' }}"
      data-cover-url="{{ $system->cover_image_url ?? '' }}"
      @auth
        data-update-url="{{ route('systems.update', $system) }}"
        data-delete-url="{{ route('systems.destroy', $system) }}"
      @endauth
      class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-400 hover:text-emerald-300"
    >
      Ver ficha técnica
      <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
    </button>

    @if ($system->primary_url)
      <a href="{{ $system->primary_url }}" @if (str_starts_with($system->primary_url, 'http')) target="_blank" rel="noopener noreferrer" @endif class="text-xs font-medium text-cyan-300 hover:text-white inline-flex items-center gap-1">
        Abrir sistema <i data-lucide="external-link" class="h-3 w-3"></i>
      </a>
    @else
      <span class="text-[11px] text-slate-500">Sin enlace aún</span>
    @endif
  </div>
</article>
