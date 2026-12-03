<section id="planes" class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20">
  <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
    <div class="max-w-2xl">
      <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Planes para PyMEs y Empresas</span>
      <h2 class="mt-1 text-2xl font-bold text-white sm:text-3xl">Soluciones claras para impulsar tu marca</h2>
      <p class="mt-2 text-sm text-slate-400">
        Elige el paquete ideal para empezar hoy mismo. Todos incluyen diseño adaptable a teléfonos y atención directa.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5 self-start md:self-auto">
      @auth
        <a href="{{ route('admin.plans.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-3.5 py-2 text-xs font-semibold text-emerald-300 hover:bg-emerald-500/20 transition-colors">
          <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
          Editar planes
        </a>
      @endauth

      <!-- Selector USD / Bs BCV -->
      <div class="inline-flex items-center gap-1 rounded-xl border border-slate-800 bg-slate-900/80 p-1" id="pricing-currency-toggle">
        <button type="button" data-currency="USD" class="pricing-curr-btn rounded-lg bg-emerald-500 px-3 py-1.5 text-xs font-bold text-slate-950 transition-colors">
          USD ($)
        </button>
        <button type="button" data-currency="VES" class="pricing-curr-btn rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-300 hover:text-white transition-colors">
          Bs. (BCV)
        </button>
      </div>
    </div>
  </div>

  <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ($plans as $plan)
      <div class="glass-card min-w-0 relative flex flex-col justify-between rounded-2xl p-5 sm:p-6 {{ $plan->is_featured ? 'border-emerald-500/50 ring-1 ring-emerald-500/25 shadow-xl shadow-emerald-500/10' : 'hover:border-slate-700' }} transition-all">
        <div>
          <div class="flex items-center justify-between gap-2">
            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $plan->is_featured ? 'bg-emerald-500 text-slate-950' : 'border border-slate-700 bg-slate-900 text-cyan-300' }}">
              {{ $plan->tag }}
            </span>
          </div>

          <h3 class="mt-3 text-lg font-bold text-white">{{ $plan->name }}</h3>

          <div class="mt-3">
            @if ($plan->price_usd !== null)
              <p class="text-[11px] text-slate-400">Desde</p>
              <p
                class="text-2xl font-extrabold text-white"
                data-plan-price
                data-usd="{{ $plan->formatted_price_usd }}"
                data-bs="{{ number_format($plan->price_usd * $exchangeRate, 2, ',', '.') }}"
              >
                ${{ $plan->formatted_price_usd }} <span class="text-xs font-medium text-slate-400">USD</span>
              </p>
            @else
              <p class="text-[11px] text-slate-400">Presupuesto</p>
              <p class="text-2xl font-extrabold text-emerald-300">{{ $plan->price_label ?: 'A medida' }}</p>
            @endif
          </div>

          <p class="mt-2.5 text-xs text-slate-400 leading-relaxed">{{ $plan->description }}</p>

          @if (! empty($plan->features))
            <ul class="mt-4 space-y-2 border-t border-slate-800/80 pt-4 text-xs text-slate-300">
              @foreach ($plan->features as $feature)
                <li class="flex items-start gap-2">
                  <i data-lucide="check" class="h-3.5 w-3.5 shrink-0 text-emerald-400 mt-0.5"></i>
                  <span>{{ $feature }}</span>
                </li>
              @endforeach
            </ul>
          @endif
        </div>

        <div class="mt-6 pt-2">
          @if ($brand->whatsapp_href)
            <a
              href="{{ $brand->whatsapp_href }}?text={{ rawurlencode($plan->resolved_wa_text) }}"
              target="_blank"
              rel="noopener noreferrer"
              class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2.5 text-xs font-semibold transition-colors {{ $plan->is_featured ? 'bg-emerald-500 text-slate-950 hover:bg-emerald-400' : 'border border-slate-700 bg-slate-900/90 text-slate-200 hover:border-emerald-500/50 hover:text-emerald-300' }}"
            >
              <i data-lucide="message-circle" class="h-3.5 w-3.5"></i>
              {{ $plan->cta_text }}
            </a>
          @else
            <a href="#contacto" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-500 px-4 py-2.5 text-xs font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
              {{ $plan->cta_text }}
            </a>
          @endif
        </div>
      </div>
    @endforeach
  </div>

  <p class="mt-4 text-center text-[11px] text-slate-500">
    Precios referenciales · Tasa BCV aplicada: Bs. {{ number_format($exchangeRate, 2, ',', '.') }} / USD ({{ $bcvInfo['updated_at'] ?? 'en vivo' }}).
  </p>
</section>
