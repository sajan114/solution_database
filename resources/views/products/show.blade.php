@extends('layouts.app')

@section('title', $product->name)

@section('content')

<a class="back" href="/products">&larr; Back to products</a>

<h1>{{ $product->name }}</h1>
<p>Vendor: {{ $product->vendor }}</p>
<p>{{ $product->description }}</p>

<h2>Solutions</h2>
<ul>
    @foreach ($product->solutions as $solution)
        <li><a href="/solutions/{{ $solution->id }}">{{ $solution->name }}</a></li>
    @endforeach
</ul>

<h2>Tags</h2>
<p>{{ $product->tags->pluck('name')->join(', ') }}</p>

<p><a href="/products/{{ $product->id }}/edit">Edit</a></p>

@endsection