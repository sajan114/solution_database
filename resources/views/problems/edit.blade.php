@extends('layouts.app')

@section('title', 'Edit problem')

@section('content')

<a class="back" href="/problems/{{ $problem->id }}">&larr; Back</a>
<h1>Edit problem</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/problems/{{ $problem->id }}">
    @csrf
    @method('PUT')
    <p>
        <label>Name<br>
        <input type="text" name="name" value="{{ old('name', $problem->name) }}"></label>
    </p>
    <p>
        <label>Description<br>
        <textarea name="description">{{ old('description', $problem->description) }}</textarea></label>
    </p>

    <p>Which solutions can help with this problem?</p>
    @foreach ($solutions as $solution)
        <label>
            <input type="checkbox" name="solutions[]" value="{{ $solution->id }}"
                {{ in_array($solution->id, old('solutions', $selected)) ? 'checked' : '' }}>
            {{ $solution->name }}
        </label><br>
    @endforeach

    <p><button type="submit">Update</button></p>
</form>

@endsection