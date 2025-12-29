<div>
    <label>{{ $label }}</label><br>
    <input
    type="text"
    name="{{ $name }}"
    value="{{ old($name, $value ?? '') }}"
    >

    @error($name)
        <div style="color: red;">{{ $message }}</div>
    @enderror
</div>
