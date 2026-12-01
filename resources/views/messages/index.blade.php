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

    <!-- Filtros por estado -->
    <div class="mt-6 flex flex-wrap gap-2">
      @php
        $tabs = [
          null => ['label' => 'Todos', 'count' => $counts['all'] ?? 0],
          'nuevo' => ['label' => 'Nuevos', 'count' => $counts['nuevo'] ?? 0],
          'leido' => ['label' => 'Leídos', 'count' => $counts['leido'] ?? 0],
          'respondido' => ['label' => 'Respondidos', 'count' => $counts['respondido'] ?? 0],
        ];
      @endphp
      @foreach ($tabs as $statusKey => $tab)
        @php $isActive = $activeStatus === $statusKey; @endphp
        <a
          href="{{ $statusKey ? route('messages.index', ['status' => $statusKey]) : route('messages.index') }}"
          class="rounded-lg px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $isActive ? 'bg-emerald-500 text-slate-950' : 'border border-slate-800 bg-slate-900/70 text-slate-300 hover:border-slate-700' }}"
        >
          {{ $tab['label'] }} ({{ $tab['count'] }})
        </a>
      @endforeach
    </div>

    <div class="mt-6 space-y-4">
      @forelse ($messages as $msg)
        <article class="glass-card rounded-2xl p-6">
          <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
              <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-base font-bold text-white">{{ $msg->sender_name }}</h2>
                <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $msg->status === 'nuevo' ? 'border-emerald-500/40 bg-emerald-500/15 text-emerald-300' : ($msg->status === 'respondido' ? 'border-cyan-500/40 bg-cyan-500/15 text-cyan-300' : 'border-slate-700 bg-slate-800 text-slate-300') }}">
                  {{ $msg->status === 'leido' ? 'Leído' : ucfirst($msg->status) }}
                </span>
                @if ($msg->systemProject)
                  <span class="rounded-md bg-slate-800 px-2 py-0.5 text-[11px] text-cyan-300">
                    Sistema: {{ $msg->systemProject->title }}
                  </span>
                @endif
              </div>
              <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-400">
                @if ($msg->resolved_email)
                  <span>Correo: <span class="text-slate-200">{{ $msg->resolved_email }}</span></span>
                @endif
                @if ($msg->formatted_phone)
                  <span>Teléfono: <span class="text-slate-200">{{ $msg->formatted_phone }}</span></span>
                @endif
                @if (! $msg->resolved_email && ! $msg->formatted_phone && $msg->sender_contact)
                  <span>Contacto: <span class="text-slate-200">{{ $msg->sender_contact }}</span></span>
                @endif
                <span>· {{ $msg->created_at->diffForHumans() }}</span>
              </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
              @if ($msg->whatsapp_reply_url)
                <a
                  href="{{ $msg->whatsapp_reply_url }}"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-2.5 py-1.5 text-xs font-medium text-emerald-300 hover:bg-emerald-500/20 transition-colors"
                >
                  <i data-lucide="message-circle" class="h-3.5 w-3.5"></i>
                  WhatsApp
                </a>
              @endif

              @if ($msg->email_reply_url)
                <a
                  href="{{ $msg->email_reply_url }}"
                  class="inline-flex items-center gap-1.5 rounded-lg border border-cyan-500/40 bg-cyan-500/10 px-2.5 py-1.5 text-xs font-medium text-cyan-300 hover:bg-cyan-500/20 transition-colors"
                >
                  <i data-lucide="mail" class="h-3.5 w-3.5"></i>
                  Correo
                </a>
              @endif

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
          @if ($activeStatus)
            No hay mensajes con el estado seleccionado.
          @else
            Todavía no hay mensajes recibidos. Cuando un cliente llene el formulario de contacto, aparecerá aquí.
          @endif
        </div>
      @endforelse
    </div>

    <div class="mt-6">
      {{ $messages->links() }}
    </div>
  </section>
@endsection
