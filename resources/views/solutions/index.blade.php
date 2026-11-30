@extends('layouts.app')

@section('title', 'Solutions')

@section('content')
<div class="page-head">
    <h1>Solutions</h1>
    <a class="btn-add" href="/solutions/create">+ Add solution</a>
</div>

<p class="lead">Every solution in the database. Open one to see its products and services.</p>

@if ($solutions->isEmpty())
    <p class="muted">No solutions yet. Add the first one.</p>
@else
    <ul class="problem-list">
        @foreach ($solutions as $solution)
            <li>
                <a class="problem-card" href="/solutions/{{ $solution->id }}">
                    <span class="problem-text">
                        <span class="problem-name">{{ $solution->name }}</span>
                        @if ($solution->description)
                            <span class="muted">{{ \Illuminate\Support\Str::limit($solution->description, 90) }}</span>
                        @endif
                    </span>
                    <span class="problem-meta">
                        <span class="arrow">&rsaquo;</span>
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
@endif
@endsection