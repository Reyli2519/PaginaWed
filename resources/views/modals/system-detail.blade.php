<div id="detail-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm overflow-y-auto">
  <div class="glass-card w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl p-5 sm:p-6 shadow-2xl my-auto">
    <div class="flex items-start justify-between gap-4">
      <div>
        <span id="modal-category" class="inline-block rounded-md bg-emerald-500/15 px-2.5 py-0.5 text-xs font-medium text-emerald-300"></span>
        <h3 id="modal-title" class="mt-2 text-xl font-bold text-white"></h3>
      </div>
      <button data-close-detail-modal type="button" aria-label="Cerrar" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white">
        <i data-lucide="x" class="h-5 w-5"></i>
      </button>
    </div>

    <div id="modal-cover-wrap" class="hidden mt-4 overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
      <img id="modal-cover-img" src="" alt="" class="max-h-52 w-full object-cover" />
    </div>

    <p id="modal-desc" class="mt-3 text-sm text-slate-300 leading-relaxed"></p>

    <div class="mt-4">
      <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tecnologías</p>
      <div id="modal-tags" class="mt-2 flex flex-wrap gap-1.5"></div>
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-slate-800 pt-4">
      @auth
        <div class="flex items-center gap-2">
          <button id="open-edit-system-btn" type="button" class="inline-flex items-center gap-1.5 rounded-lg border border-cyan-500/30 px-3 py-2 text-xs font-medium text-cyan-300 hover:bg-cyan-500/10">
            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
            Editar
          </button>
          <form id="delete-system-form" method="POST" action="" onsubmit="return confirm('¿Seguro que deseas eliminar este sistema de la base de datos?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-rose-500/30 px-3 py-2 text-xs font-medium text-rose-300 hover:bg-rose-500/10">
              <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
              Eliminar
            </button>
          </form>
        </div>
      @else
        <span></span>
      @endauth

      <div class="flex items-center gap-2">
        <a id="modal-repo-link" href="#" target="_blank" rel="noopener noreferrer" class="hidden inline-flex items-center gap-1.5 rounded-xl border border-slate-700 px-3 py-2 text-xs font-medium text-slate-200 hover:border-cyan-400/50 hover:text-cyan-300">
          <i data-lucide="github" class="h-3.5 w-3.5"></i>
          Repo
        </a>
        <a id="modal-demo-link" href="#contacto" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-emerald-400">
          Abrir demo / repositorio
        </a>
      </div>
    </div>
  </div>
</div>
