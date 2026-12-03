@extends('layouts.app')

@section('title', 'AgendaPro · Portal de Citas y Reservas · ' . $brand->brand_name)
@section('meta_description', 'AgendaPro: portal inteligente de citas y reservas online con control de disponibilidad por horario, especialistas y confirmación directa por WhatsApp.')

@section('content')
  <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 space-y-8">
    <!-- Encabezado -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
      <div>
        <div class="flex flex-wrap items-center gap-2">
          <a href="{{ route('portfolio.index') }}#sistemas" class="inline-flex items-center gap-1 text-xs text-slate-400 hover:text-emerald-300 transition-colors">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            Portafolio
          </a>
          <span class="text-slate-600">/</span>
          <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-300">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Sistema en Producción
          </span>
        </div>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
          AgendaPro · Portal de Citas y Reservas
        </h1>
        <p class="mt-1 text-sm text-slate-400">
          Reserva citas en tiempo real con bloqueo automático de horarios ocupados, gestión de estados y recordatorio directo por WhatsApp.
        </p>
      </div>

      <a href="{{ route('portfolio.index') }}#contacto" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500 px-4 py-2.5 text-xs font-semibold text-slate-950 hover:bg-emerald-400 transition-colors self-start lg:self-auto">
        <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
        Implementar en mi negocio
      </a>
    </div>

    <!-- KPIs -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="glass-card rounded-2xl p-5">
        <p class="text-xs font-medium text-slate-400">Total de citas</p>
        <p class="mt-2 text-2xl font-extrabold text-white">{{ $stats['total'] }}</p>
        <p class="mt-1 text-xs text-slate-400">Registradas en agenda</p>
      </div>
      <div class="glass-card rounded-2xl p-5">
        <p class="text-xs font-medium text-slate-400">Pendientes por confirmar</p>
        <p class="mt-2 text-2xl font-extrabold text-amber-300">{{ $stats['pendiente'] }}</p>
        <p class="mt-1 text-xs text-slate-400">Esperando confirmación</p>
      </div>
      <div class="glass-card rounded-2xl p-5">
        <p class="text-xs font-medium text-slate-400">Citas confirmadas</p>
        <p class="mt-2 text-2xl font-extrabold text-emerald-300">{{ $stats['confirmada'] }}</p>
        <p class="mt-1 text-xs text-slate-400">{{ $stats['completada'] }} completadas</p>
      </div>
      <div class="glass-card rounded-2xl p-5">
        <p class="text-xs font-medium text-slate-400">Ingresos proyectados</p>
        <p class="mt-2 text-2xl font-extrabold text-white">${{ number_format($stats['projected_usd'], 2) }}</p>
        <p class="mt-1 text-xs text-cyan-300">{{ $services->count() }} servicios activos</p>
      </div>
    </div>

    <!-- Reservar Cita + Panel de Agenda -->
    <div class="grid gap-6 lg:grid-cols-12">
      <!-- Formulario de Reserva -->
      <form id="booking-form" action="{{ route('apps.bookings.appointments.store') }}" method="POST" novalidate class="lg:col-span-5 glass-card rounded-2xl p-5 sm:p-6 space-y-4">
        @csrf
        <div>
          <h2 class="text-base font-bold text-white">Agendar nueva cita</h2>
          <p class="text-xs text-slate-400">Los horarios ya ocupados se deshabilitan automáticamente.</p>
        </div>

        <div>
          <label for="booking-service" class="block text-xs font-medium text-slate-300 mb-1">Servicio</label>
          <select id="booking-service" name="booking_service_id" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none">
            @foreach ($services as $service)
              <option
                value="{{ $service->id }}"
                data-specialist="{{ $service->specialist_name }}"
                data-duration="{{ $service->duration_minutes }}"
                data-price="{{ number_format($service->price_usd, 2) }}"
                @selected(old('booking_service_id') == $service->id)
              >
                {{ $service->name }} — ${{ number_format($service->price_usd, 2) }} ({{ $service->duration_minutes }} min)
              </option>
            @endforeach
          </select>
          <p id="booking-service-meta" class="mt-1.5 text-[11px] text-cyan-300"></p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label for="booking-date" class="block text-xs font-medium text-slate-300 mb-1">Fecha</label>
            <input
              id="booking-date"
              name="appointment_date"
              type="date"
              min="{{ now()->toDateString() }}"
              value="{{ old('appointment_date', now()->addDay()->toDateString()) }}"
              class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none"
            />
          </div>
          <div>
            <label for="booking-time" class="block text-xs font-medium text-slate-300 mb-1">Horario disponible</label>
            <select id="booking-time" name="appointment_time" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none">
              @foreach (\App\Http\Controllers\Apps\BookingController::TIME_SLOTS as $slot)
                <option value="{{ $slot }}" @selected(old('appointment_time') === $slot)>{{ $slot }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div>
          <label for="booking-name" class="block text-xs font-medium text-slate-300 mb-1">Nombre completo</label>
          <input id="booking-name" name="customer_name" type="text" value="{{ old('customer_name') }}" placeholder="Ej. Sofía Rodríguez" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label for="booking-email" class="block text-xs font-medium text-slate-300 mb-1">Correo electrónico</label>
            <input id="booking-email" name="customer_email" type="text" inputmode="email" value="{{ old('customer_email') }}" placeholder="cliente@correo.com" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none" />
          </div>
          <div>
            <label for="booking-phone" class="block text-xs font-medium text-slate-300 mb-1">WhatsApp / Teléfono</label>
            <input id="booking-phone" name="customer_phone" type="text" inputmode="tel" value="{{ old('customer_phone') }}" placeholder="+58 424 000 0000" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none" />
          </div>
        </div>

        <div>
          <label for="booking-notes" class="block text-xs font-medium text-slate-300 mb-1">Notas adicionales (opcional)</label>
          <textarea id="booking-notes" name="notes" rows="2" placeholder="Motivo de la consulta o requerimiento especial..." class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
          <i data-lucide="calendar-check" class="h-4 w-4"></i>
          Confirmar reserva
        </button>
      </form>

      <!-- Agenda de Citas -->
      <div id="agenda" class="lg:col-span-7 glass-card rounded-2xl p-5 sm:p-6 space-y-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 class="text-base font-bold text-white">Agenda de citas</h2>
            <p class="text-xs text-slate-400">Administra estados y envía recordatorios en un clic.</p>
          </div>
          <div class="flex flex-wrap gap-1.5">
            @php
              $tabs = [
                null => 'Todas (' . $stats['total'] . ')',
                'pendiente' => 'Pendientes (' . $stats['pendiente'] . ')',
                'confirmada' => 'Confirmadas (' . $stats['confirmada'] . ')',
                'completada' => 'Completadas (' . $stats['completada'] . ')',
              ];
            @endphp
            @foreach ($tabs as $key => $label)
              <a
                href="{{ $key ? route('apps.bookings.index', ['status' => $key]) : route('apps.bookings.index') }}#agenda"
                class="rounded-lg px-2.5 py-1 text-[11px] font-semibold transition-colors {{ $activeStatus === $key ? 'bg-emerald-500 text-slate-950' : 'border border-slate-800 bg-slate-900 text-slate-300 hover:border-slate-700' }}"
              >
                {{ $label }}
              </a>
            @endforeach
          </div>
        </div>

        <div class="space-y-3">
          @forelse ($appointments as $appointment)
            <div class="rounded-xl border border-slate-800 bg-slate-900/70 p-4 space-y-2.5">
              <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-bold text-cyan-300">{{ $appointment->booking_code }}</span>
                    <span class="rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $appointment->status_badge_classes }}">
                      {{ ucfirst($appointment->status) }}
                    </span>
                    <span class="text-xs font-semibold text-white">{{ $appointment->customer_name }}</span>
                  </div>
                  <p class="mt-1 text-xs text-slate-300">
                    {{ $appointment->service?->name }} · <span class="text-emerald-300 font-semibold">${{ number_format((float) ($appointment->service?->price_usd ?? 0), 2) }}</span>
                    · {{ $appointment->service?->specialist_name }}
                  </p>
                  <p class="mt-0.5 text-[11px] text-slate-400">
                    {{ $appointment->appointment_date->format('d/m/Y') }} a las <strong class="text-slate-200">{{ $appointment->appointment_time }}</strong>
                    · {{ $appointment->customer_phone }} · {{ $appointment->customer_email }}
                  </p>
                  @if ($appointment->notes)
                    <p class="mt-1 text-[11px] text-slate-400 italic">“{{ $appointment->notes }}”</p>
                  @endif
                </div>

                <div class="flex flex-wrap items-center gap-1.5">
                  @if ($appointment->whatsapp_reminder_url)
                    <a href="{{ $appointment->whatsapp_reminder_url }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-2 py-1 text-[11px] font-medium text-emerald-300 hover:bg-emerald-500/20">
                      WhatsApp
                    </a>
                  @endif

                  <form action="{{ route('apps.bookings.appointments.status', $appointment) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status" onchange="this.form.submit()" class="rounded-lg border border-slate-700 bg-slate-950 px-2 py-1 text-[11px] text-slate-200 focus:border-emerald-500 focus:outline-none">
                      <option value="pendiente" @selected($appointment->status === 'pendiente')>Pendiente</option>
                      <option value="confirmada" @selected($appointment->status === 'confirmada')>Confirmada</option>
                      <option value="completada" @selected($appointment->status === 'completada')>Completada</option>
                      <option value="cancelada" @selected($appointment->status === 'cancelada')>Cancelada</option>
                    </select>
                  </form>

                  @auth
                    <form action="{{ route('apps.bookings.appointments.destroy', $appointment) }}" method="POST" onsubmit="return confirm('¿Eliminar esta cita?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="rounded-lg border border-rose-500/30 p-1 text-rose-300 hover:bg-rose-500/10" title="Eliminar">
                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                      </button>
                    </form>
                  @endauth
                </div>
              </div>
            </div>
          @empty
            <p class="rounded-xl border border-dashed border-slate-800 p-8 text-center text-xs text-slate-500">
              No hay citas en este estado todavía.
            </p>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Catálogo de Servicios de AgendaPro -->
    <div id="servicios-agenda" class="grid gap-6 lg:grid-cols-12">
      <div class="lg:col-span-8 glass-card rounded-2xl p-5 sm:p-6">
        <h2 class="text-base font-bold text-white">Servicios y Especialistas</h2>
        <div class="mt-4 grid gap-3 sm:grid-cols-2">
          @foreach ($services as $service)
            <div class="rounded-xl border border-slate-800 bg-slate-900/70 p-4">
              <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-medium text-cyan-300">{{ $service->category }}</span>
                <span class="text-xs font-bold text-emerald-300">${{ number_format($service->price_usd, 2) }}</span>
              </div>
              <p class="mt-1 text-sm font-semibold text-white">{{ $service->name }}</p>
              <p class="mt-1 text-xs text-slate-400">{{ $service->specialist_name }} · {{ $service->duration_minutes }} min</p>
            </div>
          @endforeach
        </div>
      </div>

      <form action="{{ route('apps.bookings.services.store') }}" method="POST" class="lg:col-span-4 glass-card rounded-2xl p-5 sm:p-6 space-y-3">
        @csrf
        <h2 class="text-base font-bold text-white">Agregar servicio</h2>
        <div>
          <label class="block text-xs text-slate-300 mb-1">Nombre del servicio</label>
          <input name="name" type="text" required placeholder="Ej. Asesoría Legal Express" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
        </div>
        <div class="grid grid-cols-2 gap-2.5">
          <div>
            <label class="block text-xs text-slate-300 mb-1">Categoría</label>
            <input name="category" type="text" required value="Consultoría" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs text-slate-300 mb-1">Especialista</label>
            <input name="specialist_name" type="text" required placeholder="Dra. Laura Peña" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
        </div>
        <div class="grid grid-cols-2 gap-2.5">
          <div>
            <label class="block text-xs text-slate-300 mb-1">Duración (min)</label>
            <input name="duration_minutes" type="number" min="15" max="480" required value="45" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs text-slate-300 mb-1">Precio USD</label>
            <input name="price_usd" type="number" step="0.01" min="1" required value="30" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
        </div>
        <button type="submit" class="w-full rounded-xl bg-cyan-500 px-4 py-2.5 text-xs font-semibold text-slate-950 hover:bg-cyan-400 transition-colors">
          Guardar servicio
        </button>
      </form>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const bookedSlots = new Set(@json($bookedSlotsMap));
      const serviceSelect = document.getElementById('booking-service');
      const dateInput = document.getElementById('booking-date');
      const timeSelect = document.getElementById('booking-time');
      const metaEl = document.getElementById('booking-service-meta');

      function refreshAvailability() {
        const opt = serviceSelect?.selectedOptions?.[0];
        if (opt && metaEl) {
          metaEl.textContent = `Especialista: ${opt.dataset.specialist} · Duración: ${opt.dataset.duration} min · Tarifa: $${opt.dataset.price}`;
        }

        const serviceId = serviceSelect?.value || '';
        const dateVal = dateInput?.value || '';

        if (!timeSelect) return;
        let firstAvailable = null;
        Array.from(timeSelect.options).forEach((option) => {
          const baseTime = option.value;
          const key = `${serviceId}|${dateVal}|${baseTime}`;
          const taken = bookedSlots.has(key);
          option.disabled = taken;
          option.textContent = taken ? `${baseTime} (Ocupado)` : `${baseTime} (Disponible)`;
          if (!taken && !firstAvailable) firstAvailable = baseTime;
        });

        if (timeSelect.selectedOptions[0]?.disabled && firstAvailable) {
          timeSelect.value = firstAvailable;
        }
      }

      serviceSelect?.addEventListener('change', refreshAvailability);
      dateInput?.addEventListener('change', refreshAvailability);
      refreshAvailability();
    });
  </script>
@endsection
