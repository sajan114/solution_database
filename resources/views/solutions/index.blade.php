<a href="/">Problems</a>
<h1>Solutions</h1>

@if (session('message'))
    <p><strong>{{ session('message') }}</strong></p>
@endif

<p><a href="/solutions/create">Add new solution</a></p>

<ul>
    @foreach ($solutions as $solution)
        <li>
            <a href="/solutions/{{ $solution->id }}">{{ $solution->name }}</a>
            - <a href="/solutions/{{ $solution->id }}/edit">Edit</a>
        </li>
    @endforeach
</ul>