@extends('layouts.app')

@section('title', 'Sabor Urbano · Menú Digital Interactivo · ' . $brand->brand_name)
@section('meta_description', 'Ejemplo interactivo de menú digital con código QR, precios en USD y bolívares (BCV) y pedidos directos a WhatsApp desarrollado por BitacoraWeb.')

@section('content')
  <section class="mx-auto max-w-6xl px-4 py-8 sm:py-12 sm:px-6 space-y-8">
    <!-- Banner superior -->
    <div class="glass-card rounded-2xl p-5 sm:p-8 border-amber-500/25 relative overflow-hidden">
      <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-amber-500/15 blur-3xl"></div>
      <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('portfolio.index') }}#sistemas" class="inline-flex items-center gap-1 text-xs text-slate-400 hover:text-emerald-300 transition-colors">
              <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
              Portafolio BitacoraWeb
            </a>
            <span class="text-slate-600">/</span>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/35 bg-amber-500/15 px-2.5 py-0.5 text-[11px] font-semibold text-amber-300">
              <i data-lucide="utensils" class="h-3 w-3"></i>
              Menú Digital con QR
            </span>
          </div>
          <h1 class="mt-3 text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
            Sabor Urbano <span class="text-amber-400">Grill & Pizza</span>
          </h1>
          <p class="mt-2 max-w-2xl text-xs sm:text-sm text-slate-300 leading-relaxed">
            Carta digital interactiva diseñada para restaurantes, cafés y comida rápida. Tus clientes escanean el QR, eligen sus platos y envían el pedido listo por WhatsApp con total en USD y bolívares (BCV).
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
          <div class="rounded-xl border border-slate-700/80 bg-slate-950/70 px-3.5 py-2 text-xs">
            <p class="text-[10px] text-slate-400">Tasa BCV en vivo</p>
            <p class="font-bold text-emerald-300">Bs. {{ number_format($exchangeRate, 2, ',', '.') }} / $</p>
          </div>
          <a href="{{ route('portfolio.index') }}#contacto" class="inline-flex items-center gap-1.5 rounded-xl bg-amber-400 px-4 py-2.5 text-xs font-bold text-slate-950 hover:bg-amber-300 transition-colors">
            <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
            Quiero este menú para mi local
          </a>
        </div>
      </div>
    </div>

    <!-- Filtros de categoría -->
    <div class="flex flex-wrap gap-2" id="menu-category-bar">
      <button type="button" data-menu-cat="all" class="menu-cat-btn rounded-xl bg-amber-400 px-4 py-2 text-xs font-bold text-slate-950 transition-colors">
        Toda la carta
      </button>
      @foreach (['Hamburguesas', 'Pizzas', 'Entradas', 'Bebidas', 'Postres'] as $cat)
        <button type="button" data-menu-cat="{{ $cat }}" class="menu-cat-btn rounded-xl border border-slate-800 bg-slate-900/80 px-4 py-2 text-xs font-medium text-slate-300 hover:border-amber-400/50 transition-colors">
          {{ $cat }}
        </button>
      @endforeach
    </div>

    <!-- Grilla del menú + Carrito lateral -->
    <div class="grid gap-6 lg:grid-cols-12">
      <div class="lg:col-span-8 grid gap-4 sm:grid-cols-2">
        @foreach ($menuItems as $item)
          <article data-menu-card data-cat="{{ $item['category'] }}" class="group glass-card min-w-0 overflow-hidden rounded-2xl flex flex-col justify-between hover:border-amber-400/40 transition-all">
            <div>
              <div class="relative aspect-[4/3] w-full overflow-hidden bg-slate-900">
                <img
                  src="{{ asset($item['image']) }}"
                  alt="{{ $item['name'] }}"
                  loading="lazy"
                  class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300"
                />
                @if ($item['badge'])
                  <span class="absolute top-3 right-3 rounded-full border border-emerald-400/40 bg-slate-950/80 backdrop-blur-md px-2.5 py-0.5 text-[10px] font-semibold text-emerald-300">
                    {{ $item['badge'] }}
                  </span>
                @endif
              </div>
              <div class="p-5 pb-0">
                <span class="text-[11px] font-semibold text-amber-300">{{ $item['category'] }}</span>
                <h2 class="mt-1 text-base font-bold text-white">{{ $item['name'] }}</h2>
                <p class="mt-1.5 text-xs text-slate-400 leading-relaxed">{{ $item['desc'] }}</p>
              </div>
            </div>

            <div class="p-5 pt-4 mt-4 flex items-center justify-between border-t border-slate-800/80">
              <div>
                <p class="text-base font-extrabold text-white">${{ number_format($item['price'], 2) }}</p>
                <p class="text-[11px] text-slate-400">Bs. {{ number_format($item['price'] * $exchangeRate, 2, ',', '.') }}</p>
              </div>
              <button
                type="button"
                data-add-dish
                data-id="{{ $item['id'] }}"
                data-name="{{ $item['name'] }}"
                data-price="{{ $item['price'] }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-amber-400/15 border border-amber-400/40 px-3 py-2 text-xs font-semibold text-amber-300 hover:bg-amber-400 hover:text-slate-950 transition-colors"
              >
                <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                Agregar
              </button>
            </div>
          </article>
        @endforeach
      </div>

      <!-- Carrito WhatsApp -->
      <aside class="lg:col-span-4 glass-card min-w-0 rounded-2xl p-5 sm:p-6 h-fit lg:sticky lg:top-24 space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="text-base font-bold text-white">Tu pedido</h2>
          <button id="menu-clear-cart" type="button" class="text-xs text-slate-400 hover:text-rose-300">Vaciar</button>
        </div>

        <div id="menu-cart-list" class="space-y-2.5 min-h-[110px]">
          <p class="rounded-xl border border-dashed border-slate-800 p-5 text-center text-xs text-slate-500">
            Agrega platos del menú para armar tu pedido y enviarlo directo a WhatsApp.
          </p>
        </div>

        <div class="space-y-2.5 border-t border-slate-800 pt-4">
          <div class="grid grid-cols-2 gap-2">
            <label class="cursor-pointer">
              <input type="radio" name="delivery_mode" value="Delivery" checked class="peer sr-only" />
              <span class="block text-center rounded-xl border border-slate-700 bg-slate-900 py-2 text-xs font-medium text-slate-300 peer-checked:border-amber-400 peer-checked:bg-amber-400/15 peer-checked:text-amber-300">
                Delivery
              </span>
            </label>
            <label class="cursor-pointer">
              <input type="radio" name="delivery_mode" value="Retiro en local" class="peer sr-only" />
              <span class="block text-center rounded-xl border border-slate-700 bg-slate-900 py-2 text-xs font-medium text-slate-300 peer-checked:border-amber-400 peer-checked:bg-amber-400/15 peer-checked:text-amber-300">
                Retiro en local
              </span>
            </label>
          </div>

          <input id="menu-customer-name" type="text" placeholder="Tu nombre o mesa (ej. Mesa 4)" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-amber-400 focus:outline-none" />

          <div class="rounded-xl bg-slate-950/70 border border-slate-800 p-3 space-y-1">
            <div class="flex justify-between text-xs text-slate-400">
              <span>Total USD</span>
              <span id="menu-total-usd" class="text-base font-extrabold text-white">$0.00</span>
            </div>
            <div class="flex justify-between text-xs text-slate-400">
              <span>Total Bolívares (BCV)</span>
              <span id="menu-total-bs" class="text-xs font-bold text-emerald-300">Bs. 0,00</span>
            </div>
          </div>

          <button id="menu-send-wa" type="button" disabled class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-950 hover:bg-emerald-400 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
            <i data-lucide="message-circle" class="h-4 w-4"></i>
            Enviar pedido por WhatsApp
          </button>
        </div>
      </aside>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const rate = {{ number_format($exchangeRate, 2, '.', '') }};
      const waBase = @json($brand->whatsapp_href ?: 'https://wa.me/584244969231');
      const cart = new Map();

      const listEl = document.getElementById('menu-cart-list');
      const usdEl = document.getElementById('menu-total-usd');
      const bsEl = document.getElementById('menu-total-bs');
      const sendBtn = document.getElementById('menu-send-wa');

      function renderCart() {
        if (cart.size === 0) {
          listEl.innerHTML = '<p class="rounded-xl border border-dashed border-slate-800 p-5 text-center text-xs text-slate-500">Agrega platos del menú para armar tu pedido y enviarlo directo a WhatsApp.</p>';
          usdEl.textContent = '$0.00';
          bsEl.textContent = 'Bs. 0,00';
          sendBtn.disabled = true;
          return;
        }
        let total = 0;
        listEl.innerHTML = '';
        cart.forEach((it) => {
          total += it.price * it.qty;
          const row = document.createElement('div');
          row.className = 'flex items-center justify-between gap-2 rounded-xl border border-slate-800 bg-slate-900/80 px-3 py-2';
          row.innerHTML = `
            <div class="min-w-0">
              <p class="truncate text-xs font-semibold text-white">${it.name}</p>
              <p class="text-[11px] text-amber-300 font-semibold">$${(it.price * it.qty).toFixed(2)}</p>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
              <button type="button" data-mdec="${it.id}" class="h-6 w-6 rounded-md border border-slate-700 text-xs text-slate-300">-</button>
              <span class="w-4 text-center text-xs font-bold text-white">${it.qty}</span>
              <button type="button" data-minc="${it.id}" class="h-6 w-6 rounded-md border border-slate-700 text-xs text-slate-300">+</button>
            </div>
          `;
          listEl.appendChild(row);
        });
        usdEl.textContent = `$${total.toFixed(2)}`;
        bsEl.textContent = 'Bs. ' + (total * rate).toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        sendBtn.disabled = false;
      }

      document.querySelectorAll('[data-add-dish]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const id = btn.dataset.id;
          const existing = cart.get(id);
          if (existing) existing.qty++;
          else cart.set(id, { id, name: btn.dataset.name, price: parseFloat(btn.dataset.price), qty: 1 });
          renderCart();
        });
      });

      listEl.addEventListener('click', (e) => {
        const inc = e.target.closest('[data-minc]');
        const dec = e.target.closest('[data-mdec]');
        if (inc) { cart.get(inc.dataset.minc).qty++; renderCart(); }
        if (dec) {
          const it = cart.get(dec.dataset.mdec);
          if (it) { it.qty--; if (it.qty <= 0) cart.delete(dec.dataset.mdec); renderCart(); }
        }
      });

      document.getElementById('menu-clear-cart')?.addEventListener('click', () => { cart.clear(); renderCart(); });

      sendBtn?.addEventListener('click', () => {
        const mode = document.querySelector('input[name="delivery_mode"]:checked')?.value || 'Delivery';
        const customer = (document.getElementById('menu-customer-name')?.value || '').trim();
        let total = 0;
        const lines = ['*Nuevo Pedido · Sabor Urbano (Menú Digital)*'];
        if (customer) lines.push(`Cliente / Mesa: ${customer}`);
        lines.push(`Modalidad: ${mode}`, '');
        cart.forEach((it) => {
          const sub = it.price * it.qty;
          total += sub;
          lines.push(`• ${it.qty}x ${it.name} — $${sub.toFixed(2)}`);
        });
        lines.push('', `*Total: $${total.toFixed(2)} (Bs. ${(total * rate).toFixed(2)})*`);
        window.open(`${waBase}?text=${encodeURIComponent(lines.join('\n'))}`, '_blank', 'noopener');
      });

      // Filtros de categoría
      document.getElementById('menu-category-bar')?.addEventListener('click', (e) => {
        const btn = e.target.closest('.menu-cat-btn');
        if (!btn) return;
        const selected = btn.dataset.menuCat;
        document.querySelectorAll('.menu-cat-btn').forEach((b) => {
          const active = b.dataset.menuCat === selected;
          b.className = active
            ? 'menu-cat-btn rounded-xl bg-amber-400 px-4 py-2 text-xs font-bold text-slate-950 transition-colors'
            : 'menu-cat-btn rounded-xl border border-slate-800 bg-slate-900/80 px-4 py-2 text-xs font-medium text-slate-300 hover:border-amber-400/50 transition-colors';
        });
        document.querySelectorAll('[data-menu-card]').forEach((card) => {
          card.classList.toggle('hidden', selected !== 'all' && card.dataset.cat !== selected);
        });
      });
    });
  </script>
@endsection
