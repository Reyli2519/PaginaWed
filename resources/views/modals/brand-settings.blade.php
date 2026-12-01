<div id="brand-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
  <form action="{{ route('brand.update') }}" method="POST" class="glass-card w-full max-w-lg rounded-2xl p-6 space-y-4 shadow-2xl">
    @csrf
    @method('PUT')
    <div class="flex items-center justify-between">
      <h3 class="text-lg font-bold text-white">Personalizar marca y contacto</h3>
      <button data-close-brand-modal type="button" aria-label="Cerrar" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white">
        <i data-lucide="x" class="h-5 w-5"></i>
      </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div>
        <label for="edit-brand-name" class="block text-xs font-medium text-slate-300 mb-1">Nombre de tu marca</label>
        <input id="edit-brand-name" name="brand_name" type="text" required value="{{ old('brand_name', $brand->brand_name) }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
      </div>
      <div>
        <label for="edit-location" class="block text-xs font-medium text-slate-300 mb-1">Ubicación / Etiqueta</label>
        <input id="edit-location" name="location_badge" type="text" required value="{{ old('location_badge', $brand->location_badge) }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
      </div>
    </div>

    <div>
      <label for="edit-email" class="block text-xs font-medium text-slate-300 mb-1">Correo electrónico</label>
      <input id="edit-email" name="email" type="email" required value="{{ old('email', $brand->email) }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div>
        <label for="edit-phone" class="block text-xs font-medium text-slate-300 mb-1">WhatsApp / Teléfono</label>
        <input id="edit-phone" name="phone" type="text" required value="{{ old('phone', $brand->phone) }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
      </div>
      <div>
        <label for="edit-github" class="block text-xs font-medium text-slate-300 mb-1">Enlace de GitHub</label>
        <input id="edit-github" name="github_url" type="text" required value="{{ old('github_url', $brand->github_url) }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none" />
      </div>
    </div>

    <div class="flex justify-end gap-2 pt-2">
      <button data-close-brand-modal type="button" class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-medium text-slate-300 hover:bg-slate-800">Cancelar</button>
      <button type="submit" class="rounded-xl bg-emerald-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-emerald-400">Aplicar cambios</button>
    </div>
  </form>
</div>
