<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow" />
  <title>Horno 28 · Tortas & Café · Menú Digital</title>
  <meta name="description" content="Vista previa privada del menú digital interactivo de Horno 28: tortas artesanales, café de especialidad y bollería con pedidos directos por WhatsApp." />

  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet" />

  <style>
    html, body {
      overflow-x: hidden;
      background-color: #120d0a;
      color: #f5ebe0;
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      -webkit-tap-highlight-color: transparent;
    }
    .font-serif-brand {
      font-family: 'Playfair Display', Georgia, serif;
    }
    .cafe-card {
      background: rgba(29, 21, 16, 0.82);
      border: 1px solid rgba(245, 198, 138, 0.14);
      backdrop-filter: blur(12px);
    }
    @media (max-width: 640px) {
      input, select, textarea { font-size: 16px !important; }
    }
  </style>
</head>
<body class="antialiased selection:bg-amber-500/30 selection:text-amber-100">

  <!-- Aviso discreto de vista previa privada -->
  <div class="border-b border-amber-500/20 bg-amber-500/10 px-4 py-2 text-center text-[11px] font-medium text-amber-200">
    Vista previa privada preparada para <strong>Horno 28</strong> · Propuesta visual interactiva
  </div>

  <!-- Header minimalista de Horno 28 -->
  <header class="sticky top-0 z-40 border-b border-amber-200/10 bg-[#120d0a]/90 backdrop-blur-md">
    <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3.5 sm:px-6">
      <div class="flex items-center gap-2.5">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-amber-300 to-amber-600 text-[#1a110b] font-extrabold text-sm shadow-lg shadow-amber-500/20">
          H28
        </span>
        <div>
          <p class="font-serif-brand text-lg font-bold tracking-tight text-amber-50 leading-none">Horno 28</p>
          <p class="text-[10px] uppercase tracking-widest text-amber-300/80 mt-0.5">Tortas & Café</p>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <div class="hidden sm:block rounded-xl border border-amber-200/15 bg-[#1b130e] px-3 py-1.5 text-[11px]">
          <span class="text-amber-200/60">BCV:</span>
          <strong class="text-amber-300">Bs. {{ number_format($exchangeRate, 2, ',', '.') }}</strong>
        </div>
        <button id="open-h28-qr" type="button" class="inline-flex items-center gap-1.5 rounded-xl border border-amber-200/20 bg-[#1d1510] px-3 py-2 text-xs font-medium text-amber-100 hover:border-amber-400/50 transition-colors">
          <i data-lucide="qr-code" class="h-4 w-4 text-amber-300"></i>
          <span class="hidden sm:inline">QR Mesa</span>
        </button>
      </div>
    </div>
  </header>

  <main class="mx-auto max-w-5xl px-4 py-7 pb-28 sm:py-10 lg:pb-12 sm:px-6 space-y-7">
    <!-- Hero cálido de pastelería y café -->
    <section class="cafe-card relative overflow-hidden rounded-3xl p-5 sm:p-8">
      <div class="pointer-events-none absolute -right-16 -top-16 h-60 w-60 rounded-full bg-amber-500/15 blur-3xl"></div>
      <div class="relative flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="max-w-xl">
          <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-400/30 bg-amber-400/10 px-3 py-0.5 text-[11px] font-semibold text-amber-300">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Abierto hoy · Pedidos en línea
          </span>
          <h1 class="font-serif-brand mt-3 text-2xl sm:text-4xl font-bold text-amber-50 leading-tight">
            Tortas artesanales y café recién molido, directo a tu mesa o por delivery.
          </h1>
          <p class="mt-2 text-xs sm:text-sm text-amber-100/70 leading-relaxed">
            Elige tus porciones, tortas enteras o cafés favoritos y envía tu pedido listo por WhatsApp con total automático en USD y bolívares.
          </p>
        </div>

        <div class="sm:hidden rounded-xl border border-amber-200/15 bg-[#1b130e] px-3.5 py-2 text-xs inline-flex items-center justify-between">
          <span class="text-amber-200/70">Tasa BCV del día</span>
          <strong class="text-amber-300">Bs. {{ number_format($exchangeRate, 2, ',', '.') }} / $</strong>
        </div>
      </div>
    </section>

    <!-- Categorías + Buscador -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div class="flex flex-wrap gap-2" id="h28-cat-bar">
        <button type="button" data-h28-cat="all" class="h28-cat-btn rounded-xl bg-amber-400 px-3.5 py-2 text-xs font-bold text-[#1a110b] transition-colors">
          Todo
        </button>
        @foreach (['Tortas', 'Por Encargo', 'Cafés', 'Bollería'] as $cat)
          <button type="button" data-h28-cat="{{ $cat }}" class="h28-cat-btn rounded-xl border border-amber-200/15 bg-[#1d1510] px-3.5 py-2 text-xs font-medium text-amber-100/80 hover:border-amber-400/40 transition-colors">
            {{ $cat }}
          </button>
        @endforeach
      </div>

      <div class="relative w-full sm:w-60">
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-amber-200/40"></i>
        <input
          id="h28-search"
          type="search"
          placeholder="Buscar torta, café..."
          class="w-full rounded-xl border border-amber-200/15 bg-[#1d1510] pl-9 pr-3 py-2 text-xs text-amber-50 placeholder-amber-200/40 focus:border-amber-400 focus:outline-none"
        />
      </div>
    </div>

    <!-- Catálogo + Carrito -->
    <div class="grid gap-6 lg:grid-cols-12">
      <div class="lg:col-span-8 grid gap-4 sm:grid-cols-2">
        @foreach ($menuItems as $item)
          <article
            data-h28-card
            data-cat="{{ $item['category'] }}"
            data-search="{{ mb_strtolower($item['name'] . ' ' . $item['category'] . ' ' . $item['desc']) }}"
            class="group cafe-card min-w-0 overflow-hidden rounded-2xl flex flex-col justify-between hover:border-amber-400/40 transition-all"
          >
            <div>
              <div class="relative aspect-[4/3] w-full overflow-hidden bg-[#1a110b]">
                <img
                  src="{{ asset($item['image']) }}"
                  alt="{{ $item['name'] }}"
                  loading="lazy"
                  class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300"
                />
                @if ($item['badge'])
                  <span class="absolute top-3 right-3 rounded-full border border-amber-300/40 bg-[#120d0a]/85 backdrop-blur-md px-2.5 py-0.5 text-[10px] font-semibold text-amber-300">
                    {{ $item['badge'] }}
                  </span>
                @endif
              </div>
              <div class="p-4 sm:p-5 pb-0">
                <span class="text-[11px] font-semibold text-amber-400">{{ $item['category'] }}</span>
                <h2 class="mt-1 text-base font-bold text-amber-50">{{ $item['name'] }}</h2>
                <p class="mt-1.5 text-xs text-amber-100/65 leading-relaxed">{{ $item['desc'] }}</p>
              </div>
            </div>

            <div class="p-4 sm:p-5 pt-4 mt-4 flex items-center justify-between border-t border-amber-200/10">
              <div>
                <p class="text-base font-extrabold text-amber-50">${{ number_format($item['price'], 2) }}</p>
                <p class="text-[11px] text-amber-200/60">Bs. {{ number_format($item['price'] * $exchangeRate, 2, ',', '.') }}</p>
              </div>
              <button
                type="button"
                data-h28-add
                data-id="{{ $item['id'] }}"
                data-name="{{ $item['name'] }}"
                data-price="{{ $item['price'] }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-amber-400/15 border border-amber-400/40 px-3.5 py-2 text-xs font-semibold text-amber-300 hover:bg-amber-400 hover:text-[#1a110b] transition-colors"
              >
                <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                Agregar
              </button>
            </div>
          </article>
        @endforeach
      </div>

      <!-- Carrito de Pedido -->
      <aside id="h28-cart-panel" class="lg:col-span-4 cafe-card min-w-0 rounded-2xl p-5 sm:p-6 h-fit lg:sticky lg:top-24 space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <h2 class="text-base font-bold text-amber-50">Tu pedido</h2>
            <span id="h28-cart-badge" class="rounded-full bg-amber-400/20 px-2 py-0.5 text-[11px] font-bold text-amber-300">0</span>
          </div>
          <button id="h28-clear" type="button" class="text-xs text-amber-200/60 hover:text-rose-300">Vaciar</button>
        </div>

        <div id="h28-cart-list" class="space-y-2.5 min-h-[100px]">
          <p class="rounded-xl border border-dashed border-amber-200/15 p-5 text-center text-xs text-amber-200/50">
            Toca <strong>+ Agregar</strong> en las tortas o cafés que desees para armar tu pedido.
          </p>
        </div>

        <div class="space-y-3 border-t border-amber-200/10 pt-4">
          <div class="grid grid-cols-3 gap-1.5">
            @foreach (['Delivery', 'Retiro', 'En mesa'] as $idx => $mode)
              <label class="cursor-pointer">
                <input type="radio" name="h28_mode" value="{{ $mode }}" @checked($idx === 0) class="peer sr-only" />
                <span class="block text-center rounded-xl border border-amber-200/15 bg-[#120d0a] py-2 text-[11px] font-semibold text-amber-100/70 peer-checked:border-amber-400 peer-checked:bg-amber-400/15 peer-checked:text-amber-300">
                  {{ $mode }}
                </span>
              </label>
            @endforeach
          </div>

          <input id="h28-customer" type="text" placeholder="Tu nombre" class="w-full rounded-xl border border-amber-200/15 bg-[#120d0a] px-3 py-2 text-xs text-amber-50 placeholder-amber-200/40 focus:border-amber-400 focus:outline-none" />

          <select id="h28-payment" class="w-full rounded-xl border border-amber-200/15 bg-[#120d0a] px-3 py-2 text-xs text-amber-50 focus:border-amber-400 focus:outline-none">
            <option value="Pago Móvil (Bs)">Pago Móvil (Bs)</option>
            <option value="Efectivo USD">Efectivo USD</option>
            <option value="Zelle">Zelle</option>
            <option value="Punto de Venta">Punto de Venta</option>
          </select>

          <input id="h28-notes" type="text" placeholder="Dedicatoria, leche vegetal o dirección..." class="w-full rounded-xl border border-amber-200/15 bg-[#120d0a] px-3 py-2 text-xs text-amber-50 placeholder-amber-200/40 focus:border-amber-400 focus:outline-none" />

          <div class="rounded-xl bg-[#120d0a] border border-amber-200/15 p-3 space-y-1">
            <div class="flex justify-between text-xs text-amber-200/70">
              <span>Total USD</span>
              <span id="h28-total-usd" class="text-base font-extrabold text-amber-50">$0.00</span>
            </div>
            <div class="flex justify-between text-xs text-amber-200/70">
              <span>Total Bolívares (BCV)</span>
              <span id="h28-total-bs" class="text-xs font-bold text-emerald-300">Bs. 0,00</span>
            </div>
          </div>

          <button id="h28-send-wa" type="button" disabled class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3 text-xs sm:text-sm font-bold text-slate-950 hover:bg-emerald-400 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
            <i data-lucide="message-circle" class="h-4 w-4"></i>
            Enviar pedido por WhatsApp
          </button>
        </div>
      </aside>
    </div>
  </main>

  <footer class="border-t border-amber-200/10 py-6 text-center text-[11px] text-amber-200/45 px-4">
    Horno 28 · Vista previa interactiva (propuesta comercial privada elaborada por BitacoraWeb)
  </footer>

  <!-- Barra flotante de pedido en teléfono -->
  <div id="h28-mobile-bar" class="hidden fixed bottom-0 inset-x-0 z-40 border-t border-amber-200/15 bg-[#120d0a]/95 backdrop-blur-md px-4 py-3 lg:hidden">
    <div class="mx-auto flex max-w-5xl items-center justify-between gap-3">
      <div>
        <p class="text-[11px] text-amber-200/70"><span id="h28-mobile-count" class="font-bold text-amber-300">0</span> productos seleccionados</p>
        <p id="h28-mobile-total" class="text-sm font-extrabold text-amber-50">$0.00</p>
      </div>
      <a href="#h28-cart-panel" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500 px-4 py-2.5 text-xs font-bold text-slate-950 hover:bg-emerald-400">
        <i data-lucide="shopping-bag" class="h-4 w-4"></i>
        Ver pedido
      </a>
    </div>
  </div>

  <!-- Modal QR -->
  <div id="h28-qr-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm">
    <div class="cafe-card w-full max-w-xs rounded-2xl p-6 text-center space-y-4 shadow-2xl">
      <div class="flex items-center justify-between">
        <h3 class="font-serif-brand text-base font-bold text-amber-50">QR · Horno 28</h3>
        <button id="close-h28-qr" type="button" class="rounded-lg p-1 text-amber-200/60 hover:text-white">
          <i data-lucide="x" class="h-5 w-5"></i>
        </button>
      </div>
      <p class="text-xs text-amber-100/70">Así escanearían sus clientes la carta desde las mesas o el mostrador.</p>
      <div class="mx-auto w-fit rounded-2xl bg-white p-3">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode(request()->fullUrl()) }}" alt="QR Horno 28" class="h-44 w-44" />
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const rate = {{ number_format($exchangeRate, 2, '.', '') }};
      const waBase = @json($brand->whatsapp_href ?: 'https://wa.me/584244969231');
      const cart = new Map();

      const listEl = document.getElementById('h28-cart-list');
      const badgeEl = document.getElementById('h28-cart-badge');
      const usdEl = document.getElementById('h28-total-usd');
      const bsEl = document.getElementById('h28-total-bs');
      const sendBtn = document.getElementById('h28-send-wa');
      const mobileBar = document.getElementById('h28-mobile-bar');
      const mobileCount = document.getElementById('h28-mobile-count');
      const mobileTotal = document.getElementById('h28-mobile-total');

      function renderCart() {
        let count = 0;
        cart.forEach((it) => { count += it.qty; });
        badgeEl.textContent = String(count);
        mobileCount.textContent = String(count);
        mobileBar.classList.toggle('hidden', count === 0);

        if (cart.size === 0) {
          listEl.innerHTML = '';
          const p = document.createElement('p');
          p.className = 'rounded-xl border border-dashed border-amber-200/15 p-5 text-center text-xs text-amber-200/50';
          p.textContent = 'Toca "+ Agregar" en las tortas o cafés que desees para armar tu pedido.';
          listEl.appendChild(p);
          usdEl.textContent = '$0.00';
          bsEl.textContent = 'Bs. 0,00';
          mobileTotal.textContent = '$0.00';
          sendBtn.disabled = true;
          return;
        }

        let total = 0;
        listEl.innerHTML = '';
        cart.forEach((it) => {
          const sub = it.price * it.qty;
          total += sub;

          const row = document.createElement('div');
          row.className = 'flex items-center justify-between gap-2 rounded-xl border border-amber-200/10 bg-[#120d0a] px-3 py-2';

          const info = document.createElement('div');
          info.className = 'min-w-0';
          const t = document.createElement('p');
          t.className = 'truncate text-xs font-semibold text-amber-50';
          t.textContent = it.name;
          const pr = document.createElement('p');
          pr.className = 'text-[11px] text-amber-300 font-semibold';
          pr.textContent = `$${sub.toFixed(2)}`;
          info.append(t, pr);

          const ctrls = document.createElement('div');
          ctrls.className = 'flex items-center gap-1.5 shrink-0';
          const dec = document.createElement('button');
          dec.type = 'button';
          dec.dataset.dec = it.id;
          dec.className = 'h-6 w-6 rounded-md border border-amber-200/20 text-xs text-amber-100';
          dec.textContent = '-';
          const q = document.createElement('span');
          q.className = 'w-4 text-center text-xs font-bold text-amber-50';
          q.textContent = String(it.qty);
          const inc = document.createElement('button');
          inc.type = 'button';
          inc.dataset.inc = it.id;
          inc.className = 'h-6 w-6 rounded-md border border-amber-200/20 text-xs text-amber-100';
          inc.textContent = '+';
          ctrls.append(dec, q, inc);

          row.append(info, ctrls);
          listEl.appendChild(row);
        });

        const bsStr = 'Bs. ' + (total * rate).toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        usdEl.textContent = `$${total.toFixed(2)}`;
        bsEl.textContent = bsStr;
        mobileTotal.textContent = `$${total.toFixed(2)} · ${bsStr}`;
        sendBtn.disabled = false;
      }

      document.querySelectorAll('[data-h28-add]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const id = btn.dataset.id;
          const existing = cart.get(id);
          if (existing) existing.qty++;
          else cart.set(id, { id, name: btn.dataset.name, price: parseFloat(btn.dataset.price), qty: 1 });
          renderCart();
        });
      });

      listEl.addEventListener('click', (e) => {
        const inc = e.target.closest('[data-inc]');
        const dec = e.target.closest('[data-dec]');
        if (inc) { cart.get(inc.dataset.inc).qty++; renderCart(); }
        if (dec) {
          const it = cart.get(dec.dataset.dec);
          if (it) { it.qty--; if (it.qty <= 0) cart.delete(dec.dataset.dec); renderCart(); }
        }
      });

      document.getElementById('h28-clear')?.addEventListener('click', () => { cart.clear(); renderCart(); });

      sendBtn.addEventListener('click', () => {
        const mode = document.querySelector('input[name="h28_mode"]:checked')?.value || 'Delivery';
        const customer = (document.getElementById('h28-customer')?.value || '').trim();
        const payment = document.getElementById('h28-payment')?.value || 'Pago Móvil (Bs)';
        const notes = (document.getElementById('h28-notes')?.value || '').trim();
        let total = 0;
        const lines = ['*Nuevo Pedido · Horno 28*'];
        if (customer) lines.push(`Cliente: ${customer}`);
        lines.push(`Modalidad: ${mode}`);
        lines.push(`Pago: ${payment}`, '');
        cart.forEach((it) => {
          const sub = it.price * it.qty;
          total += sub;
          lines.push(`• ${it.qty}x ${it.name} — $${sub.toFixed(2)}`);
        });
        if (notes) lines.push('', `Notas: ${notes}`);
        lines.push('', `*Total: $${total.toFixed(2)} (Bs. ${(total * rate).toFixed(2)})*`);
        window.open(`${waBase}?text=${encodeURIComponent(lines.join('\n'))}`, '_blank', 'noopener');
      });

      let activeCat = 'all';
      const searchEl = document.getElementById('h28-search');
      function applyFilters() {
        const q = (searchEl?.value || '').trim().toLowerCase();
        document.querySelectorAll('[data-h28-card]').forEach((card) => {
          const okCat = activeCat === 'all' || card.dataset.cat === activeCat;
          const okQ = !q || (card.dataset.search || '').includes(q);
          card.classList.toggle('hidden', !(okCat && okQ));
        });
      }

      document.getElementById('h28-cat-bar')?.addEventListener('click', (e) => {
        const btn = e.target.closest('.h28-cat-btn');
        if (!btn) return;
        activeCat = btn.dataset.h28Cat;
        document.querySelectorAll('.h28-cat-btn').forEach((b) => {
          const on = b.dataset.h28Cat === activeCat;
          b.className = on
            ? 'h28-cat-btn rounded-xl bg-amber-400 px-3.5 py-2 text-xs font-bold text-[#1a110b] transition-colors'
            : 'h28-cat-btn rounded-xl border border-amber-200/15 bg-[#1d1510] px-3.5 py-2 text-xs font-medium text-amber-100/80 hover:border-amber-400/40 transition-colors';
        });
        applyFilters();
      });
      searchEl?.addEventListener('input', applyFilters);

      const qrModal = document.getElementById('h28-qr-modal');
      document.getElementById('open-h28-qr')?.addEventListener('click', () => qrModal?.classList.remove('hidden'));
      document.getElementById('close-h28-qr')?.addEventListener('click', () => qrModal?.classList.add('hidden'));
      qrModal?.addEventListener('click', (e) => { if (e.target === qrModal) qrModal.classList.add('hidden'); });

      if (window.lucide) lucide.createIcons();
    });
  </script>
</body>
</html>
