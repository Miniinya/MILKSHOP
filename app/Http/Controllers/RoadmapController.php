<?php

namespace App\Http\Controllers;

use App\Models\NutritionRoadmap;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoadmapController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only('toggleFavorite');
    }

    public function index(Request $request): View
    {
        $roadmaps = NutritionRoadmap::query()
            ->where('is_active', true)
            ->withCount('steps')
            ->latest()
            ->paginate(10);

        $favoriteIds = [];
        if (auth()->check()) {
            $favoriteIds = auth()->user()->favoriteRoadmaps()->pluck('nutrition_roadmaps.id')->all();
        }

        return view('shop.roadmaps.index', [
            'roadmaps' => $roadmaps,
            'favoriteIds' => $favoriteIds,
        ]);
    }

    public function show(NutritionRoadmap $roadmap): View
    {
        abort_unless($roadmap->is_active, 404);

        $roadmap->load(['steps.product']);

        $isFavorite = auth()->check()
            ? auth()->user()->favoriteRoadmaps()->where('nutrition_roadmap_id', $roadmap->id)->exists()
            : false;

        return view('shop.roadmaps.show', [
            'roadmap' => $roadmap,
            'isFavorite' => $isFavorite,
        ]);
    }

    public function toggleFavorite(NutritionRoadmap $roadmap): RedirectResponse
    {
        $user = auth()->user();

        $exists = $user->favoriteRoadmaps()
            ->where('nutrition_roadmap_id', $roadmap->id)
            ->exists();

        if ($exists) {
            $user->favoriteRoadmaps()->detach($roadmap->id);
            return back()->with('success', 'Da bo luu lo trinh.');
        }

        $user->favoriteRoadmaps()->attach($roadmap->id);
        return back()->with('success', 'Da luu lo trinh yeu thich.');
    }
}
