@props(['status'])
{{-- Stempel status: menerima ScheduleStatus, ArticleStatus, PublicationStatus, atau 'active'/'inactive'. --}}
@php
    [$modifier, $label] = match (true) {
        $status === \App\Enums\ScheduleStatus::Upcoming => ['is-upcoming', 'Akan Datang'],
        $status === \App\Enums\ScheduleStatus::Completed => ['is-completed', 'Selesai'],
        $status === \App\Enums\ScheduleStatus::Cancelled => ['is-cancelled', 'Dibatalkan'],
        $status === \App\Enums\ArticleStatus::Published => ['is-published', 'Published'],
        $status === \App\Enums\ArticleStatus::Draft => ['is-draft', 'Draft'],
        $status === \App\Enums\PublicationStatus::Published => ['is-published', 'Terbit'],
        $status === \App\Enums\PublicationStatus::Draft => ['is-draft', 'Draf'],
        $status === 'active' => ['is-active', 'Aktif'],
        default => ['is-inactive', 'Nonaktif'],
    };
@endphp
<span {{ $attributes->class(['pc-stamp', $modifier]) }}>{{ $label }}</span>
