<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', ($brand->brand_name ?? 'Portafolio de Sistemas') . ' · Estudio de Desarrollo de Software')</title>

  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}" />
</head>
<body class="antialiased selection:bg-emerald-500/30 selection:text-emerald-200">

  @include('partials.navbar')

  <main>
    @if ($errors->any())
      <div class="mx-auto max-w-6xl px-4 pt-6 sm:px-6">
        <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-xs text-rose-200">
          <p class="font-semibold mb-1">Revisa los campos del formulario:</p>
          <ul class="list-disc pl-5 space-y-0.5">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    @yield('content')
  </main>

  @include('partials.footer')

  @stack('modals')

  <div
    id="toast"
    data-initial-message="{{ session('toast') }}"
    class="pointer-events-none fixed bottom-5 right-5 z-50 hidden rounded-xl border border-emerald-500/40 bg-slate-900/95 px-4 py-2.5 text-xs font-medium text-emerald-300 shadow-xl"
  ></div>

  <script src="{{ asset('js/portfolio.js') }}"></script>
</body>
</html>
