@props(['name', 'size' => 18, 'label' => null])
{{ \App\Support\Icon::svg($name, (int) $size, (string) $attributes->get('class', ''), $label) }}
