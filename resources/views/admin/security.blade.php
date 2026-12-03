@extends('layouts.app')

@section('title', 'Seguridad Admin · ' . $brand->brand_name)

@section('content')
  <section class="mx-auto max-w-2xl px-4 py-12 sm:px-6 space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Administración</span>
        <h1 class="mt-1 text-2xl font-bold text-white">Seguridad de la cuenta</h1>
        <p class="mt-1 text-xs sm:text-sm text-slate-400">
          Actualiza tu contraseña de administrador y cierra automáticamente cualquier otra sesión abierta.
        </p>
      </div>
      <a href="{{ route('messages.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 bg-slate-900/80 px-3.5 py-2 text-xs font-semibold text-slate-200 hover:border-emerald-500/50 hover:text-emerald-300 self-start">
        <i data-lucide="inbox" class="h-3.5 w-3.5"></i>
        Ver mensajes
      </a>
    </div>

    <div class="glass-card rounded-2xl p-6 space-y-5">
      <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-3.5 text-xs text-slate-300 flex items-center justify-between gap-2">
        <div>
          <p class="text-[11px] text-slate-400">Sesión iniciada como</p>
          <p class="font-semibold text-white">{{ auth()->user()->email }}</p>
        </div>
        <span class="rounded-full border border-emerald-500/30 bg-emerald-500/15 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-300">
          Administrador
        </span>
      </div>

      <form action="{{ route('admin.password.update') }}" method="POST" novalidate class="space-y-4">
        @csrf
        @method('PUT')

        <div>
          <label for="current_password" class="block text-xs font-medium text-slate-300 mb-1.5">Contraseña actual</label>
          <input
            id="current_password"
            name="current_password"
            type="password"
            autocomplete="current-password"
            class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none"
          />
          @error('current_password')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="password" class="block text-xs font-medium text-slate-300 mb-1.5">Nueva contraseña (mín. 10 caracteres con letras y números)</label>
          <input
            id="password"
            name="password"
            type="password"
            autocomplete="new-password"
            class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none"
          />
          @error('password')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="password_confirmation" class="block text-xs font-medium text-slate-300 mb-1.5">Confirmar nueva contraseña</label>
          <input
            id="password_confirmation"
            name="password_confirmation"
            type="password"
            autocomplete="new-password"
            class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none"
          />
        </div>

        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
          <i data-lucide="shield-check" class="h-4 w-4"></i>
          Actualizar contraseña
        </button>
      </form>
    </div>
  </section>
@endsection
