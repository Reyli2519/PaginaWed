<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  @php
    $pageTitle = trim($__env->yieldContent('title', ($brand->brand_name ?? 'BitacoraWeb') . ' · Estudio de Desarrollo de Software'));
    $pageDescription = trim($__env->yieldContent('meta_description', $brand->hero_subtitle ?? 'Portafolio de sistemas y soluciones digitales a la medida.'));
  @endphp
  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $pageDescription }}" />
  <meta property="og:type" content="@yield('og_type', 'website')" />
  <meta property="og:site_name" content="{{ $brand->brand_name ?? 'BitacoraWeb' }}" />
  <meta property="og:title" content="@yield('og_title', $pageTitle)" />
  <meta property="og:description" content="@yield('og_description', $pageDescription)" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:image" content="@yield('og_image', asset('images/bitacoraweb-logo.jpg'))" />
  <link rel="icon" type="image/jpeg" href="{{ asset('images/bitacoraweb-logo.jpg') }}" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="@yield('og_title', $pageTitle)" />
  <meta name="twitter:description" content="@yield('og_description', $pageDescription)" />
  @stack('meta')

  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @else
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}" />
  @endif
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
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
    class="pointer-events-none fixed bottom-20 right-5 z-50 hidden rounded-xl border border-emerald-500/40 bg-slate-900/95 px-4 py-2.5 text-xs font-medium text-emerald-300 shadow-xl"
  ></div>

  @if (! empty($brand?->whatsapp_href) && ! request()->routeIs('login', 'messages.*', 'admin.*', 'showcases.menu', 'showcases.catalog'))
    <a
      href="{{ $brand->whatsapp_href }}?text={{ rawurlencode('Hola ' . ($brand->brand_name ?? 'BitacoraWeb') . ', vi su página web y me gustaría cotizar un proyecto para mi negocio.') }}"
      target="_blank"
      rel="noopener noreferrer"
      aria-label="Escribir por WhatsApp"
      class="fixed bottom-5 right-5 z-40 inline-flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-3 text-xs font-bold text-slate-950 shadow-xl shadow-emerald-500/30 hover:bg-emerald-400 transition-all hover:scale-105"
    >
      <i data-lucide="message-circle" class="h-4 w-4"></i>
      <span class="hidden sm:inline">WhatsApp</span>
    </a>
  @endif

  <script src="{{ asset('js/portfolio.js') }}"></script>
</body>
</html>
