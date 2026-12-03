<?php

namespace App\Http\Controllers;

use App\Models\BrandSetting;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\PricingPlan;
use App\Models\Service;
use App\Models\SystemProject;
use App\Services\BcvRateService;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __construct(private readonly BcvRateService $bcvRateService)
    {
    }

    public function index(): View
    {
        $brand = BrandSetting::current();
        $categories = Category::query()->orderBy('sort_order')->get();
        $systems = SystemProject::query()
            ->with('category')
            ->where('is_published', true)
            ->latest()
            ->get();
        $services = Service::query()->orderBy('sort_order')->get();
        $plans = PricingPlan::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $bcvInfo = $this->bcvRateService->getOfficialRate();
        $exchangeRate = (float) ($bcvInfo['rate'] ?? BcvRateService::FALLBACK_RATE);
        $unreadMessagesCount = auth()->check()
            ? ContactMessage::query()->where('status', 'nuevo')->count()
            : 0;

        return view('portfolio.index', compact(
            'brand',
            'categories',
            'systems',
            'services',
            'plans',
            'bcvInfo',
            'exchangeRate',
            'unreadMessagesCount'
        ));
    }

    public function sitemap(): Response
    {
        $systems = SystemProject::query()
            ->where('is_published', true)
            ->latest('updated_at')
            ->get(['slug', 'updated_at']);

        $urls = [
            [
                'loc' => route('portfolio.index'),
                'lastmod' => optional($systems->first()?->updated_at ?? now())->toAtomString(),
                'priority' => '1.0',
            ],
        ];

        foreach ($systems as $system) {
            $urls[] = [
                'loc' => route('systems.show', $system->slug),
                'lastmod' => optional($system->updated_at)->toAtomString(),
                'priority' => '0.8',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($url['loc']) . "</loc>\n";
            if (! empty($url['lastmod'])) {
                $xml .= '    <lastmod>' . e($url['lastmod']) . "</lastmod>\n";
            }
            $xml .= '    <priority>' . e($url['priority']) . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
