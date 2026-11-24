@props(['name', 'label' => null, 'options' => [], 'value' => '', 'placeholder' => null])

<div class="form-group">
    @if ($label)
    <label for="{{ $name }}">{{ $label }}</label>
    @endif

    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>
        @if ($placeholder)
        <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $optionValue => $optionLabel)
        <option value="{{ $optionValue }}" @selected((string) old($name, $value)===(string) $optionValue)>
            {{ $optionLabel }}
        </option>
        @endforeach

        {{ $slot }}
    </select>

    @error($name)
    <p class="error">{{ $message }}</p>
    @enderror
</div>