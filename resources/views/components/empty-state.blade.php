@props(['title', 'resetUrl' => null, 'resetLabel' => 'Reset filter'])
<div {{ $attributes->class(['pc-empty']) }}>
    <img src="{{ asset('images/empty-calendar.svg') }}" alt="" class="pc-empty-illus" width="104" height="96">
    <h2 class="pc-h3 mb-0">{{ $title }}</h2>
    <p>{{ $slot }}</p>
    @if ($resetUrl)
        <a href="{{ $resetUrl }}" class="btn btn-primary"><x-icon name="rotate-ccw" size="16" /> {{ $resetLabel }}</a>
    @endif
</div>
