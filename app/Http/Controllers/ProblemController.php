<?php

namespace App\Http\Controllers;

use App\Models\Problem;
use Illuminate\Http\Request;
use App\Models\Solution;

class ProblemController extends Controller
{
    // READ: list all problems
    public function index()
    {
        return view('problems.index', [
            'problems' => Problem::withCount('solutions')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('problems.create', [
            'solutions' => Solution::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'solutions' => 'nullable|array',
            'solutions.*' => 'exists:solutions,id',
        ]);

        $problem = Problem::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
        $problem->solutions()->sync($data['solutions'] ?? []);

        return redirect('/')->with('message', 'Problem created.');
    }

    public function edit(Problem $problem)
    {
        return view('problems.edit', [
            'problem' => $problem,
            'solutions' => Solution::orderBy('name')->get(),
            'selected' => $problem->solutions->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Problem $problem)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'solutions' => 'nullable|array',
            'solutions.*' => 'exists:solutions,id',
        ]);

        $problem->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
        $problem->solutions()->sync($data['solutions'] ?? []);

        return redirect('/problems/' . $problem->id)->with('message', 'Problem updated.');
    }

    // READ: show one problem with its solutions
    public function show(Problem $problem)
    {
        return view('problems.show', ['problem' => $problem]);
    }

    // DELETE
    public function destroy(Problem $problem)
    {
        $problem->delete();

        return redirect('/')->with('message', 'Problem deleted.');
    }
}