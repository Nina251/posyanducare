@props(['rows'])
{{-- Tabel informasi dua kolom (gaya "Informasi akun"). $rows = ['Label' => 'nilai', ...]; nilai selalu di-escape. --}}
<dl {{ $attributes->class(['pc-info']) }}>
    @foreach ($rows as $label => $value)
        <div>
            <dt>{{ $label }}</dt>
            <dd>{{ $value === null || $value === '' ? '—' : $value }}</dd>
        </div>
    @endforeach
    {{ $slot }}
</dl>
