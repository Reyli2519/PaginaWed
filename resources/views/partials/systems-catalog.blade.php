<section id="sistemas" class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
  <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
      <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Portafolio</span>
      <h2 class="mt-1 text-2xl font-bold text-white sm:text-3xl">Sistemas publicados</h2>
      <p class="mt-1.5 text-sm text-slate-400">
        Explora nuestros proyectos en producción y haz clic en cualquiera para ver su ficha técnica y demostración.
      </p>
    </div>

    @auth
      <button data-open-add-modal type="button" class="inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-2.5 text-xs font-semibold text-emerald-300 hover:bg-emerald-500/20 transition-colors">
        <i data-lucide="plus" class="h-4 w-4"></i>
        Agregar sistema
      </button>
    @endauth
  </div>

  <!-- Buscador y filtros combinables -->
  <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div class="relative w-full sm:flex-1 sm:max-w-md">
      <i data-lucide="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500"></i>
      <input
        id="system-search"
        type="search"
        placeholder="Buscar por nombre, descripción o tecnología..."
        aria-label="Buscar sistemas"
        class="w-full rounded-xl border border-slate-800 bg-slate-900/80 pl-10 pr-3.5 py-2.5 sm:py-2 text-xs sm:text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none"
      />
    </div>

    <div class="flex items-center justify-between sm:justify-end gap-2.5">
      <select
        id="status-filter"
        aria-label="Filtrar por estado"
        class="flex-1 sm:flex-none rounded-xl border border-slate-800 bg-slate-900/80 px-3 py-2.5 sm:py-2 text-xs text-slate-200 focus:border-emerald-500 focus:outline-none"
      >
        <option value="all">Todos los estados</option>
        <option value="En vivo">En vivo</option>
        <option value="Demo">Demo</option>
        <option value="Open Source">Open Source</option>
      </select>

      <span id="visible-systems-count" class="text-xs text-slate-400 whitespace-nowrap">
        {{ $systems->count() }} {{ $systems->count() === 1 ? 'sistema' : 'sistemas' }}
      </span>
    </div>
  </div>

  <!-- Filtros de categoría -->
  <div class="mt-4 flex flex-wrap gap-2" id="filter-bar">
    <button type="button" data-filter="all" class="filter-btn rounded-lg bg-emerald-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 transition-colors">
      Todos ({{ $systems->count() }})
    </button>
    @foreach ($categories as $category)
      <button type="button" data-filter="{{ $category->slug }}" class="filter-btn rounded-lg border border-slate-800 bg-slate-900/70 px-3.5 py-1.5 text-xs font-medium text-slate-300 hover:border-slate-700 transition-colors">
        {{ $category->name }}
      </button>
    @endforeach
  </div>

  <!-- Grid de sistemas -->
  <div id="systems-grid" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($systems as $system)
      <x-system-card :system="$system" />
    @empty
      <div class="col-span-full glass-card rounded-2xl p-8 text-center text-sm text-slate-400">
        No hay sistemas publicados todavía.
      </div>
    @endforelse
  </div>

  <div id="empty-filter-state" class="hidden mt-8 glass-card rounded-2xl p-8 text-center text-sm text-slate-400 space-y-3">
    <p>No encontramos sistemas que coincidan con tu búsqueda o filtros.</p>
    <div class="flex flex-wrap items-center justify-center gap-2">
      <button id="reset-catalog-filters" type="button" class="rounded-lg border border-slate-700 bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-slate-200 hover:border-emerald-500/50 hover:text-emerald-300 transition-colors">
        Limpiar filtros
      </button>
      <a href="#contacto" class="rounded-lg bg-emerald-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
        Solicitar sistema a medida
      </a>
    </div>
  </div>
</section>
