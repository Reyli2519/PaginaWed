@extends('layouts.app')

@section('title', 'ModaNova · Catálogo Virtual con Pedidos WhatsApp · ' . $brand->brand_name)
@section('meta_description', 'Ejemplo interactivo de catálogo virtual para tiendas y emprendimientos con variantes de talla/color, tasa BCV y carrito de pedidos por WhatsApp.')

@section('content')
  <section class="mx-auto max-w-6xl px-4 py-8 sm:py-12 sm:px-6 space-y-8">
    <!-- Banner superior -->
    <div class="glass-card rounded-2xl p-5 sm:p-8 border-cyan-500/25 relative overflow-hidden">
      <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-cyan-500/15 blur-3xl"></div>
      <div class="relative flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
          <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('portfolio.index') }}#sistemas" class="inline-flex items-center gap-1 text-xs text-slate-400 hover:text-emerald-300 transition-colors">
              <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
              Portafolio BitacoraWeb
            </a>
            <span class="text-slate-600">/</span>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-cyan-500/35 bg-cyan-500/15 px-2.5 py-0.5 text-[11px] font-semibold text-cyan-300">
              <i data-lucide="shopping-bag" class="h-3 w-3"></i>
              Catálogo Virtual Interactivo
            </span>
          </div>
          <h1 class="mt-3 text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
            ModaNova <span class="text-cyan-400">Boutique & Lifestyle</span>
          </h1>
          <p class="mt-2 max-w-2xl text-xs sm:text-sm text-slate-300 leading-relaxed">
            Vitrina online para tiendas de ropa, calzado, accesorios y emprendimientos. Permite buscar productos, elegir talla o color, ver el precio en USD y bolívares (BCV) y enviar el pedido por WhatsApp.
          </p>
        </div>

        <div class="flex flex-col gap-3 items-start lg:items-end">
          <div class="w-full max-w-xs overflow-hidden rounded-2xl border border-cyan-500/25 bg-slate-900 shadow-xl">
            <img
              src="{{ asset('images/systems/catalogo-virtual-cover.jpg') }}"
              alt="ModaNova Catálogo Virtual"
              class="aspect-video w-full object-cover"
            />
          </div>
          <div class="flex flex-wrap items-center gap-2.5">
            <div class="rounded-xl border border-slate-700/80 bg-slate-950/70 px-3.5 py-2 text-xs">
              <p class="text-[10px] text-slate-400">Tasa BCV en vivo</p>
              <p class="font-bold text-emerald-300">Bs. {{ number_format($exchangeRate, 2, ',', '.') }} / $</p>
            </div>
            <a href="{{ route('portfolio.index') }}#contacto" class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-400 px-4 py-2.5 text-xs font-bold text-slate-950 hover:bg-cyan-300 transition-colors">
              <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
              Quiero mi catálogo virtual
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Buscador y categorías -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div class="flex flex-wrap gap-2" id="cat-filter-bar">
        <button type="button" data-cat-filter="all" class="cat-filter-btn rounded-xl bg-cyan-400 px-4 py-2 text-xs font-bold text-slate-950">
          Todos
        </button>
        @foreach (['Calzado', 'Ropa', 'Accesorios'] as $cat)
          <button type="button" data-cat-filter="{{ $cat }}" class="cat-filter-btn rounded-xl border border-slate-800 bg-slate-900/80 px-4 py-2 text-xs font-medium text-slate-300 hover:border-cyan-400/50">
            {{ $cat }}
          </button>
        @endforeach
      </div>

      <input
        id="cat-search-input"
        type="search"
        placeholder="Buscar producto o código..."
        class="w-full sm:w-64 rounded-xl border border-slate-800 bg-slate-900/80 px-3.5 py-2 text-xs text-white placeholder-slate-500 focus:border-cyan-400 focus:outline-none"
      />
    </div>

    <!-- Productos + Bolsa -->
    <div class="grid gap-6 lg:grid-cols-12">
      <div class="lg:col-span-8 grid gap-4 sm:grid-cols-2">
        @foreach ($products as $prod)
          <article
            data-cat-card
            data-category="{{ $prod['category'] }}"
            data-search="{{ mb_strtolower($prod['name'] . ' ' . $prod['sku'] . ' ' . $prod['category'] . ' ' . $prod['desc']) }}"
            class="glass-card min-w-0 rounded-2xl p-5 flex flex-col justify-between gap-4 hover:border-cyan-400/40 transition-all"
          >
            <div>
              <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-mono text-slate-400">{{ $prod['sku'] }} · {{ $prod['category'] }}</span>
                @if ($prod['badge'])
                  <span class="rounded-full border border-cyan-500/35 bg-cyan-500/15 px-2 py-0.5 text-[10px] font-semibold text-cyan-300">
                    {{ $prod['badge'] }}
                  </span>
                @endif
              </div>
              <h2 class="mt-2 text-base font-bold text-white">{{ $prod['name'] }}</h2>
              <p class="mt-1.5 text-xs text-slate-400 leading-relaxed">{{ $prod['desc'] }}</p>

              <div class="mt-3">
                <p class="text-[11px] text-slate-400 mb-1.5">Selecciona talla / opción:</p>
                <div class="flex flex-wrap gap-1.5" data-variant-group="{{ $prod['id'] }}">
                  @foreach ($prod['variants'] as $idx => $variant)
                    <button
                      type="button"
                      data-variant-btn
                      data-variant="{{ $variant }}"
                      class="rounded-lg px-2.5 py-1 text-[11px] font-semibold transition-colors {{ $idx === 0 ? 'bg-cyan-400 text-slate-950' : 'border border-slate-700 bg-slate-900 text-slate-300 hover:border-cyan-400/50' }}"
                    >
                      {{ $variant }}
                    </button>
                  @endforeach
                </div>
              </div>
            </div>

            <div class="flex items-center justify-between border-t border-slate-800/80 pt-3">
              <div>
                <p class="text-base font-extrabold text-white">${{ number_format($prod['price'], 2) }}</p>
                <p class="text-[11px] text-slate-400">Bs. {{ number_format($prod['price'] * $exchangeRate, 2, ',', '.') }}</p>
              </div>
              <button
                type="button"
                data-add-catalog
                data-id="{{ $prod['id'] }}"
                data-name="{{ $prod['name'] }}"
                data-price="{{ $prod['price'] }}"
                data-default-variant="{{ $prod['variants'][0] }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-cyan-400/15 border border-cyan-400/40 px-3 py-2 text-xs font-semibold text-cyan-300 hover:bg-cyan-400 hover:text-slate-950 transition-colors"
              >
                <i data-lucide="shopping-bag" class="h-3.5 w-3.5"></i>
                Añadir
              </button>
            </div>
          </article>
        @endforeach
      </div>

      <!-- Bolsa de compras -->
      <aside class="lg:col-span-4 glass-card min-w-0 rounded-2xl p-5 sm:p-6 h-fit lg:sticky lg:top-24 space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="text-base font-bold text-white">Bolsa de pedido</h2>
          <button id="cat-clear-bag" type="button" class="text-xs text-slate-400 hover:text-rose-300">Vaciar</button>
        </div>

        <div id="cat-bag-list" class="space-y-2.5 min-h-[110px]">
          <p class="rounded-xl border border-dashed border-slate-800 p-5 text-center text-xs text-slate-500">
            Elige tus productos y tallas para consultar disponibilidad o comprar directo por WhatsApp.
          </p>
        </div>

        <div class="space-y-2.5 border-t border-slate-800 pt-4">
          <div class="rounded-xl bg-slate-950/70 border border-slate-800 p-3 space-y-1">
            <div class="flex justify-between text-xs text-slate-400">
              <span>Total USD</span>
              <span id="cat-total-usd" class="text-base font-extrabold text-white">$0.00</span>
            </div>
            <div class="flex justify-between text-xs text-slate-400">
              <span>Total Bolívares (BCV)</span>
              <span id="cat-total-bs" class="text-xs font-bold text-emerald-300">Bs. 0,00</span>
            </div>
          </div>

          <button id="cat-send-wa" type="button" disabled class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3 text-xs sm:text-sm font-semibold text-slate-950 hover:bg-emerald-400 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
            <i data-lucide="message-circle" class="h-4 w-4"></i>
            Pedir por WhatsApp
          </button>
        </div>
      </aside>
    </div>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const rate = {{ number_format($exchangeRate, 2, '.', '') }};
      const waBase = @json($brand->whatsapp_href ?: 'https://wa.me/584244969231');
      const selectedVariants = new Map();
      const bag = new Map();

      const bagList = document.getElementById('cat-bag-list');
      const usdEl = document.getElementById('cat-total-usd');
      const bsEl = document.getElementById('cat-total-bs');
      const sendBtn = document.getElementById('cat-send-wa');

      document.querySelectorAll('[data-variant-group]').forEach((group) => {
        const prodId = group.dataset.variantGroup;
        group.addEventListener('click', (e) => {
          const btn = e.target.closest('[data-variant-btn]');
          if (!btn) return;
          selectedVariants.set(prodId, btn.dataset.variant);
          group.querySelectorAll('[data-variant-btn]').forEach((b) => {
            const active = b === btn;
            b.className = active
              ? 'rounded-lg px-2.5 py-1 text-[11px] font-semibold transition-colors bg-cyan-400 text-slate-950'
              : 'rounded-lg px-2.5 py-1 text-[11px] font-semibold transition-colors border border-slate-700 bg-slate-900 text-slate-300 hover:border-cyan-400/50';
          });
        });
      });

      function renderBag() {
        if (bag.size === 0) {
          bagList.innerHTML = '<p class="rounded-xl border border-dashed border-slate-800 p-5 text-center text-xs text-slate-500">Elige tus productos y tallas para consultar disponibilidad o comprar directo por WhatsApp.</p>';
          usdEl.textContent = '$0.00';
          bsEl.textContent = 'Bs. 0,00';
          sendBtn.disabled = true;
          return;
        }
        let total = 0;
        bagList.innerHTML = '';
        bag.forEach((it, key) => {
          total += it.price * it.qty;
          const row = document.createElement('div');
          row.className = 'flex items-center justify-between gap-2 rounded-xl border border-slate-800 bg-slate-900/80 px-3 py-2';
          row.innerHTML = `
            <div class="min-w-0">
              <p class="truncate text-xs font-semibold text-white">${it.name}</p>
              <p class="text-[11px] text-cyan-300">Opción: ${it.variant} · $${(it.price * it.qty).toFixed(2)}</p>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
              <button type="button" data-bdec="${key}" class="h-6 w-6 rounded-md border border-slate-700 text-xs text-slate-300">-</button>
              <span class="w-4 text-center text-xs font-bold text-white">${it.qty}</span>
              <button type="button" data-binc="${key}" class="h-6 w-6 rounded-md border border-slate-700 text-xs text-slate-300">+</button>
            </div>
          `;
          bagList.appendChild(row);
        });
        usdEl.textContent = `$${total.toFixed(2)}`;
        bsEl.textContent = 'Bs. ' + (total * rate).toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        sendBtn.disabled = false;
      }

      document.querySelectorAll('[data-add-catalog]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const id = btn.dataset.id;
          const variant = selectedVariants.get(id) || btn.dataset.defaultVariant;
          const key = `${id}|${variant}`;
          const existing = bag.get(key);
          if (existing) existing.qty++;
          else bag.set(key, { name: btn.dataset.name, variant, price: parseFloat(btn.dataset.price), qty: 1 });
          renderBag();
        });
      });

      bagList.addEventListener('click', (e) => {
        const inc = e.target.closest('[data-binc]');
        const dec = e.target.closest('[data-bdec]');
        if (inc) { bag.get(inc.dataset.binc).qty++; renderBag(); }
        if (dec) {
          const it = bag.get(dec.dataset.bdec);
          if (it) { it.qty--; if (it.qty <= 0) bag.delete(dec.dataset.bdec); renderBag(); }
        }
      });

      document.getElementById('cat-clear-bag')?.addEventListener('click', () => { bag.clear(); renderBag(); });

      sendBtn?.addEventListener('click', () => {
        let total = 0;
        const lines = ['*Nuevo Pedido · ModaNova (Catálogo Virtual)*', ''];
        bag.forEach((it) => {
          const sub = it.price * it.qty;
          total += sub;
          lines.push(`• ${it.qty}x ${it.name} (${it.variant}) — $${sub.toFixed(2)}`);
        });
        lines.push('', `*Total: $${total.toFixed(2)} (Bs. ${(total * rate).toFixed(2)})*`);
        window.open(`${waBase}?text=${encodeURIComponent(lines.join('\n'))}`, '_blank', 'noopener');
      });

      let activeCat = 'all';
      const searchEl = document.getElementById('cat-search-input');

      function applyCatFilter() {
        const q = (searchEl?.value || '').trim().toLowerCase();
        document.querySelectorAll('[data-cat-card]').forEach((card) => {
          const okCat = activeCat === 'all' || card.dataset.category === activeCat;
          const okSearch = !q || (card.dataset.search || '').includes(q);
          card.classList.toggle('hidden', !(okCat && okSearch));
        });
      }

      document.getElementById('cat-filter-bar')?.addEventListener('click', (e) => {
        const btn = e.target.closest('.cat-filter-btn');
        if (!btn) return;
        activeCat = btn.dataset.catFilter;
        document.querySelectorAll('.cat-filter-btn').forEach((b) => {
          const active = b.dataset.catFilter === activeCat;
          b.className = active
            ? 'cat-filter-btn rounded-xl bg-cyan-400 px-4 py-2 text-xs font-bold text-slate-950'
            : 'cat-filter-btn rounded-xl border border-slate-800 bg-slate-900/80 px-4 py-2 text-xs font-medium text-slate-300 hover:border-cyan-400/50';
        });
        applyCatFilter();
      });

      searchEl?.addEventListener('input', applyCatFilter);
    });
  </script>
@endsection
