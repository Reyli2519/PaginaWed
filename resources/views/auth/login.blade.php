@extends('layouts.app')

@section('title', 'Acceso Administrador · ' . $brand->brand_name)

@section('content')
  <section class="mx-auto flex min-h-[70vh] max-w-md items-center px-4 py-16 sm:px-6">
    <div class="glass-card w-full rounded-2xl p-7 shadow-2xl">
      <div class="mb-6 text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 to-cyan-500 text-slate-950 font-extrabold text-base shadow-lg shadow-emerald-500/20">
          {{ $brand->initials }}
        </span>
        <h1 class="mt-4 text-xl font-bold text-white">Panel de administración</h1>
        <p class="mt-1 text-xs text-slate-400">Inicia sesión para gestionar sistemas, marca y mensajes de {{ $brand->brand_name }}.</p>
      </div>

      <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
        @csrf

        <div>
          <label for="email" class="block text-xs font-medium text-slate-300 mb-1.5">Correo electrónico</label>
          <input
            id="email"
            name="email"
            type="email"
            required
            autofocus
            autocomplete="email"
            value="{{ old('email') }}"
            placeholder="correo@ejemplo.com"
            class="w-full rounded-xl border border-slate-700 bg-slate-900/90 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none"
          />
        </div>

        <div>
          <label for="password" class="block text-xs font-medium text-slate-300 mb-1.5">Contraseña</label>
          <input
            id="password"
            name="password"
            type="password"
            required
            autocomplete="current-password"
            placeholder="••••••••"
            class="w-full rounded-xl border border-slate-700 bg-slate-900/90 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none"
          />
        </div>

        <label class="flex items-center gap-2 text-xs text-slate-300 cursor-pointer select-none">
          <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-slate-700 bg-slate-900 text-emerald-500 focus:ring-emerald-500" />
          Mantener sesión iniciada
        </label>

        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
          <i data-lucide="log-in" class="h-4 w-4"></i>
          Ingresar
        </button>
      </form>

      <div class="mt-5 text-center">
        <a href="{{ route('portfolio.index') }}" class="text-xs text-slate-400 hover:text-emerald-300 transition-colors">
          ← Volver al portafolio
        </a>
      </div>
    </div>
  </section>
@endsection
