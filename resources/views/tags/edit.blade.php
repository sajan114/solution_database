<a href="/tags">Back to tags</a>
<h1>Edit tag</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/tags/{{ $tag->id }}">
    @csrf
    @method('PUT')
    <p>
        <label>Name<br>
        <input type="text" name="name" value="{{ old('name', $tag->name) }}"></label>
    </p>
    <button type="submit">Update</button>
</form>

<form method="POST" action="/tags/{{ $tag->id }}"
      onsubmit="return confirm('Delete this tag?');">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>