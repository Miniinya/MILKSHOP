<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NutritionRoadmap;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NutritionRoadmapController extends Controller
{
    public function index(Request $request): View
    {
        $roadmaps = NutritionRoadmap::query()
            ->withCount('steps')
            ->when($request->filled('keyword'), function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->keyword . '%');
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.roadmaps.index', compact('roadmaps'));
    }

    public function create(): View
    {
        return view('admin.roadmaps.create', [
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'steps' => ['nullable', 'array'],
            'steps.*.title' => ['required_with:steps', 'string', 'max:255'],
            'steps.*.description' => ['nullable', 'string'],
            'steps.*.product_id' => ['nullable', 'integer', 'exists:products,id'],
        ]);

        $roadmap = NutritionRoadmap::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::random(5),
            'summary' => $data['summary'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        $this->syncSteps($roadmap, $data['steps'] ?? []);

        return redirect()->route('admin.roadmaps.index')->with('success', 'Da tao lo trinh dinh duong.');
    }

    public function edit(NutritionRoadmap $roadmap): View
    {
        $roadmap->load('steps');

        return view('admin.roadmaps.edit', [
            'roadmap' => $roadmap,
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, NutritionRoadmap $roadmap): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'steps' => ['nullable', 'array'],
            'steps.*.title' => ['required_with:steps', 'string', 'max:255'],
            'steps.*.description' => ['nullable', 'string'],
            'steps.*.product_id' => ['nullable', 'integer', 'exists:products,id'],
        ]);

        $roadmap->update([
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::random(5),
            'summary' => $data['summary'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        $this->syncSteps($roadmap, $data['steps'] ?? []);

        return redirect()->route('admin.roadmaps.index')->with('success', 'Da cap nhat lo trinh.');
    }

    public function destroy(NutritionRoadmap $roadmap): RedirectResponse
    {
        $roadmap->delete();
        return back()->with('success', 'Da xoa lo trinh.');
    }

    private function syncSteps(NutritionRoadmap $roadmap, array $steps): void
    {
        $roadmap->steps()->delete();

        collect($steps)
            ->values()
            ->each(function ($step, $index) use ($roadmap) {
                if (blank($step['title'] ?? null)) {
                    return;
                }

                $roadmap->steps()->create([
                    'step_order' => $index + 1,
                    'title' => $step['title'],
                    'description' => $step['description'] ?? null,
                    'product_id' => $step['product_id'] ?? null,
                ]);
            });
    }
}
