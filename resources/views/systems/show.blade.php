@extends('layouts.app')

@section('title', $systemProject->title . ' · ' . $brand->brand_name)
@section('meta_description', \Illuminate\Support\Str::limit($systemProject->description, 160))
@section('og_type', 'article')
@section('og_title', $systemProject->title . ' · ' . $brand->brand_name)
@section('og_description', \Illuminate\Support\Str::limit($systemProject->description, 160))
@if ($systemProject->cover_image_url)
  @section('og_image', url($systemProject->cover_image_url))
@endif

@push('meta')
  <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $systemProject->title,
        'description' => $systemProject->description,
        'applicationCategory' => $systemProject->category?->name ?? 'BusinessApplication',
        'url' => route('systems.show', $systemProject->slug),
        'author' => [
            '@type' => 'Organization',
            'name' => $brand->brand_name,
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
  </script>
@endpush

@section('content')
  <section class="mx-auto max-w-5xl px-4 py-12 sm:px-6">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
      <a href="{{ route('portfolio.index') }}#sistemas" class="inline-flex items-center gap-2 text-xs font-medium text-slate-400 hover:text-emerald-300 transition-colors">
        <i data-lucide="arrow-left" class="h-4 w-4"></i>
        Volver al catálogo de sistemas
      </a>

      <button
        type="button"
        data-copy-value="{{ route('systems.show', $systemProject->slug) }}"
        data-copy-label="Enlace del sistema"
        class="copy-btn inline-flex items-center gap-1.5 rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-1.5 text-xs font-medium text-slate-200 hover:border-emerald-500/50 hover:text-emerald-300 transition-colors"
      >
        <i data-lucide="share-2" class="h-3.5 w-3.5"></i>
        Copiar enlace
      </button>
    </div>

    <article class="glass-card overflow-hidden rounded-2xl p-6 sm:p-8">
      <div class="flex flex-wrap items-center gap-2.5">
        <span class="rounded-md bg-cyan-500/15 px-2.5 py-1 text-xs font-semibold text-cyan-300">
          {{ $systemProject->category?->name ?? 'Sistema' }}
        </span>
        <span class="rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $systemProject->status_badge_classes }}">
          {{ $systemProject->status }}
        </span>
      </div>

      <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-white sm:text-4xl">
        {{ $systemProject->title }}
      </h1>

      @if ($systemProject->cover_image_url)
        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/80">
          <img
            src="{{ $systemProject->cover_image_url }}"
            alt="{{ $systemProject->title }}"
            class="max-h-[420px] w-full object-cover"
          />
        </div>
      @endif

      <div class="mt-6 text-sm sm:text-base text-slate-300 leading-relaxed whitespace-pre-line">
        {{ $systemProject->description }}
      </div>

      @if (! empty($systemProject->tags))
        <div class="mt-6">
          <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Stack tecnológico</h2>
          <div class="mt-2.5 flex flex-wrap gap-2">
            @foreach ($systemProject->tags as $tag)
              <span class="rounded-lg bg-slate-800/90 px-3 py-1 text-xs font-medium text-slate-200">{{ $tag }}</span>
            @endforeach
          </div>
        </div>
      @endif

      <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-slate-800 pt-6">
        @if ($systemProject->demo_url)
          <a href="{{ $systemProject->demo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
            <i data-lucide="external-link" class="h-4 w-4"></i>
            Abrir demostración
          </a>
        @endif

        @if ($systemProject->repository_url)
          <a href="{{ $systemProject->repository_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-900/80 px-4 py-2.5 text-xs sm:text-sm font-medium text-slate-200 hover:border-cyan-400/50 hover:text-cyan-300 transition-colors">
            <i data-lucide="github" class="h-4 w-4"></i>
            Ver repositorio
          </a>
        @endif

        @if ($brand->whatsapp_href)
          @php
            $waMessage = "Hola {$brand->brand_name}, vi el sistema \"{$systemProject->title}\" en su portafolio y me gustaría recibir más información y precios.";
          @endphp
          <a
            href="{{ $brand->whatsapp_href }}?text={{ rawurlencode($waMessage) }}"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center gap-2 rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-2.5 text-xs sm:text-sm font-semibold text-emerald-300 hover:bg-emerald-500/25 transition-colors"
          >
            <i data-lucide="message-circle" class="h-4 w-4"></i>
            Cotizar por WhatsApp
          </a>
        @endif

        <a
          href="{{ route('portfolio.index', ['sistema' => $systemProject->id]) }}#contacto"
          class="inline-flex items-center gap-2 rounded-xl border border-slate-700 px-4 py-2.5 text-xs sm:text-sm font-medium text-slate-300 hover:border-emerald-500/50 hover:text-emerald-300 transition-colors"
        >
          <i data-lucide="mail" class="h-4 w-4"></i>
          Solicitar cotización
        </a>
      </div>
    </article>

    @if ($relatedSystems->isNotEmpty())
      <div class="mt-12">
        <h2 class="text-lg font-bold text-white">Otros sistemas del portafolio</h2>
        <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          @foreach ($relatedSystems as $related)
            <a href="{{ route('systems.show', $related->slug) }}" class="glass-card block rounded-2xl p-5 hover:border-emerald-500/40 transition-all">
              <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-cyan-300">{{ $related->category?->name ?? 'Sistema' }}</span>
                <span class="rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $related->status_badge_classes }}">{{ $related->status }}</span>
              </div>
              <h3 class="mt-2.5 text-base font-bold text-white">{{ $related->title }}</h3>
              <p class="mt-1.5 text-xs text-slate-400 line-clamp-2">{{ $related->description }}</p>
            </a>
          @endforeach
        </div>
      </div>
    @endif
  </section>
@endsection
