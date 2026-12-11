{{-- Daftar aktivitas pengelolaan (activity_logs). Ikon mengikuti jenis aksi; kalimat dari ActivityLogService::sentence(). --}}
@if ($activities->isEmpty())
    <p class="pc-card__body text-body-secondary mb-0">Belum ada aktivitas.</p>
@else
    <ul class="pc-activity">
        @foreach ($activities as $log)
            @php
                [$icon, $variant, $verb] = match ($log->action) {
                    'created' => ['plus', '', 'Penambahan'],
                    'deleted' => ['trash-2', 'is-delete', 'Penghapusan'],
                    default => ['pencil', 'is-update', 'Perubahan'],
                };
                $actor = $log->actor_role === 'kader' ? $log->actor_name.' (Kader)' : $log->actor_name;
            @endphp
            <li>
                <span class="pc-activity__icon {{ $variant }}" title="{{ $verb }}"><x-icon :name="$icon" size="16" /></span>
                <div>
                    <p><strong>{{ $actor }}</strong> {{ $log->description }}</p>
                    <small><time datetime="{{ $log->created_at?->toIso8601String() }}">{{ $log->created_at?->translatedFormat('j M Y, H.i') }}</time></small>
                </div>
            </li>
        @endforeach
    </ul>
@endif
