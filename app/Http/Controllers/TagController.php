<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        return view('tags.index', ['tags' => Tag::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('tags.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255|unique:tags,name',
        ]);

        Tag::create($data);

        return redirect('/tags')->with('message', 'Tag created.');
    }

    public function show(Tag $tag)
    {
        return redirect('/tags');
    }

    public function edit(Tag $tag)
    {
        return view('tags.edit', ['tag' => $tag]);
    }

    public function update(Request $request, Tag $tag)
    {
        $data = $request->validate([
            'name' => 'required|max:255|unique:tags,name,' . $tag->id,
        ]);

        $tag->update($data);

        return redirect('/tags')->with('message', 'Tag updated.');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect('/tags')->with('message', 'Tag deleted.');
    }
}