<a href="/">Problems</a> | <a href="/solutions">Solutions</a>
<h1>Tags</h1>

@if (session('message'))
    <p><strong>{{ session('message') }}</strong></p>
@endif

<p><a href="/tags/create">Add new tag</a></p>

<ul>
    @foreach ($tags as $tag)
        <li>
            {{ $tag->name }}
            - <a href="/tags/{{ $tag->id }}/edit">Edit</a>
        </li>
    @endforeach
</ul>