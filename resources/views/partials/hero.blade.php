<section id="inicio" class="relative overflow-hidden grid-bg border-b border-slate-800/70">
  <div class="pointer-events-none absolute -top-24 left-1/2 h-80 w-80 -translate-x-1/2 rounded-full bg-emerald-500/15 blur-3xl"></div>
  <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-24">
    <div class="max-w-3xl">
      <div class="mb-4 sm:mb-5 inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-[11px] sm:text-xs font-medium text-emerald-300">
        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
        <span>{{ $brand->location_badge }}</span>
      </div>

      <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-5xl leading-tight">
        {{ $brand->hero_title }}
      </h1>

      <p class="mt-4 sm:mt-5 text-sm sm:text-lg text-slate-300 leading-relaxed">
        {{ $brand->hero_subtitle }}
      </p>

      <div class="mt-7 sm:mt-8 flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3">
        <a href="#sistemas" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-emerald-500/20 hover:bg-emerald-400 transition-colors">
          <i data-lucide="layout-grid" class="h-4 w-4"></i>
          Explorar sistemas
        </a>
        @auth
          <button data-open-add-modal type="button" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-900/80 px-5 py-3 text-sm font-semibold text-slate-200 hover:border-cyan-400/50 hover:text-cyan-300 transition-colors">
            <i data-lucide="plus-circle" class="h-4 w-4"></i>
            Publicar nuevo sistema
          </button>
        @else
          <a href="#contacto" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-900/80 px-5 py-3 text-sm font-semibold text-slate-200 hover:border-cyan-400/50 hover:text-cyan-300 transition-colors">
            <i data-lucide="message-square" class="h-4 w-4"></i>
            Solicitar cotización
          </a>
        @endauth
      </div>
    </div>
  </div>
</section>
