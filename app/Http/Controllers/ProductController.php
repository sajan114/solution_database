<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Solution;
use App\Models\Tag;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|max:255',
            'vendor' => 'nullable|max:255',
            'description' => 'nullable',
            'solutions' => 'nullable|array',
            'solutions.*' => 'exists:solutions,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ];
    }

    public function index()
    {
        return view('products.index', [
            'products' => Product::with('tags')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('products.create', [
            'solutions' => Solution::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $product = Product::create([
            'name' => $data['name'],
            'vendor' => $data['vendor'] ?? null,
            'description' => $data['description'] ?? null,
        ]);
        $product->solutions()->sync($data['solutions'] ?? []);
        $product->tags()->sync($data['tags'] ?? []);

        return redirect('/products')->with('message', 'Product created.');
    }

    public function show(Product $product)
    {
        return view('products.show', ['product' => $product->load('solutions', 'tags')]);
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
            'solutions' => Solution::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
            'selectedSolutions' => $product->solutions->pluck('id')->all(),
            'selectedTags' => $product->tags->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules());

        $product->update([
            'name' => $data['name'],
            'vendor' => $data['vendor'] ?? null,
            'description' => $data['description'] ?? null,
        ]);
        $product->solutions()->sync($data['solutions'] ?? []);
        $product->tags()->sync($data['tags'] ?? []);

        return redirect('/products/' . $product->id)->with('message', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect('/products')->with('message', 'Product deleted.');
    }
}