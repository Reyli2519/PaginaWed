<?php

namespace App\Http\Controllers\Demos;

use App\Http\Controllers\Controller;
use App\Models\BrandSetting;
use App\Models\ContactMessage;
use App\Models\PosProduct;
use App\Models\PosSale;
use App\Services\BcvRateService;
use Database\Seeders\PosDemoSeeder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PosDemoController extends Controller
{
    public const PAYMENT_METHODS = [
        'Efectivo USD',
        'Pago Móvil Bs',
        'Punto de Venta Bs',
        'Zelle',
        'Transferencia Bs',
    ];

    public function __construct(private readonly BcvRateService $bcvRateService)
    {
    }

    public function index(Request $request): View
    {
        $brand = BrandSetting::current();
        $products = PosProduct::query()->orderBy('name')->get();
        $sales = PosSale::query()->latest()->limit(20)->get();

        $bcvInfo = $this->bcvRateService->getOfficialRate();
        $exchangeRate = (float) ($bcvInfo['rate'] ?? BcvRateService::FALLBACK_RATE);
        $totalSalesUsd = (float) PosSale::query()->sum('total_usd');
        $totalSalesBs = (float) PosSale::query()->sum('total_bs');
        $salesCount = PosSale::query()->count();
        $lowStockCount = $products->filter(fn (PosProduct $p) => $p->is_low_stock)->count();
        $inventoryValueUsd = $products->sum(fn (PosProduct $p) => $p->price_usd * $p->stock);

        $cashCloseByMethod = PosSale::query()
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_usd) as sum_usd'), DB::raw('SUM(total_bs) as sum_bs'))
            ->groupBy('payment_method')
            ->get();

        $unreadMessagesCount = auth()->check()
            ? ContactMessage::query()->where('status', 'nuevo')->count()
            : 0;

        return view('demos.pos', compact(
            'brand',
            'products',
            'sales',
            'exchangeRate',
            'bcvInfo',
            'totalSalesUsd',
            'totalSalesBs',
            'salesCount',
            'lowStockCount',
            'inventoryValueUsd',
            'cashCloseByMethod',
            'unreadMessagesCount'
        ));
    }

    public function bcvRateApi(Request $request): JsonResponse
    {
        $force = $request->boolean('refresh');
        $bcvInfo = $this->bcvRateService->getOfficialRate($force);

        return response()->json([
            'status' => 'ok',
            'data' => $bcvInfo,
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['nullable', 'string', 'max:40', 'unique:pos_products,sku'],
            'name' => ['required', 'string', 'min:2', 'max:140'],
            'category' => ['required', 'string', 'max:80'],
            'price_usd' => ['required', 'numeric', 'min:0.01', 'max:99999'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'min_stock' => ['required', 'integer', 'min:0', 'max:10000'],
        ], [
            'sku.unique' => 'Ya existe un producto con ese código SKU.',
            'name.required' => 'Ingresa el nombre del producto.',
            'price_usd.required' => 'Ingresa el precio en USD.',
            'price_usd.min' => 'El precio debe ser mayor a 0.',
        ]);

        $sku = trim((string) ($validated['sku'] ?? ''));
        if ($sku === '') {
            $sku = 'PRD-' . strtoupper(Str::random(5));
        }

        PosProduct::query()->create([
            'sku' => strtoupper($sku),
            'name' => trim($validated['name']),
            'category' => trim($validated['category']),
            'price_usd' => round((float) $validated['price_usd'], 2),
            'stock' => (int) $validated['stock'],
            'min_stock' => (int) $validated['min_stock'],
        ]);

        return redirect()
            ->route('demos.pos.index')
            ->withFragment('inventario')
            ->with('toast', 'Producto agregado al inventario.');
    }

    public function restockProduct(Request $request, PosProduct $posProduct): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        $posProduct->increment('stock', (int) $validated['quantity']);

        return redirect()
            ->route('demos.pos.index')
            ->withFragment('inventario')
            ->with('toast', "Se repusieron +{$validated['quantity']} unidades a {$posProduct->name}.");
    }

    public function destroyProduct(PosProduct $posProduct): RedirectResponse
    {
        $name = $posProduct->name;
        $posProduct->delete();

        return redirect()
            ->route('demos.pos.index')
            ->withFragment('inventario')
            ->with('toast', "Producto \"{$name}\" eliminado del inventario.");
    }

    public function storeSale(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:120'],
            'payment_method' => ['required', 'string', 'in:' . implode(',', self::PAYMENT_METHODS)],
            'exchange_rate' => ['required', 'numeric', 'min:1', 'max:100000'],
            'cart_json' => ['required', 'string'],
        ], [
            'payment_method.required' => 'Selecciona un método de pago.',
            'cart_json.required' => 'Agrega al menos un producto al carrito antes de facturar.',
        ]);

        $rawCart = json_decode($validated['cart_json'], true);
        if (! is_array($rawCart) || count($rawCart) === 0) {
            return back()->withErrors(['cart_json' => 'El carrito está vacío. Agrega al menos un producto.']);
        }

        $exchangeRate = round((float) $validated['exchange_rate'], 2);
        $request->session()->put('pos_exchange_rate', $exchangeRate);

        try {
            $sale = DB::transaction(function () use ($rawCart, $validated, $exchangeRate) {
                $items = [];
                $totalUsd = 0.0;

                foreach ($rawCart as $entry) {
                    $productId = (int) ($entry['id'] ?? 0);
                    $qty = (int) ($entry['qty'] ?? 0);
                    if ($productId <= 0 || $qty <= 0) {
                        continue;
                    }

                    $product = PosProduct::query()->lockForUpdate()->find($productId);
                    if (! $product) {
                        throw new \RuntimeException('Uno de los productos del carrito ya no existe.');
                    }

                    if ($product->stock < $qty) {
                        throw new \RuntimeException("Stock insuficiente para \"{$product->name}\" (disponible: {$product->stock}).");
                    }

                    $product->decrement('stock', $qty);

                    $subtotalUsd = round($product->price_usd * $qty, 2);
                    $totalUsd = round($totalUsd + $subtotalUsd, 2);

                    $items[] = [
                        'sku' => $product->sku,
                        'name' => $product->name,
                        'qty' => $qty,
                        'price_usd' => $product->price_usd,
                        'subtotal_usd' => $subtotalUsd,
                    ];
                }

                if (count($items) === 0) {
                    throw new \RuntimeException('Agrega al menos un producto válido al carrito.');
                }

                $nextNumber = (PosSale::query()->max('id') ?? 0) + 1;
                $invoiceNumber = sprintf('FAC-%s-%04d', date('Y'), $nextNumber);
                $totalBs = round($totalUsd * $exchangeRate, 2);

                return PosSale::query()->create([
                    'invoice_number' => $invoiceNumber,
                    'customer_name' => trim((string) ($validated['customer_name'] ?? '')) ?: 'Cliente Mostrador',
                    'payment_method' => $validated['payment_method'],
                    'exchange_rate' => $exchangeRate,
                    'total_usd' => $totalUsd,
                    'total_bs' => $totalBs,
                    'items' => $items,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['cart_json' => $e->getMessage()]);
        }

        return redirect()
            ->route('demos.pos.index')
            ->with('toast', "Venta {$sale->invoice_number} registrada correctamente (\${$sale->total_usd}).")
            ->with('last_sale_id', $sale->id);
    }

    public function resetDemo(Request $request): RedirectResponse
    {
        PosSale::query()->delete();
        PosProduct::query()->delete();
        $request->session()->put('pos_exchange_rate', 62.50);

        (new PosDemoSeeder())->run();

        return redirect()
            ->route('demos.pos.index')
            ->with('toast', 'Datos de BitacoraPOS restaurados.');
    }

    public function exportSalesCsv()
    {
        $sales = PosSale::query()->latest()->get();

        $safeCsvCell = static function (mixed $value): string {
            $str = (string) $value;
            if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                return "'" . $str;
            }

            return $str;
        };

        return response()->streamDownload(function () use ($sales, $safeCsvCell) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Factura', 'Fecha', 'Cliente', 'Metodo de Pago', 'Tasa BCV', 'Total USD', 'Total Bs']);
            foreach ($sales as $sale) {
                fputcsv($out, [
                    $safeCsvCell($sale->invoice_number),
                    $safeCsvCell($sale->created_at?->format('Y-m-d H:i')),
                    $safeCsvCell($sale->customer_name),
                    $safeCsvCell($sale->payment_method),
                    number_format($sale->exchange_rate, 2, '.', ''),
                    number_format($sale->total_usd, 2, '.', ''),
                    number_format($sale->total_bs, 2, '.', ''),
                ]);
            }
            fclose($out);
        }, 'bitacorapos-ventas-' . date('Ymd') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
