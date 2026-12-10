<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use App\Enums\ScheduleStatus;
use Database\Factories\ScheduleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $posyandu_id
 * @property Carbon $date
 * @property ScheduleStatus $status
 * @property PublicationStatus $publication_status
 */
class Schedule extends Model
{
    /** @use HasFactory<ScheduleFactory> */
    use HasFactory;

    /**
     * posyandu_id, created_by, updated_by sengaja TIDAK fillable:
     * selalu ditetapkan oleh ScheduleService (mencegah manipulasi posyandu_id).
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'date',
        'start_time',
        'end_time',
        'location',
        'description',
        'status',
        'publication_status',
    ];

    protected function casts(): array
    {
        return [
            'posyandu_id' => 'integer',
            'date' => 'date',
            'status' => ScheduleStatus::class,
            'publication_status' => PublicationStatus::class,
        ];
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /** Jadwal yang boleh tampil di situs publik (BR-002, BR-018). */
    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->where('publication_status', PublicationStatus::Published->value)
            ->whereHas('posyandu', fn (Builder $q) => $q->where('is_active', true));
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('date', '>=', today())
            ->where('status', ScheduleStatus::Upcoming->value);
    }

    /** "08:00–11:00" */
    public function timeRange(): string
    {
        return substr((string) $this->start_time, 0, 5).'–'.substr((string) $this->end_time, 0, 5);
    }
}
