<header class="sticky top-0 z-40 border-b border-slate-800/80 bg-[#090d16]/85 backdrop-blur-md">
  <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
    <a href="{{ route('portfolio.index') }}#inicio" class="flex items-center gap-2.5 text-white font-bold tracking-tight">
      <img
        src="{{ asset('images/bitacoraweb-logo.jpg') }}"
        alt="{{ $brand->brand_name }}"
        class="h-10 w-10 rounded-xl object-cover ring-1 ring-cyan-400/30 shadow-lg shadow-cyan-500/20"
      />
      <span class="text-base sm:text-lg">{{ $brand->brand_name }}</span>
    </a>

    <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-300">
      <a href="{{ route('portfolio.index') }}#inicio" class="hover:text-emerald-400 transition-colors">Inicio</a>
      <a href="{{ route('portfolio.index') }}#sistemas" class="hover:text-emerald-400 transition-colors">Sistemas</a>
      <a href="{{ route('portfolio.index') }}#servicios" class="hover:text-emerald-400 transition-colors">Servicios</a>
      <a href="{{ route('portfolio.index') }}#planes" class="hover:text-emerald-400 transition-colors">Planes</a>
      <a href="{{ route('portfolio.index') }}#contacto" class="hover:text-emerald-400 transition-colors">Contacto</a>
      @auth
        <a href="{{ route('messages.index') }}" class="inline-flex items-center gap-1.5 hover:text-emerald-400 transition-colors">
          <span>Mensajes</span>
          @if (($unreadMessagesCount ?? 0) > 0)
            <span class="rounded-full bg-emerald-500 px-1.5 py-0.5 text-[10px] font-bold text-slate-950">
              {{ $unreadMessagesCount }}
            </span>
          @endif
        </a>
        <a href="{{ route('admin.plans.index') }}" class="hover:text-emerald-400 transition-colors">Admin Planes</a>
        <a href="{{ route('admin.security') }}" class="hover:text-emerald-400 transition-colors">Seguridad</a>
      @endauth
    </nav>

    <div class="flex items-center gap-2">
      @auth
        @if (request()->routeIs('portfolio.index'))
          <button data-open-brand-modal type="button" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-700 bg-slate-800/80 px-3 py-2 text-xs font-medium text-slate-200 hover:border-emerald-500/50 hover:text-emerald-300 transition-colors">
            <i data-lucide="sliders-horizontal" class="h-3.5 w-3.5"></i>
            <span class="hidden sm:inline">Personalizar</span>
          </button>
        @endif

        <form action="{{ route('logout') }}" method="POST" class="hidden sm:inline-flex">
          @csrf
          <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-xs font-medium text-slate-300 hover:border-rose-500/40 hover:text-rose-300 transition-colors">
            <i data-lucide="log-out" class="h-3.5 w-3.5"></i>
            <span>Salir</span>
          </button>
        </form>
      @endauth

      <a href="{{ route('portfolio.index') }}#contacto" class="hidden sm:inline-flex items-center gap-1.5 rounded-lg bg-emerald-500 px-3.5 py-2 text-xs font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
        Cotizar proyecto
      </a>

      <button id="mobile-menu-btn" type="button" aria-label="Abrir menú" class="md:hidden inline-flex items-center justify-center rounded-lg border border-slate-800 p-2 text-slate-300 hover:bg-slate-800">
        <i data-lucide="menu" class="h-5 w-5"></i>
      </button>
    </div>
  </div>

  <!-- Menú móvil -->
  <div id="mobile-menu" class="hidden border-t border-slate-800 bg-[#0b101b]/95 backdrop-blur-md px-4 py-4 md:hidden">
    <div class="flex flex-col gap-1.5 text-sm font-medium text-slate-300">
      <a href="{{ route('portfolio.index') }}#inicio" class="mobile-nav-link rounded-lg px-3 py-2.5 hover:bg-slate-800/70">Inicio</a>
      <a href="{{ route('portfolio.index') }}#sistemas" class="mobile-nav-link rounded-lg px-3 py-2.5 hover:bg-slate-800/70">Sistemas</a>
      <a href="{{ route('portfolio.index') }}#servicios" class="mobile-nav-link rounded-lg px-3 py-2.5 hover:bg-slate-800/70">Servicios</a>
      <a href="{{ route('portfolio.index') }}#planes" class="mobile-nav-link rounded-lg px-3 py-2.5 hover:bg-slate-800/70">Planes</a>
      <a href="{{ route('portfolio.index') }}#contacto" class="mobile-nav-link rounded-lg px-3 py-2.5 hover:bg-slate-800/70">Contacto</a>
      @auth
        <a href="{{ route('messages.index') }}" class="mobile-nav-link rounded-lg px-3 py-2.5 hover:bg-slate-800/70">
          Mensajes @if (($unreadMessagesCount ?? 0) > 0) ({{ $unreadMessagesCount }}) @endif
        </a>
        <a href="{{ route('admin.plans.index') }}" class="mobile-nav-link rounded-lg px-3 py-2.5 hover:bg-slate-800/70">
          Administrar Planes
        </a>
        <a href="{{ route('admin.security') }}" class="mobile-nav-link rounded-lg px-3 py-2.5 hover:bg-slate-800/70">
          Seguridad
        </a>
        <form action="{{ route('logout') }}" method="POST" class="pt-1">
          @csrf
          <button type="submit" class="w-full text-left rounded-lg px-3 py-2.5 text-rose-300 hover:bg-rose-500/10">
            Cerrar sesión
          </button>
        </form>
      @endauth
      <a href="{{ route('portfolio.index') }}#contacto" class="mobile-nav-link mt-2 inline-flex items-center justify-center rounded-xl bg-emerald-500 px-4 py-2.5 text-xs font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
        Cotizar proyecto
      </a>
    </div>
  </div>
</header>
