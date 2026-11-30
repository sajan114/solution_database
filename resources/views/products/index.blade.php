@extends('layouts.app')

@section('title', 'Products')

@section('content')
<h1>Products and services</h1>

<p><a href="/products/create">Add new product</a></p>

<ul>
    @foreach ($products as $product)
        <li class="row">
            <span>
                <a class="title" href="/products/{{ $product->id }}">{{ $product->name }}</a>
                ({{ $product->vendor }})
                - Tags: {{ $product->tags->pluck('name')->join(', ') }}
            </span>
            <span class="actions">
                <a href="/products/{{ $product->id }}/edit">Edit</a>
                <form method="POST" action="/products/{{ $product->id }}"
                      onsubmit="return confirm('Delete this product?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </span>
        </li>
    @endforeach
</ul>
@endsection