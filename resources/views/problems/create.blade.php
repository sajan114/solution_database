@extends('layouts.app')

@section('title', 'Add problem')

@section('content')

<a class="back" href="/">&larr; Back to problems</a>
<h1>Add problem</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/problems">
    @csrf
    <p>
        <label>Name<br>
        <input type="text" name="name" value="{{ old('name') }}"></label>
    </p>
    <p>
        <label>Description<br>
        <textarea name="description">{{ old('description') }}</textarea></label>
    </p>

    <p>Which solutions can help with this problem?</p>
    @foreach ($solutions as $solution)
        <label>
            <input type="checkbox" name="solutions[]" value="{{ $solution->id }}"
                {{ in_array($solution->id, old('solutions', [])) ? 'checked' : '' }}>
            {{ $solution->name }}
        </label><br>
    @endforeach

    <p><button type="submit">Save</button></p>
</form>

@endsection