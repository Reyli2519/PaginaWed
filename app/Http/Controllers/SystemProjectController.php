<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSystemProjectRequest;
use App\Http\Requests\UpdateSystemProjectRequest;
use App\Models\SystemProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SystemProjectController extends Controller
{
    public function store(StoreSystemProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $tags = $this->parseTags($validated['tags'] ?? '');
        $slug = $this->generateUniqueSlug($validated['title']);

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

    public function update(UpdateSystemProjectRequest $request, SystemProject $systemProject): RedirectResponse
    {
        $validated = $request->validated();

        $tags = $this->parseTags($validated['tags'] ?? '');
        $slug = $systemProject->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $systemProject->id)
            : $systemProject->slug;

        $coverPath = $systemProject->cover_image;

        if ($request->boolean('remove_cover') && ! $request->hasFile('cover_image')) {
            $this->deleteLocalCover($systemProject->cover_image);
            $coverPath = null;
        }

        if ($request->hasFile('cover_image')) {
            $this->deleteLocalCover($systemProject->cover_image);
            $coverPath = $request->file('cover_image')->store('systems', 'public');
        }

        $systemProject->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'status' => $validated['status'],
            'description' => $validated['description'],
            'tags' => count($tags) > 0 ? $tags : ['Software'],
            'demo_url' => $validated['demo_url'] ?? null,
            'repository_url' => $validated['repository_url'] ?? null,
            'cover_image' => $coverPath,
        ]);

        return redirect()
            ->route('portfolio.index')
            ->withFragment('sistemas')
            ->with('toast', 'Sistema actualizado correctamente.');
    }

    public function destroy(SystemProject $systemProject): RedirectResponse
    {
        $this->deleteLocalCover($systemProject->cover_image);
        $systemProject->delete();

        return redirect()
            ->route('portfolio.index')
            ->withFragment('sistemas')
            ->with('toast', 'Sistema eliminado del portafolio.');
    }

    private function parseTags(string $rawTags): array
    {
        return collect(explode(',', $rawTags))
            ->map(fn (string $tag) => trim($tag))
            ->filter()
            ->values()
            ->all();
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'sistema';
        $slug = $baseSlug;
        $counter = 1;

        while (
            SystemProject::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    private function deleteLocalCover(?string $coverImage): void
    {
        if ($coverImage && ! str_starts_with($coverImage, 'http')) {
            Storage::disk('public')->delete($coverImage);
        }
    }
}
