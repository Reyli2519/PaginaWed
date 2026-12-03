<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BrandSetting;
use App\Models\ContactMessage;
use App\Models\PricingPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PricingPlanController extends Controller
{
    public function index(): View
    {
        $brand = BrandSetting::current();
        $plans = PricingPlan::query()->orderBy('sort_order')->orderBy('id')->get();
        $unreadMessagesCount = ContactMessage::query()->where('status', 'nuevo')->count();

        return view('admin.plans', compact('brand', 'plans', 'unreadMessagesCount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePlan($request);
        PricingPlan::query()->create($data);

        return redirect()
            ->route('admin.plans.index')
            ->with('toast', 'Nuevo plan creado y publicado correctamente.');
    }

    public function update(Request $request, PricingPlan $pricingPlan): RedirectResponse
    {
        $data = $this->validatePlan($request);
        $pricingPlan->update($data);

        return redirect()
            ->route('admin.plans.index')
            ->with('toast', "Plan \"{$pricingPlan->name}\" actualizado correctamente.");
    }

    public function destroy(PricingPlan $pricingPlan): RedirectResponse
    {
        $name = $pricingPlan->name;
        $pricingPlan->delete();

        return redirect()
            ->route('admin.plans.index')
            ->with('toast', "Plan \"{$name}\" eliminado.");
    }

    private function validatePlan(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'tag' => ['required', 'string', 'max:60'],
            'price_usd' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'price_label' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:500'],
            'features_text' => ['required', 'string', 'max:2000'],
            'cta_text' => ['required', 'string', 'max:80'],
            'wa_text' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [
            'name.required' => 'El nombre del plan es obligatorio.',
            'tag.required' => 'La etiqueta del plan es obligatoria.',
            'description.required' => 'Agrega una descripción breve del plan.',
            'features_text.required' => 'Agrega al menos un beneficio (uno por línea).',
            'cta_text.required' => 'Indica el texto del botón.',
        ]);

        $features = collect(preg_split('/\r\n|\r|\n/', $validated['features_text']) ?: [])
            ->map(fn (string $line) => trim(ltrim($line, "-•* \t")))
            ->filter()
            ->values()
            ->all();

        if (count($features) === 0) {
            $features = ['Diseño adaptable a teléfonos'];
        }

        return [
            'name' => trim($validated['name']),
            'tag' => trim($validated['tag']),
            'price_usd' => $request->filled('price_usd') ? round((float) $validated['price_usd'], 2) : null,
            'price_label' => trim((string) ($validated['price_label'] ?? '')) ?: 'A medida',
            'description' => trim($validated['description']),
            'features' => $features,
            'cta_text' => trim($validated['cta_text']),
            'wa_text' => ! empty($validated['wa_text']) ? trim((string) $validated['wa_text']) : null,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}
