{{-- @include('backend-testing.partials.field', ['name' => 'x', 'label' => 'X', 'value' => .., 'type' => 'text']) --}}
<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    @if (($type ?? 'text') === 'textarea')
        <textarea class="form-control" id="{{ $name }}" name="{{ $name }}" rows="{{ $rows ?? 3 }}">{{ old($name, $value ?? '') }}</textarea>
    @else
        <input class="form-control" type="{{ $type ?? 'text' }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value ?? '') }}">
    @endif
</div>
