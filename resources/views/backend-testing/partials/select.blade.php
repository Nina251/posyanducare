{{-- options: array value => label --}}
<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <select class="form-select" id="{{ $name }}" name="{{ $name }}">
        @isset($placeholder)<option value="">{{ $placeholder }}</option>@endisset
        @foreach ($options as $optValue => $optLabel)
            <option value="{{ $optValue }}" @selected((string) old($name, $value ?? '') === (string) $optValue)>{{ $optLabel }}</option>
        @endforeach
    </select>
</div>
