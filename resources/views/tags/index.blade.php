@extends('layouts.app')

@section('title', 'Tags')

@section('content')

<p><a href="/tags/create">Add new tag</a></p>

<ul>
    @foreach ($tags as $tag)
        <li class="row">
            <span>{{ $tag->name }}</span>
            <span class="actions">
                <a href="/tags/{{ $tag->id }}/edit">Edit</a>
                <form method="POST" action="/tags/{{ $tag->id }}"
                      onsubmit="return confirm('Delete this tag?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </span>
        </li>
    @endforeach
</ul>

@endsection