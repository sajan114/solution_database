@extends('layouts.app')

@section('title', 'Add Product')

@section('content')

<a class="back" href="/products">&larr; Back to products</a>
<h1>Add product</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/products">
    @csrf
    <p>
        <label>Name<br>
        <input type="text" name="name" value="{{ old('name') }}"></label>
    </p>
    <p>
        <label>Vendor<br>
        <input type="text" name="vendor" value="{{ old('vendor') }}"></label>
    </p>
    <p>
        <label>Description<br>
        <textarea name="description">{{ old('description') }}</textarea></label>
    </p>

    <p>Which solutions is this product part of?</p>
    @foreach ($solutions as $solution)
        <label>
            <input type="checkbox" name="solutions[]" value="{{ $solution->id }}"
                {{ in_array($solution->id, old('solutions', [])) ? 'checked' : '' }}>
            {{ $solution->name }}
        </label><br>
    @endforeach

    <p>Tags:</p>
    @foreach ($tags as $tag)
        <label>
            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
            {{ $tag->name }}
        </label><br>
    @endforeach

    <p><button type="submit">Save</button></p>
</form>

@endsection