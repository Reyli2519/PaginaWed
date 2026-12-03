<div
  id="edit-system-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="edit-system-modal-title"
  data-open-on-load="{{ $errors->editSystem->any() ? '1' : '0' }}"
  class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm overflow-y-auto"
>
  <form id="edit-system-form" action="{{ old('_edit_action', '') }}" method="POST" enctype="multipart/form-data" class="glass-card w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl p-5 sm:p-6 space-y-4 shadow-2xl my-auto">
    @csrf
    @method('PUT')
    <input type="hidden" id="edit-sys-action-backup" name="_edit_action" value="{{ old('_edit_action', '') }}" />

    <div class="flex items-center justify-between">
      <h3 id="edit-system-modal-title" class="text-lg font-bold text-white">Editar sistema</h3>
      <button data-close-edit-modal type="button" aria-label="Cerrar" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white">
        <i data-lucide="x" class="h-5 w-5"></i>
      </button>
    </div>

    @if ($errors->editSystem->any())
      <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-3 text-xs text-rose-200">
        <ul class="list-disc pl-4 space-y-0.5">
          @foreach ($errors->editSystem->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div>
      <label for="edit-sys-title" class="block text-xs font-medium text-slate-300 mb-1">Nombre del sistema</label>
      <input id="edit-sys-title" name="title" type="text" required value="{{ old('title') }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div>
        <label for="edit-sys-cat" class="block text-xs font-medium text-slate-300 mb-1">Categoría</label>
        <select id="edit-sys-cat" name="category_id" required class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label for="edit-sys-status" class="block text-xs font-medium text-slate-300 mb-1">Estado</label>
        <select id="edit-sys-status" name="status" required class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">
          <option value="En vivo" @selected(old('status') === 'En vivo')>En vivo</option>
          <option value="Demo" @selected(old('status') === 'Demo')>Demo</option>
          <option value="Open Source" @selected(old('status') === 'Open Source')>Open Source</option>
        </select>
      </div>
    </div>

    <div>
      <label for="edit-sys-desc" class="block text-xs font-medium text-slate-300 mb-1">Descripción breve</label>
      <textarea id="edit-sys-desc" name="description" rows="3" required class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">{{ old('description') }}</textarea>
    </div>

    <div>
      <label for="edit-sys-tags" class="block text-xs font-medium text-slate-300 mb-1">Tecnologías (separadas por coma)</label>
      <input id="edit-sys-tags" name="tags" type="text" value="{{ old('tags') }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div>
        <label for="edit-sys-url" class="block text-xs font-medium text-slate-300 mb-1">Enlace a la demo (opcional)</label>
        <input id="edit-sys-url" name="demo_url" type="text" value="{{ old('demo_url') }}" placeholder="https://tu-sistema.com o /demos/..." class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
      </div>
      <div>
        <label for="edit-sys-repo" class="block text-xs font-medium text-slate-300 mb-1">Enlace a GitHub (opcional)</label>
        <input id="edit-sys-repo" name="repository_url" type="url" value="{{ old('repository_url') }}" placeholder="https://github.com/..." class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
      </div>
    </div>

    <div class="space-y-2">
      <label for="edit-sys-cover" class="block text-xs font-medium text-slate-300">Nueva portada (opcional, máx. 3 MB)</label>
      <input id="edit-sys-cover" name="cover_image" type="file" accept="image/png,image/jpeg,image/webp" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-500/20 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-emerald-300 hover:file:bg-emerald-500/30" />
      <label id="edit-remove-cover-wrap" class="hidden items-center gap-2 text-xs text-slate-400 cursor-pointer">
        <input id="edit-remove-cover" type="checkbox" name="remove_cover" value="1" class="rounded border-slate-700 bg-slate-900 text-rose-500 focus:ring-rose-500" />
        Quitar imagen de portada actual
      </label>
    </div>

    <div class="flex justify-end gap-2 pt-2">
      <button data-close-edit-modal type="button" class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-medium text-slate-300 hover:bg-slate-800">Cancelar</button>
      <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-emerald-400">Guardar cambios</button>
    </div>
  </form>
</div>
