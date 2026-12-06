@extends('layouts.app')

@section('title', $restaurantName . ' · Menú Digital Interactivo · ' . $brand->brand_name)
@section('meta_description', 'Menú digital interactivo con código QR, precios en USD y bolívares (BCV) y pedidos directos a WhatsApp desarrollado por BitacoraWeb.')

@section('content')
  <section class="mx-auto max-w-6xl px-4 py-8 pb-28 sm:py-12 lg:pb-12 sm:px-6 space-y-7">
    <!-- Banner superior -->
    <div class="glass-card rounded-2xl p-5 sm:p-8 border-amber-500/25 relative overflow-hidden">
      <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-amber-500/15 blur-3xl"></div>
      <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('portfolio.index') }}#sistemas" class="inline-flex items-center gap-1 text-xs text-slate-400 hover:text-emerald-300 transition-colors">
              <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
              BitacoraWeb
            </a>
            <span class="text-slate-600">/</span>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/35 bg-amber-500/15 px-2.5 py-0.5 text-[11px] font-semibold text-amber-300">
              <i data-lucide="utensils" class="h-3 w-3"></i>
              Menú Digital Interactivo
            </span>
          </div>
          <h1 class="mt-3 text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
            {{ $restaurantName }} <span class="text-amber-400">· Carta Digital</span>
          </h1>
          <p class="mt-2 max-w-2xl text-xs sm:text-sm text-slate-300 leading-relaxed">
            Explora nuestros platos, arma tu pedido en segundos y envíalo listo por WhatsApp con cálculo automático en USD y bolívares (tasa oficial BCV).
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
          <div class="rounded-xl border border-slate-700/80 bg-slate-950/70 px-3.5 py-2 text-xs">
            <p class="text-[10px] text-slate-400">Tasa BCV en vivo</p>
            <p class="font-bold text-emerald-300">Bs. {{ number_format($exchangeRate, 2, ',', '.') }} / $</p>
          </div>
          <button
            id="open-qr-modal"
            type="button"
            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 bg-slate-900/90 px-3.5 py-2.5 text-xs font-semibold text-slate-200 hover:border-amber-400/50 hover:text-amber-300 transition-colors"
          >
            <i data-lucide="qr-code" class="h-4 w-4"></i>
            Ver QR de mesa
          </button>
          <a href="{{ route('portfolio.index') }}#contacto" class="inline-flex items-center gap-1.5 rounded-xl bg-amber-400 px-4 py-2.5 text-xs font-bold text-slate-950 hover:bg-amber-300 transition-colors">
            <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
            Quiero este menú
          </a>
        </div>
      </div>
    </div>

    <!-- Buscador y filtros de categoría -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div class="flex flex-wrap gap-2" id="menu-category-bar">
        <button type="button" data-menu-cat="all" class="menu-cat-btn rounded-xl bg-amber-400 px-3.5 py-2 text-xs font-bold text-slate-950 transition-colors">
          Toda la carta
        </button>
        @foreach (['Hamburguesas', 'Pizzas', 'Entradas', 'Bebidas', 'Postres'] as $cat)
          <button type="button" data-menu-cat="{{ $cat }}" class="menu-cat-btn rounded-xl border border-slate-800 bg-slate-900/80 px-3.5 py-2 text-xs font-medium text-slate-300 hover:border-amber-400/50 transition-colors">
            {{ $cat }}
          </button>
        @endforeach
      </div>

      <div class="relative w-full sm:w-64">
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500"></i>
        <input
          id="menu-search"
          type="search"
          placeholder="Buscar plato o bebida..."
          class="w-full rounded-xl border border-slate-800 bg-slate-900/80 pl-9 pr-3 py-2 text-xs text-white placeholder-slate-500 focus:border-amber-400 focus:outline-none"
        />
      </div>
    </div>

    <!-- Grilla del menú + Carrito lateral -->
    <div class="grid gap-6 lg:grid-cols-12">
      <div class="lg:col-span-8 grid gap-4 sm:grid-cols-2">
        @foreach ($menuItems as $item)
          <article
            data-menu-card
            data-cat="{{ $item['category'] }}"
            data-search="{{ mb_strtolower($item['name'] . ' ' . $item['category'] . ' ' . $item['desc']) }}"
            class="group glass-card min-w-0 overflow-hidden rounded-2xl flex flex-col justify-between hover:border-amber-400/40 transition-all"
          >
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
                class="inline-flex items-center gap-1.5 rounded-xl bg-amber-400/15 border border-amber-400/40 px-3.5 py-2 text-xs font-semibold text-amber-300 hover:bg-amber-400 hover:text-slate-950 transition-colors"
              >
                <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                Agregar
              </button>
            </div>
          </article>
        @endforeach
      </div>

      <!-- Carrito WhatsApp -->
      <aside id="menu-cart-panel" class="lg:col-span-4 glass-card min-w-0 rounded-2xl p-5 sm:p-6 h-fit lg:sticky lg:top-24 space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <h2 class="text-base font-bold text-white">Tu pedido</h2>
            <span id="menu-cart-badge" class="rounded-full bg-amber-400/20 px-2 py-0.5 text-[11px] font-bold text-amber-300">0</span>
          </div>
          <button id="menu-clear-cart" type="button" class="text-xs text-slate-400 hover:text-rose-300">Vaciar</button>
        </div>

        <div id="menu-cart-list" class="space-y-2.5 min-h-[110px]">
          <p class="rounded-xl border border-dashed border-slate-800 p-5 text-center text-xs text-slate-500">
            Toca <strong>+ Agregar</strong> en cualquier plato para armar tu pedido y enviarlo directo a WhatsApp.
          </p>
        </div>

        <div class="space-y-3 border-t border-slate-800 pt-4">
          <div class="grid grid-cols-3 gap-1.5">
            @foreach (['Delivery', 'Retiro', 'En mesa'] as $idx => $mode)
              <label class="cursor-pointer">
                <input type="radio" name="delivery_mode" value="{{ $mode }}" @checked($idx === 0) class="peer sr-only" />
                <span class="block text-center rounded-xl border border-slate-700 bg-slate-900 py-2 text-[11px] font-semibold text-slate-300 peer-checked:border-amber-400 peer-checked:bg-amber-400/15 peer-checked:text-amber-300">
                  {{ $mode }}
                </span>
              </label>
            @endforeach
          </div>

          <input id="menu-customer-name" type="text" placeholder="Tu nombre o N° de mesa" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-amber-400 focus:outline-none" />

          <select id="menu-payment-method" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-amber-400 focus:outline-none">
            <option value="Pago Móvil (Bs)">Pago Móvil (Bs)</option>
            <option value="Efectivo USD">Efectivo USD</option>
            <option value="Zelle">Zelle</option>
            <option value="Punto de Venta">Punto de Venta</option>
          </select>

          <input id="menu-order-notes" type="text" placeholder="Notas o dirección (ej. sin cebolla)" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-amber-400 focus:outline-none" />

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

  <!-- Barra flotante de carrito en teléfonos -->
  <div id="mobile-cart-bar" class="hidden fixed bottom-0 inset-x-0 z-40 border-t border-slate-800 bg-[#090d16]/95 backdrop-blur-md px-4 py-3 lg:hidden">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-3">
      <div>
        <p class="text-[11px] text-slate-400"><span id="mobile-cart-count" class="font-bold text-amber-300">0</span> ítems en tu pedido</p>
        <p id="mobile-cart-total" class="text-sm font-extrabold text-white">$0.00</p>
      </div>
      <a href="#menu-cart-panel" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500 px-4 py-2.5 text-xs font-bold text-slate-950 hover:bg-emerald-400">
        <i data-lucide="shopping-cart" class="h-4 w-4"></i>
        Ver pedido
      </a>
    </div>
  </div>

  <!-- Modal Código QR para Mesas -->
  <div id="menu-qr-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
    <div class="glass-card w-full max-w-sm rounded-2xl p-6 text-center space-y-4 shadow-2xl">
      <div class="flex items-center justify-between">
        <h3 class="text-base font-bold text-white">Código QR para Mesas</h3>
        <button id="close-qr-modal" type="button" class="rounded-lg p-1 text-slate-400 hover:bg-slate-800 hover:text-white">
          <i data-lucide="x" class="h-5 w-5"></i>
        </button>
      </div>
      <p class="text-xs text-slate-400">Escanea con la cámara de cualquier teléfono para abrir la carta de <strong class="text-white">{{ $restaurantName }}</strong>.</p>
      <div class="mx-auto w-fit rounded-2xl bg-white p-3 shadow-lg">
        <img
          src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode(request()->fullUrl()) }}"
          alt="Código QR del menú digital"
          class="h-48 w-48"
        />
      </div>
      <div class="flex gap-2">
        <button type="button" onclick="window.print()" class="flex-1 rounded-xl border border-slate-700 px-3 py-2 text-xs font-semibold text-slate-200 hover:bg-slate-800">
          Imprimir QR
        </button>
        <button
          type="button"
          data-copy-value="{{ request()->fullUrl() }}"
          data-copy-label="Enlace del menú"
          class="copy-btn flex-1 rounded-xl bg-amber-400 px-3 py-2 text-xs font-bold text-slate-950 hover:bg-amber-300"
        >
          Copiar enlace
        </button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const rate = {{ number_format($exchangeRate, 2, '.', '') }};
      const restaurantName = @json($restaurantName);
      const waBase = @json($orderWhatsappBase);
      const cart = new Map();

      const listEl = document.getElementById('menu-cart-list');
      const badgeEl = document.getElementById('menu-cart-badge');
      const usdEl = document.getElementById('menu-total-usd');
      const bsEl = document.getElementById('menu-total-bs');
      const sendBtn = document.getElementById('menu-send-wa');
      const mobileBar = document.getElementById('mobile-cart-bar');
      const mobileCount = document.getElementById('mobile-cart-count');
      const mobileTotal = document.getElementById('mobile-cart-total');

      function renderCart() {
        let totalItems = 0;
        cart.forEach((it) => { totalItems += it.qty; });

        if (badgeEl) badgeEl.textContent = String(totalItems);
        if (mobileCount) mobileCount.textContent = String(totalItems);
        if (mobileBar) mobileBar.classList.toggle('hidden', totalItems === 0);

        if (cart.size === 0) {
          listEl.innerHTML = '';
          const empty = document.createElement('p');
          empty.className = 'rounded-xl border border-dashed border-slate-800 p-5 text-center text-xs text-slate-500';
          empty.textContent = 'Toca "+ Agregar" en cualquier plato para armar tu pedido y enviarlo directo a WhatsApp.';
          listEl.appendChild(empty);
          usdEl.textContent = '$0.00';
          bsEl.textContent = 'Bs. 0,00';
          if (mobileTotal) mobileTotal.textContent = '$0.00';
          sendBtn.disabled = true;
          return;
        }

        let total = 0;
        listEl.innerHTML = '';

        cart.forEach((it) => {
          const sub = it.price * it.qty;
          total += sub;

          const row = document.createElement('div');
          row.className = 'flex items-center justify-between gap-2 rounded-xl border border-slate-800 bg-slate-900/80 px-3 py-2';

          const info = document.createElement('div');
          info.className = 'min-w-0';
          const title = document.createElement('p');
          title.className = 'truncate text-xs font-semibold text-white';
          title.textContent = it.name;
          const price = document.createElement('p');
          price.className = 'text-[11px] text-amber-300 font-semibold';
          price.textContent = `$${sub.toFixed(2)}`;
          info.append(title, price);

          const controls = document.createElement('div');
          controls.className = 'flex items-center gap-1.5 shrink-0';
          const decBtn = document.createElement('button');
          decBtn.type = 'button';
          decBtn.dataset.mdec = it.id;
          decBtn.className = 'h-6 w-6 rounded-md border border-slate-700 text-xs text-slate-300';
          decBtn.textContent = '-';
          const qtySpan = document.createElement('span');
          qtySpan.className = 'w-4 text-center text-xs font-bold text-white';
          qtySpan.textContent = String(it.qty);
          const incBtn = document.createElement('button');
          incBtn.type = 'button';
          incBtn.dataset.minc = it.id;
          incBtn.className = 'h-6 w-6 rounded-md border border-slate-700 text-xs text-slate-300';
          incBtn.textContent = '+';
          controls.append(decBtn, qtySpan, incBtn);

          row.append(info, controls);
          listEl.appendChild(row);
        });

        const bsText = 'Bs. ' + (total * rate).toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        usdEl.textContent = `$${total.toFixed(2)}`;
        bsEl.textContent = bsText;
        if (mobileTotal) mobileTotal.textContent = `$${total.toFixed(2)} · ${bsText}`;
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
        const payment = document.getElementById('menu-payment-method')?.value || 'Pago Móvil (Bs)';
        const notes = (document.getElementById('menu-order-notes')?.value || '').trim();

        let total = 0;
        const lines = [`*Nuevo Pedido · ${restaurantName}*`];
        if (customer) lines.push(`Cliente / Mesa: ${customer}`);
        lines.push(`Modalidad: ${mode}`);
        lines.push(`Método de pago: ${payment}`, '');
        cart.forEach((it) => {
          const sub = it.price * it.qty;
          total += sub;
          lines.push(`• ${it.qty}x ${it.name} — $${sub.toFixed(2)}`);
        });
        if (notes) lines.push('', `Notas: ${notes}`);
        lines.push('', `*Total: $${total.toFixed(2)} (Bs. ${(total * rate).toFixed(2)})*`);
        window.open(`${waBase}?text=${encodeURIComponent(lines.join('\n'))}`, '_blank', 'noopener');
      });

      // Filtros combinados (categoría + buscador)
      let selectedCat = 'all';
      const searchInput = document.getElementById('menu-search');

      function applyMenuFilters() {
        const q = (searchInput?.value || '').trim().toLowerCase();
        document.querySelectorAll('[data-menu-card]').forEach((card) => {
          const okCat = selectedCat === 'all' || card.dataset.cat === selectedCat;
          const okSearch = !q || (card.dataset.search || '').includes(q);
          card.classList.toggle('hidden', !(okCat && okSearch));
        });
      }

      document.getElementById('menu-category-bar')?.addEventListener('click', (e) => {
        const btn = e.target.closest('.menu-cat-btn');
        if (!btn) return;
        selectedCat = btn.dataset.menuCat;
        document.querySelectorAll('.menu-cat-btn').forEach((b) => {
          const active = b.dataset.menuCat === selectedCat;
          b.className = active
            ? 'menu-cat-btn rounded-xl bg-amber-400 px-3.5 py-2 text-xs font-bold text-slate-950 transition-colors'
            : 'menu-cat-btn rounded-xl border border-slate-800 bg-slate-900/80 px-3.5 py-2 text-xs font-medium text-slate-300 hover:border-amber-400/50 transition-colors';
        });
        applyMenuFilters();
      });

      searchInput?.addEventListener('input', applyMenuFilters);

      // Modal QR
      const qrModal = document.getElementById('menu-qr-modal');
      document.getElementById('open-qr-modal')?.addEventListener('click', () => qrModal?.classList.remove('hidden'));
      document.getElementById('close-qr-modal')?.addEventListener('click', () => qrModal?.classList.add('hidden'));
      qrModal?.addEventListener('click', (e) => {
        if (e.target === qrModal) qrModal.classList.add('hidden');
      });
    });
  </script>
@endsection
