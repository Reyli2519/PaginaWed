<section id="contacto" class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
  <div class="grid gap-8 lg:gap-10 lg:grid-cols-2">
    <div class="min-w-0">
      <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Contacto directo</span>
      <h2 class="mt-1 text-2xl font-bold text-white sm:text-3xl">Hablemos sobre tu próximo sistema</h2>
      <p class="mt-3 text-sm text-slate-400 leading-relaxed">
        Escríbenos directamente por correo, WhatsApp o envíanos los detalles de tu proyecto en el formulario y te responderemos a la brevedad.
      </p>

      <div class="mt-6 sm:mt-7 space-y-3.5">
        <div class="glass-card flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl p-4">
          <div class="flex items-center gap-3 min-w-0">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-400">
              <i data-lucide="mail" class="h-4 w-4"></i>
            </span>
            <div class="min-w-0">
              <p class="text-xs text-slate-400">Correo electrónico</p>
              <a href="mailto:{{ $brand->email }}" class="break-all sm:truncate block text-sm font-medium text-white hover:text-emerald-300 transition-colors">
                {{ $brand->email }}
              </a>
            </div>
          </div>
          <button type="button" data-copy-value="{{ $brand->email }}" data-copy-label="Correo" class="copy-btn w-full sm:w-auto shrink-0 rounded-lg border border-slate-700 px-3 py-2 sm:py-1.5 text-xs text-slate-300 hover:border-emerald-500/50 hover:text-emerald-300 transition-colors">
            Copiar
          </button>
        </div>

        <div class="glass-card flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl p-4">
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
          <div class="flex shrink-0 items-center gap-2">
            @if ($brand->whatsapp_href)
              <a href="{{ $brand->whatsapp_href }}" target="_blank" rel="noopener noreferrer" class="flex-1 sm:flex-none text-center rounded-lg bg-emerald-500/15 border border-emerald-500/30 px-3 py-2 sm:py-1.5 text-xs font-medium text-emerald-300 hover:bg-emerald-500/25 transition-colors">
                WhatsApp
              </a>
            @endif
            <button type="button" data-copy-value="{{ $brand->phone }}" data-copy-label="Teléfono" class="copy-btn flex-1 sm:flex-none rounded-lg border border-slate-700 px-3 py-2 sm:py-1.5 text-xs text-slate-300 hover:border-emerald-500/50 hover:text-emerald-300 transition-colors">
              Copiar
            </button>
          </div>
        </div>

        <div class="glass-card flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl p-4">
          <div class="flex items-center gap-3 min-w-0">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-700/60 text-slate-200">
              <i data-lucide="github" class="h-4 w-4"></i>
            </span>
            <div class="min-w-0">
              <p class="text-xs text-slate-400">GitHub / Repositorios</p>
              <a href="{{ $brand->github_href }}" target="_blank" rel="noopener noreferrer" class="break-all sm:truncate block text-sm font-medium text-emerald-300 hover:underline">
                {{ $brand->github_display }}
              </a>
            </div>
          </div>
          <button type="button" data-copy-value="{{ $brand->github_href }}" data-copy-label="Enlace de GitHub" class="copy-btn w-full sm:w-auto shrink-0 rounded-lg border border-slate-700 px-3 py-2 sm:py-1.5 text-xs text-slate-300 hover:border-emerald-500/50 hover:text-emerald-300 transition-colors">
            Copiar
          </button>
        </div>
      </div>
    </div>

    <!-- Formulario de contacto persistente en BD (sin validaciones nativas HTML) -->
    <form id="contact-form" action="{{ route('contact.store') }}" method="POST" novalidate class="glass-card min-w-0 w-full rounded-2xl p-5 sm:p-6 space-y-4">
      @csrf
      <div class="hidden" aria-hidden="true">
        <label for="website">Sitio web</label>
        <input id="website" name="website" type="text" value="" tabindex="-1" autocomplete="off" />
      </div>
      <h3 class="text-base font-semibold text-white">Enviar mensaje rápido</h3>

      <div>
        <label for="sender_name" class="block text-xs font-medium text-slate-300 mb-1.5">Tu nombre o empresa</label>
        <input
          id="sender_name"
          name="sender_name"
          type="text"
          autocomplete="name"
          value="{{ old('sender_name') }}"
          placeholder="Ej. Comercial Los Andes C.A."
          class="w-full rounded-xl border {{ $errors->has('sender_name') ? 'border-rose-500/70' : 'border-slate-700' }} bg-slate-900/90 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none transition-colors"
        />
        <p data-error-for="sender_name" class="mt-1 text-xs text-rose-400 {{ $errors->has('sender_name') ? '' : 'hidden' }}">
          {{ $errors->first('sender_name') }}
        </p>
      </div>

      <div>
        <label for="sender_email" class="block text-xs font-medium text-slate-300 mb-1.5">Correo electrónico</label>
        <input
          id="sender_email"
          name="sender_email"
          type="text"
          inputmode="email"
          autocomplete="email"
          value="{{ old('sender_email') }}"
          placeholder="nombre@empresa.com"
          class="w-full rounded-xl border {{ $errors->has('sender_email') ? 'border-rose-500/70' : 'border-slate-700' }} bg-slate-900/90 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none transition-colors"
        />
        <p data-error-for="sender_email" class="mt-1 text-xs text-rose-400 {{ $errors->has('sender_email') ? '' : 'hidden' }}">
          {{ $errors->first('sender_email') }}
        </p>
      </div>

      <div>
        <label for="sender_phone" class="block text-xs font-medium text-slate-300 mb-1.5">Número de WhatsApp / Teléfono</label>
        <div class="flex w-full max-w-full rounded-xl border {{ $errors->has('sender_phone') || $errors->has('country_code') ? 'border-rose-500/70' : 'border-slate-700' }} bg-slate-900/90 focus-within:border-emerald-500 transition-colors overflow-hidden" data-phone-group>
          <select
            id="country_code"
            name="country_code"
            aria-label="Código de país"
            class="w-[108px] sm:w-auto shrink-0 border-r border-slate-700/80 bg-slate-950/90 px-2 sm:px-2.5 py-2.5 text-xs sm:text-sm font-medium text-slate-200 focus:outline-none cursor-pointer"
          >
            @foreach (\App\Http\Requests\StoreContactMessageRequest::COUNTRY_CODES as $code => $label)
              <option value="{{ $code }}" @selected(old('country_code', '+58') === $code)>{{ $label }}</option>
            @endforeach
          </select>
          <input
            id="sender_phone"
            name="sender_phone"
            type="text"
            inputmode="tel"
            autocomplete="tel-national"
            value="{{ old('sender_phone') }}"
            placeholder="424 496 9231"
            class="w-full min-w-0 flex-1 bg-transparent px-3 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none"
          />
        </div>
        <p data-error-for="sender_phone" class="mt-1 text-xs text-rose-400 {{ $errors->has('sender_phone') || $errors->has('country_code') ? '' : 'hidden' }}">
          {{ $errors->first('sender_phone') ?: $errors->first('country_code') }}
        </p>
      </div>

      @if ($systems->isNotEmpty())
        <div>
          <label for="system_project_id" class="block text-xs font-medium text-slate-300 mb-1.5">Sistema de interés (opcional)</label>
          <select id="system_project_id" name="system_project_id" class="w-full max-w-full truncate rounded-xl border border-slate-700 bg-slate-900/90 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none">
            <option value="">Consulta general / Sistema a medida</option>
            @php $selectedSystemId = old('system_project_id', request()->query('sistema')); @endphp
            @foreach ($systems as $sys)
              <option value="{{ $sys->id }}" @selected($selectedSystemId == $sys->id)>{{ $sys->title }}</option>
            @endforeach
          </select>
        </div>
      @endif

      <div>
        <div class="flex items-center justify-between mb-1.5">
          <label for="message" class="block text-xs font-medium text-slate-300">¿Qué sistema necesitas?</label>
          <span id="message-char-count" class="text-[11px] text-slate-500">0 / 3000</span>
        </div>
        <textarea
          id="message"
          name="message"
          rows="4"
          placeholder="Cuéntame brevemente qué proceso quieres automatizar o qué sistema viste en mi portafolio..."
          class="w-full rounded-xl border {{ $errors->has('message') ? 'border-rose-500/70' : 'border-slate-700' }} bg-slate-900/90 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none transition-colors"
        >{{ old('message') }}</textarea>
        <p data-error-for="message" class="mt-1 text-xs text-rose-400 {{ $errors->has('message') ? '' : 'hidden' }}">
          {{ $errors->first('message') }}
        </p>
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
