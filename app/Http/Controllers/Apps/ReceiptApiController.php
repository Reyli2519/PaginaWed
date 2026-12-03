<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\BrandSetting;
use App\Models\ContactMessage;
use App\Models\DigitalReceipt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReceiptApiController extends Controller
{
    public function index(): View
    {
        $brand = BrandSetting::current();
        $receipts = DigitalReceipt::query()->latest()->limit(25)->get();

        $stats = [
            'count' => DigitalReceipt::query()->count(),
            'total_usd' => (float) DigitalReceipt::query()->where('currency', 'USD')->sum('total'),
            'total_ves' => (float) DigitalReceipt::query()->where('currency', 'VES')->sum('total'),
            'notified' => DigitalReceipt::query()->where('notification_status', 'enviado')->count(),
        ];

        $unreadMessagesCount = auth()->check()
            ? ContactMessage::query()->where('status', 'nuevo')->count()
            : 0;

        return view('apps.receipts', compact('brand', 'receipts', 'stats', 'unreadMessagesCount'));
    }

    public function storeWeb(Request $request): RedirectResponse
    {
        $receipt = $this->createReceiptFromRequest($request);

        return redirect()
            ->route('apps.receipts.index')
            ->withFragment('historial-comprobantes')
            ->with('toast', "Comprobante {$receipt->receipt_number} emitido y registrado.");
    }

    public function apiIndex(): JsonResponse
    {
        $receipts = DigitalReceipt::query()->latest()->limit(50)->get();

        return response()->json([
            'status' => 'ok',
            'service' => 'NotifyDocs API v1',
            'count' => $receipts->count(),
            'data' => $receipts->map(fn (DigitalReceipt $r) => $this->formatReceiptJson($r)),
        ]);
    }

    public function apiShow(string $receiptNumber): JsonResponse
    {
        $receipt = DigitalReceipt::query()->where('receipt_number', $receiptNumber)->first();
        if (! $receipt) {
            return response()->json([
                'status' => 'error',
                'message' => "No se encontró el comprobante {$receiptNumber}.",
            ], 404);
        }

        return response()->json([
            'status' => 'ok',
            'data' => $this->formatReceiptJson($receipt),
        ]);
    }

    public function apiStore(Request $request): JsonResponse
    {
        $receipt = $this->createReceiptFromRequest($request);

        return response()->json([
            'status' => 'created',
            'message' => 'Comprobante digital emitido y notificación despachada.',
            'data' => $this->formatReceiptJson($receipt),
        ], 201);
    }

    public function destroy(DigitalReceipt $digitalReceipt): RedirectResponse
    {
        $num = $digitalReceipt->receipt_number;
        $digitalReceipt->delete();

        return redirect()
            ->route('apps.receipts.index')
            ->withFragment('historial-comprobantes')
            ->with('toast', "Comprobante {$num} eliminado.");
    }

    private function createReceiptFromRequest(Request $request): DigitalReceipt
    {
        $validated = $request->validate([
            'issuer_name' => ['nullable', 'string', 'max:120'],
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:40'],
            'currency' => ['required', 'in:USD,VES'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:50'],
            'notification_channel' => ['required', 'in:email,whatsapp,both'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.description' => ['required', 'string', 'min:2', 'max:200'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:1000'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0.01', 'max:999999'],
        ], [
            'customer_name.required' => 'Indica el nombre o razón social del cliente.',
            'customer_email.email' => 'Ingresa un correo válido para el comprobante.',
            'items.required' => 'Agrega al menos un concepto al comprobante.',
        ]);

        $normalizedItems = [];
        $subtotal = 0.0;

        foreach ($validated['items'] as $item) {
            $qty = (int) $item['qty'];
            $unit = round((float) $item['unit_price'], 2);
            $lineTotal = round($qty * $unit, 2);
            $subtotal = round($subtotal + $lineTotal, 2);

            $normalizedItems[] = [
                'description' => trim($item['description']),
                'qty' => $qty,
                'unit_price' => $unit,
                'line_total' => $lineTotal,
            ];
        }

        $taxRate = round((float) $validated['tax_rate'], 2);
        $taxAmount = round($subtotal * ($taxRate / 100), 2);
        $total = round($subtotal + $taxAmount, 2);

        $nextNumber = (DigitalReceipt::query()->max('id') ?? 0) + 1;
        $receiptNumber = sprintf('REC-%s-%04d', date('Y'), $nextNumber);
        $issuer = trim((string) ($validated['issuer_name'] ?? '')) ?: BrandSetting::current()->brand_name;

        $webhookPayload = [
            'event' => 'receipt.issued',
            'timestamp' => now()->toIso8601String(),
            'receipt_number' => $receiptNumber,
            'issuer' => $issuer,
            'customer' => [
                'name' => trim($validated['customer_name']),
                'email' => mb_strtolower(trim($validated['customer_email'])),
                'phone' => ! empty($validated['customer_phone']) ? trim((string) $validated['customer_phone']) : null,
            ],
            'currency' => $validated['currency'],
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'channel' => $validated['notification_channel'],
        ];

        return DigitalReceipt::query()->create([
            'receipt_number' => $receiptNumber,
            'issuer_name' => $issuer,
            'customer_name' => trim($validated['customer_name']),
            'customer_email' => mb_strtolower(trim($validated['customer_email'])),
            'customer_phone' => ! empty($validated['customer_phone']) ? trim((string) $validated['customer_phone']) : null,
            'currency' => $validated['currency'],
            'subtotal' => $subtotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'items' => $normalizedItems,
            'notification_channel' => $validated['notification_channel'],
            'notification_status' => 'enviado',
            'webhook_payload' => $webhookPayload,
        ]);
    }

    private function formatReceiptJson(DigitalReceipt $receipt): array
    {
        return [
            'receipt_number' => $receipt->receipt_number,
            'issuer_name' => $receipt->issuer_name,
            'customer_name' => $receipt->customer_name,
            'customer_email' => $receipt->customer_email,
            'customer_phone' => $receipt->customer_phone,
            'currency' => $receipt->currency,
            'subtotal' => $receipt->subtotal,
            'tax_rate' => $receipt->tax_rate,
            'tax_amount' => $receipt->tax_amount,
            'total' => $receipt->total,
            'items' => $receipt->items,
            'notification_channel' => $receipt->notification_channel,
            'notification_status' => $receipt->notification_status,
            'issued_at' => $receipt->created_at?->toIso8601String(),
        ];
    }
}
