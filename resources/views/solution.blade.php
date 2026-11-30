@extends('layouts.app')

@section('title', $solution->name)

@section('content')
<a class="back" href="/solutions">&larr; Back to solutions</a>

<div class="page-head">
    <h1>{{ $solution->name }}</h1>
    <span class="actions">
        <a href="/solutions/{{ $solution->id }}/edit">Edit</a>
        <form method="POST" action="/solutions/{{ $solution->id }}"
              onsubmit="return confirm('Delete this solution?');">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </span>
</div>

<p class="meta">
    <span class="muted">KPI:</span>
    @if ($solution->kpi)
        <span class="badge">{{ $solution->kpi->name }}</span>
    @else
        <span class="muted">not chosen yet</span>
    @endif
</p>

@if ($solution->description)
    <div class="description">{{ $solution->description }}</div>
@endif

@if ($solution->problems->isNotEmpty())
    <p class="meta">
        <span class="muted">Helps with:</span>
        @foreach ($solution->problems as $problem)
            <a class="badge" href="/problems/{{ $problem->id }}">{{ $problem->name }}</a>
        @endforeach
    </p>
@endif

<h2>Products and services</h2>

<form class="filter-box" method="GET" action="/solutions/{{ $solution->id }}" id="tag-filter">
    <div class="filter-head">
        <span>
            <strong>Filter by tags</strong>
            <span class="muted">(a product must have all selected)</span>
        </span>
        <a href="/solutions/{{ $solution->id }}" id="clear-filter">Clear</a>
    </div>
    <div class="tag-options">
        @forelse ($tags as $tag)
            <label class="tag-chip">
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                    @checked(in_array($tag->id, $selectedTags, true))>
                {{ $tag->name }}
            </label>
        @empty
            <em class="muted">No tags available.</em>
        @endforelse
    </div>
</form>

<p class="count" id="product-count">{{ $products->count() }} products</p>
<p class="muted" id="no-products" @if ($products->isNotEmpty()) hidden @endif>No products match the selected tags.</p>

<table class="product-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Provider</th>
                <th>Description</th>
                <th>Tags</th>
            </tr>
        </thead>
        <tbody id="product-list">
            @foreach ($products as $product)
                <tr data-tags="{{ $product->tags->pluck('id')->join(',') }}">
                    <td class="product-name">{{ $product->name }}</td>
                    <td>{{ $product->vendor ?: '-' }}</td>
                    <td class="muted">{{ \Illuminate\Support\Str::limit($product->description, 80) ?: '-' }}</td>
                    <td>
                        @forelse ($product->tags as $tag)
                            <span class="badge">{{ $tag->name }}</span>
                        @empty
                            <span class="muted">No tags</span>
                        @endforelse
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection