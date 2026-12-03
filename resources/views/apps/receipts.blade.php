@extends('layouts.app')

@section('title', 'NotifyDocs API · Comprobantes Digitales y Alertas · ' . $brand->brand_name)
@section('meta_description', 'NotifyDocs API: plataforma REST JSON para emisión automática de comprobantes digitales, cálculo de impuestos y despacho de alertas por WhatsApp y correo.')

@section('content')
  <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 space-y-8">
    <!-- Encabezado -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
      <div>
        <div class="flex flex-wrap items-center gap-2">
          <a href="{{ route('portfolio.index') }}#sistemas" class="inline-flex items-center gap-1 text-xs text-slate-400 hover:text-emerald-300 transition-colors">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            Portafolio
          </a>
          <span class="text-slate-600">/</span>
          <span class="inline-flex items-center gap-1.5 rounded-full border border-cyan-500/30 bg-cyan-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-cyan-300">
            <span class="h-1.5 w-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
            REST API v1 Activa
          </span>
        </div>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
          NotifyDocs API · Comprobantes y Alertas
        </h1>
        <p class="mt-1 text-sm text-slate-400">
          Emite comprobantes digitales con numeración correlativa, prueba los endpoints JSON en vivo y despacha notificaciones de pedidos.
        </p>
      </div>

      <a href="{{ route('portfolio.index') }}#contacto" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500 px-4 py-2.5 text-xs font-semibold text-slate-950 hover:bg-emerald-400 transition-colors self-start lg:self-auto">
        <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
        Integrar en mi empresa
      </a>
    </div>

    <!-- KPIs -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="glass-card rounded-2xl p-5">
        <p class="text-xs font-medium text-slate-400">Comprobantes emitidos</p>
        <p class="mt-2 text-2xl font-extrabold text-white">{{ $stats['count'] }}</p>
        <p class="mt-1 text-xs text-cyan-300">Numeración correlativa</p>
      </div>
      <div class="glass-card rounded-2xl p-5">
        <p class="text-xs font-medium text-slate-400">Volumen facturado (USD)</p>
        <p class="mt-2 text-2xl font-extrabold text-emerald-300">${{ number_format($stats['total_usd'], 2) }}</p>
        <p class="mt-1 text-xs text-slate-400">Bs. {{ number_format($stats['total_ves'], 2, ',', '.') }} en VES</p>
      </div>
      <div class="glass-card rounded-2xl p-5">
        <p class="text-xs font-medium text-slate-400">Alertas despachadas</p>
        <p class="mt-2 text-2xl font-extrabold text-white">{{ $stats['notified'] }}</p>
        <p class="mt-1 text-xs text-slate-400">Correo / WhatsApp / Webhook</p>
      </div>
      <div class="glass-card rounded-2xl p-5">
        <p class="text-xs font-medium text-slate-400">Endpoints REST v1</p>
        <p class="mt-2 text-2xl font-extrabold text-cyan-300">3</p>
        <p class="mt-1 text-xs text-slate-400 font-mono">/api/v1/comprobantes</p>
      </div>
    </div>

    <!-- Emisor de Comprobantes + Consola API REST en Vivo -->
    <div class="grid gap-6 lg:grid-cols-12">
      <!-- Emisor -->
      <form action="{{ route('apps.receipts.store') }}" method="POST" class="lg:col-span-6 glass-card rounded-2xl p-5 sm:p-6 space-y-4">
        @csrf
        <div>
          <h2 class="text-base font-bold text-white">Emitir comprobante digital</h2>
          <p class="text-xs text-slate-400">Genera el documento, calcula el IVA y registra el payload del webhook.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs text-slate-300 mb-1">Cliente / Razón social</label>
            <input name="customer_name" type="text" required placeholder="Ej. Inversiones Norte C.A." class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs text-slate-300 mb-1">Correo del cliente</label>
            <input name="customer_email" type="email" required placeholder="facturacion@empresa.com" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs text-slate-300 mb-1">WhatsApp (opcional)</label>
            <input name="customer_phone" type="text" placeholder="+58 424..." class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs text-slate-300 mb-1">Moneda</label>
            <select name="currency" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none">
              <option value="USD">USD ($)</option>
              <option value="VES">VES (Bs.)</option>
            </select>
          </div>
          <div>
            <label class="block text-xs text-slate-300 mb-1">IVA (%)</label>
            <select name="tax_rate" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none">
              <option value="16">16% (Estándar)</option>
              <option value="0">0% (Exento)</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs text-slate-300 mb-1">Canal de notificación</label>
          <select name="notification_channel" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none">
            <option value="both">Correo + WhatsApp</option>
            <option value="whatsapp">Solo WhatsApp</option>
            <option value="email">Solo Correo electrónico</option>
          </select>
        </div>

        <div class="space-y-2">
          <div class="flex items-center justify-between">
            <label class="text-xs font-semibold text-slate-300">Conceptos / Ítems</label>
            <button id="add-receipt-item" type="button" class="text-xs font-semibold text-cyan-300 hover:text-cyan-200">
              + Agregar ítem
            </button>
          </div>

          <div id="receipt-items-wrap" class="space-y-2">
            <div class="grid grid-cols-12 gap-2 receipt-item-row">
              <input name="items[0][description]" type="text" required placeholder="Descripción del servicio o producto" class="col-span-12 sm:col-span-6 rounded-xl border border-slate-700 bg-slate-900 px-2.5 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
              <input name="items[0][qty]" type="number" min="1" required value="1" class="col-span-4 sm:col-span-2 rounded-xl border border-slate-700 bg-slate-900 px-2 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
              <input name="items[0][unit_price]" type="number" step="0.01" min="0.01" required placeholder="Precio" class="col-span-8 sm:col-span-4 rounded-xl border border-slate-700 bg-slate-900 px-2.5 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
            </div>
          </div>
        </div>

        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
          <i data-lucide="file-check-2" class="h-4 w-4"></i>
          Emitir comprobante y notificar
        </button>
      </form>

      <!-- Consola API REST Interactiva -->
      <div class="lg:col-span-6 glass-card rounded-2xl p-5 sm:p-6 flex flex-col justify-between space-y-4">
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-base font-bold text-white">Consola API REST en vivo</h2>
              <p class="text-xs text-slate-400">Prueba los endpoints reales de NotifyDocs y copia el comando cURL.</p>
            </div>
            <span id="api-status-badge" class="rounded-full border border-slate-700 bg-slate-900 px-2.5 py-0.5 text-[11px] font-mono text-slate-300">
              Listo
            </span>
          </div>

          <div class="flex flex-wrap gap-2">
            <button id="btn-test-get-api" type="button" class="rounded-lg border border-cyan-500/40 bg-cyan-500/10 px-3 py-1.5 text-xs font-mono font-semibold text-cyan-300 hover:bg-cyan-500/20">
              GET /api/v1/comprobantes
            </button>
            <button id="btn-test-post-api" type="button" class="rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-3 py-1.5 text-xs font-mono font-semibold text-emerald-300 hover:bg-emerald-500/20">
              POST /api/v1/comprobantes (Prueba)
            </button>
          </div>

          <pre id="api-console-output" class="max-h-72 overflow-auto rounded-xl border border-slate-800 bg-slate-950/90 p-4 text-[11px] font-mono text-emerald-300 leading-relaxed">{
  "service": "NotifyDocs API v1",
  "endpoints": [
    "GET  /api/v1/comprobantes",
    "POST /api/v1/comprobantes",
    "GET  /api/v1/comprobantes/{receiptNumber}"
  ],
  "hint": "Haz clic en un botón arriba para ejecutar una petición real."
}</pre>
        </div>

        <div class="rounded-xl border border-slate-800 bg-slate-900/70 p-3 text-[11px] text-slate-400">
          <div class="flex items-center justify-between mb-1">
            <span class="font-semibold text-slate-300">Ejemplo cURL</span>
            <button
              type="button"
              data-copy-value="curl -X GET {{ url('/api/v1/comprobantes') }} -H 'Accept: application/json'"
              data-copy-label="Comando cURL"
              class="copy-btn text-cyan-300 hover:underline"
            >
              Copiar cURL
            </button>
          </div>
          <code class="block truncate font-mono text-slate-300">curl -X GET {{ url('/api/v1/comprobantes') }} -H "Accept: application/json"</code>
        </div>
      </div>
    </div>

    <!-- Historial de Comprobantes -->
    <div id="historial-comprobantes" class="glass-card rounded-2xl p-5 sm:p-6 overflow-x-auto">
      <h2 class="text-base font-bold text-white">Comprobantes digitales emitidos</h2>
      <p class="text-xs text-slate-400 mt-0.5">Haz clic en «Ver recibo» para imprimir o compartir directamente por WhatsApp.</p>

      <div class="mt-4 overflow-x-auto">
      <table class="w-full min-w-[540px] text-left text-xs">
        <thead>
          <tr class="border-b border-slate-800 text-slate-400">
            <th class="pb-2.5 pr-3">Número</th>
            <th class="pb-2.5 pr-3">Cliente</th>
            <th class="pb-2.5 pr-3">Canal</th>
            <th class="pb-2.5 pr-3">Total</th>
            <th class="pb-2.5 text-right">Acciones</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-800/70">
          @forelse ($receipts as $receipt)
            <tr>
              <td class="py-3 pr-3 font-mono font-bold text-cyan-300">{{ $receipt->receipt_number }}</td>
              <td class="py-3 pr-3">
                <p class="font-semibold text-white">{{ $receipt->customer_name }}</p>
                <p class="text-[11px] text-slate-400">{{ $receipt->customer_email }}</p>
              </td>
              <td class="py-3 pr-3">
                <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2 py-0.5 text-[10px] font-semibold text-emerald-300">
                  {{ strtoupper($receipt->notification_channel) }} · {{ ucfirst($receipt->notification_status) }}
                </span>
              </td>
              <td class="py-3 pr-3 font-bold text-white">{{ $receipt->currency_symbol }}{{ number_format($receipt->total, 2) }}</td>
              <td class="py-3 text-right">
                <div class="inline-flex items-center gap-1.5">
                  @if ($receipt->whatsapp_share_url)
                    <a href="{{ $receipt->whatsapp_share_url }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-2 py-1 text-[11px] font-medium text-emerald-300 hover:bg-emerald-500/20">
                      WhatsApp
                    </a>
                  @endif
                  <button
                    type="button"
                    data-open-doc
                    data-number="{{ $receipt->receipt_number }}"
                    data-issuer="{{ $receipt->issuer_name }}"
                    data-customer="{{ $receipt->customer_name }}"
                    data-email="{{ $receipt->customer_email }}"
                    data-symbol="{{ $receipt->currency_symbol }}"
                    data-subtotal="{{ number_format($receipt->subtotal, 2) }}"
                    data-tax-rate="{{ number_format($receipt->tax_rate, 0) }}"
                    data-tax-amount="{{ number_format($receipt->tax_amount, 2) }}"
                    data-total="{{ number_format($receipt->total, 2) }}"
                    data-date="{{ $receipt->created_at->format('d/m/Y h:i A') }}"
                    data-items='@json($receipt->items)'
                    class="rounded-lg border border-slate-700 px-2.5 py-1 text-[11px] font-medium text-slate-200 hover:border-cyan-400/50 hover:text-cyan-300"
                  >
                    Ver recibo
                  </button>
                  @auth
                    <form action="{{ route('apps.receipts.destroy', $receipt) }}" method="POST" onsubmit="return confirm('¿Eliminar este comprobante?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="rounded-lg border border-rose-500/30 p-1 text-rose-300 hover:bg-rose-500/10" title="Eliminar">
                        <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                      </button>
                    </form>
                  @endauth
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-6 text-center text-slate-500">Aún no hay comprobantes emitidos.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
      </div>
    </div>
  </section>

  <!-- Modal Comprobante Imprimible -->
  <div id="doc-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
    <div class="glass-card w-full max-w-md rounded-2xl p-6 shadow-2xl">
      <div class="flex items-start justify-between">
        <div>
          <p id="doc-issuer" class="text-xs font-semibold uppercase tracking-wider text-cyan-400"></p>
          <h3 id="doc-number" class="mt-1 text-lg font-extrabold text-white"></h3>
          <p id="doc-date" class="text-[11px] text-slate-400"></p>
        </div>
        <button id="close-doc-modal" type="button" class="rounded-lg p-1 text-slate-400 hover:bg-slate-800 hover:text-white">
          <i data-lucide="x" class="h-5 w-5"></i>
        </button>
      </div>

      <div class="mt-4 space-y-1 text-xs text-slate-300 border-y border-slate-800 py-3">
        <p><span class="text-slate-400">Cliente:</span> <strong id="doc-customer" class="text-white"></strong></p>
        <p><span class="text-slate-400">Correo:</span> <span id="doc-email"></span></p>
      </div>

      <div id="doc-items" class="mt-3 space-y-1.5 text-xs"></div>

      <div class="mt-4 border-t border-slate-800 pt-3 space-y-1 text-xs">
        <div class="flex justify-between text-slate-400"><span>Subtotal</span><span id="doc-subtotal"></span></div>
        <div class="flex justify-between text-slate-400"><span id="doc-tax-label">IVA</span><span id="doc-tax"></span></div>
        <div class="flex justify-between text-base font-extrabold text-white pt-1"><span>Total</span><span id="doc-total" class="text-emerald-300"></span></div>
      </div>

      <div class="mt-5 flex justify-end">
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 px-3.5 py-2 text-xs font-medium text-slate-200 hover:bg-slate-800">
          <i data-lucide="printer" class="h-3.5 w-3.5"></i>
          Imprimir / Guardar PDF
        </button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // Agregar filas dinámicas de conceptos
      const itemsWrap = document.getElementById('receipt-items-wrap');
      const addItemBtn = document.getElementById('add-receipt-item');
      let itemIndex = 1;

      addItemBtn?.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'grid grid-cols-12 gap-2 receipt-item-row';
        row.innerHTML = `
          <input name="items[${itemIndex}][description]" type="text" required placeholder="Descripción" class="col-span-12 sm:col-span-6 rounded-xl border border-slate-700 bg-slate-900 px-2.5 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          <input name="items[${itemIndex}][qty]" type="number" min="1" required value="1" class="col-span-4 sm:col-span-2 rounded-xl border border-slate-700 bg-slate-900 px-2 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          <input name="items[${itemIndex}][unit_price]" type="number" step="0.01" min="0.01" required placeholder="Precio" class="col-span-8 sm:col-span-4 rounded-xl border border-slate-700 bg-slate-900 px-2.5 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
        `;
        itemsWrap.appendChild(row);
        itemIndex++;
      });

      // Consola API REST
      const outputEl = document.getElementById('api-console-output');
      const badgeEl = document.getElementById('api-status-badge');

      document.getElementById('btn-test-get-api')?.addEventListener('click', async () => {
        badgeEl.textContent = 'Consultando...';
        const res = await fetch('{{ route('api.receipts.index') }}', { headers: { Accept: 'application/json' } });
        const json = await res.json();
        badgeEl.textContent = `HTTP ${res.status}`;
        outputEl.textContent = JSON.stringify(json, null, 2);
      });

      document.getElementById('btn-test-post-api')?.addEventListener('click', async () => {
        badgeEl.textContent = 'Enviando...';
        const res = await fetch('{{ route('api.receipts.store') }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
          },
          body: JSON.stringify({
            customer_name: 'Cliente API REST',
            customer_email: 'api-test@bitacoraweb.com',
            customer_phone: '+58 4244969231',
            currency: 'USD',
            tax_rate: 16,
            notification_channel: 'both',
            items: [{ description: 'Integración API NotifyDocs', qty: 1, unit_price: 120.00 }],
          }),
        });
        const json = await res.json();
        badgeEl.textContent = `HTTP ${res.status}`;
        outputEl.textContent = JSON.stringify(json, null, 2);
      });

      // Modal recibo
      const docModal = document.getElementById('doc-modal');
      document.querySelectorAll('[data-open-doc]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const sym = btn.dataset.symbol;
          document.getElementById('doc-issuer').textContent = btn.dataset.issuer + ' · Comprobante Oficial';
          document.getElementById('doc-number').textContent = btn.dataset.number;
          document.getElementById('doc-date').textContent = btn.dataset.date;
          document.getElementById('doc-customer').textContent = btn.dataset.customer;
          document.getElementById('doc-email').textContent = btn.dataset.email;
          document.getElementById('doc-subtotal').textContent = sym + btn.dataset.subtotal;
          document.getElementById('doc-tax-label').textContent = `IVA (${btn.dataset.taxRate}%)`;
          document.getElementById('doc-tax').textContent = sym + btn.dataset.taxAmount;
          document.getElementById('doc-total').textContent = sym + btn.dataset.total;

          const itemsDiv = document.getElementById('doc-items');
          itemsDiv.innerHTML = '';
          let items = [];
          try { items = JSON.parse(btn.dataset.items || '[]'); } catch (_) {}
          items.forEach((it) => {
            const row = document.createElement('div');
            row.className = 'flex justify-between text-slate-300';
            const left = document.createElement('span');
            left.textContent = `${it.qty}x ${it.description}`;
            const right = document.createElement('span');
            right.className = 'font-semibold text-white';
            right.textContent = `${sym}${Number(it.line_total).toFixed(2)}`;
            row.append(left, right);
            itemsDiv.appendChild(row);
          });

          docModal.classList.remove('hidden');
        });
      });

      document.getElementById('close-doc-modal')?.addEventListener('click', () => docModal.classList.add('hidden'));
      docModal?.addEventListener('click', (e) => {
        if (e.target === docModal) docModal.classList.add('hidden');
      });
    });
  </script>
@endsection
