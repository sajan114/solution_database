@extends('layouts.app')

@section('title', $problem->name)

@section('content')
<a class="back" href="/">&larr; Back to problems</a>

<div class="page-head">
    <h1>{{ $problem->name }}</h1>
    <span class="actions">
        <a href="/problems/{{ $problem->id }}/edit">Edit</a>
        <form method="POST" action="/problems/{{ $problem->id }}"
              onsubmit="return confirm('Delete this problem?');">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </span>
</div>

<div class="description">
    @if ($problem->description)
        {{ $problem->description }}
    @else
        <span class="muted">No description yet.</span>
    @endif
</div>

<h2>Possible solutions</h2>

@if ($problem->solutions->isEmpty())
    <p class="muted">No solutions are linked to this problem yet.</p>
@else
    <ul>
        @foreach ($problem->solutions as $solution)
            <li class="row">
                <a class="title" href="/solutions/{{ $solution->id }}">{{ $solution->name }}</a>
                <span class="actions">
                    <a href="/solutions/{{ $solution->id }}">View products</a>
                </span>
            </li>
        @endforeach
    </ul>
@endif
@endsection