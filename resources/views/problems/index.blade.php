<h1>Problems</h1>

<a href="/products">Products</a>
<a href="/tags">Tags</a>
<a href="/solutions">Solutions</a>

@if (session('message'))
    <p><strong>{{ session('message') }}</strong></p>
@endif

<p><a href="/problems/create">Add new problem</a></p>

<ul>
    @foreach ($problems as $problem)
        <li>
            <a href="/problems/{{ $problem->id }}">{{ $problem->name }}</a>
            - <a href="/problems/{{ $problem->id }}/edit">Edit</a>
        </li>
    @endforeach
</ul>