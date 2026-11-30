@extends('layouts.app')

@section('title', 'Problems')

@section('content')
<div class="page-head">
    <h1>Problems</h1>
    <a class="btn-add" href="/problems/create">+ Add problem</a>
</div>

<p class="lead">Pick the problem you found in the discussion to see solutions that could help.</p>

@if ($problems->isEmpty())
    <p class="muted">No problems yet. Add the first one.</p>
@else
    <ul class="problem-list">
        @foreach ($problems as $problem)
            <li>
                <a class="problem-card" href="/problems/{{ $problem->id }}">
                    <span class="problem-text">
                        <span class="problem-name">{{ $problem->name }}</span>
                        @if ($problem->description)
                            <span class="muted">{{ \Illuminate\Support\Str::limit($problem->description, 90) }}</span>
                        @endif
                    </span>
                    <span class="problem-meta">
                        <span class="badge">{{ $problem->solutions_count }} {{ \Illuminate\Support\Str::plural('solution', $problem->solutions_count) }}</span>
                        <span class="arrow">&rsaquo;</span>
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
@endif
@endsection