@extends('layouts.app')

@section('title', 'Administrar Planes y Precios · ' . $brand->brand_name)

@section('content')
  <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 space-y-8">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Administración</span>
        <h1 class="mt-1 text-2xl font-bold text-white sm:text-3xl">Planes y Precios</h1>
        <p class="mt-1 text-xs sm:text-sm text-slate-400">
          Edita los precios en USD (la conversión a Bs BCV es automática), beneficios, textos y visibilidad de cada plan.
        </p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('portfolio.index') }}#planes" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 bg-slate-900/80 px-3.5 py-2 text-xs font-semibold text-slate-200 hover:border-emerald-500/50 hover:text-emerald-300">
          <i data-lucide="eye" class="h-3.5 w-3.5"></i>
          Ver en la web
        </a>
        <a href="{{ route('messages.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 bg-slate-900/80 px-3.5 py-2 text-xs font-semibold text-slate-200 hover:border-cyan-400/50 hover:text-cyan-300">
          <i data-lucide="inbox" class="h-3.5 w-3.5"></i>
          Mensajes
        </a>
      </div>
    </div>

    <!-- Planes existentes -->
    <div class="grid gap-6 lg:grid-cols-2">
      @foreach ($plans as $plan)
        <div class="glass-card rounded-2xl p-5 sm:p-6 {{ $plan->is_featured ? 'border-emerald-500/40' : '' }} space-y-4">
          <div class="flex items-center justify-between gap-2 border-b border-slate-800 pb-3">
            <div class="flex items-center gap-2">
              <span class="rounded-lg bg-slate-800 px-2 py-0.5 font-mono text-[11px] text-slate-300">#{{ $plan->sort_order }}</span>
              <h2 class="text-base font-bold text-white">{{ $plan->name }}</h2>
              @if (! $plan->is_active)
                <span class="rounded-full bg-slate-800 px-2 py-0.5 text-[10px] text-slate-400">Oculto</span>
              @endif
            </div>

            <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar el plan {{ $plan->name }}?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="rounded-lg border border-rose-500/30 p-1.5 text-rose-300 hover:bg-rose-500/10" title="Eliminar plan">
                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
              </button>
            </form>
          </div>

          <form action="{{ route('admin.plans.update', $plan) }}" method="POST" class="space-y-3.5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs text-slate-300 mb-1">Nombre del plan</label>
                <input name="name" type="text" required value="{{ $plan->name }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
              </div>
              <div>
                <label class="block text-xs text-slate-300 mb-1">Etiqueta superior</label>
                <input name="tag" type="text" required value="{{ $plan->tag }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div>
                <label class="block text-xs text-slate-300 mb-1">Precio USD (vacío = A medida)</label>
                <input name="price_usd" type="number" step="0.01" min="0" value="{{ $plan->price_usd !== null ? $plan->formatted_price_usd : '' }}" placeholder="Ej. 50" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
              </div>
              <div>
                <label class="block text-xs text-slate-300 mb-1">Texto si no tiene precio</label>
                <input name="price_label" type="text" value="{{ $plan->price_label }}" placeholder="A medida" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
              </div>
              <div>
                <label class="block text-xs text-slate-300 mb-1">Orden</label>
                <input name="sort_order" type="number" min="0" value="{{ $plan->sort_order }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
              </div>
            </div>

            <div>
              <label class="block text-xs text-slate-300 mb-1">Descripción breve</label>
              <textarea name="description" rows="2" required class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none">{{ $plan->description }}</textarea>
            </div>

            <div>
              <label class="block text-xs text-slate-300 mb-1">Beneficios incluidos (uno por línea)</label>
              <textarea name="features_text" rows="4" required class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none">{{ implode("\n", $plan->features ?? []) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs text-slate-300 mb-1">Texto del botón</label>
                <input name="cta_text" type="text" required value="{{ $plan->cta_text }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
              </div>
              <div>
                <label class="block text-xs text-slate-300 mb-1">Mensaje de WhatsApp (opcional)</label>
                <input name="wa_text" type="text" value="{{ $plan->wa_text }}" placeholder="Se genera automático si se deja vacío" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
              </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
              <div class="flex flex-wrap items-center gap-4 text-xs text-slate-300">
                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                  <input type="hidden" name="is_featured" value="0" />
                  <input type="checkbox" name="is_featured" value="1" @checked($plan->is_featured) class="rounded border-slate-700 bg-slate-900 text-emerald-500" />
                  Destacar (Más popular)
                </label>
                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                  <input type="hidden" name="is_active" value="0" />
                  <input type="checkbox" name="is_active" value="1" @checked($plan->is_active) class="rounded border-slate-700 bg-slate-900 text-emerald-500" />
                  Visible en portada
                </label>
              </div>

              <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500 px-4 py-2 text-xs font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
                <i data-lucide="save" class="h-3.5 w-3.5"></i>
                Guardar cambios
              </button>
            </div>
          </form>
        </div>
      @endforeach
    </div>

    <!-- Crear nuevo plan -->
    <div class="glass-card rounded-2xl p-5 sm:p-6 space-y-4">
      <div>
        <h2 class="text-base font-bold text-white">Agregar nuevo plan</h2>
        <p class="text-xs text-slate-400">Añade un nuevo paquete promocional o servicio a la tabla de precios.</p>
      </div>

      <form action="{{ route('admin.plans.store') }}" method="POST" class="space-y-3.5">
        @csrf
        <input type="hidden" name="is_active" value="1" />

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
          <div>
            <label class="block text-xs text-slate-300 mb-1">Nombre del plan</label>
            <input name="name" type="text" required placeholder="Ej. Landing Express" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs text-slate-300 mb-1">Etiqueta</label>
            <input name="tag" type="text" required placeholder="Ej. Emprendedores" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs text-slate-300 mb-1">Precio USD (opcional)</label>
            <input name="price_usd" type="number" step="0.01" min="0" placeholder="Ej. 45" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs text-slate-300 mb-1">Orden</label>
            <input name="sort_order" type="number" min="0" value="{{ $plans->count() + 1 }}" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs text-slate-300 mb-1">Descripción breve</label>
            <textarea name="description" rows="3" required placeholder="¿Para quién está pensado este plan?" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none"></textarea>
          </div>
          <div>
            <label class="block text-xs text-slate-300 mb-1">Beneficios (uno por línea)</label>
            <textarea name="features_text" rows="3" required placeholder="Diseño adaptable a teléfonos&#10;Botón directo a WhatsApp&#10;Entrega en 3 días" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none"></textarea>
          </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
          <div class="w-full sm:w-64">
            <input name="cta_text" type="text" required value="Solicitar plan" placeholder="Texto del botón" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
          <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-500 px-4 py-2.5 text-xs font-semibold text-slate-950 hover:bg-cyan-400 transition-colors">
            <i data-lucide="plus" class="h-3.5 w-3.5"></i>
            Crear nuevo plan
          </button>
        </div>
      </form>
    </div>
  </section>
@endsection
