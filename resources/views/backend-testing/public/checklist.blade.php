@extends('backend-testing.layout')
@section('title', 'Checklist')
@section('content')
<h1 class="h3">Checklist persiapan kunjungan</h1>
<p class="text-muted">Centang barang yang sudah siap. Tersimpan di peramban ini saja (localStorage), tanpa login, dan bukan rekam medis.</p>
<p><strong><span id="checked-count">0</span>/<span id="total-count">{{ collect($groups)->sum(fn ($g) => count($g['items'])) }}</span></strong> barang sudah disiapkan <button type="button" class="btn btn-sm btn-outline-secondary" id="reset-checklist">Reset</button></p>
@foreach ($groups as $i => $group)
    <section class="mb-3">
        <h2 class="h5">{{ $i + 1 }}. {{ $group['title'] }}</h2>
        <p class="small text-muted">{{ $group['description'] }}</p>
        @foreach ($group['items'] as $item)
            <div class="form-check">
                <input class="form-check-input checklist-item" type="checkbox" id="item-{{ $item['key'] }}" data-key="{{ $item['key'] }}">
                <label class="form-check-label" for="item-{{ $item['key'] }}">{{ $item['label'] }} @if ($item['hint'])<span class="small text-muted">— {{ $item['hint'] }}</span>@endif</label>
            </div>
        @endforeach
    </section>
@endforeach
@endsection
@push('scripts')
<script>
(() => {
    const KEY = 'posyanducare.checklist';
    const boxes = [...document.querySelectorAll('.checklist-item')];
    let state = {};
    try { state = JSON.parse(localStorage.getItem(KEY) || '{}') || {}; } catch (e) { state = {}; }
    const render = () => {
        boxes.forEach(b => b.checked = !!state[b.dataset.key]);
        document.getElementById('checked-count').textContent = boxes.filter(b => b.checked).length;
    };
    boxes.forEach(b => b.addEventListener('change', () => { state[b.dataset.key] = b.checked; localStorage.setItem(KEY, JSON.stringify(state)); render(); }));
    document.getElementById('reset-checklist').addEventListener('click', () => { state = {}; localStorage.removeItem(KEY); render(); });
    render();
})();
</script>
@endpush
