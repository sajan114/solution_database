@extends('layouts.app')

@section('title', 'Add tag')

@section('content')

<a class="back" href="/tags">&larr; Back to tags</a>
<h1>Add tag</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/tags">
    @csrf
    <p>
        <label>Name<br>
        <input type="text" name="name" value="{{ old('name') }}"></label>
    </p>
    <button type="submit">Save</button>
</form>

@endsection