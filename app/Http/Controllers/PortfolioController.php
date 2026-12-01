<?php

namespace App\Http\Controllers;

use App\Models\BrandSetting;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\SystemProject;
use Illuminate\View\View;

class PortfolioController extends Controller
{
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
        $unreadMessagesCount = auth()->check()
            ? ContactMessage::query()->where('status', 'nuevo')->count()
            : 0;

        return view('portfolio.index', compact(
            'brand',
            'categories',
            'systems',
            'services',
            'unreadMessagesCount'
        ));
    }
}
