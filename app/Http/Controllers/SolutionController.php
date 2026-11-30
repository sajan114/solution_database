<?php

namespace App\Http\Controllers;

use App\Models\Problem;
use App\Models\Product;
use App\Models\Solution;
use App\Models\Tag;
use Illuminate\Http\Request;
use App\Models\Kpi;

class SolutionController extends Controller
{
    public function index()
    {
        return view('solutions.index', [
            'solutions' => Solution::withCount(['problems', 'products'])->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('solutions.create', [
            'problems' => Problem::orderBy('name')->get(),
            'kpis' => Kpi::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'problems' => 'nullable|array',
            'problems.*' => 'exists:problems,id',
            'kpi_id' => 'nullable|exists:kpis,id',
        ]);

        $solution = Solution::create([
        'name' => $data['name'],
        'description' => $data['description'] ?? null,
        'kpi_id' => $data['kpi_id'] ?? null,
        ]);

        $solution->problems()->sync($data['problems'] ?? []);

        return redirect('/solutions')->with('message', 'Solution created.');
    }

    // Teammate's version, unchanged except that 'tags' is now passed to the view
    public function show(Request $request, Solution $solution)
    {
        $selectedTags = array_map('intval', (array) $request->query('tags', []));

        $products = Product::query()
            ->whereHas('solutions', fn ($q) => $q->whereKey($solution->id))
            ->withAllTags($selectedTags)
            ->with('tags')
            ->orderBy('name')
            ->get();

        // Tags offered as filters: those used by any product of this solution.
        $tags = Tag::query()
            ->whereHas('products.solutions', fn ($q) => $q->whereKey($solution->id))
            ->orderBy('name')
            ->get();

        return view('solution', [
            'solution' => $solution,
            'products' => $products,
            'tags' => $tags,
            'selectedTags' => $selectedTags,
        ]);
    }

    public function edit(Solution $solution)
    {
        return view('solutions.edit', [
            'solution' => $solution,
            'problems' => Problem::orderBy('name')->get(),
            'kpis' => Kpi::orderBy('name')->get(),
            'selected' => $solution->problems->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Solution $solution)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'problems' => 'nullable|array',
            'problems.*' => 'exists:problems,id',
            'kpi_id' => 'nullable|exists:kpis,id',
        ]);

        $solution->update([
        'name' => $data['name'],
        'description' => $data['description'] ?? null,
        'kpi_id' => $data['kpi_id'] ?? null,
        ]);
        
        $solution->problems()->sync($data['problems'] ?? []);

        return redirect('/solutions/' . $solution->id)->with('message', 'Solution updated.');
    }

    public function destroy(Solution $solution)
    {
        $solution->delete();

        return redirect('/solutions')->with('message', 'Solution deleted.');
    }
}