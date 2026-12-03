@extends('layouts.app')

@section('title', 'BitacoraPOS · Sistema de Inventario y Ventas Multimoneda · ' . $brand->brand_name)
@section('meta_description', 'BitacoraPOS: sistema profesional de inventario, punto de venta multimoneda USD/Bs, alertas de stock y cierre de caja diario desarrollado por BitacoraWeb.')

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
          <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-300">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Sistema en Producción
          </span>
        </div>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
          BitacoraPOS · Inventario y Ventas Multimoneda
        </h1>
        <p class="mt-1 text-sm text-slate-400">
          Gestión de punto de venta, descuento automático de inventario, conversión USD/Bs en vivo, cierre de caja y exportación CSV.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2.5">
        <div class="glass-card flex items-center gap-2 rounded-xl px-3 py-2">
          <div>
            <div class="flex items-center gap-1.5">
              <span class="h-1.5 w-1.5 rounded-full {{ ($bcvInfo['is_live'] ?? false) ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400' }}" id="bcv-status-dot"></span>
              <span class="text-[11px] font-medium text-slate-300">Tasa BCV (Bs/$):</span>
            </div>
            <p id="bcv-meta-text" class="text-[10px] text-slate-400 leading-tight">
              {{ $bcvInfo['source'] ?? 'BCV Oficial' }} · {{ $bcvInfo['updated_at'] ?? '' }}
            </p>
          </div>
          <input
            id="pos-rate-input"
            type="number"
            step="0.01"
            min="1"
            value="{{ number_format($exchangeRate, 2, '.', '') }}"
            class="w-24 rounded-lg border border-slate-700 bg-slate-950 px-2 py-1 text-xs font-bold text-emerald-300 focus:border-emerald-500 focus:outline-none"
          />
          <button
            id="btn-refresh-bcv"
            type="button"
            title="Actualizar tasa oficial BCV"
            class="rounded-lg border border-emerald-500/30 bg-emerald-500/10 p-1.5 text-emerald-300 hover:bg-emerald-500/20 transition-colors"
          >
            <i data-lucide="refresh-cw" class="h-3.5 w-3.5"></i>
          </button>
        </div>

        <a href="{{ route('demos.pos.sales.export') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-cyan-500/40 bg-cyan-500/10 px-3.5 py-2 text-xs font-semibold text-cyan-300 hover:bg-cyan-500/20 transition-colors">
          <i data-lucide="download" class="h-3.5 w-3.5"></i>
          Exportar CSV
        </a>

        @auth
          <form action="{{ route('demos.pos.reset') }}" method="POST" onsubmit="return confirm('¿Restaurar los datos iniciales de BitacoraPOS?');">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 bg-slate-900/80 px-3.5 py-2 text-xs font-medium text-slate-300 hover:border-amber-400/50 hover:text-amber-300 transition-colors">
              <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i>
              Restaurar datos
            </button>
          </form>
        @endauth

        <a href="{{ route('portfolio.index') }}#contacto" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500 px-3.5 py-2 text-xs font-semibold text-slate-950 hover:bg-emerald-400 transition-colors">
          <i data-lucide="sparkles" class="h-3.5 w-3.5"></i>
          Implementar en mi negocio
        </a>
      </div>
    </div>

    <!-- KPIs -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="glass-card rounded-2xl p-5">
        <p class="text-xs font-medium text-slate-400">Ventas registradas (USD)</p>
        <p class="mt-2 text-2xl font-extrabold text-white">${{ number_format($totalSalesUsd, 2) }}</p>
        <p class="mt-1 text-xs text-emerald-300">Bs. {{ number_format($totalSalesBs, 2, ',', '.') }}</p>
      </div>

      <div class="glass-card rounded-2xl p-5">
        <p class="text-xs font-medium text-slate-400">Facturas emitidas</p>
        <p class="mt-2 text-2xl font-extrabold text-white">{{ $salesCount }}</p>
        <p class="mt-1 text-xs text-slate-400">Transacciones en BD</p>
      </div>

      <div class="glass-card rounded-2xl p-5 {{ $lowStockCount > 0 ? 'border-amber-500/40' : '' }}">
        <p class="text-xs font-medium text-slate-400">Alertas de stock bajo</p>
        <p class="mt-2 text-2xl font-extrabold {{ $lowStockCount > 0 ? 'text-amber-300' : 'text-emerald-300' }}">{{ $lowStockCount }}</p>
        <p class="mt-1 text-xs text-slate-400">{{ $lowStockCount > 0 ? 'Requieren reposición' : 'Inventario saludable' }}</p>
      </div>

      <div class="glass-card rounded-2xl p-5">
        <p class="text-xs font-medium text-slate-400">Valor del inventario</p>
        <p class="mt-2 text-2xl font-extrabold text-white">${{ number_format($inventoryValueUsd, 2) }}</p>
        <p class="mt-1 text-xs text-cyan-300">{{ $products->count() }} productos activos</p>
      </div>
    </div>

    <!-- Punto de Venta (POS) -->
    <div class="grid gap-6 lg:grid-cols-12">
      <!-- Catálogo rápido -->
      <div class="lg:col-span-7 glass-card rounded-2xl p-5 sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 class="text-base font-bold text-white">Punto de Venta (Caja)</h2>
            <p class="text-xs text-slate-400">Haz clic en un producto para agregarlo a la factura.</p>
          </div>
          <input
            id="pos-product-search"
            type="search"
            placeholder="Buscar SKU o producto..."
            class="w-full sm:w-56 rounded-xl border border-slate-700 bg-slate-900/90 px-3 py-1.5 text-xs text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none"
          />
        </div>

        <div id="pos-products-grid" class="mt-5 grid gap-3 sm:grid-cols-2">
          @foreach ($products as $product)
            <div
              data-pos-product
              data-search="{{ mb_strtolower($product->sku . ' ' . $product->name . ' ' . $product->category) }}"
              class="rounded-xl border {{ $product->stock === 0 ? 'border-rose-500/30 opacity-60' : ($product->is_low_stock ? 'border-amber-500/30' : 'border-slate-800') }} bg-slate-900/70 p-3.5 flex flex-col justify-between gap-3"
            >
              <div>
                <div class="flex items-center justify-between gap-2">
                  <span class="text-[10px] font-mono text-slate-400">{{ $product->sku }} · {{ $product->category }}</span>
                  <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $product->stock === 0 ? 'bg-rose-500/15 text-rose-300' : ($product->is_low_stock ? 'bg-amber-500/15 text-amber-300' : 'bg-emerald-500/15 text-emerald-300') }}">
                    Stock: {{ $product->stock }}
                  </span>
                </div>
                <p class="mt-1.5 text-sm font-semibold text-white leading-snug">{{ $product->name }}</p>
              </div>

              <div class="flex items-center justify-between gap-2 border-t border-slate-800/80 pt-2.5">
                <div>
                  <p class="text-sm font-bold text-emerald-300">${{ number_format($product->price_usd, 2) }}</p>
                  <p class="text-[11px] text-slate-400" data-bs-price="{{ $product->price_usd }}">
                    Bs. {{ number_format($product->price_usd * $exchangeRate, 2, ',', '.') }}
                  </p>
                </div>

                <button
                  type="button"
                  data-add-to-cart
                  data-id="{{ $product->id }}"
                  data-sku="{{ $product->sku }}"
                  data-name="{{ $product->name }}"
                  data-price="{{ $product->price_usd }}"
                  data-stock="{{ $product->stock }}"
                  @disabled($product->stock === 0)
                  class="inline-flex items-center gap-1 rounded-lg bg-emerald-500/15 border border-emerald-500/30 px-2.5 py-1.5 text-xs font-semibold text-emerald-300 hover:bg-emerald-500 hover:text-slate-950 disabled:opacity-40 disabled:cursor-not-allowed transition-colors"
                >
                  <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                  Agregar
                </button>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- Carrito y Facturación -->
      <div class="lg:col-span-5 glass-card rounded-2xl p-5 sm:p-6 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-white">Factura en curso</h2>
            <button id="pos-clear-cart" type="button" class="text-xs text-slate-400 hover:text-rose-300 transition-colors">
              Vaciar
            </button>
          </div>

          <div id="pos-cart-items" class="mt-4 space-y-2.5 min-h-[140px]">
            <p class="rounded-xl border border-dashed border-slate-800 p-6 text-center text-xs text-slate-500">
              Agrega productos desde la izquierda para armar una venta.
            </p>
          </div>
        </div>

        <form id="pos-sale-form" action="{{ route('demos.pos.sales.store') }}" method="POST" class="mt-5 space-y-3.5 border-t border-slate-800 pt-4">
          @csrf
          <input type="hidden" id="pos-cart-json" name="cart_json" value="[]" />
          <input type="hidden" id="pos-sale-rate" name="exchange_rate" value="{{ number_format($exchangeRate, 2, '.', '') }}" />

          <div class="space-y-1 rounded-xl bg-slate-950/70 p-3.5 border border-slate-800">
            <div class="flex items-center justify-between text-xs text-slate-400">
              <span>Total USD</span>
              <span id="pos-total-usd" class="text-base font-extrabold text-white">$0.00</span>
            </div>
            <div class="flex items-center justify-between text-xs text-slate-400">
              <span>Total Bolívares (BCV)</span>
              <span id="pos-total-bs" class="text-sm font-bold text-emerald-300">Bs. 0,00</span>
            </div>
          </div>

          <div>
            <label for="pos-customer" class="block text-xs font-medium text-slate-300 mb-1">Cliente (opcional)</label>
            <input id="pos-customer" name="customer_name" type="text" placeholder="Ej. Cliente Mostrador / Empresa C.A." class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none" />
          </div>

          <div>
            <label for="pos-payment" class="block text-xs font-medium text-slate-300 mb-1">Método de pago</label>
            <select id="pos-payment" name="payment_method" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none">
              @foreach (\App\Http\Controllers\Demos\PosDemoController::PAYMENT_METHODS as $method)
                <option value="{{ $method }}">{{ $method }}</option>
              @endforeach
            </select>
          </div>

          <button id="pos-submit-sale" type="submit" disabled class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-slate-950 hover:bg-emerald-400 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
            <i data-lucide="receipt" class="h-4 w-4"></i>
            Procesar y facturar venta
          </button>
        </form>
      </div>
    </div>

    <!-- Gestión de Inventario -->
    <div id="inventario" class="grid gap-6 lg:grid-cols-12">
      <div class="lg:col-span-8 glass-card rounded-2xl p-5 sm:p-6 overflow-x-auto">
        <h2 class="text-base font-bold text-white">Control de Inventario y Reposición</h2>
        <p class="text-xs text-slate-400 mt-0.5">Repone unidades rápidamente o elimina productos de prueba.</p>

        <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[540px] text-left text-xs">
          <thead>
            <tr class="border-b border-slate-800 text-slate-400">
              <th class="pb-2.5 pr-3">SKU</th>
              <th class="pb-2.5 pr-3">Producto</th>
              <th class="pb-2.5 pr-3">Precio</th>
              <th class="pb-2.5 pr-3">Stock</th>
              <th class="pb-2.5 text-right">Acciones</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-800/70">
            @foreach ($products as $product)
              <tr>
                <td class="py-3 pr-3 font-mono text-slate-400">{{ $product->sku }}</td>
                <td class="py-3 pr-3">
                  <p class="font-semibold text-white">{{ $product->name }}</p>
                  <p class="text-[11px] text-slate-500">{{ $product->category }}</p>
                </td>
                <td class="py-3 pr-3 font-semibold text-emerald-300">${{ number_format($product->price_usd, 2) }}</td>
                <td class="py-3 pr-3">
                  <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $product->stock === 0 ? 'bg-rose-500/15 text-rose-300' : ($product->is_low_stock ? 'bg-amber-500/15 text-amber-300' : 'bg-slate-800 text-slate-200') }}">
                    {{ $product->stock }} u.
                  </span>
                </td>
                <td class="py-3 text-right">
                  <div class="inline-flex items-center gap-1.5">
                    <form action="{{ route('demos.pos.products.restock', $product) }}" method="POST">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="quantity" value="5" />
                      <button type="submit" class="rounded-lg border border-cyan-500/30 bg-cyan-500/10 px-2 py-1 text-[11px] font-semibold text-cyan-300 hover:bg-cyan-500/20">
                        +5 stock
                      </button>
                    </form>
                    @auth
                      <form action="{{ route('demos.pos.products.destroy', $product) }}" method="POST" onsubmit="return confirm('¿Eliminar este producto del inventario?');">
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
            @endforeach
          </tbody>
        </table>
        </div>
      </div>

      <!-- Agregar nuevo producto -->
      <form action="{{ route('demos.pos.products.store') }}" method="POST" class="lg:col-span-4 glass-card rounded-2xl p-5 sm:p-6 space-y-3.5">
        @csrf
        <div>
          <h2 class="text-base font-bold text-white">Nuevo producto</h2>
          <p class="text-xs text-slate-400">Agrega un artículo al inventario en vivo.</p>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
          <div>
            <label for="new-sku" class="block text-xs text-slate-300 mb-1">SKU (opcional)</label>
            <input id="new-sku" name="sku" type="text" placeholder="TEC-009" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
          <div>
            <label for="new-cat" class="block text-xs text-slate-300 mb-1">Categoría</label>
            <input id="new-cat" name="category" type="text" required value="Accesorios" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
        </div>

        <div>
          <label for="new-name" class="block text-xs text-slate-300 mb-1">Nombre del producto</label>
          <input id="new-name" name="name" type="text" required placeholder="Ej. Monitor LED 24 pulgadas" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
        </div>

        <div class="grid grid-cols-3 gap-2.5">
          <div>
            <label for="new-price" class="block text-xs text-slate-300 mb-1">Precio USD</label>
            <input id="new-price" name="price_usd" type="number" step="0.01" min="0.01" required placeholder="19.99" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-2.5 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
          <div>
            <label for="new-stock" class="block text-xs text-slate-300 mb-1">Stock</label>
            <input id="new-stock" name="stock" type="number" min="0" required value="10" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-2.5 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
          <div>
            <label for="new-min" class="block text-xs text-slate-300 mb-1">Mínimo</label>
            <input id="new-min" name="min_stock" type="number" min="0" required value="4" class="w-full rounded-xl border border-slate-700 bg-slate-900 px-2.5 py-2 text-xs text-white focus:border-emerald-500 focus:outline-none" />
          </div>
        </div>

        <button type="submit" class="w-full rounded-xl bg-cyan-500 px-4 py-2.5 text-xs font-semibold text-slate-950 hover:bg-cyan-400 transition-colors">
          Guardar producto
        </button>
      </form>
    </div>

    <!-- Cierre de Caja e Historial -->
    <div class="grid gap-6 lg:grid-cols-12">
      <div class="lg:col-span-4 glass-card rounded-2xl p-5 sm:p-6">
        <h2 class="text-base font-bold text-white">Cierre de Caja por Método</h2>
        <p class="text-xs text-slate-400 mt-0.5">Resumen consolidado en divisas y bolívares.</p>

        <div class="mt-4 space-y-2.5">
          @forelse ($cashCloseByMethod as $row)
            <div class="rounded-xl border border-slate-800 bg-slate-900/70 p-3 flex items-center justify-between">
              <div>
                <p class="text-xs font-semibold text-white">{{ $row->payment_method }}</p>
                <p class="text-[11px] text-slate-500">{{ $row->count }} {{ $row->count == 1 ? 'venta' : 'ventas' }}</p>
              </div>
              <div class="text-right">
                <p class="text-xs font-bold text-emerald-300">${{ number_format((float) $row->sum_usd, 2) }}</p>
                <p class="text-[11px] text-slate-400">Bs. {{ number_format((float) $row->sum_bs, 2, ',', '.') }}</p>
              </div>
            </div>
          @empty
            <p class="text-xs text-slate-500">Sin ventas registradas todavía.</p>
          @endforelse
        </div>
      </div>

      <div class="lg:col-span-8 glass-card rounded-2xl p-5 sm:p-6 overflow-x-auto">
        <h2 class="text-base font-bold text-white">Historial de Facturas</h2>
        <p class="text-xs text-slate-400 mt-0.5">Últimas ventas procesadas en la base de datos.</p>

        <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[540px] text-left text-xs">
          <thead>
            <tr class="border-b border-slate-800 text-slate-400">
              <th class="pb-2.5 pr-3">Factura</th>
              <th class="pb-2.5 pr-3">Cliente</th>
              <th class="pb-2.5 pr-3">Método</th>
              <th class="pb-2.5 pr-3">Total USD</th>
              <th class="pb-2.5 pr-3">Total Bs</th>
              <th class="pb-2.5 text-right">Recibo</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-800/70">
            @forelse ($sales as $sale)
              <tr>
                <td class="py-3 pr-3 font-mono font-semibold text-cyan-300">{{ $sale->invoice_number }}</td>
                <td class="py-3 pr-3 text-white">{{ $sale->customer_name }}</td>
                <td class="py-3 pr-3 text-slate-300">{{ $sale->payment_method }}</td>
                <td class="py-3 pr-3 font-bold text-emerald-300">${{ number_format($sale->total_usd, 2) }}</td>
                <td class="py-3 pr-3 text-slate-300">Bs. {{ number_format($sale->total_bs, 2, ',', '.') }}</td>
                <td class="py-3 text-right">
                  <button
                    type="button"
                    data-open-receipt
                    data-invoice="{{ $sale->invoice_number }}"
                    data-customer="{{ $sale->customer_name }}"
                    data-method="{{ $sale->payment_method }}"
                    data-rate="{{ number_format($sale->exchange_rate, 2, ',', '.') }}"
                    data-usd="{{ number_format($sale->total_usd, 2) }}"
                    data-bs="{{ number_format($sale->total_bs, 2, ',', '.') }}"
                    data-date="{{ $sale->created_at->format('d/m/Y h:i A') }}"
                    data-items='@json($sale->items)'
                    class="rounded-lg border border-slate-700 px-2.5 py-1 text-[11px] font-medium text-slate-200 hover:border-emerald-500/50 hover:text-emerald-300"
                  >
                    Ver recibo
                  </button>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="py-6 text-center text-slate-500">No hay facturas emitidas aún.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </section>

  <!-- Modal Recibo Imprimible -->
  <div id="pos-receipt-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
    <div class="glass-card w-full max-w-md rounded-2xl p-6 shadow-2xl">
      <div class="flex items-start justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-emerald-400">BitacoraPOS · Comprobante</p>
          <h3 id="rec-invoice" class="mt-1 text-lg font-extrabold text-white"></h3>
          <p id="rec-date" class="text-[11px] text-slate-400"></p>
        </div>
        <button id="close-receipt-modal" type="button" class="rounded-lg p-1 text-slate-400 hover:bg-slate-800 hover:text-white">
          <i data-lucide="x" class="h-5 w-5"></i>
        </button>
      </div>

      <div class="mt-4 space-y-1 text-xs text-slate-300 border-y border-slate-800 py-3">
        <p><span class="text-slate-400">Cliente:</span> <strong id="rec-customer" class="text-white"></strong></p>
        <p><span class="text-slate-400">Método de pago:</span> <span id="rec-method"></span></p>
        <p><span class="text-slate-400">Tasa BCV aplicada:</span> Bs. <span id="rec-rate"></span> / USD</p>
      </div>

      <div id="rec-items" class="mt-3 space-y-1.5 text-xs"></div>

      <div class="mt-4 border-t border-slate-800 pt-3 flex items-center justify-between">
        <span class="text-xs text-slate-400">Total pagado</span>
        <div class="text-right">
          <p id="rec-usd" class="text-base font-extrabold text-white"></p>
          <p id="rec-bs" class="text-xs font-semibold text-emerald-300"></p>
        </div>
      </div>

      <div class="mt-5 flex justify-end gap-2">
        <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 px-3.5 py-2 text-xs font-medium text-slate-200 hover:bg-slate-800">
          <i data-lucide="printer" class="h-3.5 w-3.5"></i>
          Imprimir
        </button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const rateInput = document.getElementById('pos-rate-input');
      const saleRateInput = document.getElementById('pos-sale-rate');
      const searchInput = document.getElementById('pos-product-search');
      const cartWrap = document.getElementById('pos-cart-items');
      const cartJsonInput = document.getElementById('pos-cart-json');
      const totalUsdEl = document.getElementById('pos-total-usd');
      const totalBsEl = document.getElementById('pos-total-bs');
      const submitBtn = document.getElementById('pos-submit-sale');
      const clearCartBtn = document.getElementById('pos-clear-cart');

      const cart = new Map();

      function getRate() {
        const val = parseFloat(rateInput?.value || '62.5');
        return isNaN(val) || val <= 0 ? 62.5 : val;
      }

      function formatBs(num) {
        return 'Bs. ' + num.toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      }

      function refreshBsPrices() {
        const rate = getRate();
        if (saleRateInput) saleRateInput.value = rate.toFixed(2);
        document.querySelectorAll('[data-bs-price]').forEach((el) => {
          const usd = parseFloat(el.dataset.bsPrice || '0');
          el.textContent = formatBs(usd * rate);
        });
        renderCart();
      }

      function renderCart() {
        const rate = getRate();
        if (cart.size === 0) {
          cartWrap.innerHTML = '<p class="rounded-xl border border-dashed border-slate-800 p-6 text-center text-xs text-slate-500">Agrega productos desde la izquierda para armar una venta.</p>';
          totalUsdEl.textContent = '$0.00';
          totalBsEl.textContent = 'Bs. 0,00';
          cartJsonInput.value = '[]';
          submitBtn.disabled = true;
          return;
        }

        let totalUsd = 0;
        const payload = [];
        cartWrap.innerHTML = '';

        cart.forEach((item) => {
          const sub = item.price * item.qty;
          totalUsd += sub;
          payload.push({ id: item.id, qty: item.qty });

          const row = document.createElement('div');
          row.className = 'flex items-center justify-between gap-2 rounded-xl border border-slate-800 bg-slate-900/80 px-3 py-2';

          const info = document.createElement('div');
          info.className = 'min-w-0';
          const titleP = document.createElement('p');
          titleP.className = 'truncate text-xs font-semibold text-white';
          titleP.textContent = item.name;
          const priceP = document.createElement('p');
          priceP.className = 'text-[11px] text-slate-400';
          priceP.textContent = `$${item.price.toFixed(2)} c/u · Sub: $${sub.toFixed(2)}`;
          info.append(titleP, priceP);

          const controls = document.createElement('div');
          controls.className = 'flex items-center gap-1.5 shrink-0';
          const decBtn = document.createElement('button');
          decBtn.type = 'button';
          decBtn.dataset.dec = String(item.id);
          decBtn.className = 'h-6 w-6 rounded-md border border-slate-700 text-xs text-slate-300 hover:bg-slate-800';
          decBtn.textContent = '-';
          const qtySpan = document.createElement('span');
          qtySpan.className = 'w-5 text-center text-xs font-bold text-white';
          qtySpan.textContent = String(item.qty);
          const incBtn = document.createElement('button');
          incBtn.type = 'button';
          incBtn.dataset.inc = String(item.id);
          incBtn.className = 'h-6 w-6 rounded-md border border-slate-700 text-xs text-slate-300 hover:bg-slate-800';
          incBtn.textContent = '+';
          controls.append(decBtn, qtySpan, incBtn);

          row.append(info, controls);
          cartWrap.appendChild(row);
        });

        totalUsdEl.textContent = `$${totalUsd.toFixed(2)}`;
        totalBsEl.textContent = formatBs(totalUsd * rate);
        cartJsonInput.value = JSON.stringify(payload);
        submitBtn.disabled = false;
      }

      document.querySelectorAll('[data-add-to-cart]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const id = parseInt(btn.dataset.id, 10);
          const stock = parseInt(btn.dataset.stock, 10);
          const existing = cart.get(id);
          if (existing) {
            if (existing.qty < stock) existing.qty++;
          } else if (stock > 0) {
            cart.set(id, {
              id,
              name: btn.dataset.name,
              price: parseFloat(btn.dataset.price),
              stock,
              qty: 1,
            });
          }
          renderCart();
        });
      });

      cartWrap.addEventListener('click', (e) => {
        const incBtn = e.target.closest('[data-inc]');
        const decBtn = e.target.closest('[data-dec]');
        if (incBtn) {
          const item = cart.get(parseInt(incBtn.dataset.inc, 10));
          if (item && item.qty < item.stock) {
            item.qty++;
            renderCart();
          }
        }
        if (decBtn) {
          const id = parseInt(decBtn.dataset.dec, 10);
          const item = cart.get(id);
          if (item) {
            item.qty--;
            if (item.qty <= 0) cart.delete(id);
            renderCart();
          }
        }
      });

      clearCartBtn?.addEventListener('click', () => {
        cart.clear();
        renderCart();
      });

      rateInput?.addEventListener('input', refreshBsPrices);

      const refreshBcvBtn = document.getElementById('btn-refresh-bcv');
      const bcvMetaText = document.getElementById('bcv-meta-text');
      refreshBcvBtn?.addEventListener('click', async () => {
        refreshBcvBtn.disabled = true;
        refreshBcvBtn.classList.add('opacity-60');
        try {
          const res = await fetch('{{ route('api.bcv.rate', ['refresh' => 1]) }}', {
            headers: { Accept: 'application/json' },
          });
          const payload = await res.json();
          if (payload?.data?.rate && rateInput) {
            rateInput.value = Number(payload.data.rate).toFixed(2);
            if (bcvMetaText) {
              bcvMetaText.textContent = `${payload.data.source} · ${payload.data.updated_at}`;
            }
            refreshBsPrices();
          }
        } catch (_) {
          // Mantener tasa actual si falla la red
        } finally {
          refreshBcvBtn.disabled = false;
          refreshBcvBtn.classList.remove('opacity-60');
        }
      });

      searchInput?.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        document.querySelectorAll('[data-pos-product]').forEach((card) => {
          const match = !q || (card.dataset.search || '').includes(q);
          card.classList.toggle('hidden', !match);
        });
      });

      // Modal recibo
      const recModal = document.getElementById('pos-receipt-modal');
      const closeRecBtn = document.getElementById('close-receipt-modal');
      document.querySelectorAll('[data-open-receipt]').forEach((btn) => {
        btn.addEventListener('click', () => {
          document.getElementById('rec-invoice').textContent = btn.dataset.invoice;
          document.getElementById('rec-date').textContent = btn.dataset.date;
          document.getElementById('rec-customer').textContent = btn.dataset.customer;
          document.getElementById('rec-method').textContent = btn.dataset.method;
          document.getElementById('rec-rate').textContent = btn.dataset.rate;
          document.getElementById('rec-usd').textContent = '$' + btn.dataset.usd;
          document.getElementById('rec-bs').textContent = 'Bs. ' + btn.dataset.bs;

          const itemsWrap = document.getElementById('rec-items');
          itemsWrap.innerHTML = '';
          let items = [];
          try { items = JSON.parse(btn.dataset.items || '[]'); } catch (_) {}
          items.forEach((it) => {
            const p = document.createElement('div');
            p.className = 'flex items-center justify-between text-slate-300';
            const left = document.createElement('span');
            left.textContent = `${it.qty}x ${it.name}`;
            const right = document.createElement('span');
            right.className = 'font-semibold text-white';
            right.textContent = `$${Number(it.subtotal_usd).toFixed(2)}`;
            p.append(left, right);
            itemsWrap.appendChild(p);
          });

          recModal.classList.remove('hidden');
        });
      });
      closeRecBtn?.addEventListener('click', () => recModal.classList.add('hidden'));
      recModal?.addEventListener('click', (e) => {
        if (e.target === recModal) recModal.classList.add('hidden');
      });
    });
  </script>
@endsection
