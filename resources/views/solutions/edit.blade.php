<a href="/solutions/{{ $solution->id }}">Back</a>
<h1>Edit solution</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/solutions/{{ $solution->id }}">
    @csrf
    @method('PUT')
    <p>
        <label>Name<br>
        <input type="text" name="name" value="{{ old('name', $solution->name) }}"></label>
    </p>
    <p>
        <label>Description<br>
        <textarea name="description">{{ old('description', $solution->description) }}</textarea></label>
    </p>

    <p>
    <label>KPI (how success is measured)<br>
    <select name="kpi_id">
        <option value="">-- none --</option>
        @foreach ($kpis as $kpi)
            <option value="{{ $kpi->id }}" {{ old('kpi_id', $solution->kpi_id) == $kpi->id ? 'selected' : '' }}>
                {{ $kpi->name }}
            </option>
        @endforeach
    </select></label>
    </p>

    <p>Which problems does this solution help with?</p>
    @foreach ($problems as $problem)
        <label>
            <input type="checkbox" name="problems[]" value="{{ $problem->id }}"
                {{ in_array($problem->id, old('problems', $selected)) ? 'checked' : '' }}>
            {{ $problem->name }}
        </label><br>
    @endforeach

    <p><button type="submit">Update</button></p>
</form>

<form method="POST" action="/solutions/{{ $solution->id }}"
      onsubmit="return confirm('Delete this solution?');">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>