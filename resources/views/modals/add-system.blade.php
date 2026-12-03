<div
  id="add-system-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="add-system-modal-title"
  data-open-on-load="{{ $errors->addSystem->any() ? '1' : '0' }}"
  class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm overflow-y-auto"
>
  <form action="{{ route('systems.store') }}" method="POST" enctype="multipart/form-data" class="glass-card w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl p-5 sm:p-6 space-y-4 shadow-2xl my-auto">
    @csrf
    <div class="flex items-center justify-between">
      <h3 id="add-system-modal-title" class="text-lg font-bold text-white">Publicar nuevo sistema</h3>
      <button data-close-add-modal type="button" aria-label="Cerrar" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white">
        <i data-lucide="x" class="h-5 w-5"></i>
      </button>
    </div>

    @if ($errors->addSystem->any())
      <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-3 text-xs text-rose-200">
        <ul class="list-disc pl-4 space-y-0.5">
          @foreach ($errors->addSystem->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div>
      <label for="new-sys-title" class="block text-xs font-medium text-slate-300 mb-1">Nombre del sistema</label>
      <input id="new-sys-title" name="title" type="text" required value="{{ old('title') }}" placeholder="Ej. Control de Inventario PyME" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div>
        <label for="new-sys-cat" class="block text-xs font-medium text-slate-300 mb-1">Categoría</label>
        <select id="new-sys-cat" name="category_id" required class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="new-sys-status" class="block text-xs font-medium text-slate-300 mb-1">Estado</label>
        <select id="new-sys-status" name="status" required class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">
          <option value="En vivo" @selected(old('status') === 'En vivo')>En vivo</option>
          <option value="Demo" @selected(old('status') === 'Demo')>Demo</option>
          <option value="Open Source" @selected(old('status') === 'Open Source')>Open Source</option>
        </select>
      </div>
    </div>

    <div>
      <label for="new-sys-desc" class="block text-xs font-medium text-slate-300 mb-1">Descripción breve</label>
      <textarea id="new-sys-desc" name="description" rows="3" required placeholder="¿Qué problema resuelve y para quién está pensado?" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">{{ old('description') }}</textarea>
    </div>

    <div>
      <label for="new-sys-tags" class="block text-xs font-medium text-slate-300 mb-1">Tecnologías (separadas por coma)</label>
      <input id="new-sys-tags" name="tags" type="text" value="{{ old('tags') }}" placeholder="Ej. Laravel, Tailwind CSS, MySQL" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div>
        <label for="new-sys-url" class="block text-xs font-medium text-slate-300 mb-1">Enlace a la demo (opcional)</label>
        <input id="new-sys-url" name="demo_url" type="text" value="{{ old('demo_url') }}" placeholder="https://tu-sistema.com o /demos/..." class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
      </div>
      <div>
        <label for="new-sys-repo" class="block text-xs font-medium text-slate-300 mb-1">Enlace a GitHub (opcional)</label>
        <input id="new-sys-repo" name="repository_url" type="url" value="{{ old('repository_url') }}" placeholder="https://github.com/..." class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
      </div>
    </div>

    <div>
      <label for="new-sys-cover" class="block text-xs font-medium text-slate-300 mb-1">Captura / Portada del sistema (opcional, máx. 3 MB)</label>
      <input id="new-sys-cover" name="cover_image" type="file" accept="image/png,image/jpeg,image/webp" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-500/20 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-emerald-300 hover:file:bg-emerald-500/30" />
    </div>

    <div class="flex justify-end gap-2 pt-2">
      <button data-close-add-modal type="button" class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-medium text-slate-300 hover:bg-slate-800">Cancelar</button>
      <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-emerald-400">Guardar sistema</button>
    </div>
  </form>
</div>
