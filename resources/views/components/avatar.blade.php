@props(['user', 'large' => false])
{{-- Avatar: foto profil bila ada, selain itu inisial (Admin hijau, Kader kuning). --}}
@php $photo = $user->avatar_path ? \App\Support\ImageStorage::url($user->avatar_path) : null; @endphp
<span {{ $attributes->class(['pc-avatar', 'is-kader' => $user->isKader(), 'is-lg' => $large]) }} aria-hidden="true">
    @if ($photo)
        <img src="{{ $photo }}" alt="">
    @else
        {{ $user->initials() }}
    @endif
</span>
