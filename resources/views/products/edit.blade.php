@extends('layouts.app')

@section('title', 'Edit product')

@section('content')


<a class="back" href="/products/{{ $product->id }}">&larr; Back</a>
<h1>Edit product</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/products/{{ $product->id }}">
    @csrf
    @method('PUT')
    <p>
        <label>Name<br>
        <input type="text" name="name" value="{{ old('name', $product->name) }}"></label>
    </p>
    <p>
        <label>Vendor<br>
        <input type="text" name="vendor" value="{{ old('vendor', $product->vendor) }}"></label>
    </p>
    <p>
        <label>Description<br>
        <textarea name="description">{{ old('description', $product->description) }}</textarea></label>
    </p>

    <p>Which solutions is this product part of?</p>
    @foreach ($solutions as $solution)
        <label>
            <input type="checkbox" name="solutions[]" value="{{ $solution->id }}"
                {{ in_array($solution->id, old('solutions', $selectedSolutions)) ? 'checked' : '' }}>
            {{ $solution->name }}
        </label><br>
    @endforeach

    <p>Tags:</p>
    @foreach ($tags as $tag)
        <label>
            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                {{ in_array($tag->id, old('tags', $selectedTags)) ? 'checked' : '' }}>
            {{ $tag->name }}
        </label><br>
    @endforeach

    <p><button type="submit">Update</button></p>
</form>

<form method="POST" action="/products/{{ $product->id }}"
      onsubmit="return confirm('Delete this product?');">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>

@endsection