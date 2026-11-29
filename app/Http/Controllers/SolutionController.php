<?php

namespace App\Http\Controllers;

use App\Models\Problem;
use App\Models\Product;
use App\Models\Solution;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SolutionController extends Controller
{
    // List all solutions, or only those matching ?q=
    public function index(Request $request)
    {
        [$q, $errors] = $this->searchTerm($request);

        $view = view('solutions.index', [
            'solutions' => Solution::search($q)->withCount(['problems', 'products'])->orderBy('name')->get(),
            'q' => $q,
        ]);

        return $errors ? $view->withErrors($errors) : $view;
    }

    public function create()
    {
        return view('solutions.create', ['problems' => Problem::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'problems' => 'nullable|array',
            'problems.*' => 'exists:problems,id',
        ]);

        $solution = Solution::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
        $solution->problems()->sync($data['problems'] ?? []);

        return redirect('/solutions')->with('message', 'Solution created.');
    }
    public function show(Request $request, Solution $solution)
    {
        // The tag filter comes from the URL, so check it. A bad filter is ignored
        // (all products are shown) and the page explains what was wrong.
        $validator = Validator::make($request->query(), [
            'tags' => 'nullable|array|max:20',
            'tags.*' => 'integer|exists:tags,id',
        ], [
            'tags.array' => 'The tag filter is not valid.',
            'tags.max' => 'You can filter by at most :max tags.',
            'tags.*.integer' => 'Each selected tag must be a number.',
            'tags.*.exists' => 'One of the selected tags does not exist.',
        ]);

        $selectedTags = $validator->fails()
            ? []
            : array_map('intval', $validator->validated()['tags'] ?? []);

        // Products of this solution; each one carries pivot->is_partial.
        $products = $solution->products()
            ->withAllTags($selectedTags)
            ->with('tags')
            ->orderBy('name')
            ->get();

        // Tags offered as filters: those used by any product of this solution.
        $tags = Tag::query()
            ->whereHas('products.solutions', fn ($q) => $q->whereKey($solution->id))
            ->orderBy('name')
            ->get();

        $view = view('solution', [
            'solution' => $solution,
            'products' => $products,
            'tags' => $tags,
            'selectedTags' => $selectedTags,
        ]);

        return $validator->fails() ? $view->withErrors($validator) : $view;
    }

    // Flip a product between "solves it fully" and "solves it only in part" for this solution.
    public function togglePartial(Solution $solution, Product $product)
    {
        $link = $solution->products()->whereKey($product->id)->first();
        abort_if($link === null, 404);

        $makePartial = ! $link->pivot->is_partial;
        $solution->products()->updateExistingPivot($product->id, ['is_partial' => $makePartial]);

        $message = $makePartial
            ? $product->name . ' is now marked as a partial solution.'
            : $product->name . ' is now marked as a full solution.';

        return redirect()->back()->with('message', $message);
    }

    public function edit(Solution $solution)
    {
        return view('solutions.edit', [
            'solution' => $solution,
            'problems' => Problem::orderBy('name')->get(),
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
        ]);

        $solution->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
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