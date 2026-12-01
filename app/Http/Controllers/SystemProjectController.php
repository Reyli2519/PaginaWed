<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSystemProjectRequest;
use App\Models\SystemProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SystemProjectController extends Controller
{
    public function store(StoreSystemProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $tags = collect(explode(',', (string) ($validated['tags'] ?? '')))
            ->map(fn (string $tag) => trim($tag))
            ->filter()
            ->values()
            ->all();

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug ?: 'sistema';
        $counter = 1;
        while (SystemProject::query()->where('slug', $slug)->exists()) {
            $slug = ($baseSlug ?: 'sistema') . '-' . $counter++;
        }

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('systems', 'public');
        }

        SystemProject::query()->create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'status' => $validated['status'],
            'description' => $validated['description'],
            'tags' => count($tags) > 0 ? $tags : ['Software'],
            'demo_url' => $validated['demo_url'] ?? null,
            'repository_url' => $validated['repository_url'] ?? null,
            'cover_image' => $coverPath,
            'is_published' => true,
        ]);

        return redirect()
            ->route('portfolio.index')
            ->withFragment('sistemas')
            ->with('toast', 'Sistema publicado y guardado en la base de datos.');
    }

    public function destroy(SystemProject $systemProject): RedirectResponse
    {
        if ($systemProject->cover_image && ! str_starts_with($systemProject->cover_image, 'http')) {
            Storage::disk('public')->delete($systemProject->cover_image);
        }

        $systemProject->delete();

        return redirect()
            ->route('portfolio.index')
            ->withFragment('sistemas')
            ->with('toast', 'Sistema eliminado del portafolio.');
    }
}
