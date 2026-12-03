@extends('layouts.app')

@section('title', 'Clínica Dental Sonrisa · Ejemplo de Página Web PyME · ' . $brand->brand_name)
@section('meta_description', 'Ejemplo de página web corporativa profesional para empresas pequeñas y consultorios que buscan potenciar su marca online. Desarrollado por BitacoraWeb.')

@section('content')
  <section class="mx-auto max-w-6xl px-4 py-8 sm:py-12 sm:px-6 space-y-12">
    <!-- Hero Corporativo -->
    <div class="glass-card rounded-3xl p-6 sm:p-10 border-emerald-500/25 relative overflow-hidden">
      <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-emerald-500/15 blur-3xl"></div>
      <div class="relative grid gap-8 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-7 space-y-4">
          <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('portfolio.index') }}#sistemas" class="inline-flex items-center gap-1 text-xs text-slate-400 hover:text-emerald-300 transition-colors">
              <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
              Portafolio BitacoraWeb
            </a>
            <span class="text-slate-600">/</span>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/35 bg-emerald-500/15 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-300">
              <i data-lucide="globe" class="h-3 w-3"></i>
              Página Web Corporativa PyME
            </span>
          </div>

          <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white leading-tight">
            Clínica Dental <span class="text-emerald-400">Sonrisa</span> · Odontología Moderna para toda tu familia
          </h1>
          <p class="text-xs sm:text-base text-slate-300 leading-relaxed">
            Ejemplo de cómo una empresa pequeña, consultorio o negocio local puede proyectar confianza, mostrar sus servicios con claridad y recibir citas directas desde Google y redes sociales.
          </p>

          <div class="flex flex-col sm:flex-row gap-3 pt-2">
            <a href="{{ route('apps.bookings.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-xs sm:text-sm font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
              <i data-lucide="calendar-check" class="h-4 w-4"></i>
              Agendar cita online
            </a>
            <a href="{{ route('portfolio.index') }}#contacto" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-900/80 px-5 py-3 text-xs sm:text-sm font-semibold text-slate-200 hover:border-cyan-400/50 hover:text-cyan-300 transition-colors">
              <i data-lucide="sparkles" class="h-4 w-4"></i>
              Quiero una web así para mi marca
            </a>
          </div>
        </div>

        <div class="lg:col-span-5 grid grid-cols-2 gap-3">
          <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
            <p class="text-2xl font-extrabold text-emerald-400">+1.800</p>
            <p class="mt-1 text-xs text-slate-400">Pacientes atendidos</p>
          </div>
          <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
            <p class="text-2xl font-extrabold text-cyan-400">4.9 ★</p>
            <p class="mt-1 text-xs text-slate-400">Calificación promedio</p>
          </div>
          <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
            <p class="text-2xl font-extrabold text-white">8 años</p>
            <p class="mt-1 text-xs text-slate-400">De experiencia clínica</p>
          </div>
          <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
            <p class="text-2xl font-extrabold text-emerald-300">Lun-Sáb</p>
            <p class="mt-1 text-xs text-slate-400">8:00 AM – 6:00 PM</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Especialidades -->
    <div>
      <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Especialidades</span>
      <h2 class="mt-1 text-xl sm:text-2xl font-bold text-white">Tratamientos diseñados para tu bienestar</h2>

      <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
          ['title' => 'Ortodoncia Invisible y Brackets', 'desc' => 'Planes personalizados con seguimiento digital mensual para corregir tu sonrisa con comodidad.', 'price' => 'Desde $40 / consulta', 'icon' => 'smile'],
          ['title' => 'Estética y Blanqueamiento LED', 'desc' => 'Resultados visibles desde la primera sesión con tecnología segura que protege el esmalte.', 'price' => 'Desde $65', 'icon' => 'sparkles'],
          ['title' => 'Limpieza Ultrasónica Preventiva', 'desc' => 'Eliminación profunda de placa, pulido dental y evaluación completa con cámara intraoral.', 'price' => 'Desde $25', 'icon' => 'shield-check'],
        ] as $item)
          <div class="glass-card min-w-0 rounded-2xl p-5 flex flex-col justify-between gap-4">
            <div>
              <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-400">
                <i data-lucide="{{ $item['icon'] }}" class="h-5 w-5"></i>
              </span>
              <h3 class="mt-3 text-base font-bold text-white">{{ $item['title'] }}</h3>
              <p class="mt-1.5 text-xs sm:text-sm text-slate-400 leading-relaxed">{{ $item['desc'] }}</p>
            </div>
            <p class="text-xs font-semibold text-cyan-300 border-t border-slate-800 pt-3">{{ $item['price'] }}</p>
          </div>
        @endforeach
      </div>
    </div>

    <!-- Testimonios y Ubicación -->
    <div class="grid gap-6 lg:grid-cols-12">
      <div class="lg:col-span-7 glass-card min-w-0 rounded-2xl p-6 space-y-4">
        <h2 class="text-base font-bold text-white">Lo que dicen nuestros pacientes</h2>
        <div class="space-y-3">
          <blockquote class="rounded-xl border border-slate-800 bg-slate-900/70 p-4 text-xs sm:text-sm text-slate-300">
            “Agendé mi cita desde el teléfono en menos de un minuto y me atendieron puntualmente. El trato del equipo es impecable.”
            <footer class="mt-2 text-[11px] font-semibold text-emerald-300">— María Alejandra R. · ★★★★★</footer>
          </blockquote>
          <blockquote class="rounded-xl border border-slate-800 bg-slate-900/70 p-4 text-xs sm:text-sm text-slate-300">
            “Me encantó poder ver los tratamientos y precios referenciales antes de ir. Se nota el profesionalismo desde su página web.”
            <footer class="mt-2 text-[11px] font-semibold text-emerald-300">— Carlos Eduardo M. · ★★★★★</footer>
          </blockquote>
        </div>
      </div>

      <div class="lg:col-span-5 glass-card min-w-0 rounded-2xl p-6 flex flex-col justify-between gap-4">
        <div class="space-y-2.5">
          <h2 class="text-base font-bold text-white">Ubicación y Contacto</h2>
          <p class="text-xs text-slate-300">Av. Bolívar Norte, Torre Profesional Piso 3, Consultorio 3-B.</p>
          <p class="text-xs text-slate-400">Horario: Lunes a Sábado · 8:00 AM a 6:00 PM</p>
        </div>

        <div class="space-y-2">
          @if ($brand->whatsapp_href)
            <a href="{{ $brand->whatsapp_href }}?text={{ rawurlencode('Hola BitacoraWeb, vi el ejemplo de página web PyME (Clínica Dental Sonrisa) y me gustaría cotizar una web para mi negocio.') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
              <i data-lucide="message-circle" class="h-4 w-4"></i>
              Cotizar una web para mi empresa
            </a>
          @endif
        </div>
      </div>
    </div>
  </section>
@endsection
