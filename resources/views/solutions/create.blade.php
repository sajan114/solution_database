@extends('layouts.app')

@section('title', 'Add Solution')

@section('content')

<a class="back" href="/solutions">&larr; Back to solutions</a>

<h1>Add solution</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/solutions">
    @csrf
    <p>
        <label>Name<br>
        <input type="text" name="name" value="{{ old('name') }}"></label>
    </p>
    <p>
        <label>Description<br>
        <textarea name="description">{{ old('description') }}</textarea></label>
    </p>

    <p>
    <label>KPI (how success is measured)<br>
    <select name="kpi_id">
        <option value="">-- none --</option>
        @foreach ($kpis as $kpi)
            <option value="{{ $kpi->id }}" {{ old('kpi_id') == $kpi->id ? 'selected' : '' }}>
                {{ $kpi->name }}
            </option>
        @endforeach
    </select></label>
    </p>

    <p>Which problems does this solution help with?</p>
    @foreach ($problems as $problem)
        <label>
            <input type="checkbox" name="problems[]" value="{{ $problem->id }}"
                {{ in_array($problem->id, old('problems', [])) ? 'checked' : '' }}>
            {{ $problem->name }}
        </label><br>
    @endforeach

    <p><button type="submit">Save</button></p>
</form>

@endsection