<a href="/">Problems</a> | <a href="/solutions">Solutions</a> | <a href="/tags">Tags</a>
<h1>Products and services</h1>

@if (session('message'))
    <p><strong>{{ session('message') }}</strong></p>
@endif

<p><a href="/products/create">Add new product</a></p>

<ul>
    @foreach ($products as $product)
        <li>
            <a href="/products/{{ $product->id }}">{{ $product->name }}</a>
            ({{ $product->vendor }})
            - Tags: {{ $product->tags->pluck('name')->join(', ') }}
            - <a href="/products/{{ $product->id }}/edit">Edit</a>
        </li>
    @endforeach
</ul>