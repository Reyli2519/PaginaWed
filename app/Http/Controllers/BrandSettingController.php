<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateBrandSettingRequest;
use App\Models\BrandSetting;
use Illuminate\Http\RedirectResponse;

class BrandSettingController extends Controller
{
    public function update(UpdateBrandSettingRequest $request): RedirectResponse
    {
        $brand = BrandSetting::current();
        $validated = $request->validated();

        $brand->update([
            'brand_name' => $validated['brand_name'],
            'location_badge' => $validated['location_badge'],
            'hero_title' => $validated['hero_title'] ?? $brand->hero_title,
            'hero_subtitle' => $validated['hero_subtitle'] ?? $brand->hero_subtitle,
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'github_url' => $validated['github_url'],
            'footer_note' => $validated['footer_note'] ?? $brand->footer_note,
        ]);

        return redirect()
            ->route('portfolio.index')
            ->with('toast', 'Datos de marca actualizados en la base de datos.');
    }
}
