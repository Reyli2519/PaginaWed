@extends('layouts.app')

@section('title', 'Mensajes de Contacto · ' . $brand->brand_name)

@section('content')
  <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Bandeja de entrada</span>
        <h1 class="mt-1 text-2xl font-bold text-white sm:text-3xl">Mensajes y solicitudes</h1>
        <p class="mt-1 text-sm text-slate-400">Consultas enviadas desde el formulario de contacto del portafolio.</p>
      </div>
      <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-900/80 px-4 py-2.5 text-xs font-semibold text-slate-200 hover:border-emerald-500/50 hover:text-emerald-300">
        <i data-lucide="arrow-left" class="h-4 w-4"></i>
        Volver al portafolio
      </a>
    </div>

    <div class="mt-8 space-y-4">
      @forelse ($messages as $msg)
        <article class="glass-card rounded-2xl p-6">
          <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-base font-bold text-white">{{ $msg->sender_name }}</h2>
                <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $msg->status === 'nuevo' ? 'border-emerald-500/40 bg-emerald-500/15 text-emerald-300' : ($msg->status === 'respondido' ? 'border-cyan-500/40 bg-cyan-500/15 text-cyan-300' : 'border-slate-700 bg-slate-800 text-slate-300') }}">
                  {{ ucfirst($msg->status) }}
                </span>
                @if ($msg->systemProject)
                  <span class="rounded-md bg-slate-800 px-2 py-0.5 text-[11px] text-cyan-300">
                    Sistema: {{ $msg->systemProject->title }}
                  </span>
                @endif
              </div>
              <p class="mt-1 text-xs text-slate-400">
                Contacto: <span class="text-slate-200">{{ $msg->sender_contact }}</span> · {{ $msg->created_at->diffForHumans() }}
              </p>
            </div>

            <div class="flex items-center gap-2">
              <form action="{{ route('messages.status', $msg) }}" method="POST" class="inline-flex items-center gap-1.5">
                @csrf
                @method('PATCH')
                <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-700 bg-slate-900 px-2.5 py-1.5 text-xs text-slate-200 focus:border-emerald-500 focus:outline-none">
                  <option value="nuevo" @selected($msg->status === 'nuevo')>Nuevo</option>
                  <option value="leido" @selected($msg->status === 'leido')>Leído</option>
                  <option value="respondido" @selected($msg->status === 'respondido')>Respondido</option>
                </select>
              </form>

              <form action="{{ route('messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('¿Eliminar este mensaje?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg border border-rose-500/30 p-1.5 text-rose-300 hover:bg-rose-500/10" title="Eliminar">
                  <i data-lucide="trash-2" class="h-4 w-4"></i>
                </button>
              </form>
            </div>
          </div>

          <p class="mt-4 text-sm text-slate-300 leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
        </article>
      @empty
        <div class="glass-card rounded-2xl p-10 text-center text-sm text-slate-400">
          Todavía no hay mensajes recibidos. Cuando un cliente llene el formulario de contacto, aparecerá aquí.
        </div>
      @endforelse
    </div>

    <div class="mt-6">
      {{ $messages->links() }}
    </div>
  </section>
@endsection
