<section id="contacto" class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
  <div class="grid gap-10 lg:grid-cols-2">
    <div>
      <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Contacto directo</span>
      <h2 class="mt-1 text-2xl font-bold text-white sm:text-3xl">Hablemos sobre tu próximo sistema</h2>
      <p class="mt-3 text-sm text-slate-400 leading-relaxed">
        Escríbenos directamente por correo, WhatsApp o envíanos los detalles de tu proyecto en el formulario y te responderemos a la brevedad.
      </p>

      <div class="mt-7 space-y-3.5">
        <div class="glass-card flex items-center justify-between gap-3 rounded-xl p-4">
          <div class="flex items-center gap-3 min-w-0">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-400">
              <i data-lucide="mail" class="h-4 w-4"></i>
            </span>
            <div class="min-w-0">
              <p class="text-xs text-slate-400">Correo electrónico</p>
              <a href="mailto:{{ $brand->email }}" class="truncate block text-sm font-medium text-white hover:text-emerald-300 transition-colors">
                {{ $brand->email }}
              </a>
            </div>
          </div>
          <button type="button" data-copy-value="{{ $brand->email }}" data-copy-label="Correo" class="copy-btn shrink-0 rounded-lg border border-slate-700 px-2.5 py-1.5 text-xs text-slate-300 hover:border-emerald-500/50 hover:text-emerald-300 transition-colors">
            Copiar
          </button>
        </div>

        <div class="glass-card flex items-center justify-between gap-3 rounded-xl p-4">
          <div class="flex items-center gap-3 min-w-0">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-cyan-500/15 text-cyan-400">
              <i data-lucide="message-circle" class="h-4 w-4"></i>
            </span>
            <div class="min-w-0">
              <p class="text-xs text-slate-400">WhatsApp / Teléfono</p>
              @if ($brand->whatsapp_href)
                <a href="{{ $brand->whatsapp_href }}" target="_blank" rel="noopener noreferrer" class="truncate block text-sm font-medium text-emerald-300 hover:underline">
                  {{ $brand->phone }}
                </a>
              @else
                <p class="truncate text-sm font-medium text-white">{{ $brand->phone }}</p>
              @endif
            </div>
          </div>
          <div class="flex shrink-0 items-center gap-1.5">
            @if ($brand->whatsapp_href)
              <a href="{{ $brand->whatsapp_href }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-emerald-500/15 border border-emerald-500/30 px-2.5 py-1.5 text-xs font-medium text-emerald-300 hover:bg-emerald-500/25 transition-colors">
                WhatsApp
              </a>
            @endif
            <button type="button" data-copy-value="{{ $brand->phone }}" data-copy-label="Teléfono" class="copy-btn rounded-lg border border-slate-700 px-2.5 py-1.5 text-xs text-slate-300 hover:border-emerald-500/50 hover:text-emerald-300 transition-colors">
              Copiar
            </button>
          </div>
        </div>

        <div class="glass-card flex items-center justify-between rounded-xl p-4">
          <div class="flex items-center gap-3 min-w-0">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-700/60 text-slate-200">
              <i data-lucide="github" class="h-4 w-4"></i>
            </span>
            <div class="min-w-0">
              <p class="text-xs text-slate-400">GitHub / Repositorios</p>
              <a href="{{ $brand->github_href }}" target="_blank" rel="noopener noreferrer" class="truncate block text-sm font-medium text-emerald-300 hover:underline">
                {{ $brand->github_display }}
              </a>
            </div>
          </div>
          <button type="button" data-copy-value="{{ $brand->github_href }}" data-copy-label="Enlace de GitHub" class="copy-btn rounded-lg border border-slate-700 px-2.5 py-1.5 text-xs text-slate-300 hover:border-emerald-500/50 hover:text-emerald-300 transition-colors">
            Copiar
          </button>
        </div>
      </div>
    </div>

    <!-- Formulario de contacto persistente en BD -->
    <form action="{{ route('contact.store') }}" method="POST" class="glass-card rounded-2xl p-6 space-y-4">
      @csrf
      <div class="hidden" aria-hidden="true">
        <label for="website">Sitio web</label>
        <input id="website" name="website" type="text" value="" tabindex="-1" autocomplete="off" />
      </div>
      <h3 class="text-base font-semibold text-white">Enviar mensaje rápido</h3>

      <div>
        <label for="sender_name" class="block text-xs font-medium text-slate-300 mb-1.5">Tu nombre o empresa</label>
        <input id="sender_name" name="sender_name" type="text" required value="{{ old('sender_name') }}" placeholder="Ej. Comercial Los Andes C.A." class="w-full rounded-xl border border-slate-700 bg-slate-900/90 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none" />
      </div>

      <div>
        <label for="sender_contact" class="block text-xs font-medium text-slate-300 mb-1.5">Tu correo o WhatsApp</label>
        <input id="sender_contact" name="sender_contact" type="text" required value="{{ old('sender_contact') }}" placeholder="nombre@empresa.com o +58 412..." class="w-full rounded-xl border border-slate-700 bg-slate-900/90 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none" />
      </div>

      @if ($systems->isNotEmpty())
        <div>
          <label for="system_project_id" class="block text-xs font-medium text-slate-300 mb-1.5">Sistema de interés (opcional)</label>
          <select id="system_project_id" name="system_project_id" class="w-full rounded-xl border border-slate-700 bg-slate-900/90 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none">
            <option value="">Consulta general / Sistema a medida</option>
            @php $selectedSystemId = old('system_project_id', request()->query('sistema')); @endphp
            @foreach ($systems as $sys)
              <option value="{{ $sys->id }}" @selected($selectedSystemId == $sys->id)>{{ $sys->title }}</option>
            @endforeach
          </select>
        </div>
      @endif

      <div>
        <label for="message" class="block text-xs font-medium text-slate-300 mb-1.5">¿Qué sistema necesitas?</label>
        <textarea id="message" name="message" rows="4" required placeholder="Cuéntame brevemente qué proceso quieres automatizar o qué sistema viste en mi portafolio..." class="w-full rounded-xl border border-slate-700 bg-slate-900/90 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none">{{ old('message') }}</textarea>
      </div>

      <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
        <i data-lucide="send" class="h-4 w-4"></i>
        Enviar mensaje
      </button>

      @if (session('contact_success'))
        <p class="text-xs text-emerald-300 bg-emerald-500/10 border border-emerald-500/30 rounded-lg p-3">
          {{ session('contact_success') }}
        </p>
      @endif
    </form>
  </div>
</section>
