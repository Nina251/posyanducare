@props(['name', 'label', 'required' => false, 'optional' => false, 'help' => null, 'for' => null])
{{-- Pembungkus field form panel: label (wajib * / opsional), slot input, teks bantuan, pesan galat dari backend. --}}
@php $errorKey = str_replace(['[', ']'], ['.', ''], $name); @endphp
<div {{ $attributes->except('class') }} class="{{ $attributes->get('class') ?: 'mb-3' }}">
    <label class="form-label" for="{{ $for ?? $name }}">
        {{ $label }}@if ($required)<span class="text-danger" aria-hidden="true"> *</span>@endif
        @if ($optional)<span class="fw-normal text-body-secondary">(opsional)</span>@endif
    </label>
    {{ $slot }}
    @error($errorKey)
        <div class="invalid-feedback d-block" id="{{ $for ?? $name }}-error">{{ $message }}</div>
    @enderror
    @if ($help)
        <div class="form-text">{{ $help }}</div>
    @endif
</div>
