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

  <!-- Filtros -->
  <div class="mt-7 flex flex-wrap gap-2" id="filter-bar">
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
        No hay sistemas publicados todavía. Usa el botón <strong>Agregar sistema</strong> para subir el primero.
      </div>
    @endforelse
  </div>

  <div id="empty-filter-state" class="hidden mt-8 glass-card rounded-2xl p-8 text-center text-sm text-slate-400">
    No hay sistemas en esta categoría todavía. Usa el botón <strong>Agregar sistema</strong> para publicar uno.
  </div>
</section>
