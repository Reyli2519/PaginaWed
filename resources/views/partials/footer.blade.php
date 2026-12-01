<footer class="border-t border-slate-800/80 py-8 text-center text-xs text-slate-500">
  <div class="mx-auto max-w-6xl px-4 flex flex-col sm:flex-row items-center justify-between gap-3">
    <p>© {{ date('Y') }} {{ $brand->brand_name }} · {{ $brand->footer_note }}</p>
    <div class="flex items-center gap-4">
      <p>Portafolio de sistemas y desarrollo de software</p>
      @guest
        <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-400 transition-colors">Admin</a>
      @else
        <a href="{{ route('messages.index') }}" class="text-emerald-400/80 hover:text-emerald-300 transition-colors">Panel admin</a>
      @endguest
    </div>
  </div>
</footer>
