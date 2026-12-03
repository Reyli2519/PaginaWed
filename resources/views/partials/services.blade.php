<section id="servicios" class="border-y border-slate-800/70 bg-slate-950/60">
  <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
    <div class="max-w-2xl">
      <span class="text-xs font-semibold uppercase tracking-wider text-cyan-400">Capacidades</span>
      <h2 class="mt-1 text-2xl font-bold text-white sm:text-3xl">Qué puedo construir para tu empresa</h2>
    </div>

    <div class="mt-8 grid gap-5 md:grid-cols-3">
      @foreach ($services as $service)
        <div class="glass-card min-w-0 rounded-2xl p-5 sm:p-6">
          <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $service->icon_wrapper_classes }}">
            <i data-lucide="{{ $service->icon }}" class="h-5 w-5"></i>
          </div>
          <h3 class="mt-4 text-base font-semibold text-white">{{ $service->title }}</h3>
          <p class="mt-2 text-sm text-slate-400 leading-relaxed">
            {{ $service->description }}
          </p>
        </div>
      @endforeach
    </div>
  </div>
</section>
